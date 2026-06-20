<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PricingSettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pricing_settings')->insert([

            'default_currency' => 'MXN',

            'exchange_spread' => 1.03,

            'fuel_percent' => 0,

            'insurance_percent' => 10,

            'active' => true,

            'created_at' => now(),

            'updated_at' => now(),

        ]);
    }
}
