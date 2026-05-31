<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShipmentTrackingController extends Controller
{
    public function index()
    {
        return view('tracking.index');
    }

    public function search(Request $request)
    {
        return response()->json([
            'success' => true
        ]);
    }
}
