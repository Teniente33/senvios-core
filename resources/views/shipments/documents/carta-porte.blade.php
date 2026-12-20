<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Carta Porte</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; }
        .title { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 2px; }
        .company { text-align: center; font-size: 12px; font-weight: bold; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        td, th { border: 1px solid #333; padding: 4px; vertical-align: top; }
        th { background: #eee; font-weight: bold; }
        .bold { font-weight: bold; }
        .section-title { font-weight: bold; margin: 8px 0 4px; }
    </style>
</head>
<body>
    <div class="title">CARTA PORTE</div>
    <div class="company">{{ $company }}</div>

    <table>
        <tr>
            <td><span class="bold">Folio / Guía</span> {{ $shipment->tracking_number }}</td>
            <td><span class="bold">Fecha</span> {{ $shipment->created_at?->format('Y-m-d') }}</td>
        </tr>
        <tr>
            <td><span class="bold">Tipo de transporte</span> Terrestre</td>
            <td><span class="bold">Clave SAT Carta Porte</span> {{ $shipment->carta_porte_clave ?: '—' }}</td>
        </tr>
        <tr>
            <td><span class="bold">Carrier / Servicio</span> {{ $shipment->service_name }}</td>
            <td><span class="bold">Valor declarado</span> ${{ number_format((float) ($shipment->declared_value ?? 0), 2) }}</td>
        </tr>
    </table>

    <div class="section-title">ORIGEN</div>
    <table>
        <tr>
            <td>
                {{ $shipment->sender_name }}<br>
                @if ($shipment->sender_rfc) RFC: {{ $shipment->sender_rfc }}<br> @endif
                {{ $shipment->sender_address }} {{ $shipment->sender_interior }}<br>
                @if ($shipment->sender_colony) Col {{ $shipment->sender_colony }}<br> @endif
                {{ $shipment->sender_city }}, {{ $shipment->sender_state }}, {{ $shipment->sender_postal_code }}<br>
                {{ $shipment->sender_country }}<br>
                Tel: {{ $shipment->sender_phone }}
            </td>
        </tr>
    </table>

    <div class="section-title">DESTINO</div>
    <table>
        <tr>
            <td>
                {{ $shipment->receiver_name }}<br>
                @if ($shipment->receiver_company) {{ $shipment->receiver_company }}<br> @endif
                @if ($shipment->receiver_rfc) RFC: {{ $shipment->receiver_rfc }}<br> @endif
                {{ $shipment->receiver_address }} {{ $shipment->receiver_interior }}<br>
                @if ($shipment->receiver_colony) Col {{ $shipment->receiver_colony }}<br> @endif
                {{ $shipment->receiver_city }}, {{ $shipment->receiver_state }}, {{ $shipment->receiver_postal_code }}<br>
                {{ $shipment->receiver_country }}<br>
                Tel: {{ $shipment->receiver_phone }}
            </td>
        </tr>
    </table>

    <div class="section-title">MERCANCÍA</div>
    <table>
        <thead>
            <tr>
                <th>Descripción</th>
                <th>Peso (kg)</th>
                <th>Medidas (cm)</th>
                <th>Código HS</th>
                <th>Valor</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $shipment->package_content ?: 'Mercancía' }}</td>
                <td>{{ $shipment->weight }}</td>
                <td>{{ $shipment->length ?? '—' }} × {{ $shipment->width ?? '—' }} × {{ $shipment->height ?? '—' }}</td>
                <td>{{ $shipment->hs_code ?: '—' }}</td>
                <td>${{ number_format((float) ($shipment->declared_value ?? 0), 2) }}</td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top: 12px; font-size: 9px;">
        Este documento se genera automáticamente para fines de transporte terrestre y amparo de la mercancía descrita.
    </p>

    <table style="margin-top: 24px; border: none;">
        <tr>
            <td style="border: none;">Firma del remitente: ____________________</td>
            <td style="border: none;">Firma del transportista: ____________________</td>
        </tr>
    </table>
</body>
</html>