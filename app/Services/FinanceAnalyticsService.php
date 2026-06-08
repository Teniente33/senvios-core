<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\WalletTransaction;

class FinanceAnalyticsService
{
    public function stats(): array
    {
        return [

            'wallets_count' =>
                Wallet::count(),

            'active_wallets' =>
                Wallet::where(
                    'status',
                    'active'
                )->count(),

            'total_balance' =>
                Wallet::sum('balance'),

            'total_credits' =>
                WalletTransaction::where(
                    'direction',
                    'credit'
                )->sum('amount'),

            'total_debits' =>
                WalletTransaction::where(
                    'direction',
                    'debit'
                )->sum('amount'),
        ];
    }
}
