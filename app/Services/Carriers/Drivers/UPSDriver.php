<?php


    namespace App\Services\Carriers\Drivers;

    use App\Services\Carriers\Contracts\CarrierInterface;
    class UPSDriver
    {
        public function quote(array $payload): array
        {
            return [

                [
                    'carrier' => 'UPS',
                    'service' => 'Saver',
                    'price' => 520,
                    'currency' => 'MXN',
                    'eta' => '24-48h'
                ]

            ];
        }
    }
