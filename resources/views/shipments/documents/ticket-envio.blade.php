<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ticket de envío</title>
    <style>
        @page { margin: 0; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 6pt 6pt; font-family: DejaVu Sans, sans-serif; font-size: 6.4pt; color: #000; line-height: 1.45; }
        table { border-collapse: collapse; width: 100%; }
        td, th { vertical-align: top; }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .logo { text-align: center; margin-bottom: 2pt; }
        .logo img { max-height: 34pt; max-width: 110pt; }
        .branch { font-size: 6.4pt; line-height: 8pt; }
        .branch .city { text-align: center; font-weight: bold; font-size: 6.8pt; margin: 2pt 0 4pt; }
        .branch .title { font-weight: bold; }
        .sep { border-top: 0.6pt dashed #000; margin: 5pt 0; }
        .meta td { padding: 1pt 0; font-size: 6.4pt; }
        .meta .k { font-weight: bold; }
        .items { margin-top: 2pt; }
        .items th { font-size: 5.8pt; font-weight: normal; text-align: left; padding: 1pt 0; }
        .items td { padding: 2.5pt 0; font-size: 5.8pt; }
        .items th.center, .items td.center { text-align: center; }
        .items th.right, .items td.right { text-align: right; }
        .tracking { font-weight: bold; font-size: 8pt; margin: 1pt 0; }
        .tracking .num { letter-spacing: 0.3pt; }
        .codes { margin: 4pt 0; }
        .codes td { vertical-align: middle; }
        .qr-cell { width: 34%; text-align: center; }
        .qr-cell img { width: 38pt; height: 38pt; display: block; margin: 0 auto; }
        .barcode-cell { padding-left: 5pt; text-align: center; }
        .barcode-cell img { width: 100%; height: 14pt; display: block; }
        .tracking-code { font-size: 7pt; font-weight: bold; text-align: center; letter-spacing: 0.5pt; line-height: 9pt; margin-top: 2pt; }
        .package { font-size: 6.6pt; margin-top: 3pt; }
        .totals td { padding: 1.6pt 0; font-size: 7pt; }
        .totals .k { text-align: right; font-weight: bold; padding-right: 4pt; white-space: nowrap; }
        .totals .v { text-align: right; white-space: nowrap; width: 34%; }
        .totals .grand td { font-size: 8pt; }
        .sign { text-align: center; margin-top: 16pt; font-size: 6.6pt; font-weight: bold; }
        .sign-line { border-top: 0.8pt solid #000; width: 60%; margin: 14pt auto 3pt; }
        .footer { text-align: center; font-size: 6.2pt; line-height: 8pt; margin-top: 6pt; }
        .footer .thanks { font-weight: bold; font-size: 7pt; margin-top: 3pt; }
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
    $content = $shipment->package_content ? \Illuminate\Support\Str::limit((string) $shipment->package_content, 20) : null;
    $items = $items ?? [[
        'description' => trim(($shipment->service_name ?: 'Servicio de envío') . ($content ? ' · ' . $content : '')),
        'qty' => 1,
        'price' => $price,
        'total' => $price,
    ]];
    $charges = $charges ?? [['label' => 'IVA', 'value' => 0]];
    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += (float) ($item['total'] ?? ((float) ($item['qty'] ?? 1) * (float) ($item['price'] ?? 0)));
    }
    $total = $subtotal;
    foreach ($charges as $charge) {
        $total += (float) ($charge['value'] ?? 0);
    }
    $carrier = $carrierLabel ?: $companyName;
    $packageNote = $shipment->weight
        ? 'CANTIDAD DE PAQUETE MENOS ' . rtrim(rtrim(number_format((float) $shipment->weight, 2, '.', ''), '0'), '.') . ' KG.'
        : 'CANTIDAD DE PAQUETE ' . $packageLine;
    $branchLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $companyAddress))));
    if (! $branchLines && $companyAddress !== '') {
        $branchLines = [$companyAddress];
    }
@endphp

    <div class="logo">
        @if ($logo)<img src="{{ $logo }}" alt="{{ $carrier }}">@endif
    </div>

    <div class="branch">
        @if (trim((string) $companyName) !== '')<div class="city">{{ $companyName }}</div>@endif
        <div class="title">Sucursal</div>
        @foreach ($branchLines as $line)
            <div>{{ $line }}</div>
        @endforeach
    </div>

    <table class="meta" style="margin-top: 5pt;">
        <tr>
            <td style="width: 60%;"><span class="k">Transacción:</span> Prepago</td>
            <td class="right"><span class="k">Fecha:</span> {{ $date }}</td>
        </tr>
        <tr>
            <td colspan="2"><span class="k">No. de Cliente:</span> {{ $clientNumber }}</td>
        </tr>
        <tr>
            <td colspan="2"><span class="k">Nombre del Cliente:</span> {{ $clientName }}</td>
        </tr>
    </table>

    <div class="sep"></div>

    <table class="codes">
        <tr>
            <td class="qr-cell">
                <img src="{{ $qr }}" alt="Código QR {{ $tracking }}">
            </td>
            <td class="barcode-cell">
                <img src="{{ $barcode128 }}" alt="Código de barras {{ $tracking }}">
                <div class="tracking-code">{{ $tracking }}</div>
            </td>
        </tr>
    </table>

    <div class="sep"></div>

    <table class="items">
        <tr>
            <th style="width: 70%;">ARTÍCULO</th>
            <th class="center" style="width: 30%;">CANT.</th>
        </tr>
        @foreach ($items as $item)
            <tr>
                <td>{{ $item['description'] }}@if ($packageLine !== '')<br><span style="font-size: 5.8pt;">{{ $packageLine }}</span>@endif</td>
                <td class="center">{{ $item['qty'] ?? 1 }}@if (! empty($shipment->weight))<br><span style="font-size: 5.8pt;">{{ $shipment->weight }} KG</span>@endif</td>
            </tr>
        @endforeach
    </table>

    <div class="sep"></div>

    <div class="tracking">
        NUMERO DE RASTREO {{ mb_strtoupper($carrier) }} <span class="num">{{ $tracking }}</span>
    </div>
    <div class="package">
        {{ $packageNote }}
    </div>

    <div class="sep"></div>

    <div class="sign">
        Firma
        <div class="sign-line"></div>
    </div>

    <div class="footer">
        <div>Acepto términos y condiciones</div>
        @if ($website)<div>{{ $website }}</div>@endif
        <div class="thanks">GRACIAS POR SU VISITA</div>
    </div>
</body>
</html>
