<?php

namespace App\Http\Controllers\Tracking;

use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index()
    {
        $shipments = collect([

            (object)[
                'tracking_number' => 'CVA202606040001',
                'carrier' => 'COPA',
                'status' => 'IN_TRANSIT',
                'origin_city' => 'Cuernavaca',
                'destination_city' => 'Miami',
                'days_in_transit' => 2,
                'created_at' => now()->subDays(2),
                'delivered_at' => null,
            ],

            (object)[
                'tracking_number' => 'CVA202606040002',
                'carrier' => 'DHL',
                'status' => 'DELIVERED',
                'origin_city' => 'Guadalajara',
                'destination_city' => 'Madrid',
                'days_in_transit' => 4,
                'created_at' => now()->subDays(4),
                'delivered_at' => now(),
            ],

        ]);

        $kpis = [
            'total' => 1284,
            'transit' => 245,
            'flight' => 38,
            'customs' => 14,
            'last_mile' => 27,
            'delivered' => 930,
            'incidents' => 11,
            'returned' => 19,
        ];
        dd([
            'shipments' => $shipments,
            'count' => $shipments->count()
        ]);
        return view(
            'tracking.index',
            compact(
                'shipments',
                'kpis'
            )
        );
    }

    public function search(Request $request)
    {
        dd($request->all());
    }
}
