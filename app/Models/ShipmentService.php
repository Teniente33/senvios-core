<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = [

        'status',

        'sender_name',
        'sender_company',
        'sender_phone',
        'sender_email',

        'receiver_name',
        'receiver_company',
        'receiver_phone',
        'receiver_email',

        'package_type',
        'weight',
        'length',
        'width',
        'height',

        'declared_value',

        'service_name',
        'service_price',

        'tracking_number'
    ];
}
