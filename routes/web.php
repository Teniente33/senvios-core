<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
//use App\Http\Controllers\Quotes\QuotePdfController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\Quotes\QuoteController;
use App\Http\Controllers\ShipmentTrackingController;
use App\Http\Controllers\Admin\CarrierController;




use App\Http\Controllers\Api\FxController;

Route::get('/fx/usd-mxn', [FxController::class, 'usdMxn'])->name('fx.usd-mxn');
Route::get('/fx/convert/usd-mxn', [FxController::class, 'convertUsdToMxn'])->name('fx.convert.usd-mxn');

Route::get(
    '/admin/carriers/{carrier}/credentials',
    [CarrierController::class,'credentials']
)->name(
    'admin.carriers.credentials'
);
Route::middleware([
    'auth',
    'role:super-admin'
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource(
            'carriers',
            \App\Http\Controllers\Admin\CarrierController::class
        );

    });

Route::post(
    '/shipments/from-quote',
    [ShipmentController::class, 'fromQuote']
)
    ->name('shipments.from-quote');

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

Route::post(
    '/quotes/calculate',
    [QuoteController::class, 'calculate']
)->name('quotes.calculate');

Route::middleware(['auth'])->group(function () {

    Route::get('/quotes/create', function () {
        return view('quotes.create');
    })->name('quotes.create');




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

        Route::get('/admin', function () {
            return view('dashboard.index');
        })->name('admin.dashboard');

    });
Route::middleware([
    'auth',
    'role:super-admin'
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource(
            'carriers',
            CarrierController::class
        );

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





/*
|--------------------------------------------------------------------------
| Público
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Paneles / Dashboards
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route('admin.dashboard');
    })->name('dashboard');

    Route::middleware(['role:super-admin'])->group(function () {
        Route::get('/admin', function () {
            return view('dashboards.admin');
        })->name('admin.dashboard');
    });

});

/*
|--------------------------------------------------------------------------
| Módulo Cotizaciones
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/quotes', function () {
        return view('quotes.index');
    })->name('quotes.index');

    Route::get('/quotes/create', function () {
        return view('quotes.create');
    })->name('quotes.create');

    Route::get('/quotes/{quote}', function ($quote) {
        return view('quotes.show', compact('quote'));
    })->name('quotes.show');

    Route::get('/quotes/{quote}/edit', function ($quote) {
        return view('quotes.edit', compact('quote'));
    })->name('quotes.edit');

//    Route::get('/quotes/{quote}/pdf', [QuotePdfController::class, 'show'])
//        ->name('quotes.pdf');

});

/*
|--------------------------------------------------------------------------
| Módulo Envíos
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/shipments', [ShipmentController::class, 'index'])
        ->name('shipments.index');

    Route::get('/shipments/create', [ShipmentController::class, 'create'])
        ->name('shipments.create');

    Route::post('/shipments', [ShipmentController::class, 'store'])
        ->name('shipments.store');

    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])
        ->name('shipments.show');

    Route::get('/shipments/{shipment}/edit', [ShipmentController::class, 'edit'])
        ->name('shipments.edit');

    Route::put('/shipments/{shipment}', [ShipmentController::class, 'update'])
        ->name('shipments.update');

    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])
        ->name('shipments.destroy');

});

/*
|--------------------------------------------------------------------------
| Rastreo
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Rastreo
|--------------------------------------------------------------------------
*/

use App\Modules\Tracking\Controllers\TrackingController;

Route::middleware(['auth'])->group(function () {

    Route::get(
        '/tracking',
        [TrackingController::class, 'index']
    )->name('tracking.index');

    Route::post(
        '/tracking/search',
        [TrackingController::class, 'search']
    )->name('tracking.search');

});

/*
|--------------------------------------------------------------------------
| Incidencias
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/incidents', function () {
        return view('incidents.index');
    })->name('incidents.index');

});

/*
|--------------------------------------------------------------------------
| Configuración
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings.index');

});

/*
|--------------------------------------------------------------------------
| Perfil Breeze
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
require __DIR__.'/auth.php';


