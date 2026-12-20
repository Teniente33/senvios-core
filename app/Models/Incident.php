<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incident extends Model
{
    public const TYPES = [
        'package_damaged' => 'Paquete dañado',
        'package_lost' => 'Paquete perdido',
        'delivery_delay' => 'Retraso en entrega',
        'wrong_address' => 'Dirección incorrecta',
        'not_received' => 'Paquete no recibido',
        'missing_content' => 'Contenido faltante',
        'delivery_rejected' => 'Rechazo de entrega',
        'return' => 'Devolución',
        'billing_issue' => 'Problema de facturación',
        'other' => 'OTRO',
    ];

    public const STATUSES = [
        'open' => 'Abierto',
        'in_progress' => 'En progreso',
        'resolved' => 'Resuelto',
        'closed' => 'Cerrado',
    ];

    public const ORIGINS = [
        'proactive' => 'Proactivos',
        'user_report' => 'Mis reportes',
    ];

    protected $fillable = [
        'folio',
        'user_id',
        'shipment_id',
        'tracking_number',
        'type',
        'description',
        'evidence_path',
        'status',
        'origin',
        'created_by',
        'assigned_to',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
