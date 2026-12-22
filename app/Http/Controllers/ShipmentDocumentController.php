<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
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
}