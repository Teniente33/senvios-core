<?php

namespace App\Services\Payments;

use App\Models\Wallet;
use App\Models\WalletRecharge;
use App\Services\Payments\Contracts\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Pasarela STP para recargas de saldo prepago (SPEI, CoDi, OXXO y otros
 * métodos con referencia de pago).
 *
 * Cada cuenta de Senvios (cartera) recibe su propio número de cuenta y CLABE
 * de STP. Con esa CLABE el cliente transfiere por SPEI y STP avisa el depósito
 * por webhook para acreditar el saldo. En producción configura STP_CLABE o
 * STP_CREATE_ACCOUNT_URL, STP_COMPANY, STP_PRIVATE_KEY y STP_WEBHOOK_SECRET.
 */
class StpGateway implements PaymentGateway
{
    public function createCharge(WalletRecharge $recharge, string $method): void
    {
        $expiresAt = $recharge->expires_at
            ?? now()->addDays((int) config('services.stp.payment_ttl_days', 3));

        $recharge->loadMissing('wallet');
        $wallet = $recharge->wallet;
        $account = $wallet ? $this->ensureAccount($wallet) : null;

        $payload = $recharge->provider_payload ?? [];

        switch ($method) {
            case 'spei':
                $payload['spei'] = [
                    'account_number' => $account['account_number'] ?? null,
                    'clabe' => $account['clabe'] ?? null,
                    'beneficiary' => (string) config('services.stp.beneficiary', 'Shipkraken SAPI DE CV'),
                    'beneficiary_rfc' => (string) config('services.stp.beneficiary_rfc', 'SHI171108R23'),
                ];

                if ($account) {
                    $order = $this->createSpeiOrder($recharge, $account['clabe']);
                    $payload = array_merge($payload, $order['payload']);

                    if (! empty($order['clabe']) && $order['clabe'] !== $account['clabe']) {
                        $account['clabe'] = $order['clabe'];
                        $wallet->update(['stp_clabe' => $account['clabe']]);
                    }
                }

                $recharge->update([
                    'clabe' => $account['clabe'] ?? $recharge->clabe,
                    'expires_at' => $expiresAt,
                    'provider_payload' => $payload,
                ]);
                break;

            case 'codi':
                $codi = $this->createCodiOrder($recharge, $account['clabe'] ?? '');

                $recharge->update([
                    'clabe' => $account['clabe'] ?? $recharge->clabe,
                    'expires_at' => $expiresAt,
                    'provider_payload' => array_merge($payload, $codi),
                ]);
                break;

            case 'oxxo':
                $reference = $this->generateOxxoReference();
                $payload['oxxo'] = [
                    'reference' => $reference,
                    'deposit' => $payload['deposit'] ?? (float) $recharge->amount,
                    'fee' => $payload['fee'] ?? 0,
                    'credits' => $payload['credits'] ?? (float) $recharge->amount,
                ];

                $recharge->update([
                    'reference' => $reference,
                    'expires_at' => $expiresAt,
                    'provider_payload' => $payload,
                ]);
                break;

            default:
                $payload[$method] = [
                    'mode' => $this->isSandbox() ? 'sandbox' : 'production',
                    'reference' => $recharge->reference,
                ];

                $recharge->update([
                    'expires_at' => $expiresAt,
                    'provider_payload' => $payload,
                ]);
                break;
        }
    }

    /**
     * Devuelve (y asigna si hace falta) el número de cuenta y CLABE STP de
     * una cartera. En sandbox se generan localmente; en producción se piden a
     * STP si hay endpoint configurado o se usa la CLABE de la empresa.
     *
     * @return array{account_number: string, clabe: string}
     */
    public function ensureAccount(Wallet $wallet): array
    {
        if ($wallet->stp_clabe && $wallet->stp_account_number) {
            return [
                'account_number' => (string) $wallet->stp_account_number,
                'clabe' => (string) $wallet->stp_clabe,
            ];
        }

        $account = $this->isSandbox()
            ? $this->generateAccount()
            : $this->provisionAccount($wallet);

        $wallet->update([
            'stp_account_number' => $account['account_number'],
            'stp_clabe' => $account['clabe'],
        ]);

        return $account;
    }

    /**
     * @return array{account_number: string, clabe: string}
     */
    protected function provisionAccount(Wallet $wallet): array
    {
        $url = config('services.stp.create_account_url');

        if ($url) {
            $payload = [
                'cliente' => $wallet->user?->name,
                'email' => $wallet->user?->email,
                'referencia' => 'WALLET-'.$wallet->id,
            ];

            $data = $this->postToStp($url, $payload, null);

            $clabe = $data['clabe'] ?? $data['cuenta'] ?? null;
            $accountNumber = $data['numero_cuenta'] ?? $data['account_number'] ?? $clabe;

            if ($clabe) {
                return [
                    'account_number' => (string) ($accountNumber ?: $clabe),
                    'clabe' => (string) $clabe,
                ];
            }

            throw new RuntimeException('STP no devolvió la CLABE de la cuenta.');
        }

        $clabe = config('services.stp.clabe');

        if ($clabe) {
            return [
                'account_number' => (string) ($wallet->stp_account_number ?: $clabe),
                'clabe' => (string) $clabe,
            ];
        }

        throw new RuntimeException('Falta configurar STP_CLABE o STP_CREATE_ACCOUNT_URL para asignar cuentas STP.');
    }

    /**
     * @return array{account_number: string, clabe: string}
     */
    protected function generateAccount(): array
    {
        do {
            $accountNumber = str_pad((string) random_int(0, 9999999999), 10, '0', STR_PAD_LEFT);
        } while (Wallet::where('stp_account_number', $accountNumber)->exists());

        do {
            $clabe = $this->generateClabe();
        } while (Wallet::where('stp_clabe', $clabe)->exists());

        return [
            'account_number' => $accountNumber,
            'clabe' => $clabe,
        ];
    }

    /**
     * Genera una CLABE válida de 18 dígitos con prefijo STP (646180).
     */
    protected function generateClabe(): string
    {
        $body = '646180'.str_pad((string) random_int(0, 99999999999), 11, '0', STR_PAD_LEFT);

        return $body.$this->clabeCheckDigit($body);
    }

    protected function clabeCheckDigit(string $body): int
    {
        $weights = [3, 7, 1];
        $sum = 0;

        for ($i = 0; $i < 17; $i++) {
            $sum += ((int) $body[$i] * $weights[$i % 3]) % 10;
        }

        return (10 - ($sum % 10)) % 10;
    }

    protected function generateOxxoReference(): string
    {
        do {
            $reference = (string) random_int(1000000000000000, 9999999999999999);
        } while (WalletRecharge::where('reference', $reference)->exists());

        return $reference;
    }

    /**
     * @return array{payload: array, clabe?: string}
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

    protected function createCodiOrder(WalletRecharge $recharge, string $clabe): array
    {
        if ($this->isSandbox()) {
            return [
                'codi' => [
                    'mode' => 'sandbox',
                    'message' => 'CoDi en modo pruebas. Usa el botón de simulación para acreditar el saldo.',
                ],
            ];
        }

        $codiUrl = config('services.stp.codi_url');

        if (! $codiUrl) {
            throw new RuntimeException('Falta configurar STP_CODI_URL para cobrar con CoDi.');
        }

        return [
            'codi' => $this->postToStp($codiUrl, $this->payload($recharge, $clabe), $recharge),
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

    protected function postToStp(string $url, array $payload, ?WalletRecharge $recharge): array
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
                'recharge' => $recharge?->recharge_number,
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
        $clabe = $data['clabe'] ?? $data['cuenta'] ?? $data['clabe_beneficiario'] ?? null;
        $status = $data['estatus'] ?? $data['status'] ?? null;

        if (! $status || (! $reference && ! $clabe)) {
            return null;
        }

        $paidStatuses = ['PAGADO', 'LIQUIDADO', 'PAID', 'COMPLETED', 'SUCCESS'];

        return [
            'reference' => $reference ? (string) $reference : null,
            'clabe' => $clabe ? (string) $clabe : null,
            'status' => in_array(strtoupper((string) $status), $paidStatuses, true) ? 'paid' : 'other',
            'amount' => isset($data['monto']) ? (float) $data['monto'] : (isset($data['amount']) ? (float) $data['amount'] : null),
            'event_id' => $data['id'] ?? $data['clave_rastreo'] ?? $data['folio'] ?? null,
            'raw' => $data,
        ];
    }

    protected function isSandbox(): bool
    {
        return config('services.stp.mode', 'sandbox') !== 'production';
    }
}
