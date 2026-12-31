<?php

namespace Tests\Feature;

use App\Models\CarrierAccount;
use App\Models\Quote;
use App\Models\Shipment;
use App\Models\User;
use App\Services\Wallet\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MigratioApiTest extends TestCase
{
    use RefreshDatabase;

    private function tokenFor(User $user): string
    {
        return $user->generateApiToken();
    }

    public function test_api_requires_api_key(): void
    {
        $this->getJson('/api/v1/me')
            ->assertUnauthorized()
            ->assertJsonPath('ok', false);
    }

    public function test_me_returns_user_wallet_and_limits(): void
    {
        $user = User::factory()->create(['name' => 'Operador Migratio']);
        app(WalletService::class)->credit($user, 1500, 'Saldo inicial');

        $this->withHeaders(['X-API-Key' => $this->tokenFor($user)])
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('wallet.balance', 1500)
            ->assertJsonPath('limits.requests_per_minute', 60);
    }

    public function test_postal_code_lookup(): void
    {
        $user = User::factory()->create();

        $this->withToken($this->tokenFor($user))
            ->getJson('/api/v1/postal-codes/62000')
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('city', 'Cuernavaca');
    }

    public function test_full_flow_quote_shipment_tracking_label_and_pickup(): void
    {
        $user = User::factory()->create();
        app(WalletService::class)->credit($user, 1000, 'Saldo inicial');
        CarrierAccount::create(['name' => 'Senvios Principal', 'carrier' => 'senvios', 'is_active' => true]);
        $token = $this->tokenFor($user);

        $quote = $this->withToken($token)->postJson('/api/v1/quotes', [
            'shipment_type' => 'nacional',
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'destination_country' => 'MX',
            'destination_zip' => '64000',
            'weight' => 3.5,
            'length' => 30,
            'width' => 20,
            'height' => 15,
            'declared_value' => 800,
        ])->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonStructure(['quote_number', 'results' => [['carrier', 'service', 'price']]]);

        $quoteNumber = $quote->json('quote_number');
        $result = $quote->json('results.0');

        $this->withToken($token)->getJson('/api/v1/quotes/'.$quoteNumber)
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('quote_number', $quoteNumber);

        $created = $this->withToken($token)
            ->withHeaders(['Idempotency-Key' => 'ship-key-1'])
            ->postJson('/api/v1/shipments', [
                'quote_number' => $quoteNumber,
                'service_carrier' => $result['carrier'],
                'service_name' => $result['service'],
                'shipment_type' => 'nacional',
                'sender_name' => 'Juan Pérez',
                'sender_city' => 'Cuernavaca',
                'sender_state' => 'Morelos',
                'receiver_name' => 'Ana López',
                'receiver_city' => 'Monterrey',
                'receiver_state' => 'Nuevo León',
                'package_type' => 'Paquete',
                'package_content' => 'Ropa',
                'weight' => 3.5,
            ])->assertCreated()
            ->assertJsonPath('ok', true)
            ->assertJsonStructure(['shipment' => ['id', 'tracking_number', 'status'], 'documents' => ['label', 'guia', 'ticket_envio']]);

        $tracking = $created->json('shipment.tracking_number');
        $this->assertDatabaseCount('shipments', 1);
        $this->assertSame($user->id, Shipment::first()->user_id);

        // Misma Idempotency-Key devuelve 409 con el recurso ya creado.
        $this->withToken($token)
            ->withHeaders(['Idempotency-Key' => 'ship-key-1'])
            ->postJson('/api/v1/shipments', [
                'quote_number' => $quoteNumber,
                'service_carrier' => $result['carrier'],
                'service_name' => $result['service'],
                'sender_name' => 'Juan Pérez',
                'receiver_name' => 'Ana López',
                'weight' => 3.5,
            ])->assertStatus(409)
            ->assertJsonPath('resource.tracking_number', $tracking);

        $this->withToken($token)->getJson('/api/v1/shipments')
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('meta.total', 1);

        $this->withToken($token)->getJson('/api/v1/shipments/'.$tracking.'?include=events')
            ->assertOk()
            ->assertJsonPath('shipment.tracking_number', $tracking)
            ->assertJsonCount(1, 'events');

        $this->withToken($token)->getJson('/api/v1/tracking/'.$tracking)
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('shipment.tracking_number', $tracking);

        $this->withToken($token)->get('/api/v1/shipments/'.$tracking.'/label')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->withToken($token)->get('/api/v1/shipments/'.$tracking.'/guia')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->withToken($token)->postJson('/api/v1/pickups', [
            'tracking_number' => $tracking,
            'scheduled_date' => now()->addDay()->toDateString(),
            'preferred_time' => '09:00',
            'time_to' => '13:00',
            'street' => 'Av. Reforma',
            'number' => '100',
            'postal_code' => '62000',
            'colony' => 'Centro',
            'city' => 'Cuernavaca',
            'state' => 'Morelos',
            'contact_name' => 'Juan Pérez',
            'packages' => 1,
            'weight' => 3.5,
        ])->assertCreated()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('status', 'scheduled');

        $this->assertDatabaseCount('pickups', 1);
    }

    public function test_api_hides_resources_of_other_users(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $shipment = Shipment::create([
            'user_id' => $owner->id,
            'tracking_number' => 'SNVAPI00001',
            'status' => 'pending',
            'service_name' => 'Senvios Principal - Terrestre 48h',
            'sender_name' => 'Mío',
            'receiver_name' => 'Destino',
            'weight' => 1,
        ]);
        $quote = Quote::create([
            'quote_number' => 'QT-API-1',
            'user_id' => $owner->id,
            'origin_postal_code' => '62000',
            'destination_postal_code' => '64000',
            'weight' => 1,
            'length' => 10,
            'width' => 10,
            'height' => 10,
            'status' => 'calculated',
            'carrier_response' => [],
        ]);

        $token = $this->tokenFor($other);

        $this->withToken($token)->getJson('/api/v1/shipments/'.$shipment->tracking_number)
            ->assertForbidden()
            ->assertJsonPath('ok', false);
        $this->withToken($token)->getJson('/api/v1/tracking/'.$shipment->tracking_number)
            ->assertForbidden();
        $this->withToken($token)->getJson('/api/v1/quotes/'.$quote->quote_number)
            ->assertForbidden();
        $this->withToken($token)->getJson('/api/v1/shipments/NOPE123')
            ->assertNotFound()
            ->assertJsonPath('ok', false);
    }
}
