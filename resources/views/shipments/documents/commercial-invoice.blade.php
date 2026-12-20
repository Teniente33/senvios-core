<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Commercial Invoice</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; }
        .title { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 2px; }
        .company { text-align: center; font-size: 12px; font-weight: bold; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        td, th { border: 1px solid #333; padding: 4px; vertical-align: top; }
        th { background: #eee; font-weight: bold; }
        .bold { font-weight: bold; }
        .right { text-align: right; }
        .section-title { font-weight: bold; margin: 8px 0 4px; }
        .no-border td { border: none; }
    </style>
</head>
<body>
    <div class="title">COMMERCIAL INVOICE</div>
    <div class="company">{{ $company }}</div>

    <table>
        <tr>
            <td><span class="bold">Invoice No.</span> {{ $invoiceNumber }}</td>
            <td><span class="bold">Invoice Date</span> {{ $shipment->created_at?->format('Y-m-d') }}</td>
        </tr>
        <tr>
            <td><span class="bold">Waybill / Tracking</span> {{ $shipment->tracking_number }}</td>
            <td><span class="bold">Carrier / Service</span> {{ $shipment->service_name }}</td>
        </tr>
        <tr>
            <td><span class="bold">Incoterm</span> DAP (Delivered At Place)</td>
            <td><span class="bold">Reason for Export</span> Personal Effects</td>
        </tr>
    </table>

    <div class="section-title">PARTIES</div>
    <table>
        <tr>
            <th>EXPORTER / SHIPPER</th>
            <th>CONSIGNEE / IMPORTER</th>
        </tr>
        <tr>
            <td>
                {{ $shipment->sender_name }}<br>
                @if ($shipment->sender_rfc) RFC: {{ $shipment->sender_rfc }}<br> @endif
                {{ $shipment->sender_address }} {{ $shipment->sender_interior }}<br>
                @if ($shipment->sender_colony) Col {{ $shipment->sender_colony }}<br> @endif
                {{ $shipment->sender_city }}, {{ $shipment->sender_state }}, {{ $shipment->sender_postal_code }}<br>
                {{ $shipment->sender_country }}<br>
                Tel: {{ $shipment->sender_phone }}<br>
                {{ $shipment->sender_email }}
            </td>
            <td>
                {{ $shipment->receiver_name }}<br>
                @if ($shipment->receiver_company) {{ $shipment->receiver_company }}<br> @endif
                @if ($shipment->receiver_rfc) Tax ID: {{ $shipment->receiver_rfc }}<br> @endif
                {{ $shipment->receiver_address }} {{ $shipment->receiver_interior }}<br>
                @if ($shipment->receiver_colony) Col {{ $shipment->receiver_colony }}<br> @endif
                {{ $shipment->receiver_city }}, {{ $shipment->receiver_state }}, {{ $shipment->receiver_postal_code }}<br>
                {{ $shipment->receiver_country }}<br>
                Tel: {{ $shipment->receiver_phone }}<br>
                {{ $shipment->receiver_email }}
            </td>
        </tr>
    </table>

    <div class="section-title">ITEMS DECLARED FOR CUSTOMS</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Description</th>
                <th>HS Code</th>
                <th>Origin</th>
                <th>Qty</th>
                <th>Unit</th>
                <th>Unit $</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>{{ $shipment->package_content ?: 'Mercancía' }}</td>
                <td>{{ $shipment->hs_code ?: '—' }}</td>
                <td>{{ $shipment->sender_country ?: 'MX' }}</td>
                <td>1</td>
                <td>EA</td>
                <td>{{ number_format((float) ($shipment->declared_value ?? 0), 2) }}</td>
                <td>{{ number_format((float) ($shipment->declared_value ?? 0), 2) }}</td>
            </tr>
        </tbody>
    </table>
    @php
        $international = strtoupper((string) $shipment->sender_country) !== strtoupper((string) $shipment->receiver_country);
        $currency = $international ? 'USD' : 'MXN';
    @endphp
    <p class="right bold">TOTAL {{ $currency }}: {{ number_format((float) ($shipment->declared_value ?? 0), 2) }}</p>

    <p style="margin-top: 12px; font-size: 9px;">
        I declare that the information provided on this commercial invoice is true and correct to the best of my knowledge, and that the goods described above are
        intended for the purpose stated in the "Reason for Export" field. This document is auto-generated for customs clearance purposes.
    </p>

    <table class="no-border" style="margin-top: 24px;">
        <tr>
            <td>Authorized Signature: ____________________</td>
            <td>Date: ____________________</td>
        </tr>
    </table>
</body>
</html>