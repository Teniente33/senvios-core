<?php

namespace App\Http\Controllers;

use App\Services\Wallet\WalletService;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index(Request $request, WalletService $wallets)
    {
        $user = $request->user();
        $wallet = $wallets->walletFor($user);

        $transactions = $wallet->transactions()->latest()->take(30)->get();
        $recharges = $wallet->recharges()->latest()->take(20)->get();
        $pendingRecharge = $wallet->recharges()->where('status', 'pending')->latest()->first();

        return view('wallet.index', [
            'wallet' => $wallet,
            'transactions' => $transactions,
            'recharges' => $recharges,
            'pendingRecharge' => $pendingRecharge,
            'minRecharge' => (float) config('services.stp.min_recharge', 100),
            'maxRecharge' => (float) config('services.stp.max_recharge', 100000),
        ]);
    }
}
