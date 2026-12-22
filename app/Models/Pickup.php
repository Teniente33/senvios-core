<?php

namespace App\Models;

use App\Models\Shipment;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pickup extends Model
{
    protected $fillable = [
        'user_id', 'shipment_id', 'scheduled_date', 'preferred_time', 'time_to', 'address',
        'contact_name', 'contact_phone', 'packages', 'multiple_packages', 'weight',
        'references', 'status', 'correction',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'packages' => 'integer',
        'multiple_packages' => 'boolean',
        'weight' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
