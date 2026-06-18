<?php

namespace App\Services\Carriers\Drivers;

use App\DTOs\QuoteResultDTO;
use App\Services\Carriers\Contracts\CarrierInterface;

class ZRDriver implements CarrierInterface
{
    public function quote(array $payload): array
    {
        return [
            new QuoteResultDTO(
                carrierId: 3,
                carrier: 'FedEx',
                providerId: null,
                provider: 'ZR',
                serviceCode: 'FEDEX_EXPRESS',
                service: 'FedEx Express',
                cost: 220,
                salePrice: 0,
                deliveryDays: 1,
                currency: 'MXN',
                badge: 'Mejor precio',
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
