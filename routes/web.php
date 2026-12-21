<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AdminCarrierController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\Admin\AdminWalletController;
use App\Http\Controllers\HsCodeController;
use App\Http\Controllers\MercadoPagoWebhookController;
use App\Http\Controllers\PayPalWebhookController;
use App\Http\Controllers\PostalCodeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SatClaveProdServController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentDocumentController;
use App\Http\Controllers\ShipmentQuoteController;
use App\Http\Controllers\ShipmentTrackingController;
use App\Http\Controllers\StpWebhookController;
use App\Http\Controllers\ExtraChargeController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\PickupController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StoreIntegrationController;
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
        $period = request('period', 'month');

        $base = $user->hasRole('super_admin')
            ? Shipment::query()
            : Shipment::where('user_id', $user->id);

        $applyPeriod = function ($q) use ($period) {
            return match ($period) {
                'today' => $q->whereDate('created_at', now()->toDateString()),
                'yesterday' => $q->whereDate('created_at', now()->subDay()->toDateString()),
                'week' => $q->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
                '7days' => $q->where('created_at', '>=', now()->subDays(7)),
                'month' => $q->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year),
                'bimester' => $q->where('created_at', '>=', now()->subMonths(2)),
                'quarter' => $q->where('created_at', '>=', now()->subMonths(3)),
                'semester' => $q->where('created_at', '>=', now()->subMonths(6)),
                'year' => $q->whereYear('created_at', now()->year),
                default => $q,
            };
        };

        $shipments = $applyPeriod(clone $base);

        $stats = [
            'shipments' => $shipments->count(),
            'pending' => (clone $shipments)->whereIn('status', ['pending', 'draft'])->count(),
            'in_transit' => (clone $shipments)->where('status', 'in_transit')->count(),
            'delivered' => (clone $shipments)->where('status', 'delivered')->count(),
            'quotes' => $user->hasRole('super_admin') ? Quote::count() : Quote::where('user_id', $user->id)->count(),
            'spent' => (float) (clone $shipments)->sum('service_price'),
            'avg' => (float) (clone $shipments)->avg('service_price'),
            'declared' => (float) (clone $shipments)->sum('declared_value'),
            'incidents' => 0,
        ];

        $recentShipments = (clone $shipments)->with('user')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentShipments', 'period'));
    })->name('dashboard');

});

/*
|--------------------------------------------------------------------------
| SHIPMENTS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/shipments/export', [ShipmentController::class, 'export'])->name('shipments.export');

    Route::resource('shipments', ShipmentController::class)
        ->only(['index', 'create', 'store', 'show']);

    Route::get('/shipments/{shipment}/commercial-invoice', [ShipmentDocumentController::class, 'commercialInvoice'])
        ->name('shipments.commercial-invoice');
    Route::get('/shipments/{shipment}/carta-porte', [ShipmentDocumentController::class, 'cartaPorte'])
        ->name('shipments.carta-porte');

});

/*
|--------------------------------------------------------------------------
| QUOTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/quotes', [\App\Http\Controllers\QuoteController::class, 'index'])->name('quotes.index');
    Route::get('/quotes/export', [\App\Http\Controllers\QuoteController::class, 'export'])->name('quotes.export');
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

    Route::get('/incidencias', [IncidentController::class, 'index'])->name('incidents.index');
    Route::post('/incidencias', [IncidentController::class, 'store'])->name('incidents.store');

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
    Route::get('/wallet/integraciones', [WalletController::class, 'integrations'])->name('wallet.integrations');
    Route::get('/wallet/cargos-extras', [WalletController::class, 'extraCharges'])->name('wallet.extra-charges');
    Route::get('/wallet/recolecciones', [WalletController::class, 'pickups'])->name('wallet.pickups');
    Route::get('/wallet/recolecciones/export', [WalletController::class, 'pickupsExport'])->name('wallet.pickups.export');
    Route::get('/wallet/reportes', [ReportController::class, 'index'])->name('wallet.reports');
    Route::get('/wallet/avisos', [WalletController::class, 'notices'])->name('wallet.notices');

    Route::post('/wallet/recharges', [WalletRechargeController::class, 'store'])
        ->name('wallet.recharges.store');

    Route::get('/wallet/recharges/{recharge}', [WalletRechargeController::class, 'show'])
        ->name('wallet.recharges.show');

    Route::get('/wallet/recharges/{recharge}/status', [WalletRechargeController::class, 'status'])
        ->name('wallet.recharges.status');

    Route::post('/wallet/recharges/{recharge}/simulate', [WalletRechargeController::class, 'simulate'])
        ->name('wallet.recharges.simulate');

    // Integraciones con tiendas en línea
    Route::post('/wallet/integrations', [StoreIntegrationController::class, 'store'])
        ->name('wallet.integrations.store');
    Route::delete('/wallet/integrations/{integration}', [StoreIntegrationController::class, 'destroy'])
        ->name('wallet.integrations.destroy');

    // Cargos extras
    Route::post('/wallet/extra-charges', [ExtraChargeController::class, 'store'])
        ->name('wallet.extra-charges.store');
    Route::delete('/wallet/extra-charges/{charge}', [ExtraChargeController::class, 'destroy'])
        ->name('wallet.extra-charges.destroy');

    // Recolecciones
    Route::post('/wallet/pickups', [PickupController::class, 'store'])
        ->name('wallet.pickups.store');
    Route::delete('/wallet/pickups/{pickup}', [PickupController::class, 'destroy'])
        ->name('wallet.pickups.destroy');

    // Reportes (descarga CSV)
    Route::get('/wallet/reports/shipments', [ReportController::class, 'shipments'])
        ->name('wallet.reports.shipments');
    Route::get('/wallet/reports/recharges', [ReportController::class, 'recharges'])
        ->name('wallet.reports.recharges');
    Route::get('/wallet/reports/transactions', [ReportController::class, 'transactions'])
        ->name('wallet.reports.transactions');
    Route::get('/wallet/reports/extra-charges', [ReportController::class, 'extraCharges'])
        ->name('wallet.reports.extra-charges');
    Route::get('/wallet/reports/pickups', [ReportController::class, 'pickups'])
        ->name('wallet.reports.pickups');
    Route::get('/wallet/reports/incidents', [ReportController::class, 'incidents'])
        ->name('wallet.reports.incidents');
    Route::get('/wallet/reports/export/{type}/{format}', [ReportController::class, 'export'])
        ->name('wallet.reports.export');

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

    Route::get('/cuenta', [AccountController::class, 'index'])->name('account.index');
    Route::post('/cuenta/perfil', [AccountController::class, 'updateProfile'])->name('account.profile');
    Route::post('/cuenta/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::post('/cuenta/notificaciones', [AccountController::class, 'updateNotifications'])->name('account.notifications');

    Route::get('/cuenta/equipo', [TeamController::class, 'index'])->name('team.index');
    Route::post('/cuenta/equipo', [TeamController::class, 'store'])->name('team.store');
    Route::delete('/cuenta/equipo/{teamMember}', [TeamController::class, 'destroy'])->name('team.destroy');

    Route::get('/cuenta/marca', [BrandController::class, 'index'])->name('brand.index');
    Route::post('/cuenta/marca', [BrandController::class, 'update'])->name('brand.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';
