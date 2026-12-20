<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShipmentEvent extends Model
{
    protected $fillable = [
        'shipment_id',
        'provider_id',
        'external_event_id',
        'status',
        'original_status',
        'normalized_status',
        'description',
        'original_description',
        'location',
        'event_timezone',
        'country',
        'province',
        'city',
        'logistics_center',
        'source',
        'event_date',
        'received_at',
        'idempotency_key',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'received_at' => 'datetime',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
