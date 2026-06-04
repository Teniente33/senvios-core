<?php

namespace App\Modules\Tracking\Repositories;

use App\Models\Shipment;

class TrackingRepository
{
    public function findByTracking(
        string $tracking
    ): ?Shipment {

        return Shipment::where(
            'tracking_number',
            $tracking
        )->first();
    }
}
