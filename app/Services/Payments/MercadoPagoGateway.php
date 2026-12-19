<?php

namespace App\Services\Payments;

use App\Models\User;
use App\Models\WalletRecharge;
use App\Services\Payments\Contracts\PaymentGateway;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Pasarela Mercado Pago para recargas de saldo:
 * - mercadopago: Checkout Pro (preferencia + redirección a Mercado Pago).
 * - oxxo: Payments API con payment_method_id=oxxo (referencia/cupón real).
 * - tarjeta: Payments API con token de tarjeta generado en el navegador con
 *   MercadoPago.js (Secure Fields / CardForm). El PAN y CVV nunca llegan al
 *   servidor de Senvios.
 */
class MercadoPagoGateway implements PaymentGateway
{
    public function isEnabled(): bool
    {
        return trim((string) config('services.mercadopago.access_token')) !== '';
    }

    public function isLive(): bool
    {
        return in_array(strtolower((string) config('services.mercadopago.mode', 'sandbox')), ['live', 'production'], true);
    }

    public function publicKey(): string
    {
        return trim((string) config('services.mercadopago.public_key'));
    }

    protected function baseUrl(): string
    {
        return 'https://api.mercadopago.com';
    }

    protected function client(): \Illuminate\Http\Client\PendingRequest
    {
        return Http::withToken((string) config('services.mercadopago.access_token'))
            ->acceptJson()
            ->timeout(25);
    }

    public function createCharge(WalletRecharge $recharge, string $method): void
    {
        $payload = $recharge->provider_payload ?? [];
        $input = (array) ($payload['payment_input'] ?? []);
        unset($payload['payment_input']);

        if (! $this->isEnabled()) {
            if ($this->isLive()) {
                throw new RuntimeException('Falta configurar Mercado Pago (MERCADOPAGO_ACCESS_TOKEN).');
            }

            $this->createSandboxCharge($recharge, $method, $payload);

            return;
        }

        match ($method) {
            'oxxo' => $this->createOxxoPayment($recharge, $payload),
            'tarjeta' => $this->createCardPayment($recharge, $payload, $input),
            'mercadopago' => $this->createPreference($recharge, $payload),
            default => throw new RuntimeException('Método de pago no soportado por Mercado Pago.'),
        };
    }

    /**
     * Flujo de respaldo en modo pruebas cuando aún no hay credenciales.
     *
     * @param  array<string, mixed>  $payload
     */
    protected function createSandboxCharge(WalletRecharge $recharge, string $method, array $payload): void
    {
        $expiresAt = $recharge->expires_at
            ?? now()->addDays((int) config('services.stp.payment_ttl_days', 3));

        if ($method === 'oxxo') {
            do {
                $reference = (string) random_int(1000000000000000, 9999999999999999);
            } while (WalletRecharge::where('reference', $reference)->exists());

            $payload['oxxo'] = [
                'mode' => 'sandbox',
                'reference' => $reference,
                'deposit' => (float) $recharge->depositAmount(),
                'fee' => (float) $recharge->feeAmount(),
                'credits' => (float) $recharge->amount,
            ];
            $payload['payment_status'] = 'pending';

            $recharge->update([
                'reference' => $reference,
                'expires_at' => $expiresAt,
                'provider_payload' => $payload,
            ]);

            return;
        }

        $payload[$method] = [
            'mode' => 'sandbox',
            'reference' => $recharge->reference,
        ];
        $payload['payment_status'] = 'pending';

        $recharge->update([
            'expires_at' => $expiresAt,
            'provider_payload' => $payload,
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function createPreference(WalletRecharge $recharge, array $payload): void
    {
        $recharge->loadMissing('user');

        $showUrl = route('wallet.recharges.show', $recharge);

        $body = [
            'items' => [[
                'title' => 'Recarga de saldo Senvios '.$recharge->recharge_number,
                'quantity' => 1,
                'currency_id' => $recharge->currency ?: 'MXN',
                'unit_price' => (float) $recharge->depositAmount(),
            ]],
            'external_reference' => $recharge->recharge_number,
            'statement_descriptor' => 'SENVIOS',
            'notification_url' => route('webhooks.mercadopago'),
            'back_urls' => [
                'success' => $showUrl.'?mp=success',
                'pending' => $showUrl.'?mp=pending',
                'failure' => $showUrl.'?mp=failure',
            ],
            'auto_return' => 'approved',
            'payer' => $this->payer($recharge->user),
        ];

        try {
            $response = $this->client()->post($this->baseUrl().'/checkout/preferences', $body);
        } catch (ConnectionException $e) {
            Log::error('Mercado Pago: error de conexión al crear preferencia', [
                'recharge' => $recharge->recharge_number,
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException('No se pudo conectar con Mercado Pago. Intenta de nuevo.');
        }

        if ($response->failed()) {
            Log::error('Mercado Pago: no se pudo crear la preferencia', [
                'recharge' => $recharge->recharge_number,
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new RuntimeException('Mercado Pago rechazó la creación del pago: '.$this->errorMessage($response));
        }

        $data = (array) ($response->json() ?? []);
        $initPoint = $this->isLive()
            ? ($data['init_point'] ?? $data['sandbox_init_point'] ?? null)
            : ($data['sandbox_init_point'] ?? $data['init_point'] ?? null);

        if (empty($data['id']) || ! $initPoint) {
            Log::error('Mercado Pago: preferencia sin enlace de pago', [
                'recharge' => $recharge->recharge_number,
                'response' => $data,
            ]);

            throw new RuntimeException('Mercado Pago no devolvió el enlace de pago. Intenta de nuevo.');
        }

        $payload['mercadopago'] = [
            'mode' => $this->isLive() ? 'live' : 'sandbox',
            'preference_id' => (string) $data['id'],
            'init_point' => (string) $initPoint,
            'redirect_url' => (string) $initPoint,
            'deposit' => (float) $recharge->depositAmount(),
        ];
        $payload['payment_status'] = 'pending';
        $payload['payment_result'] = [
            'gateway' => 'mercadopago',
            'preference_id' => (string) $data['id'],
            'status' => 'pending',
        ];

        $recharge->update([
            'expires_at' => $recharge->expires_at ?? now()->addDays((int) config('services.stp.payment_ttl_days', 3)),
            'provider_payload' => $payload,
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function createOxxoPayment(WalletRecharge $recharge, array $payload): void
    {
        $recharge->loadMissing('user');

        $body = [
            'transaction_amount' => (float) $recharge->depositAmount(),
            'description' => 'Recarga de saldo Senvios '.$recharge->recharge_number,
            'payment_method_id' => 'oxxo',
            'external_reference' => $recharge->recharge_number,
            'notification_url' => route('webhooks.mercadopago'),
            'date_of_expiration' => now('America/Mexico_City')
                ->addDays((int) config('services.stp.payment_ttl_days', 3))
                ->format('Y-m-d\TH:i:s.000P'),
            'payer' => $this->payer($recharge->user),
        ];

        try {
            $response = $this->client()
                ->withHeaders(['X-Idempotency-Key' => $recharge->recharge_number.'-oxxo'])
                ->post($this->baseUrl().'/v1/payments', $body);
        } catch (ConnectionException $e) {
            Log::error('Mercado Pago: error de conexión al crear pago OXXO', [
                'recharge' => $recharge->recharge_number,
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException('No se pudo conectar con Mercado Pago. Intenta de nuevo.');
        }

        if ($response->failed()) {
            Log::error('Mercado Pago: no se pudo crear el pago OXXO', [
                'recharge' => $recharge->recharge_number,
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new RuntimeException('Mercado Pago rechazó la referencia OXXO: '.$this->errorMessage($response));
        }

        $data = (array) ($response->json() ?? []);
        $paymentId = (string) ($data['id'] ?? '');

        if ($paymentId === '') {
            throw new RuntimeException('Mercado Pago no devolvió la referencia OXXO. Intenta de nuevo.');
        }

        $externalUrl = data_get($data, 'transaction_details.external_resource_url')
            ?? data_get($data, 'payment_method.ticket_url');
        $barcode = data_get($data, 'transaction_details.barcode.content')
            ?? data_get($data, 'payment_method.barcode_content')
            ?? data_get($data, 'barcode.content');
        $reference = data_get($data, 'payment_method_reference_id')
            ?? data_get($data, 'transaction_details.reference')
            ?? data_get($data, 'payment_method.reference')
            ?? $paymentId;

        $expiresAt = ! empty($data['date_of_expiration'])
            ? Carbon::parse((string) $data['date_of_expiration'])
            : now()->addDays((int) config('services.stp.payment_ttl_days', 3));

        $payload['oxxo'] = [
            'mode' => $this->isLive() ? 'live' : 'sandbox',
            'payment_id' => $paymentId,
            'reference' => (string) $reference,
            'barcode' => $barcode ? (string) $barcode : null,
            'external_resource_url' => $externalUrl ? (string) $externalUrl : null,
            'status' => (string) ($data['status'] ?? 'pending'),
            'status_detail' => (string) ($data['status_detail'] ?? ''),
            'deposit' => (float) $recharge->depositAmount(),
            'fee' => (float) $recharge->feeAmount(),
            'credits' => (float) $recharge->amount,
        ];
        $payload['payment_status'] = $this->normalizeStatus((string) ($data['status'] ?? 'pending'));
        $payload['payment_result'] = [
            'gateway' => 'mercadopago',
            'payment_id' => $paymentId,
            'method' => 'oxxo',
            'status' => (string) ($data['status'] ?? 'pending'),
            'status_detail' => (string) ($data['status_detail'] ?? ''),
            'amount' => (float) $recharge->depositAmount(),
        ];

        $recharge->update([
            'reference' => (string) $reference,
            'expires_at' => $expiresAt,
            'provider_payload' => $payload,
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @param  array<string, mixed>  $input
     */
    protected function createCardPayment(WalletRecharge $recharge, array $payload, array $input): void
    {
        $recharge->loadMissing('user');

        $token = trim((string) ($input['token'] ?? ''));
        $paymentMethodId = trim((string) ($input['payment_method_id'] ?? ''));

        if ($token === '' || $paymentMethodId === '') {
            throw new RuntimeException('No se recibieron los datos tokenizados de la tarjeta. Recarga la página e intenta de nuevo.');
        }

        $payer = $this->payer($recharge->user);
        $idType = trim((string) ($input['identification_type'] ?? ''));
        $idNumber = trim((string) ($input['identification_number'] ?? ''));

        if ($idType !== '' && $idNumber !== '') {
            $payer['identification'] = ['type' => $idType, 'number' => $idNumber];
        }

        $body = [
            'transaction_amount' => (float) $recharge->depositAmount(),
            'token' => $token,
            'description' => 'Recarga de saldo Senvios '.$recharge->recharge_number,
            'installments' => max(1, (int) ($input['installments'] ?? 1)),
            'payment_method_id' => $paymentMethodId,
            'external_reference' => $recharge->recharge_number,
            'notification_url' => route('webhooks.mercadopago'),
            'payer' => $payer,
        ];

        if (! empty($input['issuer_id'])) {
            $body['issuer_id'] = (string) $input['issuer_id'];
        }

        try {
            $response = $this->client()
                ->withHeaders(['X-Idempotency-Key' => $recharge->recharge_number.'-card'])
                ->post($this->baseUrl().'/v1/payments', $body);
        } catch (ConnectionException $e) {
            Log::error('Mercado Pago: error de conexión al cobrar tarjeta', [
                'recharge' => $recharge->recharge_number,
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException('No se pudo conectar con Mercado Pago. Intenta de nuevo.');
        }

        if ($response->failed()) {
            Log::warning('Mercado Pago: cobro con tarjeta rechazado por la API', [
                'recharge' => $recharge->recharge_number,
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new RuntimeException('Mercado Pago rechazó el cobro con tarjeta: '.$this->errorMessage($response));
        }

        $data = (array) ($response->json() ?? []);
        $paymentId = (string) ($data['id'] ?? '');
        $status = strtolower((string) ($data['status'] ?? ''));
        $statusDetail = (string) ($data['status_detail'] ?? '');
        $normalized = $this->normalizeStatus($status);

        if ($paymentId === '') {
            throw new RuntimeException('Mercado Pago no devolvió el resultado del cobro. Intenta de nuevo.');
        }

        if ($normalized === 'failed') {
            Log::warning('Mercado Pago: pago con tarjeta rechazado', [
                'recharge' => $recharge->recharge_number,
                'payment_id' => $paymentId,
                'status' => $status,
                'status_detail' => $statusDetail,
            ]);

            throw new RuntimeException($this->cardErrorMessage($statusDetail));
        }

        $payload['tarjeta'] = [
            'mode' => $this->isLive() ? 'live' : 'sandbox',
            'payment_id' => $paymentId,
            'status' => $status,
            'status_detail' => $statusDetail,
            'payment_method_id' => (string) ($data['payment_method_id'] ?? $paymentMethodId),
            'installments' => (int) ($data['installments'] ?? 1),
            'deposit' => (float) $recharge->depositAmount(),
        ];
        $payload['payment_status'] = $normalized;
        $payload['payment_result'] = [
            'gateway' => 'mercadopago',
            'payment_id' => $paymentId,
            'method' => 'tarjeta',
            'status' => $status,
            'status_detail' => $statusDetail,
            'amount' => (float) $recharge->depositAmount(),
        ];

        $recharge->update([
            'expires_at' => $recharge->expires_at ?? now()->addDays((int) config('services.stp.payment_ttl_days', 3)),
            'provider_payload' => $payload,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function payer(?User $user): array
    {
        $payer = [
            'email' => (string) ($user?->email ?: config('mail.from.address', 'pagos@senvios.com')),
        ];

        $name = trim((string) ($user?->name ?? ''));

        if ($name !== '') {
            $parts = preg_split('/\s+/', $name, 2) ?: [];
            $payer['first_name'] = $parts[0] ?? $name;
            $payer['last_name'] = $parts[1] ?? $parts[0] ?? $name;
        }

        return $payer;
    }

    /**
     * Consulta en Mercado Pago el estado real de una recarga pendiente.
     * Devuelve status: approved | pending | failed | unknown.
     *
     * @return array{status: string, payment: ?array<string, mixed>}
     */
    public function checkPayment(WalletRecharge $recharge, ?string $paymentId = null): array
    {
        if (! $this->isEnabled()) {
            return ['status' => 'unknown', 'payment' => null];
        }

        try {
            $payment = null;

            if ($paymentId) {
                $payment = $this->getPayment($paymentId);
            } else {
                $stored = data_get($recharge->provider_payload, 'oxxo.payment_id')
                    ?? data_get($recharge->provider_payload, 'tarjeta.payment_id');

                if ($stored) {
                    $payment = $this->getPayment((string) $stored);
                } elseif ($recharge->method === 'mercadopago') {
                    $payment = $this->searchPayment($recharge);
                }
            }
        } catch (RuntimeException $e) {
            Log::warning('Mercado Pago: no se pudo verificar el pago', [
                'recharge' => $recharge->recharge_number,
                'error' => $e->getMessage(),
            ]);

            return ['status' => 'unknown', 'payment' => null];
        }

        if (! $payment) {
            return ['status' => 'unknown', 'payment' => null];
        }

        return $this->evaluatePayment($recharge, $payment);
    }

    /**
     * @param  array<string, mixed>  $payment
     * @return array{status: string, payment: ?array<string, mixed>}
     */
    public function evaluatePayment(WalletRecharge $recharge, array $payment): array
    {
        $externalReference = (string) ($payment['external_reference'] ?? '');

        if ($externalReference !== '' && $externalReference !== $recharge->recharge_number) {
            Log::warning('Mercado Pago: el pago no corresponde a la recarga', [
                'recharge' => $recharge->recharge_number,
                'external_reference' => $externalReference,
            ]);

            return ['status' => 'unknown', 'payment' => $payment];
        }

        $status = strtolower((string) ($payment['status'] ?? ''));
        $normalized = $this->normalizeStatus($status);

        if ($normalized === 'approved') {
            $amount = (float) ($payment['transaction_amount'] ?? 0);

            if ($amount + 0.01 < (float) $recharge->depositAmount()) {
                Log::warning('Mercado Pago: monto menor al esperado', [
                    'recharge' => $recharge->recharge_number,
                    'recibido' => $amount,
                    'esperado' => (float) $recharge->depositAmount(),
                ]);

                return ['status' => 'unknown', 'payment' => $payment];
            }

            return ['status' => 'approved', 'payment' => $payment];
        }

        if ($normalized === 'failed') {
            return ['status' => 'failed', 'payment' => $payment];
        }

        return ['status' => 'pending', 'payment' => $payment];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getPayment(string $paymentId): ?array
    {
        if (! $this->isEnabled() || trim($paymentId) === '') {
            return null;
        }

        try {
            $response = $this->client()->get($this->baseUrl().'/v1/payments/'.rawurlencode($paymentId));
        } catch (ConnectionException $e) {
            throw new RuntimeException('No se pudo conectar con Mercado Pago.');
        }

        if (! $response->successful()) {
            Log::warning('Mercado Pago: no se pudo consultar el pago', [
                'payment_id' => $paymentId,
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            return null;
        }

        $data = $response->json();

        return is_array($data) ? $data : null;
    }

    /**
     * Busca un pago aprobado por la referencia externa de la recarga (Checkout Pro).
     *
     * @return array<string, mixed>|null
     */
    protected function searchPayment(WalletRecharge $recharge): ?array
    {
        try {
            $response = $this->client()->get($this->baseUrl().'/v1/payments/search', [
                'external_reference' => $recharge->recharge_number,
                'sort' => 'date_created',
                'criteria' => 'desc',
            ]);
        } catch (ConnectionException $e) {
            throw new RuntimeException('No se pudo conectar con Mercado Pago.');
        }

        if (! $response->successful()) {
            return null;
        }

        $results = (array) ($response->json('results') ?? []);

        foreach ($results as $result) {
            if (! is_array($result)) {
                continue;
            }

            $normalized = $this->normalizeStatus((string) ($result['status'] ?? ''));

            if ($normalized === 'approved') {
                $amount = (float) ($result['transaction_amount'] ?? 0);

                if ($amount + 0.01 >= (float) $recharge->depositAmount()) {
                    return $result;
                }
            }
        }

        return null;
    }

    public function verifyWebhook(Request $request): bool
    {
        $secret = trim((string) config('services.mercadopago.webhook_secret'));

        if ($secret === '') {
            return false;
        }

        $xSignature = (string) $request->header('x-signature', '');
        $xRequestId = (string) $request->header('x-request-id', '');
        $dataId = (string) ($request->query('data.id') ?? $request->input('data.id', ''));

        if ($xSignature === '' || $xRequestId === '' || $dataId === '') {
            return false;
        }

        $parts = [];

        foreach (explode(',', $xSignature) as $part) {
            $pair = explode('=', $part, 2);

            if (count($pair) === 2) {
                $parts[trim($pair[0])] = trim($pair[1]);
            }
        }

        $ts = $parts['ts'] ?? '';
        $v1 = $parts['v1'] ?? '';

        if ($ts === '' || $v1 === '') {
            return false;
        }

        $manifest = "id:{$dataId};request-id:{$xRequestId};ts:{$ts};";
        $expected = hash_hmac('sha256', $manifest, $secret);

        return hash_equals($expected, strtolower($v1));
    }

    public function parseWebhook(Request $request): ?array
    {
        $body = $request->json()->all();
        $type = (string) ($request->query('type') ?? $request->query('topic') ?? data_get($body, 'type') ?? data_get($body, 'topic') ?? '');
        $action = (string) data_get($body, 'action', '');
        $dataId = (string) ($request->query('data.id') ?? data_get($body, 'data.id') ?? '');

        if ($dataId === '') {
            return null;
        }

        $isPayment = $type === 'payment' || str_starts_with($action, 'payment.');

        if (! $isPayment) {
            return null;
        }

        return [
            'payment_id' => $dataId,
            'status' => 'lookup',
            'reference' => null,
            'amount' => null,
            'event_id' => data_get($body, 'id'),
            'raw' => is_array($body) ? $body : [],
        ];
    }

    public function normalizeStatus(string $status): string
    {
        return match (strtolower($status)) {
            'approved' => 'approved',
            'rejected', 'cancelled', 'refunded', 'charged_back' => 'failed',
            'pending', 'in_process', 'authorized', 'in_mediation' => 'pending',
            default => 'pending',
        };
    }

    protected function errorMessage(Response $response): string
    {
        $json = $response->json();

        if (is_array($json)) {
            $message = $json['message'] ?? $json['error'] ?? null;

            if (! $message && ! empty($json['cause'][0]['description'])) {
                $message = $json['cause'][0]['description'];
            }

            if (is_string($message) && $message !== '') {
                return mb_substr($message, 0, 180);
            }
        }

        return 'error de la pasarela (HTTP '.$response->status().').';
    }

    protected function cardErrorMessage(string $statusDetail): string
    {
        return match ($statusDetail) {
            'cc_rejected_insufficient_amount' => 'Fondos insuficientes en la tarjeta.',
            'cc_rejected_bad_filled_security_code' => 'El código de seguridad (CVV) es incorrecto.',
            'cc_rejected_bad_filled_date' => 'La fecha de expiración es incorrecta.',
            'cc_rejected_bad_filled_card_number' => 'El número de tarjeta es incorrecto.',
            'cc_rejected_bad_filled_other' => 'Revisa los datos de la tarjeta e intenta de nuevo.',
            'cc_rejected_call_for_authorize' => 'Tu banco requiere que autorices el pago.',
            'cc_rejected_duplicated_payment' => 'Este pago ya fue registrado. Revisa tu historial.',
            'cc_rejected_high_risk' => 'El pago fue rechazado por seguridad.',
            default => 'El pago fue rechazado por el banco o Mercado Pago. Intenta con otra tarjeta.',
        };
    }
}
