<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\NumberingService;
use App\Services\ShipmentWalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::latest()
            ->paginate(20);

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
                'quoteId' => $request->quote,
                'carrier' => $request->carrier,
                'provider' => $request->provider,
                'service' => $request->service,
                'price' => $request->price,
            ]
        );
    }

    public function store(
        Request $request,
        NumberingService $numberingService,
        ShipmentWalletService $shipmentWalletService
    ) {
        $validated = $request->validate([
            'sender_name' => ['nullable', 'string', 'max:255'],
            'sender_company' => ['nullable', 'string', 'max:255'],
            'sender_phone' => ['nullable', 'string', 'max:255'],
            'sender_email' => ['nullable', 'email', 'max:255'],

            'receiver_name' => ['nullable', 'string', 'max:255'],
            'receiver_company' => ['nullable', 'string', 'max:255'],
            'receiver_phone' => ['nullable', 'string', 'max:255'],
            'receiver_email' => ['nullable', 'email', 'max:255'],

            'package_type' => ['nullable', 'string', 'max:255'],
            'weight' => ['nullable', 'numeric', 'min:0'],
            'length' => ['nullable', 'numeric', 'min:0'],
            'width' => ['nullable', 'numeric', 'min:0'],
            'height' => ['nullable', 'numeric', 'min:0'],
            'declared_value' => ['nullable', 'numeric', 'min:0'],

            'service_name' => ['nullable', 'string', 'max:255'],
            'service_price' => ['required', 'numeric', 'min:1'],
        ]);

        $user = auth()->user();

        $wallet = $user->wallet;

        if (! $wallet) {
            return back()
                ->withErrors([
                    'wallet' => 'No tienes una wallet activa para crear envíos.',
                ])
                ->withInput();
        }

        if ($wallet->status !== 'active') {
            return back()
                ->withErrors([
                    'wallet' => 'Tu wallet no está activa.',
                ])
                ->withInput();
        }

        $shipmentCost = (float) $validated['service_price'];

        if ((float) $wallet->balance < $shipmentCost) {
            return back()
                ->withErrors([
                    'wallet' => 'Saldo insuficiente para crear este envío.',
                ])
                ->withInput();
        }

        try {
            $shipment = DB::transaction(function () use (
                $validated,
                $numberingService,
                $shipmentWalletService,
                $wallet,
                $shipmentCost
            ) {
                $shipment = Shipment::create([
                    'shipment_number' => $numberingService->next('shipment'),
                    'tracking_number' => $numberingService->next('tracking'),

                    'status' => 'paid',

                    'sender_name' => $validated['sender_name'] ?? null,
                    'sender_company' => $validated['sender_company'] ?? null,
                    'sender_phone' => $validated['sender_phone'] ?? null,
                    'sender_email' => $validated['sender_email'] ?? null,

                    'receiver_name' => $validated['receiver_name'] ?? null,
                    'receiver_company' => $validated['receiver_company'] ?? null,
                    'receiver_phone' => $validated['receiver_phone'] ?? null,
                    'receiver_email' => $validated['receiver_email'] ?? null,

                    'package_type' => $validated['package_type'] ?? null,
                    'weight' => $validated['weight'] ?? null,
                    'length' => $validated['length'] ?? null,
                    'width' => $validated['width'] ?? null,
                    'height' => $validated['height'] ?? null,

                    'declared_value' => $validated['declared_value'] ?? null,

                    'service_name' => $validated['service_name'] ?? null,
                    'service_price' => $shipmentCost,
                ]);

                $shipmentWalletService->chargeShipment(
                    wallet: $wallet,
                    shipment: $shipment,
                    amount: $shipmentCost
                );

                return $shipment;
            });

            return redirect()
                ->route('shipments.show', $shipment->id)
                ->with('success', 'Envío creado y cobrado correctamente desde Wallet.');

        } catch (Throwable $exception) {
            return back()
                ->withErrors([
                    'shipment' => $exception->getMessage(),
                ])
                ->withInput();
        }
    }

    public function show(Shipment $shipment)
    {
        return view(
            'shipments.show',
            compact('shipment')
        );
    }
}
