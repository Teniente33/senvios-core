<?php

use App\Http\Controllers\ShipmentDocumentController;
use App\Services\Observability\LogmothTracer;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

/*
|--------------------------------------------------------------------------
| API v1 · CONSUMO
|--------------------------------------------------------------------------
| Autenticación con API key del usuario:
| Authorization: Bearer <token>  o  X-API-Key: <token>
*/

Route::prefix('v1')->group(function () {

    Route::middleware('api.token')->group(function () {
        Route::get('/shipments/{tracking}/ticket-envio', [ShipmentDocumentController::class, 'apiTicketEnvio']);
        Route::get('/shipments/{tracking}/ticket-envio/pdf', [ShipmentDocumentController::class, 'apiTicketEnvioPdf']);
        Route::match(['get', 'post'], '/shipments/{tracking}/ticket-envio/whatsapp', [ShipmentDocumentController::class, 'apiTicketEnvioWhatsapp']);
    });

    // Descarga del PDF por URL firmada temporal (sin API key).
    Route::get('/ticket-envio/{shipment}/pdf', [ShipmentDocumentController::class, 'ticketEnvioPdfSigned'])
        ->middleware('signed')
        ->name('api.ticket-envio.pdf');

});

Route::get('/fx/usd-mxn', function () {

    $data = Cache::remember('fx_usd_mxn', 3600, function () {

        $startedAt = hrtime(true);
        $traceStatus = 'error';

        try {
            $response = Http::timeout(5)
                ->get('https://dolarapi.com/v1/cotizaciones/usd');

            $traceStatus = $response->successful() ? 'ok' : 'error';

            if ($response->failed()) {
                return null;
            }

            return $response->json();
        } finally {
            $durationMs = round((hrtime(true) - $startedAt) / 1_000_000, 2);

            LogmothTracer::trace('fx.usd_mxn.fetch', $traceStatus, $durationMs, [
                'step' => 'fx_rate_lookup',
                'summary' => 'Fetch USD/MXN rate from dolarapi.com',
                'provider' => 'dolarapi.com',
            ]);
        }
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
