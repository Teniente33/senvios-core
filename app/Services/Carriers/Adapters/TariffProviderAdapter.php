<?php

namespace App\Services\Carriers\Adapters;

use App\Models\CarrierAccount;
use App\Services\Carriers\Contracts\CarrierAdapterInterface;
use App\Services\Carriers\DTOs\CancelResultDTO;
use App\Services\Carriers\DTOs\ConnectionResultDTO;
use App\Services\Carriers\DTOs\CoverageRequestDTO;
use App\Services\Carriers\DTOs\CoverageResultDTO;
use App\Services\Carriers\DTOs\LabelRequestDTO;
use App\Services\Carriers\DTOs\LabelResultDTO;
use App\Services\Carriers\DTOs\QuoteRequestDTO;
use App\Services\Carriers\DTOs\QuoteResultDTO;
use App\Services\Carriers\Drivers\TariffDriver;
use App\Services\Carriers\TariffCatalog;
use Illuminate\Support\Str;

/**
 * Adaptador para paqueterías que cotizan con el motor de precios local
 * (TariffCatalog + TariffDriver). Reutiliza el cálculo existente sin
 * duplicarlo. Las categorías ground y own_logistics soportan guía y
 * cancelación locales; las directas quedan solo en cotización hasta
 * integrar su API real (sin inventar endpoints).
 */
class TariffProviderAdapter extends AbstractAdapter
{
    public function category(): string
    {
        return (string) config('carriers.providers.'.$this->providerKey().'.category', 'direct');
    }

    public function capabilities(): array
    {
        $defaults = [
            CarrierAdapterInterface::CAP_QUOTE,
            CarrierAdapterInterface::CAP_COVERAGE,
            CarrierAdapterInterface::CAP_TEST,
        ];

        if (in_array($this->category(), ['ground', 'own_logistics'], true)) {
            $defaults[] = CarrierAdapterInterface::CAP_LABEL;
            $defaults[] = CarrierAdapterInterface::CAP_CANCEL;
        }

        return $this->resolveCapabilities($defaults);
    }

    /**
     * @return array<int, QuoteResultDTO>
     */
    public function quote(QuoteRequestDTO $request): array
    {
        if (! $this->supports(CarrierAdapterInterface::CAP_QUOTE)) {
            return [];
        }

        $results = (new TariffDriver($this->account))->quote($request->toArray());

        foreach ($results as $result) {
            $result->metadata = array_merge($result->metadata, [
                'provider' => $this->providerKey(),
                'category' => $this->category(),
                'quote_source' => 'tariff',
                'environment' => $this->account->environmentMode(),
            ]);
        }

        return $results;
    }

    public function coverage(CoverageRequestDTO $request): CoverageResultDTO
    {
        if (! $this->supports(CarrierAdapterInterface::CAP_COVERAGE)) {
            return new CoverageResultDTO(false, 'Cobertura no habilitada para esta cuenta.');
        }

        $profile = TariffCatalog::for((string) $this->account->carrier);

        if (! $profile || empty($profile['services'])) {
            return new CoverageResultDTO(false, 'Sin tarifas configuradas para esta paquetería.');
        }

        $international = strtoupper($request->originCountry) !== strtoupper($request->destinationCountry);

        if ($international && (float) ($profile['intl_multiplier'] ?? 0) <= 0) {
            return new CoverageResultDTO(false, 'La paquetería no tiene tarifa internacional configurada.');
        }

        return new CoverageResultDTO(
            covered: true,
            message: $international ? 'Cobertura internacional por tarifa base.' : 'Cobertura nacional por tarifa base.',
            serviceLevel: $international ? 'internacional' : 'nacional',
            details: [
                'provider' => $this->providerKey(),
                'services' => count($profile['services']),
                'origin' => $request->originCountry,
                'destination' => $request->destinationCountry,
            ],
        );
    }

    public function createLabel(LabelRequestDTO $request): LabelResultDTO
    {
        if (! $this->supports(CarrierAdapterInterface::CAP_LABEL)) {
            $this->unsupported(CarrierAdapterInterface::CAP_LABEL);
        }

        $tracking = trim((string) ($request->payload['tracking_number'] ?? ''));

        if ($tracking === '') {
            $tracking = 'SNV'.strtoupper(Str::random(9));
        }

        return new LabelResultDTO(
            provider: $this->providerKey(),
            externalId: 'LOCAL-'.$tracking,
            trackingNumber: $tracking,
            masterTrackingNumber: $tracking,
            labelUrl: null,
            trackingUrl: null,
            status: 'created',
            local: true,
            raw: ['source' => 'local', 'provider' => $this->providerKey()],
        );
    }

    public function cancelLabel(string $externalId, array $context = []): CancelResultDTO
    {
        if (! $this->supports(CarrierAdapterInterface::CAP_CANCEL)) {
            $this->unsupported(CarrierAdapterInterface::CAP_CANCEL);
        }

        return new CancelResultDTO(
            cancelled: true,
            status: 'cancelled',
            message: 'Cancelación local registrada.',
            raw: ['provider' => $this->providerKey(), 'external_id' => $externalId],
        );
    }

    public function testConnection(): ConnectionResultDTO
    {
        $profile = TariffCatalog::for((string) $this->account->carrier);

        if (! $profile) {
            return new ConnectionResultDTO(
                ok: false,
                provider: $this->providerKey(),
                environment: $this->account->environmentMode(),
                message: 'Sin perfil de tarifas para esta paquetería.',
            );
        }

        return new ConnectionResultDTO(
            ok: true,
            provider: $this->providerKey(),
            environment: $this->account->environmentMode(),
            message: 'Tarifa local configurada ('.$this->category().').',
            details: [
                'category' => $this->category(),
                'services' => count($profile['services'] ?? []),
                'capabilities' => $this->capabilities(),
            ],
        );
    }
}
