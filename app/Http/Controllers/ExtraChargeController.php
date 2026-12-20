<?php

namespace App\Http\Controllers;

use App\Models\ExtraCharge;
use App\Models\Shipment;
use Illuminate\Http\Request;

class ExtraChargeController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'concept' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'shipment_id' => ['nullable', 'integer', 'exists:shipments,id'],
        ]);

        if (!empty($data['shipment_id'])) {
            $shipment = Shipment::findOrFail($data['shipment_id']);
            abort_unless(
                $request->user()->hasRole('super_admin') || $shipment->user_id === $request->user()->id,
                403
            );
        }

        $charge = ExtraCharge::create([
            'user_id' => $request->user()->id,
            'concept' => $data['concept'],
            'amount' => $data['amount'],
            'shipment_id' => $data['shipment_id'] ?? null,
            'status' => 'pending',
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'id' => $charge->id]);
        }

        return back()->with('status', 'Cargo extra registrado.');
    }

    public function destroy(Request $request, ExtraCharge $charge)
    {
        abort_unless($charge->user_id === $request->user()->id, 403);
        $charge->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('status', 'Cargo extra eliminado.');
    }
}
