@extends('layouts.app')

@section('content')

    <div class="wallet-page" id="wallet-top">

        <div class="wallet-hero" style="background:linear-gradient(135deg,#4c1d95 0%,#7c3aed 55%,#a78bfa 100%);">
            <div class="wallet-hero-text">
                <span class="section-kicker">// REPORTES</span>
                <h1 class="page-title">Reportes</h1>
                <p class="muted">Consulta y descarga reportes de tus envíos, recargas, movimientos, cargos extras, recolecciones e incidencias.</p>
            </div>
        </div>

        @if (session('status'))
            <div class="flash-ok">{{ session('status') }}</div>
        @endif

        <div class="reports-grid">
            @php
                $reportIcons = [
                    'shipments' => ['fa-truck-fast', '#2563eb'],
                    'recharges' => ['fa-wallet', '#059669'],
                    'transactions' => ['fa-list-ul', '#7c3aed'],
                    'extra-charges' => ['fa-receipt', '#d97706'],
                    'pickups' => ['fa-truck-pickup', '#0d9488'],
                    'incidents' => ['fa-triangle-exclamation', '#dc2626'],
                ];
            @endphp
            @foreach ($reportTypes as $key => $label)
                <a href="{{ route('wallet.reports', ['report' => $key]) }}" class="report-card {{ $reportType === $key ? 'active' : '' }}">
                    <i class="fa-solid {{ $reportIcons[$key][0] ?? 'fa-file-lines' }}" style="color:{{ $reportIcons[$key][1] ?? '#2563eb' }};"></i>
                    <strong>{{ $label }}</strong>
                    <small>Ver y descargar</small>
                </a>
            @endforeach
        </div>

        <div class="table-card" style="margin-top:14px;">
            <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 12px;">
                <h2 class="section-title" style="margin:0;">{{ $reportLabel }}</h2>
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <a href="{{ route('wallet.reports.export', ['type' => $reportType, 'format' => 'excel']) }}" class="btn-excel"><i class="fa-solid fa-file-excel"></i> Excel</a>
                    <a href="{{ route('wallet.reports.export', ['type' => $reportType, 'format' => 'pdf']) }}" class="btn-pdf"><i class="fa-solid fa-file-pdf"></i> PDF</a>
                    <a href="{{ route($csvRoute) }}" class="btn-csv"><i class="fa-solid fa-file-csv"></i> CSV</a>
                </div>
            </div>
            <table class="wallet-table">
                <thead>
                    <tr>
                        @foreach ($headings as $h)
                            <th>{{ $h }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            @foreach ($row as $cell)
                                <td>{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($headings) }}" class="muted pad">Sin datos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div style="padding:10px 12px;">
                {{ $rows->links() }}
            </div>
        </div>

    </div>

@endsection

@include('wallet.partials.styles')