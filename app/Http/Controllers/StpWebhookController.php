<?php

namespace App\Http\Controllers;

use App\Models\WalletRecharge;
use App\Services\Payments\Contracts\PaymentGateway;
use App\Services\Wallet\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StpWebhookController extends Controller
{
    public function handle(Request $request, PaymentGateway $gateway, WalletService $wallets): JsonResponse
    {
        if (! $gateway->verifyWebhook($request)) {
            Log::warning('STP webhook: firma inválida', ['ip' => $request->ip()]);

            return response()->json(['ok' => false, 'message' => 'Firma inválida'], 401);
        }

        $event = $gateway->parseWebhook($request);

        if (! $event) {
            return response()->json(['ok' => false, 'message' => 'Evento no reconocido'], 422);
        }

        $recharge = WalletRecharge::where('reference', $event['reference'])->first();

        if (! $recharge) {
            return response()->json(['ok' => false, 'message' => 'Recarga no encontrada'], 404);
        }

        if ($event['status'] === 'paid') {
            if ($event['amount'] !== null && (float) $event['amount'] + 0.01 < (float) $recharge->amount) {
                Log::warning('STP webhook: monto menor al esperado', [
                    'recharge' => $recharge->recharge_number,
                    'recibido' => $event['amount'],
                    'esperado' => (float) $recharge->amount,
                ]);

                return response()->json(['ok' => false, 'message' => 'Monto insuficiente'], 422);
            }

            $wallets->markRechargePaid($recharge, $event['raw']);
        }

        return response()->json(['ok' => true]);
    }
}
