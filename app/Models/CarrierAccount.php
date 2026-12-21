<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Cuenta de paquetería del administrador (por ejemplo "DHL Home1" o "FedEx").
 * Guarda el tipo de paquetería y su API key. La API key se guarda cifrada.
 */
class CarrierAccount extends Model
{
    public const CARRIERS = [
        'senvios' => ['label' => 'Senvios', 'logo_class' => 'logo-senvios'],
        'fedex' => ['label' => 'FedEx', 'logo_class' => 'logo-fedex'],
        'dhl' => ['label' => 'DHL', 'logo_class' => 'logo-dhl'],
        'ups' => ['label' => 'UPS', 'logo_class' => 'logo-ups'],
    ];

    protected $fillable = [
        'name',
        'carrier',
        'api_key',
        'is_active',
    ];

    protected $hidden = [
        'api_key',
    ];

    protected $casts = [
        'api_key' => 'encrypted',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function carrierLabel(): string
    {
        return self::CARRIERS[$this->carrier]['label'] ?? strtoupper($this->carrier);
    }

    public function logoClass(): string
    {
        return self::CARRIERS[$this->carrier]['logo_class'] ?? 'logo-senvios';
    }

    public function apiKeyHint(): string
    {
        if (! $this->api_key) {
            return 'Sin API key';
        }

        return '••••'.substr($this->api_key, -4);
    }
}
