<?php

namespace App\Services\Carriers;

/**
 * Tarifas base por paquetería. El precio se calcula con el peso facturable
 * (peso real o volumétrico), el tipo de envío y el tipo de paquete.
 */
class TariffCatalog
{
    public static function for(string $carrier): ?array
    {
        return self::all()[$carrier] ?? null;
    }

    public static function all(): array
    {
        return [
            'senvios' => [
                'intl_multiplier' => 1.0,
                'services' => [
                    ['name' => 'Carga ligera', 'base' => 0, 'per_kg' => 30, 'eta_hours' => 30, 'mode' => 'Terrestre', 'badge' => 'Ideal paquete pequeño', 'badge_type' => 'best'],
                    ['name' => 'Terrestre 48h', 'base' => 0, 'per_kg' => 36, 'eta_hours' => 48, 'mode' => 'Terrestre', 'badge' => 'Mejor precio', 'badge_type' => 'best'],
                    ['name' => 'Carga aérea consolidada', 'base' => 0, 'per_kg' => 256, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Recomendado', 'badge_type' => 'fast'],
                ],
            ],

            'dhl' => [
                'intl_multiplier' => 1.0,
                'services' => [
                    ['name' => 'DHL Express', 'base' => 170, 'per_kg' => 50, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Express', 'badge_type' => 'fast'],
                ],
            ],

            'fedex' => [
                'intl_multiplier' => 1.0,
                'services' => [
                    ['name' => 'FedEx Priority Overnight', 'base' => 200, 'per_kg' => 58, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Premium', 'badge_type' => 'fast'],
                ],
            ],

            'ups' => [
                'intl_multiplier' => 1.0,
                'services' => [
                    ['name' => 'UPS Standard', 'base' => 150, 'per_kg' => 40, 'eta_hours' => 48, 'mode' => 'Terrestre', 'badge' => 'Estándar', 'badge_type' => 'best'],
                ],
            ],

            'estafeta' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'Estafeta Terrestre', 'base' => 60, 'per_kg' => 28, 'eta_hours' => 48, 'mode' => 'Terrestre', 'badge' => 'Mejor precio', 'badge_type' => 'best'],
                    ['name' => 'Estafeta Express', 'base' => 120, 'per_kg' => 42, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Express', 'badge_type' => 'fast'],
                ],
            ],

            'paquete_express' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'Paquetexpress Nacional', 'base' => 55, 'per_kg' => 30, 'eta_hours' => 48, 'mode' => 'Terrestre', 'badge' => 'Cobertura amplia', 'badge_type' => 'best'],
                    ['name' => 'Paquetexpress Express', 'base' => 110, 'per_kg' => 44, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Express', 'badge_type' => 'fast'],
                ],
            ],

            '99minutos' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'Next Day', 'base' => 80, 'per_kg' => 34, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Entrega siguiente día', 'badge_type' => 'fast'],
                    ['name' => 'Same Day', 'base' => 130, 'per_kg' => 48, 'eta_hours' => 12, 'mode' => 'Terrestre', 'badge' => 'Mismo día', 'badge_type' => 'fast'],
                ],
            ],

            'sandex' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'Sendex Regular', 'base' => 50, 'per_kg' => 26, 'eta_hours' => 72, 'mode' => 'Terrestre', 'badge' => 'Económico', 'badge_type' => 'best'],
                    ['name' => 'Sendex Express', 'base' => 95, 'per_kg' => 40, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Express', 'badge_type' => 'fast'],
                ],
            ],

            'punto_post' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'Punto Post Estándar', 'base' => 45, 'per_kg' => 25, 'eta_hours' => 72, 'mode' => 'Terrestre', 'badge' => 'Económico', 'badge_type' => 'best'],
                    ['name' => 'Punto Post Express', 'base' => 85, 'per_kg' => 38, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Express', 'badge_type' => 'fast'],
                ],
            ],

            'tres_guerras' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'Tres Guerras Terrestre', 'base' => 55, 'per_kg' => 27, 'eta_hours' => 48, 'mode' => 'Terrestre', 'badge' => 'Mejor precio', 'badge_type' => 'best'],
                    ['name' => 'Tres Guerras Express', 'base' => 105, 'per_kg' => 40, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Express', 'badge_type' => 'fast'],
                ],
            ],

            'lalamove' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'Lalamove Moto', 'base' => 70, 'per_kg' => 18, 'eta_hours' => 4, 'mode' => 'Terrestre', 'badge' => 'Entrega rápida', 'badge_type' => 'fast'],
                    ['name' => 'Lalamove Pickup', 'base' => 120, 'per_kg' => 28, 'eta_hours' => 6, 'mode' => 'Terrestre', 'badge' => 'Carga ligera', 'badge_type' => 'best'],
                ],
            ],

            'pullman' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'Pullman Terrestre', 'base' => 60, 'per_kg' => 26, 'eta_hours' => 48, 'mode' => 'Terrestre', 'badge' => 'Económico', 'badge_type' => 'best'],
                    ['name' => 'Pullman Express', 'base' => 100, 'per_kg' => 38, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Express', 'badge_type' => 'fast'],
                ],
            ],

            'afimex' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'Afimex Standard', 'base' => 65, 'per_kg' => 32, 'eta_hours' => 48, 'mode' => 'Terrestre', 'badge' => 'Mejor precio', 'badge_type' => 'best'],
                    ['name' => 'Afimex Express', 'base' => 110, 'per_kg' => 45, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Express', 'badge_type' => 'fast'],
                ],
            ],

            'coordi' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'Coordi Reg', 'base' => 55, 'per_kg' => 28, 'eta_hours' => 48, 'mode' => 'Terrestre', 'badge' => 'Mejor precio', 'badge_type' => 'best'],
                    ['name' => 'Coordi Express', 'base' => 95, 'per_kg' => 40, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Express', 'badge_type' => 'fast'],
                ],
            ],

            'estrella_blanca' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'Estrella Blanca Terrestre', 'base' => 58, 'per_kg' => 29, 'eta_hours' => 48, 'mode' => 'Terrestre', 'badge' => 'Económico', 'badge_type' => 'best'],
                    ['name' => 'Estrella Blanca Express', 'base' => 105, 'per_kg' => 42, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Express', 'badge_type' => 'fast'],
                ],
            ],

            'yaslan' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'Yaslan Standard', 'base' => 50, 'per_kg' => 24, 'eta_hours' => 48, 'mode' => 'Terrestre', 'badge' => 'Mejor precio', 'badge_type' => 'best'],
                    ['name' => 'Yaslan Express', 'base' => 90, 'per_kg' => 36, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Express', 'badge_type' => 'fast'],
                ],
            ],

            'ampm' => [
                'intl_multiplier' => 1.8,
                'services' => [
                    ['name' => 'ampm Estándar', 'base' => 45, 'per_kg' => 27, 'eta_hours' => 48, 'mode' => 'Terrestre', 'badge' => 'Económico', 'badge_type' => 'best'],
                    ['name' => 'ampm Express', 'base' => 90, 'per_kg' => 38, 'eta_hours' => 24, 'mode' => 'Aéreo', 'badge' => 'Express', 'badge_type' => 'fast'],
                ],
            ],
        ];
    }
}
