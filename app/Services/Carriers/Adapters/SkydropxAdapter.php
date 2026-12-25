<?php

namespace App\Services\Carriers\Adapters;

use App\Services\Carriers\Contracts\CarrierAdapterInterface;
use App\Services\Carriers\Drivers\SkydropxDriver;
use App\Services\Carriers\DTOs\ConnectionResultDTO;
use App\Services\Carriers\DTOs\LabelRequestDTO;
use App\Services\Carriers\DTOs\LabelResultDTO;
use App\Services\Carriers\DTOs\QuoteRequestDTO;
use App\Services\Carriers\DTOs\QuoteResultDTO;
use App\Services\Carriers\DTOs\TrackingEventDTO;
use App\Services\Carriers\QuoteResponseNormalizer;
use App\Services\Carriers\SkydropxService;

/**
 * Adaptador de SkydropX (agregador). Envuelve SkydropxService y reutiliza
 * SkydropxDriver para conservar el formato "(By Skydropx)". Solo expone
 * las operaciones que la API ya implementada permite (cotizar, guía,
 * rastreo y prueba de conexión). Cancelación, recolección y comprobante
 * de entrega quedan declarados como no soportados.
 */
class SkydropxAdapter extends AbstractAdapter
{
    public function providerKey(): string
    {
        return 'skydropx';
    }

    public function capabilities(): array
    {
        return $this->resolveCapabilities([
            CarrierAdapterInterface::CAP_QUOTE,
            CarrierAdapterInterface::CAP_LABEL,
            CarrierAdapterInterface::CAP_TRACKING,
            CarrierAdapterInterface::CAP_TEST,
        ]);
    }

    protected function service(): SkydropxService
    {
        return new SkydropxService($this->account, $this->account->environmentMode());
    }

    protected function driver(): SkydropxDriver
    {
        return new SkydropxDriver($this->account, $this->service());
    }

    /**
     * @return array<int, QuoteResultDTO>
     */
    public function quote(QuoteRequestDTO $request): array
    {
        if (! $this->supports(CarrierAdapterInterface::CAP_QUOTE)) {
            return [];
        }

        if (! $this->service()->hasCredentials()) {
            return [];
        }

        $results = $this->driver()->quote($request->toArray());

        foreach ($results as $result) {
            $result->metadata = array_merge($result->metadata, [
                'provider' => $this->providerKey(),
                'category' => 'aggregator',
                'environment' => $this->account->environmentMode(),
            ]);
        }

        return $results;
    }

    public function createLabel(LabelRequestDTO $request): LabelResultDTO
    {
        if (! $this->supports(CarrierAdapterInterface::CAP_LABEL)) {
            $this->unsupported(CarrierAdapterInterface::CAP_LABEL);
        }

        $response = $this->service()->createShipment($request->toArray());

        return new LabelResultDTO(
            provider: $this->providerKey(),
            externalId: (string) ($response['id'] ?? ''),
            trackingNumber: (string) ($response['tracking_number'] ?? ''),
            masterTrackingNumber: isset($response['master_tracking_number']) ? (string) $response['master_tracking_number'] : null,
            labelUrl: isset($response['label_url']) ? (string) $response['label_url'] : null,
            trackingUrl: isset($response['tracking_url_provider']) ? (string) $response['tracking_url_provider'] : null,
            status: (string) ($response['tracking_status'] ?? 'created'),
            local: false,
            raw: $response,
        );
    }

    /**
     * @return array<int, TrackingEventDTO>
     */
    public function track(string $trackingNumber, array $context = []): array
    {
        if (! $this->supports(CarrierAdapterInterface::CAP_TRACKING)) {
            $this->unsupported(CarrierAdapterInterface::CAP_TRACKING);
        }

        $carrierName = $context['carrier_name'] ?? null;
        $events = $this->service()->track($trackingNumber, is_string($carrierName) ? $carrierName : null);

        return QuoteResponseNormalizer::normalizeEvents($events);
    }

    public function testConnection(): ConnectionResultDTO
    {
        try {
            $result = $this->service()->testConnection();

            return new ConnectionResultDTO(
                ok: (bool) ($result['ok'] ?? false),
                provider: $this->providerKey(),
                environment: (string) ($result['mode'] ?? $this->account->environmentMode()),
                message: 'Conexión correcta con SkydropX.',
                details: $result,
            );
        } catch (\Throwable $e) {
            return new ConnectionResultDTO(
                ok: false,
                provider: $this->providerKey(),
                environment: $this->account->environmentMode(),
                message: $e->getMessage(),
            );
        }
    }
}
