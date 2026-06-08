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
    @endphp

    <div class="container-fluid">

        <a href="{{ route('admin.finance.recharges.index') }}" class="btn-back mb-3">
            ← Volver a recargas
        </a>

        <div class="mb-4">
            <div class="section-kicker">Finanzas</div>
            <h1 class="page-title">
                {{ $recharge->recharge_number ?? 'REC-' . str_pad($recharge->id, 8, '0', STR_PAD_LEFT) }}
            </h1>
            <p class="text-muted">
                Revisión financiera de solicitud de recarga.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="shipment-grid">

            <div class="quote-box">

                <div class="card-header-custom">
                    <h4>Detalle de solicitud</h4>
                    <span>Información de la transferencia reportada por el cliente.</span>
                </div>

                <div class="package-grid mb-4">

                    <div class="package-box">
                        <label>Monto</label>
                        <div class="money" style="font-size:30px;">
                            ${{ number_format($recharge->amount, 2) }}
                        </div>
                    </div>

                    <div class="package-box">
                        <label>Estado</label>
                        <span class="status-badge status-{{ $recharge->status }}">
                        {{ $statusLabels[$recharge->status] ?? ucfirst($recharge->status) }}
                    </span>
                    </div>

                    <div class="package-box">
                        <label>Método</label>
                        <div class="folio">
                            {{ strtoupper($recharge->method) }}
                        </div>
                    </div>

                </div>

                <div class="address-grid">

                    <div>
                        <label>Cliente</label>
                        <div class="folio">
                            {{ $recharge->user?->name ?? '-' }}
                        </div>
                        <small class="text-muted">
                            {{ $recharge->user?->email ?? '-' }}
                        </small>
                    </div>

                    <div>
                        <label>Wallet</label>
                        <div class="folio">
                            {{ $recharge->wallet?->wallet_number ?? '#' . $recharge->wallet_id }}
                        </div>
                    </div>

                    <div>
                        <label>Saldo actual</label>
                        <div class="money">
                            ${{ number_format($recharge->wallet?->balance ?? 0, 2) }}
                        </div>
                    </div>

                    <div>
                        <label>Referencia</label>
                        <div>
                            {{ $recharge->reference ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <label>Fecha solicitud</label>
                        <div>
                            {{ $recharge->created_at?->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <div>
                        <label>Procesado por</label>
                        <div>
                            {{ $recharge->approver?->name ?? '-' }}
                        </div>
                    </div>

                    <div class="full">
                        <label>Observaciones</label>
                        <div class="package-box">
                            {{ $recharge->notes ?? 'Sin observaciones.' }}
                        </div>
                    </div>

                </div>

            </div>

            <div class="location-card">

                <div class="card-header-custom">
                    <h4>Comprobante</h4>
                    <span>Archivo adjunto por el cliente.</span>
                </div>

                <div class="package-box text-center mb-4">

                    @if($recharge->receipt_file)
                        <p class="text-muted">
                            El cliente adjuntó un comprobante para validación.
                        </p>

                        <a
                            href="{{ asset('storage/' . $recharge->receipt_file) }}"
                            target="_blank"
                            class="btn-next"
                        >
                            Abrir comprobante
                        </a>
                    @else
                        <p class="text-muted mb-0">
                            No se adjuntó comprobante.
                        </p>
                    @endif

                </div>

                <div class="card-header-custom">
                    <h4>Acciones</h4>
                    <span>Aprobar o rechazar la solicitud.</span>
                </div>

                @if($recharge->status === 'pending')

                    <div class="shipment-actions" style="margin-top:0;">

                        <form
                            method="POST"
                            action="{{ route('admin.finance.recharges.approve', $recharge) }}"
                            onsubmit="return confirm('¿Aprobar esta recarga y acreditar saldo a la wallet?');"
                        >
                            @csrf

                            <button type="submit" class="btn-success-soft">
                                Aprobar recarga
                            </button>
                        </form>

                        <form
                            method="POST"
                            action="{{ route('admin.finance.recharges.reject', $recharge) }}"
                            onsubmit="return confirm('¿Rechazar esta solicitud de recarga?');"
                        >
                            @csrf

                            <button type="submit" class="btn-danger-soft">
                                Rechazar
                            </button>
                        </form>

                    </div>

                @else

                    <div class="info-note">
                        Esta solicitud ya fue procesada. No requiere nuevas acciones.
                    </div>

                @endif

            </div>

        </div>

    </div>

@endsection
