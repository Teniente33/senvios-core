<?php

namespace Database\Seeders;

use App\Models\CarrierAccount;
use Illuminate\Database\Seeder;

class CarrierAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['name' => '123Vuela Principal', 'carrier' => '123vuela', 'api_key' => null],
            ['name' => 'FedEx Principal', 'carrier' => 'fedex', 'api_key' => null],
            ['name' => 'DHL Home1', 'carrier' => 'dhl', 'api_key' => 'demo-dhl-home1'],
            ['name' => 'UPS Principal', 'carrier' => 'ups', 'api_key' => null],
        ];

        foreach ($accounts as $account) {
            CarrierAccount::firstOrCreate(['name' => $account['name']], $account + ['is_active' => true]);
        }
    }
}
