<?php

namespace App\Http\Controllers;

use App\Models\Pickup;
use Illuminate\Http\Request;

class PickupController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['nullable', 'date_format:H:i'],
            'address' => ['required', 'string', 'max:255'],
            'packages' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $pickup = Pickup::create([
            'user_id' => $request->user()->id,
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
        abort_unless($pickup->user_id === $request->user()->id, 403);
        $pickup->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('status', 'Recolección cancelada.');
    }
}
