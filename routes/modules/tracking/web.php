<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Tracking\Controllers\TrackingController;

Route::middleware(['web'])
    ->group(function () {

        Route::get(
            '/tracking',
            [TrackingController::class, 'index']
        )->name('tracking.index');

    });
