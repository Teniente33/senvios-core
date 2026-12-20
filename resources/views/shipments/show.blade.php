@extends('layouts.app')

@section('content')

    <div class="detail-page">

        <a href="{{ route('shipments.index') }}" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Volver a envíos
        </a>

        <div class="head-row">
            <div>
                <span class="section-kicker">// SHIPMENT DETAIL</span>
                <h1 class="page-title">Envío {{ $shipment->tracking_number }}</h1>
            </div>
            <span class="status {{ $shipment->status }}">{{ $shipment->status }}</span>
        </div>

        <div class="cards-grid">

            <div class="info-card">
                <h3>Guía</h3>
                <p class="big-code">{{ $shipment->tracking_number }}</p>
                <p class="muted">Creado: {{ $shipment->created_at?->format('d/m/Y H:i') }}</p>
                <a href="{{ route('tracking.index', ['q' => $shipment->tracking_number]) }}" class="btn-secondary">
                    <i class="fa-solid fa-magnifying-glass-location"></i> Rastrear
                </a>
            </div>

            <div class="info-card">
                <h3>Servicio</h3>
                <p><strong>{{ $shipment->service_name ?? 'Sin servicio seleccionado' }}</strong></p>
                @if ($shipment->service_price !== null)
                    <p class="big-code">${{ number_format((float) $shipment->service_price, 2) }} MXN</p>
                @endif
            </div>

            <div class="info-card">
                <h3>Remitente</h3>
                <p><strong>{{ $shipment->sender_name ?? '—' }}</strong></p>
                <p class="muted">{{ $shipment->sender_company }}</p>
                <p class="muted">{{ $shipment->sender_address }} {{ $shipment->sender_city }} {{ $shipment->sender_state }} {{ $shipment->sender_postal_code }}</p>
                <p class="muted">{{ $shipment->sender_phone }} {{ $shipment->sender_email }}</p>
            </div>

            <div class="info-card">
                <h3>Destinatario</h3>
                <p><strong>{{ $shipment->receiver_name ?? '—' }}</strong></p>
                <p class="muted">{{ $shipment->receiver_company }}</p>
                <p class="muted">{{ $shipment->receiver_address }} {{ $shipment->receiver_city }} {{ $shipment->receiver_state }} {{ $shipment->receiver_postal_code }}</p>
                <p class="muted">{{ $shipment->receiver_phone }} {{ $shipment->receiver_email }}</p>
                <p class="muted">Entrega: {{ ($shipment->receiver_delivery_type ?? 'domicilio') === 'sucursal' ? 'Sucursal (Ocurre)' : 'Domicilio' }}</p>
            </div>

            <div class="info-card">
                <h3>Paquete</h3>
                <p class="muted">Tipo: {{ $shipment->package_type ?? '—' }}@if ($shipment->only_documents) · Solo documentos @endif </p>
                <p class="muted">Peso: {{ $shipment->weight }} kg</p>
                <p class="muted">Medidas: {{ $shipment->length ?? '—' }} × {{ $shipment->width ?? '—' }} × {{ $shipment->height ?? '—' }} cm</p>
                @if ($shipment->package_content)
                    <p class="muted">Descripción: {{ $shipment->package_content }}</p>
                @endif
                @if ($shipment->carta_porte_clave)
                    <p class="muted">Carta Porte: {{ $shipment->carta_porte_clave }}</p>
                @endif
                @if ($shipment->hs_code)
                    <p class="muted">Código HS: {{ $shipment->hs_code }}</p>
                @endif
                <p class="muted">Valor declarado: ${{ number_format((float) ($shipment->declared_value ?? 0), 2) }}</p>
            </div>

        </div>

        <div class="doc-actions" style="margin: 18px 0; display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="{{ route('shipments.commercial-invoice', $shipment) }}" class="btn-secondary" target="_blank">
                <i class="fa-solid fa-file-invoice"></i> Factura comercial (PDF)
            </a>
            <a href="{{ route('shipments.carta-porte', $shipment) }}" class="btn-secondary" target="_blank">
                <i class="fa-solid fa-truck"></i> Carta porte (PDF)
            </a>
        </div>

        <div class="timeline-card">
            <h3>Historial</h3>
            @forelse ($shipment->events as $event)
                <div class="timeline-item">
                    <div class="dot"></div>
                    <div>
                        <strong>{{ ucfirst(str_replace('_', ' ', $event->status)) }}</strong>
                        <p>{{ $event->description }}</p>
                        <small>{{ $event->event_date?->format('d/m/Y H:i') }} @if ($event->location) · {{ $event->location }} @endif</small>
                    </div>
                </div>
            @empty
                <p class="muted">Sin eventos registrados.</p>
            @endforelse
        </div>

    </div>

@endsection

@push('styles')
    <style>
        .detail-page { max-width: 1200px; }
        .back-link { color: #64748b; text-decoration: none; font-weight: 600; }
        .head-row { display: flex; justify-content: space-between; align-items: flex-end; margin: 14px 0 20px; gap: 12px; flex-wrap: wrap; }
        .page-title { font-size: 38px; font-weight: 900; color: #1e1b4b; margin: 6px 0 0; }
        .section-kicker { color: #7c3aed; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; }
        .status { padding: 8px 16px; border-radius: 999px; font-size: 13px; font-weight: 800; background: #f5f3ff; color: #6d28d9; }
        .cards-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
        .info-card, .timeline-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 22px; }
        .info-card h3, .timeline-card h3 { margin: 0 0 12px; color: #1e1b4b; font-size: 18px; }
        .info-card p { margin: 4px 0; }
        .muted { color: #64748b; font-size: 14px; }
        .big-code { font-size: 22px; font-weight: 800; color: #1e1b4b; font-family: monospace; letter-spacing: 1px; }
        .btn-secondary { display: inline-block; margin-top: 12px; background: #f5f3ff; border: 1px solid #ddd6fe; color: #1e1b4b; padding: 10px 16px; border-radius: 12px; text-decoration: none; font-weight: 700; }
        .timeline-card { margin-top: 18px; }
        .timeline-item { display: flex; gap: 14px; padding: 12px 0; border-top: 1px solid #eef2ff; }
        .timeline-item .dot { width: 12px; height: 12px; border-radius: 50%; background: #7c3aed; margin-top: 5px; flex-shrink: 0; }
        .timeline-item p { margin: 4px 0; color: #1e1b4b; }
        .timeline-item small { color: #64748b; }
        @media (max-width: 768px) { .cards-grid { grid-template-columns: 1fr; } .page-title { font-size: 28px; } }
    </style>
@endpush
