<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    public function results()
    {
        return $this->hasMany(
            QuoteResult::class
        );
    }
    protected $fillable = [

        'quote_number',
        'user_id',

        'origin_postal_code',
        'destination_postal_code',

        'weight',
        'length',
        'width',
        'height',

        'subtotal',
        'fuel_charge',
        'extended_zone_charge',
        'total',

        'carrier',
        'status',

        'carrier_response'
    ];

    protected $casts = [
        'carrier_response' => 'array'
    ];
}
