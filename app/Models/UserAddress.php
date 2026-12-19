<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAddress extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'name',
        'company',
        'phone',
        'email',
        'rfc',
        'delivery_type',
        'country',
        'address',
        'interior',
        'postal_code',
        'colony',
        'city',
        'state',
        'references',
        'additional_info',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
