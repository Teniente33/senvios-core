<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Configuración administrable de un proveedor del motor de paqueterías
 * (interruptor, prioridad y capacidades). El adaptador vive en el código.
 */
class CarrierProvider extends Model
{
    protected $fillable = [
        'provider_key',
        'name',
        'category',
        'adapter',
        'is_enabled',
        'priority',
        'capabilities',
        'settings',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'priority' => 'integer',
        'capabilities' => 'array',
        'settings' => 'array',
    ];
}
