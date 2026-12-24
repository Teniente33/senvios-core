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
        'jyt' => ['label' => 'J&T Express', 'logo_class' => 'logo-jyt'],
        'carssa' => ['label' => 'Carssa', 'logo_class' => 'logo-carssa'],
        'zr_soluciones' => ['label' => 'ZR Soluciones', 'logo_class' => 'logo-zr'],
        'skydropx' => ['label' => 'SkydropX', 'logo_class' => 'logo-skydropx'],
    ];

    /** Paqueterías que solicitan verificación de seguridad al abrir cuenta. */
    public const SECURITY_VERIFICATION = [
        'paquete_express',
        'estafeta',
        'jyt',
        'carssa',
        'ampm',
        'ups',
    ];

    /** Requisitos de acceso de cada paquetería (texto de ayuda en el formulario). */
    public const AUTH_NOTES = [
        'zr_soluciones' => 'ZR Soluciones: usa tu API Key del portal (se envía en el header X-Api-Key). Cotizar y generar guía requiere además un Idempotency-Key (UUID v4) por operación.',
        'skydropx' => 'SkydropX: usa el Client ID y Client Secret (Conexiones > API). En API Key captura "client_id:client_secret" o define SKYDROPX_CLIENT_ID y SKYDROPX_CLIENT_SECRET en el .env. Con SKYDROPX_MODE=sandbox se usa el ambiente de pruebas (sb-pro.skydropx.com).',
        'fedex' => 'FedEx: número de cuenta y credenciales de producción (API key / secret).',
        'dhl' => 'DHL: número de cuenta y credenciales de la API (API key / secret).',
        'ups' => 'UPS: número de cuenta y credenciales OAuth de tu cuenta UPS.',
        'estafeta' => 'Estafeta: usuario, contraseña y cuenta de servicio. Requiere verificación de seguridad (celular + INE o pasaporte).',
        'paquete_express' => 'Paquetexpress: cuenta y credenciales de la API. Requiere verificación de seguridad (celular + INE o pasaporte).',
        'ampm' => 'AMPM: credenciales de la cuenta. Requiere verificación de seguridad (celular + INE o pasaporte).',
        'jyt' => 'J&T Express: credenciales de la cuenta. Requiere verificación de seguridad (celular + INE o pasaporte).',
        'carssa' => 'Carssa: credenciales de la cuenta. Requiere verificación de seguridad (celular + INE o pasaporte).',
    ];

    /** Archivo de logo por paquetería (en public/images/carriers). */
    public const LOGO_FILES = [
        'senvios' => 'senvios.svg',
        'dhl' => 'dhl.svg',
        'fedex' => 'fedex.svg',
        'ups' => 'ups.svg',
        'estafeta' => 'estafeta.svg',
        'paquete_express' => 'paquetexpress.png',
        '99minutos' => '99minutos.svg',
        'sandex' => 'sandex.svg',
        'punto_post' => 'puntopost.webp',
        'tres_guerras' => 'tresguerras.png',
        'lalamove' => 'lalamove.png',
        'pullman' => 'pullman.png',
        'afimex' => 'afimex.webp',
        'coordi' => 'coordi.webp',
        'estrella_blanca' => 'estrella-blanca.svg',
        'yaslan' => 'yaslan.svg',
        'ampm' => 'ampm.svg',
        'skydropx' => 'skydropx.svg',
    ];

    public static function logoFileFor(string $carrier): ?string
    {
        return self::LOGO_FILES[$carrier] ?? null;
    }

    public static function logoUrlFor(string $carrier): ?string
    {
        $file = self::logoFileFor($carrier);

        return $file ? asset('images/carriers/'.$file) : null;
    }

    public function logoUrl(): ?string
    {
        return self::logoUrlFor($this->carrier);
    }

    public function requiresSecurityVerification(): bool
    {
        return in_array($this->carrier, self::SECURITY_VERIFICATION, true);
    }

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

    public static function authNote(string $carrier): string
    {
        return self::AUTH_NOTES[$carrier] ?? 'Consulta con tu ejecutivo los datos de acceso de esta paquetería.';
    }
}
