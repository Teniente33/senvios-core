<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use Illuminate\View\View;

class WalletAdminController extends Controller
{
    public function show(Wallet $wallet): View
    {
        $wallet->load(['user', 'transactions' => function ($query) {
            $query->latest();
        }]);

        return view('admin.finance.show', [
            'wallet' => $wallet,
            'transactions' => $wallet->transactions()->latest()->paginate(25),
        ]);
    }
}
