<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Commercial Invoice</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #111; }
        .title { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 2px; }
        .company { text-align: center; font-size: 12px; font-weight: bold; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        td, th { border: 1px solid #333; padding: 4px; vertical-align: top; }
        th { background: #eee; font-weight: bold; }
        .bold { font-weight: bold; }
        .right { text-align: right; }
        .center { text-align: center; }
        .section-title { font-weight: bold; margin: 8px 0 4px; }
        .no-border td { border: none; }
        .lbl { font-weight: bold; font-size: 8px; }
        .field { min-height: 12px; }
        .small { font-size: 8px; }
        .check { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
    </style>
</head>
<body>
@php
    $tracking = (string) ($shipment->tracking_number ?: ('SEN' . $shipment->id));
    $invoiceDate = $shipment->created_at?->format('Y-m-d') ?? '';
    $international = strtoupper((string) $shipment->sender_country) !== strtoupper((string) $shipment->receiver_country);
    $currency = $international ? 'USD' : 'MXN';
    $value = (float) ($shipment->declared_value ?? 0);
    $weight = filled($shipment->weight) ? (float) $shipment->weight : null;
    $weightLabel = fn ($w) => $w !== null ? number_format($w, 2) . ' KGS' : '';
    $mark = fn (bool $on) => $on ? '&#9632;' : '&#9633;';
@endphp
    <div class="title">COMMERCIAL INVOICE</div>
    <div class="company">{{ $company }}</div>

    <table>
        <tr>
            <td><span class="bold">Invoice No.</span> {{ $invoiceNumber }}</td>
            <td><span class="bold">Invoice Date</span> {{ $invoiceDate }}</td>
            <td><span class="bold">Page</span> 1 of 1</td>
        </tr>
        <tr>
            <td><span class="bold">Air Waybill No. / Tracking No.</span> {{ $tracking }}</td>
            <td><span class="bold">Ship Date</span> {{ $invoiceDate }}</td>
            <td><span class="bold">Carrier / Service</span> {{ $shipment->service_name ?: '—' }}</td>
        </tr>
        <tr>
            <td><span class="bold">Payment Terms</span> Prepaid</td>
            <td><span class="bold">Terms of Sale</span> DAP (Delivered At Place)</td>
            <td><span class="bold">Purpose of Shipment</span> Personal Effects</td>
        </tr>
        <tr>
            <td><span class="bold">Currency Code</span> {{ $currency }}</td>
            <td><span class="bold">Purchase Order No.</span> {{ $shipment->sender_references ?: '—' }}</td>
            <td><span class="bold">Bill of Lading</span> {{ $tracking }}</td>
        </tr>
    </table>

    <div class="section-title">PARTIES TO TRANSACTION</div>
    <table>
        <tr>
            <td style="width: 50%;">
                <span class="bold">Parties to Transaction:</span>
                <span class="check">{{ $mark(false) }}</span> Related
                &nbsp;&nbsp;
                <span class="check">{{ $mark(true) }}</span> Non-Related
            </td>
            <td style="width: 50%;">
                <span class="bold">Originator or Name of Company Representative</span> (if the invoice is being completed on behalf of a company or individual):
                {{ $shipment->sender_name ?: $company }}
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <th style="width: 50%;">EXPORTER</th>
            <th style="width: 50%;">CONSIGNEE</th>
        </tr>
        <tr>
            <td>
                <div class="lbl">Tax ID#</div>
                <div class="field">{{ $shipment->sender_rfc ?: '—' }}</div>
                <div class="lbl">Contact Name</div>
                <div class="field">{{ $shipment->sender_name ?: '—' }}</div>
                <div class="lbl">Telephone No.</div>
                <div class="field">{{ $shipment->sender_phone ?: '—' }}</div>
                <div class="lbl">E-Mail</div>
                <div class="field">{{ $shipment->sender_email ?: '—' }}</div>
                <div class="lbl">Company Name/Address</div>
                <div class="field">
                    @if ($shipment->sender_company) {{ $shipment->sender_company }}<br> @endif
                    {{ $shipment->sender_address }} {{ $shipment->sender_interior }}<br>
                    @if ($shipment->sender_colony) Col {{ $shipment->sender_colony }}<br> @endif
                    {{ $shipment->sender_city }}, {{ $shipment->sender_state }}, {{ $shipment->sender_postal_code }}
                </div>
                <div class="lbl">Country/Territory</div>
                <div class="field">{{ $shipment->sender_country ?: 'MX' }}</div>
            </td>
            <td>
                <div class="lbl">Tax ID#</div>
                <div class="field">{{ $shipment->receiver_rfc ?: '—' }}</div>
                <div class="lbl">Contact Name</div>
                <div class="field">{{ $shipment->receiver_name ?: '—' }}</div>
                <div class="lbl">Telephone No.</div>
                <div class="field">{{ $shipment->receiver_phone ?: '—' }}</div>
                <div class="lbl">E-Mail</div>
                <div class="field">{{ $shipment->receiver_email ?: '—' }}</div>
                <div class="lbl">Company Name/Address</div>
                <div class="field">
                    @if ($shipment->receiver_company) {{ $shipment->receiver_company }}<br> @endif
                    {{ $shipment->receiver_address }} {{ $shipment->receiver_interior }}<br>
                    @if ($shipment->receiver_colony) Col {{ $shipment->receiver_colony }}<br> @endif
                    {{ $shipment->receiver_city }}, {{ $shipment->receiver_state }}, {{ $shipment->receiver_postal_code }}
                </div>
                <div class="lbl">Country/Territory</div>
                <div class="field">{{ $shipment->receiver_country ?: '—' }}</div>
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="width: 50%;">
                <div class="bold">SOLD TO (if different from Consignee):</div>
                <div class="field small">Same as CONSIGNEE</div>
            </td>
            <td style="width: 50%;">
                <div class="bold">Duties and Taxes Payable by:</div>
                <span class="check">{{ $mark(false) }}</span> Exporter
                &nbsp;&nbsp;
                <span class="check">{{ $mark(true) }}</span> Consignee
                &nbsp;&nbsp;
                <span class="check">{{ $mark(false) }}</span> Other:
                <span class="field small">____________________</span>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div class="bold">If there is a designated broker for this shipment, please provide contact information:</div>
                <div class="small">
                    Name of Broker: ____________________ &nbsp; Tel. No.: ____________________ &nbsp; Contact Name: ____________________
                </div>
            </td>
        </tr>
    </table>

    <div class="section-title">DESCRIPTION OF GOODS</div>
    <table>
        <thead>
            <tr>
                <th>No. of Packages</th>
                <th>No. of Units</th>
                <th>Net Weight (LBS / KGS)</th>
                <th>Description of Goods</th>
                <th>Country / Terr. of MFR</th>
                <th>Unit Value</th>
                <th>Total Value</th>
                <th>Harmonized Tariff Number</th>
                <th>Unit of Measure</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="center">1</td>
                <td class="center">1</td>
                <td class="center">{{ $weightLabel($weight) }}</td>
                <td>{{ $shipment->package_content ?: 'Mercancía' }}</td>
                <td class="center">{{ $shipment->sender_country ?: 'MX' }}</td>
                <td class="right">{{ number_format($value, 2) }}</td>
                <td class="right">{{ number_format($value, 2) }}</td>
                <td class="center">{{ $shipment->hs_code ?: '—' }}</td>
                <td class="center">EA</td>
            </tr>
        </tbody>
    </table>

    <table>
        <tr>
            <td style="width: 34%;">
                <div class="lbl">Special Instructions</div>
                <div class="field small">{{ $shipment->receiver_references ?: '—' }}</div>
            </td>
            <td style="width: 22%;">
                <div class="lbl">Total Pkgs</div>
                <div class="field center bold">1</div>
            </td>
            <td style="width: 22%;">
                <div class="lbl">Total Units</div>
                <div class="field center bold">1</div>
            </td>
            <td style="width: 22%;">
                <div class="lbl">Total Net Weight (LBS/KGS)</div>
                <div class="field center bold">{{ $weightLabel($weight) }}</div>
            </td>
        </tr>
        <tr>
            <td colspan="4">
                <div class="lbl">Total Gross Weight (Indicate LBS/KGS)</div>
                <div class="field bold">{{ $weightLabel($weight) }}</div>
            </td>
        </tr>
    </table>

    <table style="width: 55%; float: right;">
        <tr>
            <td class="bold">Subtotal</td>
            <td class="right">{{ $currency }} {{ number_format($value, 2) }}</td>
        </tr>
        <tr>
            <td>Freight</td>
            <td class="right">{{ $currency }} {{ number_format((float) ($shipment->service_price ?? 0), 2) }}</td>
        </tr>
        <tr>
            <td>Packing</td>
            <td class="right">{{ $currency }} 0.00</td>
        </tr>
        <tr>
            <td>Handling</td>
            <td class="right">{{ $currency }} 0.00</td>
        </tr>
        <tr>
            <td>Insurance</td>
            <td class="right">{{ $currency }} 0.00</td>
        </tr>
        <tr>
            <td class="bold">Invoice Total</td>
            <td class="right bold">{{ $currency }} {{ number_format($value, 2) }}</td>
        </tr>
    </table>
    <div style="clear: both;"></div>

    <p style="margin-top: 10px; font-size: 9px;">
        <span class="bold">Declaration Statement(s):</span>
        I declare that all the information contained in this invoice to be true and correct.
    </p>
    <p style="font-size: 8px;">
        This invoice must be completed in English.
    </p>

    <table class="no-border" style="margin-top: 24px;">
        <tr>
            <td>Signature / Title / Date: ____________________</td>
            <td class="right">Rev. 0 8.23.2022</td>
        </tr>
    </table>
</body>
</html>
