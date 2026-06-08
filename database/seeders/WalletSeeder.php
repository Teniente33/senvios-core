<?php

namespace Database\Seeders;

use App\Models\Wallet;
use Illuminate\Database\Seeder;

class WalletSeeder extends Seeder
{
    public function run(): void
    {
        Wallet::firstOrCreate(
            [
                'wallet_number' => 'WALLET-000001'
            ],
            [
                'name' => 'Wallet Principal',
                'currency' => 'MXN',
                'balance' => 0,
                'status' => 'active',
            ]
        );
    }
}
