<?php

use App\Http\Controllers\Admin\AdminCarrierController;
use App\Http\Controllers\Admin\AdminWalletController;
use App\Http\Controllers\HsCodeController;
use App\Http\Controllers\MercadoPagoWebhookController;
use App\Http\Controllers\PayPalWebhookController;
use App\Http\Controllers\PostalCodeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SatClaveProdServController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentQuoteController;
use App\Http\Controllers\ShipmentTrackingController;
use App\Http\Controllers\StpWebhookController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\WalletRechargeController;
use App\Models\Quote;
use App\Models\Shipment;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        $user = request()->user();

        $shipments = fn () => $user->hasRole('super_admin')
            ? Shipment::query()
            : Shipment::where('user_id', $user->id);

        $stats = [
            'shipments' => $shipments()->count(),
            'pending' => $shipments()->whereIn('status', ['pending', 'draft'])->count(),
            'in_transit' => $shipments()->where('status', 'in_transit')->count(),
            'delivered' => $shipments()->where('status', 'delivered')->count(),
            'quotes' => $user->hasRole('super_admin') ? Quote::count() : Quote::where('user_id', $user->id)->count(),
            'spent' => (float) $shipments()->sum('service_price'),
            'avg' => (float) $shipments()->avg('service_price'),
            'declared' => (float) $shipments()->sum('declared_value'),
            'incidents' => 0,
        ];

        $recentShipments = $shipments()->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentShipments'));
    })->name('dashboard');

});

/*
|--------------------------------------------------------------------------
| SHIPMENTS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::resource('shipments', ShipmentController::class)
        ->only(['index', 'create', 'store', 'show']);

});

/*
|--------------------------------------------------------------------------
| QUOTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/quotes/create', function () {
        return view('quotes.create');
    })->name('quotes.create');

    Route::post('/quotes/calculate', [ShipmentQuoteController::class, 'calculate'])
        ->name('quotes.calculate');

    Route::get('/api/postal-code', [PostalCodeController::class, 'lookup'])
        ->name('api.postal-code');

    Route::get('/api/hs-codes', [HsCodeController::class, 'search'])
        ->name('api.hs-codes');

    Route::get('/api/sat-clave-prodserv', [SatClaveProdServController::class, 'search'])
        ->name('api.sat-clave-prodserv');

});

/*
|--------------------------------------------------------------------------
| TRACKING
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/tracking', [ShipmentTrackingController::class, 'index'])
        ->name('tracking.index');

    Route::view('/recoleccion', 'recoleccion')->name('pickups.index');

    Route::view('/incidencias', 'incidencias')->name('incidents.index');

    Route::post('/tracking/search', [ShipmentTrackingController::class, 'search'])
        ->name('tracking.search');

});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:super_admin'])->group(function () {

    Route::get('/admin', function () {
        return view('dashboards.admin');
    })->name('admin.dashboard');

    Route::get('/admin/wallet', [AdminWalletController::class, 'index'])->name('admin.wallet.index');

    Route::post('/admin/wallet/recharges/{recharge}/confirm', [AdminWalletController::class, 'confirmRecharge'])
        ->name('admin.wallet.confirm');

    Route::post('/admin/wallet/credit', [AdminWalletController::class, 'credit'])
        ->name('admin.wallet.credit');

    Route::get('/admin/carriers', [AdminCarrierController::class, 'index'])
        ->name('admin.carriers.index');

    Route::post('/admin/carriers', [AdminCarrierController::class, 'store'])
        ->name('admin.carriers.store');

    Route::post('/admin/carriers/{carrierAccount}/toggle', [AdminCarrierController::class, 'toggle'])
        ->name('admin.carriers.toggle');

    Route::delete('/admin/carriers/{carrierAccount}', [AdminCarrierController::class, 'destroy'])
        ->name('admin.carriers.destroy');

});

/*
|--------------------------------------------------------------------------
| WALLET (SALDO PREPAGO · RECARGAS SPEI / CODI · STP)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');

    Route::post('/wallet/recharges', [WalletRechargeController::class, 'store'])
        ->name('wallet.recharges.store');

    Route::get('/wallet/recharges/{recharge}', [WalletRechargeController::class, 'show'])
        ->name('wallet.recharges.show');

    Route::get('/wallet/recharges/{recharge}/status', [WalletRechargeController::class, 'status'])
        ->name('wallet.recharges.status');

    Route::post('/wallet/recharges/{recharge}/simulate', [WalletRechargeController::class, 'simulate'])
        ->name('wallet.recharges.simulate');

});

Route::post('/webhooks/stp', [StpWebhookController::class, 'handle'])->name('webhooks.stp');
Route::post('/webhooks/paypal', [PayPalWebhookController::class, 'handle'])->name('webhooks.paypal');
Route::post('/webhooks/mercadopago', [MercadoPagoWebhookController::class, 'handle'])->name('webhooks.mercadopago');

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';
