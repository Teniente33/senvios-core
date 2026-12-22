@extends('layouts.app')

@section('content')

    @include('partials.table-styles')

    <div class="wallet-page" id="wallet-top">

        <div class="page-head">
            <div>
                <h1 class="ph-title">Recolecciones</h1>
                <p class="ph-sub">Agenda la recolección de un envío existente en tu domicilio.</p>
            </div>
            <div class="ph-actions">
                <button type="button" class="btn-primary" onclick="openPickupModal()"><i class="fa-solid fa-plus"></i> Nueva recolección</button>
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

        {{-- Modal Nueva recolección --}}
        <div class="pk-overlay" id="pickupModal" aria-hidden="true">
            <div class="pk-modal" role="dialog" aria-modal="true" aria-labelledby="pickupModalTitle">
                <div class="pk-head">
                    <h3 id="pickupModalTitle">Nueva recolección</h3>
                    <button type="button" class="pk-close" onclick="closePickupModal()" aria-label="Cerrar"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form method="POST" action="{{ route('wallet.pickups.store') }}" id="pickupForm">
                    @csrf

                    <label for="pickupSearch">Número de guía o folio</label>
                    <div class="pk-search-row">
                        <input type="text" id="pickupSearch" placeholder="Ej. SNVABC123456 o folio de cotización" autocomplete="off">
                        <button type="button" class="btn-primary pk-search-btn" id="pickupSearchBtn"><i class="fa-solid fa-magnifying-glass"></i> Buscar</button>
                    </div>
                    <div class="pk-result" id="pickupResult" hidden></div>

                    <label for="pickupShipment" style="margin-top:12px;">Envío (solo pendientes de recolección)</label>
                    <select name="shipment_id" id="pickupShipment" required>
                        <option value="">Selecciona un envío</option>
                        @foreach ($shipments as $shipment)
                            @php
                                $folio = $shipment->quote?->quote_number;
                            @endphp
                            <option value="{{ $shipment->id }}"
                                data-tracking="{{ $shipment->tracking_number }}"
                                data-folio="{{ $folio }}"
                                data-service="{{ $shipment->service_name }}"
                                data-street="{{ $shipment->sender_address }}"
                                data-number="{{ $shipment->sender_interior }}"
                                data-postal="{{ $shipment->sender_postal_code }}"
                                data-colony="{{ $shipment->sender_colony }}"
                                data-city="{{ $shipment->sender_city }}"
                                data-state="{{ $shipment->sender_state }}"
                                data-contact="{{ $shipment->sender_name }}"
                                data-phone="{{ $shipment->sender_phone }}"
                                data-weight="{{ $shipment->weight }}"
                                @selected((string) old('shipment_id') === (string) $shipment->id)>
                                {{ $shipment->tracking_number ?? $shipment->id }} — {{ $shipment->receiver_name }} ({{ $shipment->receiver_city }})
                            </option>
                        @endforeach
                    </select>
                    @if ($shipments->isEmpty())
                        <p class="muted" style="margin-top:6px;font-size:12px;">No hay envíos pendientes de recolección.</p>
                    @endif

                    <label style="margin-top:14px;">Dirección de recolección</label>
                    <div class="pk-grid-3">
                        <input type="text" name="street" id="pk_street" placeholder="Calle" value="{{ old('street') }}" required>
                        <input type="text" name="number" id="pk_number" placeholder="Número" value="{{ old('number') }}">
                        <input type="text" name="postal_code" id="pk_postal_code" placeholder="CP" value="{{ old('postal_code') }}" maxlength="10" required>
                    </div>
                    <div class="pk-grid-3">
                        <input type="text" name="colony" id="pk_colony" placeholder="Colonia" value="{{ old('colony') }}" required>
                        <input type="text" name="city" id="pk_city" placeholder="Ciudad" value="{{ old('city') }}" required>
                        <input type="text" name="state" id="pk_state" placeholder="Estado" value="{{ old('state') }}" required>
                    </div>

                    <label style="margin-top:14px;">Contacto</label>
                    <div class="pk-grid-2">
                        <input type="text" name="contact_name" id="pk_contact_name" placeholder="Nombre" value="{{ old('contact_name') }}" required>
                        <input type="text" name="contact_phone" id="pk_contact_phone" placeholder="Teléfono" value="{{ old('contact_phone') }}">
                    </div>

                    <label style="margin-top:14px;">Fecha y horario de recolección *</label>
                    <div class="pk-grid-3">
                        <input type="date" name="scheduled_date" value="{{ old('scheduled_date', now()->format('Y-m-d')) }}" min="{{ now()->format('Y-m-d') }}" required>
                        <input type="time" name="preferred_time" value="{{ old('preferred_time') }}" aria-label="Hora desde">
                        <input type="time" name="time_to" value="{{ old('time_to') }}" aria-label="Hora hasta">
                    </div>
                    <p class="muted" style="margin:4px 0 0;font-size:11px;">Fecha | Desde | Hasta</p>

                    <div class="pk-multi">
                        <label class="pk-check-row" for="pk_multiple">
                            <input type="checkbox" name="multiple_packages" id="pk_multiple" value="1" @checked(old('multiple_packages'))>
                            <span>
                                <strong>Esta recolección incluye más de un paquete</strong>
                                <small>Marca esta opción si el chofer va a recoger varios bultos del mismo origen. La paquetería recibe el número de piezas + peso total y registra la recolección sobre esta guía como referencia. Todos los bultos deben salir de la misma dirección.</small>
                            </span>
                        </label>
                        <div class="pk-grid-2" style="margin-top:10px;">
                            <div>
                                <label for="pk_packages">Paquetes</label>
                                <input type="number" name="packages" id="pk_packages" min="1" max="999" value="{{ old('packages', 1) }}" required>
                            </div>
                            <div>
                                <label for="pk_weight">Peso total (kg)</label>
                                <input type="number" name="weight" id="pk_weight" step="0.01" min="0.01" value="{{ old('weight', 0.5) }}" required>
                            </div>
                        </div>
                    </div>

                    <label for="pk_references" style="margin-top:12px;">Referencias</label>
                    <input type="text" name="references" id="pk_references" placeholder="Ej. entre calle 5 y 7, casa blanca" value="{{ old('references') }}">

                    <div class="pk-actions">
                        <button type="button" class="btn-light" onclick="closePickupModal()">Cancelar</button>
                        <button type="submit" class="btn-primary">Agendar recolección</button>
                    </div>
                </form>
            </div>
        </div>

        <form method="GET" action="{{ route('wallet.pickups') }}" class="table-toolbar" style="margin-top:14px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por folio o guía..." class="search-input">
            <div class="table-filters">
                <select name="carrier">
                    <option value="">Paquetería</option>
                    @foreach ($carriers as $c)
                        <option value="{{ $c }}" @selected(request('carrier') === $c)>{{ $c }}</option>
                    @endforeach
                </select>
                <select name="status">
                    <option value="">Estado</option>
                    @foreach (['scheduled','confirmed','in_progress','collected','cancelled','failed','requires_attention'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                    @endforeach
                </select>
                @include('partials.date-range-filter')
                <select name="per_page">
                    @foreach ([10,25,50,100] as $pp)
                        <option value="{{ $pp }}" @selected((int)request('per_page',10) === $pp)>{{ $pp }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-compact primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
            <a href="{{ route('wallet.pickups') }}" class="btn-compact"><i class="fa-solid fa-xmark"></i> Limpiar</a>
            <a href="{{ route('wallet.pickups.export', request()->query()) }}" class="btn-compact"><i class="fa-solid fa-download"></i> CSV</a>
        </form>

        <div class="table-card" style="margin-top:14px; overflow-x:auto;">
            @if ($pickups->isEmpty())
                <div class="empty-state-pro">
                    <i class="fa-solid fa-truck-pickup"></i>
                    <h3>No tienes recolecciones programadas</h3>
                    <p>Agenda una recolección para un envío existente.</p>
                </div>
            @else
                <table class="senvios-table">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Fecha de recolección</th>
                            <th>Horario</th>
                            <th>Paquetería</th>
                            <th>Número de guía</th>
                            <th>Paquetes</th>
                            <th>Dirección</th>
                            <th>Estado</th>
                            <th>Incidencias</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pickups as $pickup)
                            @php
                                $incCount = $pickup->shipment?->incidents?->count() ?? 0;
                            @endphp
                            <tr>
                                <td><strong>REC-{{ str_pad($pickup->id, 6, '0', STR_PAD_LEFT) }}</strong></td>
                                <td>{{ $pickup->scheduled_date?->format('d/m/Y') }}</td>
                                <td>{{ $pickup->preferred_time ?: '—' }}</td>
                                <td>{{ $pickup->shipment?->service_name ?? '—' }}</td>
                                <td>{{ $pickup->shipment?->tracking_number ?? '—' }}</td>
                                <td>{{ $pickup->packages }}@if ($pickup->weight) · {{ rtrim(rtrim(number_format((float) $pickup->weight, 2, '.', ''), '0'), '.') }} kg @endif</td>
                                <td title="{{ $pickup->address }}">{{ \Illuminate\Support\Str::limit($pickup->address, 30) }}</td>
                                <td><span class="pill {{ $pickup->status }}">{{ $pickup->status }}</span></td>
                                <td>
                                    @if ($incCount > 0)
                                        <a href="{{ route('incidents.index') }}" class="btn-compact">{{ $incCount }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="actions">
                                    <div class="ctx-menu">
                                        <button type="button" class="ctx-trigger" onclick="toggleCtx(this)"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                                        <div class="ctx-dropdown">
                                            @if ($pickup->shipment)
                                                <a href="{{ route('shipments.show', $pickup->shipment) }}">Ver detalles</a>
                                                <a href="{{ route('shipments.show', $pickup->shipment) }}">Consultar guía</a>
                                            @endif
                                            <form method="POST" action="{{ route('wallet.pickups.destroy', $pickup) }}" onsubmit="return confirm('¿Cancelar recolección?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit">Cancelar</button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mobile-cards">
                    @foreach ($pickups as $pickup)
                        <div class="mobile-card">
                            <div class="mc-row"><span class="mc-label">Folio</span><span>REC-{{ str_pad($pickup->id,6,'0',STR_PAD_LEFT) }}</span></div>
                            <div class="mc-row"><span class="mc-label">Fecha</span><span>{{ $pickup->scheduled_date?->format('d/m/Y') }}</span></div>
                            <div class="mc-row"><span class="mc-label">Horario</span><span>{{ $pickup->preferred_time ?: '—' }}</span></div>
                            <div class="mc-row"><span class="mc-label">Paquetería</span><span>{{ $pickup->shipment?->service_name ?? '—' }}</span></div>
                            <div class="mc-row"><span class="mc-label">Guía</span><span>{{ $pickup->shipment?->tracking_number ?? '—' }}</span></div>
                            <div class="mc-row"><span class="mc-label">Paquetes</span><span>{{ $pickup->packages }}@if ($pickup->weight) · {{ rtrim(rtrim(number_format((float) $pickup->weight, 2, '.', ''), '0'), '.') }} kg @endif</span></div>
                            <div class="mc-row"><span class="mc-label">Dirección</span><span>{{ $pickup->address }}</span></div>
                            <div class="mc-row"><span class="mc-label">Estado</span><span class="pill {{ $pickup->status }}">{{ $pickup->status }}</span></div>
                            <div style="margin-top:10px;">
                                <form method="POST" action="{{ route('wallet.pickups.destroy', $pickup) }}" onsubmit="return confirm('¿Cancelar recolección?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-light">Cancelar</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pagination-bar">
                    <div>Mostrando {{ $pickups->firstItem() }}–{{ $pickups->lastItem() }} de {{ $pickups->total() }}</div>
                    <div>{{ $pickups->links() }}</div>
                </div>
            @endif
        </div>

    </div>

@endsection

@include('wallet.partials.styles')

@push('styles')
<style>
    .pk-overlay { position: fixed; inset: 0; background: rgba(15,23,42,.55); display: none; align-items: flex-start; justify-content: center; padding: 24px 14px; overflow-y: auto; z-index: 1000; }
    .pk-overlay.open { display: flex; }
    .pk-modal { background: #fff; border-radius: 16px; width: 100%; max-width: 640px; padding: 20px; box-shadow: 0 24px 60px rgba(15,23,42,.25); margin: auto; }
    .pk-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
    .pk-head h3 { margin: 0; font-size: 18px; font-weight: 800; color: #0f172a; }
    .pk-close { border: 1px solid #e2e8f0; background: #fff; border-radius: 10px; width: 36px; height: 36px; cursor: pointer; color: #334155; font-size: 16px; }
    .pk-modal label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px; }
    .pk-modal input[type="text"], .pk-modal input[type="number"], .pk-modal input[type="date"], .pk-modal input[type="time"], .pk-modal select {
        width: 100%; height: 40px; border-radius: 10px; border: 1px solid #dfe3ee; padding: 0 11px; background: #fff; color: #0f172a; font-size: 13px; font-family: inherit;
    }
    .pk-search-row { display: flex; gap: 8px; }
    .pk-search-row input { flex: 1; min-width: 0; }
    .pk-search-btn { white-space: nowrap; display: inline-flex; align-items: center; gap: 6px; }
    .pk-result { margin-top: 10px; border-radius: 10px; padding: 10px 12px; font-size: 13px; line-height: 1.35; }
    .pk-result.ok { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
    .pk-result.err { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; }
    .pk-result small { display: block; font-size: 12px; opacity: .9; margin-top: 2px; }
    .pk-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .pk-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; margin-bottom: 8px; }
    .pk-grid-2 > *, .pk-grid-3 > * { min-width: 0; }
    .pk-multi { margin-top: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; }
    .pk-modal .pk-check-row { display: flex; gap: 10px; align-items: flex-start; cursor: pointer; margin: 0; }
    .pk-check-row input[type="checkbox"] { width: 18px; height: 18px; margin-top: 2px; flex-shrink: 0; accent-color: #4f46e5; }
    .pk-check-row strong { display: block; font-size: 13px; color: #0f172a; }
    .pk-check-row small { display: block; font-weight: 500; font-size: 11.5px; color: #64748b; margin-top: 3px; line-height: 1.4; }
    .pk-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; }
    @media (max-width: 600px) {
        .pk-grid-3 { grid-template-columns: 1fr; }
        .pk-grid-2 { grid-template-columns: 1fr; }
    }
</style>
@endpush

@push('scripts')
<script>
'use strict';
window.openPickupModal = function () {
    const modal = document.getElementById('pickupModal');
    if (!modal) return;
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    const search = document.getElementById('pickupSearch');
    if (search) search.focus();
};
window.closePickupModal = function () {
    const modal = document.getElementById('pickupModal');
    if (!modal) return;
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
};
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('pickupModal');
    if (!modal) return;
    const select = document.getElementById('pickupShipment');
    const search = document.getElementById('pickupSearch');
    const searchBtn = document.getElementById('pickupSearchBtn');
    const result = document.getElementById('pickupResult');
    const multi = document.getElementById('pk_multiple');
    const packages = document.getElementById('pk_packages');
    const weight = document.getElementById('pk_weight');
    const fields = {
        street: 'pk_street', number: 'pk_number', postal_code: 'pk_postal_code',
        colony: 'pk_colony', city: 'pk_city', state: 'pk_state',
        contact_name: 'pk_contact_name', contact_phone: 'pk_contact_phone'
    };

    function showResult(ok, title, detail) {
        if (!result) return;
        result.hidden = false;
        result.className = 'pk-result ' + (ok ? 'ok' : 'err');
        result.textContent = '';
        const strong = document.createElement('strong');
        strong.textContent = title;
        result.appendChild(strong);
        if (detail) {
            const small = document.createElement('small');
            small.textContent = detail;
            result.appendChild(small);
        }
    }

    function fillFromShipment() {
        const opt = select.options[select.selectedIndex];
        if (!opt || !opt.value) return;
        const map = {
            street: opt.dataset.street, number: opt.dataset.number,
            postal_code: opt.dataset.postal, colony: opt.dataset.colony,
            city: opt.dataset.city, state: opt.dataset.state,
            contact_name: opt.dataset.contact, contact_phone: opt.dataset.phone
        };
        Object.keys(fields).forEach(function (key) {
            const el = document.getElementById(fields[key]);
            if (el && !el.value) el.value = map[key] || '';
        });
        if (weight && opt.dataset.weight && !weight.dataset.touched) {
            weight.value = opt.dataset.weight;
        }
        showResult(true, 'Envío encontrado', (opt.dataset.service || '') + ' — ' + (opt.dataset.tracking || ''));
    }

    function syncPackages() {
        if (!multi || !packages) return;
        if (multi.checked) {
            packages.min = '2';
            if (parseInt(packages.value, 10) < 2) packages.value = 2;
        } else {
            packages.min = '1';
            packages.value = 1;
        }
    }

    function doSearch() {
        const q = (search.value || '').trim().toLowerCase();
        if (!q) { search.focus(); return; }
        const options = Array.from(select.options).filter(function (o) { return o.value; });
        const match = options.find(function (o) {
            const t = (o.dataset.tracking || '').toLowerCase();
            const f = (o.dataset.folio || '').toLowerCase();
            return t === q || f === q || o.value === q;
        }) || options.find(function (o) {
            const t = (o.dataset.tracking || '').toLowerCase();
            const f = (o.dataset.folio || '').toLowerCase();
            return t.indexOf(q) !== -1 || (f && f.indexOf(q) !== -1);
        });
        if (match) {
            select.value = match.value;
            select.dispatchEvent(new Event('change'));
        } else {
            select.value = '';
            showResult(false, 'Envío no encontrado', 'No hay un envío pendiente de recolección con esa guía o folio. Revisa que no esté en tránsito o entregado.');
        }
    }

    if (searchBtn) searchBtn.addEventListener('click', doSearch);
    if (search) search.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); doSearch(); }
    });
    select.addEventListener('change', function () {
        if (select.value) fillFromShipment();
        else if (result) result.hidden = true;
    });
    if (multi) multi.addEventListener('change', syncPackages);
    if (weight) weight.addEventListener('input', function () { weight.dataset.touched = '1'; });
    modal.addEventListener('click', function (e) { if (e.target === modal) window.closePickupModal(); });
    syncPackages();
    @if (old('shipment_id'))
        if (select.value) fillFromShipment();
    @endif
    @if ($errors->any())
        window.openPickupModal();
    @endif
});
</script>
@endpush