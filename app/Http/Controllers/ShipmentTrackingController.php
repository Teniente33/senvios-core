<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentTrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function search(Request $request)
    {
        $data = $request->validate([
            'tracking_number' => ['required', 'string', 'max:50'],
        ]);

        $number = strtoupper(trim($data['tracking_number']));

        $shipment = Shipment::where('tracking_number', $number)
            ->with('events')
            ->first();

        if (! $shipment) {
            return response()->json([
                'success' => false,
                'message' => 'No se encontró un envío con esa guía.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'shipment' => [
                'tracking_number' => $shipment->tracking_number,
                'status' => $shipment->status,
                'service_name' => $shipment->service_name,
                'service_price' => $shipment->service_price,
                'sender_name' => $shipment->sender_name,
                'sender_city' => $shipment->sender_city,
                'receiver_name' => $shipment->receiver_name,
                'receiver_city' => $shipment->receiver_city,
                'created_at' => $shipment->created_at?->toDateTimeString(),
            ],
            'events' => $shipment->events->map(fn ($e) => [
                'status' => $e->status,
                'description' => $e->description,
                'location' => $e->location,
                'event_date' => $e->event_date?->toDateTimeString(),
            ])->values(),
        ]);
    }
}
