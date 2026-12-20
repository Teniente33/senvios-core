<?php

namespace App\Http\Controllers;

use App\Models\WalletRecharge;
use App\Services\Payments\MercadoPagoGateway;
use App\Services\Wallet\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MercadoPagoWebhookController extends Controller
{
    public function handle(Request $request, MercadoPagoGateway $mercadoPago, WalletService $wallets): JsonResponse
    {
        $secret = trim((string) config('services.mercadopago.webhook_secret'));

        if ($secret === '') {
            if (! $mercadoPago->isEnabled()) {
                return response()->json(['ok' => false, 'message' => 'Pasarela no configurada'], 401);
            }

            Log::warning('Mercado Pago webhook: MERCADOPAGO_WEBHOOK_SECRET no configurado; webhook rechazado');

            return response()->json(['ok' => false, 'message' => 'Secreto no configurado'], 401);
        }

        if (! $mercadoPago->verifyWebhook($request)) {
            Log::warning('Mercado Pago webhook: firma inválida', ['ip' => $request->ip()]);

            return response()->json(['ok' => false, 'message' => 'Firma inválida'], 401);
        }

        $event = $mercadoPago->parseWebhook($request);

        if (! $event) {
            // Notificaciones de otros temas (merchant_order, etc.): se ignoran.
            return response()->json(['ok' => true]);
        }

        $paymentId = (string) $event['payment_id'];

        try {
            $payment = $mercadoPago->getPayment($paymentId);
        } catch (\Throwable $e) {
            Log::warning('Mercado Pago webhook: no se pudo consultar el pago', [
                'payment_id' => $paymentId,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['ok' => false, 'message' => 'No se pudo consultar el pago'], 500);
        }

        if (! $payment) {
            return response()->json(['ok' => false, 'message' => 'Pago no encontrado'], 404);
        }

        $externalReference = (string) ($payment['external_reference'] ?? '');
        $recharge = null;

        if ($externalReference !== '') {
            $recharge = WalletRecharge::where('recharge_number', $externalReference)->first();
        }

        if (! $recharge) {
            $recharge = WalletRecharge::where('provider_payload->oxxo->payment_id', $paymentId)
                ->orWhere('provider_payload->tarjeta->payment_id', $paymentId)
                ->first();
        }

        if (! $recharge) {
            return response()->json(['ok' => false, 'message' => 'Recarga no encontrada'], 404);
        }

        if (! in_array($recharge->method, ['oxxo', 'mercadopago', 'tarjeta'], true)) {
            return response()->json(['ok' => false, 'message' => 'Recarga no corresponde a Mercado Pago'], 422);
        }

        $result = $mercadoPago->evaluatePayment($recharge, $payment);

        if ($result['status'] === 'approved') {
            $wallets->markRechargePaid($recharge, $payment);
        } elseif ($result['status'] === 'failed' && $recharge->isPending()) {
            $wallets->markRechargeFailed($recharge, $payment);
        }

        return response()->json(['ok' => true]);
    }
}
