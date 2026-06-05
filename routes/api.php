<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Api\FxController;



Route::get('/fx/usd-mxn', [FxController::class,'usdMxn']);

Route::post('/auth/verify-password', function (Request $request) {
    $user = auth()->user();
    if (Hash::check($request->password, $user->password)) {
        return response()->json(['ok' => true]);
    }
    return response()->json(['ok' => false], 401);
})->middleware('auth');

