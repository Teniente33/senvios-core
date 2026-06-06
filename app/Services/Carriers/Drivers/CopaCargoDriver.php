<?php

namespace App\Services\Carriers\Drivers;

use App\Services\Carriers\Contracts\CarrierInterface;
class CopaCargoDriver
{
    public function quote(array $payload): array
    {
        return [

            [
                'carrier' => 'Copa Cargo',
                'service' => 'Air Cargo',
                'price' => 1250,
                'currency' => 'MXN',
                'eta' => '1-3 días'
            ]

        ];
    }
}
