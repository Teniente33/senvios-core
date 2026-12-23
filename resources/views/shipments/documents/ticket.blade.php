<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ticket de venta</title>
    <style>
        @page { margin: 0; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 4pt 5pt; font-family: DejaVu Sans, sans-serif; font-size: 5.6pt; color: #0f172a; line-height: 1.2; }
        table { border-collapse: collapse; width: 100%; }
        td, th { vertical-align: top; }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .head td { vertical-align: middle; }
        .logo-cell { width: 34%; padding-right: 4pt; }
        .logo-cell img { max-height: 18pt; max-width: 48pt; }
        .company-name { font-size: 7pt; font-weight: bold; color: #1e3a8a; line-height: 8pt; }
        .company-address { font-size: 4.8pt; line-height: 5.6pt; color: #334155; margin-top: 0.5pt; }
        .sep { border-top: 0.5pt dashed #94a3b8; margin: 2pt 0; }
        .datetime { font-size: 5.8pt; }
        .datetime .k { color: #334155; }
        .codes td { vertical-align: middle; }
        .qr-cell { width: 34%; text-align: center; }
        .qr-cell img { width: 38pt; height: 38pt; display: block; margin: 0 auto; }
        .qr-label { font-size: 4.4pt; color: #334155; text-align: center; margin-top: 0.5pt; }
        .barcode-cell { padding-left: 5pt; text-align: center; }
        .barcode-cell img { width: 100%; height: 14pt; display: block; }
        .tracking-code { font-size: 7pt; font-weight: bold; text-align: center; letter-spacing: 0.5pt; line-height: 8pt; margin-top: 1pt; }
        .meta td { padding: 0.3pt 0; font-size: 5.4pt; }
        .meta .k { color: #334155; }
        .items th { font-size: 4.6pt; text-transform: uppercase; color: #1e3a8a; border-bottom: 0.5pt solid #1e3a8a; padding: 0.8pt 0.5pt; text-align: left; }
        .items td { padding: 1.2pt 0.5pt; border-bottom: 0.5pt solid #e2e8f0; font-size: 5.4pt; }
        .items th.right, .items td.right { text-align: right; }
        .items th.center, .items td.center { text-align: center; }
        .totals td { padding: 0.6pt 0; font-size: 5.6pt; }
        .totals .k { color: #334155; text-align: right; padding-right: 2pt; white-space: nowrap; }
        .totals .v { text-align: right; white-space: nowrap; }
        .totals .grand .v { font-size: 8pt; font-weight: bold; color: #1e3a8a; }
        .footer { text-align: center; font-size: 4.6pt; line-height: 5.6pt; color: #334155; }
        .footer .thanks { font-weight: bold; font-size: 5.6pt; color: #1e3a8a; }
    </style>
</head>
<body>
@php
    $money = fn ($v) => '$' . number_format((float) ($v ?? 0), 2);
    $tracking = $shipment->tracking_number ?: ('SEN' . $shipment->id);
    $date = $shipment->created_at?->format('d/m/Y') ?? '';
    $time = $shipment->created_at?->format('H:i:s') ?? '';
    $clientName = $shipment->sender_name ?: $customerName;
    $clientNumber = $shipment->sender_rfc ?: ('C' . str_pad((string) $shipment->user_id, 5, '0', STR_PAD_LEFT));
    $price = (float) ($shipment->service_price ?? 0);
    $packageLine = trim(($shipment->package_type ?: 'PAQUETE') . ($shipment->weight ? ' · ' . $shipment->weight . ' KG' : ''));
    $content = $shipment->package_content ? \Illuminate\Support\Str::limit((string) $shipment->package_content, 20) : null;
@endphp

    <table class="head">
        <tr>
            <td class="logo-cell">
                @if ($logo)<img src="{{ $logo }}" alt="{{ $carrierLabel ?: $companyName }}">@endif
            </td>
            <td>
                @if ($carrierLabel)<div class="company-name">{{ $carrierLabel }}</div>@endif
                <div class="company-name" style="font-size: 6pt;">{{ $companyName }}</div>
                @if ($companyAddress !== '')
                    <div class="company-address">{{ $companyAddress }}</div>
                @endif
            </td>
        </tr>
    </table>

    <div class="sep"></div>

    <div class="datetime center">
        <span class="k">Fecha:</span> <span class="bold">{{ $date }}</span>
        &nbsp;&nbsp;
        <span class="k">Hora:</span> <span class="bold">{{ $time }}</span>
    </div>

    <div class="sep"></div>

    <table class="codes">
        <tr>
            <td class="qr-cell">
                <img src="{{ $qr }}" alt="Código QR {{ $tracking }}">
                <div class="qr-label">Rastreo</div>
            </td>
            <td class="barcode-cell">
                <img src="{{ $barcode128 }}" alt="Código de barras {{ $tracking }}">
                <div class="tracking-code">{{ $tracking }}</div>
            </td>
        </tr>
    </table>

    <div class="sep"></div>

    <table class="meta">
        <tr>
            <td class="k" style="width: 17%;">Origen:</td>
            <td colspan="3">{{ $origin }}</td>
        </tr>
        <tr>
            <td class="k">Destino:</td>
            <td colspan="3">{{ $destination }}</td>
        </tr>
        <tr>
            <td class="k">Cliente:</td>
            <td colspan="3">{{ $clientName }} · No. {{ $clientNumber }}</td>
        </tr>
        <tr>
            <td class="k">Servicio:</td>
            <td style="width: 40%;">{{ $shipment->service_name ?: 'Servicio de envío' }}</td>
            <td class="k right" style="width: 18%;">Paquete:</td>
            <td class="right">{{ $packageLine }}</td>
        </tr>
    </table>

    <div class="sep"></div>

    <table class="items">
        <tr>
            <th style="width: 44%;">Artículo</th>
            <th class="center" style="width: 12%;">Cant.</th>
            <th class="right" style="width: 22%;">Precio</th>
            <th class="right" style="width: 22%;">Total</th>
        </tr>
        <tr>
            <td>{{ $shipment->service_name ?: 'Servicio de envío' }}@if ($content) · {{ $content }}@endif</td>
            <td class="center">1</td>
            <td class="right">{{ $money($price) }}</td>
            <td class="right">{{ $money($price) }}</td>
        </tr>
    </table>

    <table class="totals" style="margin-top: 2pt;">
        <tr>
            <td class="k" style="width: 46%;">IMPORTE:</td>
            <td class="v" style="width: 30%;">{{ $money($price) }}</td>
            <td class="k" style="width: 12%;">IVA:</td>
            <td class="v" style="width: 12%;">{{ $money(0) }}</td>
        </tr>
        <tr>
            <td class="k grand">TOTAL:</td>
            <td class="v grand" colspan="3">{{ $money($price) }}</td>
        </tr>
    </table>

    <div class="sep"></div>

    <div class="footer">
        <div>Acepto términos y condiciones @if ($website) · {{ $website }}@endif</div>
        <div class="thanks">GRACIAS POR SU VISITA</div>
    </div>
</body>
</html>
