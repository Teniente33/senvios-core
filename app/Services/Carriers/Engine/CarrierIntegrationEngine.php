<?php

namespace App\Services\Carriers\Engine;

use App\Models\CarrierAccount;
use App\Models\CarrierErrorLog;
use App\Models\CarrierOperation;
use App\Models\CarrierWebhookEvent;
use App\Models\Shipment;
use App\Models\ShipmentEvent;
use App\Services\Carriers\Contracts\CarrierAdapterInterface;
use App\Services\Carriers\DTOs\CancelResultDTO;
use App\Services\Carriers\DTOs\ConnectionResultDTO;
use App\Services\Carriers\DTOs\CoverageRequestDTO;
use App\Services\Carriers\DTOs\CoverageResultDTO;
use App\Services\Carriers\DTOs\LabelRequestDTO;
use App\Services\Carriers\DTOs\LabelResultDTO;
use App\Services\Carriers\DTOs\PickupRequestDTO;
use App\Services\Carriers\DTOs\PickupResultDTO;
use App\Services\Carriers\DTOs\ProofOfDeliveryDTO;
use App\Services\Carriers\DTOs\QuoteRequestDTO;
use App\Services\Carriers\DTOs\QuoteResultDTO;
use App\Services\Carriers\DTOs\TrackingEventDTO;
use App\Services\Carriers\Engine\Exceptions\CarrierApiException;
use App\Services\Carriers\QuoteResponseNormalizer;
use App\Support\LogisticsStatus;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Motor Universal de Integración de Paqueterías.
 *
 * Orquesta adaptadores: cotiza en todos los proveedores activos, normaliza
 * resultados, selecciona proveedor, aplica caché, reintentos, idempotencia,
 * registro de errores, pruebas de conexión y webhooks.
 */
class CarrierIntegrationEngine
{
    /** @var array<int, array{carrier:string,type:string,message:string}> */
    protected array $errors = [];

    public function __construct(protected AdapterFactory $factory) {}

    public function factory(): AdapterFactory
    {
        return $this->factory;
    }

    public function enabled(): bool
    {
        return (bool) config('carriers.engine.enabled', false);
    }

    /**
     * @return array<int, array{carrier:string,type:string,message:string}>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * Cuentas activas ordenadas por prioridad y con proveedor habilitado.
     *
     * @return Collection<int, CarrierAccount>
     */
    public function activeAccounts(): Collection
    {
        return CarrierAccount::active()
            ->ordered()
            ->get()
            ->filter(fn (CarrierAccount $account) => $this->factory->has((string) $account->carrier)
                && $this->factory->isEnabled((string) $account->carrier)
                && $this->factory->adapterClass((string) $account->carrier) !== null)
            ->values();
    }

    public function adapterForAccount(CarrierAccount $account): ?CarrierAdapterInterface
    {
        return $this->factory->make($account);
    }

    /**
     * Busca la cuenta por id o por nombre/alias.
     */
    public function findAccount(int|string $selector): ?CarrierAccount
    {
        if (is_int($selector) || ctype_digit((string) $selector)) {
            return CarrierAccount::find((int) $selector);
        }

        return CarrierAccount::where('name', (string) $selector)->first()
            ?? CarrierAccount::where('carrier', (string) $selector)->orderBy('priority')->first();
    }

    /**
     * Cotización simultánea en todos los proveedores activos. Cada proveedor
     * se aísla: si uno falla, los demás resultados se conservan y el error se
     * registra. Opciones: provider, carrier_account_id.
     *
     * @return array<int, QuoteResultDTO>
     */
    public function quote(array $payload, array $options = []): array
    {
        $this->errors = [];
        $request = QuoteRequestDTO::fromArray($payload);
        $results = [];

        $accounts = $this->activeAccounts();

        if (! empty($options['provider'])) {
            $accounts = $accounts->filter(fn (CarrierAccount $a) => $a->carrier === $options['provider'])->values();
        }

        if (! empty($options['carrier_account_id'])) {
            $accounts = $accounts->filter(fn (CarrierAccount $a) => $a->id === (int) $options['carrier_account_id'])->values();
        }

        foreach ($accounts as $account) {
            $adapter = $this->factory->make($account);

            if (! $adapter || ! $adapter->supports(CarrierAdapterInterface::CAP_QUOTE)) {
                continue;
            }

            try {
                $quotes = $this->cachedQuote($account, $adapter, $request);
                $results = array_merge($results, $quotes);
            } catch (\Throwable $e) {
                $this->recordError($account, 'quote', $e, ['payload' => $request->toArray()]);
                $this->errors[] = [
                    'carrier' => $account->name,
                    'type' => $account->carrier,
                    'message' => $e->getMessage(),
                ];
            }
        }

        return QuoteResponseNormalizer::sortQuotes($results);
    }

    /**
     * @return array<int, QuoteResultDTO>
     */
    protected function cachedQuote(CarrierAccount $account, CarrierAdapterInterface $adapter, QuoteRequestDTO $request): array
    {
        $ttl = (int) config('carriers.engine.quote_cache_ttl', 300);
        $callback = fn () => $this->withRetry($account, 'quote', fn () => $adapter->quote($request));

        if ($ttl <= 0) {
            return $callback();
        }

        $key = 'carrier_quote:'.md5(implode('|', [
            $account->id,
            $account->carrier,
            $account->environmentMode(),
            $account->updated_at?->timestamp,
            $request->cacheKey(),
        ]));

        return Cache::remember($key, now()->addSeconds($ttl), $callback);
    }

    public function coverage(CarrierAccount $account, array $payload): CoverageResultDTO
    {
        return $this->execute($account, 'coverage', CarrierAdapterInterface::CAP_COVERAGE, fn (CarrierAdapterInterface $adapter) => $adapter->coverage(CoverageRequestDTO::fromArray($payload)));
    }

    public function createLabel(CarrierAccount $account, array $payload, ?string $idempotencyKey = null): LabelResultDTO
    {
        $data = $this->idempotent($account, 'label', $idempotencyKey, $payload, function (CarrierAdapterInterface $adapter) use ($payload, $idempotencyKey) {
            $adapter = $this->requireCapability($adapter, CarrierAdapterInterface::CAP_LABEL);

            return $adapter->createLabel(LabelRequestDTO::fromArray($payload, $idempotencyKey))->toArray();
        });

        return LabelResultDTO::fromArray($data);
    }

    public function cancelLabel(CarrierAccount $account, string $externalId, ?string $idempotencyKey = null, array $context = []): CancelResultDTO
    {
        $data = $this->idempotent($account, 'cancel', $idempotencyKey, ['external_id' => $externalId, 'context' => $context], function (CarrierAdapterInterface $adapter) use ($externalId, $context) {
            $adapter = $this->requireCapability($adapter, CarrierAdapterInterface::CAP_CANCEL);

            return $adapter->cancelLabel($externalId, $context)->toArray();
        });

        return CancelResultDTO::fromArray($data);
    }

    /**
     * @return array<int, TrackingEventDTO>
     */
    public function track(CarrierAccount $account, string $trackingNumber, array $context = []): array
    {
        return $this->execute(
            $account,
            'track',
            CarrierAdapterInterface::CAP_TRACKING,
            fn (CarrierAdapterInterface $adapter) => $adapter->track($trackingNumber, $context)
        );
    }

    public function createPickup(CarrierAccount $account, array $payload, ?string $idempotencyKey = null): PickupResultDTO
    {
        $data = $this->idempotent($account, 'pickup', $idempotencyKey, $payload, function (CarrierAdapterInterface $adapter) use ($payload, $idempotencyKey) {
            $adapter = $this->requireCapability($adapter, CarrierAdapterInterface::CAP_PICKUP);

            return $adapter->createPickup(PickupRequestDTO::fromArray($payload, $idempotencyKey))->toArray();
        });

        return PickupResultDTO::fromArray($data);
    }

    public function proofOfDelivery(CarrierAccount $account, string $trackingNumber, array $context = []): ProofOfDeliveryDTO
    {
        return $this->execute(
            $account,
            'pod',
            CarrierAdapterInterface::CAP_POD,
            fn (CarrierAdapterInterface $adapter) => $adapter->proofOfDelivery($trackingNumber, $context)
        );
    }

    /**
     * Prueba de conexión desde Superadmin. Funciona aunque el motor esté
     * apagado y guarda el resultado en la cuenta.
     */
    public function testConnection(CarrierAccount $account): ConnectionResultDTO
    {
        try {
            $adapter = $this->factory->make($account);

            if (! $adapter) {
                throw new \RuntimeException('No hay adaptador registrado para '.$account->carrier.'.');
            }

            $result = $adapter->testConnection();
        } catch (\Throwable $e) {
            $result = new ConnectionResultDTO(
                ok: false,
                provider: (string) $account->carrier,
                environment: $account->environmentMode(),
                message: $e->getMessage(),
            );
        }

        $account->forceFill([
            'last_tested_at' => now(),
            'last_test_status' => $result->ok ? 'ok' : 'error',
            'last_test_message' => $result->message,
        ])->save();

        return $result;
    }

    /**
     * Ejecuta una capacidad exigiendo que el adaptador la soporte.
     */
    protected function execute(CarrierAccount $account, string $operation, string $capability, callable $callback): mixed
    {
        $adapter = $this->factory->make($account);

        if (! $adapter) {
            throw new \RuntimeException('No hay adaptador registrado para '.$account->carrier.'.');
        }

        $this->requireCapability($adapter, $capability);

        try {
            return $this->withRetry($account, $operation, fn () => $callback($adapter));
        } catch (\Throwable $e) {
            $this->recordError($account, $operation, $e);
            throw $e;
        }
    }

    protected function requireCapability(CarrierAdapterInterface $adapter, string $capability): CarrierAdapterInterface
    {
        if (! $adapter->supports($capability)) {
            throw new \App\Services\Carriers\Engine\Exceptions\CapabilityNotSupportedException($adapter->providerKey(), $capability);
        }

        return $adapter;
    }

    /**
     * Ejecución idempotente con tabla carrier_operations.
     */
    protected function idempotent(CarrierAccount $account, string $operation, ?string $key, array $payload, callable $callback): array
    {
        if ($key === null || trim($key) === '') {
            return $this->executePayload($account, $operation, $callback);
        }

        $key = trim($key);
        $hash = md5(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '');

        $op = CarrierOperation::firstOrNew([
            'provider' => (string) $account->carrier,
            'operation' => $operation,
            'idempotency_key' => $key,
        ]);

        if ($op->exists && $op->status === 'succeeded' && is_array($op->response)) {
            return $op->response;
        }

        $op->fill([
            'carrier_account_id' => $account->id,
            'request_hash' => $hash,
            'status' => 'pending',
            'error' => null,
        ]);
        $op->attempts = (int) ($op->attempts ?? 0);
        $op->save();

        $attempts = 0;

        try {
            $adapter = $this->factory->make($account);

            if (! $adapter) {
                throw new \RuntimeException('No hay adaptador registrado para '.$account->carrier.'.');
            }

            $result = $this->withRetry($account, $operation, fn () => $callback($adapter), $attempts);
            $op->update([
                'status' => 'succeeded',
                'response' => $result,
                'attempts' => $op->attempts + max(1, $attempts),
                'error' => null,
            ]);

            return $result;
        } catch (\Throwable $e) {
            $op->update([
                'status' => 'failed',
                'attempts' => $op->attempts + max(1, $attempts),
                'error' => mb_substr($e->getMessage(), 0, 2000),
            ]);
            $this->recordError($account, $operation, $e, ['idempotency_key' => $key]);

            throw $e;
        }
    }

    /**
     * Igual que execute() pero el callback ya recibe el adaptador.
     */
    protected function executePayload(CarrierAccount $account, string $operation, callable $callback): array
    {
        $adapter = $this->factory->make($account);

        if (! $adapter) {
            throw new \RuntimeException('No hay adaptador registrado para '.$account->carrier.'.');
        }

        try {
            return $this->withRetry($account, $operation, fn () => $callback($adapter));
        } catch (\Throwable $e) {
            $this->recordError($account, $operation, $e);
            throw $e;
        }
    }

    /**
     * Reintentos con espera para errores transitorios (5xx, timeout, red).
     */
    public function withRetry(CarrierAccount $account, string $operation, callable $callback, ?int &$attempts = null): mixed
    {
        $times = max(1, (int) config('carriers.engine.retry.times', 3));
        $delay = max(0, (int) config('carriers.engine.retry.delay_ms', 250));
        $attempts = 0;

        while (true) {
            $attempts++;

            try {
                return $callback();
            } catch (\Throwable $e) {
                if (! $this->isRetryable($e) || $attempts >= $times) {
                    throw $e;
                }

                Log::warning('Reintento de paquetería', [
                    'provider' => $account->carrier,
                    'operation' => $operation,
                    'attempt' => $attempts,
                    'error' => $e->getMessage(),
                ]);

                if ($delay > 0) {
                    usleep($delay * 1000);
                }
            }
        }
    }

    public function isRetryable(\Throwable $e): bool
    {
        if ($e instanceof CarrierApiException) {
            return $e->retryable;
        }

        return (bool) preg_match('/HTTP 5\d\d|HTTP 429|timed out|timeout|cURL error|Connection (timed out|refused|reset)/i', $e->getMessage());
    }

    protected function recordError(CarrierAccount $account, string $operation, \Throwable $e, array $context = []): void
    {
        Log::error('Paquetería '.$account->name.' falló en '.$operation.': '.$e->getMessage(), [
            'provider' => $account->carrier,
            'carrier_account_id' => $account->id,
        ]);

        try {
            CarrierErrorLog::create([
                'carrier_account_id' => $account->id,
                'provider' => (string) $account->carrier,
                'operation' => $operation,
                'message' => mb_substr($e->getMessage(), 0, 2000),
                'context' => $context ?: null,
            ]);
        } catch (\Throwable $logError) {
            Log::warning('No se pudo guardar el log de error de paquetería: '.$logError->getMessage());
        }
    }

    /**
     * Aplica un evento de webhook al envío correspondiente (idempotente).
     */
    public function applyWebhookEvent(CarrierWebhookEvent $event): void
    {
        if ($event->processed_at !== null) {
            return;
        }

        $payload = is_array($event->payload) ? $event->payload : [];
        $tracking = (string) ($event->tracking_number ?? $payload['tracking_number'] ?? '');
        $externalId = (string) ($payload['external_id'] ?? '');

        $shipment = null;

        if ($tracking !== '') {
            $shipment = Shipment::where('tracking_number', $tracking)
                ->orWhere('master_tracking_number', $tracking)
                ->first();
        }

        if (! $shipment && $externalId !== '') {
            $shipment = Shipment::where('provider_shipment_id', $externalId)->first();
        }

        if (! $shipment) {
            $event->update([
                'status' => 'ignored',
                'processed_at' => now(),
                'error' => 'No se encontró un envío para el evento.',
            ]);

            return;
        }

        $normalized = (string) ($payload['status'] ?? LogisticsStatus::normalize($payload['original_status'] ?? null));
        $idempotencyKey = 'carrier-webhook:'.$event->provider.':'.$event->external_id;

        $eventDate = now();

        if (! empty($payload['occurred_at'])) {
            try {
                $eventDate = Carbon::parse((string) $payload['occurred_at']);
            } catch (\Throwable $e) {
                $eventDate = now();
            }
        }

        if (! ShipmentEvent::where('idempotency_key', $idempotencyKey)->exists()) {
            $shipment->events()->create([
                'provider_id' => $event->provider,
                'external_event_id' => $event->external_id,
                'status' => $normalized,
                'original_status' => $payload['original_status'] ?? null,
                'normalized_status' => $normalized,
                'description' => $payload['description'] ?? ('Actualización de '.$event->provider),
                'original_description' => $payload['description'] ?? null,
                'location' => $payload['location'] ?? null,
                'source' => 'webhook',
                'event_date' => $eventDate,
                'received_at' => now(),
                'idempotency_key' => $idempotencyKey,
            ]);
        }

        $shipment->forceFill([
            'status' => $normalized,
            'last_synced_at' => now(),
            'sync_error' => null,
        ])->save();

        $event->update([
            'status' => 'processed',
            'processed_at' => now(),
            'error' => null,
        ]);
    }
}
