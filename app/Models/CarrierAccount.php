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
        'dhl' => ['label' => 'DHL', 'logo_class' => 'logo-dhl'],
        'fedex' => ['label' => 'FedEx', 'logo_class' => 'logo-fedex'],
        'ups' => ['label' => 'UPS', 'logo_class' => 'logo-ups'],
        'estafeta' => ['label' => 'Estafeta', 'logo_class' => 'logo-estafeta'],
        'paquete_express' => ['label' => 'Paquete Express', 'logo_class' => 'logo-paq'],
        '99minutos' => ['label' => '99 minutos', 'logo_class' => 'logo-99min'],
        'sandex' => ['label' => 'Sandex', 'logo_class' => 'logo-sandex'],
        'punto_post' => ['label' => 'Punto Post', 'logo_class' => 'logo-puntopost'],
        'tres_guerras' => ['label' => 'Tres Guerras', 'logo_class' => 'logo-tresguerras'],
        'lalamove' => ['label' => 'Lalamove', 'logo_class' => 'logo-lalamove'],
        'pullman' => ['label' => 'Pullman', 'logo_class' => 'logo-pullman'],
        'afimex' => ['label' => 'Afimex', 'logo_class' => 'logo-afimex'],
        'coordi' => ['label' => 'Coordi', 'logo_class' => 'logo-coordi'],
        'estrella_blanca' => ['label' => 'Estrella Blanca', 'logo_class' => 'logo-estrellablanca'],
        'yaslan' => ['label' => 'Yaslan', 'logo_class' => 'logo-yaslan'],
        'ampm' => ['label' => 'ampm', 'logo_class' => 'logo-ampm'],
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
