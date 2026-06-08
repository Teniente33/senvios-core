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

        $pendingAmount = $recharges->where('status', 'pending')->sum('amount');
        $approvedAmount = $recharges->where('status', 'approved')->sum('amount');
        $rejectedAmount = $recharges->where('status', 'rejected')->sum('amount');
        $pendingCount = $recharges->where('status', 'pending')->count();
    @endphp

    <div class="container-fluid">

        <div class="mb-4">
            <div class="section-kicker">Finanzas</div>
            <h1 class="page-title">Recargas</h1>
            <p class="text-muted">
                Control financiero de solicitudes de saldo, validación de comprobantes y aprobación de créditos.
            </p>
        </div>

        <div class="shipment-tabs mb-4">
            <a href="{{ route('admin.finance.dashboard') }}" class="tab-btn">
                Dashboard
            </a>

            <a href="{{ route('admin.finance.wallets') }}" class="tab-btn">
                Wallets
            </a>

            <a href="{{ route('admin.finance.movements') }}" class="tab-btn">
                Movimientos
            </a>

            <a href="{{ route('admin.finance.recharges.index') }}" class="tab-btn active">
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
                <span>Pendientes</span>
                <strong>{{ $pendingCount }}</strong>
            </div>

            <div class="wallet-kpi-card">
                <span>Monto pendiente</span>
                <strong>${{ number_format($pendingAmount, 2) }}</strong>
            </div>

            <div class="wallet-kpi-card">
                <span>Monto aprobado</span>
                <strong>${{ number_format($approvedAmount, 2) }}</strong>
            </div>

            <div class="wallet-kpi-card">
                <span>Monto rechazado</span>
                <strong>${{ number_format($rejectedAmount, 2) }}</strong>
            </div>

        </div>

        <div class="quote-box">

            <div class="card-header-custom">
                <h4>Solicitudes de recarga</h4>
                <span>Revisa, valida y aprueba solicitudes de saldo para clientes.</span>
            </div>

            <div class="table-responsive">
                <table class="wallet-table">
                    <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Cliente</th>
                        <th>Wallet</th>
                        <th>Monto</th>
                        <th>Método</th>
                        <th>Referencia</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th></th>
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
                                <strong>{{ $recharge->user?->name ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $recharge->user?->email ?? '-' }}</small>
                            </td>

                            <td>
                                {{ $recharge->wallet?->wallet_number ?? '#' . $recharge->wallet_id }}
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
                                <a
                                    href="{{ route('admin.finance.recharges.show', $recharge) }}"
                                    class="btn-next"
                                    style="padding:10px 16px;"
                                >
                                    Revisar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    No hay solicitudes de recarga registradas.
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
