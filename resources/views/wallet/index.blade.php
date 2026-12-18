@extends('layouts.app')

@section('content')

    <div class="wallet-page">

        <div class="head-row">
            <div>
                <span class="section-kicker">// CARTERA</span>
                <h1 class="page-title">Mi saldo</h1>
            </div>
            <a href="#recargar" class="btn-light">Recargar saldo</a>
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

        <div class="cards-grid">

            <div class="card balance-card">
                <h3>Saldo disponible</h3>
                <p class="big balance">${{ number_format((float) $wallet->balance, 2) }} <small>{{ $wallet->currency }}</small></p>
                <p class="muted">Carga saldo por SPEI, transferencia bancaria o CoDi y úsalo para crear tus envíos. Sin suscripciones.</p>
            </div>

            <div class="card">
                <h3>Recarga pendiente</h3>
                @if ($pendingRecharge)
                    <p class="big">${{ number_format((float) $pendingRecharge->amount, 2) }} {{ $pendingRecharge->currency }}</p>
                    <p class="muted">Orden: <strong>{{ $pendingRecharge->recharge_number }}</strong></p>
                    <p class="muted">Método: {{ $pendingRecharge->methodLabel() }}</p>
                    <p class="muted">Referencia: <strong>{{ $pendingRecharge->reference }}</strong></p>
                    <a href="{{ route('wallet.recharges.show', $pendingRecharge) }}" class="btn-primary">Ver datos para pagar</a>
                @else
                    <p class="muted">No tienes recargas pendientes.</p>
                @endif
            </div>

        </div>

        <div class="card recharge-card" id="recargar">
            <h2 class="section-title">Recargar saldo</h2>
            <p class="muted">Elige un monto y tu método de pago. El saldo se acredita en cuanto STP confirma el pago.</p>

            <form method="POST" action="{{ route('wallet.recharges.store') }}" class="recharge-form">
                @csrf

                <div class="presets">
                    @foreach ([500, 1000, 2000, 5000] as $preset)
                        <button type="button" class="preset" onclick="setAmount({{ $preset }})">${{ number_format($preset) }}</button>
                    @endforeach
                </div>

                <div class="form-row">
                    <div>
                        <label for="amount">Monto (MXN)</label>
                        <input type="number" id="amount" name="amount" step="0.01" min="{{ $minRecharge }}" max="{{ $maxRecharge }}"
                               value="{{ old('amount', 1000) }}" required>
                        <small class="muted">Mínimo ${{ number_format($minRecharge, 2) }} · Máximo ${{ number_format($maxRecharge, 2) }} MXN</small>
                    </div>

                    <div>
                        <label for="method">Método de pago</label>
                        <select id="method" name="method" required>
                            <option value="spei" @selected(old('method', 'spei') === 'spei')>Transferencia SPEI a cuenta STP</option>
                            <option value="codi" @selected(old('method') === 'codi')>CoDi (STP)</option>
                        </select>
                        <small class="muted">Transferencia bancaria = SPEI a la CLABE STP.</small>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Generar orden de recarga</button>
            </form>
        </div>

        <h2 class="section-title">Movimientos de saldo</h2>
        <div class="table-card">
            @if ($transactions->isEmpty())
                <p class="muted pad">Aún no tienes movimientos.</p>
            @else
                <table class="wallet-table">
                    <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Concepto</th>
                        <th>Monto</th>
                        <th>Saldo después</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($transactions as $tx)
                        <tr>
                            <td>{{ $tx->created_at?->format('d/m/Y H:i') }}</td>
                            <td><span class="pill {{ $tx->type }}">{{ $tx->isCredit() ? 'Abono' : 'Cargo' }}</span></td>
                            <td>{{ $tx->concept }}</td>
                            <td class="{{ $tx->isCredit() ? 'amount-in' : 'amount-out' }}">
                                {{ $tx->isCredit() ? '+' : '-' }}${{ number_format((float) $tx->amount, 2) }}
                            </td>
                            <td>${{ number_format((float) $tx->balance_after, 2) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <h2 class="section-title">Historial de recargas</h2>
        <div class="table-card">
            @if ($recharges->isEmpty())
                <p class="muted pad">Sin recargas registradas.</p>
            @else
                <table class="wallet-table">
                    <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Monto</th>
                        <th>Método</th>
                        <th>Referencia</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($recharges as $recharge)
                        <tr>
                            <td><strong>{{ $recharge->recharge_number }}</strong></td>
                            <td>${{ number_format((float) $recharge->amount, 2) }} {{ $recharge->currency }}</td>
                            <td>{{ $recharge->methodLabel() }}</td>
                            <td class="mono">{{ $recharge->reference }}</td>
                            <td><span class="pill {{ $recharge->status }}">{{ $recharge->status }}</span></td>
                            <td>{{ ($recharge->paid_at ?? $recharge->created_at)?->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('wallet.recharges.show', $recharge) }}">Ver</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>

@endsection

@push('styles')
    <style>
        .wallet-page { max-width: 1200px; }
        .head-row { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 18px; gap: 12px; flex-wrap: wrap; }
        .section-kicker { color: #ff6b00; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; }
        .page-title { font-size: 42px; font-weight: 900; color: #081c3a; margin: 6px 0 0; }
        .flash-ok { background: #f4f8ee; border: 1px solid #c6df9a; color: #2f6b12; border-radius: 14px; padding: 12px 18px; margin-bottom: 18px; font-weight: 600; }
        .alert-error { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; }
        .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
        .btn-light { background: #fff; border: 1px solid #dbe5f0; color: #081c3a; padding: 10px 16px; border-radius: 12px; text-decoration: none; font-weight: 700; }
        .cards-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 22px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 22px; }
        .card h3 { margin: 0 0 10px; color: #081c3a; }
        .balance-card { background: linear-gradient(135deg, #0f1f4b, #1a3580); color: #fff; border: none; }
        .balance-card h3 { color: #cbd5f5; }
        .big { font-size: 26px; font-weight: 800; color: #081c3a; margin: 4px 0; }
        .balance { color: #fff; font-size: 40px; }
        .balance small { font-size: 14px; font-weight: 600; color: #cbd5f5; }
        .balance-card .muted { color: #cbd5f5; }
        .muted { color: #64748b; font-size: 14px; margin: 4px 0; }
        .pad { padding: 18px; }
        .section-title { font-size: 20px; color: #081c3a; margin: 26px 0 12px; }
        .recharge-card { margin-bottom: 8px; }
        .recharge-card .section-title { margin-top: 0; }
        .presets { display: flex; gap: 10px; flex-wrap: wrap; margin: 14px 0; }
        .preset { background: #f4f8ee; border: 1px solid #c6df9a; color: #081c3a; border-radius: 12px; padding: 10px 18px; font-weight: 800; cursor: pointer; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: 700; font-size: 13px; color: #334155; }
        input, select { width: 100%; height: 48px; border-radius: 12px; border: 1px solid #dbe5f0; padding: 0 14px; background: #fff; }
        .btn-primary { display: inline-block; background: #081c3a; color: #fff; border: none; padding: 12px 20px; border-radius: 12px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 10px; overflow-x: auto; }
        .wallet-table { width: 100%; border-collapse: collapse; }
        .wallet-table th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding: 12px; }
        .wallet-table td { padding: 12px; border-top: 1px solid #eef2f7; font-size: 14px; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
        .amount-in { color: #059669; font-weight: 700; }
        .amount-out { color: #b91c1c; font-weight: 700; }
        .pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #fff7ed; color: #ea580c; }
        .pill.credit, .pill.paid { background: #ecfdf5; color: #059669; }
        .pill.debit, .pill.cancelled, .pill.failed { background: #fff1f2; color: #9f1239; }
        .pill.pending { background: #eff6ff; color: #2563eb; }
        @media (max-width: 900px) { .cards-grid, .form-row { grid-template-columns: 1fr; } .page-title { font-size: 32px; } }
    </style>
@endpush

@push('scripts')
    <script>
        function setAmount(value) {
            document.getElementById('amount').value = value;
        }
    </script>
@endpush
