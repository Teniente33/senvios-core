@extends('layouts.app')

@section('content')

    <div class="wallet-page" id="wallet-top">

        <div class="page-head">
            <div>
                <h1 class="ph-title">Cargos extra</h1>
                <p class="ph-sub">Conoce los cargos adicionales que puede aplicar la paquetería y aprende cómo prevenirlos en próximos envíos. <a href="{{ route('wallet.reports') }}" class="inline-link">Consulta términos y condiciones.</a></p>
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

        <div class="ec-top-grid">
            <div class="card ec-debt-card">
                <div class="ec-debt-head">
                    <span class="ec-debt-label">Deuda total</span>
                    <span class="ec-count-pill">{{ $pendingCount }} {{ $pendingCount === 1 ? 'cargo' : 'cargos' }}</span>
                </div>
                <div class="ec-debt-amount">${{ number_format($debt, 2) }} <small>MXN</small></div>
                <p class="ec-debt-help">Total pendiente de pago de tus cargos extra.</p>
            </div>

            <div class="card ec-info-card">
                <div class="ec-info-icon"><i class="fa-solid fa-circle-question" aria-hidden="true"></i></div>
                <div>
                    <div class="ec-info-head">
                        <h3>Reduce cargos extra</h3>
                        <a href="{{ route('wallet.reports') }}" class="inline-link">Conocer más</a>
                    </div>
                    <p>Son cobros adicionales que la paquetería puede aplicar por diferencias en la información del envío.</p>
                </div>
            </div>
        </div>

        <div class="ec-list-card">
            <div class="ec-list-head">
                <h2>Tus cargos extra</h2>
                <span class="ec-doc-icon" aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>
            </div>

            <form method="GET" action="{{ route('wallet.extra-charges') }}" class="ec-filters">
                <div class="ec-search">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Busca por nombre o número de rastreo" aria-label="Buscar cargo extra">
                    <button type="submit" class="ec-search-btn" aria-label="Buscar"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
                <select name="status" aria-label="Estatus" onchange="this.form.submit()">
                    <option value="">Estatus</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pendiente de pago</option>
                    <option value="paid" @selected(request('status') === 'paid')>Pagado</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelado</option>
                </select>
                <select name="range" aria-label="Historial" onchange="this.form.submit()">
                    <option value="">Historial completo</option>
                    <option value="30" @selected(request('range') === '30')>Últimos 30 días</option>
                    <option value="90" @selected(request('range') === '90')>Últimos 90 días</option>
                </select>
                @if (request()->hasAny(['q', 'status', 'range']) && (request('q') || request('status') || request('range')))
                    <a href="{{ route('wallet.extra-charges') }}" class="ec-clear">Limpiar filtros</a>
                @endif
            </form>

            <div class="ec-summary-line">
                <span>Mostrando {{ $extraCharges->count() }} de {{ $totalCount }}</span>
            </div>

            @forelse ($extraCharges as $charge)
                <article class="ec-item" id="charge-{{ $charge->id }}">
                    <div class="ec-item-head">
                        <div class="ec-item-title">
                            <span class="ec-item-icon"><i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i></span>
                            <strong>{{ $charge->concept }}</strong>
                        </div>
                        <div class="ec-item-head-right">
                            <span class="ec-status {{ $charge->status }}">{{ $charge->statusLabel() }}</span>
                            <button type="button" class="ec-eye" onclick="toggleChargeDetail({{ $charge->id }})" aria-label="Ver detalle del cargo" aria-expanded="false">
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="ec-item-grid">
                        <div>
                            <span class="ec-cell-label">Paquetería</span>
                            <strong>{{ $charge->carrierName() }}</strong>
                            @if ($charge->shipment?->service_name)
                                <small>{{ $charge->shipment->service_name }}</small>
                            @endif
                        </div>
                        <div>
                            <span class="ec-cell-label">Núm. de rastreo</span>
                            <strong class="mono">{{ $charge->shipment?->tracking_number ?? '—' }}</strong>
                        </div>
                        <div>
                            <span class="ec-cell-label">Detección del cargo</span>
                            <strong>{{ $charge->created_at?->format('d/m/Y') ?? '—' }}</strong>
                        </div>
                        <div>
                            <span class="ec-cell-label">Cantidad</span>
                            <strong>${{ number_format((float) $charge->amount, 2) }} MXN</strong>
                        </div>
                    </div>

                    <div class="ec-item-detail" id="chargeDetail{{ $charge->id }}" hidden>
                        <div><span>Folio del cargo</span><strong>#{{ str_pad((string) $charge->id, 6, '0', STR_PAD_LEFT) }}</strong></div>
                        <div><span>Fecha completa</span><strong>{{ $charge->created_at?->format('d/m/Y H:i') ?? '—' }}</strong></div>
                        <div><span>Estado del pago</span><strong>{{ $charge->statusLabel() }}</strong></div>
                        <div><span>Concepto</span><strong>{{ $charge->concept }}</strong></div>
                    </div>
                </article>
            @empty
                <p class="muted pad">Aún no tienes cargos extras registrados.</p>
            @endforelse
        </div>

    </div>

@endsection

@include('wallet.partials.styles')

@push('styles')
<style>
    .inline-link { color: #6d28d9; font-weight: 700; text-decoration: none; }
    .inline-link:hover { text-decoration: underline; }
    .ec-top-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px; }
    .ec-debt-card { display: flex; flex-direction: column; gap: 8px; }
    .ec-debt-head { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .ec-debt-label { font-size: 15px; font-weight: 800; color: #1e1b4b; }
    .ec-count-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; background: #ede9fe; color: #5b21b6; font-size: 12px; font-weight: 700; }
    .ec-debt-amount { font-size: 30px; font-weight: 900; color: #4c1d95; line-height: 1.1; }
    .ec-debt-amount small { font-size: 14px; font-weight: 700; color: #64748b; }
    .ec-debt-help { margin: 0; font-size: 12.5px; color: #64748b; }
    .ec-info-card { display: flex; gap: 14px; align-items: flex-start; }
    .ec-info-icon { width: 44px; height: 44px; border-radius: 14px; background: #ede9fe; color: #6d28d9; display: inline-flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .ec-info-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
    .ec-info-card h3 { margin: 0; font-size: 15px; color: #1e1b4b; }
    .ec-info-card p { margin: 8px 0 0; font-size: 13px; line-height: 1.5; color: #64748b; }
    .ec-list-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 20px; box-shadow: 0 6px 18px rgba(15,23,42,.05); }
    .ec-list-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 14px; }
    .ec-list-head h2 { margin: 0; font-size: 17px; color: #1e1b4b; }
    .ec-doc-icon { width: 36px; height: 36px; border-radius: 50%; border: 1px solid #e2e8f0; display: inline-flex; align-items: center; justify-content: center; color: #475569; }
    .ec-filters { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 14px; }
    .ec-search { position: relative; flex: 1 1 260px; min-width: 0; display: flex; }
    .ec-search input { width: 100%; height: 42px; border-radius: 12px; border: 1px solid #e2e8f0; padding: 0 46px 0 14px; font: inherit; font-size: 13.5px; background: #fff; color: #0f172a; }
    .ec-search-btn { position: absolute; right: 4px; top: 4px; width: 34px; height: 34px; border-radius: 9px; border: none; background: #1e1b4b; color: #fff; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
    .ec-filters select { height: 42px; border-radius: 12px; border: 1px solid #e2e8f0; padding: 0 12px; background: #fff; color: #334155; font: inherit; font-size: 13px; max-width: 100%; }
    .ec-clear { font-size: 12.5px; font-weight: 700; color: #6d28d9; text-decoration: none; }
    .ec-summary-line { display: flex; justify-content: flex-end; font-size: 12.5px; color: #64748b; padding-bottom: 10px; }
    .ec-item { border: 1px solid #e2e8f0; border-radius: 16px; padding: 14px 16px; margin-bottom: 12px; background: #fff; box-shadow: 0 2px 8px rgba(15,23,42,.04); }
    .ec-item:last-child { margin-bottom: 0; }
    .ec-item-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; padding-bottom: 12px; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; }
    .ec-item-title { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .ec-item-icon { width: 32px; height: 32px; border-radius: 10px; background: #eef2ff; color: #4f46e5; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
    .ec-item-title strong { font-size: 14px; color: #1e1b4b; }
    .ec-item-head-right { display: flex; align-items: center; gap: 10px; }
    .ec-status { display: inline-block; padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; }
    .ec-status.pending { background: #fff1f2; color: #be123c; }
    .ec-status.paid { background: #ecfdf5; color: #059669; }
    .ec-status.cancelled { background: #f1f5f9; color: #475569; }
    .ec-eye { width: 34px; height: 34px; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff; color: #334155; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
    .ec-eye:hover { background: #f8fafc; }
    .ec-item-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px 16px; }
    .ec-cell-label { display: block; font-size: 10.5px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; color: #7c3aed; margin-bottom: 4px; }
    .ec-item-grid strong { display: block; font-size: 13.5px; color: #0f172a; word-break: break-word; }
    .ec-item-grid small { display: block; font-size: 11.5px; color: #64748b; margin-top: 2px; }
    .mono { font-family: ui-monospace, monospace; }
    .ec-item-detail { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 18px; margin-top: 12px; padding-top: 12px; border-top: 1px dashed #e2e8f0; }
    .ec-item-detail span { display: block; font-size: 10.5px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; color: #94a3b8; margin-bottom: 2px; }
    .ec-item-detail strong { font-size: 13px; color: #334155; word-break: break-word; }
    @media (max-width: 900px) {
        .ec-top-grid { grid-template-columns: 1fr; }
        .ec-item-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 560px) {
        .ec-list-card { padding: 14px; }
        .ec-filters select { flex: 1 1 calc(50% - 5px); width: auto; }
        .ec-search { flex-basis: 100%; }
        .ec-item-grid { grid-template-columns: 1fr; }
        .ec-item-detail { grid-template-columns: 1fr; }
    }
</style>
@endpush

@push('scripts')
<script>
    function toggleChargeDetail(id) {
        var detail = document.getElementById('chargeDetail' + id);
        var btn = detail ? detail.closest('.ec-item').querySelector('.ec-eye') : null;
        if (!detail) return;
        var open = detail.hidden;
        detail.hidden = !open;
        if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
</script>
@endpush
