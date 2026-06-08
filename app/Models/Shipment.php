<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = [
        'shipment_number',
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

    protected $casts = [
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'declared_value' => 'decimal:2',
        'service_price' => 'decimal:2',
    ];

    public function getDisplayNumberAttribute(): string
    {
        return $this->shipment_number
            ?? 'SHP-' . now()->format('Ymd') . '-' . str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }
}
