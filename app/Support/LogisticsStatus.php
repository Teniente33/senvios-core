<?php

namespace App\Support;

class LogisticsStatus
{
    public const STATUSES = [
        'created' => 'Guía generada',
        'pickup_scheduled' => 'Recolección programada',
        'picked_up' => 'Recolectado',
        'in_transit' => 'En tránsito',
        'out_for_delivery' => 'En reparto',
        'delivered' => 'Entregado',
        'exception' => 'Incidencia',
        'delivery_failed' => 'Entrega no realizada',
        'returned' => 'Devuelto',
        'cancelled' => 'Cancelado',
        'unknown' => 'Estado no disponible',
    ];

    public static function normalize(?string $status): string
    {
        $s = strtolower(trim((string) $status));
        $map = [
            'draft' => 'created',
            'created' => 'created',
            'generated' => 'created',
            'pickup_scheduled' => 'pickup_scheduled',
            'scheduled' => 'pickup_scheduled',
            'picked_up' => 'picked_up',
            'collected' => 'picked_up',
            'in_transit' => 'in_transit',
            'transit' => 'in_transit',
            'out_for_delivery' => 'out_for_delivery',
            'in_delivery' => 'out_for_delivery',
            'delivered' => 'delivered',
            'entregado' => 'delivered',
            'exception' => 'exception',
            'incident' => 'exception',
            'delivery_failed' => 'delivery_failed',
            'failed' => 'delivery_failed',
            'returned' => 'returned',
            'devuelto' => 'returned',
            'cancelled' => 'cancelled',
            'canceled' => 'cancelled',
            'unknown' => 'unknown',
            '' => 'unknown',
            'pending' => 'created',
        ];
        return $map[$s] ?? 'unknown';
    }

    public static function label(?string $status): string
    {
        $n = self::normalize($status);
        return self::STATUSES[$n] ?? self::STATUSES['unknown'];
    }

    public static function colorClass(?string $status): string
    {
        return match (self::normalize($status)) {
            'delivered' => 'delivered',
            'in_transit', 'out_for_delivery' => 'transit',
            'exception', 'delivery_failed' => 'incident',
            'cancelled', 'returned' => 'error',
            default => 'pending',
        };
    }

    public static function icon(?string $status): string
    {
        return match (self::normalize($status)) {
            'created' => 'fa-file-circle-plus',
            'pickup_scheduled' => 'fa-calendar-check',
            'picked_up' => 'fa-box',
            'in_transit' => 'fa-truck',
            'out_for_delivery' => 'fa-motorcycle',
            'delivered' => 'fa-circle-check',
            'exception' => 'fa-triangle-exclamation',
            'delivery_failed' => 'fa-circle-xmark',
            'returned' => 'fa-rotate-left',
            'cancelled' => 'fa-ban',
            default => 'fa-question-circle',
        };
    }

    public static function progressStage(?string $status): int
    {
        return match (self::normalize($status)) {
            'created' => 0,
            'pickup_scheduled' => 1,
            'picked_up' => 1,
            'in_transit' => 2,
            'out_for_delivery' => 3,
            'delivered' => 4,
            default => -1,
        };
    }

    public static function isAlternative(?string $status): bool
    {
        return in_array(self::normalize($status), ['exception', 'delivery_failed', 'returned', 'cancelled'], true);
    }
}
?> 
