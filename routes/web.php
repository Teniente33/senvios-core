<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentQuoteController;
use App\Http\Controllers\ShipmentTrackingController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\WalletRechargeController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\FinanceTransactionController;
use App\Http\Controllers\Admin\FinanceRechargeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\QuoteShipmentController;




Route::get(
    '/quotes/{quote}/create-shipment',
    [QuoteShipmentController::class, 'create']
)->name(
    'quotes.create-shipment'
);
/*
|--------------------------------------------------------------------------
| NOTIFICATIONS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('notifications')
    ->name('notifications.')
    ->group(function () {

        Route::post(
            '/{notification}/read',
            [NotificationController::class, 'markAsRead']
        )->name('read');

        Route::post(
            '/read-all',
            [NotificationController::class, 'markAllAsRead']
        )->name('read-all');

    });
/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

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
        return view('dashboard');
    })->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| FINANZAS - SUPER ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:super-admin'])
    ->prefix('admin/finance')
    ->name('admin.finance.')
    ->group(function () {

        Route::get('/', [FinanceController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/wallets', [FinanceController::class, 'wallets'])
            ->name('wallets');

        Route::get('/wallets/{wallet}', [FinanceController::class, 'showWallet'])
            ->name('wallets.show');

        Route::get('/movements', [FinanceTransactionController::class, 'index'])
            ->name('movements');

        Route::get('/recharges', [FinanceRechargeController::class, 'index'])
            ->name('recharges.index');

        Route::get('/recharges/{recharge}', [FinanceRechargeController::class, 'show'])
            ->name('recharges.show');

        Route::post('/recharges/{recharge}/approve', [FinanceRechargeController::class, 'approve'])
            ->name('recharges.approve');

        Route::post('/recharges/{recharge}/reject', [FinanceRechargeController::class, 'reject'])
            ->name('recharges.reject');
    });

/*
|--------------------------------------------------------------------------
| MI WALLET - USUARIO
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('wallet')
    ->name('wallet.')
    ->group(function () {

        Route::get('/', [WalletController::class, 'index'])
            ->name('index');

        Route::get('/transactions', [WalletController::class, 'transactions'])
            ->name('transactions');

        Route::get('/recharges', [WalletRechargeController::class, 'index'])
            ->name('recharges.index');

        Route::get('/recharges/create', [WalletRechargeController::class, 'create'])
            ->name('recharges.create');

        Route::post('/recharges', [WalletRechargeController::class, 'store'])
            ->name('recharges.store');
    });

/*
|--------------------------------------------------------------------------
| SHIPMENTS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::resource('shipments', ShipmentController::class);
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
});

/*
|--------------------------------------------------------------------------
| TRACKING
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/tracking', [ShipmentTrackingController::class, 'index'])
        ->name('tracking.index');

    Route::post('/tracking/search', [ShipmentTrackingController::class, 'search'])
        ->name('tracking.search');
});

/*
|--------------------------------------------------------------------------
| DEBUG TEMPORAL
|--------------------------------------------------------------------------
*/

Route::get('/whoami', function () {
    if (! auth()->check()) {
        return 'No autenticado';
    }

    return [
        'id' => auth()->user()->id,
        'email' => auth()->user()->email,
        'roles' => auth()->user()->getRoleNames(),
    ];
});

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
