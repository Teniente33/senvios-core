<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientBalanceException;
use App\Http\Requests\Shipments\StoreShipmentRequest;
use App\Models\Shipment;
use App\Services\Wallet\WalletService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

    public function store(StoreShipmentRequest $request, WalletService $wallets)
    {
        $data = $request->validated();

        $data['tracking_number'] = $this->generateTrackingNumber();
        $data['status'] = 'pending';

        $price = (float) ($data['service_price'] ?? 0);

        try {
            $shipment = DB::transaction(function () use ($data, $price, $request, $wallets) {
                $shipment = Shipment::create($data);

                $shipment->events()->create([
                    'status' => 'pending',
                    'description' => 'Envío creado. Guía generada y pendiente de recolección.',
                    'location' => trim(($shipment->sender_city ?? '').' '.($shipment->sender_state ?? '')) ?: null,
                    'event_date' => now(),
                ]);

                if ($price > 0) {
                    $wallets->debit(
                        $request->user(),
                        $price,
                        'Envío '.$shipment->tracking_number.($shipment->service_name ? ' · '.$shipment->service_name : ''),
                        ['shipment_id' => $shipment->id, 'tracking_number' => $shipment->tracking_number],
                        $shipment->id
                    );
                }

                return $shipment;
            });
        } catch (InsufficientBalanceException $e) {
            return back()->withInput()->withErrors([
                'saldo' => 'Saldo insuficiente: necesitas $'.number_format($e->required, 2).' MXN y tienes $'.number_format($e->available, 2).' MXN. Recarga tu saldo para crear el envío.',
            ]);
        }

        return redirect()->route('shipments.show', $shipment);
    }

    public function show(Shipment $shipment)
    {
        $shipment->load('events');

        return view('shipments.show', compact('shipment'));
    }

    protected function generateTrackingNumber(): string
    {
        do {
            $number = 'SNV'.strtoupper(Str::random(9));
        } while (Shipment::where('tracking_number', $number)->exists());

        return $number;
    }
}
