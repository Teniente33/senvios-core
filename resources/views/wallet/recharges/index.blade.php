@extends('layouts.app')

@section('content')

    @include('partials.senvios-wallet-style')

    @php
        $statusLabels = [
            'pending' => 'Pendiente',
            'approved' => 'Aprobada',
            'rejected' => 'Rechazada',
            'cancelled' => 'Cancelada',
        ];

        $totalAmount = $recharges->sum('amount');
        $pendingAmount = $recharges->where('status', 'pending')->sum('amount');
        $approvedAmount = $recharges->where('status', 'approved')->sum('amount');
        $rejectedAmount = $recharges->where('status', 'rejected')->sum('amount');
    @endphp

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
            <div>
                <div class="section-kicker">Mi Wallet</div>
                <h1 class="page-title">Recargas</h1>
                <p class="text-muted">
                    Consulta tus solicitudes de recarga y el estado de validación por Finanzas.
                </p>
            </div>

            <a href="{{ route('wallet.recharges.create') }}" class="btn-next">
                + Solicitar recarga
            </a>
        </div>

        <div class="shipment-tabs mb-4">
            <a href="{{ route('wallet.index') }}" class="tab-btn">
                Saldo
            </a>

            <a href="{{ route('wallet.transactions') }}" class="tab-btn">
                Movimientos
            </a>

            <a href="{{ route('wallet.recharges.index') }}" class="tab-btn active">
                Recargas
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="wallet-kpi-grid">

            <div class="wallet-kpi-card">
                <span>Total solicitado</span>
                <strong>${{ number_format($totalAmount, 2) }}</strong>
            </div>

            <div class="wallet-kpi-card">
                <span>Pendiente</span>
                <strong>${{ number_format($pendingAmount, 2) }}</strong>
            </div>

            <div class="wallet-kpi-card">
                <span>Aprobado</span>
                <strong>${{ number_format($approvedAmount, 2) }}</strong>
            </div>

            <div class="wallet-kpi-card">
                <span>Rechazado</span>
                <strong>${{ number_format($rejectedAmount, 2) }}</strong>
            </div>

        </div>

        <div class="quote-box">

            <div class="card-header-custom">
                <h4>Historial de solicitudes</h4>
                <span>Listado de recargas solicitadas desde tu cuenta.</span>
            </div>

            <div class="table-responsive">
                <table class="wallet-table">
                    <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Monto</th>
                        <th>Método</th>
                        <th>Referencia</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Comprobante</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($recharges as $recharge)
                        <tr>
                            <td>
                                <span class="folio">
                                    {{ $recharge->recharge_number ?? 'REC-' . str_pad($recharge->id, 8, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>

                            <td>
                                <span class="money">
                                    ${{ number_format($recharge->amount, 2) }}
                                </span>
                            </td>

                            <td>{{ strtoupper($recharge->method) }}</td>

                            <td>{{ $recharge->reference ?? '-' }}</td>

                            <td>
                                <span class="status-badge status-{{ $recharge->status }}">
                                    {{ $statusLabels[$recharge->status] ?? ucfirst($recharge->status) }}
                                </span>
                            </td>

                            <td>
                                {{ $recharge->created_at?->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                @if($recharge->receipt_file)
                                    <a href="{{ asset('storage/' . $recharge->receipt_file) }}" target="_blank">
                                        Ver archivo
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    Todavía no tienes solicitudes de recarga.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        <div class="mt-4">
            {{ $recharges->links() }}
        </div>

    </div>

@endsection
