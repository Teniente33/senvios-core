<?php

namespace App\Services\Carriers\Drivers;

use App\Services\Carriers\Contracts\CarrierInterface;
class CopaCourierDriver
{
    public function quote(array $payload): array
    {
        return [

            [
                'carrier' => 'Copa Courier',
                'service' => 'Courier Express',
                'price' => 990,
                'currency' => 'MXN',
                'eta' => '24-72h'
            ]

        ];
    }
}
