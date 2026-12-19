<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\WalletRecharge;
use App\Models\WalletTransaction;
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

        $recharge = $event['reference']
            ? WalletRecharge::where('reference', $event['reference'])->first()
            : null;

        if (! $recharge) {
            // Depósito directo a la CLABE STP asignada a la cartera del cliente.
            return $this->handleWalletDeposit($event, $wallets);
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

    /**
     * Acredita un depósito SPEI que llegó a la CLABE dedicada de la cartera
     * sin una orden de recarga previa.
     */
    protected function handleWalletDeposit(array $event, WalletService $wallets): JsonResponse
    {
        $clabe = $event['clabe'] ?? null;

        if (! $clabe) {
            return response()->json(['ok' => false, 'message' => 'Recarga no encontrada'], 404);
        }

        $wallet = Wallet::where('stp_clabe', $clabe)->first();

        if (! $wallet) {
            return response()->json(['ok' => false, 'message' => 'Recarga no encontrada'], 404);
        }

        if ($event['status'] !== 'paid') {
            return response()->json(['ok' => true]);
        }

        $amount = $event['amount'];

        if ($amount === null || $amount <= 0) {
            return response()->json(['ok' => false, 'message' => 'Monto no reconocido'], 422);
        }

        $eventId = $event['event_id'] ?? md5(json_encode($event['raw']));
        $reference = 'STP-DEP-'.$eventId;

        if (WalletTransaction::where('reference', $reference)->exists()) {
            return response()->json(['ok' => true]);
        }

        $wallet->loadMissing('user');

        $wallets->credit(
            $wallet->user,
            (float) $amount,
            'Depósito SPEI · STP',
            ['clabe' => $clabe, 'raw' => $event['raw']],
            null,
            $reference
        );

        return response()->json(['ok' => true]);
    }
}
