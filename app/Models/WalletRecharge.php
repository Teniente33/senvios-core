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

    public function isCodi(): bool
    {
        return $this->method === 'codi';
    }

    public function methodLabel(): string
    {
        return match ($this->method) {
            'codi' => 'CoDi (STP)',
            'spei' => 'Transferencia SPEI (STP)',
            default => strtoupper($this->method),
        };
    }

    public function codiData(): array
    {
        return (array) ($this->provider_payload['codi'] ?? []);
    }
}
