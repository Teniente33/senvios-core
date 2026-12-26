<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Guía de envío {{ $brand }}</title>
    <style>
        @page { margin: 0; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 3px 5px; font-family: DejaVu Sans, sans-serif; font-size: 7.5px; color: #0f172a; }
        table { border-collapse: collapse; width: 100%; }
        td, th { vertical-align: top; }
        .layout td { border: none; padding: 0; }
        .nob td { border: none; padding: 0; }
        .grid td, .grid th { border: 0.75px solid #60a5fa; padding: 1px 4px; }
        .concept td { padding: 1px 4px; }
        .name { width: 100%; }
        .name td { padding: 0; border: none; }
        .frame { width: 100%; }
        .frame > tbody > tr > td { border: none; padding: 0; }
        .side { width: 13px; text-align: center; vertical-align: middle; color: #1e40af; font-size: 5px; font-weight: bold; line-height: 5.6px; }
        .side.left { padding-right: 3px; }
        .side.right { padding-left: 3px; }
        .main { vertical-align: top; }
        .label { color: #1e3a8a; font-weight: bold; font-size: 6.5px; text-transform: uppercase; }
        .bar { background: #2563eb; color: #ffffff; font-weight: bold; text-align: center; font-size: 7.5px; padding: 3px 4px; }
        .subbar { background: #dbeafe; color: #1e3a8a; font-weight: bold; font-size: 7px; padding: 3px 4px; }
        .right { text-align: right; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .muted { color: #475569; }
        .monto { white-space: nowrap; }
        .barcode-box { border: 0.9px solid #1d4ed8; padding: 3px; text-align: center; }
        .legal { font-size: 5.8px; line-height: 7.6px; text-align: justify; }
        .sign { border-top: 0.8px solid #1e293b; text-align: center; padding-top: 2px; font-size: 6px; margin: 0 10px; }
        .contrato-page { font-size: 5.3px; line-height: 6.35px; padding: 12px 14px; }
        .contrato-page td, .contrato-page .c-def, .contrato-page .c-decl, .contrato-page .c-clause { text-align: justify; }
        .c-title { font-size: 8.5px; font-weight: bold; color: #1e3a8a; text-align: center; padding-bottom: 2px; border-bottom: 0.75px solid #60a5fa; }
        .c-head { font-weight: bold; color: #1e3a8a; font-size: 6px; margin-top: 2px; }
        .c-def, .c-decl, .c-clause { margin-top: 1.5px; }
    </style>
</head>
<body>
@php
    $fmt = fn ($v) => filled($v) ? $v : '';
    $money = fn ($v) => '$' . number_format((float) ($v ?? 0), 2);
    $tracking = $fmt($shipment->tracking_number) ?: ('SEN' . $shipment->id);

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
    $issuedAt = $shipment->created_at?->format('d/m/Y') ?? '';
    $observations = trim(implode(' | ', array_filter([
        $shipment->sender_references,
        $shipment->receiver_references,
        $shipment->sender_additional_info,
        $shipment->receiver_additional_info,
    ])));

    $volume = null;
    if ($shipment->length && $shipment->width && $shipment->height) {
        $volume = round(((float) $shipment->length * (float) $shipment->width * (float) $shipment->height) / 1000000, 3);
    }

    $toWords = function (int $n) use (&$toWords): string {
        $u = ['', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE'];
        $teens = [10 => 'DIEZ', 11 => 'ONCE', 12 => 'DOCE', 13 => 'TRECE', 14 => 'CATORCE', 15 => 'QUINCE', 16 => 'DIECISÉIS', 17 => 'DIECISIETE', 18 => 'DIECIOCHO', 19 => 'DIECINUEVE'];
        $twenties = [21 => 'VEINTIUNO', 22 => 'VEINTIDÓS', 23 => 'VEINTITRÉS', 24 => 'VEINTICUATRO', 25 => 'VEINTICINCO', 26 => 'VEINTISÉIS', 27 => 'VEINTISIETE', 28 => 'VEINTIOCHO', 29 => 'VEINTINUEVE'];
        $tens = [2 => 'VEINTE', 3 => 'TREINTA', 4 => 'CUARENTA', 5 => 'CINCUENTA', 6 => 'SESENTA', 7 => 'SETENTA', 8 => 'OCHENTA', 9 => 'NOVENTA'];
        $hundreds = [1 => 'CIENTO', 2 => 'DOSCIENTOS', 3 => 'TRESCIENTOS', 4 => 'CUATROCIENTOS', 5 => 'QUINIENTOS', 6 => 'SEISCIENTOS', 7 => 'SETECIENTOS', 8 => 'OCHOCIENTOS', 9 => 'NOVECIENTOS'];

        if ($n === 0) return 'CERO';
        if ($n < 10) return $u[$n];
        if ($n < 20) return $teens[$n];
        if ($n === 20) return 'VEINTE';
        if ($n < 30) return $twenties[$n];
        if ($n < 100) {
            $rest = $n % 10;
            return $tens[intdiv($n, 10)] . ($rest ? ' Y ' . $u[$rest] : '');
        }
        if ($n === 100) return 'CIEN';
        if ($n < 1000) {
            $rest = $n % 100;
            return $hundreds[intdiv($n, 100)] . ($rest ? ' ' . $toWords($rest) : '');
        }
        if ($n < 1000000) {
            $th = intdiv($n, 1000);
            $rest = $n % 1000;
            $prefix = $th === 1 ? 'MIL' : $toWords($th) . ' MIL';
            return trim($prefix . ($rest ? ' ' . $toWords($rest) : ''));
        }
        $mm = intdiv($n, 1000000);
        $rest = $n % 1000000;
        $prefix = $mm === 1 ? 'UN MILLÓN' : $toWords($mm) . ' MILLONES';
        return trim($prefix . ($rest ? ' ' . $toWords($rest) : ''));
    };

    $price = (float) ($shipment->service_price ?? 0);
    $pesos = (int) floor($price);
    $cents = (int) round(($price - $pesos) * 100);
    if ($cents === 100) {
        $pesos++;
        $cents = 0;
    }
    $amountWords = $toWords($pesos) . ' PESOS ' . str_pad((string) $cents, 2, '0', STR_PAD_LEFT) . '/100 M.N.';

    $vertical = fn (string $text) => implode('<br>', preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY));
@endphp

<table class="frame">
<tr>
    <td class="side left">{!! $vertical('ORIGINAL · GUÍA DE ENVÍO') !!}</td>
    <td class="main">

        {{-- ENCABEZADO --}}
        <table class="grid">
            <tr>
                <td style="width: {{ $isPullman ? '19%' : '13%' }}; text-align: center; vertical-align: middle; padding: 3px;">
                    <img src="{{ $logo }}" style="{{ $isPullman ? 'width: 100%; max-height: 34px;' : 'height: 56px;' }}">
                </td>
                <td style="width: {{ $isPullman ? '18%' : '20%' }}; vertical-align: middle;">
                    <div style="font-size: 22px; font-weight: bold; color: #1e3a8a; line-height: 24px;">{{ $brand }}</div>
                    <div style="font-size: 13px; font-weight: bold; color: #2563eb; line-height: 15px;">Carga Terrestre</div>
                </td>
                <td style="width: {{ $isPullman ? '36%' : '37%' }}; font-size: 7px; line-height: 10px;">
                    <div style="font-weight: bold; color: #1e3a8a;">OFICINA DE ATENCIÓN</div>
                    @if (trim((string) $company) !== '')<div>{{ $company }}</div>@endif
                    <div>Servicio: {{ $fmt($shipment->service_name) }}</div>
                    <div>Guía: <strong>{{ $tracking }}</strong></div>
                    <div class="barcode-box" style="margin-top: 2px; padding: 1px 3px;">
                        <img src="{{ $barcode128 }}" style="width: 100%; height: 13px; display: block;">
                    </div>
                </td>
                <td style="width: {{ $isPullman ? '27%' : '30%' }}; padding: 0; vertical-align: top;">
                    <table class="nob">
                        <tr><td class="bar" style="border: 0.75px solid #60a5fa; font-size: 9px; padding: 4px;">GUÍA DE ENVÍO</td></tr>
                        <tr><td class="subbar" style="border: 0.75px solid #60a5fa; text-align: center; padding: 3px 4px;">FECHA DE EXPEDICIÓN</td></tr>
                        <tr><td class="center bold" style="border: 0.75px solid #60a5fa; padding: 4px 4px; font-size: 9px;">{{ $issuedAt }}</td></tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- ORIGEN / DESTINO --}}
        <table class="grid">
            <tr>
                <td class="label" style="width: 12%; background: #eff6ff;">Origen</td>
                <td style="width: 38%;">{{ $fmt($origin) }}</td>
                <td class="label" style="width: 12%; background: #eff6ff;">Destino</td>
                <td style="width: 38%;">{{ $fmt($destination) }}</td>
            </tr>
            <tr>
                <td class="label" style="background: #eff6ff;">Remitente</td>
                <td>{{ $fmt($shipment->sender_name) }}@if ($shipment->sender_company) · {{ $shipment->sender_company }}@endif</td>
                <td class="label" style="background: #eff6ff;">Destinatario</td>
                <td>{{ $fmt($shipment->receiver_name) }}@if ($shipment->receiver_company) · {{ $shipment->receiver_company }}@endif</td>
            </tr>
            <tr>
                <td class="label" style="background: #eff6ff;">R.F.C.</td>
                <td>{{ $fmt($shipment->sender_rfc) }}</td>
                <td class="label" style="background: #eff6ff;">R.F.C.</td>
                <td>{{ $fmt($shipment->receiver_rfc) }}</td>
            </tr>
            <tr>
                <td class="label" style="background: #eff6ff;">Domicilio</td>
                <td style="height: 23px;">{{ $fmt($senderAddress) }}</td>
                <td class="label" style="background: #eff6ff;">Domicilio</td>
                <td style="height: 23px;">{{ $fmt($receiverAddress) }}</td>
            </tr>
            <tr>
                <td class="label" style="background: #eff6ff;">Tel</td>
                <td>{{ $fmt($shipment->sender_phone) }}</td>
                <td class="label" style="background: #eff6ff;">Tel</td>
                <td>{{ $fmt($shipment->receiver_phone) }}</td>
            </tr>
        </table>

        {{-- TARIFA / VALOR DECLARADO --}}
        <table class="grid">
            <tr>
                <td class="bar" style="width: 50%;">TARIFA</td>
                <td class="bar" style="width: 50%;">VALOR DECLARADO</td>
            </tr>
            <tr>
                <td class="center bold">{{ $shipment->service_price !== null ? $money($shipment->service_price) : '' }}</td>
                <td class="center bold">{{ $shipment->declared_value !== null ? $money($shipment->declared_value) : '' }}</td>
            </tr>
        </table>

        {{-- MERCANCÍAS --}}
        <table class="grid">
            <tr>
                <th class="bar" style="width: 6%;">N.B.</th>
                <th class="bar" style="width: 12%;">DES</th>
                <th class="bar" style="width: 40%;">MANIFIESTA QUE CONTIENE</th>
                <th class="bar" style="width: 21%;">PESO</th>
                <th class="bar" style="width: 21%;">VOLUMEN</th>
            </tr>
            <tr>
                <td class="center">1</td>
                <td class="center">{{ $fmt($shipment->package_type) }}</td>
                <td style="height: 22px;">{{ $fmt($shipment->package_content) ?: 'Mercancía' }}@if ($shipment->hs_code) · HS {{ $shipment->hs_code }} @endif</td>
                <td class="center">{{ filled($shipment->weight) ? $shipment->weight . ' kg' : '' }}</td>
                <td class="center">{{ $volume !== null ? number_format($volume, 3) . ' m³' : '' }}</td>
            </tr>
            <tr>
                <td style="height: 16px;">&nbsp;</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </table>

        {{-- OBSERVACIONES / CONCEPTOS --}}
        <table class="layout">
            <tr>
                <td style="width: 66%; vertical-align: top;">
                    <table class="grid">
                        <tr>
                            <th class="subbar" colspan="2">OBSERVACIONES</th>
                        </tr>
                        <tr>
                            <td colspan="2" style="height: 24px;">{{ $fmt($observations) }}</td>
                        </tr>
                        <tr>
                            <th class="subbar" style="width: 50%;">REEMBARCO</th>
                            <th class="subbar" style="width: 50%;">REEMBARCARSE CON</th>
                        </tr>
                        <tr>
                            <td style="height: 18px;">&nbsp;</td>
                            <td></td>
                        </tr>
                        <tr>
                            <th class="subbar" colspan="2">IMPORTE CON LETRA</th>
                        </tr>
                        <tr>
                            <td colspan="2" style="height: 22px; font-weight: bold;">{{ $amountWords }}</td>
                        </tr>
                    </table>
                </td>
                <td style="width: 34%; vertical-align: top;">
                    <table class="grid concept">
                        <tr>
                            <th class="subbar" style="width: 62%;">CONCEPTO</th>
                            <th class="subbar" style="width: 38%;">IMPORTE</th>
                        </tr>
                        <tr>
                            <td>FLETE</td>
                            <td class="right monto">{{ $shipment->service_price !== null ? $money($shipment->service_price) : '' }}</td>
                        </tr>
                        <tr><td>SEGURO</td><td class="right monto"></td></tr>
                        <tr><td>RECOLECCIÓN</td><td class="right monto"></td></tr>
                        <tr><td>ENT. A DOM</td><td class="right monto"></td></tr>
                        <tr><td>MANIOBRAS</td><td class="right monto"></td></tr>
                        <tr><td>PEAJES</td><td class="right monto"></td></tr>
                        <tr>
                            <td class="bold">SUB-TOTAL</td>
                            <td class="right bold monto">{{ $shipment->service_price !== null ? $money($shipment->service_price) : '' }}</td>
                        </tr>
                        <tr><td>I.V.A.</td><td class="right monto"></td></tr>
                        <tr><td>I.V.A RETENIDO O LÍNEAS</td><td class="right monto"></td></tr>
                        <tr style="background: #dbeafe;">
                            <td class="bold">TOTAL $</td>
                            <td class="right bold monto">{{ $shipment->service_price !== null ? $money($shipment->service_price) : '' }}</td>
                        </tr>
                        <tr><td class="bold">FORMA DE PAGO</td><td class="right"></td></tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- PIE: RASTREO / LEGAL / FIRMA --}}
        <table class="grid">
            <tr>
                <td style="width: 34%; vertical-align: top;">
                    <div style="font-size: 9px; font-weight: bold; color: #1e3a8a; margin-bottom: 2px;">Rastrea tu envío</div>
                    <table class="layout" style="width: 100%;">
                        <tr>
                            <td style="width: 62%; vertical-align: middle;">
                                <div class="barcode-box">
                                    <img src="{{ $barcode }}" style="width: 100%; height: 40px;">
                                </div>
                                <div class="center bold" style="font-size: 6.5px; letter-spacing: 0.5px; margin-top: 2px;">{{ $tracking }}</div>
                            </td>
                            <td style="width: 38%; vertical-align: middle; padding-left: 3px; text-align: center;">
                                <div class="barcode-box" style="padding: 2px; display: inline-block;">
                                    <img src="{{ $qr }}" style="width: 42px; height: 42px; display: block;">
                                </div>
                                <div class="center bold" style="font-size: 5.5px; margin-top: 1px;">CÓDIGO QR</div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td style="width: 38%; vertical-align: top;">
                    <div class="center bold" style="font-size: 6.5px; margin-bottom: 2px;">RÉGIMEN SIMPLIFICADO</div>
                    <div class="legal">
                        VALOR EN MERCANCÍA RECIBIDA A MI ENTERA SATISFACCIÓN. ESTE PAGARÉ ES NEGOCIABLE CONFORME AL DERECHO MERCANTIL Y LA LEY GENERAL DE TÍTULOS Y OPERACIONES DE CRÉDITO EN SU ARTÍCULO 170 FRACCIÓN III, IV, V, VI, VII, VIII, X Y XI. EN CASO DE NO SER PAGADO A SU VENCIMIENTO CAUSARÁ UN INTERÉS DEL ____ % MENSUAL.
                    </div>
                </td>
                <td style="width: 28%; vertical-align: top;">
                    <div class="center bold" style="color: #1e3a8a; font-size: 6px;">DOCUMENTO</div>
                    <div style="height: 22px;"></div>
                    <div class="sign">RECIBIÓ</div>
                    <div style="height: 16px;"></div>
                    <div class="sign">NOMBRE Y FIRMA DE RECIBIDO</div>
                </td>
            </tr>
        </table>

    </td>
    <td class="side right">{!! $vertical('CONDICIONES DEL CONTRATO DE SERVICIO QUE AMPARA ESTA GUÍA DE ENVÍO') !!}</td>
</tr>
</table>

@include('shipments.documents.partials.contrato')
</body>
</html>
