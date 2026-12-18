<?php

namespace App\Services\Payments;

use App\Models\WalletRecharge;
use App\Services\Payments\Contracts\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Pasarela STP para recargas de saldo prepago (SPEI y CoDi).
 *
 * STP recibe transferencias SPEI en una cuenta CLABE con una referencia, y
 * tambien cobros con CoDi. El cliente elige el monto, transfiere o paga con
 * CoDi, y STP avisa el abono por webhook para acreditar el saldo.
 *
 * En produccion configura STP_CLABE, STP_COMPANY, STP_PRIVATE_KEY,
 * STP_WEBHOOK_SECRET y, si aplica, STP_CREATE_ORDER_URL / STP_CODI_URL /
 * STP_BASE_URL con los datos de tu contrato STP.
 */
class StpGateway implements PaymentGateway
{
    public function createCharge(WalletRecharge $recharge, string $method): void
    {
        $expiresAt = $recharge->expires_at
            ?? now()->addDays((int) config('services.stp.payment_ttl_days', 3));

        $clabe = $this->resolveClabe();

        $extra = $method === 'codi'
            ? $this->createCodiOrder($recharge, $clabe)
            : $this->createSpeiOrder($recharge, $clabe);

        $recharge->update([
            'clabe' => $extra['clabe'] ?? $clabe,
            'expires_at' => $expiresAt,
            'provider_payload' => array_merge($recharge->provider_payload ?? [], $extra['payload']),
        ]);
    }

    /**
     * @return array{payload: array, reference?: string}
     */
    protected function createSpeiOrder(WalletRecharge $recharge, string $clabe): array
    {
        $orderUrl = config('services.stp.create_order_url');

        if (! $this->isSandbox() && $orderUrl) {
            $data = $this->postToStp($orderUrl, $this->payload($recharge, $clabe), $recharge);

            $updatedReference = $data['referencia'] ?? $data['reference'] ?? null;

            if ($updatedReference && $updatedReference !== $recharge->reference) {
                $recharge->update(['reference' => $updatedReference]);
            }

            return [
                'clabe' => $data['clabe'] ?? $data['cuenta'] ?? $clabe,
                'payload' => ['create_order' => $data],
            ];
        }

        return [
            'payload' => ['mode' => $this->isSandbox() ? 'sandbox' : 'production'],
        ];
    }

    /**
     * @return array{payload: array}
     */
    protected function createCodiOrder(WalletRecharge $recharge, string $clabe): array
    {
        if ($this->isSandbox()) {
            return [
                'payload' => ['codi' => [
                    'mode' => 'sandbox',
                    'message' => 'CoDi en modo pruebas. Usa el botón de simulación para acreditar el saldo.',
                ]],
            ];
        }

        $codiUrl = config('services.stp.codi_url');

        if (! $codiUrl) {
            throw new RuntimeException('Falta configurar STP_CODI_URL para cobrar con CoDi.');
        }

        return [
            'payload' => ['codi' => $this->postToStp($codiUrl, $this->payload($recharge, $clabe), $recharge)],
        ];
    }

    protected function payload(WalletRecharge $recharge, string $clabe): array
    {
        return [
            'cuenta' => $clabe,
            'referencia' => $recharge->reference,
            'monto' => (float) $recharge->amount,
            'concepto' => $recharge->concept,
            'cliente' => $recharge->user?->name,
            'email' => $recharge->user?->email,
        ];
    }

    protected function resolveClabe(): string
    {
        $clabe = $this->isSandbox()
            ? (config('services.stp.clabe') ?: config('services.stp.sandbox_clabe'))
            : config('services.stp.clabe');

        if (! $clabe) {
            throw new RuntimeException('Falta configurar STP_CLABE para recibir pagos.');
        }

        return (string) $clabe;
    }

    protected function postToStp(string $url, array $payload, WalletRecharge $recharge): array
    {
        $baseUrl = config('services.stp.base_url');
        $endpoint = str_starts_with($url, 'http') ? $url : rtrim((string) $baseUrl, '/').'/'.ltrim($url, '/');

        $response = Http::timeout(20)
            ->withHeaders([
                'X-Company' => (string) config('services.stp.company'),
                'X-Api-Key' => (string) config('services.stp.private_key'),
            ])
            ->post($endpoint, $payload);

        if ($response->failed()) {
            Log::error('STP: no se pudo crear la orden de cobro', [
                'recharge' => $recharge->recharge_number,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw new RuntimeException('STP no respondió al crear la orden de cobro.');
        }

        return $response->json() ?? [];
    }

    public function verifyWebhook(Request $request): bool
    {
        $secret = (string) config('services.stp.webhook_secret');

        if ($secret === '') {
            return false;
        }

        $signature = (string) $request->header('X-STP-Signature', '');

        if ($signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $request->getContent(), $secret);

        return hash_equals($expected, strtolower($signature));
    }

    public function parseWebhook(Request $request): ?array
    {
        $data = $request->json()->all();

        $reference = $data['referencia'] ?? $data['reference'] ?? null;
        $status = $data['estatus'] ?? $data['status'] ?? null;

        if (! $reference || ! $status) {
            return null;
        }

        $paidStatuses = ['PAGADO', 'LIQUIDADO', 'PAID', 'COMPLETED', 'SUCCESS'];

        return [
            'reference' => (string) $reference,
            'status' => in_array(strtoupper((string) $status), $paidStatuses, true) ? 'paid' : 'other',
            'amount' => isset($data['monto']) ? (float) $data['monto'] : (isset($data['amount']) ? (float) $data['amount'] : null),
            'raw' => $data,
        ];
    }

    protected function isSandbox(): bool
    {
        return config('services.stp.mode', 'sandbox') !== 'production';
    }
}
