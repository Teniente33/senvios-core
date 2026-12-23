<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Carta de Porte Traslado</title>
    <style>
        @page { size: letter landscape; margin: 14px 16px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 8px; color: #111; margin: 0; }
        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #111; padding: 2px 4px; vertical-align: top; }
        .noborder, .noborder td { border: none; }
        .bold { font-weight: bold; }
        .label { font-size: 7px; text-transform: uppercase; }
        .center { text-align: center; }
        .right { text-align: right; }
        .muted { color: #444; font-size: 7px; }
        .logo-box { width: 18%; height: 46px; text-align: center; vertical-align: middle; font-size: 7px; color: #555; }
        .title-box { width: 28%; text-align: center; vertical-align: middle; }
        .title-box .main { font-size: 11px; font-weight: bold; letter-spacing: 0.5px; }
        .head-line { font-size: 9px; font-weight: bold; }
        .row-label { width: 27%; font-size: 7px; text-transform: uppercase; }
        .row-value { font-size: 8px; }
        .cell-title { font-weight: bold; font-size: 8px; text-transform: uppercase; }
        .signature { height: 34px; vertical-align: bottom; text-align: center; }
        .legend { font-size: 7px; text-align: center; margin-top: 4px; }
        .vertical-note { font-size: 6px; text-align: right; color: #333; margin-top: 2px; }
    </style>
</head>
<body>
@php
    $fmt = fn ($v) => filled($v) ? $v : '';
    $money = fn ($v) => '$' . number_format((float) ($v ?? 0), 2);
    $volume = null;
    if ($shipment->length && $shipment->width && $shipment->height) {
        $volume = round(((float) $shipment->length * (float) $shipment->width * (float) $shipment->height) / 1000000, 3);
    }
    $senderAddress = trim(implode(' ', array_filter([
        $shipment->sender_address,
        $shipment->sender_interior,
        $shipment->sender_colony,
        $shipment->sender_city,
        $shipment->sender_state,
        $shipment->sender_postal_code,
        $shipment->sender_country,
    ])));
    $receiverAddress = trim(implode(' ', array_filter([
        $shipment->receiver_address,
        $shipment->receiver_interior,
        $shipment->receiver_colony,
        $shipment->receiver_city,
        $shipment->receiver_state,
        $shipment->receiver_postal_code,
        $shipment->receiver_country,
    ])));
    $origin = trim(implode(', ', array_filter([$shipment->sender_city, $shipment->sender_state])));
    $destination = trim(implode(', ', array_filter([$shipment->receiver_city, $shipment->receiver_state])));
    $originPlace = trim(implode(', ', array_filter([$shipment->sender_city, $shipment->sender_state, $shipment->sender_country])));
    $issuedAt = trim($originPlace . ' · ' . ($shipment->created_at?->format('d/m/Y') ?? ''));
    $observations = trim(implode(' | ', array_filter([
        $shipment->sender_references,
        $shipment->receiver_references,
        $shipment->sender_additional_info,
        $shipment->receiver_additional_info,
    ])));
    $unit = $shipment->only_documents ? 'DOCUMENTOS' : 'SERVICIO';
@endphp

{{-- ENCABEZADO --}}
<table>
    <tr>
        <td class="logo-box">
            Logotipo de la empresa<br>(en su caso)
        </td>
        <td>
            <div class="head-line">{{ $company }}</div>
            <div class="muted">Nombre, denominación o razón social del autotransportista.</div>
            <div style="height: 4px;"></div>
            <table class="noborder">
                <tr>
                    <td class="noborder" style="width: 60%; padding: 0 4px 0 0;">
                        <div class="label">Domicilio de la sucursal del establecimiento, en su caso:</div>
                        <div>&nbsp;</div>
                    </td>
                    <td class="noborder" style="padding: 0;">
                        <div class="label">RFC del autotransportista:</div>
                        <div>&nbsp;</div>
                    </td>
                </tr>
            </table>
        </td>
        <td class="title-box">
            <div class="main">CARTA DE PORTE TRASLADO</div>
            <div style="height: 6px;"></div>
            <div class="label">Número de folio y, en su caso, serie:</div>
            <div class="bold">{{ $fmt($shipment->tracking_number) ?: '—' }}</div>
        </td>
    </tr>
</table>

{{-- LUGAR Y FECHA DE EXPEDICIÓN --}}
<table style="margin-top: -1px;">
    <tr>
        <td class="cell-title" style="width: 27%;">Lugar y fecha de expedición:</td>
        <td>{{ $fmt($issuedAt) }}</td>
    </tr>
</table>

{{-- ORIGEN / DESTINO --}}
<table style="margin-top: -1px;">
    <tr>
        <td style="width: 50%; padding: 0;">
            <table>
                <tr>
                    <td class="row-label">Origen:</td>
                    <td class="row-value">{{ $fmt($origin) }}</td>
                </tr>
                <tr>
                    <td class="row-label">Remitente o expedidor:</td>
                    <td class="row-value">{{ $fmt($shipment->sender_name) }}@if ($shipment->sender_company) · {{ $shipment->sender_company }}@endif</td>
                </tr>
                <tr>
                    <td class="row-label">Domicilio:</td>
                    <td class="row-value">{{ $fmt($senderAddress) }}</td>
                </tr>
                <tr>
                    <td class="row-label">Se recogerá en:</td>
                    <td class="row-value">{{ $fmt($senderAddress) }}</td>
                </tr>
                <tr>
                    <td class="row-label">Valor declarado $:</td>
                    <td class="row-value">{{ $money($shipment->declared_value) }}</td>
                </tr>
            </table>
        </td>
        <td style="width: 50%; padding: 0;">
            <table>
                <tr>
                    <td class="row-label">Destino:</td>
                    <td class="row-value">{{ $fmt($destination) }}</td>
                </tr>
                <tr>
                    <td class="row-label">Destinatario:</td>
                    <td class="row-value">{{ $fmt($shipment->receiver_name) }}@if ($shipment->receiver_company) · {{ $shipment->receiver_company }}@endif</td>
                </tr>
                <tr>
                    <td class="row-label">Domicilio:</td>
                    <td class="row-value">{{ $fmt($receiverAddress) }}</td>
                </tr>
                <tr>
                    <td class="row-label">Se entregará en:</td>
                    <td class="row-value">{{ $fmt($receiverAddress) }}</td>
                </tr>
                <tr>
                    <td class="row-label">Fecha o plazo previsto de entrega:</td>
                    <td class="row-value">&nbsp;</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

{{-- MERCANCÍAS --}}
<table style="margin-top: -1px;">
    <tr>
        <th rowspan="2" style="width: 46%; text-align: left;">Designación y/o descripción de las mercancías a transportar</th>
        <th colspan="3" style="text-align: center;">Estimados</th>
    </tr>
    <tr>
        <th style="width: 18%;">Peso (kg)</th>
        <th style="width: 18%;">Metros cúbicos</th>
        <th style="width: 18%;">Litros</th>
    </tr>
    <tr>
        <td style="height: 34px;">{{ $fmt($shipment->package_content) ?: 'Mercancía' }}@if ($shipment->hs_code) · HS {{ $shipment->hs_code }}@endif</td>
        <td>{{ $fmt($shipment->weight) }}</td>
        <td>{{ $volume !== null ? number_format($volume, 3) : '' }}</td>
        <td></td>
    </tr>
    <tr>
        <td style="height: 14px;">&nbsp;</td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td>
            <span class="bold">Material o residuo peligroso:</span>
            &nbsp;&nbsp;SI ☐&nbsp;&nbsp;&nbsp;NO ☒
        </td>
        <td colspan="3"><span class="bold">Adjuntar ticket (en su caso):</span> ____________________</td>
    </tr>
</table>

{{-- SERVICIOS --}}
<table style="margin-top: -1px;">
    <tr>
        <th style="width: 12%;">Cantidad</th>
        <th style="width: 16%;">Unidad de medida</th>
        <th style="width: 50%;">Concepto o descripción del servicio</th>
        <th style="width: 22%;">Importe</th>
    </tr>
    <tr>
        <td class="center">1</td>
        <td class="center">{{ $unit }}</td>
        <td>{{ $fmt($shipment->service_name) }}@if ($shipment->tracking_number) · Guía {{ $shipment->tracking_number }}@endif</td>
        <td class="right">{{ $money($shipment->service_price) }}</td>
    </tr>
    <tr>
        <td style="height: 14px;">&nbsp;</td>
        <td></td>
        <td></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2" style="border: none;"></td>
        <td class="bold right">TOTAL</td>
        <td class="bold right">{{ $money($shipment->service_price) }}</td>
    </tr>
</table>

{{-- INDEMNIZACIÓN Y OBSERVACIONES --}}
<table style="margin-top: -1px;">
    <tr>
        <td class="row-label">Indemnización: (en su caso)</td>
        <td>{{ $shipment->insured ? $money($shipment->declared_value) : '' }}</td>
    </tr>
    <tr>
        <td class="row-label">Observaciones:</td>
        <td style="height: 22px;">{{ $fmt($observations) }}</td>
    </tr>
</table>

{{-- RECIBÍ DE CONFORMIDAD --}}
<table style="margin-top: -1px;">
    <tr>
        <td class="signature" style="width: 60%;">
            <div>________________________________________</div>
            <div class="bold">RECIBÍ DE CONFORMIDAD</div>
            <div class="muted">(nombre y firma del destinatario o persona autorizada)</div>
        </td>
        <td style="width: 40%;" class="muted">
            Fecha de recepción: ____ / ____ / ________
        </td>
    </tr>
</table>

<div class="legend">
    Contrato de prestación de servicios, que ampara la <span class="bold">CARTA DE PORTE O COMPROBANTE PARA AMPARAR EL TRANSPORTE DE MERCANCÍAS</span>, al reverso.
</div>
<div class="vertical-note">
    Rellenar físicamente que traerá el autotransportista conforme a la guía del autotransportista de carga.
</div>
</body>
</html>
