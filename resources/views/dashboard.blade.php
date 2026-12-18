@extends('layouts.app')

@section('content')

    <div class="dash-page">

        <span class="section-kicker">// DASHBOARD</span>
        <h1 class="page-title">Resumen</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <span>Envíos totales</span>
                <strong>{{ $stats['shipments'] }}</strong>
            </div>
            <div class="stat-card">
                <span>Pendientes</span>
                <strong>{{ $stats['pending'] }}</strong>
            </div>
            <div class="stat-card">
                <span>En tránsito</span>
                <strong>{{ $stats['in_transit'] }}</strong>
            </div>
            <div class="stat-card">
                <span>Entregados</span>
                <strong>{{ $stats['delivered'] }}</strong>
            </div>
            <div class="stat-card">
                <span>Cotizaciones</span>
                <strong>{{ $stats['quotes'] }}</strong>
            </div>
        </div>

        <div class="quick-actions">
            <a href="{{ route('quotes.create') }}">
                <i class="fa-solid fa-calculator"></i>
                <div>
                    <strong>Cotizar</strong>
                    <small>Comparar tarifas</small>
                </div>
            </a>
            <a href="{{ route('shipments.create') }}">
                <i class="fa-solid fa-box"></i>
                <div>
                    <strong>Crear envío</strong>
                    <small>Generar guía</small>
                </div>
            </a>
            <a href="{{ route('tracking.index') }}">
                <i class="fa-solid fa-route"></i>
                <div>
                    <strong>Rastrear</strong>
                    <small>Consultar estado</small>
                </div>
            </a>
        </div>

        <div class="panel-card">
            <h2>Envíos recientes</h2>

            @if ($recentShipments->isEmpty())
                <p class="muted">Aún no hay envíos. Empieza cotizando un envío.</p>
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
        .section-kicker { color: #ff6b00; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; }
        .page-title { font-size: 44px; font-weight: 900; color: #081c3a; margin: 6px 0 22px; }
        .stats-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; margin-bottom: 20px; }
        .stat-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 20px; }
        .stat-card span { display: block; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 700; margin-bottom: 8px; }
        .stat-card strong { font-size: 36px; color: #111d48; }
        .quick-actions { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px; }
        .quick-actions a { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 18px; display: flex; align-items: center; gap: 14px; text-decoration: none; color: #111d48; }
        .quick-actions i { font-size: 22px; color: #92c832; }
        .quick-actions strong { display: block; }
        .quick-actions small { color: #64748b; }
        .panel-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 22px; }
        .panel-card h2 { margin: 0 0 14px; font-size: 20px; color: #081c3a; }
        .muted { color: #64748b; }
        .recent-table { width: 100%; border-collapse: collapse; }
        .recent-table th { text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding: 10px 8px; }
        .recent-table td { padding: 12px 8px; border-top: 1px solid #eef2f7; }
        .status { padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #fff7ed; color: #ea580c; }
        @media (max-width: 992px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } .quick-actions { grid-template-columns: 1fr; } .page-title { font-size: 34px; } }
    </style>
@endpush
