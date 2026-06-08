<?php

namespace App\Observers;

use App\Models\WalletTransaction;
use App\Services\NumberingService;

class WalletTransactionObserver
{
    public function creating(WalletTransaction $walletTransaction): void
    {
        if (! $walletTransaction->transaction_number) {
            $walletTransaction->transaction_number =
                app(NumberingService::class)->next('wallet_transaction');
        }
    }
}
