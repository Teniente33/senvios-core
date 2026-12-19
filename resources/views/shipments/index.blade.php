@extends('layouts.app')

@section('content')

    <div class="shipments-page">

        <div class="head-row">
            <div>
                <span class="section-kicker">// SHIPMENTS</span>
                <h1 class="page-title">Envíos</h1>
            </div>
            <a href="{{ route('shipments.create') }}" class="btn-primary">
                <i class="fa-solid fa-plus"></i> Crear envío
            </a>
        </div>

        @if ($shipments->isEmpty())
            <div class="empty-box">
                <p>Aún no hay envíos registrados.</p>
                <a href="{{ route('quotes.create') }}">Cotiza un envío para empezar</a>
            </div>
        @else
            <div class="table-card">
                <table class="shipments-table">
                    <thead>
                    <tr>
                        <th>Guía</th>
                        <th>Remitente</th>
                        <th>Destinatario</th>
                        <th>Servicio</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Fecha</th>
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
                            <td>
                                @if ($shipment->service_price !== null)
                                    ${{ number_format((float) $shipment->service_price, 2) }}
                                @else
                                    —
                                @endif
                            </td>
                            <td><span class="status {{ $shipment->status }}">{{ $shipment->status }}</span></td>
                            <td>{{ $shipment->created_at?->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('shipments.show', $shipment) }}" class="btn-link">Ver</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">{{ $shipments->links() }}</div>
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
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 12px; overflow-x: auto; }
        .shipments-table { width: 100%; border-collapse: collapse; }
        .shipments-table th { text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding: 12px; }
        .shipments-table td { padding: 14px 12px; border-top: 1px solid #eef2ff; font-size: 14px; color: #1e1b4b; }
        .status { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f5f3ff; color: #6d28d9; }
        .status.in_transit { background: #eff6ff; color: #2563eb; }
        .status.delivered { background: #ecfdf5; color: #059669; }
        .btn-link { color: #1e1b4b; font-weight: 700; }
        .pagination { margin-top: 16px; }
    </style>
@endpush
