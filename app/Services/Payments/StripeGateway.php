<?php

namespace App\Services\Payments;

use App\Models\WalletRecharge;
use App\Services\Payments\Contracts\PaymentGateway;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Pasarela Stripe para recargas de saldo con tarjeta:
 * - stripe: Stripe Checkout (sesión hospedada + redirección a Stripe).
 *   Los datos de la tarjeta se capturan en Stripe; nunca llegan a Senvios.
 * - Webhook firmado (Stripe-Signature) y consulta de la sesión al regresar.
 */
class StripeGateway implements PaymentGateway
{
    public function isEnabled(): bool
    {
        return trim((string) config('services.stripe.secret')) !== '';
    }

    public function isLive(): bool
    {
        $secret = trim((string) config('services.stripe.secret'));

        if (str_starts_with($secret, 'sk_live_') || str_starts_with($secret, 'rk_live_')) {
            return true;
        }

        if (str_starts_with($secret, 'sk_test_') || str_starts_with($secret, 'rk_test_')) {
            return false;
        }

        return in_array(strtolower((string) config('services.stripe.mode', 'test')), ['live', 'production'], true);
    }

    public function publicKey(): string
    {
        return trim((string) config('services.stripe.publishable'));
    }

    protected function baseUrl(): string
    {
        return rtrim((string) config('services.stripe.base_url', 'https://api.stripe.com'), '/');
    }

    protected function client(): \Illuminate\Http\Client\PendingRequest
    {
        return Http::withToken((string) config('services.stripe.secret'))
            ->acceptJson()
            ->timeout(25);
    }

    public function createCharge(WalletRecharge $recharge, string $method): void
    {
        if (! $this->isEnabled()) {
            throw new RuntimeException('Falta configurar Stripe (STRIPE_SECRET_KEY).');
        }

        $recharge->loadMissing('user');

        $payload = $recharge->provider_payload ?? [];
        unset($payload['payment_input']);

        $showUrl = route('wallet.recharges.show', $recharge);
        $amountCents = (int) round((float) $recharge->depositAmount() * 100);
        $currency = strtolower($recharge->currency ?: 'MXN');

        $body = [
            'mode' => 'payment',
            'success_url' => $showUrl.'?stripe=success&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $showUrl.'?stripe=cancel',
            'client_reference_id' => $recharge->recharge_number,
            'customer_email' => (string) ($recharge->user?->email ?: config('mail.from.address', 'pagos@senvios.com')),
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => $currency,
                    'unit_amount' => $amountCents,
                    'product_data' => [
                        'name' => 'Recarga de saldo Senvios '.$recharge->recharge_number,
                    ],
                ],
            ]],
            'metadata' => [
                'recharge_number' => $recharge->recharge_number,
            ],
            'payment_intent_data' => [
                'description' => 'Recarga de saldo Senvios '.$recharge->recharge_number,
                'metadata' => [
                    'recharge_number' => $recharge->recharge_number,
                ],
            ],
        ];

        try {
            $response = $this->client()
                ->asForm()
                ->withHeaders(['Idempotency-Key' => $recharge->recharge_number.'-stripe'])
                ->post($this->baseUrl().'/v1/checkout/sessions', $body);
        } catch (ConnectionException $e) {
            Log::error('Stripe: error de conexión al crear la sesión', [
                'recharge' => $recharge->recharge_number,
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException('No se pudo conectar con Stripe. Intenta de nuevo.');
        }

        if ($response->failed()) {
            Log::error('Stripe: no se pudo crear la sesión de pago', [
                'recharge' => $recharge->recharge_number,
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new RuntimeException('Stripe rechazó la creación del pago: '.$this->errorMessage($response));
        }

        $data = (array) ($response->json() ?? []);
        $sessionId = (string) ($data['id'] ?? '');
        $url = (string) ($data['url'] ?? '');

        if ($sessionId === '' || $url === '') {
            Log::error('Stripe: sesión sin enlace de pago', [
                'recharge' => $recharge->recharge_number,
                'response' => $data,
            ]);

            throw new RuntimeException('Stripe no devolvió el enlace de pago. Intenta de nuevo.');
        }

        $payload['stripe'] = [
            'mode' => $this->isLive() ? 'live' : 'test',
            'session_id' => $sessionId,
            'url' => $url,
            'redirect_url' => $url,
            'payment_intent' => isset($data['payment_intent']) && is_string($data['payment_intent']) ? $data['payment_intent'] : null,
            'status' => (string) ($data['payment_status'] ?? 'unpaid'),
            'deposit' => (float) $recharge->depositAmount(),
        ];
        $payload['payment_status'] = 'pending';
        $payload['payment_result'] = [
            'gateway' => 'stripe',
            'session_id' => $sessionId,
            'status' => 'pending',
        ];

        $recharge->update([
            'expires_at' => $recharge->expires_at ?? now()->addDays((int) config('services.stp.payment_ttl_days', 3)),
            'provider_payload' => $payload,
        ]);
    }

    /**
     * Consulta en Stripe el estado real de una recarga pendiente.
     *
     * @return array{status: string, payment: ?array<string, mixed>}
     */
    public function checkPayment(WalletRecharge $recharge, ?string $sessionId = null): array
    {
        if (! $this->isEnabled()) {
            return ['status' => 'unknown', 'payment' => null];
        }

        $id = trim((string) ($sessionId ?: data_get($recharge->provider_payload, 'stripe.session_id', '')));

        if ($id === '') {
            return ['status' => 'unknown', 'payment' => null];
        }

        try {
            $session = $this->getSession($id);
        } catch (RuntimeException $e) {
            Log::warning('Stripe: no se pudo verificar el pago', [
                'recharge' => $recharge->recharge_number,
                'error' => $e->getMessage(),
            ]);

            return ['status' => 'unknown', 'payment' => null];
        }

        if (! $session) {
            return ['status' => 'unknown', 'payment' => null];
        }

        return $this->evaluateSession($recharge, $session);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getSession(string $sessionId): ?array
    {
        if (! $this->isEnabled() || trim($sessionId) === '') {
            return null;
        }

        try {
            $response = $this->client()->get($this->baseUrl().'/v1/checkout/sessions/'.rawurlencode($sessionId));
        } catch (ConnectionException $e) {
            throw new RuntimeException('No se pudo conectar con Stripe.');
        }

        if (! $response->successful()) {
            Log::warning('Stripe: no se pudo consultar la sesión', [
                'session_id' => $sessionId,
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            return null;
        }

        $data = $response->json();

        return is_array($data) ? $data : null;
    }

    /**
     * @param  array<string, mixed>  $session
     * @return array{status: string, payment: ?array<string, mixed>}
     */
    public function evaluateSession(WalletRecharge $recharge, array $session): array
    {
        $reference = (string) ($session['client_reference_id'] ?? '');

        if ($reference !== '' && $reference !== $recharge->recharge_number) {
            Log::warning('Stripe: el pago no corresponde a la recarga', [
                'recharge' => $recharge->recharge_number,
                'client_reference_id' => $reference,
            ]);

            return ['status' => 'unknown', 'payment' => $session];
        }

        $paymentStatus = strtolower((string) ($session['payment_status'] ?? ''));
        $sessionStatus = strtolower((string) ($session['status'] ?? ''));

        if ($paymentStatus === 'paid') {
            $amount = (int) ($session['amount_total'] ?? 0);
            $expected = (int) round((float) $recharge->depositAmount() * 100);
            $currency = strtolower((string) ($session['currency'] ?? ''));
            $expectedCurrency = strtolower((string) ($recharge->currency ?: 'MXN'));

            if ($amount < $expected || ($currency !== '' && $currency !== $expectedCurrency)) {
                Log::warning('Stripe: monto o moneda no coinciden', [
                    'recharge' => $recharge->recharge_number,
                    'recibido' => $amount,
                    'esperado' => $expected,
                    'moneda' => $currency,
                ]);

                return ['status' => 'unknown', 'payment' => $session];
            }

            return ['status' => 'approved', 'payment' => $session];
        }

        if ($sessionStatus === 'expired') {
            return ['status' => 'failed', 'payment' => $session];
        }

        return ['status' => 'pending', 'payment' => $session];
    }

    /**
     * @param  array<string, mixed>  $intent
     * @return array{status: string, payment: ?array<string, mixed>}
     */
    public function evaluatePaymentIntent(WalletRecharge $recharge, array $intent): array
    {
        $reference = (string) data_get($intent, 'metadata.recharge_number', '');

        if ($reference !== '' && $reference !== $recharge->recharge_number) {
            Log::warning('Stripe: el pago no corresponde a la recarga', [
                'recharge' => $recharge->recharge_number,
                'reference' => $reference,
            ]);

            return ['status' => 'unknown', 'payment' => $intent];
        }

        $status = strtolower((string) ($intent['status'] ?? ''));

        if ($status === 'succeeded') {
            $amount = (int) ($intent['amount_received'] ?? $intent['amount'] ?? 0);
            $expected = (int) round((float) $recharge->depositAmount() * 100);

            if ($amount < $expected) {
                Log::warning('Stripe: monto menor al esperado', [
                    'recharge' => $recharge->recharge_number,
                    'recibido' => $amount,
                    'esperado' => $expected,
                ]);

                return ['status' => 'unknown', 'payment' => $intent];
            }

            return ['status' => 'approved', 'payment' => $intent];
        }

        if ($status === 'canceled') {
            return ['status' => 'failed', 'payment' => $intent];
        }

        return ['status' => 'pending', 'payment' => $intent];
    }

    public function verifyWebhook(Request $request): bool
    {
        $secret = trim((string) config('services.stripe.webhook_secret'));

        if ($secret === '') {
            return false;
        }

        $header = (string) $request->header('Stripe-Signature', '');

        if ($header === '') {
            return false;
        }

        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $header) as $part) {
            $pair = explode('=', trim($part), 2);

            if (count($pair) !== 2) {
                continue;
            }

            if ($pair[0] === 't') {
                $timestamp = (int) $pair[1];
            } elseif ($pair[0] === 'v1') {
                $signatures[] = $pair[1];
            }
        }

        if (! $timestamp || ! $signatures) {
            return false;
        }

        // Tolerancia de 5 minutos contra reenvíos viejos o alterados.
        if (abs(time() - $timestamp) > 300) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$request->getContent(), $secret);

        foreach ($signatures as $signature) {
            if (hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }

    public function parseWebhook(Request $request): ?array
    {
        $body = $request->json()->all();

        if (! is_array($body) || empty($body['type'])) {
            return null;
        }

        return [
            'payment_id' => (string) data_get($body, 'data.object.id', ''),
            'status' => 'lookup',
            'reference' => data_get($body, 'data.object.client_reference_id') ?? data_get($body, 'data.object.metadata.recharge_number'),
            'amount' => data_get($body, 'data.object.amount_total') ?? data_get($body, 'data.object.amount_received'),
            'event_id' => $body['id'] ?? null,
            'raw' => $body,
        ];
    }

    protected function errorMessage(Response $response): string
    {
        $json = $response->json();

        if (is_array($json)) {
            $message = data_get($json, 'error.message') ?? data_get($json, 'message');

            if (is_string($message) && $message !== '') {
                return mb_substr($message, 0, 180);
            }
        }

        return 'error de la pasarela (HTTP '.$response->status().').';
    }
}
