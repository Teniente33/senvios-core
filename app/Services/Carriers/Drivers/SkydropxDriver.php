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

    public function __construct(protected CarrierAccount $account, ?SkydropxService $service = null)
    {
        $this->service = $service ?? new SkydropxService($account);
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
            $provider = trim((string) ($rate['provider'] ?? 'SkydropX')) ?: 'SkydropX';
            $providerKey = (string) ($rate['provider_key'] ?? '');
            $serviceName = trim((string) ($rate['service'] ?? 'Servicio')) ?: 'Servicio';

            // "Paquete Express Second Day (By Skydropx)" o "DHL Express (By Skydropx)".
            $serviceBase = mb_stripos($serviceName, $provider) === 0
                ? $serviceName
                : trim($provider.' '.$serviceName);
            $serviceLabel = $this->withSource($serviceBase);

            $results[] = new QuoteResultDTO(
                carrier: $provider,
                service: $serviceLabel,
                price: (float) $rate['total'],
                delivery_time: $days <= 1 ? '24 h' : $days.' días',
                delivery_type: $this->modeFor($serviceName),
                badge: $this->service->isSandbox() ? 'Sandbox' : 'SkydropX',
                logo: null,
                metadata: [
                    'carrier_account_id' => $this->account->id,
                    'carrier' => $this->account->carrier,
                    'quote_source' => 'skydropx',
                    'skydropx_quotation_id' => $rate['quotation_id'],
                    'skydropx_rate_id' => $rate['rate_id'],
                    'skydropx_carrier_name' => $rate['carrier_name'],
                    'skydropx_provider' => $provider,
                    'skydropx_provider_key' => $providerKey,
                    'skydropx_service_name' => $serviceName,
                    'skydropx_mode' => $this->service->isSandbox() ? 'sandbox' : 'production',
                ],
                mode: $this->modeFor($serviceName),
                eta_hours: $etaHours,
                sla: $days <= 1 ? 'Mañana' : 'En '.$days.' días',
                currency: $rate['currency'] ?: 'MXN',
                badge_type: $days <= 1 ? 'fast' : 'best',
                logo_class: $this->logoClassFor($providerKey)
            );
        }

        return $results;
    }

    /**
     * Agrega el origen de la cotización al nombre del servicio.
     */
    protected function withSource(string $service): string
    {
        $source = trim((string) config('services.skydropx.label_source', 'Skydropx'));

        if ($source === '' || mb_stripos($service, '(By '.$source.')') !== false) {
            return $service;
        }

        return $service.' (By '.$source.')';
    }

    /**
     * Logo de la paquetería real del rate (FedEx, DHL, UPS, Estafeta...).
     */
    protected function logoClassFor(string $providerKey): string
    {
        $map = [
            'fedex' => 'logo-fedex',
            'dhl' => 'logo-dhl',
            'ups' => 'logo-ups',
            'estafeta' => 'logo-estafeta',
            'paquete_express' => 'logo-paq',
            '99minutos' => 'logo-99min',
            'sandex' => 'logo-sandex',
            'punto_post' => 'logo-puntopost',
            'tres_guerras' => 'logo-tresguerras',
            'lalamove' => 'logo-lalamove',
            'pullman' => 'logo-pullman',
            'afimex' => 'logo-afimex',
            'coordi' => 'logo-coordi',
            'estrella_blanca' => 'logo-estrellablanca',
            'yaslan' => 'logo-yaslan',
            'ampm' => 'logo-ampm',
        ];

        return $map[$providerKey] ?? $this->account->logoClass();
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
