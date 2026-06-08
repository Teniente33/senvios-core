<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Models\Wallet;
use App\Models\WalletRecharge;
use App\Models\WalletTransaction;
use App\Http\Controllers\Controller;

use App\Services\FinanceAnalyticsService;

class FinanceController extends Controller
{
    public function dashboard(FinanceAnalyticsService $analytics)
    {
        $stats = $analytics->stats();

        return view('admin.finance.dashboard', compact('stats'));
    }

    public function wallets(Request $request)
    {
        $stats = [
            'total_wallets' => Wallet::count(),

            'active_wallets' => Wallet::where('status', 'active')->count(),

            'total_balance' => Wallet::sum('balance'),

            'total_credits' => WalletTransaction::where('direction', 'credit')
                ->sum('amount'),

            'total_debits' => WalletTransaction::where('direction', 'debit')
                ->sum('amount'),

            'pending_recharges' => WalletRecharge::where('status', 'pending')
                ->count(),

            'pending_amount' => WalletRecharge::where('status', 'pending')
                ->sum('amount'),
        ];

        $wallets = Wallet::query()
            ->with([
                'user.roles',
                'latestRechargeTransaction',
                'latestTransaction',
            ])
            ->withCount([
                'transactions as movements_count',
                'recharges as recharge_requests_count',
                'recharges as pending_recharges_count' => function ($query) {
                    $query->where('status', 'pending');
                },
            ])
            ->withSum([
                'transactions as credits_total' => function ($query) {
                    $query->where('direction', 'credit');
                },
            ], 'amount')
            ->withSum([
                'transactions as debits_total' => function ($query) {
                    $query->where('direction', 'debit');
                },
            ], 'amount')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($query) use ($search) {
                    $query->where('wallet_number', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view(
            'admin.finance.wallets',
            compact('wallets', 'stats')
        );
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
