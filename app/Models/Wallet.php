<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
