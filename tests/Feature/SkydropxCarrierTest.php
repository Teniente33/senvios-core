<?php

namespace Tests\Feature;

use App\Models\CarrierAccount;
use App\Models\Shipment;
use App\Models\User;
use App\Services\Carriers\CarrierManager;
use App\Services\Carriers\SkydropxService;
use App\Services\Wallet\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SkydropxCarrierTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.skydropx.mode', 'sandbox');
        config()->set('services.skydropx.base_url', null);
        config()->set('services.skydropx.client_id', null);
        config()->set('services.skydropx.client_secret', null);
        config()->set('services.skydropx.poll_attempts', 1);
        config()->set('services.skydropx.poll_delay_ms', 0);
        config()->set('services.skydropx.shipment_poll_attempts', 1);
        config()->set('services.skydropx.shipment_poll_delay_ms', 0);
        config()->set('services.skydropx.label_source', 'Skydropx');
    }

    protected function skydropxAccount(array $overrides = []): CarrierAccount
    {
        return CarrierAccount::create(array_merge([
            'name' => 'SkydropX',
            'carrier' => 'skydropx',
            'api_key' => 'client-123:secret-456',
            'is_active' => true,
        ], $overrides));
    }

    protected function fakeSandbox(): void
    {
        Http::fake([
            'sb-pro.skydropx.com/api/v1/oauth/token' => Http::response([
                'access_token' => 'tok-sandbox',
                'token_type' => 'Bearer',
                'expires_in' => 7200,
            ], 200),
            'sb-pro.skydropx.com/api/v1/quotations' => Http::response(['id' => 'quot-1'], 201),
            'sb-pro.skydropx.com/api/v1/quotations/quot-1' => Http::response([
                'id' => 'quot-1',
                'is_completed' => true,
                'rates' => [
                    [
                        'id' => 'rate-1',
                        'success' => true,
                        'provider_name' => 'dhl',
                        'provider_display_name' => 'DHL',
                        'provider_service_name' => 'Express',
                        'currency_code' => 'MXN',
                        'total' => '250.50',
                        'days' => 1,
                    ],
                    [
                        'id' => 'rate-2',
                        'success' => true,
                        'provider_name' => 'fedex',
                        'provider_display_name' => 'FedEx',
                        'provider_service_name' => 'Terrestre',
                        'currency_code' => 'MXN',
                        'total' => '199.00',
                        'days' => 3,
                    ],
                    [
                        'id' => 'rate-3',
                        'success' => false,
                        'provider_name' => 'ups',
                        'provider_display_name' => 'UPS',
                        'provider_service_name' => 'Standard',
                        'total' => '100',
                    ],
                    [
                        'id' => 'rate-4',
                        'success' => true,
                        'provider_name' => 'paquetexpress',
                        'provider_service_name' => 'Second Day',
                        'provider_service_code' => 'second_day',
                        'currency_code' => 'MXN',
                        'total' => '180.00',
                        'days' => 2,
                    ],
                ],
            ], 200),
        ]);
    }

    protected function quotePayload(): array
    {
        return [
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'origin_state' => 'Morelos',
            'origin_city' => 'Cuernavaca',
            'origin_colony' => 'Centro',
            'destination_country' => 'MX',
            'destination_zip' => '64000',
            'destination_state' => 'Nuevo León',
            'destination_city' => 'Monterrey',
            'destination_colony' => 'Monterrey Centro',
            'weight' => 2,
            'length' => 20,
            'width' => 15,
            'height' => 10,
            'declared_value' => 500,
        ];
    }

    public function test_carrier_manager_quotes_with_skydropx_sandbox(): void
    {
        $this->skydropxAccount();
        $this->fakeSandbox();

        $results = app(CarrierManager::class)->quote($this->quotePayload());

        $this->assertCount(3, $results);

        $byService = collect($results)->keyBy('service');
        $dhl = $byService['DHL Express (By Skydropx)'];
        $fedex = $byService['FedEx Terrestre (By Skydropx)'];
        $paquetexpress = $byService['Paquete Express Second Day (By Skydropx)'];

        $this->assertSame('DHL', $dhl->carrier);
        $this->assertSame(250.5, $dhl->price);
        $this->assertSame('Aéreo', $dhl->mode);
        $this->assertSame('logo-dhl', $dhl->logo_class);
        $this->assertSame('DHL', $dhl->metadata['skydropx_provider']);
        $this->assertSame('dhl', $dhl->metadata['skydropx_provider_key']);
        $this->assertSame('skydropx', $dhl->metadata['quote_source']);
        $this->assertSame('rate-1', $dhl->metadata['skydropx_rate_id']);
        $this->assertSame('quot-1', $dhl->metadata['skydropx_quotation_id']);
        $this->assertSame('sandbox', $dhl->metadata['skydropx_mode']);

        $this->assertSame('FedEx', $fedex->carrier);
        $this->assertSame('Terrestre', $fedex->mode);
        $this->assertSame(199.0, $fedex->price);
        $this->assertSame('logo-fedex', $fedex->logo_class);

        $this->assertSame('Paquete Express', $paquetexpress->carrier);
        $this->assertSame(180.0, $paquetexpress->price);
        $this->assertSame('logo-paq', $paquetexpress->logo_class);
        $this->assertSame('paquete_express', $paquetexpress->metadata['skydropx_provider_key']);

        Http::assertSent(fn ($request) => $request->url() === 'https://sb-pro.skydropx.com/api/v1/oauth/token'
            && $request->isForm()
            && $request['client_id'] === 'client-123'
            && $request['client_secret'] === 'secret-456'
            && $request['grant_type'] === 'client_credentials');
        Http::assertSent(fn ($request) => $request->url() === 'https://sb-pro.skydropx.com/api/v1/quotations'
            && $request->hasHeader('Authorization', 'Bearer tok-sandbox')
            && $request['quotation']['address_from']['postal_code'] === '62000');
    }

    public function test_skydropx_quote_endpoint_persists_rate_metadata(): void
    {
        $user = User::factory()->create();
        $this->skydropxAccount();
        $this->fakeSandbox();

        $response = $this->actingAs($user)->postJson('/quotes/calculate', [
            'shipment_type' => 'nacional',
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'destination_country' => 'MX',
            'destination_zip' => '64000',
            'weight' => 2,
            'length' => 20,
            'width' => 15,
            'height' => 10,
        ]);

        $response->assertOk()->assertJsonPath('success', true);

        $results = collect($response->json('results'))->keyBy('service');
        $this->assertSame('rate-2', $results['FedEx Terrestre (By Skydropx)']['metadata']['skydropx_rate_id']);
        $this->assertSame('quot-1', $results['FedEx Terrestre (By Skydropx)']['metadata']['skydropx_quotation_id']);
        $this->assertSame('FedEx', $results['FedEx Terrestre (By Skydropx)']['carrier']);
        $this->assertSame('skydropx', $results['FedEx Terrestre (By Skydropx)']['metadata']['quote_source']);
    }

    public function test_quote_endpoint_returns_carrier_errors_when_a_carrier_fails(): void
    {
        $user = User::factory()->create();
        $this->skydropxAccount();

        Http::fake([
            'sb-pro.skydropx.com/api/v1/oauth/token' => Http::response([
                'access_token' => 'tok-sandbox',
                'expires_in' => 7200,
            ], 200),
            'sb-pro.skydropx.com/api/v1/quotations' => Http::response([
                'error' => 'Sin cobertura para el código postal',
            ], 422),
        ]);

        $response = $this->actingAs($user)->postJson('/quotes/calculate', [
            'shipment_type' => 'nacional',
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'destination_country' => 'MX',
            'destination_zip' => '64000',
            'weight' => 2,
            'length' => 20,
            'width' => 15,
            'height' => 10,
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('results', [])
            ->assertJsonPath('errors.0.carrier', 'SkydropX')
            ->assertJsonPath('errors.0.type', 'skydropx');

        $this->assertStringContainsString('la cotización falló (HTTP 422)', $response->json('errors.0.message'));
        $this->assertStringContainsString('Sin cobertura para el código postal', $response->json('errors.0.message'));
    }

    protected function fakeSandboxForShipmentFlow(): void
    {
        Http::fake([
            'sb-pro.skydropx.com/api/v1/oauth/token' => Http::response([
                'access_token' => 'tok-sandbox',
                'expires_in' => 7200,
            ], 200),
            'sb-pro.skydropx.com/api/v1/quotations' => Http::response(['id' => 'quot-flow'], 201),
            'sb-pro.skydropx.com/api/v1/quotations/quot-flow' => Http::response([
                'id' => 'quot-flow',
                'is_completed' => true,
                'rates' => [[
                    'id' => 'rate-flow-1',
                    'success' => true,
                    'provider_name' => 'fedex',
                    'provider_display_name' => 'FedEx',
                    'provider_service_name' => 'Express Saver',
                    'currency_code' => 'MXN',
                    'total' => '199.00',
                    'days' => 2,
                ]],
            ], 200),
            'sb-pro.skydropx.com/api/v1/shipments' => Http::response([
                'data' => [
                    'id' => 'ship-99',
                    'attributes' => [
                        'tracking_number' => 'TRKSDX00099',
                        'master_tracking_number' => 'TRKSDX00099',
                        'tracking_status' => 'in_creation',
                        'provider_name' => 'fedex',
                    ],
                ],
            ], 201),
            'sb-pro.skydropx.com/api/v1/shipments/ship-99' => Http::response([
                'data' => [
                    'id' => 'ship-99',
                    'attributes' => [
                        'tracking_number' => 'TRKSDX00099',
                        'master_tracking_number' => 'TRKSDX00099',
                        'label_url' => 'https://labels.example/TRKSDX00099.pdf',
                        'tracking_url_provider' => 'https://track.example/TRKSDX00099',
                        'tracking_status' => 'created',
                        'provider_name' => 'fedex',
                    ],
                ],
            ], 200),
        ]);
    }

    public function test_full_sandbox_flow_quotes_and_creates_skydropx_shipment_from_store(): void
    {
        $user = User::factory()->create();
        app(WalletService::class)->credit($user, 500, 'Saldo inicial');
        $this->skydropxAccount();
        $this->fakeSandboxForShipmentFlow();

        $quote = $this->actingAs($user)->postJson('/quotes/calculate', [
            'shipment_type' => 'nacional',
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'destination_country' => 'MX',
            'destination_zip' => '64000',
            'weight' => 2,
            'length' => 20,
            'width' => 15,
            'height' => 10,
            'declared_value' => 500,
        ])->assertOk();

        $quoteNumber = $quote->json('quote_number');
        $option = collect($quote->json('results'))->firstWhere('service', 'FedEx Express Saver (By Skydropx)');
        $this->assertNotNull($option);
        $this->assertSame('rate-flow-1', $option['metadata']['skydropx_rate_id']);
        $this->assertSame('quot-flow', $option['metadata']['skydropx_quotation_id']);

        $response = $this->actingAs($user)->post('/shipments', [
            'quote_number' => $quoteNumber,
            'service_carrier' => $option['carrier'],
            'service_name' => $option['service'],
            'sender_name' => 'Remitente Prueba',
            'sender_phone' => '7771234567',
            'sender_email' => 'remitente@example.com',
            'sender_address' => 'Calle 1',
            'sender_postal_code' => '62000',
            'sender_country' => 'MX',
            'receiver_name' => 'Destinatario Prueba',
            'receiver_phone' => '8111234567',
            'receiver_email' => 'destino@example.com',
            'receiver_address' => 'Calle 2',
            'receiver_postal_code' => '64000',
            'receiver_country' => 'MX',
            'weight' => 2,
            'length' => 20,
            'width' => 15,
            'height' => 10,
            'declared_value' => 500,
        ]);

        $shipment = Shipment::first();
        $this->assertNotNull($shipment);
        $response->assertRedirect('/shipments/'.$shipment->id);

        $this->assertSame('TRKSDX00099', $shipment->tracking_number);
        $this->assertSame('TRKSDX00099', $shipment->master_tracking_number);
        $this->assertSame('ship-99', $shipment->provider_shipment_id);
        $this->assertSame('https://labels.example/TRKSDX00099.pdf', $shipment->label_url);
        $this->assertSame('https://track.example/TRKSDX00099', $shipment->tracking_url);
        $this->assertSame('FedEx - FedEx Express Saver (By Skydropx)', $shipment->service_name);
        $this->assertSame(199.0, (float) $shipment->service_price);
        $this->assertSame(301.0, (float) $user->wallet()->first()->balance);
        $this->assertDatabaseCount('shipment_events', 1);

        Http::assertSent(fn ($request) => $request->url() === 'https://sb-pro.skydropx.com/api/v1/shipments'
            && $request->hasHeader('Authorization', 'Bearer tok-sandbox')
            && $request['shipment']['rate_id'] === 'rate-flow-1'
            && $request['shipment']['auto_advance'] === true
            && $request['shipment']['address_from']['postal_code'] === '62000'
            && $request['shipment']['address_from']['area_level1'] === 'Morelos'
            && $request['shipment']['address_to']['name'] === 'Destinatario Prueba'
            && $request['shipment']['address_to']['area_level2'] === 'Monterrey');
    }

    public function test_store_does_not_create_shipment_or_charge_when_skydropx_fails(): void
    {
        $user = User::factory()->create();
        app(WalletService::class)->credit($user, 500, 'Saldo inicial');
        $this->skydropxAccount();

        Http::fake([
            'sb-pro.skydropx.com/api/v1/oauth/token' => Http::response([
                'access_token' => 'tok-sandbox',
                'expires_in' => 7200,
            ], 200),
            'sb-pro.skydropx.com/api/v1/quotations' => Http::response(['id' => 'quot-flow'], 201),
            'sb-pro.skydropx.com/api/v1/quotations/quot-flow' => Http::response([
                'id' => 'quot-flow',
                'is_completed' => true,
                'rates' => [[
                    'id' => 'rate-flow-1',
                    'success' => true,
                    'provider_name' => 'fedex',
                    'provider_display_name' => 'FedEx',
                    'provider_service_name' => 'Express Saver',
                    'currency_code' => 'MXN',
                    'total' => '199.00',
                    'days' => 2,
                ]],
            ], 200),
            'sb-pro.skydropx.com/api/v1/shipments' => Http::response([
                'error' => 'El rate_id expiró',
            ], 422),
        ]);

        $quote = $this->actingAs($user)->postJson('/quotes/calculate', [
            'shipment_type' => 'nacional',
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'destination_country' => 'MX',
            'destination_zip' => '64000',
            'weight' => 2,
            'length' => 20,
            'width' => 15,
            'height' => 10,
        ])->assertOk();

        $option = $quote->json('results.0');

        $this->actingAs($user)->post('/shipments', [
            'quote_number' => $quote->json('quote_number'),
            'service_carrier' => $option['carrier'],
            'service_name' => $option['service'],
            'sender_name' => 'Remitente Prueba',
            'receiver_name' => 'Destinatario Prueba',
            'sender_postal_code' => '62000',
            'receiver_postal_code' => '64000',
            'weight' => 2,
        ])->assertSessionHasErrors('service_name');

        $this->assertDatabaseCount('shipments', 0);
        $this->assertSame(500.0, (float) $user->wallet()->first()->balance);
    }

    public function test_create_shipment_fills_missing_email_and_uses_post_data_without_polling(): void
    {
        $account = $this->skydropxAccount();

        Http::fake([
            'sb-pro.skydropx.com/api/v1/oauth/token' => Http::response([
                'access_token' => 'tok-sandbox',
                'expires_in' => 7200,
            ], 200),
            'sb-pro.skydropx.com/api/v1/shipments' => Http::response([
                'data' => [
                    'id' => 'ship-email',
                    'attributes' => [
                        'tracking_number' => 'TRKEMAIL1',
                        'master_tracking_number' => 'TRKEMAIL1',
                        'label_url' => 'https://labels.example/TRKEMAIL1.pdf',
                        'tracking_status' => 'created',
                    ],
                ],
            ], 201),
        ]);

        $service = new SkydropxService($account);
        $result = $service->createShipment([
            'rate_id' => 'rate-1',
            'sender_name' => 'Remitente',
            'sender_email' => 'remitente@example.com',
            'sender_address' => 'Calle 1',
            'sender_colony' => 'Centro',
            'sender_city' => 'Cuernavaca',
            'sender_state' => 'Morelos',
            'sender_postal_code' => '62000',
            'receiver_name' => 'Destinatario',
            'receiver_address' => 'Calle 2',
            'receiver_colony' => 'Monterrey Centro',
            'receiver_city' => 'Monterrey',
            'receiver_state' => 'Nuevo León',
            'receiver_postal_code' => '64000',
        ]);

        $this->assertSame('TRKEMAIL1', $result['tracking_number']);
        $this->assertSame('https://labels.example/TRKEMAIL1.pdf', $result['label_url']);

        Http::assertSent(fn ($request) => $request->url() === 'https://sb-pro.skydropx.com/api/v1/shipments'
            && $request['shipment']['address_to']['email'] === 'remitente@example.com');

        Http::assertNotSent(fn ($request) => str_contains($request->url(), '/shipments/ship-email'));
    }

    public function test_skydropx_without_credentials_does_not_call_the_api(): void
    {
        $this->skydropxAccount(['api_key' => null]);
        Http::fake();

        $results = app(CarrierManager::class)->quote($this->quotePayload());

        $this->assertSame([], $results);
        Http::assertNothingSent();
    }

    public function test_create_shipment_waits_for_label_and_label_route_redirects(): void
    {
        config()->set('services.skydropx.shipment_poll_attempts', 3);
        $account = $this->skydropxAccount();

        Http::fake([
            'sb-pro.skydropx.com/api/v1/oauth/token' => Http::response([
                'access_token' => 'tok-sandbox',
                'expires_in' => 7200,
            ], 200),
            'sb-pro.skydropx.com/api/v1/shipments' => Http::response([
                'data' => [
                    'id' => 'ship-label',
                    'attributes' => [
                        'tracking_number' => 'TRKLABEL1',
                        'master_tracking_number' => 'TRKLABEL1',
                        'tracking_status' => 'in_creation',
                    ],
                ],
            ], 201),
            'sb-pro.skydropx.com/api/v1/shipments/ship-label' => Http::sequence()
                ->push(['data' => ['id' => 'ship-label', 'attributes' => [
                    'tracking_number' => 'TRKLABEL1',
                    'tracking_status' => 'in_creation',
                ]]], 200)
                ->push(['data' => ['id' => 'ship-label', 'attributes' => [
                    'tracking_number' => 'TRKLABEL1',
                    'label_url' => 'https://labels.example/TRKLABEL1.pdf',
                    'tracking_status' => 'created',
                ]]], 200)
                ->push(['data' => ['id' => 'ship-label', 'attributes' => [
                    'tracking_number' => 'TRKLABEL1',
                    'label_url' => 'https://labels.example/TRKLABEL1.pdf',
                    'tracking_status' => 'created',
                ]]], 200),
        ]);

        $result = (new SkydropxService($account))->createShipment([
            'rate_id' => 'rate-label',
            'sender_name' => 'Remitente',
            'sender_postal_code' => '62000',
            'receiver_name' => 'Destinatario',
            'receiver_postal_code' => '64000',
        ]);

        $this->assertSame('https://labels.example/TRKLABEL1.pdf', $result['label_url']);

        $user = User::factory()->create();
        $shipment = Shipment::create([
            'user_id' => $user->id,
            'tracking_number' => 'TRKLABEL1',
            'status' => 'pending',
            'service_name' => 'FedEx - FedEx Express Saver (By Skydropx)',
            'provider_shipment_id' => 'ship-label',
            'label_url' => 'https://labels.example/TRKLABEL1.pdf',
            'sender_name' => 'Remitente',
            'receiver_name' => 'Destinatario',
            'weight' => 1,
        ]);

        $this->actingAs($user)->get('/shipments/'.$shipment->id)
            ->assertOk()
            ->assertSee('Etiqueta de envío (PDF)');

        $this->actingAs($user)->get('/shipments/'.$shipment->id.'/label')
            ->assertRedirect('https://labels.example/TRKLABEL1.pdf');

        $shipment->update(['label_url' => null]);

        $this->actingAs($user)->get('/shipments/'.$shipment->id.'/label')
            ->assertRedirect('https://labels.example/TRKLABEL1.pdf');
        $this->assertSame('https://labels.example/TRKLABEL1.pdf', $shipment->fresh()->label_url);
    }

    public function test_service_creates_shipment_in_sandbox_and_tracks_it(): void
    {
        $account = $this->skydropxAccount();

        Http::fake([
            'sb-pro.skydropx.com/api/v1/oauth/token' => Http::response([
                'access_token' => 'tok-sandbox',
                'expires_in' => 7200,
            ], 200),
            'sb-pro.skydropx.com/api/v1/shipments' => Http::response([
                'data' => [
                    'id' => 'ship-1',
                    'attributes' => [
                        'tracking_number' => 'TRK123456',
                        'master_tracking_number' => 'TRK123456',
                        'tracking_status' => 'in_creation',
                        'provider_name' => 'dhl',
                    ],
                ],
            ], 201),
            'sb-pro.skydropx.com/api/v1/shipments/ship-1' => Http::response([
                'data' => [
                    'id' => 'ship-1',
                    'attributes' => [
                        'tracking_number' => 'TRK123456',
                        'master_tracking_number' => 'TRK123456',
                        'label_url' => 'https://labels.example/TRK123456.pdf',
                        'tracking_status' => 'created',
                        'provider_name' => 'dhl',
                    ],
                ],
            ], 200),
            'sb-pro.skydropx.com/api/v1/shipments/tracking*' => Http::response([
                'data' => [[
                    'id' => 'evt-1',
                    'attributes' => [
                        'status' => 'in_transit',
                        'description' => 'En tránsito',
                        'location' => 'Monterrey',
                        'date' => '2026-12-24T10:00:00',
                    ],
                ]],
            ], 200),
        ]);

        $service = new SkydropxService($account);
        $shipment = $service->createShipment([
            'rate_id' => 'rate-1',
            'sender_name' => 'Remitente',
            'sender_phone' => '7771234567',
            'sender_email' => 'remitente@example.com',
            'sender_address' => 'Calle 1',
            'sender_colony' => 'Centro',
            'sender_city' => 'Cuernavaca',
            'sender_state' => 'Morelos',
            'sender_postal_code' => '62000',
            'sender_country' => 'MX',
            'receiver_name' => 'Destinatario',
            'receiver_phone' => '8111234567',
            'receiver_email' => 'destino@example.com',
            'receiver_address' => 'Calle 2',
            'receiver_colony' => 'Monterrey Centro',
            'receiver_city' => 'Monterrey',
            'receiver_state' => 'Nuevo León',
            'receiver_postal_code' => '64000',
            'receiver_country' => 'MX',
        ]);

        $this->assertSame('TRK123456', $shipment['tracking_number']);
        $this->assertSame('https://labels.example/TRK123456.pdf', $shipment['label_url']);

        Http::assertSent(fn ($request) => $request->url() === 'https://sb-pro.skydropx.com/api/v1/shipments'
            && $request['shipment']['rate_id'] === 'rate-1'
            && $request['shipment']['auto_advance'] === true
            && $request['shipment']['address_from']['postal_code'] === '62000'
            && $request['shipment']['address_to']['name'] === 'Destinatario'
            && $request['shipment']['consignment_note'] === '53102400');

        $events = $service->track('TRK123456', 'dhl');
        $this->assertCount(1, $events);
        $this->assertSame('in_transit', $events[0]['status']);
        $this->assertSame('En tránsito', $events[0]['description']);
    }
}
