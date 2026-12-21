<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('carrier_accounts') || DB::table('carrier_accounts')->count() === 0) {
            return;
        }

        $carriers = [
            'senvios' => 'Senvios',
            'dhl' => 'DHL',
            'fedex' => 'FedEx',
            'ups' => 'UPS',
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
        ];

        $now = now();

        foreach ($carriers as $carrier => $label) {
            $exists = DB::table('carrier_accounts')->where('carrier', $carrier)->exists();

            if ($exists) {
                continue;
            }

            DB::table('carrier_accounts')->insert([
                'name' => $label,
                'carrier' => $carrier,
                'api_key' => null,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        // No reversible: las cuentas creadas pueden tener envíos o cotizaciones.
    }
};
