<?php

namespace App\Services\Carriers;

class ZRService
{
    public function quote(array $data): array
    {
        return [

            [
                'carrier' => 'ZR Express',
                'service' => 'Aéreo Express',

                'price' => 299,

                'delivery_time' => '24h',

                'type' => 'Domicilio',

                'badge' => 'Mejor precio',

                'logo' => 'https://placehold.co/80x40'

            ],

            [
                'carrier' => 'ZR Express',
                'service' => 'Terrestre',

                'price' => 220,

                'delivery_time' => '2-3 días',

                'type' => 'Sucursal',

                'badge' => 'Económico',

                'logo' => 'https://placehold.co/80x40'

            ]

        ];
    }
}
