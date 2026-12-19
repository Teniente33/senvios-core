@extends('layouts.app')

@section('title', 'Completa el envío · Senvios')

@section('content')

<div class="shipment-page">

    <h1 class="page-title">Completa el envío</h1>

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

    <form id="shipmentForm" method="POST" action="{{ route('shipments.store') }}">
        @csrf

        @if (request('carrier') || request('service'))
            <div class="service-banner">
                <strong>Servicio seleccionado:</strong>
                {{ request('carrier') }} · {{ request('service') }}
                @if (request('price'))
                    · ${{ number_format((float) request('price'), 2) }} MXN
                @endif
            </div>
        @endif

        <input type="hidden" name="quote_number" value="{{ old('quote_number', request('quote')) }}">
        <input type="hidden" name="service_carrier" value="{{ old('service_carrier', request('carrier')) }}">
        <input type="hidden" name="service_name" value="{{ old('service_name', request('service')) }}">

        <div class="people-grid">

            {{-- ══════════ 1. REMITENTE · DIRECCIÓN DE ORIGEN (IZQUIERDA) ══════════ --}}
            <section class="flow-card">
                <div class="flow-head">
                    <div class="flow-title">
                        <span class="flow-icon"><i class="fa-solid fa-building"></i></span>
                        <h2>Remitente · Origen</h2>
                    </div>
                    <button type="button" class="link-clear" onclick="clearSection('sender')">Limpiar datos</button>
                </div>

                <div class="field-block">
                    <label for="sender_saved">Mis direcciones</label>
                    <select id="sender_saved" class="saved-select" onchange="applyAddress('sender', this.value)">
                        <option value="">＋ Nueva dirección (escribe o selecciona una)</option>
                        @foreach ($senderAddresses as $address)
                            <option value="{{ $address->id }}" @selected((string) old('sender_address_id') === (string) $address->id)>
                                {{ $address->name }} — {{ $address->address }} {{ $address->interior }}, {{ $address->colony }}, {{ $address->city }} {{ $address->postal_code }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="sender_address_id" id="sender_address_id" value="{{ old('sender_address_id') }}">
                </div>

                <div class="grid-2">
                    <div>
                        <label>País*</label>
                        <select name="sender_country" id="sender_country">
                            @foreach (['MX' => '🇲🇽 México', 'US' => '🇺🇸 Estados Unidos', 'CA' => '🇨🇦 Canadá', 'CO' => '🇨🇴 Colombia'] as $code => $label)
                                <option value="{{ $code }}" @selected(old('sender_country', 'MX') === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Código postal*</label>
                        <input type="text" name="sender_postal_code" id="sender_postal_code" value="{{ old('sender_postal_code', request('sender_postal_code')) }}" maxlength="10">
                    </div>
                    <div class="full">
                        <label>Calle y número*</label>
                        <input type="text" name="sender_address" id="sender_address" value="{{ old('sender_address') }}">
                    </div>
                    <div>
                        <label>Número interior</label>
                        <input type="text" name="sender_interior" id="sender_interior" value="{{ old('sender_interior') }}">
                    </div>
                    <div>
                        <label>Referencia*</label>
                        <input type="text" name="sender_references" id="sender_references" value="{{ old('sender_references') }}" placeholder="Ej. entre calle 5 y 7">
                    </div>
                    <div>
                        <label>Colonia*</label>
                        <input type="text" name="sender_colony" id="sender_colony" value="{{ old('sender_colony') }}">
                    </div>
                    <div>
                        <label>Ciudad*</label>
                        <input type="text" name="sender_city" id="sender_city" value="{{ old('sender_city') }}">
                    </div>
                    <div>
                        <label>Estado*</label>
                        <input type="text" name="sender_state" id="sender_state" value="{{ old('sender_state') }}">
                    </div>
                    <div>
                        <label>Información adicional</label>
                        <input type="text" name="sender_additional_info" id="sender_additional_info" value="{{ old('sender_additional_info') }}" placeholder="Ej. casa blanca y reja negra.">
                    </div>
                </div>

                <hr class="flow-divider">

                <div class="grid-2">
                    <div class="full">
                        <label>Nombre completo*</label>
                        <input type="text" name="sender_name" id="sender_name" value="{{ old('sender_name') }}" required>
                    </div>
                    <div>
                        <label>Teléfono*</label>
                        <div class="phone-field">
                            <span class="phone-prefix">🇲🇽 +52</span>
                            <input type="text" name="sender_phone" id="sender_phone" value="{{ old('sender_phone') }}" placeholder="123-456-7890">
                        </div>
                    </div>
                    <div>
                        <label>Correo electrónico*</label>
                        <input type="email" name="sender_email" id="sender_email" value="{{ old('sender_email') }}">
                    </div>
                    <div>
                        <label>Empresa</label>
                        <input type="text" name="sender_company" id="sender_company" value="{{ old('sender_company') }}">
                    </div>
                    <div>
                        <label>RFC</label>
                        <input type="text" name="sender_rfc" id="sender_rfc" value="{{ old('sender_rfc') }}" maxlength="20" placeholder="RFC registrado ante el SAT" style="text-transform:uppercase">
                    </div>
                </div>

                <div class="check-list">
                    <label class="check-row">
                        <input type="checkbox" name="save_sender" id="save_sender" value="1" @checked(old('save_sender')) onchange="toggleSave('sender', true)">
                        <span>Guardar en Mis direcciones</span>
                    </label>
                    <label class="check-row muted">
                        <input type="checkbox" name="update_sender" id="update_sender" value="1" @checked(old('update_sender')) disabled onchange="toggleSave('sender', false)">
                        <span>Actualizar dirección</span>
                    </label>
                </div>
            </section>

            {{-- ══════════ 2. DESTINATARIO · DIRECCIÓN DE DESTINO (DERECHA) ══════════ --}}
            <section class="flow-card">
                <div class="flow-head">
                    <div class="flow-title">
                        <span class="flow-icon"><i class="fa-solid fa-house"></i></span>
                        <h2>Destinatario · Destino</h2>
                    </div>
                    <button type="button" class="link-clear" onclick="clearSection('receiver')">Limpiar datos</button>
                </div>

                <div class="receiver-top">
                    <div class="field-block">
                        <label for="receiver_saved">Mis direcciones</label>
                        <select id="receiver_saved" class="saved-select" onchange="applyAddress('receiver', this.value)">
                            <option value="">＋ Nueva dirección (escribe o selecciona una)</option>
                            @foreach ($receiverAddresses as $address)
                                <option value="{{ $address->id }}" @selected((string) old('receiver_address_id') === (string) $address->id)>
                                    {{ $address->name }} — {{ $address->address }} {{ $address->interior }}, {{ $address->colony }}, {{ $address->city }} {{ $address->postal_code }}
                                </option>
                            @endforeach
                        </select>
                        <input type="hidden" name="receiver_address_id" id="receiver_address_id" value="{{ old('receiver_address_id') }}">
                    </div>

                    <div class="delivery-toggle" role="radiogroup" aria-label="Tipo de entrega">
                        <label class="dt-opt">
                            <input type="radio" name="receiver_delivery_type" value="domicilio" @checked(old('receiver_delivery_type', 'domicilio') === 'domicilio')>
                            <span><i class="fa-solid fa-house"></i> Domicilio</span>
                        </label>
                        <label class="dt-opt">
                            <input type="radio" name="receiver_delivery_type" value="sucursal" @checked(old('receiver_delivery_type') === 'sucursal')>
                            <span><i class="fa-solid fa-store"></i> Sucursal (Ocurre)</span>
                        </label>
                    </div>
                </div>

                <div class="grid-2">
                    <div>
                        <label>País*</label>
                        <select name="receiver_country" id="receiver_country">
                            @foreach (['MX' => '🇲🇽 México', 'US' => '🇺🇸 Estados Unidos', 'CA' => '🇨🇦 Canadá', 'CO' => '🇨🇴 Colombia'] as $code => $label)
                                <option value="{{ $code }}" @selected(old('receiver_country', 'MX') === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Código postal*</label>
                        <input type="text" name="receiver_postal_code" id="receiver_postal_code" value="{{ old('receiver_postal_code', request('receiver_postal_code')) }}" maxlength="10">
                    </div>
                    <div class="full">
                        <label>Calle y número*</label>
                        <input type="text" name="receiver_address" id="receiver_address" value="{{ old('receiver_address') }}">
                    </div>
                    <div>
                        <label>Número interior</label>
                        <input type="text" name="receiver_interior" id="receiver_interior" value="{{ old('receiver_interior') }}">
                    </div>
                    <div>
                        <label>Referencia</label>
                        <input type="text" name="receiver_references" id="receiver_references" value="{{ old('receiver_references') }}">
                    </div>
                    <div>
                        <label>Colonia*</label>
                        <input type="text" name="receiver_colony" id="receiver_colony" value="{{ old('receiver_colony') }}">
                    </div>
                    <div>
                        <label>Ciudad*</label>
                        <input type="text" name="receiver_city" id="receiver_city" value="{{ old('receiver_city') }}">
                    </div>
                    <div>
                        <label>Estado*</label>
                        <input type="text" name="receiver_state" id="receiver_state" value="{{ old('receiver_state') }}">
                    </div>
                    <div>
                        <label>Información adicional</label>
                        <input type="text" name="receiver_additional_info" id="receiver_additional_info" value="{{ old('receiver_additional_info') }}" placeholder="Ej. casa blanca y reja negra.">
                    </div>
                </div>

                <hr class="flow-divider">

                <div class="grid-2">
                    <div class="full">
                        <label>Nombre completo*</label>
                        <input type="text" name="receiver_name" id="receiver_name" value="{{ old('receiver_name') }}" required>
                    </div>
                    <div>
                        <label>Teléfono</label>
                        <div class="phone-field">
                            <span class="phone-prefix">🇲🇽 +52</span>
                            <input type="text" name="receiver_phone" id="receiver_phone" value="{{ old('receiver_phone') }}" placeholder="123-456-7890">
                        </div>
                    </div>
                    <div>
                        <label>Correo electrónico</label>
                        <input type="email" name="receiver_email" id="receiver_email" value="{{ old('receiver_email') }}">
                    </div>
                    <div>
                        <label>Empresa</label>
                        <input type="text" name="receiver_company" id="receiver_company" value="{{ old('receiver_company') }}">
                    </div>
                    <div>
                        <label>RFC</label>
                        <input type="text" name="receiver_rfc" id="receiver_rfc" value="{{ old('receiver_rfc') }}" maxlength="20" placeholder="RFC del destinatario (opcional)" style="text-transform:uppercase">
                    </div>
                </div>

                <div class="check-list">
                    <label class="check-row">
                        <input type="checkbox" name="save_receiver" id="save_receiver" value="1" @checked(old('save_receiver')) onchange="toggleSave('receiver', true)">
                        <span>Guardar en Mis direcciones</span>
                    </label>
                    <label class="check-row muted">
                        <input type="checkbox" name="update_receiver" id="update_receiver" value="1" @checked(old('update_receiver')) disabled onchange="toggleSave('receiver', false)">
                        <span>Actualizar dirección</span>
                    </label>
                </div>
            </section>

        </div>

        {{-- ══════════ 3. PAQUETE ══════════ --}}
        <section class="flow-card">
            <div class="flow-head">
                <div class="flow-title">
                    <span class="flow-icon"><i class="fa-solid fa-cube"></i></span>
                    <h2>Paquete</h2>
                </div>
                <button type="button" class="link-clear" onclick="clearPackage()">Limpiar datos</button>
            </div>

            <div class="grid-2">
                <div class="field-block" style="margin-bottom: 0;">
                    <label for="saved_package">Empaque o paquete guardado*</label>
                    <select id="saved_package" class="saved-select" onchange="applyPackage(this.value)">
                        <option value="">Elige un empaque o paquete guardado</option>
                        @foreach ($packages as $package)
                            <option value="{{ $package->id }}" @selected((string) old('package_id') === (string) $package->id)>
                                {{ $package->name }} — {{ $package->length }} × {{ $package->width }} × {{ $package->height }} cm · {{ $package->weight }} kg
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="package_id" id="package_id" value="{{ old('package_id') }}">
                </div>
                <div class="grid-2" style="grid-template-columns: 1fr 1fr; gap: 10px 12px;">
                    <div>
                        <label>Tipo de empaque</label>
                        <select name="package_type" id="package_type">
                            @foreach (['Documento', 'Sobre', 'Paquete', 'Carga ligera', 'Tarima', 'Otro'] as $type)
                                <option value="{{ $type }}" @selected(old('package_type', 'Paquete') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Contenido (Carta Porte)*</label>
                        <input type="text" name="package_content" id="package_content" value="{{ old('package_content') }}" placeholder="Tipo de producto" required>
                    </div>
                </div>
            </div>

            <div class="grid-4">
                <div>
                    <label>Largo*</label>
                    <div class="unit-field">
                        <input type="number" step="0.01" min="1" name="length" id="length" value="{{ old('length', request('length')) }}" required>
                        <span>cm</span>
                    </div>
                </div>
                <div>
                    <label>Ancho*</label>
                    <div class="unit-field">
                        <input type="number" step="0.01" min="1" name="width" id="width" value="{{ old('width', request('width')) }}" required>
                        <span>cm</span>
                    </div>
                </div>
                <div>
                    <label>Alto*</label>
                    <div class="unit-field">
                        <input type="number" step="0.01" min="1" name="height" id="height" value="{{ old('height', request('height')) }}" required>
                        <span>cm</span>
                    </div>
                </div>
                <div>
                    <label>Peso*</label>
                    <div class="unit-field">
                        <input type="number" step="0.01" min="0.1" name="weight" id="weight" value="{{ old('weight', request('weight')) }}" required>
                        <span>kg</span>
                    </div>
                </div>
            </div>

            <div class="check-list">
                <label class="check-row">
                    <input type="checkbox" name="save_package" id="save_package" value="1" @checked(old('save_package')) onchange="toggleSave('package', true)">
                    <span>Guardar en Mis paquetes</span>
                </label>
                <label class="check-row muted">
                    <input type="checkbox" name="update_package" id="update_package" value="1" @checked(old('update_package')) disabled onchange="toggleSave('package', false)">
                    <span>Actualizar paquete</span>
                </label>
            </div>
        </section>

        {{-- ══════════ 4. SEGURO ══════════ --}}
        <section class="flow-card insurance-card">
            <div class="insurance-head">
                <div class="insurance-copy">
                    <div class="flow-title">
                        <span class="flow-icon"><i class="fa-solid fa-shield-halved"></i></span>
                        <h2>SOS Protección</h2>
                    </div>
                    <label class="check-row insured-row">
                        <input type="checkbox" name="insured" id="insured" value="1" @checked(old('insured', '1'))>
                        <span><strong>Envío protegido</strong></span>
                    </label>
                    <p class="insurance-note">SOS Protección se activa automáticamente. Si deseas cambiar esta preferencia, desactiva la casilla. Aplican <a href="#">políticas de uso</a>.</p>
                </div>
                <div class="insurance-value">
                    <label for="declared_value">Valor declarado</label>
                    <div class="money-field">
                        <span>$</span>
                        <input type="number" step="0.01" min="0" name="declared_value" id="declared_value" value="{{ old('declared_value', request('declared_value', 2500)) }}">
                        <span class="money-cur">MXN</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="shipment-actions">
            <a href="{{ route('quotes.create') }}" class="btn-back">Volver a cotizar</a>
            <button type="submit" class="btn-next">Crear envío <i class="fa-solid fa-arrow-right"></i></button>
        </div>

    </form>

</div>

@endsection

@push('styles')
<style>
    .shipment-page { max-width: 1180px; }
    .page-title { font-size: 32px; font-weight: 800; color: #0f172a; margin: 0 0 16px; }
    .alert-error { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; }
    .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
    .service-banner { background: #f5f3ff; border: 1px solid #ddd6fe; color: #1e1b4b; border-radius: 14px; padding: 10px 16px; margin-bottom: 14px; font-size: 13px; }

    .people-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; align-items: start; margin-bottom: 16px; }
    .flow-card { background: #fff; border: 1px solid #e6e9f2; border-radius: 16px; padding: 18px; margin-bottom: 16px; box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 8px 24px rgba(15,23,42,.04); }
    .people-grid .flow-card { margin-bottom: 0; }
    .flow-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 12px; }
    .flow-title { display: flex; align-items: center; gap: 8px; }
    .flow-title h2 { margin: 0; font-size: 15px; font-weight: 800; color: #0f172a; }
    .flow-icon { width: 30px; height: 30px; border-radius: 9px; background: #f1f0ff; color: #6d28d9; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; flex-shrink: 0; }
    .link-clear { border: none; background: transparent; color: #6d28d9; font-weight: 700; font-size: 12px; cursor: pointer; padding: 4px 6px; border-radius: 8px; }
    .link-clear:hover { background: #f1f0ff; }

    .field-block { margin-bottom: 12px; }
    label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px; }
    input[type="text"], input[type="email"], input[type="number"], select {
        width: 100%; height: 40px; border-radius: 10px; border: 1px solid #dfe3ee;
        padding: 0 11px; background: #fff; color: #0f172a; font-size: 13px; font-family: inherit;
    }
    input::placeholder { color: #94a3b8; }
    .saved-select { background: #fff; }

    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 12px; }
    .grid-2 .full { grid-column: span 2; }
    .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 12px; }
    .flow-divider { border: none; border-top: 1px solid #edf0f7; margin: 14px 0; }

    .phone-field, .unit-field, .money-field { display: flex; align-items: center; border: 1px solid #dfe3ee; border-radius: 10px; overflow: hidden; background: #fff; height: 40px; }
    .phone-field input, .unit-field input, .money-field input { border: none; height: 100% !important; border-radius: 0; box-shadow: none !important; }
    .phone-prefix { padding: 0 9px; font-size: 11.5px; font-weight: 700; color: #334155; border-right: 1px solid #e6e9f2; white-space: nowrap; height: 100%; display: inline-flex; align-items: center; gap: 4px; background: #fafbfe; }
    .unit-field span { padding: 0 10px; font-size: 11.5px; color: #94a3b8; font-weight: 600; }
    .money-field > span:first-child { padding-left: 12px; color: #64748b; font-weight: 600; font-size: 13px; }
    .money-cur { padding-right: 12px; font-size: 11.5px; font-weight: 700; color: #64748b; }
    .money-field input { text-align: right; }

    .check-list { display: grid; gap: 8px; margin-top: 12px; }
    .check-row { display: flex; align-items: center; gap: 8px; font-weight: 600; color: #334155; cursor: pointer; margin: 0; font-size: 12.5px; }
    .check-row input[type="checkbox"] { width: 16px; height: 16px; accent-color: #2563eb; margin: 0; }
    .check-row.muted span { color: #94a3b8; }
    .check-row.disabled { cursor: not-allowed; }

    .receiver-top { display: flex; flex-direction: column; gap: 10px; }
    .receiver-top .field-block { margin-bottom: 0; }
    .delivery-toggle { display: inline-flex; background: #f1f3f9; border-radius: 10px; padding: 3px; gap: 3px; margin-bottom: 12px; align-self: flex-start; }
    .dt-opt { margin: 0; cursor: pointer; }
    .dt-opt input { position: absolute; opacity: 0; pointer-events: none; }
    .dt-opt span { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; color: #64748b; }
    .dt-opt input:checked + span { background: #fff; color: #0f172a; box-shadow: 0 1px 3px rgba(15,23,42,.12); }

    .insurance-card { padding: 18px; }
    .insurance-head { display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; align-items: start; }
    .insurance-copy .flow-title { margin-bottom: 10px; }
    .insured-row { margin-bottom: 6px; }
    .insurance-note { margin: 0; font-size: 12px; color: #64748b; line-height: 1.5; }
    .insurance-note a { color: #6d28d9; font-weight: 600; text-decoration: none; }

    .shipment-actions { display: flex; justify-content: space-between; gap: 12px; margin-top: 18px; }
    .btn-back { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 22px; text-decoration: none; color: #64748b; font-weight: 700; font-size: 13.5px; }
    .btn-next { background: #1e3a8a; color: #fff; border: none; border-radius: 10px; padding: 12px 24px; font-weight: 700; font-size: 13.5px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; }
    .btn-next:hover { background: #172f6f; }

    @media (max-width: 900px) {
        .people-grid { grid-template-columns: 1fr; }
        .insurance-head { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .grid-2, .grid-4 { grid-template-columns: 1fr; }
        .grid-2 .full { grid-column: auto; }
        .flow-card { padding: 16px 14px; }
        .shipment-actions { flex-direction: column-reverse; }
        .btn-next, .btn-back { text-align: center; justify-content: center; display: flex; }
    }
</style>
@endpush

@push('scripts')
<script>
'use strict';

const SAVED_ADDRESSES = {
    sender: @json($senderAddresses),
    receiver: @json($receiverAddresses),
};
const SAVED_PACKAGES = @json($packages);

const ADDRESS_FIELDS = ['company', 'phone', 'email', 'rfc', 'delivery_type', 'country', 'address', 'interior', 'postal_code', 'colony', 'city', 'state', 'references', 'additional_info', 'name'];

function setVal(id, value) {
    const el = document.getElementById(id);
    if (!el) return;
    el.value = value ?? '';
}

function applyAddress(prefix, id) {
    const hidden = document.getElementById(prefix + '_address_id');
    const updateBox = document.getElementById('update_' + prefix);
    const saveBox = document.getElementById('save_' + prefix);

    if (!id) {
        hidden.value = '';
        updateBox.disabled = true;
        updateBox.checked = false;
        updateBox.closest('label').classList.add('muted');
        return;
    }

    const addr = (SAVED_ADDRESSES[prefix] || []).find(a => String(a.id) === String(id));
    if (!addr) return;

    ADDRESS_FIELDS.forEach(function (field) {
        const target = field === 'name' ? prefix + '_name' : prefix + '_' + field;
        setVal(target, addr[field]);
    });

    if (prefix === 'receiver' && addr.delivery_type) {
        const radio = document.querySelector('input[name="receiver_delivery_type"][value="' + addr.delivery_type + '"]');
        if (radio) radio.checked = true;
    }

    hidden.value = addr.id;
    updateBox.disabled = false;
    updateBox.closest('label').classList.remove('muted');
    updateBox.checked = false;
    saveBox.checked = false;
}

function clearSection(prefix) {
    setVal(prefix + '_saved', '');
    setVal(prefix + '_address_id', '');
    ADDRESS_FIELDS.forEach(function (field) {
        const target = field === 'name' ? prefix + '_name' : prefix + '_' + field;
        setVal(target, field === 'country' ? 'MX' : '');
    });
    const updateBox = document.getElementById('update_' + prefix);
    updateBox.disabled = true;
    updateBox.checked = false;
    updateBox.closest('label').classList.add('muted');
}

function applyPackage(id) {
    const hidden = document.getElementById('package_id');
    const updateBox = document.getElementById('update_package');
    const saveBox = document.getElementById('save_package');

    if (!id) {
        hidden.value = '';
        updateBox.disabled = true;
        updateBox.checked = false;
        updateBox.closest('label').classList.add('muted');
        return;
    }

    const pkg = (SAVED_PACKAGES || []).find(p => String(p.id) === String(id));
    if (!pkg) return;

    setVal('package_content', pkg.content);
    setVal('package_type', pkg.package_type || 'Paquete');
    setVal('length', pkg.length);
    setVal('width', pkg.width);
    setVal('height', pkg.height);
    setVal('weight', pkg.weight);

    hidden.value = pkg.id;
    updateBox.disabled = false;
    updateBox.closest('label').classList.remove('muted');
    updateBox.checked = false;
    saveBox.checked = false;
}

function clearPackage() {
    setVal('saved_package', '');
    setVal('package_id', '');
    ['package_content', 'length', 'width', 'height', 'weight'].forEach(function (id) { setVal(id, ''); });
    const updateBox = document.getElementById('update_package');
    updateBox.disabled = true;
    updateBox.checked = false;
    updateBox.closest('label').classList.add('muted');
}

function toggleSave(kind, saving) {
    const saveBox = document.getElementById('save_' + kind);
    const updateBox = document.getElementById('update_' + kind);
    if (saving && saveBox.checked) updateBox.checked = false;
    if (!saving && updateBox.checked) saveBox.checked = false;
}

document.addEventListener('DOMContentLoaded', function () {
    ['sender', 'receiver'].forEach(function (prefix) {
        const selected = document.getElementById(prefix + '_saved').value;
        if (selected) applyAddress(prefix, selected);
    });
    const pkg = document.getElementById('saved_package').value;
    if (pkg) applyPackage(pkg);
});
</script>
@endpush
