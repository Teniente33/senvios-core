<?php

// routes/api.php  — agrega esta línea (o pega el archivo completo si ya tienes uno)

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

Route::get('/fx/usd-mxn', function () {
    $data = Cache::remember('fx_usd_mxn', 300, function () {   // caché 5 min
        $response = Http::timeout(15)->get('https://dolarapi.com/v1/cotizaciones/usd');

        if ($response->failed()) {
            return null;
        }

        return $response->json();
    });

    if (!$data) {
        return response()->json(['error' => 'No se pudo obtener el tipo de cambio'], 502);
    }

    return response()->json([
        'compra' => $data['compra'] ?? null,
        'venta'  => $data['venta']  ?? null,
        'fecha'  => $data['fechaActualizacion'] ?? null,
    ]);
});
