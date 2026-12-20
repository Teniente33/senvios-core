<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Pickup;
use App\Models\Shipment;
use Illuminate\Http\Request;

class PickupController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'shipment_id' => ['required', 'integer', 'exists:shipments,id'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['nullable', 'date_format:H:i'],
            'address' => ['required', 'string', 'max:255'],
            'packages' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $shipment = Shipment::findOrFail($data['shipment_id']);
        abort_unless($request->user()->hasRole('super_admin') || $shipment->user_id === $request->user()->id, 403);

        $pickup = Pickup::create([
            'user_id' => $request->user()->id,
            'shipment_id' => $shipment->id,
            'scheduled_date' => $data['scheduled_date'],
            'preferred_time' => $data['preferred_time'] ?? null,
            'address' => $data['address'],
            'packages' => $data['packages'],
            'status' => 'scheduled',
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'id' => $pickup->id]);
        }

        return back()->with('status', 'Recolección agendada.');
    }

    public function destroy(Request $request, Pickup $pickup)
    {
        abort_unless($pickup->user_id === $request->user()->id || $request->user()->hasRole('super_admin'), 403);
        $pickup->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('status', 'Recolección cancelada.');
    }
}
