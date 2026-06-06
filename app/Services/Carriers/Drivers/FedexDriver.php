<?php

namespace App\Services\Carriers\Drivers;

use App\Services\Carriers\Contracts\CarrierInterface;
use App\Services\Carriers\DTOs\QuoteResultDTO;

class FedexDriver implements CarrierInterface
{
    public function quote(array $payload): array
    {
        return [[

            'carrier' => 'FedEx',
            'service' => 'Priority Overnight',
            'price' => 490,
            'currency' => 'MXN',
            'eta' => '24h',
            'code' => 'FEDEX_PRIORITY'

        ]];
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
