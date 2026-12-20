@extends('layouts.app')

@section('content')

    <div class="wallet-page" id="wallet-top">

        <div class="wallet-hero">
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
            @foreach ($reportTypes as $key => $label)
                <a href="{{ route('wallet.reports', ['report' => $key]) }}" class="report-card {{ $reportType === $key ? 'active' : '' }}">
                    <i class="fa-solid fa-file-lines"></i>
                    <strong>{{ $label }}</strong>
                    <small>Ver y descargar</small>
                </a>
            @endforeach
        </div>

        <div class="table-card" style="margin-top:14px;">
            <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 12px;">
                <h2 class="section-title" style="margin:0;">{{ $reportLabel }}</h2>
                <div style="display:flex; gap:8px;">
                    <a href="{{ route('wallet.reports.export', ['type' => $reportType, 'format' => 'excel']) }}" class="btn-mini">Descargar Excel</a>
                    <a href="{{ route('wallet.reports.export', ['type' => $reportType, 'format' => 'pdf']) }}" class="btn-mini">Descargar PDF</a>
                    <a href="{{ route($csvRoute) }}" class="btn-mini" style="background:#64748b;">CSV</a>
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