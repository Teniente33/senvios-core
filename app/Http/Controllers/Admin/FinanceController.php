<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Services\FinanceAnalyticsService;

class FinanceController extends Controller
{
    public function dashboard(FinanceAnalyticsService $analytics)
    {
        $stats = $analytics->stats();

        return view('admin.finance.dashboard', compact('stats'));
    }

    public function wallets()
    {
        $wallets = Wallet::with(['user', 'transactions'])
            ->latest()
            ->paginate(20);

        return view('admin.finance.wallets', compact('wallets'));
    }

    public function showWallet(Wallet $wallet)
    {
        $wallet->load(['user', 'transactions' => function ($query) {
            $query->latest();
        }]);

        $transactions = $wallet->transactions()
            ->latest()
            ->paginate(25);

        return view('admin.finance.show', compact('wallet', 'transactions'));
    }
}
