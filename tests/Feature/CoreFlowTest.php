<?php

namespace Tests\Feature;

use App\Models\CarrierAccount;
use App\Models\Quote;
use App\Models\Shipment;
use App\Models\User;
use App\Services\Wallet\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoreFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_core_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/quotes/create')->assertOk();
        $this->actingAs($user)->get('/shipments')->assertOk();
        $this->actingAs($user)->get('/shipments/create')->assertOk();
        $this->actingAs($user)->get('/tracking')->assertOk();
    }

    public function test_user_can_calculate_a_quote(): void
    {
        $user = User::factory()->create();
        CarrierAccount::create(['name' => 'Senvios Principal', 'carrier' => 'senvios', 'is_active' => true]);

        $response = $this->actingAs($user)->postJson('/quotes/calculate', [
            'shipment_type' => 'internacional',
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'destination_country' => 'US',
            'destination_zip' => '77001',
            'weight' => 5,
            'length' => 30,
            'width' => 20,
            'height' => 15,
            'declared_value' => 200,
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'quote_number',
                'results' => [
                    ['carrier', 'service', 'mode', 'eta', 'eta_hours', 'sla', 'price', 'currency'],
                ],
            ]);

        $this->assertDatabaseCount('quotes', 1);
        $this->assertNotNull(Quote::first()->quote_number);
    }

    protected function quoteFor(User $user): string
    {
        CarrierAccount::firstOrCreate(['name' => 'Senvios Principal'], ['carrier' => 'senvios', 'is_active' => true]);

        $response = $this->actingAs($user)->postJson('/quotes/calculate', [
            'shipment_type' => 'nacional',
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'destination_country' => 'MX',
            'destination_zip' => '64000',
            'weight' => 5,
            'length' => 30,
            'width' => 20,
            'height' => 15,
            'declared_value' => 200,
        ])->assertOk();

        return $response->json('quote_number');
    }

    public function test_user_can_create_and_track_a_shipment(): void
    {
        $user = User::factory()->create();
        app(WalletService::class)->credit($user, 500, 'Saldo inicial');
        $quoteNumber = $this->quoteFor($user);

        $response = $this->actingAs($user)->post('/shipments', [
            'quote_number' => $quoteNumber,
            'service_carrier' => 'Senvios Principal',
            'service_name' => 'Terrestre 48h',
            'service_price' => 0,
            'sender_name' => 'Juan Pérez',
            'sender_city' => 'Cuernavaca',
            'receiver_name' => 'Ana López',
            'receiver_city' => 'Houston',
            'package_type' => 'Paquete',
            'weight' => 3.5,
        ]);

        $shipment = Shipment::firstOrFail();

        $response->assertRedirect('/shipments/'.$shipment->id);
        $this->assertStringStartsWith('SNV', $shipment->tracking_number);
        $this->assertDatabaseCount('shipment_events', 1);
        $this->assertSame($user->id, $shipment->user_id);
        $this->assertSame(180.0, (float) $shipment->service_price);
        $this->assertSame('Senvios Principal - Terrestre 48h', $shipment->service_name);
        $this->assertSame(320.0, (float) $user->wallet()->first()->balance);

        $this->actingAs($user)->get('/shipments/'.$shipment->id)
            ->assertOk()
            ->assertSee($shipment->tracking_number);

        $this->actingAs($user)->postJson('/tracking/search', [
            'tracking_number' => $shipment->tracking_number,
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('shipment.tracking_number', $shipment->tracking_number)
            ->assertJsonCount(1, 'events');
    }

    public function test_tracking_returns_404_for_unknown_number(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/tracking/search', [
            'tracking_number' => 'SNVDOESNOTEXIST',
        ])->assertNotFound()->assertJsonPath('success', false);
    }

    public function test_shipment_requires_a_valid_quote_owned_by_the_user(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        app(WalletService::class)->credit($user, 500, 'Saldo inicial');
        $quoteNumber = $this->quoteFor($other);

        $this->actingAs($user)->post('/shipments', [
            'quote_number' => $quoteNumber,
            'service_carrier' => 'Senvios Principal',
            'service_name' => 'Terrestre 48h',
            'sender_name' => 'Juan Pérez',
            'receiver_name' => 'Ana López',
            'weight' => 3.5,
        ])->assertSessionHasErrors('quote_number');

        $this->actingAs($user)->post('/shipments', [
            'service_carrier' => 'Senvios Principal',
            'service_name' => 'Terrestre 48h',
            'sender_name' => 'Juan Pérez',
            'receiver_name' => 'Ana López',
            'weight' => 3.5,
        ])->assertSessionHasErrors('quote_number');

        $this->assertDatabaseCount('shipments', 0);
        $this->assertSame(500.0, (float) $user->wallet()->first()->balance);
    }

    public function test_shipment_label_is_an_independent_document_for_senvios_and_pullman(): void
    {
        $user = User::factory()->create();

        $senvios = Shipment::create([
            'user_id' => $user->id,
            'tracking_number' => 'SNVLABEL0001',
            'status' => 'pending',
            'service_name' => 'Senvios Principal - Terrestre 48h',
            'sender_name' => 'Mío',
            'receiver_name' => 'Destino',
            'weight' => 1,
        ]);

        $this->actingAs($user)->get('/shipments/'.$senvios->id.'/guia')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->actingAs($user)->get('/shipments/'.$senvios->id.'/etiqueta')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->actingAs($user)->get('/shipments/'.$senvios->id)
            ->assertOk()
            ->assertSee('Etiqueta de envío (PDF)');

        $dhl = Shipment::create([
            'user_id' => $user->id,
            'tracking_number' => 'SNVDHL0001',
            'status' => 'pending',
            'service_name' => 'DHL - Express',
            'sender_name' => 'Mío',
            'receiver_name' => 'Destino',
            'weight' => 1,
        ]);

        $this->actingAs($user)->get('/shipments/'.$dhl->id.'/etiqueta')->assertNotFound();
        $this->actingAs($user)->get('/shipments/'.$dhl->id)
            ->assertOk()
            ->assertDontSee('Etiqueta de envío (PDF)');
    }

    public function test_user_only_sees_their_own_shipments(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $mine = Shipment::create([
            'user_id' => $owner->id,
            'tracking_number' => 'SNVMINE00001',
            'status' => 'pending',
            'sender_name' => 'Mío',
            'receiver_name' => 'Destino',
            'weight' => 1,
        ]);
        $theirs = Shipment::create([
            'user_id' => $other->id,
            'tracking_number' => 'SNVOTHER0001',
            'status' => 'pending',
            'sender_name' => 'Ajeno',
            'receiver_name' => 'Destino',
            'weight' => 1,
        ]);

        $this->actingAs($owner)->get('/shipments')
            ->assertOk()
            ->assertSee($mine->tracking_number)
            ->assertDontSee($theirs->tracking_number);

        $this->actingAs($owner)->get('/shipments/'.$mine->id)->assertOk();
        $this->actingAs($owner)->get('/shipments/'.$theirs->id)->assertForbidden();
    }
}
