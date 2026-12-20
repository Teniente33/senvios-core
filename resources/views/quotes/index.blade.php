@extends('layouts.app')

@section('title', 'Cotizaciones · Senvios')

@section('content')
<div class="wallet-page" style="max-width:1280px;margin:0 auto;">
    <div class="wallet-hero">
        <h1 class="page-title">Cotizaciones</h1>
        <p class="page-sub">Historial de cotizaciones guardadas para retomarlas y generar envíos.</p>
        <a href="{{ route('quotes.create') }}" class="dash-cta"><i class="fa-solid fa-plus"></i> Cotizar</a>
    </div>

    {{-- KPIs --}}
    <div class="magnet-grid" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
        <div class="magnet-card" style="cursor:default;">
            <span class="magnet-icon" style="background:#f5f3ff;color:#7c3aed;"><i class="fa-solid fa-calculator"></i></span>
            <strong>{{ $stats['quotes'] }}</strong>
            <small>Cotizaciones</small>
        </div>
        <div class="magnet-card" style="cursor:default;">
            <span class="magnet-icon" style="background:#eff6ff;color:#2563eb;"><i class="fa-solid fa-box"></i></span>
            <strong>{{ $stats['shipments'] }}</strong>
            <small>Envíos generados</small>
        </div>
        <div class="magnet-card" style="cursor:default;">
            <span class="magnet-icon" style="background:#ecfdf5;color:#059669;"><i class="fa-solid fa-check"></i></span>
            <strong>{{ $stats['conversions'] }}</strong>
            <small>Conversiones</small>
        </div>
        <div class="magnet-card" style="cursor:default;">
            <span class="magnet-icon" style="background:#fff7ed;color:#ea580c;"><i class="fa-solid fa-percent"></i></span>
            <strong>{{ $stats['rate'] }}%</strong>
            <small>Tasa de conversión</small>
        </div>
    </div>

    @include('partials.table-styles')

    {{-- Toolbar / filtros --}}
    <form method="GET" action="{{ route('quotes.index') }}" class="table-toolbar">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por folio..." class="search-input">
        <div class="table-filters">
            <select name="carrier">
                <option value="">Paquetería</option>
                @foreach ($carriers as $c)
                    <option value="{{ $c }}" @selected(request('carrier') === $c)>{{ $c }}</option>
                @endforeach
            </select>
            <select name="status">
                <option value="">Estado</option>
                @foreach (['calculated','converted','expired'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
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
        <a href="{{ route('quotes.index') }}" class="btn-compact"><i class="fa-solid fa-xmark"></i> Limpiar</a>
        <a href="{{ route('quotes.export', request()->query()) }}" class="btn-compact"><i class="fa-solid fa-download"></i> CSV</a>
    </form>

    <div class="table-card">
        @if ($quotes->isEmpty())
            <div class="empty-state-pro">
                <i class="fa-solid fa-calculator"></i>
                <h3>No hay cotizaciones</h3>
                <p>Aún no tienes cotizaciones guardadas. Cotiza un envío para comenzar.</p>
                <a href="{{ route('quotes.create') }}" class="btn-compact primary" style="margin-top:12px;">Cotizar ahora</a>
            </div>
        @else
            <table class="senvios-table">
                <thead>
                    <tr>
                        <th><a href="{{ request()->fullUrlWithQuery(['sort'=>'quote_number','dir'=> request('dir')==='asc'?'desc':'asc']) }}">Folio</a></th>
                        <th><a href="{{ request()->fullUrlWithQuery(['sort'=>'created_at','dir'=> request('dir')==='asc'?'desc':'asc']) }}">Fecha y hora</a></th>
                        <th>Usuario</th>
                        <th>Origen</th>
                        <th>Destino</th>
                        <th>Peso</th>
                        <th><a href="{{ request()->fullUrlWithQuery(['sort'=>'carrier','dir'=> request('dir')==='asc'?'desc':'asc']) }}">Paquetería</a></th>
                        <th class="amount"><a href="{{ request()->fullUrlWithQuery(['sort'=>'total','dir'=> request('dir')==='asc'?'desc':'asc']) }}">Total</a></th>
                        <th><a href="{{ request()->fullUrlWithQuery(['sort'=>'status','dir'=> request('dir')==='asc'?'desc':'asc']) }}">Estado</a></th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($quotes as $quote)
                        <tr>
                            <td><strong>{{ $quote->quote_number }}</strong></td>
                            <td>
                                {{ $quote->created_at?->format('d/m/Y') }}<br>
                                <small style="color:#64748b;">{{ $quote->created_at?->format('H:i') }}</small>
                            </td>
                            <td>{{ $quote->user?->name ?? '—' }}</td>
                            <td>{{ $quote->origin_postal_code }}</td>
                            <td>{{ $quote->destination_postal_code }}</td>
                            <td>{{ $quote->weight }} kg</td>
                            <td>{{ $quote->carrier }}</td>
                            <td class="amount">${{ number_format((float)$quote->total, 2) }} <small>MXN</small></td>
                            <td><span class="status {{ $quote->status }}">{{ $quote->status }}</span></td>
                            <td class="actions">
                                <a href="{{ route('shipments.create', ['quote' => $quote->quote_number]) }}" class="btn-compact primary">Generar envío</a>
                                <div class="ctx-menu">
                                    <button type="button" class="ctx-trigger" onclick="toggleCtx(this)"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                                    <div class="ctx-dropdown">
                                        <a href="{{ route('shipments.create', ['quote' => $quote->quote_number]) }}">Ver detalles</a>
                                        @if ($quote->status === 'converted')
                                            <a href="{{ route('shipments.index') }}">Consultar guía</a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Mobile cards --}}
            <div class="mobile-cards">
                @foreach ($quotes as $quote)
                    <div class="mobile-card">
                        <div class="mc-row"><span class="mc-label">Folio</span><span><strong>{{ $quote->quote_number }}</strong></span></div>
                        <div class="mc-row"><span class="mc-label">Fecha</span><span>{{ $quote->created_at?->format('d/m/Y H:i') }}</span></div>
                        <div class="mc-row"><span class="mc-label">Usuario</span><span>{{ $quote->user?->name ?? '—' }}</span></div>
                        <div class="mc-row"><span class="mc-label">Origen</span><span>{{ $quote->origin_postal_code }}</span></div>
                        <div class="mc-row"><span class="mc-label">Destino</span><span>{{ $quote->destination_postal_code }}</span></div>
                        <div class="mc-row"><span class="mc-label">Peso</span><span>{{ $quote->weight }} kg</span></div>
                        <div class="mc-row"><span class="mc-label">Paquetería</span><span>{{ $quote->carrier }}</span></div>
                        <div class="mc-row"><span class="mc-label">Total</span><span>${{ number_format((float)$quote->total,2) }} MXN</span></div>
                        <div class="mc-row"><span class="mc-label">Estado</span><span class="status {{ $quote->status }}">{{ $quote->status }}</span></div>
                        <div style="margin-top:10px;">
                            <a href="{{ route('shipments.create', ['quote' => $quote->quote_number]) }}" class="btn-compact primary">Generar envío</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination-bar">
                <div>Mostrando {{ $quotes->firstItem() }}–{{ $quotes->lastItem() }} de {{ $quotes->total() }}</div>
                <div>{{ $quotes->links() }}</div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    .magnet-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }
    .magnet-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 18px; color: #1e1b4b; display: flex; flex-direction: column; gap: 6px; transition: transform .18s cubic-bezier(.2,.8,.2,1), box-shadow .18s ease, border-color .18s ease; box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 6px 18px rgba(15,23,42,.04); }
    .magnet-card:hover { transform: translateY(-6px) scale(1.03); box-shadow: 0 18px 40px rgba(15,23,42,.12); border-color: #ddd6fe; }
    .magnet-icon { width: 44px; height: 44px; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 4px; box-shadow: 0 4px 10px rgba(15,23,42,.08); }
    .magnet-card strong { font-size: 22px; font-weight: 800; }
    .magnet-card small { color: #64748b; font-size: 12.5px; text-transform: uppercase; font-weight: 700; }
    .status { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f5f3ff; color: #6d28d9; }
    .status.converted { background: #ecfdf5; color: #059669; }
    .status.expired { background: #fff1f2; color: #9f1239; }
    @media (max-width: 1024px) { .magnet-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) { .magnet-grid { grid-template-columns: 1fr; } }
</style>
@endpush