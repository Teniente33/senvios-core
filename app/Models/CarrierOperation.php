<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Registro de operaciones del motor con clave de idempotencia.
 */
class CarrierOperation extends Model
{
    protected $fillable = [
        'carrier_account_id',
        'provider',
        'operation',
        'idempotency_key',
        'request_hash',
        'status',
        'attempts',
        'response',
        'error',
    ];

    protected $casts = [
        'response' => 'array',
        'attempts' => 'integer',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(CarrierAccount::class, 'carrier_account_id');
    }
}
