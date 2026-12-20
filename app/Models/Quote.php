<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Quote extends Model
{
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
