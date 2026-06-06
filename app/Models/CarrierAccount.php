<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarrierAccount extends Model
{
    protected $fillable = [

        'company_id',
        'carrier_id',
        'alias',
        'account_number',
        'environment',
        'status',

    ];

    public function carrier()
    {
        return $this->belongsTo(
            Carrier::class
        );
    }


    public function credentials()
    {
        return $this->hasMany(
            CarrierCredential::class
        );
    }


}
