<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WalletTransaction;

class FinanceTransactionController extends Controller
{
    public function index()
    {
        $transactions = WalletTransaction::with(['wallet.user', 'creator'])
            ->latest()
            ->paginate(50);

        return view('admin.finance.movements', compact('transactions'));
    }
}
