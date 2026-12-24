<?php

namespace App\Services\Carriers\Drivers;

use App\Models\CarrierAccount;
use App\Services\Carriers\Contracts\CarrierInterface;
use App\Services\Carriers\DTOs\QuoteResultDTO;
use App\Services\Carriers\TariffCatalog;

/**
 * Cotizador por tarifa base. Calcula el precio de cada servicio según el peso
 * facturable, el tipo de envío (nacional o internacional) y el tipo de paquete.
 */
class TariffDriver implements CarrierInterface
{
    public function __construct(protected CarrierAccount $account) {}

    public function quote(array $payload): array
    {
        $profile = TariffCatalog::for($this->account->carrier);

        if (! $profile) {
            return [];
        }

        $weight = max((float) ($payload['weight'] ?? 1), 0.1);
        $length = (float) ($payload['length'] ?? 0);
        $width = (float) ($payload['width'] ?? 0);
        $height = (float) ($payload['height'] ?? 0);
        $volumetric = ($length > 0 && $width > 0 && $height > 0) ? ($length * $width * $height) / 5000 : 0;
        $billable = max($weight, $volumetric, 0.1);
        $billable = ceil($billable * 10) / 10;

        $intl = strtoupper((string) ($payload['origin_country'] ?? 'MX')) !== strtoupper((string) ($payload['destination_country'] ?? 'MX'));
        $multiplier = $intl ? (float) ($profile['intl_multiplier'] ?? 1.5) : 1.0;

        $packageType = strtolower((string) ($payload['package_type'] ?? ''));
        $typeFactor = 1.0;
        if (str_contains($packageType, 'sobre')) {
            $typeFactor = 0.8;
        } elseif (str_contains($packageType, 'pallet') || str_contains($packageType, 'tarima')) {
            $typeFactor = 1.35;
        }

        $deliveryType = (string) ($payload['delivery_type'] ?? 'domicilio');
        $deliveryFactor = $deliveryType === 'sucursal' ? 0.92 : 1.0;

        $results = [];
        $sourceSuffix = $this->account->carrier === 'zr_soluciones' ? ' (By ZR Soluciones)' : '';

        foreach ($profile['services'] as $service) {
            $price = ((float) $service['base'] + ((float) $service['per_kg'] * $billable)) * $multiplier * $typeFactor * $deliveryFactor;
            $price = round(max((float) ($service['min'] ?? 0), $price), 2);
            $eta = (int) $service['eta_hours'];

            $results[] = new QuoteResultDTO(
                carrier: $this->account->name,
                service: $service['name'].$sourceSuffix,
                price: $price,
                delivery_time: $eta <= 24 ? $eta.' h' : ceil($eta / 24).' días',
                delivery_type: $service['mode'],
                badge: $service['badge'] ?? null,
                logo: null,
                metadata: [
                    'carrier_account_id' => $this->account->id,
                    'carrier' => $this->account->carrier,
                    'billable_weight' => $billable,
                    'shipment_type' => $intl ? 'internacional' : 'nacional',
                ],
                mode: $service['mode'],
                eta_hours: $eta,
                sla: $this->sla($eta),
                badge_type: $service['badge_type'] ?? 'best',
                logo_class: $this->account->logoClass()
            );
        }

        return $results;
    }

    protected function sla(int $etaHours): string
    {
        if ($etaHours <= 12) {
            return 'Hoy';
        }

        if ($etaHours <= 24) {
            return 'Mañana 18:00';
        }

        if ($etaHours <= 48) {
            return 'En 2 días';
        }

        return 'En '.ceil($etaHours / 24).' días';
    }

    public function createShipment(array $payload): array
    {
        return [];
    }

    public function track(string $trackingNumber): array
    {
        return [];
    }
}
