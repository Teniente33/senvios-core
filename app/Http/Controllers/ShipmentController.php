<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::latest()->paginate(20);

        return view(
            'shipments.index',
            compact('shipments')
        );
    }

    public function create(Request $request)
    {
        return view(
            'shipments.create',
            [
                'quote' => $request->all()
            ]
        );
    }

    public function store(Request $request)
    {
        $shipment = Shipment::create([

            'status' => 'pending',

            'sender_name' => $request->sender_name,
            'sender_company' => $request->sender_company,
            'sender_phone' => $request->sender_phone,
            'sender_email' => $request->sender_email,

            'receiver_name' => $request->receiver_name,
            'receiver_company' => $request->receiver_company,
            'receiver_phone' => $request->receiver_phone,
            'receiver_email' => $request->receiver_email,

            'package_type' => $request->package_type,
            'weight' => $request->weight,
            'length' => $request->length,
            'width' => $request->width,
            'height' => $request->height,

            'declared_value' => $request->declared_value,

            'service_name' => $request->service_name,
            'service_price' => $request->service_price

        ]);

        return redirect()
            ->route('shipments.show', $shipment->id);
    }

    public function show(Shipment $shipment)
    {
        return view(
            'shipments.show',
            compact('shipment')
        );
    }
}
