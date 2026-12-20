<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Services\Payments\StpGateway;
use App\Services\Wallet\WalletService;
use Illuminate\Http\Request;
use RuntimeException;

class WalletController extends Controller
{
    public function index(Request $request, WalletService $wallets, StpGateway $stp)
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

        return view('wallet.index', [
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
            'userEmail' => (string) $user->email,
            'fees' => [
                'oxxo' => (float) config('services.stp.oxxo_fee_rate', 4.52),
                'mercadopago' => (float) config('services.stp.mercadopago_fee_rate', 2.55),
                'tarjeta' => (float) config('services.stp.card_fee_rate', 2.55),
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
        $extraCharges = $user->extraCharges()->latest()->take(30)->get();

        return view('wallet.extra-charges', [
            'extraCharges' => $extraCharges,
        ]);
    }

    public function pickups(Request $request)
    {
        $user = $request->user();
        $pickups = $user->pickups()->latest()->take(20)->get();
        $shipments = Shipment::where('user_id', $user->id)->latest()->take(50)->get();

        return view('wallet.pickups', [
            'pickups' => $pickups,
            'shipments' => $shipments,
        ]);
    }

    public function reports()
    {
        return view('wallet.reports');
    }

    public function notices()
    {
        return view('wallet.notices');
    }
}
