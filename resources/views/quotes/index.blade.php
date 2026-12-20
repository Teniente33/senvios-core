@extends('layouts.app')

@section('title', 'Cotizaciones · Senvios')

@section('content')
<div class="wallet-page" style="max-width:1100px;margin:0 auto;">
    <div class="wallet-hero">
        <h1 class="page-title">Cotizaciones</h1>
        <p class="page-sub">Historial de cotizaciones guardadas para retomarlas y generar envíos.</p>
        <a href="{{ route('quotes.create') }}" class="dash-cta"><i class="fa-solid fa-plus"></i> Cotizar</a>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-bottom:16px;">
        <div class="card" style="padding:14px;">
            <div style="font-size:11px;color:#64748b;text-transform:uppercase;font-weight:700;">Cotizaciones</div>
            <div style="font-size:22px;font-weight:800;color:#1e1b4b;">{{ $stats['count'] }}</div>
        </div>
        <div class="card" style="padding:14px;">
            <div style="font-size:11px;color:#64748b;text-transform:uppercase;font-weight:700;">Mejor precio</div>
            <div style="font-size:22px;font-weight:800;color:#1e1b4b;">${{ number_format($stats['best'], 2) }}</div>
        </div>
        <div class="card" style="padding:14px;">
            <div style="font-size:11px;color:#64748b;text-transform:uppercase;font-weight:700;">Precio promedio</div>
            <div style="font-size:22px;font-weight:800;color:#1e1b4b;">${{ number_format($stats['avg'], 2) }}</div>
        </div>
        <div class="card" style="padding:14px;">
            <div style="font-size:11px;color:#64748b;text-transform:uppercase;font-weight:700;">Diferencia</div>
            <div style="font-size:22px;font-weight:800;color:#1e1b4b;">${{ number_format($stats['diff'], 2) }}</div>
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
@endsection