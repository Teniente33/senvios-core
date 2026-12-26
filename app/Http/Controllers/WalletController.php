<?php

namespace App\Http\Controllers;

use App\Models\Pickup;
use App\Models\Shipment;
use App\Services\Payments\StpGateway;
use App\Services\Payments\StripeGateway;
use App\Services\Wallet\WalletService;
use Illuminate\Http\Request;
use RuntimeException;

class WalletController extends Controller
{
    public function index(Request $request, WalletService $wallets, StpGateway $stp, StripeGateway $stripe)
    {
        $user = $request->user();
        $wallet = $wallets->walletFor($user);

        // Cada cartera tiene su número de cuenta y CLABE STP para depósitos SPEI.
        try {
            $stp->ensureAccount($wallet);
        } catch (RuntimeException $e) {
            // Sin configuración STP la vista muestra la CLABE como no disponible.
        }

        $wallet->refresh();

        $transactions = $wallet->transactions()->latest()->take(30)->get();
        $recharges = $wallet->recharges()->latest()->take(20)->get();
        $pendingRecharge = $wallet->recharges()->where('status', 'pending')->latest()->first();

        $integrations = $user->storeIntegrations()->latest()->get();
        $extraCharges = $user->extraCharges()->latest()->take(30)->get();
        $pickups = $user->pickups()->latest()->take(20)->get();

        $walletStats = [
            'balance' => (float) $wallet->balance,
            'recharged' => (float) $wallet->recharges()->where('status', 'paid')->sum('amount'),
            'spent_shipments' => (float) $wallet->transactions()->whereNotNull('shipment_id')->where('type', 'debit')->sum('amount'),
            'shipments' => (int) $wallet->transactions()->whereNotNull('shipment_id')->where('type', 'debit')->distinct()->count('shipment_id'),
            'transactions' => (int) $wallet->transactions()->count(),
        ];

        return view('wallet.index', [
            'walletStats' => $walletStats,
            'wallet' => $wallet,
            'transactions' => $transactions,
            'recharges' => $recharges,
            'pendingRecharge' => $pendingRecharge,
            'integrations' => $integrations,
            'connectedStores' => $integrations->keyBy('store'),
            'extraCharges' => $extraCharges,
            'pickups' => $pickups,
            'minRecharge' => (float) config('services.stp.min_recharge', 100),
            'maxRecharge' => (float) config('services.stp.max_recharge', 100000),
            'beneficiary' => (string) config('services.stp.beneficiary', 'Shipkraken SAPI DE CV'),
            'beneficiaryRfc' => (string) config('services.stp.beneficiary_rfc', 'SHI171108R23'),
            'mpPublicKey' => (string) config('services.mercadopago.public_key'),
            'stripeEnabled' => $stripe->isEnabled(),
            'stripePublicKey' => $stripe->publicKey(),
            'userEmail' => (string) $user->email,
            'fees' => [
                'oxxo' => (float) config('services.stp.oxxo_fee_rate', 4.52),
                'mercadopago' => (float) config('services.stp.mercadopago_fee_rate', 2.55),
                'tarjeta' => (float) config('services.stp.card_fee_rate', 2.55),
                'stripe' => (float) config('services.stp.stripe_fee_rate', 3.6),
                'stripe_fixed' => (float) config('services.stp.stripe_fee_fixed', 3.00),
                'paypal' => (float) config('services.stp.paypal_fee_rate', 3.02),
                'paypal_fixed' => (float) config('services.stp.paypal_fee_fixed', 4.64),
                'low_min' => (float) config('services.stp.paypal_min', 10),
            ],
        ]);
    }

    public function integrations(Request $request)
    {
        $user = $request->user();
        $integrations = $user->storeIntegrations()->latest()->get();

        return view('wallet.integrations', [
            'integrations' => $integrations,
            'connectedStores' => $integrations->keyBy('store'),
        ]);
    }

    public function extraCharges(Request $request)
    {
        $user = $request->user();

        $query = $user->extraCharges()->with('shipment');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($sub) use ($search) {
                $sub->where('concept', 'like', '%'.$search.'%')
                    ->orWhereHas('shipment', function ($sq) use ($search) {
                        $sq->where('tracking_number', 'like', '%'.$search.'%')
                            ->orWhere('service_name', 'like', '%'.$search.'%');
                    });
            });
        }

        if (in_array($request->input('status'), ['pending', 'paid', 'cancelled'], true)) {
            $query->where('status', $request->input('status'));
        }

        $range = $request->input('range');
        if ($range === '30' || $range === '90') {
            $query->where('created_at', '>=', now()->subDays((int) $range));
        }

        $extraCharges = $query->latest()->take(100)->get();

        $debt = (float) $user->extraCharges()->where('status', 'pending')->sum('amount');
        $pendingCount = (int) $user->extraCharges()->where('status', 'pending')->count();
        $totalCount = (int) $user->extraCharges()->count();

        return view('wallet.extra-charges', [
            'extraCharges' => $extraCharges,
            'debt' => $debt,
            'pendingCount' => $pendingCount,
            'totalCount' => $totalCount,
        ]);
    }

    public function pickups(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('super_admin');

        $query = $isAdmin ? Pickup::query() : Pickup::where('user_id', $user->id);
        $query->with(['shipment', 'shipment.incidents']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('address', 'like', '%' . $search . '%')
                  ->orWhereHas('shipment', function ($sq) use ($search) {
                      $sq->where('tracking_number', 'like', '%' . $search . '%')
                        ->orWhere('service_name', 'like', '%' . $search . '%');
                  });
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($carrier = $request->input('carrier')) {
            $query->whereHas('shipment', function ($sq) use ($carrier) {
                $sq->where('service_name', 'like', '%' . $carrier . '%');
            });
        }
        if ($from = $request->input('date_from')) {
            $query->whereDate('scheduled_date', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('scheduled_date', '<=', $to);
        }

        // Pendientes primero por fecha/hora mas proxima
        $query->orderByRaw("CASE WHEN status IN ('scheduled','pending') THEN 0 ELSE 1 END")
              ->orderBy('scheduled_date', 'asc')
              ->orderBy('preferred_time', 'asc');

        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $carriersQuery = $isAdmin ? Shipment::query() : Shipment::where('user_id', $user->id);
        $carriers = $carriersQuery->select('service_name')->distinct()->pluck('service_name')->filter()->values();

        $pickups = $query->paginate($perPage)->withQueryString();

        // Solo envíos pendientes de recolección: fuera los entregados, en tránsito o cancelados.
        $shipmentsQuery = $isAdmin ? Shipment::query() : Shipment::where('user_id', $user->id);
        $shipments = $shipmentsQuery
            ->whereNotIn('status', ['delivered', 'in_transit', 'out_for_delivery', 'picked_up', 'cancelled', 'canceled', 'returned'])
            ->with('quote')
            ->latest()
            ->take(200)
            ->get();

        return view('wallet.pickups', [
            'pickups' => $pickups,
            'shipments' => $shipments,
            'carriers' => $carriers,
        ]);
    }

    public function pickupsExport(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('super_admin');

        $query = $isAdmin ? Pickup::query() : Pickup::where('user_id', $user->id);
        $query->with(['shipment', 'shipment.incidents']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('address', 'like', '%' . $search . '%')
                  ->orWhereHas('shipment', function ($sq) use ($search) {
                      $sq->where('tracking_number', 'like', '%' . $search . '%')
                        ->orWhere('service_name', 'like', '%' . $search . '%');
                  });
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($carrier = $request->input('carrier')) {
            $query->whereHas('shipment', function ($sq) use ($carrier) {
                $sq->where('service_name', 'like', '%' . $carrier . '%');
            });
        }
        if ($from = $request->input('date_from')) {
            $query->whereDate('scheduled_date', '>=', $from);
        }
        if ($to = $request->input('date_to')) {
            $query->whereDate('scheduled_date', '<=', $to);
        }

        $pickups = $query->orderBy('scheduled_date', 'asc')->get();

        $filename = 'recolecciones_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($pickups) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Folio', 'Fecha', 'Horario', 'Paquetería', 'Guía', 'Paquetes', 'Dirección', 'Estado', 'Incidencias']);
            foreach ($pickups as $p) {
                fputcsv($out, [
                    'REC-' . str_pad($p->id, 6, '0', STR_PAD_LEFT),
                    $p->scheduled_date?->format('d/m/Y'),
                    $p->preferred_time ?: '',
                    $p->shipment?->service_name,
                    $p->shipment?->tracking_number,
                    $p->packages,
                    $p->address,
                    $p->status,
                    $p->shipment?->incidents?->count() ?? 0,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function reports()
    {
        return view('wallet.reports');
    }

    public function notices()
    {
        return view('wallet.notices');
    }

    public function billing(Request $request)
    {
        return app(BillingController::class)->index($request);
    }
}
