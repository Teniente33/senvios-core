<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Etiqueta de envío {{ $brand }} {{ $shipment->tracking_number }}</title>
    <style>
        @page { margin: 0; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 6pt; font-family: DejaVu Sans, sans-serif; font-size: 7pt; color: #0f172a; line-height: 1.2; }
        table { border-collapse: collapse; width: 100%; }
        td, th { vertical-align: top; }
        .frame { border: 1.2pt solid #0f172a; }
        .pad { padding: 3.5pt 5pt; }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .muted { color: #475569; }
        .head td { vertical-align: middle; }
        .logo-cell { width: 34%; padding-right: 5pt; }
        .logo-cell img { max-height: 24pt; max-width: 78pt; }
        .brand-name { font-size: 13pt; font-weight: bold; color: #1e3a8a; line-height: 15pt; }
        .doc-type { font-size: 8pt; font-weight: bold; color: #0f172a; letter-spacing: 0.5pt; }
        .sep { border-top: 0.8pt solid #0f172a; }
        .sep-dash { border-top: 0.6pt dashed #94a3b8; }
        .section-title { font-size: 6.5pt; font-weight: bold; color: #ffffff; background: #1e3a8a; padding: 1.5pt 4pt; text-transform: uppercase; letter-spacing: 0.4pt; }
        .route td { vertical-align: middle; padding: 3.5pt 5pt; }
        .route .arrow { width: 10%; text-align: center; font-size: 13pt; font-weight: bold; color: #1e3a8a; }
        .route .label { font-size: 6pt; font-weight: bold; color: #475569; text-transform: uppercase; }
        .route .place { font-size: 10pt; font-weight: bold; color: #0f172a; line-height: 11.5pt; }
        .codes td { vertical-align: middle; padding: 3.5pt 5pt; }
        .qr-cell { width: 30%; text-align: center; }
        .qr-cell img { width: 58pt; height: 58pt; display: block; margin: 0 auto; }
        .barcode-cell img { width: 100%; height: 36pt; display: block; }
        .tracking { font-size: 11pt; font-weight: bold; text-align: center; letter-spacing: 1pt; margin-top: 2pt; }
        .party td { padding: 1.3pt 4pt; font-size: 6.8pt; }
        .party .k { width: 22%; color: #475569; font-weight: bold; }
        .party .name { font-weight: bold; }
        .data td { padding: 1pt 4pt; font-size: 6.8pt; }
        .data .k { width: 26%; color: #475569; font-weight: bold; }
        .footer { text-align: center; font-size: 6pt; color: #334155; padding: 2pt 4pt; }
    </style>
</head>
<body>
@php
    $fmt = fn ($v) => filled($v) ? $v : '';
    $tracking = $shipment->tracking_number ?: ('SEN' . $shipment->id);
    $money = fn ($v) => '$' . number_format((float) ($v ?? 0), 2);
    $senderAddress = trim(implode(' ', array_filter([
        $shipment->sender_address,
        $shipment->sender_colony,
        $shipment->sender_city,
        $shipment->sender_state,
        $shipment->sender_postal_code,
        $shipment->sender_country,
    ])));
    $receiverAddress = trim(implode(' ', array_filter([
        $shipment->receiver_address,
        $shipment->receiver_colony,
        $shipment->receiver_city,
        $shipment->receiver_state,
        $shipment->receiver_postal_code,
        $shipment->receiver_country,
    ])));
    $measure = trim(
        ($shipment->weight ? $shipment->weight . ' KG' : '')
        . ($shipment->length && $shipment->width && $shipment->height
            ? ' · ' . $shipment->length . '×' . $shipment->width . '×' . $shipment->height . ' CM'
            : '')
    );
    $issuedAt = $shipment->created_at?->format('d/m/Y H:i:s') ?? '';
@endphp

<table class="frame">
    <tr>
        <td>
            <table class="head">
                <tr>
                    <td class="logo-cell pad">
                        @if ($logo)<img src="{{ $logo }}" alt="{{ $brand }}">@endif
                    </td>
                    <td class="pad">
                        <div class="brand-name">{{ $brand }}</div>
                        <div class="doc-type">ETIQUETA DE ENVÍO · AIRWAY BILL</div>
                    </td>
                    <td class="pad right">
                        <div class="bold" style="font-size: 7.5pt;">{{ $fmt($issuedAt) }}</div>
                        <div class="muted" style="font-size: 6.5pt;">4 × 6 in</div>
                    </td>
                </tr>
            </table>

            <div class="sep"></div>

            <table class="route">
                <tr>
                    <td style="width: 45%;">
                        <div class="label">Origen</div>
                        <div class="place">{{ $origin }}</div>
                    </td>
                    <td class="arrow">→</td>
                    <td style="width: 45%;">
                        <div class="label">Destino</div>
                        <div class="place">{{ $destination }}</div>
                    </td>
                </tr>
            </table>

            <div class="sep"></div>

            <table class="codes">
                <tr>
                    <td class="qr-cell">
                        <img src="{{ $qr }}" alt="Código QR {{ $tracking }}">
                        <div class="muted center" style="font-size: 6pt;">Rastreo QR</div>
                    </td>
                    <td class="barcode-cell">
                        <img src="{{ $barcode128 }}" alt="Código de barras {{ $tracking }}">
                        <div class="tracking">{{ $tracking }}</div>
                    </td>
                </tr>
            </table>

            <div class="sep"></div>

            <div class="section-title">Remitente</div>
            <table class="party">
                <tr>
                    <td class="k">Nombre</td>
                    <td class="name">{{ $fmt($shipment->sender_name) }}@if ($shipment->sender_company) · {{ $shipment->sender_company }}@endif</td>
                </tr>
                <tr>
                    <td class="k">Domicilio</td>
                    <td>{{ $fmt($senderAddress) }}</td>
                </tr>
                <tr>
                    <td class="k">Teléfono</td>
                    <td>{{ $fmt($shipment->sender_phone) }}</td>
                </tr>
            </table>

            <div class="sep-dash"></div>

            <div class="section-title">Destinatario</div>
            <table class="party">
                <tr>
                    <td class="k">Nombre</td>
                    <td class="name">{{ $fmt($shipment->receiver_name) }}@if ($shipment->receiver_company) · {{ $shipment->receiver_company }}@endif</td>
                </tr>
                <tr>
                    <td class="k">Domicilio</td>
                    <td>{{ $fmt($receiverAddress) }}</td>
                </tr>
                <tr>
                    <td class="k">Teléfono</td>
                    <td>{{ $fmt($shipment->receiver_phone) }}</td>
                </tr>
            </table>

            <div class="sep"></div>

            <table class="data">
                <tr>
                    <td class="k">Servicio</td>
                    <td>{{ $fmt($shipment->service_name) }}</td>
                </tr>
                <tr>
                    <td class="k">Paquete</td>
                    <td>{{ $fmt($shipment->package_type) }}@if ($shipment->package_content) · {{ \Illuminate\Support\Str::limit((string) $shipment->package_content, 40) }}@endif</td>
                </tr>
                <tr>
                    <td class="k">Peso / medidas</td>
                    <td>{{ $fmt($measure) }}</td>
                </tr>
                <tr>
                    <td class="k">Valor declarado</td>
                    <td>{{ $shipment->declared_value !== null ? $money($shipment->declared_value) : '' }}</td>
                </tr>
            </table>

            <div class="sep"></div>

            <div class="footer">
                <div class="bold">Adherir esta etiqueta a la caja del envío</div>
                <div>{{ $company }}@if (! empty($website)) · {{ $website }}@endif</div>
            </div>
        </td>
    </tr>
</table>
</body>
</html>
