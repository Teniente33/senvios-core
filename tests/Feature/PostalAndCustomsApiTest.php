<?php

namespace Tests\Feature;

use App\Models\CarrierAccount;
use App\Models\Shipment;
use App\Models\User;
use App\Services\Wallet\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PostalAndCustomsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_postal_code_lookup_returns_colonies_city_and_state(): void
    {
        Http::fake([
            '*zip_codes*' => Http::response([
                'zip_codes' => [
                    ['d_asenta' => 'Roma Norte', 'd_mnpio' => 'Cuauhtémoc', 'd_ciudad' => 'Ciudad de México', 'd_estado' => 'Ciudad de México'],
                    ['d_asenta' => 'Condesa', 'd_mnpio' => 'Cuauhtémoc', 'd_ciudad' => 'Ciudad de México', 'd_estado' => 'Ciudad de México'],
                ],
            ]),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson('/api/postal-code?cp=06700&country=MX')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.city', 'Ciudad de México')
            ->assertJsonPath('data.state', 'Ciudad de México')
            ->assertJsonPath('data.colonies', ['Roma Norte', 'Condesa']);
    }

    public function test_postal_code_lookup_validates_missing_postal_code(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson('/api/postal-code')
            ->assertStatus(422)
            ->assertJsonValidationErrors('cp');
    }

    public function test_hs_code_search_returns_matches(): void
    {
        Http::fake([
            '*tariffcodecheck.com/api/search*' => Http::response([
                'success' => true,
                'data' => [
                    ['hs6' => '847130', 'code' => '8471.30', 'description' => 'Portable automatic data processing machines'],
                ],
            ]),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson('/api/hs-codes?q=laptop')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('results.0.code', '847130');
    }

    public function test_hs_code_search_uses_fallback_when_api_fails(): void
    {
        Http::fake([
            '*tariffcodecheck.com/api/search*' => Http::response('error', 500),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson('/api/hs-codes?q=laptop')
            ->assertOk()
            ->assertJsonPath('results.0.code', '847130');
    }

    public function test_sat_clave_prodserv_returns_official_description_by_code(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson('/api/sat-clave-prodserv?q=54101500')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('catalog.name', 'c_ClaveProdServCP')
            ->assertJsonPath('catalog.version', 'Carta Porte 3.1')
            ->assertJsonPath('results.0.code', '54101500')
            ->assertJsonPath('results.0.description', 'Joyería fina');
    }

    public function test_sat_clave_prodserv_search_uses_official_descriptions(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->getJson('/api/sat-clave-prodserv?q=joyeria')
            ->assertOk()
            ->assertJsonPath('success', true);

        $codes = collect($response->json('results'))->pluck('description', 'code');

        $this->assertSame('Joyería fina', $codes['54101500'] ?? null);

        $abrigos = $this->actingAs($user)
            ->getJson('/api/sat-clave-prodserv?q=abrigos')
            ->assertOk();

        $abrigosDescriptions = collect($abrigos->json('results'))->pluck('description', 'code');

        $this->assertSame('Abrigos y chaquetas', $abrigosDescriptions['53101800'] ?? null);
    }

    public function test_shipment_rejects_carta_porte_clave_not_in_catalog(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/shipments', [
            'quote_number' => 'QT-FAKE',
            'sender_name' => 'Juan Pérez',
            'receiver_name' => 'Ana López',
            'weight' => 1,
            'package_content' => 'Test product',
            'hs_code' => '847130',
            'carta_porte_clave' => '99999999',
        ])->assertSessionHasErrors('carta_porte_clave');

        $this->assertDatabaseCount('shipments', 0);
    }

    public function test_shipment_saves_customs_fields_and_delivery_type(): void
    {
        $user = User::factory()->create();
        app(WalletService::class)->credit($user, 1000, 'Saldo inicial');
        CarrierAccount::create(['name' => '123Vuela Principal', 'carrier' => '123vuela', 'is_active' => true]);

        $quote = $this->actingAs($user)->postJson('/quotes/calculate', [
            'shipment_type' => 'internacional',
            'delivery_type' => 'sucursal',
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'destination_country' => 'US',
            'destination_zip' => '77001',
            'weight' => 3,
            'length' => 30,
            'width' => 20,
            'height' => 15,
            'declared_value' => 200,
        ])->assertOk();

        $quoteNumber = $quote->json('quote_number');
        $result = $quote->json('results.0');

        $this->actingAs($user)->post('/shipments', [
            'quote_number' => $quoteNumber,
            'shipment_type' => 'internacional',
            'receiver_delivery_type' => 'sucursal',
            'service_carrier' => $result['carrier'],
            'service_name' => $result['service'],
            'service_price' => 0,
            'sender_name' => 'Juan Pérez',
            'sender_city' => 'Cuernavaca',
            'sender_country' => 'MX',
            'receiver_name' => 'Ana López',
            'receiver_city' => 'Houston',
            'receiver_country' => 'US',
            'package_type' => 'Caja',
            'package_content' => 'Cotton t-shirts, 3 pcs',
            'carta_porte_clave' => '53101800',
            'hs_code' => '610910',
            'weight' => 3,
            'length' => 30,
            'width' => 20,
            'height' => 15,
        ])->assertRedirect();

        $shipment = Shipment::firstOrFail();

        $this->assertSame('sucursal', $shipment->receiver_delivery_type);
        $this->assertSame('Caja', $shipment->package_type);
        $this->assertSame('Cotton t-shirts, 3 pcs', $shipment->package_content);
        $this->assertSame('53101800', $shipment->carta_porte_clave);
        $this->assertSame('610910', $shipment->hs_code);
    }

    public function test_international_shipment_requires_english_description_and_hs_code(): void
    {
        $user = User::factory()->create();
        app(WalletService::class)->credit($user, 1000, 'Saldo inicial');
        CarrierAccount::create(['name' => '123Vuela Principal', 'carrier' => '123vuela', 'is_active' => true]);

        $quote = $this->actingAs($user)->postJson('/quotes/calculate', [
            'shipment_type' => 'internacional',
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'destination_country' => 'US',
            'destination_zip' => '77001',
            'weight' => 3,
        ])->assertOk();

        $result = $quote->json('results.0');

        $this->actingAs($user)->post('/shipments', [
            'quote_number' => $quote->json('quote_number'),
            'shipment_type' => 'internacional',
            'service_carrier' => $result['carrier'],
            'service_name' => $result['service'],
            'sender_name' => 'Juan Pérez',
            'receiver_name' => 'Ana López',
            'weight' => 3,
        ])->assertSessionHasErrors(['package_content', 'hs_code']);

        $this->assertDatabaseCount('shipments', 0);
    }
}
