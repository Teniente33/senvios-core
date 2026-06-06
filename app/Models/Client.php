<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable = [

        'client_code',

        'person_type',

        'business_name',

        'first_name',

        'last_name',

        'rfc',

        'email',

        'phone',

        'client_type',

        'status',

        'current_balance',

        'credit_limit',

    ];

    public function contacts()
    {
        return $this->hasMany(
            ClientContact::class
        );
    }

    public function addresses()
    {
        return $this->hasMany(
            ClientAddress::class
        );
    }

    public function wallet()
    {
        return $this->hasOne(
            ClientWallet::class
        );
    }
}
