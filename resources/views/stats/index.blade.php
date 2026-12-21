@extends('layouts.app')

@section('title', 'Estadísticas · Senvios')
@section('topbar_title', 'Estadísticas')

@section('content')

    <div class="stats-page">
        <div class="page-head">
            <div>
                <h1 class="ph-title">Estadísticas</h1>
                <p class="ph-sub">Indicadores generales de tu operación de envíos.</p>
            </div>
            <div class="ph-actions">
                <a href="{{ route('wallet.reports') }}" class="ph-btn">
                    <i class="fa-solid fa-chart-line" aria-hidden="true"></i> Ver reportes
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-tile">
                <span class="st-icon st-blue"><i class="fa-solid fa-cubes-stacked" aria-hidden="true"></i></span>
                <small>Envíos totales</small>
                <strong>{{ number_format($stats['shipments']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-amber"><i class="fa-solid fa-clock" aria-hidden="true"></i></span>
                <small>Pendientes</small>
                <strong>{{ number_format($stats['pending']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-blue"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i></span>
                <small>En tránsito</small>
                <strong>{{ number_format($stats['in_transit']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-green"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
                <small>Entregados</small>
                <strong>{{ number_format($stats['delivered']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-violet"><i class="fa-solid fa-calculator" aria-hidden="true"></i></span>
                <small>Cotizaciones</small>
                <strong>{{ number_format($stats['quotes']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-amber"><i class="fa-solid fa-truck-pickup" aria-hidden="true"></i></span>
                <small>Recolecciones</small>
                <strong>{{ number_format($stats['pickups']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-red"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></span>
                <small>Incidencias abiertas</small>
                <strong>{{ number_format($stats['incidents']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-green"><i class="fa-solid fa-sack-dollar" aria-hidden="true"></i></span>
                <small>Gasto total</small>
                <strong>${{ number_format($stats['spent'], 2) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-blue"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span>
                <small>Ticket promedio</small>
                <strong>${{ number_format($stats['avg'], 2) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-violet"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
                <small>Valor declarado</small>
                <strong>${{ number_format($stats['declared'], 2) }}</strong>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <style>
        .stats-page { max-width: 1320px; display: flex; flex-direction: column; gap: 18px; }
        .stats-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 14px; flex-wrap: wrap; }
        .stats-head h1 { margin: 0; font-size: 26px; font-weight: 800; letter-spacing: -.5px; color: var(--ink); }
        .stats-head p { margin: 4px 0 0; color: var(--muted); font-size: 14px; }
        .stats-report-link {
            display: inline-flex; align-items: center; gap: 8px;
            height: 40px; padding: 0 16px; border-radius: 12px;
            background: #123BFF; color: #fff; font-size: 14px; font-weight: 600;
            text-decoration: none; box-shadow: 0 4px 12px rgba(18, 59, 255, .25);
        }
        .stats-report-link:hover { background: #0b2fd6; color: #fff; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 16px;
        }
        .stat-tile {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, .05), 0 10px 26px rgba(15, 23, 42, .06);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .stat-tile:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(15, 23, 42, .10); border-color: #dbeafe; }
        .st-icon {
            width: 46px; height: 46px; border-radius: 13px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 18px; margin-bottom: 8px;
        }
        .st-blue { background: #e8f0ff; color: #1d4ed8; }
        .st-green { background: #e6f7ee; color: #16a34a; }
        .st-amber { background: #fff4e5; color: #d97706; }
        .st-red { background: #ffe9ec; color: #dc2626; }
        .st-violet { background: #f1ecff; color: #7c3aed; }
        .stat-tile small { font-size: 12px; text-transform: uppercase; letter-spacing: .8px; color: var(--muted); font-weight: 700; }
        .stat-tile strong { font-family: "Sora", system-ui, sans-serif; font-size: 24px; font-weight: 800; color: var(--ink); line-height: 1.1; }

        @media (max-width: 520px) {
            .stats-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
            .stat-tile { padding: 14px; }
            .stat-tile strong { font-size: 19px; }
        }
    </style>
@endpush
