<?php

namespace App\Services\Carriers\Drivers;

use App\Models\CarrierAccount;
use App\Services\Carriers\Contracts\CarrierInterface;
use App\Services\Carriers\DTOs\QuoteResultDTO;

class FedExDriver implements CarrierInterface
{
    public function __construct(protected CarrierAccount $account) {}

    public function quote(array $payload): array
    {
        return [
            new QuoteResultDTO(
                carrier: $this->account->name,
                service: 'Priority Overnight',
                price: 490,
                delivery_time: '24h',
                delivery_type: 'Express',
                badge: 'Premium',
                logo: 'fedex.png',
                metadata: ['carrier_account_id' => $this->account->id, 'carrier' => $this->account->carrier],
                mode: 'Aéreo',
                eta_hours: 24,
                sla: 'Mañana 09:00',
                badge_type: 'fast',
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
