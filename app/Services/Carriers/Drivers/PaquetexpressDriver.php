<?php

namespace App\Services\Carriers\Drivers;

use App\Services\Carriers\Contracts\CarrierInterface;
class PaquetexpressDriver
{
    public function quote(array $payload): array
    {
        return [

            [
                'carrier' => 'Paquetexpress',
                'service' => 'Standard',
                'price' => 260,
                'currency' => 'MXN',
                'eta' => '2-5 días'
            ]

        ];
    }
}
