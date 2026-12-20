@extends('layouts.app')

@section('title', 'Cotizaciones · Senvios')

@section('content')
<div class="wallet-page" style="max-width:1100px;margin:0 auto;">
    <div class="wallet-hero">
        <h1 class="page-title">Cotizaciones</h1>
        <p class="page-sub">Historial de cotizaciones guardadas para retomarlas y generar envíos.</p>
        <a href="{{ route('quotes.create') }}" class="dash-cta"><i class="fa-solid fa-plus"></i> Cotizar</a>
    </div>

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

    <div class="card">
        @if ($quotes->isEmpty())
            <div class="empty-state">
                <i class="fa-solid fa-calculator"></i>
                <p>Aún no hay cotizaciones guardadas.</p>
                <a href="{{ route('quotes.create') }}" class="btn-primary">Cotizar ahora</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="recent-table">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Usuario</th>
                            <th>Origen</th>
                            <th>Destino</th>
                            <th>Peso</th>
                            <th>Paquetería</th>
                            <th>Total</th>
                            <th>Fecha</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($quotes as $quote)
                            <tr>
                                <td><strong>{{ $quote->quote_number }}</strong></td>
                                <td>{{ $quote->user?->name ?? '—' }}</td>
                                <td>{{ $quote->origin_postal_code }}</td>
                                <td>{{ $quote->destination_postal_code }}</td>
                                <td>{{ $quote->weight }} kg</td>
                                <td>{{ $quote->carrier }}</td>
                                <td>${{ number_format($quote->total, 2) }}</td>
                                <td>{{ $quote->created_at->format('d/m/Y H:i') }}</td>
                                <td><a href="{{ route('shipments.create', ['quote' => $quote->quote_number]) }}" class="btn-primary" style="padding:6px 12px;font-size:12px;">Generar envío</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:12px;">{{ $quotes->links() }}</div>
        @endif
    </div>
</div>
@push('styles')
<style>
    .magnet-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }
    .magnet-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 18px; color: #1e1b4b; display: flex; flex-direction: column; gap: 6px; transition: transform .18s cubic-bezier(.2,.8,.2,1), box-shadow .18s ease, border-color .18s ease; box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 6px 18px rgba(15,23,42,.04); }
    .magnet-card:hover { transform: translateY(-6px) scale(1.03); box-shadow: 0 18px 40px rgba(15,23,42,.12); border-color: #ddd6fe; }
    .magnet-icon { width: 44px; height: 44px; border-radius: 14px; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; margin-bottom: 4px; box-shadow: 0 4px 10px rgba(15,23,42,.08); }
    .magnet-card strong { font-size: 22px; font-weight: 800; }
    .magnet-card small { color: #64748b; font-size: 12.5px; text-transform: uppercase; font-weight: 700; }
    .recent-table, .recent-table th, .recent-table td { border: none !important; }
    .recent-table { border-collapse: separate; border-spacing: 0 6px; }
    .recent-table tbody tr { background: #fff; border-radius: 10px; }
    @media (max-width: 1024px) { .magnet-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) { .magnet-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@endsection