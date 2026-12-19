<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreIntegration extends Model
{
    protected $fillable = ['user_id', 'store', 'status', 'credentials'];

    protected $casts = [
        'credentials' => 'encrypted:array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
