<?php

namespace App\Services\Carriers\Drivers;

use App\DTOs\QuoteResultDTO;
use App\Services\Carriers\Contracts\CarrierInterface;

class FedExDriver implements CarrierInterface
{
    public function quote(array $payload): array
    {
        return [
            new QuoteResultDTO(
                carrierId: 3,
                carrier: 'FedEx',
                providerId: null,
                provider: 'Direct',
                serviceCode: 'PRIORITY_OVERNIGHT',
                service: 'Priority Overnight',
                cost: 490,
                salePrice: 0,
                deliveryDays: 1,
                currency: 'MXN',
                badge: 'Premium',
                logo: 'fedex.png'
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
