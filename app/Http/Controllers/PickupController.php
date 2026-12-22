<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Pickup;
use App\Models\Shipment;
use App\Support\LogisticsStatus;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PickupController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'shipment_id' => ['required', 'integer', 'exists:shipments,id'],
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['nullable', 'date_format:H:i'],
            'time_to' => ['nullable', 'date_format:H:i', 'after:preferred_time'],
            'street' => ['required', 'string', 'max:255'],
            'number' => ['nullable', 'string', 'max:50'],
            'postal_code' => ['required', 'string', 'max:10'],
            'colony' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'state' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'multiple_packages' => ['nullable', 'boolean'],
            'packages' => ['required', 'integer', 'min:1', 'max:999'],
            'weight' => ['required', 'numeric', 'min:0.01', 'max:9999'],
            'references' => ['nullable', 'string', 'max:255'],
        ], [
            'time_to.after' => 'La hora final debe ser posterior a la hora inicial.',
        ]);

        $shipment = Shipment::findOrFail($data['shipment_id']);
        abort_unless($request->user()->hasRole('super_admin') || $shipment->user_id === $request->user()->id, 403);

        if (in_array(LogisticsStatus::normalize($shipment->status), ['delivered', 'in_transit', 'out_for_delivery', 'picked_up', 'cancelled', 'returned'], true)) {
            throw ValidationException::withMessages([
                'shipment_id' => 'Este envío ya está en tránsito o entregado. Elige un envío pendiente de recolección.',
            ]);
        }

        $multiple = (bool) ($data['multiple_packages'] ?? false);
        if ($multiple && (int) $data['packages'] < 2) {
            throw ValidationException::withMessages([
                'packages' => 'Indica al menos 2 paquetes para una recolección con varios bultos.',
            ]);
        }

        $address = implode(', ', array_filter([
            trim($data['street'] . (! empty($data['number']) ? ' ' . $data['number'] : '')),
            $data['colony'] ? 'Col ' . $data['colony'] : null,
            $data['city'],
            $data['state'],
            $data['postal_code'] ? 'CP ' . $data['postal_code'] : null,
        ]));

        $pickup = Pickup::create([
            'user_id' => $request->user()->id,
            'shipment_id' => $shipment->id,
            'scheduled_date' => $data['scheduled_date'],
            'preferred_time' => $data['preferred_time'] ?? null,
            'time_to' => $data['time_to'] ?? null,
            'address' => $address,
            'contact_name' => $data['contact_name'],
            'contact_phone' => $data['contact_phone'] ?? null,
            'packages' => $multiple ? (int) $data['packages'] : 1,
            'multiple_packages' => $multiple,
            'weight' => $data['weight'],
            'references' => $data['references'] ?? null,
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
