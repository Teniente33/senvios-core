<?php

namespace App\Services\Wallet;

use App\Exceptions\InsufficientBalanceException;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletRecharge;
use App\Models\WalletTransaction;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class WalletService
{
    public const METHODS = ['spei', 'codi', 'oxxo', 'paypal', 'mercadopago', 'tarjeta', 'stripe'];

    public function __construct(protected PaymentGatewayManager $gateways) {}

    public function walletFor(User $user): Wallet
    {
        return Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0, 'currency' => 'MXN']
        );
    }

    /**
     * Calcula la comisión y los créditos netos de un depósito según el método.
     *
     * @return array{deposit: float, fee: float, credits: float, fee_rate: float, fee_fixed: float}
     */
    public static function quote(float $deposit, string $method): array
    {
        $rate = match ($method) {
            'oxxo' => (float) config('services.stp.oxxo_fee_rate', 4.52),
            'mercadopago' => (float) config('services.stp.mercadopago_fee_rate', 2.55),
            'tarjeta' => (float) config('services.stp.card_fee_rate', 2.55),
            'paypal' => (float) config('services.stp.paypal_fee_rate', 3.02),
            'stripe' => (float) config('services.stp.stripe_fee_rate', 3.6),
            default => 0.0,
        };

        $fixed = match ($method) {
            'paypal' => (float) config('services.stp.paypal_fee_fixed', 4.64),
            'stripe' => (float) config('services.stp.stripe_fee_fixed', 3.00),
            default => 0.0,
        };
        $deposit = round($deposit, 2);
        $fee = min($deposit, round($deposit * $rate / 100 + $fixed, 2));

        return [
            'deposit' => $deposit,
            'fee' => $fee,
            'credits' => round($deposit - $fee, 2),
            'fee_rate' => $rate,
            'fee_fixed' => $fixed,
        ];
    }

    public static function minFor(string $method): float
    {
        if (in_array($method, ['paypal', 'mercadopago', 'tarjeta', 'stripe'], true)) {
            return (float) config('services.stp.paypal_min', 10);
        }

        return (float) config('services.stp.min_recharge', 100);
    }

    /**
     * Crea una orden de recarga de saldo. No crea suscripciones: el saldo se
     * acredita cuando se confirma el pago.
     */
    public function createRecharge(User $user, float $amount, string $method = 'spei', array $options = []): WalletRecharge
    {
        if (! in_array($method, self::METHODS, true)) {
            throw new RuntimeException('Método de recarga no disponible.');
        }

        $min = self::minFor($method);
        $max = (float) config('services.stp.max_recharge', 100000);

        if ($amount < $min) {
            throw new RuntimeException('El monto mínimo de recarga es $'.number_format($min, 2).' MXN.');
        }

        if ($amount > $max) {
            throw new RuntimeException('El monto máximo de recarga es $'.number_format($max, 2).' MXN.');
        }

        $quote = self::quote((float) $amount, $method);

        if ($quote['credits'] <= 0) {
            throw new RuntimeException('El monto es demasiado bajo para cubrir la comisión.');
        }

        $wallet = $this->walletFor($user);

        $recharge = DB::transaction(function () use ($user, $wallet, $quote, $method, $options) {
            $payload = $quote + ['method' => $method];

            // Datos tokenizados de tarjeta (nunca PAN/CVV): solo se usan una vez.
            if ($options) {
                $payload['payment_input'] = $options;
            }

            $recharge = WalletRecharge::create([
                'recharge_number' => 'REC-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'amount' => $quote['credits'],
                'currency' => $wallet->currency ?? 'MXN',
                'method' => $method,
                'provider' => match (true) {
                    in_array($method, ['spei', 'codi'], true) => 'stp',
                    $method === 'paypal' => 'paypal',
                    $method === 'stripe' => 'stripe',
                    default => 'mercadopago',
                },
                'status' => 'pending',
                'reference' => $this->makeReference(),
                'concept' => 'Recarga de saldo Senvios',
                'provider_payload' => $payload,
            ]);

            $this->gateways->forMethod($method)->createCharge($recharge, $method);

            return $recharge->refresh();
        });

        // Algunos pagos (tarjeta) se aprueban en la misma respuesta de la pasarela.
        if ($recharge->isPending() && ($recharge->provider_payload['payment_status'] ?? null) === 'approved') {
            $this->markRechargePaid($recharge, (array) ($recharge->provider_payload['payment_result'] ?? []));
            $recharge->refresh();
        }

        return $recharge;
    }

    /**
     * Marca una recarga pendiente como fallida (pago rechazado/cancelado).
     * No toca recargas ya pagadas.
     */
    public function markRechargeFailed(WalletRecharge $recharge, array $payload = []): WalletRecharge
    {
        return DB::transaction(function () use ($recharge, $payload) {
            $fresh = WalletRecharge::whereKey($recharge->id)->lockForUpdate()->first();

            if (! $fresh || ! $fresh->isPending()) {
                return $fresh ?? $recharge;
            }

            $fresh->update([
                'status' => 'failed',
                'provider_payload' => array_merge($fresh->provider_payload ?? [], [
                    'payment_status' => 'failed',
                    'failed_payload' => $payload,
                ]),
            ]);

            return $fresh;
        });
    }

    /**
     * Confirma una recarga (webhook STP, confirmación del admin o simulación).
     * Acredita el saldo una sola vez. Es idempotente.
     */
    public function markRechargePaid(WalletRecharge $recharge, array $payload = []): WalletRecharge
    {
        if ($recharge->isPaid()) {
            return $recharge;
        }

        return DB::transaction(function () use ($recharge, $payload) {
            $fresh = WalletRecharge::whereKey($recharge->id)->lockForUpdate()->firstOrFail();

            // Solo se acredita una recarga pendiente; una pagada o cancelada no se toca.
            if (! $fresh->isPending()) {
                return $fresh;
            }

            $fresh->update([
                'status' => 'paid',
                'paid_at' => now(),
                'provider_payload' => array_merge($fresh->provider_payload ?? [], ['paid_payload' => $payload]),
            ]);

            $fresh->loadMissing('user');

            $this->credit(
                $fresh->user,
                (float) $fresh->amount,
                'Recarga '.$fresh->recharge_number.' · '.$fresh->methodLabel(),
                ['recharge_id' => $fresh->id, 'method' => $fresh->method],
                $fresh,
                'RC-'.$fresh->reference
            );

            return $fresh;
        });
    }

    /**
     * Suma saldo a la cartera del usuario y registra el movimiento.
     */
    public function credit(
        User $user,
        float $amount,
        string $concept,
        array $meta = [],
        ?WalletRecharge $recharge = null,
        ?string $reference = null
    ): WalletTransaction {
        if ($amount <= 0) {
            throw new RuntimeException('El monto a acreditar debe ser mayor a cero.');
        }

        return DB::transaction(function () use ($user, $amount, $concept, $meta, $recharge, $reference) {
            $wallet = $this->lockWallet($user);
            $balance = round((float) $wallet->balance + $amount, 2);

            $wallet->update(['balance' => $balance]);

            return $wallet->transactions()->create([
                'user_id' => $user->id,
                'wallet_recharge_id' => $recharge?->id,
                'type' => 'credit',
                'amount' => round($amount, 2),
                'balance_after' => $balance,
                'concept' => $concept,
                'reference' => $reference,
                'metadata' => $meta ?: null,
            ]);
        });
    }

    /**
     * Resta saldo de la cartera del usuario (por ejemplo, al crear un envío).
     */
    public function debit(
        User $user,
        float $amount,
        string $concept,
        array $meta = [],
        ?int $shipmentId = null
    ): WalletTransaction {
        if ($amount <= 0) {
            throw new RuntimeException('El monto a cobrar debe ser mayor a cero.');
        }

        return DB::transaction(function () use ($user, $amount, $concept, $meta, $shipmentId) {
            $wallet = $this->lockWallet($user);
            $available = (float) $wallet->balance;

            if ($available + 0.001 < $amount) {
                throw new InsufficientBalanceException($amount, $available);
            }

            $balance = round($available - $amount, 2);

            $wallet->update(['balance' => $balance]);

            return $wallet->transactions()->create([
                'user_id' => $user->id,
                'shipment_id' => $shipmentId,
                'type' => 'debit',
                'amount' => round($amount, 2),
                'balance_after' => $balance,
                'concept' => $concept,
                'metadata' => $meta ?: null,
            ]);
        });
    }

    protected function lockWallet(User $user): Wallet
    {
        $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->first();

        if (! $wallet) {
            $this->walletFor($user);
            $wallet = Wallet::where('user_id', $user->id)->lockForUpdate()->firstOrFail();
        }

        return $wallet;
    }

    protected function makeReference(): string
    {
        do {
            // Referencia numérica de 10 dígitos compatible con abonos SPEI/STP.
            $reference = now()->format('ymd').str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (WalletRecharge::where('reference', $reference)->exists());

        return $reference;
    }
}
