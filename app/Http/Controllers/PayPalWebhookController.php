<?php

namespace App\Http\Controllers;

use App\Models\WalletRecharge;
use App\Services\Payments\PayPalGateway;
use App\Services\Wallet\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PayPalWebhookController extends Controller
{
    public function handle(Request $request, PayPalGateway $paypal, WalletService $wallets): JsonResponse
    {
        if (! $paypal->verifyWebhook($request)) {
            Log::warning('PayPal webhook: firma inválida', ['ip' => $request->ip()]);

            return response()->json(['ok' => false, 'message' => 'Firma inválida'], 401);
        }

        $event = $paypal->parseWebhook($request);

        if (! $event) {
            return response()->json(['ok' => false, 'message' => 'Evento no reconocido'], 422);
        }

        $recharge = null;

        if (! empty($event['order_id'])) {
            $recharge = WalletRecharge::where('provider_payload->paypal->order_id', $event['order_id'])->first();
        }

        if (! $recharge && ! empty($event['reference'])) {
            $recharge = WalletRecharge::where('recharge_number', $event['reference'])->first();
        }

        if (! $recharge) {
            return response()->json(['ok' => false, 'message' => 'Recarga no encontrada'], 404);
        }

        if ($recharge->method !== 'paypal') {
            return response()->json(['ok' => false, 'message' => 'Recarga no corresponde a PayPal'], 422);
        }

        if ($event['status'] === 'approved') {
            try {
                $result = $paypal->captureOrder($recharge);
            } catch (RuntimeException $e) {
                Log::warning('PayPal webhook: no se pudo capturar la orden', [
                    'recharge' => $recharge->recharge_number,
                    'error' => $e->getMessage(),
                ]);

                return response()->json(['ok' => false, 'message' => 'No se pudo capturar la orden'], 500);
            }

            if (($result['status'] ?? null) !== 'paid') {
                return response()->json(['ok' => true]);
            }

            if (($result['amount'] ?? 0) + 0.01 < (float) $recharge->depositAmount()) {
                Log::warning('PayPal webhook: monto menor al esperado', [
                    'recharge' => $recharge->recharge_number,
                    'recibido' => $result['amount'] ?? null,
                    'esperado' => (float) $recharge->depositAmount(),
                ]);

                return response()->json(['ok' => false, 'message' => 'Monto insuficiente'], 422);
            }

            $wallets->markRechargePaid($recharge, $result['raw'] ?? []);

            return response()->json(['ok' => true]);
        }

        if ($event['status'] === 'paid') {
            if ($event['amount'] !== null && (float) $event['amount'] + 0.01 < (float) $recharge->depositAmount()) {
                Log::warning('PayPal webhook: monto menor al esperado', [
                    'recharge' => $recharge->recharge_number,
                    'recibido' => $event['amount'],
                    'esperado' => (float) $recharge->depositAmount(),
                ]);

                return response()->json(['ok' => false, 'message' => 'Monto insuficiente'], 422);
            }

            $wallets->markRechargePaid($recharge, $event['raw'] ?? []);
        }

        if ($event['status'] === 'failed' && $recharge->isPending()) {
            $wallets->markRechargeFailed($recharge, $event['raw'] ?? []);
        }

        return response()->json(['ok' => true]);
    }
}
