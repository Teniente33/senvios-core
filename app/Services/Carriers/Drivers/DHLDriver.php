<?php

namespace App\Services\Carriers\Drivers;

use App\Services\Carriers\Contracts\CarrierInterface;
class DHLDriver
{
    public function quote(array $payload): array
    {
        return [

            [
                'carrier' => 'DHL',
                'service' => 'Express Worldwide',
                'price' => 540,
                'currency' => 'MXN',
                'eta' => '24-48h'
            ]

        ];
    }
}
