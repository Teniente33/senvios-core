<?php

namespace App\Observers;

use App\Models\WalletRecharge;
use App\Services\NumberingService;

class WalletRechargeObserver
{
    public function created(WalletRecharge $walletRecharge): void
    {
        if (! $walletRecharge->recharge_number) {
            $walletRecharge->update([
                'recharge_number' => app(NumberingService::class)
                    ->next('wallet_recharge'),
            ]);
        }
    }
}
