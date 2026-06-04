<?php

namespace App\Modules\Tracking\Mappers;

class CarrierStatusMapper
{
    public static function map(
        string $carrier,
        string $status
    ): string {

        return match(strtoupper($status))
        {
            'DELIVERED' => 'DELIVERED',

            'OUT FOR DELIVERY' => 'OUT_FOR_DELIVERY',

            'IN TRANSIT' => 'IN_TRANSIT',

            default => 'IN_TRANSIT'
        };
    }
}
