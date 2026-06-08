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
        ?string $notes = null,
        ?string $reference = null,
        ?string $method = null,
        ?array $metadata = null
    ) {
        return DB::transaction(function () use (
            $wallet,
            $amount,
            $type,
            $notes,
            $reference,
            $method,
            $metadata
        ) {
            $wallet->refresh();

            $before = (float) $wallet->balance;
            $after = $before + $amount;

            $wallet->update([
                'balance' => $after,
            ]);

            return WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'created_by' => auth()->id(),
                'type' => $type,
                'direction' => 'credit',
                'currency' => $wallet->currency,
                'method' => $method,
                'reference' => $reference,
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'notes' => $notes,
                'metadata' => $metadata,
            ]);
        });
    }

    public function debit(
        Wallet $wallet,
        float $amount,
        string $type,
        ?string $notes = null,
        ?string $reference = null,
        ?string $method = null,
        ?array $metadata = null
    ) {
        return DB::transaction(function () use (
            $wallet,
            $amount,
            $type,
            $notes,
            $reference,
            $method,
            $metadata
        ) {
            $wallet->refresh();

            if ((float) $wallet->balance < $amount) {
                throw new \Exception(
                    'Saldo insuficiente'
                );
            }

            $before = (float) $wallet->balance;
            $after = $before - $amount;

            $wallet->update([
                'balance' => $after,
            ]);

            return WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'created_by' => auth()->id(),
                'type' => $type,
                'direction' => 'debit',
                'currency' => $wallet->currency,
                'method' => $method,
                'reference' => $reference,
                'amount' => $amount,
                'balance_before' => $before,
                'balance_after' => $after,
                'notes' => $notes,
                'metadata' => $metadata,
            ]);
        });
    }
}
