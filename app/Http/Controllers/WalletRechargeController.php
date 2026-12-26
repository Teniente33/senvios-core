<?php

namespace App\Http\Controllers;

use App\Models\WalletRecharge;
use App\Services\Payments\MercadoPagoGateway;
use App\Services\Payments\PayPalGateway;
use App\Services\Payments\StripeGateway;
use App\Services\Wallet\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class WalletRechargeController extends Controller
{
    public function store(Request $request, WalletService $wallets)
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric'],
            'method' => ['nullable', 'in:spei,codi,oxxo,paypal,mercadopago,tarjeta,stripe'],
            'token' => ['nullable', 'string', 'max:255'],
            'payment_method_id' => ['nullable', 'string', 'max:60'],
            'installments' => ['nullable', 'integer', 'min:1', 'max:36'],
            'issuer_id' => ['nullable', 'string', 'max:60'],
            'identification_type' => ['nullable', 'string', 'max:30'],
            'identification_number' => ['nullable', 'string', 'max:40'],
        ]);

        $method = $data['method'] ?? 'spei';
        $options = [];

        if ($method === 'tarjeta') {
            $options = array_filter([
                'token' => $data['token'] ?? null,
                'payment_method_id' => $data['payment_method_id'] ?? null,
                'installments' => $data['installments'] ?? null,
                'issuer_id' => $data['issuer_id'] ?? null,
                'identification_type' => $data['identification_type'] ?? null,
                'identification_number' => $data['identification_number'] ?? null,
            ], fn ($value) => $value !== null && $value !== '');
        }

        try {
            $recharge = $wallets->createRecharge(
                $request->user(),
                (float) $data['amount'],
                $method,
                $options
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

    public function show(
        Request $request,
        WalletRecharge $recharge,
        WalletService $wallets,
        PayPalGateway $paypal,
        MercadoPagoGateway $mercadoPago,
        StripeGateway $stripe
    ) {
        abort_unless($recharge->user_id === $request->user()->id, 403);

        $recharge->loadMissing(['wallet', 'user']);

        if ($recharge->isPending()) {
            $paymentId = $request->query('payment_id') ?? $request->query('collection_id');
            $this->syncPendingRecharge($recharge, $wallets, $paypal, $mercadoPago, $stripe, $paymentId ? (string) $paymentId : null, true);
            $recharge->refresh();
        }

        return view('wallet.recharges.show', [
            'recharge' => $recharge,
            'beneficiary' => (string) config('services.stp.beneficiary', 'Shipkraken SAPI DE CV'),
            'beneficiaryRfc' => (string) config('services.stp.beneficiary_rfc', 'SHI171108R23'),
        ]);
    }

    /**
     * Consulta el estado real en la pasarela para una recarga pendiente.
     * Para PayPal solo captura cuando el cliente regresa de PayPal.
     */
    protected function syncPendingRecharge(
        WalletRecharge $recharge,
        WalletService $wallets,
        PayPalGateway $paypal,
        MercadoPagoGateway $mercadoPago,
        StripeGateway $stripe,
        ?string $paymentId = null,
        bool $fromReturn = false
    ): void {
        if (! $recharge->isPending()) {
            return;
        }

        if ($recharge->method === 'paypal') {
            $orderId = (string) data_get($recharge->provider_payload, 'paypal.order_id', '');

            if ($fromReturn && $orderId !== '' && (request()->filled('token') || request()->query('paypal') === 'return')) {
                try {
                    $result = $paypal->captureOrder($recharge);

                    if (($result['status'] ?? null) === 'paid'
                        && ($result['amount'] ?? 0) + 0.01 >= (float) $recharge->depositAmount()) {
                        $wallets->markRechargePaid($recharge, (array) ($result['raw'] ?? []));
                    }
                } catch (RuntimeException $e) {
                    Log::warning('PayPal: no se pudo capturar al regresar', [
                        'recharge' => $recharge->recharge_number,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            return;
        }

        if ($recharge->method === 'stripe') {
            $sessionId = null;

            if ($fromReturn && request()->filled('session_id')) {
                $sessionId = (string) request()->query('session_id');
            }

            try {
                $result = $stripe->checkPayment($recharge, $sessionId);
            } catch (RuntimeException $e) {
                Log::warning('Stripe: no se pudo verificar al regresar', [
                    'recharge' => $recharge->recharge_number,
                    'error' => $e->getMessage(),
                ]);

                return;
            }

            if (($result['status'] ?? null) === 'approved' && is_array($result['payment'] ?? null)) {
                $wallets->markRechargePaid($recharge, $result['payment']);
            } elseif (($result['status'] ?? null) === 'failed' && is_array($result['payment'] ?? null)) {
                $wallets->markRechargeFailed($recharge, $result['payment']);
            }

            return;
        }

        if (in_array($recharge->method, ['mercadopago', 'oxxo', 'tarjeta'], true)) {
            $result = $mercadoPago->checkPayment($recharge, $paymentId);

            if (($result['status'] ?? null) === 'approved' && is_array($result['payment'] ?? null)) {
                $wallets->markRechargePaid($recharge, $result['payment']);
            } elseif (($result['status'] ?? null) === 'failed' && is_array($result['payment'] ?? null)) {
                $wallets->markRechargeFailed($recharge, $result['payment']);
            }
        }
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
            'oxxo_url' => $oxxo['external_resource_url'] ?? null,
            'redirect_url' => $recharge->redirectUrl(),
            'payment_status' => $recharge->paymentStatus(),
            'expires_at' => $recharge->expires_at?->toDateTimeString(),
            'show_url' => route('wallet.recharges.show', $recharge, false),
        ];
    }

    public function status(
        Request $request,
        WalletRecharge $recharge,
        WalletService $wallets,
        PayPalGateway $paypal,
        MercadoPagoGateway $mercadoPago,
        StripeGateway $stripe
    ) {
        abort_unless($recharge->user_id === $request->user()->id, 403);

        $recharge->loadMissing('wallet');

        if ($recharge->isPending()) {
            $this->syncPendingRecharge($recharge, $wallets, $paypal, $mercadoPago, $stripe, null, false);
            $recharge->refresh();
        }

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
