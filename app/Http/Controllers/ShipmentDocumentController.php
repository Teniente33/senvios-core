<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Support\Pdf417;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ShipmentDocumentController extends Controller
{
    public function commercialInvoice(Request $request, Shipment $shipment)
    {
        $user = $request->user();
        abort_unless($shipment->user_id === $user->id || $user->hasRole('super_admin'), 403);

        $invoiceNumber = 'INV-' . strtoupper(substr($shipment->tracking_number ?? uniqid(), -8));

        $pdf = Pdf::loadView('shipments.documents.commercial-invoice', [
            'shipment' => $shipment,
            'invoiceNumber' => $invoiceNumber,
            'company' => 'ZR Soluciones',
        ]);

        return $pdf->download('factura_comercial_' . ($shipment->tracking_number ?? $shipment->id) . '.pdf');
    }

    public function cartaPorte(Request $request, Shipment $shipment)
    {
        $user = $request->user();
        abort_unless($shipment->user_id === $user->id || $user->hasRole('super_admin'), 403);
        abort_unless($shipment->requiresCartaPorte(), 404);

        $pdf = Pdf::loadView('shipments.documents.carta-porte', [
            'shipment' => $shipment,
            'company' => 'ZR Soluciones',
        ]);

        return $pdf->download('carta_porte_' . ($shipment->tracking_number ?? $shipment->id) . '.pdf');
    }

    public function guia(Request $request, Shipment $shipment)
    {
        $user = $request->user();
        abort_unless($shipment->user_id === $user->id || $user->hasRole('super_admin'), 403);
        abort_unless($shipment->requiresCartaPorte(), 404);

        $code = (string) ($shipment->tracking_number ?: 'SEN' . $shipment->id);
        $logoPath = public_path('images/senvios-logo.svg');

        $pdf = Pdf::loadView('shipments.documents.guia', [
            'shipment' => $shipment,
            'company' => 'ZR Soluciones',
            'barcode' => Pdf417::dataUri($code),
            'logo' => is_file($logoPath)
                ? 'data:image/svg+xml;base64,' . base64_encode(file_get_contents($logoPath))
                : '',
        ])->setPaper([0, 0, 612, 396]);

        return $pdf->download('guia_envio_' . ($shipment->tracking_number ?? $shipment->id) . '.pdf');
    }
}