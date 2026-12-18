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
        CarrierAccount::create(['name' => '123Vuela Principal', 'carrier' => '123vuela', 'is_active' => true]);

        $response = $this->actingAs($user)->postJson('/quotes/calculate', [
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

    public function test_user_can_create_and_track_a_shipment(): void
    {
        $user = User::factory()->create();
        app(WalletService::class)->credit($user, 500, 'Saldo inicial');

        $response = $this->actingAs($user)->post('/shipments', [
            'sender_name' => 'Juan Pérez',
            'sender_city' => 'Cuernavaca',
            'receiver_name' => 'Ana López',
            'receiver_city' => 'Houston',
            'package_type' => 'Paquete',
            'weight' => 3.5,
            'service_name' => '123Vuela - Terrestre 48h',
            'service_price' => 180,
        ]);

        $shipment = Shipment::firstOrFail();

        $response->assertRedirect('/shipments/'.$shipment->id);
        $this->assertStringStartsWith('SNV', $shipment->tracking_number);
        $this->assertDatabaseCount('shipment_events', 1);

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
}
