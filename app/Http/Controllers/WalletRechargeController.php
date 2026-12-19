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
            'method' => ['nullable', 'in:spei,codi,oxxo,paypal,mercadopago,tarjeta'],
        ]);

        try {
            $recharge = $wallets->createRecharge(
                $request->user(),
                (float) $data['amount'],
                $data['method'] ?? 'spei'
            );
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->withInput()->withErrors(['amount' => $e->getMessage()]);
        }

        if ($request->expectsJson()) {
            return response()->json($this->payload($recharge));
        }

        return redirect()->route('wallet.recharges.show', $recharge)
            ->with('status', 'Generamos tu orden de recarga. Realiza el pago para acreditar el saldo.');
    }

    public function show(Request $request, WalletRecharge $recharge)
    {
        abort_unless($recharge->user_id === $request->user()->id, 403);

        return view('wallet.recharges.show', [
            'recharge' => $recharge,
            'beneficiary' => (string) config('services.stp.beneficiary', 'Shipkraken SAPI DE CV'),
            'beneficiaryRfc' => (string) config('services.stp.beneficiary_rfc', 'SHI171108R23'),
        ]);
    }

    protected function payload(WalletRecharge $recharge): array
    {
        $recharge->loadMissing(['wallet', 'user']);
        $spei = $recharge->speiData();
        $oxxo = $recharge->oxxoData();

        return [
            'id' => $recharge->id,
            'recharge_number' => $recharge->recharge_number,
            'method' => $recharge->method,
            'method_label' => $recharge->methodLabel(),
            'status' => $recharge->status,
            'reference' => $recharge->reference,
            'amount' => (float) $recharge->amount,
            'deposit' => $recharge->depositAmount(),
            'fee' => $recharge->feeAmount(),
            'credits' => (float) $recharge->amount,
            'clabe' => $recharge->clabe,
            'account_number' => $spei['account_number'] ?? $recharge->wallet?->stp_account_number,
            'beneficiary' => $spei['beneficiary'] ?? (string) config('services.stp.beneficiary', 'Shipkraken SAPI DE CV'),
            'beneficiary_rfc' => $spei['beneficiary_rfc'] ?? (string) config('services.stp.beneficiary_rfc', 'SHI171108R23'),
            'oxxo_reference' => $oxxo['reference'] ?? null,
            'expires_at' => $recharge->expires_at?->toDateTimeString(),
            'show_url' => route('wallet.recharges.show', $recharge, false),
        ];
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
        abort_if(config('services.stp.mode', 'sandbox') === 'production', 404);

        if ($recharge->isPending()) {
            $wallets->markRechargePaid($recharge, ['simulated' => true]);
        }

        return redirect()->route('wallet.recharges.show', $recharge);
    }
}
