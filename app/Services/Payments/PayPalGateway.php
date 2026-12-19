<?php

namespace App\Services\Payments;

use App\Models\WalletRecharge;
use App\Services\Payments\Contracts\PaymentGateway;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Pasarela PayPal REST Checkout Orders v2.
 *
 * Crea una orden en PayPal por el monto bruto del depósito (MXN) y redirige
 * al cliente a la página de aprobación de PayPal. Al regresar se captura la
 * orden y, si PayPal confirma COMPLETED con el monto esperado, se acredita la
 * recarga. El webhook /webhooks/paypal también confirma pagos y captura
 * órdenes aprobadas.
 */
class PayPalGateway implements PaymentGateway
{
    public function isEnabled(): bool
    {
        return trim((string) config('services.paypal.client_id')) !== ''
            && trim((string) config('services.paypal.client_secret')) !== '';
    }

    public function isLive(): bool
    {
        return in_array(strtolower((string) config('services.paypal.mode', 'sandbox')), ['live', 'production'], true);
    }

    protected function baseUrl(): string
    {
        return $this->isLive()
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    public function createCharge(WalletRecharge $recharge, string $method): void
    {
        $payload = $recharge->provider_payload ?? [];
        unset($payload['payment_input']);

        if (! $this->isEnabled()) {
            if ($this->isLive()) {
                throw new RuntimeException('Falta configurar PayPal (PAYPAL_CLIENT_ID y PAYPAL_CLIENT_SECRET).');
            }

            // Modo pruebas sin credenciales: conserva el flujo local simulable.
            $payload['paypal'] = [
                'mode' => 'sandbox',
                'reference' => $recharge->reference,
            ];
            $payload['payment_status'] = 'pending';

            $recharge->update([
                'expires_at' => $recharge->expires_at ?? now()->addDays((int) config('services.stp.payment_ttl_days', 3)),
                'provider_payload' => $payload,
            ]);

            return;
        }

        $recharge->loadMissing('user');
        $order = $this->createOrder($recharge);

        $orderId = (string) ($order['id'] ?? '');
        $approveUrl = null;

        foreach ((array) ($order['links'] ?? []) as $link) {
            if (($link['rel'] ?? null) === 'approve' && ! empty($link['href'])) {
                $approveUrl = (string) $link['href'];
                break;
            }
            if (($link['rel'] ?? null) === 'payer-action' && ! empty($link['href'])) {
                $approveUrl = (string) $link['href'];
            }
        }

        if ($orderId === '' || ! $approveUrl) {
            Log::error('PayPal: respuesta de orden incompleta', [
                'recharge' => $recharge->recharge_number,
                'order' => $order,
            ]);

            throw new RuntimeException('PayPal no devolvió el enlace de pago. Intenta de nuevo.');
        }

        $payload['paypal'] = [
            'mode' => $this->isLive() ? 'live' : 'sandbox',
            'order_id' => $orderId,
            'status' => $order['status'] ?? 'CREATED',
            'approve_url' => $approveUrl,
            'redirect_url' => $approveUrl,
            'deposit' => (float) $recharge->depositAmount(),
        ];
        $payload['payment_status'] = 'pending';
        $payload['payment_result'] = [
            'gateway' => 'paypal',
            'order_id' => $orderId,
            'status' => $order['status'] ?? 'CREATED',
        ];

        $recharge->update([
            'expires_at' => $recharge->expires_at ?? now()->addDays((int) config('services.stp.payment_ttl_days', 3)),
            'provider_payload' => $payload,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function createOrder(WalletRecharge $recharge): array
    {
        $body = [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'reference_id' => $recharge->recharge_number,
                'custom_id' => $recharge->recharge_number,
                'description' => 'Recarga de saldo Senvios '.$recharge->recharge_number,
                'amount' => [
                    'currency_code' => $recharge->currency ?: 'MXN',
                    'value' => number_format((float) $recharge->depositAmount(), 2, '.', ''),
                ],
            ]],
            'application_context' => [
                'brand_name' => 'Senvios',
                'user_action' => 'PAY_NOW',
                'shipping_preference' => 'NO_SHIPPING',
                'return_url' => route('wallet.recharges.show', $recharge).'?paypal=return',
                'cancel_url' => route('wallet.recharges.show', $recharge).'?paypal=cancel',
            ],
        ];

        try {
            $response = Http::withToken($this->accessToken())
                ->acceptJson()
                ->timeout(25)
                ->post($this->baseUrl().'/v2/checkout/orders', $body);
        } catch (ConnectionException $e) {
            Log::error('PayPal: error de conexión al crear la orden', [
                'recharge' => $recharge->recharge_number,
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException('No se pudo conectar con PayPal. Intenta de nuevo.');
        }

        if ($response->failed()) {
            Log::error('PayPal: no se pudo crear la orden', [
                'recharge' => $recharge->recharge_number,
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new RuntimeException('PayPal rechazó la creación del pago. Intenta de nuevo.');
        }

        return (array) ($response->json() ?? []);
    }

    public function accessToken(): string
    {
        $clientId = (string) config('services.paypal.client_id');
        $clientSecret = (string) config('services.paypal.client_secret');
        $cacheKey = 'paypal:token:'.sha1($this->baseUrl().'|'.$clientId);

        $cached = Cache::get($cacheKey);

        if ($cached) {
            return (string) $cached;
        }

        try {
            $response = Http::asForm()
                ->withBasicAuth($clientId, $clientSecret)
                ->timeout(25)
                ->post($this->baseUrl().'/v1/oauth2/token', [
                    'grant_type' => 'client_credentials',
                ]);
        } catch (ConnectionException $e) {
            throw new RuntimeException('No se pudo conectar con PayPal. Intenta de nuevo.');
        }

        $token = (string) ($response->json('access_token') ?? '');

        if ($response->failed() || $token === '') {
            Log::error('PayPal: no se pudo obtener el token OAuth', [
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new RuntimeException('PayPal no respondió correctamente. Revisa las credenciales configuradas.');
        }

        $expiresIn = (int) ($response->json('expires_in') ?? 3600);
        Cache::put($cacheKey, $token, max(60, $expiresIn - 60));

        return $token;
    }

    /**
     * Captura una orden aprobada por el cliente. Devuelve status "paid" solo
     * cuando PayPal confirma COMPLETED.
     *
     * @return array{status: string, order_id: ?string, amount: float, raw: array<string, mixed>}
     */
    public function captureOrder(WalletRecharge $recharge): array
    {
        $payload = $recharge->provider_payload ?? [];
        $orderId = (string) ($payload['paypal']['order_id'] ?? '');

        if ($orderId === '') {
            return ['status' => 'unknown', 'order_id' => null, 'amount' => 0.0, 'raw' => []];
        }

        $data = [];

        try {
            $response = Http::withToken($this->accessToken())
                ->acceptJson()
                ->withHeaders(['Prefer' => 'return=representation'])
                ->timeout(25)
                ->post($this->baseUrl().'/v2/checkout/orders/'.rawurlencode($orderId).'/capture', []);

            if ($response->successful()) {
                $data = (array) ($response->json() ?? []);
            } else {
                // Si ya fue capturada o el estado cambió, consulta la orden.
                $order = Http::withToken($this->accessToken())
                    ->acceptJson()
                    ->timeout(25)
                    ->get($this->baseUrl().'/v2/checkout/orders/'.rawurlencode($orderId));

                if ($order->successful()) {
                    $data = (array) ($order->json() ?? []);
                } else {
                    Log::warning('PayPal: no se pudo capturar la orden', [
                        'recharge' => $recharge->recharge_number,
                        'order_id' => $orderId,
                        'status' => $response->status(),
                        'body' => $response->json() ?? $response->body(),
                    ]);

                    return ['status' => 'other', 'order_id' => $orderId, 'amount' => 0.0, 'raw' => []];
                }
            }
        } catch (ConnectionException|RuntimeException $e) {
            Log::warning('PayPal: error al capturar la orden', [
                'recharge' => $recharge->recharge_number,
                'order_id' => $orderId,
                'error' => $e->getMessage(),
            ]);

            return ['status' => 'other', 'order_id' => $orderId, 'amount' => 0.0, 'raw' => []];
        }

        $status = strtoupper((string) ($data['status'] ?? ''));
        $capture = (array) data_get($data, 'purchase_units.0.payments.captures.0', []);
        $captureStatus = strtoupper((string) ($capture['status'] ?? ''));
        $amount = (float) ($capture['amount']['value'] ?? data_get($data, 'purchase_units.0.amount.value', 0));
        $paid = in_array($status, ['COMPLETED', 'CAPTURED'], true)
            || in_array($captureStatus, ['COMPLETED', 'CAPTURED'], true);

        $payload['paypal'] = array_merge($payload['paypal'] ?? [], [
            'status' => $paid ? 'COMPLETED' : $status,
            'capture_id' => $capture['id'] ?? null,
            'captured_at' => $paid ? now()->toIso8601String() : null,
            'amount' => $amount,
        ]);

        if ($paid) {
            $payload['payment_status'] = 'approved';
            $payload['payment_result'] = [
                'gateway' => 'paypal',
                'order_id' => $orderId,
                'capture_id' => $capture['id'] ?? null,
                'amount' => $amount,
                'status' => 'COMPLETED',
            ];
        }

        $recharge->update(['provider_payload' => $payload]);

        return [
            'status' => $paid ? 'paid' : 'other',
            'order_id' => $orderId,
            'amount' => $amount,
            'raw' => $data,
        ];
    }

    public function verifyWebhook(Request $request): bool
    {
        $webhookId = trim((string) config('services.paypal.webhook_id'));

        if ($webhookId === '' || ! $this->isEnabled()) {
            return false;
        }

        $headers = [
            'auth_algo' => (string) $request->header('PAYPAL-AUTH-ALGO', ''),
            'cert_url' => (string) $request->header('PAYPAL-CERT-URL', ''),
            'transmission_id' => (string) $request->header('PAYPAL-TRANSMISSION-ID', ''),
            'transmission_sig' => (string) $request->header('PAYPAL-TRANSMISSION-SIG', ''),
            'transmission_time' => (string) $request->header('PAYPAL-TRANSMISSION-TIME', ''),
        ];

        foreach (['auth_algo', 'cert_url', 'transmission_id', 'transmission_sig', 'transmission_time'] as $key) {
            if ($headers[$key] === '') {
                return false;
            }
        }

        $event = $request->json()->all();

        if (! is_array($event) || empty($event['event_type'])) {
            return false;
        }

        try {
            $response = Http::withToken($this->accessToken())
                ->acceptJson()
                ->timeout(25)
                ->post($this->baseUrl().'/v1/notifications/verify-webhook-signature', array_merge($headers, [
                    'webhook_id' => $webhookId,
                    'webhook_event' => $event,
                ]));
        } catch (ConnectionException|RuntimeException $e) {
            Log::warning('PayPal webhook: no se pudo verificar la firma', ['error' => $e->getMessage()]);

            return false;
        }

        return $response->successful()
            && strtoupper((string) $response->json('verification_status')) === 'SUCCESS';
    }

    public function parseWebhook(Request $request): ?array
    {
        $data = $request->json()->all();

        if (! is_array($data) || empty($data['event_type'])) {
            return null;
        }

        $type = strtoupper((string) $data['event_type']);
        $resource = (array) ($data['resource'] ?? []);
        $orderId = null;
        $reference = null;
        $amount = null;
        $status = 'other';

        if ($type === 'CHECKOUT.ORDER.APPROVED') {
            $orderId = $resource['id'] ?? null;
            $reference = data_get($resource, 'purchase_units.0.custom_id')
                ?? data_get($resource, 'purchase_units.0.reference_id');
            $amount = (float) data_get($resource, 'purchase_units.0.amount.value', 0) ?: null;
            $status = 'approved';
        } elseif ($type === 'PAYMENT.CAPTURE.COMPLETED') {
            $orderId = data_get($resource, 'supplementary_data.related_ids.order_id');
            $reference = $resource['custom_id'] ?? null;
            $amount = (float) ($resource['amount']['value'] ?? 0) ?: null;
            $status = 'paid';
        } elseif ($type === 'CHECKOUT.ORDER.COMPLETED') {
            $orderId = $resource['id'] ?? null;
            $reference = data_get($resource, 'purchase_units.0.custom_id')
                ?? data_get($resource, 'purchase_units.0.reference_id');
            $amount = (float) data_get($resource, 'purchase_units.0.payments.captures.0.amount.value', 0)
                ?: (float) data_get($resource, 'purchase_units.0.amount.value', 0) ?: null;
            $status = 'paid';
        } elseif (in_array($type, ['PAYMENT.CAPTURE.DENIED', 'PAYMENT.CAPTURE.REVERSED', 'CHECKOUT.ORDER.VOIDED'], true)) {
            $orderId = data_get($resource, 'supplementary_data.related_ids.order_id') ?? ($resource['id'] ?? null);
            $reference = $resource['custom_id'] ?? null;
            $status = 'failed';
        }

        if (! $orderId && ! $reference) {
            return null;
        }

        return [
            'reference' => $reference ? (string) $reference : null,
            'order_id' => $orderId ? (string) $orderId : null,
            'status' => $status,
            'amount' => $amount,
            'event_id' => $data['id'] ?? null,
            'event_type' => $type,
            'raw' => $data,
        ];
    }
}
