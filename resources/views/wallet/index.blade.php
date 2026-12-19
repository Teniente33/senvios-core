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

        @php($selectedMethod = old('method', 'spei'))

        <div class="card recharge-card" id="recargar">
            <div class="recharge-head">
                <div>
                    <h2 class="section-title">Agregar créditos</h2>
                    <p class="muted">Elige un método de pago para cargar tus créditos. El saldo se acredita en cuanto STP confirma el pago.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('wallet.recharges.store') }}" class="recharge-form">
                @csrf
                <input type="hidden" id="method" name="method" value="{{ $selectedMethod }}">

                <div class="methods-grid">
                    <button type="button" class="method-item {{ $selectedMethod === 'spei' ? 'selected' : '' }}"
                            data-method="spei" onclick="selectMethod('spei')">
                        <span class="method-box">
                            <span class="method-radio"></span>
                            <span class="method-logo spei-logo">SPEI<small>STP</small></span>
                        </span>
                        <span class="method-name">Transferencia</span>
                    </button>

                    <button type="button" class="method-item {{ $selectedMethod === 'codi' ? 'selected' : '' }}"
                            data-method="codi" onclick="selectMethod('codi')">
                        <span class="method-box">
                            <span class="method-radio"></span>
                            <span class="method-logo codi-logo"><i class="fa-solid fa-qrcode"></i> CoDi</span>
                        </span>
                        <span class="method-name">CoDi</span>
                    </button>

                    <div class="method-item disabled" aria-disabled="true" title="Próximamente">
                        <span class="method-box">
                            <span class="method-radio"></span>
                            <span class="method-logo paypal-logo">Pay<span>Pal</span></span>
                            <span class="soon-tag">Próximamente</span>
                        </span>
                        <span class="method-name">PayPal</span>
                    </div>

                    <div class="method-item disabled" aria-disabled="true" title="Próximamente">
                        <span class="method-box">
                            <span class="method-radio"></span>
                            <span class="method-logo oxxo-logo"><b>OXXO</b> PAY</span>
                            <span class="soon-tag">Próximamente</span>
                        </span>
                        <span class="method-name">OXXO Pay</span>
                    </div>

                    <div class="method-item disabled" aria-disabled="true" title="Próximamente">
                        <span class="method-box">
                            <span class="method-radio"></span>
                            <span class="method-logo mp-logo"><i class="fa-solid fa-handshake"></i> mercado pago</span>
                            <span class="soon-tag">Próximamente</span>
                        </span>
                        <span class="method-name">Mercado Pago</span>
                    </div>

                    <div class="method-item disabled" aria-disabled="true" title="Próximamente">
                        <span class="method-box">
                            <span class="method-radio"></span>
                            <span class="method-logo card-logo"><i class="fa-regular fa-credit-card"></i></span>
                            <span class="soon-tag">Próximamente</span>
                        </span>
                        <span class="method-name">Tarjetas</span>
                    </div>
                </div>

                <div class="methods-extra">
                    <div class="extra-card">
                        <div class="extra-title"><i class="fa-solid fa-bolt"></i> Recarga automática</div>
                        <p class="muted">Activa la recarga automática para mantener créditos disponibles.</p>
                        <button type="button" class="extra-link" disabled>Programar recarga</button>
                    </div>
                    <div class="extra-card">
                        <div class="extra-title"><i class="fa-regular fa-credit-card"></i> Cartera</div>
                        <p class="muted">Tarjetas guardadas (0). Adminístralas cuando lo necesites.</p>
                        <button type="button" class="extra-link" disabled>Gestionar tarjetas</button>
                    </div>
                </div>

                <div class="amount-block">
                    <label for="amount">Monto a cargar (MXN)</label>
                    <div class="presets">
                        @foreach ([500, 1000, 2000, 5000] as $preset)
                            <button type="button" class="preset" onclick="setAmount({{ $preset }})">${{ number_format($preset) }}</button>
                        @endforeach
                    </div>
                    <input type="number" id="amount" name="amount" step="0.01" min="{{ $minRecharge }}" max="{{ $maxRecharge }}"
                           value="{{ old('amount', 1000) }}" required>
                    <small class="muted">Mínimo ${{ number_format($minRecharge, 2) }} · Máximo ${{ number_format($maxRecharge, 2) }} MXN</small>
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
        .section-kicker { color: #7c3aed; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; }
        .page-title { font-size: 42px; font-weight: 900; color: #1e1b4b; margin: 6px 0 0; }
        .flash-ok { background: #f5f3ff; border: 1px solid #ddd6fe; color: #2f6b12; border-radius: 14px; padding: 12px 18px; margin-bottom: 18px; font-weight: 600; }
        .alert-error { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; }
        .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
        .btn-light { background: #fff; border: 1px solid #e2e8f0; color: #1e1b4b; padding: 10px 16px; border-radius: 12px; text-decoration: none; font-weight: 700; }
        .cards-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 22px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 22px; }
        .card h3 { margin: 0 0 10px; color: #1e1b4b; }
        .balance-card { background: linear-gradient(135deg, #0f1f4b, #1d4ed8); color: #fff; border: none; }
        .balance-card h3 { color: #cbd5f5; }
        .big { font-size: 26px; font-weight: 800; color: #1e1b4b; margin: 4px 0; }
        .balance { color: #fff; font-size: 40px; }
        .balance small { font-size: 14px; font-weight: 600; color: #cbd5f5; }
        .balance-card .muted { color: #cbd5f5; }
        .muted { color: #64748b; font-size: 14px; margin: 4px 0; }
        .pad { padding: 18px; }
        .section-title { font-size: 20px; color: #1e1b4b; margin: 26px 0 12px; }
        .recharge-card { margin-bottom: 8px; }
        .recharge-card .section-title { margin-top: 0; }
        .recharge-head { margin-bottom: 14px; }
        .methods-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px 22px; margin-bottom: 20px; }
        .method-item { background: transparent; border: none; padding: 0; cursor: pointer; font: inherit; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 10px; }
        .method-box { position: relative; width: 100%; height: 96px; border: 1px solid #dbe1ea; border-radius: 14px; background: #fff; display: flex; align-items: center; justify-content: center; transition: border-color .15s ease, box-shadow .15s ease; }
        .method-item:hover .method-box { border-color: #a5b4fc; }
        .method-item.selected .method-box { border-color: #4f46e5; box-shadow: 0 0 0 2px rgba(79, 70, 229, .15); }
        .method-radio { position: absolute; top: 12px; left: 12px; width: 18px; height: 18px; border-radius: 50%; border: 1.5px solid #94a3b8; background: #fff; }
        .method-item.selected .method-radio { border-color: #4f46e5; border-width: 5px; }
        .method-name { font-size: 16px; color: #0f172a; font-weight: 500; }
        .method-item.selected .method-name { font-weight: 700; color: #1e1b4b; }
        .method-item.disabled { cursor: not-allowed; opacity: .62; }
        .method-item.disabled .method-box { background: #f8fafc; }
        .method-logo { display: inline-flex; align-items: center; justify-content: center; gap: 5px; font-weight: 800; letter-spacing: -.3px; white-space: nowrap; }
        .spei-logo { color: #2563eb; font-size: 26px; font-style: italic; }
        .spei-logo small { color: #f97316; font-size: 14px; font-style: normal; align-self: flex-end; margin-bottom: 4px; }
        .codi-logo { color: #0f766e; font-size: 21px; }
        .codi-logo i { font-size: 24px; }
        .paypal-logo { color: #1565c0; font-size: 22px; font-style: italic; }
        .paypal-logo span { color: #0b3d91; }
        .oxxo-logo { font-size: 15px; color: #e11d48; }
        .oxxo-logo b { background: #e11d48; color: #fff; padding: 3px 6px; border-radius: 4px; font-size: 13px; }
        .mp-logo { color: #0b5fa5; font-size: 15px; }
        .mp-logo i { color: #111827; font-size: 20px; }
        .card-logo { color: #334155; font-size: 28px; }
        .soon-tag { position: absolute; top: 10px; right: 10px; font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: #64748b; background: #eef2f7; border-radius: 999px; padding: 3px 7px; }
        .methods-extra { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 22px; }
        .extra-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px; text-align: center; }
        .extra-title { display: inline-flex; align-items: center; gap: 8px; font-weight: 700; color: #0f172a; font-size: 16px; }
        .extra-card .muted { margin: 8px 0 10px; }
        .extra-link { background: transparent; border: none; color: #4f46e5; font-weight: 700; font-size: 13.5px; cursor: pointer; }
        .extra-link:disabled { opacity: .7; cursor: not-allowed; }
        .amount-block { margin-bottom: 16px; }
        .presets { display: flex; gap: 10px; flex-wrap: wrap; margin: 10px 0 12px; }
        .preset { background: #f5f3ff; border: 1px solid #ddd6fe; color: #1e1b4b; border-radius: 12px; padding: 10px 18px; font-weight: 800; cursor: pointer; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: 700; font-size: 13px; color: #334155; }
        input, select { width: 100%; height: 48px; border-radius: 12px; border: 1px solid #e2e8f0; padding: 0 14px; background: #fff; }
        .btn-primary { display: inline-block; background: #1e1b4b; color: #fff; border: none; padding: 12px 20px; border-radius: 12px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 10px; overflow-x: auto; }
        .wallet-table { width: 100%; border-collapse: collapse; }
        .wallet-table th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding: 12px; }
        .wallet-table td { padding: 12px; border-top: 1px solid #eef2ff; font-size: 14px; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
        .amount-in { color: #059669; font-weight: 700; }
        .amount-out { color: #b91c1c; font-weight: 700; }
        .pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f5f3ff; color: #6d28d9; }
        .pill.credit, .pill.paid { background: #ecfdf5; color: #059669; }
        .pill.debit, .pill.cancelled, .pill.failed { background: #fff1f2; color: #9f1239; }
        .pill.pending { background: #eff6ff; color: #2563eb; }
        @media (max-width: 900px) { .cards-grid, .form-row { grid-template-columns: 1fr; } .page-title { font-size: 32px; } }
        @media (max-width: 700px) { .methods-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; } .methods-extra { grid-template-columns: 1fr; } .method-box { height: 84px; } }
    </style>
@endpush

@push('scripts')
    <script>
        function setAmount(value) {
            document.getElementById('amount').value = value;
        }

        function selectMethod(method) {
            document.getElementById('method').value = method;
            document.querySelectorAll('.method-item[data-method]').forEach(function (item) {
                item.classList.toggle('selected', item.dataset.method === method);
            });
        }
    </script>
@endpush
