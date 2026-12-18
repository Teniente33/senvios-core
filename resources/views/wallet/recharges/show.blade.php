@extends('layouts.app')

@section('content')

    <div class="pay-page">

        <a href="{{ route('wallet.index') }}" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Volver a mi saldo
        </a>

        <span class="section-kicker">// RECARGA · {{ strtoupper($recharge->methodLabel()) }}</span>
        <h1 class="page-title">Orden {{ $recharge->recharge_number }}</h1>
        <p class="subtitle">{{ $recharge->concept }}</p>

        <div id="statusBanner" class="banner {{ $recharge->status }}">
            @if ($recharge->isPaid())
                Recarga confirmada el {{ $recharge->paid_at?->format('d/m/Y H:i') }}. El saldo ya está en tu cartera.
            @elseif ($recharge->status === 'cancelled')
                Esta orden fue cancelada.
            @else
                Esperando tu pago…
            @endif
        </div>

        @if ($recharge->isPending())
            @php($codi = $recharge->codiData())
            <div class="pay-grid">

                <div class="card">
                    <h3>{{ $recharge->isCodi() ? 'Pago con CoDi' : 'Datos para transferir' }}</h3>
                    <p class="muted">
                        @if ($recharge->isCodi())
                            Paga con CoDi desde tu app bancaria usando los datos de abajo.
                        @else
                            Transfiere el monto exacto desde tu banca en línea (SPEI o transferencia bancaria). Usa la referencia en el concepto.
                        @endif
                    </p>

                    @if ($recharge->isCodi())
                        @if (! empty($codi['message']))
                            <div class="codi-box">{{ $codi['message'] }}</div>
                        @endif
                        @if (! empty($codi['qr_url']))
                            <img src="{{ $codi['qr_url'] }}" alt="QR CoDi" class="codi-qr">
                        @endif
                        @if (! empty($codi['codi_url']))
                            <p><a href="{{ $codi['codi_url'] }}" target="_blank" class="btn-sim">Abrir pago CoDi</a></p>
                        @endif
                        @if (! empty($codi['payload']))
                            <div class="data-row">
                                <span>Payload CoDi</span>
                                <strong class="mono">{{ $codi['payload'] }}</strong>
                                <button type="button" class="copy-btn" onclick="copyText({{ json_encode($codi['payload']) }}, this)">Copiar</button>
                            </div>
                        @endif
                    @endif

                    <div class="data-row">
                        <span>Banco / Cuenta</span>
                        <strong>STP · SPEI</strong>
                    </div>
                    <div class="data-row">
                        <span>CLABE</span>
                        <strong class="mono" id="clabe">{{ $recharge->clabe }}</strong>
                        <button type="button" class="copy-btn" onclick="copyText({{ json_encode($recharge->clabe) }}, this)">Copiar</button>
                    </div>
                    <div class="data-row">
                        <span>Referencia</span>
                        <strong class="mono" id="reference">{{ $recharge->reference }}</strong>
                        <button type="button" class="copy-btn" onclick="copyText({{ json_encode($recharge->reference) }}, this)">Copiar</button>
                    </div>
                    <div class="data-row">
                        <span>Monto</span>
                        <strong class="mono" id="amount">${{ number_format((float) $recharge->amount, 2) }} {{ $recharge->currency }}</strong>
                        <button type="button" class="copy-btn" onclick="copyText({{ json_encode(number_format((float) $recharge->amount, 2, '.', '')) }}, this)">Copiar</button>
                    </div>
                    <div class="data-row">
                        <span>Concepto</span>
                        <strong>{{ $recharge->reference }} · {{ $recharge->concept }}</strong>
                    </div>
                    @if ($recharge->expires_at)
                        <div class="data-row">
                            <span>Vigencia</span>
                            <strong>{{ $recharge->expires_at->format('d/m/Y H:i') }}</strong>
                        </div>
                    @endif
                </div>

                <div class="card">
                    <h3>¿Cómo funciona?</h3>
                    <ol>
                        <li>Abre tu app o banca en línea.</li>
                        <li>
                            @if ($recharge->isCodi())
                                Paga con CoDi usando la referencia o el QR.
                            @else
                                Transfiere por SPEI a la CLABE mostrada.
                            @endif
                        </li>
                        <li>Escribe la referencia <strong>{{ $recharge->reference }}</strong> en el concepto.</li>
                        <li>Paga exactamente <strong>${{ number_format((float) $recharge->amount, 2) }} {{ $recharge->currency }}</strong>.</li>
                        <li>Tu saldo se acredita automáticamente cuando STP confirma el pago.</li>
                    </ol>

                    <p class="muted">Esta página se actualiza sola cuando se confirma la recarga.</p>

                    @if (config('services.stp.mode', 'sandbox') !== 'production' && ! app()->environment('production'))
                        <form method="POST" action="{{ route('wallet.recharges.simulate', $recharge) }}" class="sim-form">
                            @csrf
                            <button type="submit" class="btn-sim">
                                <i class="fa-solid fa-flask"></i> Simular pago (solo pruebas)
                            </button>
                        </form>
                    @endif
                </div>

            </div>
        @elseif ($recharge->isPaid())
            <div class="card">
                <p>Saldo acreditado: <strong>${{ number_format((float) $recharge->amount, 2) }} {{ $recharge->currency }}</strong>.</p>
                <p><a href="{{ route('wallet.index') }}" class="btn-primary">Ver mi saldo</a></p>
            </div>
        @endif

    </div>

    <div id="toast" class="toast">Copiado</div>

@endsection

@push('styles')
    <style>
        .pay-page { max-width: 1000px; }
        .back-link { color: #64748b; text-decoration: none; font-weight: 600; }
        .section-kicker { color: #ff6b00; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; display: block; margin-top: 14px; }
        .page-title { font-size: 38px; font-weight: 900; color: #081c3a; margin: 6px 0 4px; }
        .subtitle { color: #64748b; margin: 0 0 16px; }
        .banner { border-radius: 14px; padding: 14px 18px; font-weight: 700; margin-bottom: 18px; }
        .banner.pending { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; }
        .banner.paid { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; }
        .banner.cancelled { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; }
        .pay-grid { display: grid; grid-template-columns: 1.2fr 1fr; gap: 18px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 22px; }
        .card h3 { margin: 0 0 10px; color: #081c3a; }
        .muted { color: #64748b; font-size: 14px; }
        .data-row { display: flex; align-items: center; gap: 10px; padding: 12px 0; border-top: 1px solid #eef2f7; flex-wrap: wrap; }
        .data-row span { width: 120px; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; font-weight: 700; }
        .data-row strong { color: #081c3a; font-size: 15px; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 17px !important; }
        .copy-btn { margin-left: auto; background: #f4f8ee; border: 1px solid #c6df9a; color: #081c3a; border-radius: 8px; padding: 5px 10px; font-weight: 700; cursor: pointer; }
        .codi-box { background: #fff7ed; border: 1px solid #fed7aa; color: #9a3412; border-radius: 12px; padding: 12px 14px; margin-bottom: 12px; font-size: 14px; }
        .codi-qr { max-width: 220px; display: block; margin: 0 auto 14px; border: 1px solid #e2e8f0; border-radius: 12px; }
        ol { padding-left: 20px; color: #334155; font-size: 14px; line-height: 1.7; }
        .sim-form { margin-top: 14px; }
        .btn-primary { display: inline-block; background: #081c3a; color: #fff; border: none; padding: 11px 18px; border-radius: 12px; font-weight: 700; text-decoration: none; }
        .btn-sim { background: #fff7ed; border: 1px solid #fed7aa; color: #c2410c; border-radius: 12px; padding: 11px 16px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; }
        .toast { position: fixed; bottom: 24px; right: 24px; background: #081c3a; color: #fff; padding: 10px 16px; border-radius: 10px; opacity: 0; transition: opacity .2s; pointer-events: none; }
        .toast.show { opacity: 1; }
        @media (max-width: 800px) { .pay-grid { grid-template-columns: 1fr; } .page-title { font-size: 28px; } }
    </style>
@endpush

@push('scripts')
    <script>
        function copyText(text, btn) {
            navigator.clipboard?.writeText(text).catch(() => {});
            const toast = document.getElementById('toast');
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 1400);
        }

        @if ($recharge->isPending())
        (function () {
            const statusUrl = @json(route('wallet.recharges.status', $recharge));

            async function check() {
                try {
                    const res = await fetch(statusUrl, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (data.status !== 'pending') {
                        window.location.reload();
                    }
                } catch (e) {}
            }

            setInterval(check, 8000);
        })();
        @endif
    </script>
@endpush
