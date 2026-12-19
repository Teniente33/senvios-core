<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    protected $fillable = [
        'user_id',
        'quote_id',
        'tracking_number',
        'status',

        'sender_name',
        'sender_company',
        'sender_phone',
        'sender_email',
        'sender_delivery_type',
        'sender_address',
        'sender_interior',
        'sender_colony',
        'sender_city',
        'sender_state',
        'sender_postal_code',
        'sender_country',
        'sender_references',

        'receiver_name',
        'receiver_company',
        'receiver_phone',
        'receiver_email',
        'receiver_delivery_type',
        'receiver_address',
        'receiver_interior',
        'receiver_colony',
        'receiver_city',
        'receiver_state',
        'receiver_postal_code',
        'receiver_country',
        'receiver_references',

        'package_type',
        'weight',
        'length',
        'width',
        'height',
        'declared_value',

        'service_name',
        'service_price',
    ];

    public function events(): HasMany
    {
        return $this->hasMany(ShipmentEvent::class)->orderByDesc('event_date');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function quote(): BelongsTo
    {
        return $this->belongsTo(Quote::class);
    }
}
