<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\RechargesController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentQuoteController;
use App\Http\Controllers\ShipmentTrackingController;

use App\Http\Controllers\WalletController;


use App\Http\Controllers\Admin\WalletAdminController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\FinanceTransactionController;



Route::middleware(['auth', 'role:super-admin'])
    ->prefix('admin/finance')
    ->name('admin.finance.')
    ->group(function () {
        Route::get('/', [FinanceController::class, 'dashboard'])->name('dashboard');
        Route::get('/wallets', [FinanceController::class, 'wallets'])->name('wallets');
        Route::get('/wallets/{wallet}', [FinanceController::class, 'showWallet'])->name('wallets.show');
        Route::get('/movements', [FinanceTransactionController::class, 'index'])->name('movements');
    });


/*
|--------------------------------------------------------------------------
| FINANCE MANAGEMENT
|--------------------------------------------------------------------------
*/
Route::middleware([
    'auth',
    'role:super-admin'
])
    ->prefix('admin/finance')
    ->name('admin.finance.')
    ->group(function () {

        Route::get(
            '/',
            [FinanceController::class, 'dashboard']
        )->name('dashboard');

        Route::get(
            '/wallets',
            [FinanceController::class, 'wallets']
        )->name('wallets');

    });

/*
|--------------------------------------------------------------------------
| WALLET MANAGEMENT
|--------------------------------------------------------------------------
*/


Route::middleware([
    'auth',
    'role:super-admin'
])
    ->prefix('admin/wallets')
    ->name('admin.wallets.')
    ->group(function () {

        Route::get('/wallet', [WalletController::class, 'index'])
            ->middleware('auth')
            ->name('wallet.index');

        Route::get(
            '/{wallet}',
            [WalletAdminController::class, 'show']
        )->name('show');

        Route::get(
            '/wallets',
            [FinanceController::class, 'wallets']
        )->name('wallets');
    });




Route::middleware(['auth'])->group(function () {

    Route::prefix('wallet')
        ->name('wallet.')
        ->group(function () {

            Route::get('/', [WalletController::class, 'index'])
                ->name('index');

            Route::get('/transactions', [WalletController::class, 'transactions'])
                ->name('transactions');

            Route::get('/recharges', [WalletController::class, 'recharges'])
                ->name('recharges');

        });
});

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/whoami', function () {

    if (!auth()->check()) {
        return 'No autenticado';
    }

    return [
        'id'    => auth()->user()->id,
        'email' => auth()->user()->email,
        'roles' => auth()->user()->getRoleNames(),
    ];

});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

});

/*
|--------------------------------------------------------------------------
| SHIPMENTS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {



    Route::middleware(['auth'])->group(function () {

        Route::resource(
            'shipments',
            ShipmentController::class
        );

    });
});

/*
|--------------------------------------------------------------------------
| QUOTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::post('/quotes/calculate',
        [ShipmentQuoteController::class, 'calculate']
    )->name('quotes.calculate');

});

Route::middleware(['auth'])->group(function () {

    Route::get('/quotes/create', function () {
        return view('quotes.create');
    })->name('quotes.create');

    Route::post('/quotes/calculate',
        [ShipmentQuoteController::class, 'calculate']
    )->name('quotes.calculate');

});

/*
|--------------------------------------------------------------------------
| RECHARGES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/recargas',
        [RechargesController::class, 'index']
    )->name('recharges.index');

    Route::post('/recargas',
        [RechargesController::class, 'store']
    )->name('recharges.store');

});

/*
|--------------------------------------------------------------------------
| TRACKING
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/tracking',
        [ShipmentTrackingController::class, 'index']
    )->name('tracking.index');

    Route::post('/tracking/search',
        [ShipmentTrackingController::class, 'search']
    )->name('tracking.search');

});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:super-admin'])
    ->group(function () {

        Route::get('/dasboard', function () {
            return view('dashboards.admin');
        });

    });

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch('/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete('/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');

});

require __DIR__.'/auth.php';
