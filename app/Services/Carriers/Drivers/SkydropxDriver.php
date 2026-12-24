<?php

namespace App\Services\Carriers\Drivers;

use App\Models\CarrierAccount;
use App\Services\Carriers\Contracts\CarrierInterface;
use App\Services\Carriers\DTOs\QuoteResultDTO;
use App\Services\Carriers\SkydropxService;

/**
 * Paquetería SkydropX: cotiza, crea envíos y rastrea a través de su API.
 * Es un carrier propio; no comparte tarifas locales ni código con los demás.
 */
class SkydropxDriver implements CarrierInterface
{
    protected SkydropxService $service;

    public function __construct(protected CarrierAccount $account)
    {
        $this->service = new SkydropxService($account);
    }

    public function quote(array $payload): array
    {
        if (! $this->service->hasCredentials()) {
            return [];
        }

        $rates = $this->service->quote($payload);
        $results = [];

        foreach ($rates as $rate) {
            $days = $rate['days'] ?: 2;
            $etaHours = max(1, (int) $days * 24);
            $serviceName = $rate['provider'] === $rate['service']
                ? $rate['service']
                : $rate['provider'].' - '.$rate['service'];

            $results[] = new QuoteResultDTO(
                carrier: $this->account->name,
                service: $serviceName,
                price: (float) $rate['total'],
                delivery_time: $days <= 1 ? '24 h' : $days.' días',
                delivery_type: $this->modeFor($serviceName),
                badge: $this->service->isSandbox() ? 'Sandbox' : 'SkydropX',
                logo: null,
                metadata: [
                    'carrier_account_id' => $this->account->id,
                    'carrier' => $this->account->carrier,
                    'skydropx_quotation_id' => $rate['quotation_id'],
                    'skydropx_rate_id' => $rate['rate_id'],
                    'skydropx_carrier_name' => $rate['carrier_name'],
                    'skydropx_provider' => $rate['provider'],
                    'skydropx_mode' => $this->service->isSandbox() ? 'sandbox' : 'production',
                ],
                mode: $this->modeFor($serviceName),
                eta_hours: $etaHours,
                sla: $days <= 1 ? 'Mañana' : 'En '.$days.' días',
                currency: $rate['currency'] ?: 'MXN',
                badge_type: $days <= 1 ? 'fast' : 'best',
                logo_class: $this->account->logoClass()
            );
        }

        return $results;
    }

    protected function modeFor(string $serviceName): string
    {
        $lower = mb_strtolower($serviceName);

        foreach (['express', 'aéreo', 'aereo', 'overnight', 'priority', 'next day', 'same day', 'air'] as $needle) {
            if (str_contains($lower, $needle)) {
                return 'Aéreo';
            }
        }

        return 'Terrestre';
    }

    public function createShipment(array $payload): array
    {
        return $this->service->createShipment($payload);
    }

    public function track(string $trackingNumber): array
    {
        return $this->service->track($trackingNumber);
    }
}
