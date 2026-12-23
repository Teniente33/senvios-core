@extends('layouts.app')

@section('content')

    @php
        use App\Support\LogisticsStatus;
        $norm = LogisticsStatus::normalize($shipment->status);
        $stageIndex = ['created'=>0,'pickup_scheduled'=>1,'picked_up'=>1,'in_transit'=>2,'out_for_delivery'=>3,'delivered'=>4];
        $cur = $stageIndex[$norm] ?? -1;
        $alt = LogisticsStatus::isAlternative($norm);
    @endphp

    <div class="detail-page">

        <a href="{{ route('shipments.index') }}" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Volver a envíos
        </a>

        <div class="page-head">
            <div>
                <div class="ph-crumb">Envíos / {{ $shipment->tracking_number }}</div>
                <h1 class="ph-title">Envío {{ $shipment->tracking_number }}</h1>
                <p class="ph-sub">{{ $shipment->service_name ?? 'Sin servicio seleccionado' }} · Creado {{ $shipment->created_at?->format('d/m/Y H:i') }}</p>
            </div>
            <div class="ph-actions">
                <span class="status-badge {{ $norm }}">{{ LogisticsStatus::label($shipment->status) }}</span>
                <a href="{{ route('tracking.index', ['q' => $shipment->tracking_number]) }}" class="ph-btn">
                    <i class="fa-solid fa-magnifying-glass-location"></i> Rastrear
                </a>
            </div>
        </div>

        <div class="progress-wrap">
            <div class="progress-steps">
                @foreach (['Guía generada','Recolección','En tránsito','En reparto','Entregado'] as $i => $label)
                    @php
                        $cls = '';
                        if (!$alt) {
                            if ($i < $cur) $cls = 'done';
                            elseif ($i === $cur) $cls = 'current';
                        }
                    @endphp
                    <div class="step {{ $cls }}">
                        <div class="dot"><i class="fa-solid {{ $i < $cur ? 'fa-check' : 'fa-circle' }}"></i></div>
                        <div class="label">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
            @if ($alt)
                <div class="warn-box">Estado alternativo: {{ LogisticsStatus::label($shipment->status) }}.</div>
            @endif
        </div>

        <div class="two-cols">
            <div class="col-main">

                <div class="card">
                    <h3>Historial de eventos</h3>
                    @php $events = $shipment->events; @endphp
                    @if ($events->isEmpty())
                        @if ($norm === 'delivered')
                            <div class="warn-box">El envío figura como entregado, pero no hay eventos registrados. Historial no disponible.</div>
                        @else
                            <p class="muted">Sin eventos registrados.</p>
                        @endif
                    @else
                        @php
                            $groups = [];
                            foreach ($events as $e) {
                                $d = $e->event_date?->format('d/m/Y') ?? 'Sin fecha';
                                $groups[$d][] = $e;
                            }
                        @endphp
                        @foreach ($groups as $date => $items)
                            <div class="timeline-group">
                                <h4>{{ $date }}</h4>
                                @foreach ($items as $idx => $event)
                                    <div class="event {{ $idx === 0 && $loop->parent->first ? 'latest' : '' }}">
                                        <div class="dot"></div>
                                        <div>
                                            <strong>{{ LogisticsStatus::label($event->normalized_status ?: $event->status) }}</strong>
                                            <p>{{ $event->description ?: $event->original_description }}</p>
                                            <small>
                                                {{ $event->event_date?->format('H:i') }}
                                                @php $loc = collect([$event->city ?: $event->location, $event->province, $event->country])->filter()->implode(', '); @endphp
                                                @if ($loc) · {{ $loc }} @endif
                                            </small>
                                            @if ($event->logistics_center)
                                                <div class="meta">Centro: {{ $event->logistics_center }}</div>
                                            @endif
                                            @if ($event->source)
                                                <div class="meta">Fuente: {{ $event->source }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    @endif
                </div>

                @if ($shipment->incidents->count())
                    <div class="card">
                        <h3>Incidencias</h3>
                        @foreach ($shipment->incidents as $inc)
                            <div class="incident-row">
                                <i class="fa-solid fa-triangle-exclamation" style="color:#e11d48;"></i>
                                <div>
                                    <strong>{{ $inc->type ?? 'Incidencia' }}</strong>
                                    <p class="muted">{{ $inc->description ?? '' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="card">
                    <h3>Remitente</h3>
                    <p><strong>{{ $shipment->sender_name ?? '—' }}</strong></p>
                    @if ($shipment->sender_company) <p class="muted">{{ $shipment->sender_company }}</p> @endif
                    <p class="muted">{{ $shipment->sender_address }} {{ $shipment->sender_colony }} {{ $shipment->sender_city }} {{ $shipment->sender_state }} {{ $shipment->sender_postal_code }}</p>
                    @if ($shipment->sender_phone || $shipment->sender_email)
                        <p class="muted">{{ $shipment->sender_phone }} {{ $shipment->sender_email }}</p>
                    @endif
                </div>

                <div class="card">
                    <h3>Destinatario</h3>
                    <p><strong>{{ $shipment->receiver_name ?? '—' }}</strong></p>
                    @if ($shipment->receiver_company) <p class="muted">{{ $shipment->receiver_company }}</p> @endif
                    <p class="muted">{{ $shipment->receiver_address }} {{ $shipment->receiver_colony }} {{ $shipment->receiver_city }} {{ $shipment->receiver_state }} {{ $shipment->receiver_postal_code }}</p>
                    @if ($shipment->receiver_phone || $shipment->receiver_email)
                        <p class="muted">{{ $shipment->receiver_phone }} {{ $shipment->receiver_email }}</p>
                    @endif
                    <p class="muted">Entrega: {{ ($shipment->receiver_delivery_type ?? 'domicilio') === 'sucursal' ? 'Sucursal (Ocurre)' : 'Domicilio' }}</p>
                </div>

                <div class="card">
                    <h3>Paquete</h3>
                    <p class="muted">Tipo: {{ $shipment->package_type ?? '—' }}@if ($shipment->only_documents) · Solo documentos @endif</p>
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

            <div class="col-side">

                <div class="card">
                    <h3>Resumen del servicio</h3>
                    <p><strong>{{ $shipment->service_name ?? 'Sin servicio' }}</strong></p>
                    @if ($shipment->service_price !== null)
                        <p class="big-code">${{ number_format((float) $shipment->service_price, 2) }} MXN</p>
                    @endif
                    <p class="muted">Guía: {{ $shipment->tracking_number }}</p>
                    <p class="muted">Creado: {{ $shipment->created_at?->format('d/m/Y H:i') }}</p>
                    @if ($shipment->last_synced_at)
                        <p class="muted">Última sync: {{ $shipment->last_synced_at?->format('d/m/Y H:i') }}</p>
                    @endif
                </div>

                <div class="card">
                    <h3>Peso y dimensiones</h3>
                    <p class="muted">Peso físico: {{ $shipment->weight }} kg</p>
                    <p class="muted">Medidas: {{ $shipment->length ?? '—' }} × {{ $shipment->width ?? '—' }} × {{ $shipment->height ?? '—' }} cm</p>
                    <p class="muted">Valor declarado: ${{ number_format((float) ($shipment->declared_value ?? 0), 2) }}</p>
                </div>

                <div class="card">
                    <h3>Documentos</h3>
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        <a href="{{ route('shipments.commercial-invoice', $shipment) }}" class="btn-secondary" target="_blank">
                            <i class="fa-solid fa-file-invoice"></i> Factura comercial (PDF)
                        </a>
                        @if ($shipment->requiresCartaPorte())
                            <a href="{{ route('shipments.guia', $shipment) }}" class="btn-secondary" target="_blank">
                                <i class="fa-solid fa-barcode"></i> Guía de envío (PDF)
                            </a>
                            <a href="{{ route('shipments.carta-porte', $shipment) }}" class="btn-secondary" target="_blank">
                                <i class="fa-solid fa-truck"></i> Carta porte (PDF)
                            </a>
                        @endif
                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection

@push('styles')
    <style>
        .detail-page { max-width: 1200px; }
        .back-link { color: #64748b; text-decoration: none; font-weight: 600; }
        .breadcrumb { color: #94a3b8; font-size: 13px; margin-bottom: 4px; }
        .head-row { display: flex; justify-content: space-between; align-items: flex-end; margin: 14px 0 20px; gap: 12px; flex-wrap: wrap; }
        .page-title { font-size: 32px; font-weight: 900; color: #1e3a8a; margin: 6px 0 0; }
        .muted { color: #64748b; font-size: 14px; }
        .status-badge { display: inline-block; padding: 6px 14px; border-radius: 999px; font-weight: 800; font-size: 13px; }
        .status-badge.created, .status-badge.pending { background: #fff7ed; color: #ea580c; }
        .status-badge.pickup_scheduled, .status-badge.picked_up { background: #f5f3ff; color: #7c3aed; }
        .status-badge.in_transit { background: #eff6ff; color: #2563eb; }
        .status-badge.out_for_delivery { background: #ecfeff; color: #0891b2; }
        .status-badge.delivered { background: #ecfdf5; color: #059669; }
        .status-badge.exception, .status-badge.delivery_failed { background: #fff1f2; color: #e11d48; }
        .status-badge.returned, .status-badge.cancelled { background: #f1f5f9; color: #475569; }
        .status-badge.unknown { background: #f1f5f9; color: #64748b; }
        .progress-wrap { margin: 14px 0 22px; }
        .progress-steps { display: flex; justify-content: space-between; gap: 8px; position: relative; }
        .progress-steps::before { content: ''; position: absolute; top: 18px; left: 0; right: 0; height: 4px; background: #e2e8f0; z-index: 0; }
        .step { position: relative; z-index: 1; text-align: center; flex: 1; }
        .step .dot { width: 36px; height: 36px; border-radius: 50%; background: #e2e8f0; color: #94a3b8; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px; font-size: 14px; border: 3px solid #fff; }
        .step.done .dot { background: #059669; color: #fff; }
        .step.current .dot { background: #1e3a8a; color: #fff; box-shadow: 0 0 0 4px rgba(30,58,138,.15); }
        .step .label { font-size: 11px; color: #64748b; font-weight: 600; }
        .step.current .label { color: #1e3a8a; }
        .step.done .label { color: #059669; }
        .warn-box { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; border-radius: 12px; padding: 10px 14px; margin-top: 10px; }
        .two-cols { display: grid; grid-template-columns: 2fr 1fr; gap: 18px; }
        .col-main, .col-side { display: flex; flex-direction: column; gap: 16px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 20px; }
        .card h3 { margin: 0 0 12px; color: #1e3a8a; font-size: 17px; }
        .card p { margin: 4px 0; }
        .big-code { font-size: 22px; font-weight: 800; color: #1e3a8a; font-family: monospace; letter-spacing: 1px; }
        .btn-secondary { display: inline-block; background: #f1f5f9; border: 1px solid #e2e8f0; color: #1e293b; padding: 8px 14px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 13px; }
        .timeline-group { margin-top: 10px; }
        .timeline-group h4 { margin: 10px 0 6px; color: #1e3a8a; font-size: 14px; }
        .event { display: flex; gap: 12px; padding: 10px 0; border-top: 1px solid #eef2ff; }
        .event:first-child { border-top: none; }
        .event .dot { width: 10px; height: 10px; border-radius: 50%; background: #1e3a8a; margin-top: 6px; flex-shrink: 0; }
        .event.latest .dot { background: #059669; box-shadow: 0 0 0 4px rgba(5,150,105,.15); }
        .event p { margin: 4px 0; color: #1e293b; }
        .event small { color: #64748b; }
        .meta { color: #94a3b8; font-size: 12px; }
        .incident-row { display: flex; gap: 10px; padding: 8px 0; }
        @media (max-width: 900px) { .two-cols { grid-template-columns: 1fr; } }
        @media (max-width: 600px) { .page-title { font-size: 26px; } .progress-steps { flex-wrap: wrap; } }
    </style>
@endpush