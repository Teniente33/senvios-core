<?php

namespace Tests\Feature;

use App\Models\CarrierAccount;
use App\Models\CarrierErrorLog;
use App\Models\CarrierOperation;
use App\Models\CarrierProvider;
use App\Models\CarrierWebhookEvent;
use App\Models\Shipment;
use App\Models\User;
use App\Services\Carriers\Adapters\DhlAdapter;
use App\Services\Carriers\Adapters\PullmanAdapter;
use App\Services\Carriers\Adapters\SenviosAdapter;
use App\Services\Carriers\Adapters\SkydropxAdapter;
use App\Services\Carriers\Adapters\TariffProviderAdapter;
use App\Services\Carriers\CarrierManager;
use App\Services\Carriers\Contracts\CarrierAdapterInterface;
use App\Services\Carriers\DTOs\CoverageRequestDTO;
use App\Services\Carriers\DTOs\ProofOfDeliveryDTO;
use App\Services\Carriers\DTOs\QuoteRequestDTO;
use App\Services\Carriers\DTOs\QuoteResultDTO;
use App\Services\Carriers\Engine\AdapterFactory;
use App\Services\Carriers\Engine\CarrierIntegrationEngine;
use App\Services\Carriers\Engine\Exceptions\CapabilityNotSupportedException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FakeCarrierAdapter extends TariffProviderAdapter
{
    public function providerKey(): string
    {
        return 'fake';
    }

    public function quote(QuoteRequestDTO $request): array
    {
        return [new QuoteResultDTO(
            carrier: $this->account->name,
            service: 'Fake Express',
            price: 42.0,
            delivery_time: '24 h',
            delivery_type: 'Aéreo',
            mode: 'Aéreo',
            eta_hours: 24,
            sla: 'Mañana',
            metadata: ['provider' => 'fake'],
        )];
    }
}

class CarrierEngineTest extends TestCase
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
        config()->set('carriers.engine.retry.delay_ms', 0);
        config()->set('carriers.engine.retry.times', 3);
        config()->set('carriers.engine.quote_cache_ttl', 0);
        config()->set('carriers.webhooks.enabled', false);
    }

    protected function skydropxAccount(array $overrides = []): CarrierAccount
    {
        return CarrierAccount::create(array_merge([
            'name' => 'SkydropX',
            'carrier' => 'skydropx',
            'api_key' => 'client-123:secret-456',
            'is_active' => true,
            'environment' => 'sandbox',
        ], $overrides));
    }

    protected function makeAdmin(): User
    {
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        return $admin;
    }

    protected function quotePayload(): array
    {
        return [
            'shipment_type' => 'nacional',
            'origin_country' => 'MX',
            'origin_zip' => '62000',
            'destination_country' => 'MX',
            'destination_zip' => '64000',
            'weight' => 2,
            'length' => 20,
            'width' => 15,
            'height' => 10,
            'declared_value' => 300,
        ];
    }

    protected function fakeSkydropxQuote(): void
    {
        Http::fake([
            'sb-pro.skydropx.com/api/v1/oauth/token' => Http::response([
                'access_token' => 'tok-sandbox',
                'expires_in' => 7200,
            ], 200),
            'sb-pro.skydropx.com/api/v1/quotations' => Http::response(['id' => 'quot-e1'], 201),
            'sb-pro.skydropx.com/api/v1/quotations/quot-e1' => Http::response([
                'id' => 'quot-e1',
                'is_completed' => true,
                'rates' => [[
                    'id' => 'rate-e1',
                    'success' => true,
                    'provider_name' => 'fedex',
                    'provider_display_name' => 'FedEx',
                    'provider_service_name' => 'Express Saver',
                    'currency_code' => 'MXN',
                    'total' => '150.00',
                    'days' => 2,
                ]],
            ], 200),
        ]);
    }

    public function test_engine_is_disabled_by_default_and_legacy_manager_keeps_working(): void
    {
        $this->assertFalse((bool) config('carriers.engine.enabled'));

        CarrierAccount::create(['name' => 'Senvios Principal', 'carrier' => 'senvios', 'is_active' => true]);

        $results = app(CarrierManager::class)->quote($this->quotePayload());

        $this->assertNotEmpty($results);
        $this->assertNotSame('tariff', $results[0]->metadata['quote_source'] ?? null);
    }

    public function test_factory_resolves_independent_adapters_with_capabilities(): void
    {
        $factory = app(AdapterFactory::class);

        $skydropx = $factory->make($this->skydropxAccount());
        $dhl = $factory->make(CarrierAccount::create(['name' => 'DHL', 'carrier' => 'dhl', 'is_active' => true]));
        $senvios = $factory->make(CarrierAccount::create(['name' => 'Senvios', 'carrier' => 'senvios', 'is_active' => true]));
        $pullman = $factory->make(CarrierAccount::create(['name' => 'Pullman', 'carrier' => 'pullman', 'is_active' => true]));

        $this->assertInstanceOf(SkydropxAdapter::class, $skydropx);
        $this->assertInstanceOf(DhlAdapter::class, $dhl);
        $this->assertInstanceOf(SenviosAdapter::class, $senvios);
        $this->assertInstanceOf(PullmanAdapter::class, $pullman);

        $this->assertTrue($skydropx->supports(CarrierAdapterInterface::CAP_LABEL));
        $this->assertTrue($skydropx->supports(CarrierAdapterInterface::CAP_TRACKING));
        $this->assertFalse($skydropx->supports(CarrierAdapterInterface::CAP_COVERAGE));

        $this->assertTrue($dhl->supports(CarrierAdapterInterface::CAP_QUOTE));
        $this->assertTrue($dhl->supports(CarrierAdapterInterface::CAP_COVERAGE));
        $this->assertFalse($dhl->supports(CarrierAdapterInterface::CAP_LABEL));

        $this->assertTrue($senvios->supports(CarrierAdapterInterface::CAP_LABEL));
        $this->assertTrue($senvios->supports(CarrierAdapterInterface::CAP_CANCEL));
        $this->assertTrue($pullman->supports(CarrierAdapterInterface::CAP_LABEL));

        $this->assertSame('aggregator', config('carriers.providers.skydropx.category'));
        $this->assertSame('ground', config('carriers.providers.pullman.category'));
        $this->assertSame('own_logistics', config('carriers.providers.senvios.category'));
        $this->assertSame('direct', config('carriers.providers.dhl.category'));
    }

    public function test_engine_quotes_all_active_providers_and_sorts_by_price(): void
    {
        config()->set('carriers.engine.enabled', true);
        CarrierAccount::create(['name' => 'Senvios Principal', 'carrier' => 'senvios', 'is_active' => true]);
        CarrierAccount::create(['name' => 'DHL Home', 'carrier' => 'dhl', 'is_active' => true]);
        $this->skydropxAccount();
        $this->fakeSkydropxQuote();

        $engine = app(CarrierIntegrationEngine::class);
        $results = $engine->quote($this->quotePayload());

        // Senvios (3 servicios) + DHL (1) + SkydropX (1).
        $this->assertCount(5, $results);
        $prices = array_map(fn ($q) => $q->price, $results);
        $sorted = $prices;
        sort($sorted);
        $this->assertSame($sorted, $prices);

        $skydropx = collect($results)->firstWhere('service', 'FedEx Express Saver (By Skydropx)');
        $this->assertNotNull($skydropx);
        $this->assertSame('skydropx', $skydropx->metadata['quote_source']);
        $this->assertSame('aggregator', $skydropx->metadata['category']);

        $senvios = collect($results)->first(fn ($q) => ($q->metadata['provider'] ?? null) === 'senvios');
        $this->assertNotNull($senvios);
        $this->assertSame('tariff', $senvios->metadata['quote_source']);

        $onlySenvios = $engine->quote($this->quotePayload(), ['provider' => 'senvios']);
        $this->assertNotEmpty($onlySenvios);
        $this->assertTrue(collect($onlySenvios)->every(fn ($q) => ($q->metadata['provider'] ?? null) === 'senvios'));
    }

    public function test_engine_isolates_errors_and_logs_them(): void
    {
        config()->set('carriers.engine.enabled', true);
        CarrierAccount::create(['name' => 'Senvios Principal', 'carrier' => 'senvios', 'is_active' => true]);
        $account = $this->skydropxAccount();

        Http::fake([
            'sb-pro.skydropx.com/api/v1/oauth/token' => Http::response(['access_token' => 'tok', 'expires_in' => 7200], 200),
            'sb-pro.skydropx.com/api/v1/quotations' => Http::response(['error' => 'Sin cobertura'], 422),
        ]);

        $engine = app(CarrierIntegrationEngine::class);
        $results = $engine->quote($this->quotePayload());

        $this->assertNotEmpty($results);
        $this->assertTrue(collect($results)->every(fn ($q) => ($q->metadata['provider'] ?? null) === 'senvios'));
        $this->assertCount(1, $engine->errors());
        $this->assertSame('SkydropX', $engine->errors()[0]['carrier']);
        $this->assertSame('skydropx', $engine->errors()[0]['type']);

        $this->assertDatabaseHas('carrier_error_logs', [
            'carrier_account_id' => $account->id,
            'provider' => 'skydropx',
            'operation' => 'quote',
        ]);
    }

    public function test_quote_cache_reuses_provider_result(): void
    {
        config()->set('carriers.engine.enabled', true);
        config()->set('carriers.engine.quote_cache_ttl', 300);
        $this->skydropxAccount();
        $this->fakeSkydropxQuote();

        $engine = app(CarrierIntegrationEngine::class);

        $first = $engine->quote($this->quotePayload());
        $second = $engine->quote($this->quotePayload());

        $this->assertCount(1, $first);
        $this->assertCount(1, $second);
        $this->assertSame($first[0]->service, $second[0]->service);

        $quoteRequests = collect(Http::recorded())
            ->filter(fn ($pair) => str_contains($pair[0]->url(), '/quotations'))
            ->count();

        $this->assertSame(2, $quoteRequests);
    }

    public function test_coverage_and_provider_lookup(): void
    {
        $engine = app(CarrierIntegrationEngine::class);

        $senvios = CarrierAccount::create(['name' => 'Senvios', 'carrier' => 'senvios', 'is_active' => true]);
        $zr = CarrierAccount::create(['name' => 'ZR', 'carrier' => 'zr_soluciones', 'is_active' => true]);

        $national = $engine->coverage($senvios, [
            'origin_country' => 'MX', 'origin_zip' => '62000',
            'destination_country' => 'MX', 'destination_zip' => '64000',
        ]);
        $this->assertTrue($national->covered);

        $international = $engine->coverage($senvios, [
            'origin_country' => 'MX', 'origin_zip' => '62000',
            'destination_country' => 'US', 'destination_zip' => '77001',
        ]);
        $this->assertTrue($international->covered);
        $this->assertSame('internacional', $international->serviceLevel);

        $noProfile = $engine->coverage($zr, ['origin_country' => 'MX', 'destination_country' => 'MX']);
        $this->assertFalse($noProfile->covered);

        $this->assertSame($senvios->id, $engine->findAccount('Senvios')?->id);
        $this->assertSame($senvios->id, $engine->findAccount($senvios->id)?->id);
    }

    public function test_local_label_is_idempotent_and_cancel_works(): void
    {
        $engine = app(CarrierIntegrationEngine::class);
        $account = CarrierAccount::create(['name' => 'Senvios', 'carrier' => 'senvios', 'is_active' => true]);

        $first = $engine->createLabel($account, ['tracking_number' => 'SNVPRUEBA001'], 'label-key-1');
        $second = $engine->createLabel($account, ['tracking_number' => 'SNVOTRO002'], 'label-key-1');

        $this->assertTrue($first->local);
        $this->assertSame('SNVPRUEBA001', $first->trackingNumber);
        $this->assertSame($first->trackingNumber, $second->trackingNumber);
        $this->assertSame(1, CarrierOperation::count());
        $this->assertDatabaseHas('carrier_operations', [
            'provider' => 'senvios',
            'operation' => 'label',
            'idempotency_key' => 'label-key-1',
            'status' => 'succeeded',
        ]);

        $cancel = $engine->cancelLabel($account, $first->externalId, 'cancel-key-1');
        $this->assertTrue($cancel->cancelled);
        $this->assertSame('cancelled', $cancel->status);

        $this->expectException(CapabilityNotSupportedException::class);
        $engine->proofOfDelivery($account, 'SNVPRUEBA001');
    }

    public function test_skydropx_label_retries_transient_error_and_tracks_events(): void
    {
        $engine = app(CarrierIntegrationEngine::class);
        $account = $this->skydropxAccount();

        $shipmentAttempts = 0;

        Http::fake([
            'sb-pro.skydropx.com/api/v1/oauth/token' => Http::response(['access_token' => 'tok', 'expires_in' => 7200], 200),
            'sb-pro.skydropx.com/api/v1/shipments' => function () use (&$shipmentAttempts) {
                $shipmentAttempts++;

                if ($shipmentAttempts === 1) {
                    return Http::response(['error' => 'upstream'], 500);
                }

                return Http::response([
                    'data' => [
                        'id' => 'ship-e1',
                        'attributes' => [
                            'tracking_number' => 'TRKSDX-E1',
                            'master_tracking_number' => 'TRKSDX-E1',
                            'tracking_status' => 'created',
                            'provider_name' => 'fedex',
                        ],
                    ],
                ], 201);
            },
            'sb-pro.skydropx.com/api/v1/shipments/ship-e1' => Http::response([
                'data' => [
                    'id' => 'ship-e1',
                    'attributes' => [
                        'tracking_number' => 'TRKSDX-E1',
                        'label_url' => 'https://labels.example/e1.pdf',
                        'tracking_url_provider' => 'https://track.example/e1',
                        'tracking_status' => 'created',
                    ],
                ],
            ], 200),
            'sb-pro.skydropx.com/api/v1/shipments/tracking*' => Http::response([
                'data' => [
                    ['id' => 'ev1', 'attributes' => ['status' => 'in_transit', 'description' => 'En tránsito', 'location' => 'Monterrey', 'date' => '2026-12-25T10:00:00']],
                    ['id' => 'ev2', 'attributes' => ['status' => 'estado_raro', 'description' => 'Evento', 'location' => 'CDMX', 'date' => '2026-12-25T12:00:00']],
                ],
            ], 200),
        ]);

        $label = $engine->createLabel($account, [
            'rate_id' => 'rate-e1',
            'sender_name' => 'Remitente',
            'sender_postal_code' => '62000',
            'receiver_name' => 'Destinatario',
            'receiver_postal_code' => '64000',
        ], 'label-sdx-1');

        $this->assertSame('TRKSDX-E1', $label->trackingNumber);
        $this->assertSame('ship-e1', $label->externalId);
        $this->assertSame('https://labels.example/e1.pdf', $label->labelUrl);
        $this->assertSame(2, $shipmentAttempts);

        $op = CarrierOperation::firstOrFail();
        $this->assertSame('succeeded', $op->status);
        $this->assertGreaterThanOrEqual(2, $op->attempts);

        $cached = $engine->createLabel($account, ['rate_id' => 'otro'], 'label-sdx-1');
        $this->assertSame('TRKSDX-E1', $cached->trackingNumber);
        $this->assertSame(2, $shipmentAttempts);

        $events = $engine->track($account, 'TRKSDX-E1');
        $this->assertCount(2, $events);
        $this->assertSame('in_transit', $events[0]->status);
        $this->assertSame('in_transit', $events[0]->originalStatus);
        $this->assertSame('unknown', $events[1]->status);
        $this->assertSame('Monterrey', $events[0]->location);
    }

    public function test_webhooks_are_disabled_by_default_and_process_idempotently_when_enabled(): void
    {
        $this->skydropxAccount();
        $user = User::factory()->create();
        $shipment = Shipment::create([
            'user_id' => $user->id,
            'tracking_number' => 'TRKWH001',
            'status' => 'pending',
            'sender_name' => 'A',
            'receiver_name' => 'B',
            'weight' => 1,
        ]);

        $body = json_encode([
            'id' => 'evt-wh-1',
            'tracking_number' => 'TRKWH001',
            'status' => 'in_transit',
            'description' => 'En tránsito',
            'location' => 'Monterrey',
            'date' => '2026-12-25T09:00:00',
        ]);

        $this->call('POST', '/webhooks/carriers/skydropx', [], [], [], ['CONTENT_TYPE' => 'application/json'], $body)
            ->assertNotFound();

        config()->set('carriers.webhooks.enabled', true);
        config()->set('carriers.webhooks.secret', 'wh-secret');

        $badSig = hash_hmac('sha256', $body, 'otro');
        $this->call('POST', '/webhooks/carriers/skydropx', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_CARRIER_SIGNATURE' => 'sha256='.$badSig,
        ], $body)->assertForbidden();

        $sig = hash_hmac('sha256', $body, 'wh-secret');
        $server = [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_CARRIER_SIGNATURE' => 'sha256='.$sig,
        ];

        $this->call('POST', '/webhooks/carriers/skydropx', [], [], [], $server, $body)
            ->assertOk()
            ->assertJsonPath('ok', true);

        $this->assertSame(1, CarrierWebhookEvent::count());
        $this->assertDatabaseHas('carrier_webhook_events', ['provider' => 'skydropx', 'external_id' => 'evt-wh-1', 'status' => 'processed']);
        $this->assertSame('in_transit', $shipment->fresh()->status);
        $this->assertNotNull($shipment->fresh()->last_synced_at);
        $this->assertSame(1, $shipment->events()->count());

        // Reintento del mismo webhook: no duplica el evento del envío.
        $this->call('POST', '/webhooks/carriers/skydropx', [], [], [], $server, $body)->assertOk();
        $this->assertSame(1, CarrierWebhookEvent::count());
        $this->assertSame(1, $shipment->events()->count());
    }

    public function test_admin_manages_providers_capabilities_priorities_and_connection_test(): void
    {
        $admin = $this->makeAdmin();
        $account = $this->skydropxAccount();

        Http::fake([
            'sb-pro.skydropx.com/api/v1/oauth/token' => Http::response(['access_token' => 'tok-admin', 'expires_in' => 7200], 200),
        ]);

        $this->actingAs($admin)->get('/admin/carriers/proveedores')
            ->assertOk()
            ->assertSee('Proveedores de paquetería')
            ->assertSee('skydropx');

        $this->actingAs($admin)->put('/admin/carriers/proveedores/skydropx', [
            'is_enabled' => '0',
            'priority' => 5,
            'capabilities' => ['quote', 'label'],
        ])->assertRedirect(route('admin.carriers.providers.index'));

        $provider = CarrierProvider::where('provider_key', 'skydropx')->firstOrFail();
        $this->assertFalse($provider->is_enabled);
        $this->assertSame(5, $provider->priority);
        $this->assertSame(['quote', 'label'], $provider->capabilities);

        $engine = app(CarrierIntegrationEngine::class);
        $this->assertNotContains($account->id, $engine->activeAccounts()->pluck('id')->all());

        $this->actingAs($admin)->post('/admin/carriers/'.$account->id.'/test')->assertRedirect();
        $account->refresh();
        $this->assertNotNull($account->last_tested_at);
        $this->assertSame('ok', $account->last_test_status);
        $this->assertStringContainsString('SkydropX', $account->last_test_message ?? '');

        $this->actingAs($admin)->post('/admin/carriers', [
            'name' => 'DHL Prioritaria',
            'carrier' => 'dhl',
            'priority' => 20,
            'environment' => 'production',
        ])->assertRedirect();
        $this->assertDatabaseHas('carrier_accounts', ['name' => 'DHL Prioritaria', 'priority' => 20, 'environment' => 'production']);

        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/carriers/proveedores')->assertForbidden();
        $this->actingAs($user)->put('/admin/carriers/proveedores/skydropx', ['is_enabled' => '1'])->assertForbidden();
        $this->actingAs($user)->post('/admin/carriers/'.$account->id.'/test')->assertForbidden();
    }

    public function test_new_provider_can_be_added_by_registering_an_adapter(): void
    {
        config()->set('carriers.engine.enabled', true);

        $factory = app(AdapterFactory::class);
        $factory->register('fake', FakeCarrierAdapter::class, [
            'name' => 'Fake',
            'category' => 'aggregator',
            'enabled' => true,
            'priority' => 10,
        ]);

        CarrierAccount::create(['name' => 'Fake Carrier', 'carrier' => 'fake', 'is_active' => true]);

        $results = app(CarrierIntegrationEngine::class)->quote($this->quotePayload());

        $this->assertCount(1, $results);
        $this->assertSame('Fake Express', $results[0]->service);
        $this->assertSame(42.0, $results[0]->price);
        $this->assertSame('fake', $results[0]->metadata['provider']);
    }
}
