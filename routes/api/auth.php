<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::post('/auth/verify-password', function (Request $request) {
    $user = auth()->user();
    if (Hash::check($request->password, $user->password)) {
        return response()->json(['ok' => true]);
    }
    return response()->json(['ok' => false], 401);
})->middleware('auth');
