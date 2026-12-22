<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Support\LogisticsStatus;
use Illuminate\Http\Request;

class ShipmentTrackingController extends Controller
{
    public function index()
    {
        $user = request()->user();
        $shipments = Shipment::query();
        if ($user && ! $user->hasRole('super_admin')) {
            $shipments->where('user_id', $user->id);
        }
        $mapShipments = $shipments->latest()->limit(30)->get()->map(fn ($s) => [
            'tracking_number' => $s->tracking_number,
            'status' => $s->status,
            'status_label' => \App\Support\LogisticsStatus::label($s->status),
            'sender_state' => $s->sender_state,
            'receiver_state' => $s->receiver_state,
            'service_name' => $s->service_name,
        ])->values();

        return view('tracking.index', compact('mapShipments'));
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

        $events = $shipment->events->sortByDesc('event_date')->values();

        return response()->json([
            'success' => true,
            'shipment' => [
                'tracking_number' => $shipment->tracking_number,
                'status' => $shipment->status,
                'normalized_status' => LogisticsStatus::normalize($shipment->status),
                'status_label' => LogisticsStatus::label($shipment->status),
                'service_name' => $shipment->service_name,
                'service_price' => $shipment->service_price,
                'sender_city' => $shipment->sender_city,
                'sender_state' => $shipment->sender_state,
                'receiver_city' => $shipment->receiver_city,
                'receiver_state' => $shipment->receiver_state,
                'created_at' => $shipment->created_at?->toDateTimeString(),
                'last_synced_at' => $shipment->last_synced_at?->toDateTimeString(),
            ],
            'events' => $events->map(fn ($e) => [
                'status' => $e->status,
                'normalized_status' => $e->normalized_status ?: LogisticsStatus::normalize($e->status),
                'status_label' => LogisticsStatus::label($e->normalized_status ?: $e->status),
                'description' => $e->description,
                'original_description' => $e->original_description,
                'location' => $e->location,
                'city' => $e->city,
                'province' => $e->province,
                'country' => $e->country,
                'logistics_center' => $e->logistics_center,
                'source' => $e->source,
                'event_date' => $e->event_date?->toDateTimeString(),
            ])->values(),
        ]);
    }
}
