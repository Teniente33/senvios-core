<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExtraCharge extends Model
{
    protected $fillable = ['user_id', 'shipment_id', 'concept', 'amount', 'status'];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function statusLabel(): string
    {
        return [
            'pending' => 'Pendiente de pago',
            'paid' => 'Pagado',
            'cancelled' => 'Cancelado',
        ][$this->status] ?? ucfirst((string) $this->status);
    }

    public function carrierName(): string
    {
        $service = (string) ($this->shipment?->service_name ?? '');

        if ($service === '') {
            return '—';
        }

        $parts = explode(' - ', $service, 2);

        return $parts[0] !== '' ? $parts[0] : $service;
    }
}
