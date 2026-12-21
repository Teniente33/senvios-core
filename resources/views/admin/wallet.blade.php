@extends('layouts.app')

@section('content')

    <div class="admin-page">

        <div class="page-head">
            <div>
                <h1 class="ph-title">Recargas y saldos de clientes</h1>
                <p class="ph-sub">Confirma recargas y acredita saldo a los clientes.</p>
            </div>
        </div>

        @if (session('status'))
            <div class="flash-ok">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <strong>Revisa los datos:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <h2 class="section-title">Abono manual de saldo</h2>
            <p class="muted">Usa esta opción para transferencias conciliadas manualmente, cortesías o ajustes.</p>
            <form method="POST" action="{{ route('admin.wallet.credit') }}" class="credit-form">
                @csrf
                <div>
                    <label for="user_id">Cliente</label>
                    <select id="user_id" name="user_id" required>
                        <option value="">Selecciona un cliente</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((int) old('user_id') === $user->id)>{{ $user->name }} · {{ $user->email }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="amount">Monto (MXN)</label>
                    <input type="number" id="amount" name="amount" step="0.01" min="1" max="100000" value="{{ old('amount') }}" required @if($errors->has('amount')) aria-invalid="true" aria-describedby="amount-error" @endif>
                </div>
                <div class="wide">
                    <label for="concept">Concepto</label>
                    <input type="text" id="concept" name="concept" maxlength="255" value="{{ old('concept', 'Transferencia conciliada') }}" required @if($errors->has('concept')) aria-invalid="true" aria-describedby="concept-error" @endif>
                </div>
                <div>
                    <button type="submit" class="btn-mini">Abonar saldo</button>
                </div>
            </form>
        </div>

        <h2 class="section-title">Recargas</h2>
        <div class="table-card">
            <table class="wallet-table">
                <thead>
                <tr>
                    <th>Orden</th>
                    <th>Cliente</th>
                    <th>Método</th>
                    <th>Monto</th>
                    <th>Referencia</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($recharges as $recharge)
                    <tr>
                        <td><strong>{{ $recharge->recharge_number }}</strong></td>
                        <td>{{ $recharge->user?->name }}<br><small>{{ $recharge->user?->email }}</small></td>
                        <td>{{ $recharge->methodLabel() }}</td>
                        <td>${{ number_format((float) $recharge->amount, 2) }} {{ $recharge->currency }}</td>
                        <td class="mono">{{ $recharge->reference }}</td>
                        <td><span class="pill {{ $recharge->status }}">{{ $recharge->status }}</span></td>
                        <td>{{ ($recharge->paid_at ?? $recharge->created_at)?->format('d/m/Y H:i') }}</td>
                        <td>
                            @if ($recharge->isPending())
                                <form method="POST" action="{{ route('admin.wallet.confirm', $recharge) }}"
                                      onsubmit="return confirm('¿Confirmar esta recarga y acreditar el saldo?');">
                                    @csrf
                                    <button type="submit" class="btn-mini">Confirmar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="pad">Sin recargas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $recharges->links() }}</div>

        <h2 class="section-title">Saldos por cliente</h2>
        <div class="table-card">
            <table class="wallet-table">
                <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Correo</th>
                    <th>Saldo</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($wallets as $wallet)
                    <tr>
                        <td>{{ $wallet->user?->name }}</td>
                        <td>{{ $wallet->user?->email }}</td>
                        <td><strong>${{ number_format((float) $wallet->balance, 2) }} {{ $wallet->currency }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="pad">Sin carteras registradas.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection

@push('styles')
    <style>
        .admin-page { max-width: 1280px; }
        .section-kicker { color: #7c3aed; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; }
        .page-title { font-size: 40px; font-weight: 900; color: #1e1b4b; margin: 6px 0 18px; }
        .flash-ok { background: #f5f3ff; border: 1px solid #ddd6fe; color: #2f6b12; border-radius: 14px; padding: 12px 18px; margin-bottom: 18px; font-weight: 600; }
        .alert-error { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; }
        .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
        .section-title { font-size: 20px; color: #1e1b4b; margin: 24px 0 12px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 22px; }
        .card .section-title { margin-top: 0; }
        .muted { color: #64748b; font-size: 14px; }
        .credit-form { display: grid; grid-template-columns: 2fr 1fr 2fr auto; gap: 14px; align-items: end; margin-top: 12px; }
        label { display: block; margin-bottom: 6px; font-weight: 700; font-size: 13px; color: #334155; }
        input, select { width: 100%; height: 46px; border-radius: 12px; border: 1px solid #e2e8f0; padding: 0 14px; background: #fff; }
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 10px; overflow-x: auto; }
        .wallet-table { width: 100%; border-collapse: collapse; }
        .wallet-table th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding: 12px; }
        .wallet-table td { padding: 12px; border-top: 1px solid #eef2ff; font-size: 14px; }
        .mono { font-family: ui-monospace, monospace; }
        .pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f5f3ff; color: #6d28d9; }
        .pill.paid { background: #ecfdf5; color: #059669; }
        .pill.cancelled, .pill.failed { background: #fff1f2; color: #9f1239; }
        .pill.pending { background: #eff6ff; color: #2563eb; }
        .btn-mini { background: #1e1b4b; color: #fff; border: none; border-radius: 8px; padding: 8px 14px; font-weight: 700; cursor: pointer; font-size: 12px; white-space: nowrap; }
        .pad { padding: 16px; color: #64748b; }
        @media (max-width: 900px) { .credit-form { grid-template-columns: 1fr; } }
    </style>
@endpush
