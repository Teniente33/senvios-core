<?php

use Illuminate\Support\Facades\Route;

use App\Modules\Tracking\Controllers\TrackingController;

require base_path(
    'routes/modules/tracking/api.php'
);

Route::prefix('tracking')
    ->group(function () {

        Route::get(
            '/{tracking}',
            [TrackingController::class,'show']
        );

    });
