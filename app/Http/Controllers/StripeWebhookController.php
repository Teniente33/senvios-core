<?php

namespace App\Http\Controllers;

use App\Models\WalletRecharge;
use App\Services\Payments\StripeGateway;
use App\Services\Wallet\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StripeWebhookController extends Controller
{
    public function handle(Request $request, StripeGateway $stripe, WalletService $wallets): JsonResponse
    {
        $secret = trim((string) config('services.stripe.webhook_secret'));

        if ($secret === '') {
            if (! $stripe->isEnabled()) {
                return response()->json(['ok' => false, 'message' => 'Pasarela no configurada'], 401);
            }

            Log::warning('Stripe webhook: STRIPE_WEBHOOK_SECRET no configurado; webhook rechazado');

            return response()->json(['ok' => false, 'message' => 'Secreto no configurado'], 401);
        }

        if (! $stripe->verifyWebhook($request)) {
            Log::warning('Stripe webhook: firma inválida', ['ip' => $request->ip()]);

            return response()->json(['ok' => false, 'message' => 'Firma inválida'], 401);
        }

        $event = $request->json()->all();
        $type = (string) ($event['type'] ?? '');
        $object = (array) data_get($event, 'data.object', []);

        $handled = [
            'checkout.session.completed',
            'checkout.session.async_payment_succeeded',
            'checkout.session.async_payment_failed',
            'checkout.session.expired',
            'payment_intent.succeeded',
            'payment_intent.canceled',
        ];

        if (! in_array($type, $handled, true)) {
            return response()->json(['ok' => true]);
        }

        try {
            if (str_starts_with($type, 'checkout.session.')) {
                $sessionId = (string) ($object['id'] ?? '');
                $reference = (string) ($object['client_reference_id'] ?? '');

                $recharge = $reference !== ''
                    ? WalletRecharge::where('recharge_number', $reference)->first()
                    : null;

                if (! $recharge && $sessionId !== '') {
                    $recharge = WalletRecharge::where('provider_payload->stripe->session_id', $sessionId)->first();
                }

                if (! $recharge || $recharge->method !== 'stripe') {
                    return response()->json(['ok' => false, 'message' => 'Recarga no encontrada'], 404);
                }

                $session = $sessionId !== '' ? $stripe->getSession($sessionId) : null;

                if (! $session) {
                    return response()->json(['ok' => false, 'message' => 'Sesión no encontrada'], 404);
                }

                $result = $stripe->evaluateSession($recharge, $session);

                if ($result['status'] === 'approved') {
                    $wallets->markRechargePaid($recharge, $session);
                } elseif ($result['status'] === 'failed' && $recharge->isPending()) {
                    $wallets->markRechargeFailed($recharge, $session);
                }

                return response()->json(['ok' => true]);
            }

            // payment_intent.succeeded / payment_intent.canceled
            $intentId = (string) ($object['id'] ?? '');
            $reference = (string) data_get($object, 'metadata.recharge_number', '');

            $recharge = $reference !== ''
                ? WalletRecharge::where('recharge_number', $reference)->first()
                : null;

            if (! $recharge && $intentId !== '') {
                $recharge = WalletRecharge::where('provider_payload->stripe->payment_intent', $intentId)->first();
            }

            if (! $recharge || $recharge->method !== 'stripe') {
                return response()->json(['ok' => false, 'message' => 'Recarga no encontrada'], 404);
            }

            $result = $stripe->evaluatePaymentIntent($recharge, $object);

            if ($result['status'] === 'approved') {
                $wallets->markRechargePaid($recharge, $object);
            } elseif ($result['status'] === 'failed' && $recharge->isPending()) {
                $wallets->markRechargeFailed($recharge, $object);
            }

            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            Log::warning('Stripe webhook: no se pudo procesar el evento', [
                'type' => $type,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['ok' => false, 'message' => 'No se pudo procesar el pago'], 500);
        }
    }
}
