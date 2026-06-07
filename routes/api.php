<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FxController;

Route::get('/fx/usd-mxn', [FxController::class, 'usdMxn']);
