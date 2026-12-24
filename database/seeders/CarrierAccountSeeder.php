<?php

namespace Database\Seeders;

use App\Models\CarrierAccount;
use Illuminate\Database\Seeder;

class CarrierAccountSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'senvios' => 'Senvios Principal',
            'dhl' => 'DHL Home1',
            'fedex' => 'FedEx Principal',
            'ups' => 'UPS Principal',
            'estafeta' => 'Estafeta',
            'paquete_express' => 'Paquete Express',
            '99minutos' => '99 minutos',
            'sandex' => 'Sandex',
            'punto_post' => 'Punto Post',
            'tres_guerras' => 'Tres Guerras',
            'lalamove' => 'Lalamove',
            'pullman' => 'Pullman',
            'afimex' => 'Afimex',
            'coordi' => 'Coordi',
            'estrella_blanca' => 'Estrella Blanca',
            'yaslan' => 'Yaslan',
            'ampm' => 'ampm',
            'skydropx' => 'SkydropX',
        ];

        foreach ($names as $carrier => $name) {
            $exists = CarrierAccount::where('carrier', $carrier)->exists();

            if (! $exists) {
                CarrierAccount::create([
                    'name' => $name,
                    'carrier' => $carrier,
                    'is_active' => true,
                ]);
            }
        }
    }
}
