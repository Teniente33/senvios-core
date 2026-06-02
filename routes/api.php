<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


Route::post('/auth/verify-password', function (Request $request) {
    $user = auth()->user();
    if (Hash::check($request->password, $user->password)) {
        return response()->json(['ok' => true]);
    }
    return response()->json(['ok' => false], 401);
})->middleware('auth');
Route::get('/fx/usd-mxn', function () {

    $data = Cache::remember('fx_usd_mxn', 3600, function () {

        $response = Http::timeout(5)
            ->get('https://dolarapi.com/v1/cotizaciones/usd');

        if ($response->failed()) {
            return null;
        }

        return $response->json();
    });

    if (!$data) {
        return response()->json([
            'error' => 'No se pudo obtener el tipo de cambio'
        ], 502);
    }

    return response()->json([
        'compra' => $data['compra'] ?? null,
        'venta'  => $data['venta'] ?? null,
        'fecha'  => $data['fechaActualizacion'] ?? null,
    ]);
});
