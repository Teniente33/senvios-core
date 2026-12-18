<?php

namespace App\Services\Carriers\Drivers;

use App\Models\CarrierAccount;
use App\Services\Carriers\Contracts\CarrierInterface;
use App\Services\Carriers\DTOs\QuoteResultDTO;

class UPSDriver implements CarrierInterface
{
    public function __construct(protected CarrierAccount $account) {}

    public function quote(array $payload): array
    {
        return [
            new QuoteResultDTO(
                carrier: $this->account->name,
                service: 'UPS Standard',
                price: 350,
                delivery_time: '48h',
                delivery_type: 'Terrestre',
                badge: 'Estándar',
                logo: 'ups.png',
                metadata: ['carrier_account_id' => $this->account->id, 'carrier' => $this->account->carrier],
                mode: 'Terrestre',
                eta_hours: 48,
                sla: 'Pasado mañana 18:00',
                badge_type: 'best',
                logo_class: $this->account->logoClass()
            ),
        ];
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
