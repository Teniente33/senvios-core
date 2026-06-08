<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WalletRecharge;
use App\Services\WalletService;

class FinanceRechargeController extends Controller
{
    public function index()
    {
        $recharges = WalletRecharge::with([
            'wallet',
            'user',
            'approver'
        ])
            ->latest()
            ->paginate(50);

        return view(
            'admin.finance.recharges.index',
            compact('recharges')
        );
    }

    public function show(
        WalletRecharge $recharge
    )
    {
        return view(
            'admin.finance.recharges.show',
            compact('recharge')
        );
    }

    public function approve(
        WalletRecharge $recharge,
        WalletService $walletService
    )
    {
        if (
            $recharge->status !== 'pending'
        ) {
            return back();
        }

        $walletService->credit(
            $recharge->wallet,
            $recharge->amount,
            'recharge',
            'Recarga aprobada'
        );

        $recharge->update([

            'status' =>
                'approved',

            'approved_by' =>
                auth()->id(),

            'approved_at' =>
                now()

        ]);

        return back()->with(
            'success',
            'Recarga aprobada'
        );
    }

    public function reject(
        WalletRecharge $recharge
    )
    {
        if (
            $recharge->status !== 'pending'
        ) {
            return back();
        }

        $recharge->update([

            'status' =>
                'rejected',

            'approved_by' =>
                auth()->id(),

            'approved_at' =>
                now()

        ]);

        return back()->with(
            'success',
            'Recarga rechazada'
        );
    }
}
