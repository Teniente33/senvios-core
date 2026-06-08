<?php

namespace App\Observers;

use App\Models\Wallet;
use App\Services\NumberingService;

class WalletObserver
{
    public function created(Wallet $wallet): void
    {
        if (! $wallet->wallet_number) {
            $wallet->update([
                'wallet_number' => app(NumberingService::class)
                    ->next('wallet'),
            ]);
        }

        if (! $wallet->name) {
            $wallet->update([
                'name' => 'Wallet Principal',
            ]);
        }
    }
}
