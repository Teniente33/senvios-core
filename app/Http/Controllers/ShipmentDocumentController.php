<?php

namespace App\Http\Controllers;

use App\Models\CarrierAccount;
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
        $tracking = (string) ($shipment->tracking_number ?: 'SEN' . $shipment->id);

        // Logo de la paquetería del envío (DHL, FedEx, UPS, ...).
        $carrierKey = $this->carrierKey($shipment);
        $carrierLabel = $carrierKey ? (CarrierAccount::CARRIERS[$carrierKey]['label'] ?? strtoupper($carrierKey)) : null;
        $logo = '';
        $carrierLogo = $carrierKey ? $this->carrierLogoPath($carrierKey) : null;
        if ($carrierLogo && is_file($carrierLogo)) {
            $logo = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($carrierLogo));
        }
        if ($logo === '') {
            $brandLogo = $brand?->logo_path ? storage_path('app/public/' . $brand->logo_path) : null;
            if ($brandLogo && is_file($brandLogo)) {
                $mime = strtolower(pathinfo($brandLogo, PATHINFO_EXTENSION)) === 'png' ? 'image/png' : 'image/jpeg';
                $logo = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($brandLogo));
            } elseif (is_file($fallback = public_path('images/carriers/senvios-logo.jpg'))) {
                $logo = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($fallback));
            }
        }

        // 80mm x 58mm en puntos (1mm = 72/25.4 pt).
        $pdf = Pdf::loadView('shipments.documents.ticket', [
            'shipment' => $shipment,
            'companyName' => $companyName,
            'companyAddress' => trim((string) ($brand?->address ?? '')),
            'logo' => $logo,
            'carrierLabel' => $carrierLabel,
            'barcode128' => Code128::dataUri($tracking),
            'website' => $brand?->website ?: null,
            'customerName' => $user->name,
        ])->setPaper([0, 0, 226.77, 164.41]);

        return $this->respond($pdf, $request, 'ticket_venta_' . ($shipment->tracking_number ?? $shipment->id) . '.pdf');
    }

    /**
     * Detecta la paquetería del envío a partir del servicio o de la cotización.
     */
    private function carrierKey(Shipment $shipment): ?string
    {
        $names = [];
        $service = (string) ($shipment->service_name ?? '');
        if (preg_match('/^(.*?)\s*-\s*(.*)$/', $service, $matches)) {
            $names[] = trim($matches[1]);
        }
        $names[] = $service;

        $aliases = [
            'dhl' => 'dhl',
            'fedex' => 'fedex',
            'ups' => 'ups',
            'estafeta' => 'estafeta',
            'paquetexpress' => 'paquete_express',
            'paquete express' => 'paquete_express',
            '99minutos' => '99minutos',
            '99 minutos' => '99minutos',
            'sandex' => 'sandex',
            'puntopost' => 'punto_post',
            'punto post' => 'punto_post',
            'tresguerras' => 'tres_guerras',
            'tres guerras' => 'tres_guerras',
            'lalamove' => 'lalamove',
            'pullman' => 'pullman',
            'afimex' => 'afimex',
            'coordi' => 'coordi',
            'estrellablanca' => 'estrella_blanca',
            'estrella blanca' => 'estrella_blanca',
            'yaslan' => 'yaslan',
            'ampm' => 'ampm',
            'jyt' => 'jyt',
            'jyt express' => 'jyt',
            'j&t' => 'jyt',
            'j&t express' => 'jyt',
            'carssa' => 'carssa',
            'zrsoluciones' => 'zr_soluciones',
            'zr soluciones' => 'zr_soluciones',
            'zrexpress' => 'zr_soluciones',
            'zr express' => 'zr_soluciones',
            'skydropx' => 'skydropx',
            'senvios' => 'senvios',
        ];

        foreach ($names as $name) {
            $normalized = mb_strtolower(trim($name));
            $normalized = strtr($normalized, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n']);
            $normalized = preg_replace('/\s+/', ' ', $normalized);
            $compact = str_replace(' ', '', $normalized);

            if (isset($aliases[$normalized])) {
                return $aliases[$normalized];
            }
            if (isset($aliases[$compact])) {
                return $aliases[$compact];
            }
            foreach ($aliases as $alias => $key) {
                if (str_contains($normalized, $alias)) {
                    return $key;
                }
            }
        }

        return null;
    }

    /**
     * Ruta del logo JPG de la paquetería para usarlo en PDF.
     */
    private function carrierLogoPath(string $carrierKey): ?string
    {
        if ($carrierKey === 'senvios') {
            return public_path('images/carriers/senvios-logo.jpg');
        }
        if ($carrierKey === 'pullman') {
            return public_path('images/carriers/pullman-logo.jpg');
        }

        $file = CarrierAccount::logoFileFor($carrierKey);
        if (! $file) {
            return null;
        }

        $pdfLogo = public_path('images/carriers/pdf/' . pathinfo($file, PATHINFO_FILENAME) . '.jpg');

        return is_file($pdfLogo) ? $pdfLogo : null;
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