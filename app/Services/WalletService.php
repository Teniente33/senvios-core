<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class WalletService
{
    public function credit(
        Wallet $wallet,
        float $amount,
        string $type,
        ?string $notes = null
    )
    {
        return DB::transaction(function () use (
            $wallet,
            $amount,
            $type,
            $notes
        ) {

            $before = $wallet->balance;

            $after = $before + $amount;

            $wallet->update([
                'balance' => $after
            ]);

            return WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'created_by' => auth()->id(),
                'type' => $type,
                'direction' => 'credit',
                'currency'  => $wallet->currency,
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'notes' => $notes,
            ]);
        });
    }

    public function debit(
        Wallet $wallet,
        float $amount,
        string $type,
        ?string $notes = null
    )
    {
        return DB::transaction(function () use (
            $wallet,
            $amount,
            $type,
            $notes
        ) {

            if ($wallet->balance < $amount) {

                throw new \Exception(
                    'Saldo insuficiente'
                );
            }

            $before = $wallet->balance;

            $after = $before - $amount;

            $wallet->update([
                'balance' => $after
            ]);

            return WalletTransaction::create([

                'wallet_id' => $wallet->id,

                'created_by' => auth()->id(),

                'type' => $type,

                'direction' => 'debit',

                'currency' => $wallet->currency,

                'amount' => $amount,

                'balance_before' => $before,

                'balance_after' => $after,

                'notes' => $notes,
            ]);
        });
    }
}
