<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $fillable = [
        'wallet_id',
        'user_id',
        'wallet_recharge_id',
        'shipment_id',
        'type',
        'amount',
        'balance_after',
        'concept',
        'reference',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'metadata' => 'array',
    ];

    public function isCredit(): bool
    {
        return $this->type === 'credit';
    }
}
