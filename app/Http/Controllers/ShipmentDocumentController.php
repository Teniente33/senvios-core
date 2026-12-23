<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Support\Code128;
use App\Support\Pdf417;
use App\Support\QrCode;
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

        return $this->respond($pdf, $request, 'factura_comercial_' . ($shipment->tracking_number ?? $shipment->id) . '.pdf');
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

        return $this->respond($pdf, $request, 'carta_porte_' . ($shipment->tracking_number ?? $shipment->id) . '.pdf');
    }

    public function guia(Request $request, Shipment $shipment)
    {
        $user = $request->user();
        abort_unless($shipment->user_id === $user->id || $user->hasRole('super_admin'), 403);
        abort_unless($shipment->requiresCartaPorte(), 404);

        $code = (string) ($shipment->tracking_number ?: 'SEN' . $shipment->id);
        $isPullman = str_contains(mb_strtolower((string) $shipment->service_name), 'pullman');
        $brand = $isPullman ? 'Pullman' : 'Senvios';
        $logoPath = public_path($isPullman ? 'images/carriers/pullman-logo.jpg' : 'images/carriers/senvios-logo.jpg');
        $logoMime = 'image/jpeg';

        $pdf = Pdf::loadView('shipments.documents.guia', [
            'shipment' => $shipment,
            'company' => 'ZR Soluciones',
            'isPullman' => $isPullman,
            'brand' => $brand,
            'barcode' => Pdf417::dataUri($code),
            'barcode128' => Code128::dataUri($code),
            'qr' => QrCode::dataUri($code),
            'logo' => is_file($logoPath)
                ? 'data:' . $logoMime . ';base64,' . base64_encode(file_get_contents($logoPath))
                : '',
        ])->setPaper([0, 0, 612, 396]);

        return $this->respond($pdf, $request, 'guia_envio_' . ($shipment->tracking_number ?? $shipment->id) . '.pdf');
    }

    public function ticket(Request $request, Shipment $shipment)
    {
        $user = $request->user();
        abort_unless($shipment->user_id === $user->id || $user->hasRole('super_admin'), 403);

        $brand = $user->brand;
        $companyName = trim((string) ($brand?->company_name ?: $user->company ?: 'Senvios'));

        $logo = '';
        $brandLogo = $brand?->logo_path ? storage_path('app/public/' . $brand->logo_path) : null;
        if ($brandLogo && is_file($brandLogo)) {
            $mime = strtolower(pathinfo($brandLogo, PATHINFO_EXTENSION)) === 'png' ? 'image/png' : 'image/jpeg';
            $logo = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($brandLogo));
        } elseif (is_file($fallback = public_path('images/carriers/senvios-logo.jpg'))) {
            $logo = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($fallback));
        }

        $pdf = Pdf::loadView('shipments.documents.ticket', [
            'shipment' => $shipment,
            'companyName' => $companyName,
            'companyAddress' => trim((string) ($brand?->address ?? '')),
            'logo' => $logo,
            'website' => $brand?->website ?: null,
            'customerName' => $user->name,
        ])->setPaper([0, 0, 340, 400]);

        return $this->respond($pdf, $request, 'ticket_venta_' . ($shipment->tracking_number ?? $shipment->id) . '.pdf');
    }

    /**
     * Muestra el PDF en el navegador por defecto; con ?download=1 lo descarga.
     */
    private function respond($pdf, Request $request, string $filename)
    {
        return $request->boolean('download')
            ? $pdf->download($filename)
            : $pdf->stream($filename);
    }
}