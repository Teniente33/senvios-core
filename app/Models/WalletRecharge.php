<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class WalletRecharge extends Model
{
    protected $fillable = [
        'recharge_number',
        'wallet_id',
        'user_id',
        'amount',
        'method',
        'reference',
        'receipt_file',
        'status',
        'approved_by',
        'approved_at',
        'notes'

    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(
            User::class,
            'approved_by'
        );
    }
}
