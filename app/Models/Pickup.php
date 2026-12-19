<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pickup extends Model
{
    protected $fillable = ['user_id', 'scheduled_date', 'preferred_time', 'address', 'packages', 'status'];

    protected $casts = [
        'scheduled_date' => 'date',
        'packages' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
