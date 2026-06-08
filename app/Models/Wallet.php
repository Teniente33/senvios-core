<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Wallet extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_SUSPENDED = 'suspended';

    public const DIRECTION_CREDIT = 'credit';
    public const DIRECTION_DEBIT = 'debit';

    protected $fillable = [
        'company_id',
        'user_id',
        'wallet_number',
        'name',
        'currency',
        'balance',
        'status',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function recharges(): HasMany
    {
        return $this->hasMany(WalletRecharge::class);
    }

    public function latestTransaction(): HasOne
    {
        return $this->hasOne(WalletTransaction::class)
            ->latestOfMany();
    }

    public function latestRechargeTransaction(): HasOne
    {
        return $this->hasOne(WalletTransaction::class)
            ->where('type', 'recharge')
            ->where('direction', self::DIRECTION_CREDIT)
            ->latestOfMany();
    }

    public function latestDebitTransaction(): HasOne
    {
        return $this->hasOne(WalletTransaction::class)
            ->where('direction', self::DIRECTION_DEBIT)
            ->latestOfMany();
    }

    public function pendingRecharges(): HasMany
    {
        return $this->recharges()
            ->where('status', 'pending');
    }

    public function approvedRecharges(): HasMany
    {
        return $this->recharges()
            ->where('status', 'approved');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getTotalCreditsAttribute(): float
    {
        return (float) $this->transactions()
            ->where('direction', self::DIRECTION_CREDIT)
            ->sum('amount');
    }

    public function getTotalDebitsAttribute(): float
    {
        return (float) $this->transactions()
            ->where('direction', self::DIRECTION_DEBIT)
            ->sum('amount');
    }

    public function getNetFlowAttribute(): float
    {
        return $this->total_credits - $this->total_debits;
    }

    public function getLastRechargeAttribute(): ?WalletTransaction
    {
        return $this->transactions()
            ->where('type', 'recharge')
            ->where('direction', self::DIRECTION_CREDIT)
            ->latest()
            ->first();
    }

    public function getLastMovementAttribute(): ?WalletTransaction
    {
        return $this->transactions()
            ->latest()
            ->first();
    }

    public function getDisplayNumberAttribute(): string
    {
        return $this->wallet_number
            ?? 'WAL-' . str_pad((string) $this->id, 8, '0', STR_PAD_LEFT);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name
            ?? 'Wallet Principal';
    }

    public function getMonthlyAverageRechargeAttribute(): float
    {
        $months = max(
            1,
            now()->diffInMonths($this->created_at) + 1
        );

        return $this->total_credits / $months;
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /*
    |--------------------------------------------------------------------------
    | Compatibility Methods
    |--------------------------------------------------------------------------
    | Estos métodos se conservan porque ya los usamos en vistas/controladores.
    |--------------------------------------------------------------------------
    */

    public function totalCredits(): float
    {
        return $this->total_credits;
    }

    public function totalDebits(): float
    {
        return $this->total_debits;
    }

    public function lastRecharge(): ?WalletTransaction
    {
        return $this->last_recharge;
    }

    public function lastMovement(): ?WalletTransaction
    {
        return $this->last_movement;
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeInactive($query)
    {
        return $query->where('status', self::STATUS_INACTIVE);
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', self::STATUS_SUSPENDED);
    }

    public function scopeWithPositiveBalance($query)
    {
        return $query->where('balance', '>', 0);
    }

    public function scopeSearch($query, ?string $search)
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function ($query) use ($search) {
            $query->where('wallet_number', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
        });
    }
}
