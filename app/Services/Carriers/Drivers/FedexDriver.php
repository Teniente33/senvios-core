<?php

namespace App\Services\Carriers\Drivers;

use App\Services\Carriers\Contracts\CarrierInterface;
use App\Services\Carriers\DTOs\QuoteResultDTO;

class FedExDriver implements CarrierInterface
{
    public function quote(array $payload): array
    {
        return [

            new QuoteResultDTO(

                carrier: 'FedEx',

                service: 'Priority Overnight',

                price: 490,

                delivery_time: '24h',

                delivery_type: 'Express',

                badge: 'Premium',

                logo: 'fedex.png'

            )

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
