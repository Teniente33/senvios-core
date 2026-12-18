<?php

namespace App\Http\Controllers;

use App\Models\WalletRecharge;
use App\Services\Wallet\WalletService;
use Illuminate\Http\Request;
use RuntimeException;

class WalletRechargeController extends Controller
{
    public function store(Request $request, WalletService $wallets)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric'],
            'method' => ['nullable', 'in:spei,codi'],
        ]);

        try {
            $recharge = $wallets->createRecharge(
                $request->user(),
                (float) $data['amount'],
                $data['method'] ?? 'spei'
            );
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['amount' => $e->getMessage()]);
        }

        return redirect()->route('wallet.recharges.show', $recharge)
            ->with('status', 'Generamos tu orden de recarga. Realiza el pago para acreditar el saldo.');
    }

    public function show(Request $request, WalletRecharge $recharge)
    {
        abort_unless($recharge->user_id === $request->user()->id, 403);

        return view('wallet.recharges.show', compact('recharge'));
    }

    public function status(Request $request, WalletRecharge $recharge)
    {
        abort_unless($recharge->user_id === $request->user()->id, 403);

        return response()->json([
            'status' => $recharge->status,
            'paid_at' => $recharge->paid_at?->toDateTimeString(),
            'balance' => $recharge->wallet ? (float) $recharge->wallet->balance : null,
        ]);
    }

    /**
     * Simula la confirmación de una recarga. Solo disponible en sandbox
     * (nunca en production).
     */
    public function simulate(Request $request, WalletRecharge $recharge, WalletService $wallets)
    {
        abort_unless($recharge->user_id === $request->user()->id, 403);
        abort_if(config('services.stp.mode', 'sandbox') === 'production' || app()->environment('production'), 404);

        if ($recharge->isPending()) {
            $wallets->markRechargePaid($recharge, ['simulated' => true]);
        }

        return redirect()->route('wallet.recharges.show', $recharge);
    }
}
