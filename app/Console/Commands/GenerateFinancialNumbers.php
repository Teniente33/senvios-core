<?php

namespace App\Console\Commands;

use App\Models\Wallet;
use App\Models\WalletRecharge;
use App\Models\WalletTransaction;
use App\Services\NumberingService;
use Illuminate\Console\Command;

class GenerateFinancialNumbers extends Command
{
    protected $signature = 'financial:generate-numbers';

    protected $description = 'Genera números públicos para wallets, recargas y transacciones existentes';

    public function handle(NumberingService $numbering): int
    {
        $this->info('Generando números públicos de Wallet...');

        Wallet::whereNull('wallet_number')
            ->orderBy('id')
            ->chunkById(100, function ($wallets) use ($numbering) {
                foreach ($wallets as $wallet) {
                    $wallet->update([
                        'wallet_number' => $numbering->next('wallet'),
                    ]);
                }
            });

        $this->info('Generando números públicos de Recargas...');

        WalletRecharge::whereNull('recharge_number')
            ->orderBy('id')
            ->chunkById(100, function ($recharges) use ($numbering) {
                foreach ($recharges as $recharge) {
                    $recharge->update([
                        'recharge_number' => $numbering->next('wallet_recharge'),
                    ]);
                }
            });

        $this->info('Generando números públicos de Transacciones...');

        WalletTransaction::whereNull('transaction_number')
            ->orderBy('id')
            ->chunkById(100, function ($transactions) use ($numbering) {
                foreach ($transactions as $transaction) {
                    $transaction->update([
                        'transaction_number' => $numbering->next('wallet_transaction'),
                    ]);
                }
            });

        $this->info('Numeración financiera generada correctamente.');

        return Command::SUCCESS;
    }
}
