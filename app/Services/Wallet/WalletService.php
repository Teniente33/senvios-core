<?php

namespace App\Services\Wallet;

use App\Exceptions\InsufficientBalanceException;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletRecharge;
use App\Models\WalletTransaction;
use App\Services\Payments\Contracts\PaymentGateway;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class WalletService
{
    public function __construct(protected PaymentGateway $gateway) {}

    public function walletFor(User $user): Wallet
    {
        return Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0, 'currency' => 'MXN']
        );
    }

    /**
     * Crea una orden de recarga de saldo (SPEI o CoDi). No crea suscripciones:
     * el saldo se acredita cuando se confirma la transferencia o el pago CoDi.
     */
    public function createRecharge(User $user, float $amount, string $method = 'spei'): WalletRecharge
    {
        if (! in_array($method, ['spei', 'codi'], true)) {
            throw new RuntimeException('Método de recarga no disponible.');
        }

        $min = (float) config('services.stp.min_recharge', 100);
        $max = (float) config('services.stp.max_recharge', 100000);

        if ($amount < $min) {
            throw new RuntimeException('El monto mínimo de recarga es $'.number_format($min, 2).' MXN.');
        }

        if ($amount > $max) {
            throw new RuntimeException('El monto máximo de recarga es $'.number_format($max, 2).' MXN.');
        }

        $wallet = $this->walletFor($user);

        return DB::transaction(function () use ($user, $wallet, $amount, $method) {
            $recharge = WalletRecharge::create([
                'recharge_number' => 'REC-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'amount' => round($amount, 2),
                'currency' => $wallet->currency ?? 'MXN',
                'method' => $method,
                'provider' => 'stp',
                'status' => 'pending',
                'reference' => $this->makeReference(),
                'concept' => 'Recarga de saldo Senvios',
            ]);

            $this->gateway->createCharge($recharge, $method);

            return $recharge->refresh();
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
