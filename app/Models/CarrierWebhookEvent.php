<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarrierWebhookEvent extends Model
{
    protected $fillable = [
        'carrier_account_id',
        'provider',
        'external_id',
        'event_type',
        'tracking_number',
        'status',
        'payload',
        'error',
        'processed_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'processed_at' => 'datetime',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(CarrierAccount::class, 'carrier_account_id');
    }
}
