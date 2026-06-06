<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Carrier;

class CarrierSeeder extends Seeder
{
    public function run(): void
    {
        $carriers = [

            [
                'name' => 'ZR Soluciones',
                'slug' => 'zr',
                'logo_path' => 'assets/carriers/zr.png',
                'carrier_type' => 'courier',
                'status' => 'active',
            ],

            [
                'name' => 'FedEx',
                'slug' => 'fedex',
                'logo_path' => 'assets/carriers/fedex.png',
                'carrier_type' => 'courier',
                'status' => 'active',
            ],

            [
                'name' => 'DHL',
                'slug' => 'dhl',
                'logo_path' => 'assets/carriers/dhl.png',
                'carrier_type' => 'courier',
                'status' => 'active',
            ],

            [
                'name' => 'Estafeta',
                'slug' => 'estafeta',
                'logo_path' => 'assets/carriers/estafeta.png',
                'carrier_type' => 'courier',
                'status' => 'active',
            ],

            [
                'name' => 'UPS',
                'slug' => 'ups',
                'logo_path' => 'assets/carriers/ups.png',
                'carrier_type' => 'courier',
                'status' => 'active',
            ],

            [
                'name' => 'Paquetexpress',
                'slug' => 'paquetexpress',
                'logo_path' => 'assets/carriers/paquetexpress.png',
                'carrier_type' => 'courier',
                'status' => 'active',
            ],

            [
                'name' => 'SkydropX',
                'slug' => 'skydropx',
                'logo_path' => 'assets/carriers/skydropx.png',
                'carrier_type' => 'courier',
                'status' => 'active',
            ],

            [
                'name' => 'Copa Cargo',
                'slug' => 'copa-cargo',
                'logo_path' => 'assets/carriers/copacargo.png',
                'carrier_type' => 'cargo',
                'status' => 'active',
            ],

            [
                'name' => 'Copa Courier',
                'slug' => 'copa-courier',
                'logo_path' => 'assets/carriers/copacourier.png',
                'carrier_type' => 'airline',
                'status' => 'active',
            ],

        ];

        foreach ($carriers as $carrier) {

            Carrier::updateOrCreate(
                ['slug' => $carrier['slug']],
                $carrier
            );

        }
    }
}
