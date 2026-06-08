<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Wallet;
use App\Models\WalletRecharge;
use App\Models\WalletTransaction;
use App\Observers\WalletObserver;
use App\Observers\WalletRechargeObserver;
use App\Observers\WalletTransactionObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Wallet::observe(WalletObserver::class);
        WalletRecharge::observe(WalletRechargeObserver::class);
        WalletTransaction::observe(WalletTransactionObserver::class);
    }
}
