<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarrierErrorLog extends Model
{
    protected $fillable = [
        'carrier_account_id',
        'provider',
        'operation',
        'message',
        'context',
    ];

    protected $casts = [
        'context' => 'array',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(CarrierAccount::class, 'carrier_account_id');
    }
}
