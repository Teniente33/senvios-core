<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientBalanceException;
use App\Http\Requests\Shipments\StoreShipmentRequest;
use App\Models\Quote;
use App\Models\Shipment;
use App\Services\Wallet\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::latest();

        if (! $request->user()->hasRole('super_admin')) {
            $query->where('user_id', $request->user()->id);
        }

        $shipments = $query->paginate(20);

        return view('shipments.index', compact('shipments'));
    }

    public function create()
    {
        return view('shipments.create');
    }

    public function store(StoreShipmentRequest $request, WalletService $wallets)
    {
        $data = $request->validated();
        $user = $request->user();

        $quote = Quote::where('quote_number', $data['quote_number'])
            ->where('user_id', $user->id)
            ->where('status', 'calculated')
            ->first();

        if (! $quote) {
            return back()->withInput()->withErrors([
                'quote_number' => 'La cotización no existe o no te pertenece. Vuelve a cotizar.',
            ]);
        }

        $chosen = $this->findServiceInQuote(
            $quote,
            (string) ($data['service_carrier'] ?? ''),
            (string) ($data['service_name'] ?? '')
        );

        if (! $chosen) {
            return back()->withInput()->withErrors([
                'service_name' => 'El servicio elegido no está en la cotización. Vuelve a cotizar.',
            ]);
        }

        $data['user_id'] = $user->id;
        $data['quote_id'] = $quote->id;
        $data['service_name'] = $chosen['carrier'].' - '.$chosen['service'];
        $data['service_price'] = (float) $chosen['price'];

        unset($data['quote_number'], $data['service_carrier']);

        $data['tracking_number'] = $this->generateTrackingNumber();
        $data['status'] = 'pending';

        $price = (float) $data['service_price'];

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

    public function show(Request $request, Shipment $shipment)
    {
        $user = $request->user();

        abort_unless($shipment->user_id === $user->id || $user->hasRole('super_admin'), 403);

        $shipment->load('events');

        return view('shipments.show', compact('shipment'));
    }

    /**
     * Busca el servicio elegido dentro de los resultados guardados de la cotización.
     */
    protected function findServiceInQuote(Quote $quote, string $carrier, string $service): ?array
    {
        foreach (($quote->carrier_response ?? []) as $result) {
            if (($result['carrier'] ?? null) === $carrier && ($result['service'] ?? null) === $service) {
                return $result;
            }
        }

        return null;
    }

    protected function generateTrackingNumber(): string
    {
        do {
            $number = 'SNV'.strtoupper(Str::random(9));
        } while (Shipment::where('tracking_number', $number)->exists());

        return $number;
    }
}
