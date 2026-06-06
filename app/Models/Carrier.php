<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrier extends Model
{
    protected $fillable = [

        'name',
        'slug',
        'logo_path',
        'carrier_type',
        'status',

    ];

    public function accounts()
    {
        return $this->hasMany(
            CarrierAccount::class
        );
    }
    public function credentials()
    {
        return $this->hasManyThrough(
            CarrierCredential::class,
            CarrierAccount::class,
            'carrier_id',
            'carrier_account_id'
        );
    }
}
