<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ticket de venta</title>
    <style>
        @page { margin: 0; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 12px 16px; font-family: DejaVu Sans, sans-serif; font-size: 8.5px; color: #0f172a; }
        table { border-collapse: collapse; width: 100%; }
        td, th { vertical-align: top; }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .logo { text-align: center; margin-bottom: 4px; }
        .logo img { max-height: 52px; max-width: 190px; }
        .company-name { text-align: center; font-size: 12px; font-weight: bold; color: #1e3a8a; line-height: 14px; }
        .company-address { text-align: center; font-size: 8px; line-height: 10.5px; color: #334155; white-space: pre-line; margin-top: 3px; }
        .sep { border-top: 1px dashed #94a3b8; margin: 7px 0; }
        .meta td { padding: 1.5px 0; font-size: 8.5px; }
        .meta .k { width: 36%; color: #334155; }
        .items { margin-top: 2px; }
        .items th { font-size: 7.5px; text-transform: uppercase; color: #1e3a8a; border-bottom: 1px solid #1e3a8a; padding: 3px 1px; text-align: left; }
        .items td { padding: 4px 1px; border-bottom: 1px solid #e2e8f0; font-size: 8.5px; }
        .items th.right, .items td.right { text-align: right; }
        .items th.center, .items td.center { text-align: center; }
        .tracking-label { font-size: 9px; font-weight: bold; color: #1e3a8a; }
        .tracking-code { font-size: 13px; font-weight: bold; color: #0f172a; letter-spacing: 0.4px; }
        .package { margin-top: 5px; font-size: 9px; font-weight: bold; }
        .totals { margin-top: 4px; }
        .totals td { padding: 2px 0; font-size: 9px; }
        .totals .k { width: 62%; text-align: right; padding-right: 10px; color: #334155; }
        .totals .v { width: 38%; text-align: right; white-space: nowrap; }
        .totals .total td { font-size: 11px; font-weight: bold; color: #1e3a8a; border-top: 1px solid #1e3a8a; padding-top: 4px; }
        .sign { margin-top: 22px; text-align: center; }
        .sign-line { border-top: 1px solid #0f172a; margin: 0 40px; padding-top: 3px; font-size: 8px; }
        .footer { margin-top: 10px; text-align: center; font-size: 7.5px; line-height: 10px; color: #334155; }
        .footer .thanks { font-weight: bold; font-size: 8.5px; color: #1e3a8a; }
    </style>
</head>
<body>
@php
    $money = fn ($v) => '$' . number_format((float) ($v ?? 0), 2);
    $tracking = $shipment->tracking_number ?: ('SEN' . $shipment->id);
    $date = $shipment->created_at?->format('d/m/Y') ?? '';
    $clientName = $shipment->sender_name ?: $customerName;
    $clientNumber = $shipment->sender_rfc ?: ('C' . str_pad((string) $shipment->user_id, 5, '0', STR_PAD_LEFT));
    $price = (float) ($shipment->service_price ?? 0);
    $packageLine = trim(($shipment->package_type ?: 'PAQUETE') . ($shipment->weight ? ' · ' . $shipment->weight . ' KG' : ''));
@endphp

    <div class="logo">
        @if ($logo)<img src="{{ $logo }}" alt="{{ $companyName }}">@endif
    </div>
    <div class="company-name">{{ $companyName }}</div>
    @if ($companyAddress !== '')
        <div class="company-address">{{ $companyAddress }}</div>
    @endif

    <div class="sep"></div>

    <table class="meta">
        <tr>
            <td class="k">Transacción:</td>
            <td>{{ $shipment->service_name ?: 'Servicio de envío' }}</td>
            <td class="k right" style="width: 18%; padding-right: 4px;">Fecha:</td>
            <td class="right" style="width: 24%;">{{ $date }}</td>
        </tr>
        <tr>
            <td class="k">No. de Cliente:</td>
            <td colspan="3">{{ $clientNumber }}</td>
        </tr>
        <tr>
            <td class="k">Nombre del Cliente:</td>
            <td colspan="3">{{ $clientName }}</td>
        </tr>
    </table>

    <div class="sep"></div>

    <table class="items">
        <tr>
            <th style="width: 40%;">Artículo</th>
            <th class="center" style="width: 18%;">Cantidad</th>
            <th class="right" style="width: 21%;">Precio</th>
            <th class="right" style="width: 21%;">Total</th>
        </tr>
        <tr>
            <td>{{ $shipment->service_name ?: 'Servicio de envío' }}@if ($shipment->package_content)<br><span style="color: #475569;">{{ $shipment->package_content }}</span>@endif</td>
            <td class="center">1</td>
            <td class="right">{{ $money($price) }}</td>
            <td class="right">{{ $money($price) }}</td>
        </tr>
    </table>

    <div class="sep"></div>

    <div class="tracking-label">NÚMERO DE RASTREO</div>
    <div class="tracking-code">{{ $tracking }}</div>
    <div class="package">CANTIDAD DE PAQUETE: {{ $packageLine }}</div>

    <div class="sep"></div>

    <table class="totals">
        <tr>
            <td class="k">IMPORTE:</td>
            <td class="v">{{ $money($price) }}</td>
        </tr>
        <tr>
            <td class="k">IVA:</td>
            <td class="v">{{ $money(0) }}</td>
        </tr>
        <tr class="total">
            <td class="k">TOTAL:</td>
            <td class="v">{{ $money($price) }}</td>
        </tr>
    </table>

    <div class="sign">
        <div style="height: 20px;"></div>
        <div class="sign-line">FIRMA</div>
    </div>

    <div class="footer">
        <div>Acepto términos y condiciones</div>
        @if ($website)<div>{{ $website }}</div>@endif
        <div class="thanks">GRACIAS POR SU VISITA</div>
    </div>
</body>
</html>
