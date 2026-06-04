<?php

namespace App\Modules\Tracking\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Modules\Tracking\Services\TrackingService;

class TrackingController extends Controller
{

    public function index()
    {
        $shipments = collect([
            (object)[
                'tracking_number' => 'CVA202606040001',
                'carrier' => 'COPA',
                'status' => 'IN_TRANSIT',
                'days_in_transit' => 2,
                'created_at' => now()->subDays(2),
                'delivered_at' => null,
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

        return view(
            'tracking.index',
            compact(
                'shipments',
                'kpis'
            )
        );
    }
    public function __construct(
        protected TrackingService $trackingService
    ) {}

    public function show(
        string $tracking
    ) {

        $trackingData =
            $this->trackingService
                ->latestStatus(
                    $tracking
                );

        if(!$trackingData)
        {
            return response()->json([
                'success'=>false,
                'message'=>'Tracking no encontrado'
            ],404);
        }

        return response()->json([
            'success'=>true,
            'data'=>$trackingData
        ]);
    }
}
