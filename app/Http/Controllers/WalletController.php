<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\WalletTransaction;

class WalletController extends Controller
{
    public function index()
    {
        $wallet = Wallet::first();

        return view('wallet.index', compact('wallet'));
    }

    public function transactions()
    {
        $transactions = WalletTransaction::latest()
            ->paginate(25);

        return view(
            'wallet.transactions',
            compact('transactions')
        );
    }

    public function recharges()
    {
        return view('wallet.recharges');
    }
}
