<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteResult extends Model
{
    protected $fillable = [

        'quote_id',

        'carrier_id',

        'carrier_code',

        'service_code',

        'service_name',

        'cost',

        'markup',

        'sale_price',

        'currency',

        'delivery_days',

        'raw_response',

        'is_selected',
    ];

    protected $casts = [

        'raw_response' => 'array',

        'is_selected' => 'boolean',
    ];

    public function quote()
    {
        return $this->belongsTo(
            Quote::class
        );
    }
}
