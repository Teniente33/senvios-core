<?php

// routes/api.php  — agrega esta línea (o pega el archivo completo si ya tienes uno)

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

Route::get('/fx/usd-mxn', function () {

    return Cache::remember('banxico_usd_mxn', 3600, function () {

        $response = Http::withHeaders([
            'Bmx-Token' => env('BANXICO_TOKEN')
        ])->get(
            'https://www.banxico.org.mx/SieAPIRest/service/v1/series/SF43718/datos/oportuno'
        );

        if ($response->failed()) {
            return response()->json([
                'error' => 'No se pudo consultar Banxico'
            ], 500);
        }

        $json = $response->json();

        $dato = $json['bmx']['series'][0]['datos'][0] ?? null;

        return [
            'usd_mxn' => $dato['dato'] ?? null,
            'fecha'   => $dato['fecha'] ?? null,
            'fuente'  => 'Banxico FIX'
        ];
    });

});
