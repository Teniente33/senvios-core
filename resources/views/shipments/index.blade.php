@extends('layouts.app')

@section('content')

    @include('partials.table-styles')

    <div class="shipments-page">

        <div class="head-row">
            <div>
                <h1 class="page-title">Envíos</h1>
            </div>
            <a href="{{ route('shipments.create') }}" class="btn-primary">
                <i class="fa-solid fa-plus"></i> Crear envío
            </a>
        </div>

        <div class="kpi-row">
            <div class="kpi-card"><div class="kpi-label">Total</div><div class="kpi-value">{{ $kpis['total'] }}</div></div>
            <div class="kpi-card"><div class="kpi-label">Guías generadas</div><div class="kpi-value">{{ $kpis['guides'] }}</div></div>
            <div class="kpi-card"><div class="kpi-label">Pend. recolección</div><div class="kpi-value">{{ $kpis['pending_pickup'] }}</div></div>
            <div class="kpi-card"><div class="kpi-label">En tránsito</div><div class="kpi-value">{{ $kpis['in_transit'] }}</div></div>
            <div class="kpi-card"><div class="kpi-label">En reparto</div><div class="kpi-value">{{ $kpis['out_for_delivery'] }}</div></div>
            <div class="kpi-card"><div class="kpi-label">Entregados</div><div class="kpi-value">{{ $kpis['delivered'] }}</div></div>
            <div class="kpi-card"><div class="kpi-label">Incidencias</div><div class="kpi-value">{{ $kpis['incidents'] }}</div></div>
        </div>

        <form method="GET" action="{{ route('shipments.index') }}" class="table-toolbar">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por guía, remitente o destinatario..." class="search-input">
            <div class="table-filters">
                <select name="carrier">
                    <option value="">Paquetería</option>
                    @foreach ($carriers as $c)
                        <option value="{{ $c }}" @selected(request('carrier') === $c)>{{ $c }}</option>
                    @endforeach
                </select>
                <select name="status">
                    <option value="">Estado</option>
                    @foreach (['pending','in_transit','delivered'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                    @endforeach
                </select>
                @include('partials.date-range-filter')
                <input type="date" name="date_from" value="{{ request('date_from') }}" title="Desde">
                <input type="date" name="date_to" value="{{ request('date_to') }}" title="Hasta">
                <select name="per_page">
                    @foreach ([10,25,50,100] as $pp)
                        <option value="{{ $pp }}" @selected((int)request('per_page',10) === $pp)>{{ $pp }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-compact primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
            <a href="{{ route('shipments.index') }}" class="btn-compact"><i class="fa-solid fa-xmark"></i> Limpiar</a>
            <a href="{{ route('shipments.export', request()->query()) }}" class="btn-compact"><i class="fa-solid fa-download"></i> CSV</a>
        </form>

        @if ($shipments->isEmpty())
            <div class="table-card">
                <div class="empty-state-pro">
                    <i class="fa-solid fa-box"></i>
                    <h3>No hay envíos registrados</h3>
                    <p>Aún no tienes envíos. Cotiza un envío para empezar.</p>
                    <a href="{{ route('quotes.create') }}" class="btn-compact primary" style="margin-top:12px;">Cotizar ahora</a>
                </div>
            </div>
        @else
            <div class="table-card">
                <table class="senvios-table">
                    <thead>
                        <tr>
                            <th><a href="{{ request()->fullUrlWithQuery(['sort'=>'tracking_number','dir'=> request('dir')==='asc'?'desc':'asc']) }}">Guía</a></th>
                            <th>Remitente</th>
                            <th>Destinatario</th>
                            <th>Servicio</th>
                            <th class="amount"><a href="{{ request()->fullUrlWithQuery(['sort'=>'service_price','dir'=> request('dir')==='asc'?'desc':'asc']) }}">Precio</a></th>
                            <th><a href="{{ request()->fullUrlWithQuery(['sort'=>'status','dir'=> request('dir')==='asc'?'desc':'asc']) }}">Estado</a></th>
                            <th><a href="{{ request()->fullUrlWithQuery(['sort'=>'created_at','dir'=> request('dir')==='asc'?'desc':'asc']) }}">Fecha</a></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($shipments as $shipment)
                            <tr>
                                <td><strong>{{ $shipment->tracking_number }}</strong></td>
                                <td>{{ $shipment->sender_name }}</td>
                                <td>{{ $shipment->receiver_name }}</td>
                                <td>{{ $shipment->service_name ?? '—' }}</td>
                                <td class="amount">
                                    @if ($shipment->service_price !== null)
                                        ${{ number_format((float) $shipment->service_price, 2) }} MXN
                                    @else
                                        —
                                    @endif
                                </td>
                                <td><span class="status {{ $shipment->status }}">{{ \App\Support\LogisticsStatus::label($shipment->status) }}</span></td>
                                <td>{{ $shipment->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="actions">
                                    <a href="{{ route('shipments.show', $shipment) }}" class="btn-compact">Ver</a>
                                    <div class="ctx-menu">
                                        <button type="button" class="ctx-trigger" onclick="toggleCtx(this)"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                                        <div class="ctx-dropdown">
                                            <a href="{{ route('shipments.show', $shipment) }}">Ver detalles</a>
                                            <a href="{{ route('shipments.show', $shipment) }}">Consultar guía</a>
                                            <a href="{{ route('shipments.commercial-invoice', $shipment) }}">Descargar comprobante</a>
                                            <a href="{{ route('incidents.index') }}">Consultar incidencias</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mobile-cards">
                    @foreach ($shipments as $shipment)
                        <div class="mobile-card">
                            <div class="mc-row"><span class="mc-label">Guía</span><span><strong>{{ $shipment->tracking_number }}</strong></span></div>
                            <div class="mc-row"><span class="mc-label">Remitente</span><span>{{ $shipment->sender_name }}</span></div>
                            <div class="mc-row"><span class="mc-label">Destinatario</span><span>{{ $shipment->receiver_name }}</span></div>
                            <div class="mc-row"><span class="mc-label">Servicio</span><span>{{ $shipment->service_name ?? '—' }}</span></div>
                            <div class="mc-row"><span class="mc-label">Precio</span><span>@if($shipment->service_price !== null) ${{ number_format((float)$shipment->service_price,2) }} MXN @endif</span></div>
                            <div class="mc-row"><span class="mc-label">Estado</span><span class="status {{ $shipment->status }}">{{ \App\Support\LogisticsStatus::label($shipment->status) }}</span></div>
                            <div class="mc-row"><span class="mc-label">Fecha</span><span>{{ $shipment->created_at?->format('d/m/Y H:i') }}</span></div>
                            <div style="margin-top:10px;">
                                <a href="{{ route('shipments.show', $shipment) }}" class="btn-compact">Ver</a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pagination-bar">
                    <div>Mostrando {{ $shipments->firstItem() }}–{{ $shipments->lastItem() }} de {{ $shipments->total() }}</div>
                    <div>{{ $shipments->links() }}</div>
                </div>
            </div>
        @endif
    </div>

@endsection

@push('styles')
    <style>
        .shipments-page { max-width: 1280px; }
        .head-row { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 20px; }
        .page-title { font-size: 44px; font-weight: 900; color: #1e1b4b; margin: 6px 0 0; }
        .section-kicker { color: #7c3aed; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; }
        .btn-primary { background: #1e1b4b; color: #fff; text-decoration: none; padding: 12px 20px; border-radius: 14px; font-weight: 700; }
        .empty-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 40px; text-align: center; color: #64748b; }
        .empty-box a { color: #1e1b4b; font-weight: 700; }
        .status { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f5f3ff; color: #6d28d9; }
        .status.in_transit { background: #eff6ff; color: #2563eb; }
        .status.delivered { background: #ecfdf5; color: #059669; }
        .status.pending { background: #fff7ed; color: #ea580c; }
        .kpi-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 12px; margin-bottom: 18px; }
        .kpi-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px; }
        .kpi-label { font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: .5px; }
        .kpi-value { font-size: 22px; font-weight: 900; color: #1e3a8a; margin-top: 4px; }
    </style>
@endpush