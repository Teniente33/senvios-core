<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Company;
class Wallet extends Model
{
    protected $fillable = [
        'company_id',
        'user_id',
        'wallet_number',
        'name',
        'currency',
        'balance',
        'status'
    ];

    protected $casts = [
        'balance' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recharges()
    {
        return $this->hasMany(
            WalletRecharge::class
        );
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function getTotalCreditsAttribute()
    {
        return $this->transactions()
            ->where(
                'direction',
                'credit'
            )
            ->sum('amount');
    }
    public function getTotalDebitsAttribute()
    {
        return $this->transactions()
            ->where(
                'direction',
                'debit'
            )
            ->sum('amount');
    }

    public function getLastRechargeAttribute()
    {
        return $this->transactions()
            ->where(
                'type',
                'recharge'
            )
            ->latest()
            ->first();
    }

    public function totalCredits()
    {
        return $this->transactions()
            ->where('direction', 'credit')
            ->sum('amount');
    }

    public function totalDebits()
    {
        return $this->transactions()
            ->where('direction', 'debit')
            ->sum('amount');
    }

    public function lastRecharge()
    {
        return $this->transactions()
            ->where('type', 'recharge')
            ->latest()
            ->first();
    }

    public function lastMovement()
    {
        return $this->transactions()
            ->latest()
            ->first();
    }

}
