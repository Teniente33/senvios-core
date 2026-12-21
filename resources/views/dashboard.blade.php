@extends('layouts.app')

@section('title', 'Inicio · Senvios')

@section('content')

    <div class="period-bar">
        <label for="periodSelect">Periodo</label>
        <select id="periodSelect" onchange="window.location='{{ route('dashboard') }}?period='+this.value">
            @php
                $opts = ['today'=>'Hoy','yesterday'=>'Ayer','week'=>'Esta semana','7days'=>'Últimos 7 días','month'=>'Este mes','bimester'=>'Bimestre','quarter'=>'Trimestre','semester'=>'Semestre','year'=>'Este año'];
            @endphp
            @foreach($opts as $v=>$l)
                <option value="{{ $v }}" {{ ($period ?? 'month')===$v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>
    </div>

    <div class="bento">

        {{-- Hero con cotizador integrado --}}
        <div class="bento-tile bento-hero">
            <div class="hero-text">
                <span class="section-kicker">// Cotiza tu envío</span>
                <h1 class="page-title">Cotiza tu envío</h1>
                <p class="page-sub">Compara tarifas y elige tu paquetería.</p>
            </div>
            <form class="hero-quick-form" id="heroQuickForm" onsubmit="return heroSubmit(event)">
                <div class="hqf-row">
                    <input type="text" name="origin_zip" placeholder="CP origen" maxlength="10" value="62000" aria-label="CP origen">
                    <button type="button" class="hqf-swap" aria-label="Intercambiar origen y destino" onclick="swapHeroZips()"><i class="fa-solid fa-right-left"></i></button>
                    <input type="text" name="destination_zip" placeholder="CP destino" maxlength="10" value="77001" aria-label="CP destino">
                </div>
                <div class="hqf-row">
                    <input type="number" name="weight" placeholder="Peso (kg)" min="0.1" step="0.1" value="5" aria-label="Peso">
                    <button type="submit" class="dash-cta"><i class="fa-solid fa-calculator"></i> Cotizar</button>
                    <button type="button" class="dash-cta dash-cta-ghost" onclick="window.location='{{ route('quotes.create') }}'">Más opciones</button>
                </div>
            </form>
        </div>

        {{-- KPIs --}}
        <div class="bento-tile bento-stat">
            <span class="stat-icon tint-violet"><i class="fa-solid fa-cubes-stacked"></i></span>
            <small>Envíos totales</small>
            <strong>{{ $stats['shipments'] }}</strong>
        </div>
        <div class="bento-tile bento-stat">
            <span class="stat-icon tint-blue"><i class="fa-solid fa-truck-fast"></i></span>
            <small>En tránsito</small>
            <strong>{{ $stats['in_transit'] }}</strong>
        </div>
        <div class="bento-tile bento-stat">
            <span class="stat-icon tint-green"><i class="fa-solid fa-circle-check"></i></span>
            <small>Entregados</small>
            <strong>{{ $stats['delivered'] }}</strong>
        </div>
        <div class="bento-tile bento-stat">
            <span class="stat-icon tint-amber"><i class="fa-solid fa-clock"></i></span>
            <small>Pendientes</small>
            <strong>{{ $stats['pending'] }}</strong>
        </div>
        <div class="bento-tile bento-stat">
            <span class="stat-icon tint-pink"><i class="fa-solid fa-calculator"></i></span>
            <small>Cotizaciones</small>
            <strong>{{ $stats['quotes'] }}</strong>
        </div>
        <div class="bento-tile bento-stat">
            <span class="stat-icon tint-amber"><i class="fa-solid fa-triangle-exclamation"></i></span>
            <small>Incidencias abiertas</small>
            <strong>{{ $stats['incidents'] }}</strong>
        </div>
        <div class="bento-tile bento-stat">
            <span class="stat-icon tint-green"><i class="fa-solid fa-sack-dollar"></i></span>
            <small>Gasto total</small>
            <strong>${{ number_format($stats['spent'], 2) }}</strong>
        </div>
        <div class="bento-tile bento-stat">
            <span class="stat-icon tint-blue"><i class="fa-solid fa-receipt"></i></span>
            <small>Ticket promedio</small>
            <strong>${{ number_format($stats['avg'], 2) }}</strong>
        </div>
        <div class="bento-tile bento-stat">
            <span class="stat-icon tint-violet"><i class="fa-solid fa-shield-halved"></i></span>
            <small>Valor declarado</small>
            <strong>${{ number_format($stats['declared'], 2) }}</strong>
        </div>

        {{-- Accesos rápidos --}}
        <a href="{{ route('quotes.create') }}" class="bento-tile bento-action">
            <span class="bento-icon tint-violet"><i class="fa-solid fa-calculator"></i></span>
            <strong>Cotizar</strong>
            <small>Crear una nueva cotización</small>
        </a>
        <a href="{{ route('quotes.index') }}" class="bento-tile bento-action">
            <span class="bento-icon tint-blue"><i class="fa-solid fa-list"></i></span>
            <strong>Cotizaciones</strong>
            <small>Historial y generar envío</small>
        </a>
        <a href="{{ route('shipments.index') }}" class="bento-tile bento-action">
            <span class="bento-icon tint-blue"><i class="fa-solid fa-box"></i></span>
            <strong>Envíos</strong>
            <small>Ver y gestionar envíos</small>
        </a>
        <a href="{{ route('tracking.index') }}" class="bento-tile bento-action">
            <span class="bento-icon tint-green"><i class="fa-solid fa-magnifying-glass-location"></i></span>
            <strong>Rastreo</strong>
            <small>Seguir guías en tiempo real</small>
        </a>
        <a href="{{ route('wallet.index') }}" class="bento-tile bento-action">
            <span class="bento-icon tint-amber"><i class="fa-solid fa-wallet"></i></span>
            <strong>Wallet</strong>
            <small>Saldo, recargas y movimientos</small>
        </a>
        <a href="{{ route('wallet.pickups') }}" class="bento-tile bento-action">
            <span class="bento-icon tint-pink"><i class="fa-solid fa-truck-ramp-box"></i></span>
            <strong>Recolecciones</strong>
            <small>Programar recolecciones</small>
        </a>
        <a href="{{ route('wallet.extra-charges') }}" class="bento-tile bento-action">
            <span class="bento-icon tint-violet"><i class="fa-solid fa-receipt"></i></span>
            <strong>Cargos extra</strong>
            <small>Costos adicionales</small>
        </a>
        <a href="{{ route('wallet.integrations') }}" class="bento-tile bento-action">
            <span class="bento-icon tint-blue"><i class="fa-solid fa-store"></i></span>
            <strong>Integraciones</strong>
            <small>Tiendas conectadas</small>
        </a>
        <a href="{{ route('incidents.index') }}" class="bento-tile bento-action">
            <span class="bento-icon tint-amber"><i class="fa-solid fa-triangle-exclamation"></i></span>
            <strong>Incidencias</strong>
            <small>Reportar y dar seguimiento</small>
        </a>
        <a href="{{ route('wallet.reports') }}" class="bento-tile bento-action">
            <span class="bento-icon tint-green"><i class="fa-solid fa-chart-line"></i></span>
            <strong>Reportes</strong>
            <small>KPIs y descargas</small>
        </a>
        <a href="{{ route('wallet.notices') }}" class="bento-tile bento-action">
            <span class="bento-icon tint-pink"><i class="fa-solid fa-bell"></i></span>
            <strong>Avisos</strong>
            <small>Notificaciones del sistema</small>
        </a>

        {{-- Envíos recientes --}}
        <div class="bento-tile bento-wide">
            <div class="panel-head">
                <h2><i class="fa-solid fa-clock-rotate-left" style="margin-right:8px; color:var(--violet);"></i> Envíos recientes</h2>
                @if (! $recentShipments->isEmpty())
                    <a href="{{ route('shipments.index') }}" class="panel-link">Ver todos</a>
                @endif
            </div>

            @if ($recentShipments->isEmpty())
                <div class="empty-state">
                    <i class="fa-solid fa-box-open"></i>
                    <p>Aún no hay envíos. Empieza cotizando un envío.</p>
                    <a href="{{ route('quotes.create') }}" class="btn-primary">Cotizar ahora</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="recent-table">
                        <thead>
                        <tr>
                            <th>Guía</th>
                            <th>Remitente</th>
                            <th>Destinatario</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($recentShipments as $shipment)
                            <tr>
                                <td><strong>{{ $shipment->tracking_number }}</strong></td>
                                <td>{{ $shipment->sender_name }}</td>
                                <td>{{ $shipment->receiver_name }}</td>
                                <td><span class="status">{{ $shipment->status }}</span></td>
                                <td><a href="{{ route('shipments.show', $shipment) }}">Ver</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>

@endsection

@push('styles')
    <style>
        .bento {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-auto-flow: dense;
            gap: 16px;
            max-width: 1280px;
        }
        .bento-tile {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
            box-shadow: 0 2px 6px rgba(15, 23, 42, .06), 0 10px 28px rgba(15, 23, 42, .08);
        }
        .bento-tile:hover { transform: translateY(-4px); box-shadow: 0 14px 32px rgba(15, 23, 42, .10); border-color: #ddd6fe; }

        .bento-hero {
            grid-column: span 2;
            grid-row: span 2;
            background: linear-gradient(135deg, #123BFF 0%, #783BFF 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 8px;
            color: #fff;
        }
        .bento-hero .section-kicker { color: #c4b5fd; font-size: 11.5px; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; }
        .bento-hero .page-title { font-size: 34px; font-weight: 800; color: #fff; margin: 6px 0 6px; letter-spacing: -.6px; }
        .bento-hero .page-sub { color: #dbeafe; margin: 0; font-size: 15px; }
        .dash-cta {
            display: inline-flex; align-items: center; gap: 8px; align-self: flex-start;
            background: var(--btn-primary); color: #fff; text-decoration: none;
            padding: 12px 20px; border-radius: 14px; font-weight: 600; font-size: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .12);
            transition: background-color .15s ease, box-shadow .15s ease;
            margin-top: 10px;
        }
        .dash-cta:hover { background: var(--btn-primary-hover); box-shadow: 0 4px 12px rgba(30, 58, 138, .28); }

        .bento-stat {
            display: flex; flex-direction: column; gap: 6px;
        }
        .bento-stat .stat-icon {
            width: 44px; height: 44px; border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 18px; margin-bottom: 6px;
            box-shadow: 0 4px 10px rgba(15, 23, 42, .08);
        }
        .bento-stat small { font-size: 11.5px; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); font-weight: 700; }
        .bento-stat strong { font-family: "Sora", system-ui, sans-serif; font-size: 26px; color: var(--ink); line-height: 1; }

        .bento-action {
            text-decoration: none; color: var(--ink);
            display: flex; flex-direction: column; gap: 4px;
        }
        .bento-icon {
            width: 40px; height: 40px; border-radius: 12px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 16px; margin-bottom: 6px;
            box-shadow: 0 4px 10px rgba(15, 23, 42, .08);
        }
        .bento-action strong { font-size: 14.5px; font-weight: 700; }
        .bento-action small { color: var(--muted); font-size: 12px; }

        .period-bar { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
        .period-bar label { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); font-weight: 700; }
        .period-bar select { width: auto; height: 36px; border-radius: 10px; }

        .hero-text { position: relative; z-index: 2; }
        .hero-quick-form { margin-top: 14px; display: flex; flex-direction: column; gap: 10px; position: relative; z-index: 2; }
        .hqf-row { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .hero-quick-form input { flex: 1; min-width: 120px; height: 44px; background: #fff; }
        .hqf-swap { width: 40px; height: 44px; border-radius: 10px; border: 1px solid var(--border); background: #fff; cursor: pointer; flex-shrink: 0; }
        .dash-cta-ghost { background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.35); }
        .dash-cta-ghost:hover { background: rgba(255,255,255,.28); }

        .bento-wide { grid-column: span 4; }

        .tint-violet { background: rgba(124, 58, 237, 0.4); color: #7c3aed; }
        .tint-blue   { background: rgba(37, 99, 235, 0.4); color: #2563eb; }
        .tint-green  { background: rgba(5, 150, 105, 0.4); color: #059669; }
        .tint-amber  { background: rgba(217, 119, 6, 0.4); color: #d97706; }
        .tint-pink   { background: rgba(219, 39, 119, 0.4); color: #db2777; }

        .panel-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .panel-head h2 { margin: 0; font-size: 18px; font-weight: 700; color: var(--ink); }
        .panel-link { font-size: 13px; font-weight: 600; text-decoration: none; color: var(--violet); }

        .empty-state { text-align: center; padding: 34px 16px; color: var(--muted); }
        .empty-state i { font-size: 30px; color: #7c3aed; margin-bottom: 10px; }
        .empty-state p { margin: 0 0 14px; }
        .empty-state .btn-primary { display: inline-block; text-decoration: none; padding: 10px 18px; border-radius: 12px; font-weight: 600; }

        .recent-table { width: 100%; border-collapse: collapse; }
        .recent-table th { text-align: left; font-size: 11.5px; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); padding: 10px 8px; }
        .recent-table td { padding: 13px 8px; border-top: 1px solid #eef2ff; font-size: 14px; }
        .status { padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #ede9fe; color: #6d28d9; }

        @media (max-width: 1024px) {
            .bento { grid-template-columns: repeat(3, 1fr); }
            .bento-hero { grid-column: span 3; grid-row: span 1; }
            .bento-wide { grid-column: span 3; }
        }
        @media (max-width: 768px) {
            .bento { grid-template-columns: repeat(2, 1fr); }
            .bento-hero { grid-column: span 2; }
            .bento-wide { grid-column: span 2; }
            .bento-hero .page-title { font-size: 26px; }
        }
        @media (max-width: 480px) {
            .bento { grid-template-columns: 1fr; }
            .bento-hero, .bento-wide { grid-column: span 1; }
        }

        /* PWA / móvil: áreas táctiles y modo standalone */
        .bento-tile, .bento-action { -webkit-tap-highlight-color: transparent; }
        .bento-action:active, .bento-tile:active { transform: scale(.98); }
        .bento-action { min-height: 88px; justify-content: center; }
        .bento { padding-bottom: calc(16px + env(safe-area-inset-bottom, 0px)); }
        @media (display-mode: standalone) {
            .bento { padding-top: env(safe-area-inset-top, 0px); }
        }
    </style>
@endpush

@push('scripts')
<script>
function heroSubmit(e) {
    e.preventDefault();
    var f = document.getElementById('heroQuickForm');
    var o = f.origin_zip.value.trim();
    var d = f.destination_zip.value.trim();
    var w = f.weight.value.trim();
    window.location = '{{ route('quotes.create') }}' + '?origin_zip=' + encodeURIComponent(o) + '&destination_zip=' + encodeURIComponent(d) + '&weight=' + encodeURIComponent(w);
    return false;
}
function swapHeroZips() {
    var f = document.getElementById('heroQuickForm');
    var t = f.origin_zip.value; f.origin_zip.value = f.destination_zip.value; f.destination_zip.value = t;
}
</script>
@endpush