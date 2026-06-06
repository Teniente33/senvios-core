<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarrierCredential extends Model
{
    protected $fillable = [

        'carrier_account_id',
        'key_name',
        'encrypted_value',
        'expires_at',

    ];

    public function account()
    {
        return $this->belongsTo(
            CarrierAccount::class,
            'carrier_account_id'
        );
    }
}
