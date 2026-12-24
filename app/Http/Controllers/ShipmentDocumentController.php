<?php

namespace App\Http\Controllers;

use App\Models\CarrierAccount;
use App\Models\Shipment;
use App\Support\Code128;
use App\Support\Pdf417;
use App\Support\PdfMerger;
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
            'company' => $this->companyName($request),
        ]);

        return $this->respond($pdf, $request, 'factura_comercial_' . ($shipment->tracking_number ?? $shipment->id) . '.pdf');
    }

    public function cartaPorte(Request $request, Shipment $shipment)
    {
        $user = $request->user();
        abort_unless($shipment->user_id === $user->id || $user->hasRole('super_admin'), 403);

        $pdf = Pdf::loadView('shipments.documents.carta-porte', [
            'shipment' => $shipment,
            'company' => $this->companyName($request),
        ]);

        return $this->respond($pdf, $request, 'carta_porte_' . ($shipment->tracking_number ?? $shipment->id) . '.pdf');
    }

    public function guia(Request $request, Shipment $shipment)
    {
        $user = $request->user();
        abort_unless($shipment->user_id === $user->id || $user->hasRole('super_admin'), 403);

        $code = (string) ($shipment->tracking_number ?: 'SEN' . $shipment->id);
        $carrierKey = $this->carrierKey($shipment);
        $isPullman = $carrierKey === 'pullman'
            || str_contains(mb_strtolower((string) $shipment->service_name), 'pullman');
        $carrierLabel = $carrierKey ? (CarrierAccount::CARRIERS[$carrierKey]['label'] ?? strtoupper($carrierKey)) : null;
        $brand = $carrierLabel ?: 'Senvios';

        // Logo de la paquetería (JPG para PDF); si no hay, logo de la marca o Senvios.
        $logo = '';
        $logoPath = $carrierKey ? $this->carrierLogoPath($carrierKey) : null;
        if (! $logoPath || ! is_file($logoPath)) {
            $brandLogo = $user->brand?->logo_path ? storage_path('app/public/' . $user->brand->logo_path) : null;
            if ($brandLogo && is_file($brandLogo)) {
                $mime = strtolower(pathinfo($brandLogo, PATHINFO_EXTENSION)) === 'png' ? 'image/png' : 'image/jpeg';
                $logo = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($brandLogo));
            } elseif (is_file($fallback = public_path('images/carriers/senvios-logo.jpg'))) {
                $logo = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($fallback));
            }
        } else {
            $logo = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath));
        }

        $data = [
            'shipment' => $shipment,
            'company' => $this->companyName($request),
            'isPullman' => $isPullman,
            'brand' => $brand,
            'barcode' => Pdf417::dataUri($code),
            'barcode128' => Code128::dataUri($code),
            'qr' => QrCode::dataUri($code),
            'logo' => $logo,
        ];

        // Guía en tamaño carta horizontal.
        $guia = Pdf::loadView('shipments.documents.guia', $data)
            ->setPaper([0, 0, 612, 396]);

        // Etiqueta adherible tipo airway bill, 4x6 pulgadas vertical (288x432 pt).
        $etiqueta = Pdf::loadView('shipments.documents.etiqueta', $data + [
            'origin' => $this->originLabel($shipment),
            'destination' => $this->destinationLabel($shipment),
            'website' => $request->user()->brand?->website ?: null,
        ])->setPaper([0, 0, 288, 432]);

        $pdf = PdfMerger::merge([$guia->output(), $etiqueta->output()]);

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

        $price = (float) ($shipment->service_price ?? 0);
        $content = $shipment->package_content ? \Illuminate\Support\Str::limit((string) $shipment->package_content, 20) : null;

        $data = [
            'shipment' => $shipment,
            'companyName' => $companyName,
            'companyAddress' => trim((string) ($brand?->address ?? '')),
            'logo' => $logo,
            'carrierLabel' => $carrierLabel,
            'barcode128' => Code128::dataUri($tracking),
            'qr' => QrCode::dataUri($tracking),
            'origin' => $this->originLabel($shipment),
            'destination' => $this->destinationLabel($shipment),
            'website' => $brand?->website ?: null,
            'customerName' => $user->name,
            'items' => [[
                'description' => trim(($shipment->service_name ?: 'Servicio de envío') . ($content ? ' · ' . $content : '')),
                'qty' => 1,
                'price' => $price,
                'total' => $price,
            ]],
            'charges' => [['label' => 'IVA', 'value' => 0]],
        ];

        // Ticket térmico: 58mm de ancho (164.41 pt). El alto crece según el
        // contenido (items y cargos) para que siempre quepa en una sola hoja.
        $width = 164.41;
        $height = $this->ticketHeight($data, $width);
        $pdf = Pdf::loadView('shipments.documents.ticket', $data)
            ->setPaper([0, 0, $width, $height]);

        return $this->respond($pdf, $request, 'ticket_venta_' . ($shipment->tracking_number ?? $shipment->id) . '.pdf');
    }

    /**
     * Calcula el alto necesario del ticket midiendo el contenido renderizado.
     */
    private function ticketHeight(array $data, float $width): float
    {
        $bottom = 0;
        $measure = Pdf::loadView('shipments.documents.ticket', $data)->getDomPDF();
        $measure->setCallbacks([[
            'event' => 'end_frame',
            'f' => function ($frame) use (&$bottom) {
                $y = $frame->get_position('y') + $frame->get_margin_height();
                if ($y > $bottom) {
                    $bottom = $y;
                }
            },
        ]]);
        $measure->setPaper([0, 0, $width, 5000]);
        $measure->render();

        return max(283.46, ceil($bottom + 8));
    }

    /**
     * Nombre de la empresa del usuario (marca o empresa), sin el proveedor ZR.
     */
    private function companyName(Request $request): string
    {
        $user = $request->user();

        return trim((string) ($user->brand?->company_name ?: $user->company ?: 'Senvios')) ?: 'Senvios';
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
     * Lugar de origen legible: ciudad-colonia, estado.
     */
    private function originLabel(Shipment $shipment): string
    {
        return $this->placeLabel($shipment->sender_city, $shipment->sender_colony, $shipment->sender_state);
    }

    /**
     * Lugar de destino legible: ciudad-colonia, estado.
     */
    private function destinationLabel(Shipment $shipment): string
    {
        return $this->placeLabel($shipment->receiver_city, $shipment->receiver_colony, $shipment->receiver_state);
    }

    private function placeLabel(?string $city, ?string $colony, ?string $state): string
    {
        $parts = array_values(array_unique(array_filter([
            trim((string) $city),
            trim((string) $colony),
        ], fn ($v) => $v !== '')));
        $label = implode('-', $parts);
        $state = trim((string) $state);
        if ($state !== '' && mb_strtolower($state) !== mb_strtolower((string) $city)) {
            $label = $label === '' ? $state : $label . ', ' . $state;
        }

        return $label !== '' ? $label : '—';
    }

    /**
     * Muestra el PDF en el navegador por defecto; con ?download=1 lo descarga.
     */
    private function respond($pdf, Request $request, string $filename)
    {
        $download = $request->boolean('download');

        if (is_string($pdf)) {
            return response($pdf, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => ($download ? 'attachment' : 'inline') . '; filename="' . $filename . '"',
            ]);
        }

        return $download
            ? $pdf->download($filename)
            : $pdf->stream($filename);
    }
}