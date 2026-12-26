<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletRecharge extends Model
{
    protected $fillable = [
        'recharge_number',
        'user_id',
        'wallet_id',
        'amount',
        'currency',
        'method',
        'provider',
        'status',
        'reference',
        'clabe',
        'concept',
        'paid_at',
        'expires_at',
        'provider_payload',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'expires_at' => 'datetime',
        'provider_payload' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isCodi(): bool
    {
        return $this->method === 'codi';
    }

    public function methodLabel(): string
    {
        return match ($this->method) {
            'codi' => 'CoDi (STP)',
            'spei' => 'Transferencia SPEI (STP)',
            'oxxo' => 'OXXO Pay',
            'paypal' => 'PayPal',
            'mercadopago' => 'Mercado Pago',
            'tarjeta' => 'Tarjeta de débito o crédito',
            'stripe' => 'Tarjeta (Stripe)',
            default => strtoupper($this->method),
        };
    }

    public function codiData(): array
    {
        return (array) ($this->provider_payload['codi'] ?? []);
    }

    public function speiData(): array
    {
        return (array) ($this->provider_payload['spei'] ?? []);
    }

    public function oxxoData(): array
    {
        return (array) ($this->provider_payload['oxxo'] ?? []);
    }

    public function depositAmount(): float
    {
        return (float) ($this->provider_payload['deposit'] ?? $this->amount);
    }

    public function feeAmount(): float
    {
        return (float) ($this->provider_payload['fee'] ?? 0);
    }

    public function paymentData(string $gateway): array
    {
        return (array) ($this->provider_payload[$gateway] ?? []);
    }

    /**
     * URL a la que se redirige al cliente para pagar (PayPal o Mercado Pago).
     */
    public function redirectUrl(): ?string
    {
        return match ($this->method) {
            'paypal' => $this->paymentData('paypal')['approve_url'] ?? null,
            'mercadopago' => $this->paymentData('mercadopago')['init_point'] ?? null,
            'stripe' => $this->paymentData('stripe')['url'] ?? null,
            default => null,
        };
    }

    public function paymentStatus(): string
    {
        return (string) ($this->provider_payload['payment_status'] ?? $this->status);
    }
}
