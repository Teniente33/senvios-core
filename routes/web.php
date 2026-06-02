<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\ShipmentQuoteController;
use App\Http\Controllers\ShipmentTrackingController;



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

Route::middleware(['auth'])->group(function () {

    Route::post('/quotes/calculate',
        [QuoteController::class, 'calculate']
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


