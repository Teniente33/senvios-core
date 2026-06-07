<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class rechargesTransaction extends Model
{
    protected $fillable = [
        'recharges_id',
        'created_by',
        'type',
        'direction',
        'amount',
        'balance_before',
        'balance_after',
        'currency',
        'method',
        'reference',
        'notes',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'balance_before' => 'decimal:2',
            'balance_after' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    public function recharges(): BelongsTo
    {
        return $this->belongsTo(recharges::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
