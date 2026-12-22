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
            'jyt' => 'J&T Express',
            'carssa' => 'Carssa',
            'zr_soluciones' => 'ZR Soluciones',
            'skydropx' => 'SkydropX',
        ];

        $now = now();

        foreach ($carriers as $carrier => $name) {
            if (DB::table('carrier_accounts')->where('carrier', $carrier)->exists()) {
                continue;
            }

            DB::table('carrier_accounts')->insert([
                'name' => $name,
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
        // No reversible: las cuentas creadas pueden tener cotizaciones o envíos.
    }
};
