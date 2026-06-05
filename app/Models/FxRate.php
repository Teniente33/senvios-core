<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FxRate extends Model
{
    protected $fillable = [

        'source',

        'currency_from',
        'currency_to',

        'rate',

        'effective_date',

        'payload',
    ];

    protected $casts = [

        'payload' => 'array',

        'effective_date' => 'date',
    ];
}
