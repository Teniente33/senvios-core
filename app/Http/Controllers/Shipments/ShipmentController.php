<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::latest()->paginate(20);

        return view('shipments.index', compact('shipments'));
    }

    public function create()
    {
        return view('shipments.create');
    }

    public function store(Request $request)
    {
        $shipment = Shipment::create([
            'status' => 'draft',
            'tracking_number' => null,
        ]);

        return response()->json([
            'success' => true,
            'shipment_id' => $shipment->id
        ]);
    }

    public function show(Shipment $shipment)
    {
        return view('shipments.show', compact('shipment'));
    }
    public function fromQuote(Request $request)
    {
        $quoteResult = QuoteResult::with([
            'quoteRequest',
            'carrier'
        ])->findOrFail(
            $request->quote_result_id
        );

        return view(
            'shipments.create',
            compact('quoteResult')
        );
    }
}
