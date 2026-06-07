<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalletService
{
    public function credit(
        Wallet $wallet,
        float $amount,
        string $type = 'credit',
        ?string $description = null
    ): WalletTransaction {

        return DB::transaction(function () use (
            $wallet,
            $amount,
            $type,
            $description
        ) {

            $before = $wallet->balance;

            $after = $before + $amount;

            $wallet->update([
                'balance' => $after
            ]);

            return WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'created_by' => auth()->id(),
                'transaction_number' => strtoupper(Str::random(16)),
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'description' => $description
            ]);
        });
    }
}
