@extends('layouts.app')

@section('title', 'Inicio · Senvios')

@section('content')

    <div class="dash-page">

        <div class="dash-head">
            <div>
                <span class="section-kicker">// Panel de control</span>
                <h1 class="page-title">Hola, {{ auth()->user()->name ?? 'bienvenido' }}</h1>
                <p class="page-sub">Este es el resumen de tu operación de envíos.</p>
            </div>
            <a href="{{ route('quotes.create') }}" class="dash-cta">
                <i class="fa-solid fa-plus"></i> Nuevo envío
            </a>
        </div>

        <div class="magnet-grid">
            <a href="{{ route('quotes.create') }}" class="magnet-card">
                <span class="magnet-icon tint-violet"><i class="fa-solid fa-calculator"></i></span>
                <strong>Cotizaciones</strong>
                <small>Crear y guardar cotizaciones</small>
            </a>
            <a href="{{ route('shipments.index') }}" class="magnet-card">
                <span class="magnet-icon tint-blue"><i class="fa-solid fa-box"></i></span>
                <strong>Envíos</strong>
                <small>Ver y gestionar envíos</small>
            </a>
            <a href="{{ route('tracking.index') }}" class="magnet-card">
                <span class="magnet-icon tint-green"><i class="fa-solid fa-magnifying-glass-location"></i></span>
                <strong>Rastreo</strong>
                <small>Seguir guías en tiempo real</small>
            </a>
            <a href="{{ route('wallet.index') }}" class="magnet-card">
                <span class="magnet-icon tint-amber"><i class="fa-solid fa-wallet"></i></span>
                <strong>Wallet</strong>
                <small>Saldo, recargas y movimientos</small>
            </a>
            <a href="{{ route('wallet.pickups') }}" class="magnet-card">
                <span class="magnet-icon tint-pink"><i class="fa-solid fa-truck-ramp-box"></i></span>
                <strong>Recolecciones</strong>
                <small>Programar recolecciones</small>
            </a>
            <a href="{{ route('wallet.extra-charges') }}" class="magnet-card">
                <span class="magnet-icon tint-violet"><i class="fa-solid fa-receipt"></i></span>
                <strong>Cargos extra</strong>
                <small>Costos adicionales</small>
            </a>
            <a href="{{ route('wallet.integrations') }}" class="magnet-card">
                <span class="magnet-icon tint-blue"><i class="fa-solid fa-store"></i></span>
                <strong>Integraciones</strong>
                <small>Tiendas conectadas</small>
            </a>
            <a href="{{ route('incidents.index') }}" class="magnet-card">
                <span class="magnet-icon tint-amber"><i class="fa-solid fa-triangle-exclamation"></i></span>
                <strong>Incidencias</strong>
                <small>Reportar y dar seguimiento</small>
            </a>
            <a href="{{ route('wallet.reports') }}" class="magnet-card">
                <span class="magnet-icon tint-green"><i class="fa-solid fa-chart-line"></i></span>
                <strong>Reportes</strong>
                <small>KPIs y descargas</small>
            </a>
            <a href="{{ route('wallet.notices') }}" class="magnet-card">
                <span class="magnet-icon tint-pink"><i class="fa-solid fa-bell"></i></span>
                <strong>Avisos</strong>
                <small>Notificaciones del sistema</small>
            </a>
            <a href="{{ route('account.index') }}" class="magnet-card">
                <span class="magnet-icon tint-blue"><i class="fa-solid fa-user-gear"></i></span>
                <strong>Cuenta</strong>
                <small>Perfil y seguridad</small>
            </a>
            <a href="{{ route('team.index') }}" class="magnet-card">
                <span class="magnet-icon tint-violet"><i class="fa-solid fa-users"></i></span>
                <strong>Mi equipo</strong>
                <small>Colaboradores</small>
            </a>
            <a href="{{ route('brand.index') }}" class="magnet-card">
                <span class="magnet-icon tint-green"><i class="fa-solid fa-palette"></i></span>
                <strong>Mi marca</strong>
                <small>Personalización</small>
            </a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-icon tint-violet"><i class="fa-solid fa-cubes-stacked"></i></span>
                <small>Envíos totales</small>
                <strong>{{ $stats['shipments'] }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-icon tint-blue"><i class="fa-solid fa-truck-fast"></i></span>
                <small>En tránsito</small>
                <strong>{{ $stats['in_transit'] }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-icon tint-green"><i class="fa-solid fa-circle-check"></i></span>
                <small>Entregados</small>
                <strong>{{ $stats['delivered'] }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-icon tint-amber"><i class="fa-solid fa-clock"></i></span>
                <small>Pendientes</small>
                <strong>{{ $stats['pending'] }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-icon tint-pink"><i class="fa-solid fa-calculator"></i></span>
                <small>Cotizaciones</small>
                <strong>{{ $stats['quotes'] }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-icon tint-amber"><i class="fa-solid fa-triangle-exclamation"></i></span>
                <small>Incidencias abiertas</small>
                <strong>{{ $stats['incidents'] }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-icon tint-green"><i class="fa-solid fa-sack-dollar"></i></span>
                <small>Gasto total</small>
                <strong>${{ number_format($stats['spent'], 2) }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-icon tint-blue"><i class="fa-solid fa-receipt"></i></span>
                <small>Ticket promedio</small>
                <strong>${{ number_format($stats['avg'], 2) }}</strong>
            </div>
            <div class="stat-card">
                <span class="stat-icon tint-violet"><i class="fa-solid fa-shield-halved"></i></span>
                <small>Valor declarado</small>
                <strong>${{ number_format($stats['declared'], 2) }}</strong>
            </div>
        </div>

        <div class="panel-card">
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
        .dash-page { max-width: 1280px; }
        .dash-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 18px; margin-bottom: 24px; flex-wrap: wrap; }
        .section-kicker { color: var(--violet); font-size: 11.5px; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; }
        .dash-page .page-title { font-size: 38px; font-weight: 800; color: #111827; margin: 6px 0 6px; letter-spacing: -.8px; transition: transform .18s ease; display: inline-block; }
        .dash-page .page-title:hover { transform: translateY(-3px); }
        .page-sub { color: var(--muted); margin: 0; font-size: 15px; }
        .dash-cta {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--btn-primary); color: #fff; text-decoration: none;
            padding: 12px 20px; border-radius: 14px; font-weight: 600; font-size: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .12);
            transition: background-color .15s ease, box-shadow .15s ease;
        }
        .dash-cta:hover { background: var(--btn-primary-hover); box-shadow: 0 4px 12px rgba(30, 58, 138, .28); }

        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px; }
        .stat-card {
            background: #fff; border: 1px solid var(--border); border-radius: 18px; padding: 20px;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(15, 23, 42, .07); }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 16px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 20px; margin-bottom: 14px;
            box-shadow: 0 6px 14px rgba(15, 23, 42, .08);
        }
        .tint-violet { background: #f1f0ff; color: #7c3aed; }
        .tint-blue   { background: #eff6ff; color: #2563eb; }
        .tint-green  { background: #ecfdf5; color: #059669; }
        .tint-amber  { background: #fffbeb; color: #d97706; }
        .tint-pink   { background: #fdf2f8; color: #db2777; }
        .stat-card small { display: block; font-size: 11.5px; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); font-weight: 700; margin-bottom: 6px; }
        .stat-card strong { font-family: "Sora", system-ui, sans-serif; font-size: 32px; color: var(--ink); line-height: 1; }

        .quick-actions { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }
        .quick-actions a {
            background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 13px 16px;
            display: flex; align-items: center; gap: 11px; text-decoration: none; color: var(--ink);
            font-size: 14.5px; font-weight: 600;
            transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
        }
        .quick-actions a:hover { transform: translateY(-2px); box-shadow: 0 12px 28px rgba(15, 23, 42, .07); border-color: #ddd6fe; }
        .qa-icon {
            width: 46px; height: 46px; border-radius: 14px; flex-shrink: 0;
            background: #f5f3ff; color: var(--violet);
            display: inline-flex; align-items: center; justify-content: center; font-size: 18px;
            box-shadow: 0 4px 10px rgba(124, 58, 237, .12);
        }
        .quick-actions a.qa-primary { background: var(--btn-primary); color: #fff; border-color: var(--btn-primary); }
        .quick-actions a.qa-primary .qa-icon { background: rgba(255, 255, 255, .16); color: #fff; }
        .quick-actions a.qa-primary:hover { background: var(--btn-primary-hover); border-color: var(--btn-primary-hover); }

        .panel-card { background: #fff; border: 1px solid var(--border); border-radius: 18px; padding: 22px; }
        .panel-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .panel-head h2 { margin: 0; font-size: 18px; font-weight: 700; color: var(--ink); }
        .panel-link { font-size: 13px; font-weight: 600; text-decoration: none; color: var(--violet); }

        .empty-state { text-align: center; padding: 34px 16px; color: var(--muted); }
        .empty-state i { font-size: 30px; color: #c4b5fd; margin-bottom: 10px; }
        .empty-state p { margin: 0 0 14px; }
        .empty-state .btn-primary { display: inline-block; text-decoration: none; padding: 10px 18px; border-radius: 12px; font-weight: 600; }

        .recent-table { width: 100%; border-collapse: collapse; }
        .recent-table th { text-align: left; font-size: 11.5px; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); padding: 10px 8px; }
        .recent-table td { padding: 13px 8px; border-top: 1px solid #eef2ff; font-size: 14px; }
        .status { padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; background: #f5f3ff; color: #6d28d9; }

        @media (max-width: 1024px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } .quick-actions { grid-template-columns: repeat(2, 1fr); } }
        .magnet-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }
        .magnet-card {
            background: #fff; border: 1px solid var(--border); border-radius: 18px; padding: 18px;
            text-decoration: none; color: var(--ink);
            display: flex; flex-direction: column; gap: 6px;
            transition: transform .18s cubic-bezier(.2,.8,.2,1), box-shadow .18s ease, border-color .18s ease;
            box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 6px 18px rgba(15,23,42,.04);
        }
        .magnet-card:hover {
            transform: translateY(-6px) scale(1.03);
            box-shadow: 0 18px 40px rgba(15,23,42,.12);
            border-color: #ddd6fe;
        }
        .magnet-icon {
            width: 44px; height: 44px; border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 18px; margin-bottom: 4px;
            box-shadow: 0 4px 10px rgba(15,23,42,.08);
        }
        .magnet-card strong { font-size: 15px; font-weight: 700; }
        .magnet-card small { color: var(--muted); font-size: 12.5px; }

        @media (max-width: 1024px) { .magnet-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .quick-actions { grid-template-columns: repeat(2, 1fr); }
            .magnet-grid { grid-template-columns: repeat(2, 1fr); }
            .dash-page .page-title { font-size: 28px; }
        }
    </style>
@endpush
