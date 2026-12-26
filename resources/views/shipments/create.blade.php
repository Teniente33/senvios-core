@extends('layouts.app')

@section('title', 'Crear envío · Senvios')

@section('content')

<div class="shipment-page">

    <div class="page-head">
        <div>
            <h1 class="ph-title">Crear envío</h1>
            <p class="ph-sub">Completa los datos de origen y destino para generar tu guía.</p>
        </div>
        <div class="ph-actions">
            <a href="{{ route('quotes.create') }}" class="ph-btn" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="fa-solid fa-arrow-left"></i> Atrás</a>
        </div>
    </div>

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
        <input type="hidden" name="shipment_type" id="shipment_type" value="{{ old('shipment_type', $shipmentType) }}">
        <input type="hidden" name="receiver_delivery_type" id="receiver_delivery_type" value="{{ old('receiver_delivery_type', $deliveryType) }}">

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

                <div class="contact-box addr-box">
                <div class="contact-box-title"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Dirección de origen</div>
                <div class="field-block">
                    <label>Mis direcciones</label>
                    <button type="button" class="saved-picker" onclick="openAddressModal('sender')">
                        <span class="saved-picker-label" id="sender_saved_label">Seleccionar dirección guardada</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <input type="hidden" name="sender_address_id" id="sender_address_id" value="{{ old('sender_address_id') }}">
                </div>

                <div class="grid-2">
                    <div>
                        <label>País*</label>
                        <select name="sender_country" id="sender_country" autocomplete="country">
                            @foreach (['MX' => '🇲🇽 México', 'US' => '🇺🇸 Estados Unidos', 'CA' => '🇨🇦 Canadá', 'CO' => '🇨🇴 Colombia'] as $code => $label)
                                <option value="{{ $code }}" @selected(old('sender_country', 'MX') === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Código postal*</label>
                        <input type="text" name="sender_postal_code" id="sender_postal_code" value="{{ old('sender_postal_code', request('sender_postal_code')) }}" maxlength="10" inputmode="numeric" autocomplete="postal-code" @if($errors->has('sender_postal_code')) aria-invalid="true" aria-describedby="sender_postal_code-error" @endif>
                        <div class="cp-status idle" id="sender_cp_status"><span class="cp-spin"></span><span id="sender_cp_message"></span></div>
                    </div>
                    <div class="full">
                        <label>Calle y número*</label>
                        <input type="text" name="sender_address" id="sender_address" value="{{ old('sender_address') }}" autocomplete="street-address" @if($errors->has('sender_address')) aria-invalid="true" aria-describedby="sender_address-error" @endif>
                    </div>
                    <div>
                        <label>Número interior</label>
                        <input type="text" name="sender_interior" id="sender_interior" value="{{ old('sender_interior') }}" autocomplete="address-line2" @if($errors->has('sender_interior')) aria-invalid="true" aria-describedby="sender_interior-error" @endif>
                    </div>
                    <div>
                        <label>Referencia*</label>
                        <input type="text" name="sender_references" id="sender_references" value="{{ old('sender_references') }}" placeholder="Ej. entre calle 5 y 7" autocomplete="off" @if($errors->has('sender_references')) aria-invalid="true" aria-describedby="sender_references-error" @endif>
                    </div>
                    <div>
                        <label>Colonia*</label>
                        <input type="text" name="sender_colony" id="sender_colony" value="{{ old('sender_colony', request('sender_colony')) }}" autocomplete="address-level3" @if($errors->has('sender_colony')) aria-invalid="true" aria-describedby="sender_colony-error" @endif>
                        <div class="cp-colonies" id="sender_cp_colonies"></div>
                    </div>
                    <div>
                        <label>Ciudad*</label>
                        <input type="text" name="sender_city" id="sender_city" value="{{ old('sender_city') }}" autocomplete="address-level2" @if($errors->has('sender_city')) aria-invalid="true" aria-describedby="sender_city-error" @endif>
                    </div>
                    <div>
                        <label>Estado*</label>
                        <input type="text" name="sender_state" id="sender_state" value="{{ old('sender_state') }}" autocomplete="address-level1" @if($errors->has('sender_state')) aria-invalid="true" aria-describedby="sender_state-error" @endif>
                    </div>
                    <div>
                        <label>Información adicional</label>
                        <input type="text" name="sender_additional_info" id="sender_additional_info" value="{{ old('sender_additional_info') }}" placeholder="Ej. casa blanca y reja negra." autocomplete="off" @if($errors->has('sender_additional_info')) aria-invalid="true" aria-describedby="sender_additional_info-error" @endif>
                    </div>
                </div>
                </div>

                <div class="contact-box">
                <div class="contact-box-title"><i class="fa-solid fa-address-card" aria-hidden="true"></i> Datos de contacto del remitente</div>
                <div class="grid-2">
                    <div class="full">
                        <label>Nombre completo*</label>
                        <input type="text" name="sender_name" id="sender_name" value="{{ old('sender_name', auth()->user()?->name) }}" autocomplete="name" required @if($errors->has('sender_name')) aria-invalid="true" aria-describedby="sender_name-error" @endif>
                    </div>
                    <div>
                        <label>Teléfono*</label>
                        <div class="phone-field">
                            <span class="phone-prefix">🇲🇽 +52</span>
                            <input type="text" name="sender_phone" id="sender_phone" value="{{ old('sender_phone', auth()->user()?->phone) }}" placeholder="123-456-7890" inputmode="tel" autocomplete="tel-national" @if($errors->has('sender_phone')) aria-invalid="true" aria-describedby="sender_phone-error" @endif>
                        </div>
                    </div>
                    <div>
                        <label>Correo electrónico*</label>
                        <input type="email" name="sender_email" id="sender_email" value="{{ old('sender_email', auth()->user()?->email) }}" autocomplete="email" @if($errors->has('sender_email')) aria-invalid="true" aria-describedby="sender_email-error" @endif>
                    </div>
                    <div>
                        <label>Empresa</label>
                        <input type="text" name="sender_company" id="sender_company" value="{{ old('sender_company', auth()->user()?->company) }}" autocomplete="organization" @if($errors->has('sender_company')) aria-invalid="true" aria-describedby="sender_company-error" @endif>
                    </div>
                    <div>
                        <label>RFC</label>
                        <input type="text" name="sender_rfc" id="sender_rfc" value="{{ old('sender_rfc') }}" maxlength="20" placeholder="RFC registrado ante el SAT" style="text-transform:uppercase" autocomplete="off" @if($errors->has('sender_rfc')) aria-invalid="true" aria-describedby="sender_rfc-error" @endif>
                    </div>
                </div>
                </div>

                <div class="check-list">
                    <label class="check-row">
                        <input type="checkbox" name="save_sender" id="save_sender" value="1" @checked(old('save_sender')) onchange="toggleSave('sender', true)" @if($errors->has('save_sender')) aria-invalid="true" aria-describedby="save_sender-error" @endif>
                        <span>Guardar en Mis direcciones</span>
                    </label>
                    <label class="check-row muted">
                        <input type="checkbox" name="update_sender" id="update_sender" value="1" @checked(old('update_sender')) disabled onchange="toggleSave('sender', false)" @if($errors->has('update_sender')) aria-invalid="true" aria-describedby="update_sender-error" @endif>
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

                <div class="contact-box addr-box">
                <div class="contact-box-title"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Dirección de destino</div>
                <div class="field-block">
                    <label>Mis direcciones</label>
                    <button type="button" class="saved-picker" onclick="openAddressModal('receiver')">
                        <span class="saved-picker-label" id="receiver_saved_label">Seleccionar dirección guardada</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                    <input type="hidden" name="receiver_address_id" id="receiver_address_id" value="{{ old('receiver_address_id') }}">
                </div>

                <div class="grid-2">
                    <div>
                        <label>País*</label>
                        <select name="receiver_country" id="receiver_country" autocomplete="country">
                            @foreach (['MX' => '🇲🇽 México', 'US' => '🇺🇸 Estados Unidos', 'CA' => '🇨🇦 Canadá', 'CO' => '🇨🇴 Colombia'] as $code => $label)
                                <option value="{{ $code }}" @selected(old('receiver_country', 'MX') === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Código postal*</label>
                        <input type="text" name="receiver_postal_code" id="receiver_postal_code" value="{{ old('receiver_postal_code', request('receiver_postal_code')) }}" maxlength="10" inputmode="numeric" autocomplete="postal-code" @if($errors->has('receiver_postal_code')) aria-invalid="true" aria-describedby="receiver_postal_code-error" @endif>
                        <div class="cp-status idle" id="receiver_cp_status"><span class="cp-spin"></span><span id="receiver_cp_message"></span></div>
                    </div>
                    <div class="full">
                        <label>Calle y número*</label>
                        <input type="text" name="receiver_address" id="receiver_address" value="{{ old('receiver_address') }}" autocomplete="street-address" @if($errors->has('receiver_address')) aria-invalid="true" aria-describedby="receiver_address-error" @endif>
                    </div>
                    <div>
                        <label>Número interior</label>
                        <input type="text" name="receiver_interior" id="receiver_interior" value="{{ old('receiver_interior') }}" autocomplete="address-line2" @if($errors->has('receiver_interior')) aria-invalid="true" aria-describedby="receiver_interior-error" @endif>
                    </div>
                    <div>
                        <label>Referencia</label>
                        <input type="text" name="receiver_references" id="receiver_references" value="{{ old('receiver_references') }}" autocomplete="off" @if($errors->has('receiver_references')) aria-invalid="true" aria-describedby="receiver_references-error" @endif>
                    </div>
                    <div>
                        <label>Colonia*</label>
                        <input type="text" name="receiver_colony" id="receiver_colony" value="{{ old('receiver_colony', request('receiver_colony')) }}" autocomplete="address-level3" @if($errors->has('receiver_colony')) aria-invalid="true" aria-describedby="receiver_colony-error" @endif>
                        <div class="cp-colonies" id="receiver_cp_colonies"></div>
                    </div>
                    <div>
                        <label>Ciudad*</label>
                        <input type="text" name="receiver_city" id="receiver_city" value="{{ old('receiver_city') }}" autocomplete="address-level2" @if($errors->has('receiver_city')) aria-invalid="true" aria-describedby="receiver_city-error" @endif>
                    </div>
                    <div>
                        <label>Estado*</label>
                        <input type="text" name="receiver_state" id="receiver_state" value="{{ old('receiver_state') }}" autocomplete="address-level1" @if($errors->has('receiver_state')) aria-invalid="true" aria-describedby="receiver_state-error" @endif>
                    </div>
                    <div>
                        <label>Información adicional</label>
                        <input type="text" name="receiver_additional_info" id="receiver_additional_info" value="{{ old('receiver_additional_info') }}" placeholder="Ej. casa blanca y reja negra." autocomplete="off" @if($errors->has('receiver_additional_info')) aria-invalid="true" aria-describedby="receiver_additional_info-error" @endif>
                    </div>
                </div>
                </div>

                <div class="contact-box">
                <div class="contact-box-title"><i class="fa-solid fa-address-card" aria-hidden="true"></i> Datos de contacto del destinatario</div>
                <div class="grid-2">
                    <div class="full">
                        <label>Nombre completo*</label>
                        <input type="text" name="receiver_name" id="receiver_name" value="{{ old('receiver_name') }}" autocomplete="name" required @if($errors->has('receiver_name')) aria-invalid="true" aria-describedby="receiver_name-error" @endif>
                    </div>
                    <div>
                        <label>Teléfono</label>
                        <div class="phone-field">
                            <span class="phone-prefix">🇲🇽 +52</span>
                            <input type="text" name="receiver_phone" id="receiver_phone" value="{{ old('receiver_phone') }}" placeholder="123-456-7890" inputmode="tel" autocomplete="tel-national" @if($errors->has('receiver_phone')) aria-invalid="true" aria-describedby="receiver_phone-error" @endif>
                        </div>
                    </div>
                    <div>
                        <label>Correo electrónico</label>
                        <input type="email" name="receiver_email" id="receiver_email" value="{{ old('receiver_email') }}" autocomplete="email" @if($errors->has('receiver_email')) aria-invalid="true" aria-describedby="receiver_email-error" @endif>
                    </div>
                    <div>
                        <label>Empresa</label>
                        <input type="text" name="receiver_company" id="receiver_company" value="{{ old('receiver_company') }}" autocomplete="organization" @if($errors->has('receiver_company')) aria-invalid="true" aria-describedby="receiver_company-error" @endif>
                    </div>
                    <div>
                        <label>RFC</label>
                        <input type="text" name="receiver_rfc" id="receiver_rfc" value="{{ old('receiver_rfc') }}" maxlength="20" placeholder="RFC del destinatario (opcional)" style="text-transform:uppercase" autocomplete="off" @if($errors->has('receiver_rfc')) aria-invalid="true" aria-describedby="receiver_rfc-error" @endif>
                    </div>
                </div>
                </div>

                <div class="check-list">
                    <label class="check-row">
                        <input type="checkbox" name="save_receiver" id="save_receiver" value="1" @checked(old('save_receiver')) onchange="toggleSave('receiver', true)" @if($errors->has('save_receiver')) aria-invalid="true" aria-describedby="save_receiver-error" @endif>
                        <span>Guardar en Mis direcciones</span>
                    </label>
                    <label class="check-row muted">
                        <input type="checkbox" name="update_receiver" id="update_receiver" value="1" @checked(old('update_receiver')) disabled onchange="toggleSave('receiver', false)" @if($errors->has('update_receiver')) aria-invalid="true" aria-describedby="update_receiver-error" @endif>
                        <span>Actualizar dirección</span>
                    </label>
                </div>
            </section>

        </div>

        {{-- ══════════ 3. PAQUETE ══════════ --}}
        <section class="flow-card highlight-card">
            <div class="flow-head">
                <div class="flow-title">
                    <span class="flow-icon"><i class="fa-solid fa-cube"></i></span>
                    <h2>Paquete</h2>
                </div>
                <button type="button" class="link-clear" onclick="clearPackage()">Limpiar datos</button>
            </div>

            <div class="field-block">
                <label for="saved_package">Productos guardados</label>
                <select id="saved_package" class="saved-select" onchange="applyPackage(this.value)">
                    <option value="">Elige un paquete guardado</option>
                    @foreach ($packages as $package)
                        <option value="{{ $package->id }}" @selected((string) old('package_id') === (string) $package->id)>
                            {{ $package->name }} — {{ $package->length }} × {{ $package->width }} × {{ $package->height }} cm · {{ $package->weight }} kg
                        </option>
                    @endforeach
                </select>
                <input type="hidden" name="package_id" id="package_id" value="{{ old('package_id') }}">
            </div>

            @php
                $oldPackageType = old('package_type', 'Caja');
                if (! in_array($oldPackageType, ['Caja', 'Sobre', 'Tarima'], true)) {
                    $oldPackageType = 'Caja';
                }
            @endphp
            <div class="pkg-type-row">
                <span class="pkg-type-label">Tipo:</span>
                <div class="pkg-type-options" role="radiogroup" aria-label="Tipo de empaque">
                    @foreach (['Caja', 'Sobre', 'Tarima'] as $type)
                        <label class="pkg-type-opt">
                            <input type="radio" name="package_type" value="{{ $type }}" @checked($oldPackageType === $type) @if($errors->has('package_type')) aria-invalid="true" aria-describedby="package_type-error" @endif>
                            <span>{{ $type }}</span>
                        </label>
                    @endforeach
                </div>
                <label class="check-row docs-only">
                    <input type="checkbox" name="only_documents" id="only_documents" value="1" @checked(old('only_documents')) @if($errors->has('only_documents')) aria-invalid="true" aria-describedby="only_documents-error" @endif>
                    <span>Solo documentos</span>
                </label>
            </div>

            <div class="grid-4">
                <div>
                    <label>Largo (cm)*</label>
                    <input type="number" step="0.01" min="1" name="length" id="length" value="{{ old('length', request('length')) }}" required @if($errors->has('length')) aria-invalid="true" aria-describedby="length-error" @endif>
                </div>
                <div>
                    <label>Ancho (cm)*</label>
                    <input type="number" step="0.01" min="1" name="width" id="width" value="{{ old('width', request('width')) }}" required @if($errors->has('width')) aria-invalid="true" aria-describedby="width-error" @endif>
                </div>
                <div>
                    <label>Alto (cm)*</label>
                    <input type="number" step="0.01" min="1" name="height" id="height" value="{{ old('height', request('height')) }}" required @if($errors->has('height')) aria-invalid="true" aria-describedby="height-error" @endif>
                </div>
                <div>
                    <label>Peso (kg)*</label>
                    <input type="number" step="0.01" min="0.1" name="weight" id="weight" value="{{ old('weight', request('weight')) }}" required @if($errors->has('weight')) aria-invalid="true" aria-describedby="weight-error" @endif>
                </div>
            </div>

            <div class="customs-note" id="internationalNote" hidden>
                <i class="fa-solid fa-globe"></i>
                Envío internacional: captura la descripción del producto y el código HS en inglés para la declaración aduanal.
            </div>

            <div class="grid-2 customs-grid">
                <div class="full">
                    <label for="carta_porte_clave">Complemento Carta Porte
                        <i class="fa-regular fa-circle-question help-tip" title="Clave del catálogo SAT vigente c_ClaveProdServCP (Carta Porte 3.1)."></i>
                    </label>
                    <input type="text" name="carta_porte_clave" id="carta_porte_clave" value="{{ old('carta_porte_clave') }}" placeholder="Buscar clave SAT (ej. joyería, ropa, electrónicos)..." autocomplete="off" maxlength="80" @if($errors->has('carta_porte_clave')) aria-invalid="true" aria-describedby="carta_porte_clave-error" @endif>
                    <div class="hs-suggestions" id="satSuggestions" hidden></div>
                    <p class="sat-selected" id="satSelected" hidden></p>
                    <p class="field-hint">Catálogo SAT vigente <strong>c_ClaveProdServCP</strong> · Carta Porte 3.1 (publicado el 13/12/2024). Escribe el producto o su clave de 8 dígitos y elige una sugerencia.</p>
                </div>

                <div class="full">
                    <label for="package_content">Breve descripción del producto
                        <span id="productLangBadge" class="lang-badge" hidden>En inglés</span>
                    </label>
                    <input type="text" name="package_content" id="package_content" value="{{ old('package_content') }}" placeholder="Ej. accesorios, playeras de algodón..." @if($errors->has('package_content')) aria-invalid="true" aria-describedby="package_content-error" @endif>
                    <p class="field-hint" id="productDescHint">Si lo dejas vacío, se usa el nombre de la clave de Carta Porte.</p>
                </div>

                <div class="full">
                    <label for="hs_search">Código HS (Harmonized System)
                        <span id="hsRequiredBadge" class="lang-badge" hidden>Obligatorio en internacional</span>
                    </label>
                    <div class="hs-row">
                        <input type="text" name="hs_code" id="hs_code" value="{{ old('hs_code') }}" placeholder="Ej. 847130" maxlength="12" autocomplete="off" inputmode="numeric" @if($errors->has('hs_code')) aria-invalid="true" aria-describedby="hs_code-error" @endif>
                        <input type="text" id="hs_search" placeholder="Buscar producto en inglés (ej. laptop, t-shirt)..." autocomplete="off" @if($errors->has('hs_search')) aria-invalid="true" aria-describedby="hs_search-error" @endif>
                    </div>
                    <div class="hs-suggestions" id="hsSuggestions" hidden></div>
                    <p class="field-hint" id="hsHint">Busca por nombre en inglés o captura el código HS de 6 dígitos.</p>
                </div>
            </div>

            <div class="check-list">
                <label class="check-row">
                    <input type="checkbox" name="save_package" id="save_package" value="1" @checked(old('save_package')) onchange="toggleSave('package', true)" @if($errors->has('save_package')) aria-invalid="true" aria-describedby="save_package-error" @endif>
                    <span>Guardar en Mis paquetes</span>
                </label>
                <label class="check-row muted">
                    <input type="checkbox" name="update_package" id="update_package" value="1" @checked(old('update_package')) disabled onchange="toggleSave('package', false)" @if($errors->has('update_package')) aria-invalid="true" aria-describedby="update_package-error" @endif>
                    <span>Actualizar paquete</span>
                </label>
            </div>
        </section>

        {{-- ══════════ 4. SEGURO ══════════ --}}
        <section class="flow-card insurance-card highlight-card">
            <div class="insurance-head">
                <div class="insurance-copy">
                    <div class="flow-title">
                        <span class="flow-icon"><i class="fa-solid fa-shield-halved"></i></span>
                        <h2>SOS Protección</h2>
                    </div>
                    <label class="check-row insured-row">
                        <input type="checkbox" name="insured" id="insured" value="1" @checked(old('insured', '1')) @if($errors->has('insured')) aria-invalid="true" aria-describedby="insured-error" @endif>
                        <span><strong>Envío protegido</strong></span>
                    </label>
                    <p class="insurance-note">SOS Protección se activa automáticamente. Si deseas cambiar esta preferencia, desactiva la casilla. Aplican <a href="#">políticas de uso</a>.</p>
                </div>
                <div class="insurance-value">
                    <label for="declared_value">Valor declarado</label>
                    <div class="money-field">
                        <span>$</span>
                        <input type="number" step="0.01" min="0" name="declared_value" id="declared_value" value="{{ old('declared_value', request('declared_value', 2500)) }}" @if($errors->has('declared_value')) aria-invalid="true" aria-describedby="declared_value-error" @endif>
                        <span class="money-cur">MXN</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- ══════════ 5. PAQUETERÍA SELECCIONADA ══════════ --}}
        @php
            $hasQuoteSelection = ! empty($selectedCarrier) && ! empty($selectedService);
            $selectedPriceFormatted = is_numeric($selectedPrice) ? number_format((float) $selectedPrice, 2) : null;
        @endphp
        <section class="flow-card service-card highlight-card" id="serviceCard">
            <div class="flow-head">
                <div class="flow-title">
                    <span class="flow-icon"><i class="fa-solid fa-truck-fast"></i></span>
                    <h2>Paquetería seleccionada</h2>
                </div>
                <button type="button" class="link-clear requote-btn" onclick="requoteShipment(this)">Volver a cotizar</button>
            </div>

            <div id="selectedServiceSummary" class="selected-service {{ $hasQuoteSelection ? '' : 'empty' }}">
                <div class="ss-info">
                    <strong id="selectedCarrier">{{ $hasQuoteSelection ? $selectedCarrier : 'Sin paquetería seleccionada' }}</strong>
                    <span id="selectedService">{{ $hasQuoteSelection ? $selectedService : 'Elige una opción de la cotización' }}</span>
                </div>
                <div class="ss-price" id="selectedPrice">{{ $selectedPriceFormatted ? '$'.$selectedPriceFormatted.' MXN' : '—' }}</div>
            </div>

            <div id="quoteOptionsWrap" class="quote-options" hidden>
                <div id="quoteOptionsContent">
                <p class="quote-options-note">Elige otra paquetería. Tus datos capturados se conservan.</p>
                @if (! empty($quoteOptions))
                    @php
                        $logoFiles = [
                            'logo-senvios' => 'senvios.svg', 'logo-dhl' => 'dhl.svg', 'logo-fedex' => 'fedex.svg',
                            'logo-ups' => 'ups.svg', 'logo-estafeta' => 'estafeta.svg', 'logo-paq' => 'paquetexpress.png',
                            'logo-99min' => '99minutos.svg', 'logo-sandex' => 'sandex.svg', 'logo-puntopost' => 'puntopost.webp',
                            'logo-tresguerras' => 'tresguerras.png', 'logo-lalamove' => 'lalamove.png', 'logo-pullman' => 'pullman.png',
                            'logo-afimex' => 'afimex.webp', 'logo-coordi' => 'coordi.webp', 'logo-estrellablanca' => 'estrella-blanca.svg',
                            'logo-yaslan' => 'yaslan.svg', 'logo-ampm' => 'ampm.svg', 'logo-jyt' => 'jyt.svg',
                            'logo-carssa' => 'carssa.svg', 'logo-zr' => 'zr.svg', 'logo-skydropx' => 'skydropx.svg',
                        ];
                        $logoByCarrier = [
                            'senvios' => 'logo-senvios', 'dhl' => 'logo-dhl', 'fedex' => 'logo-fedex', 'ups' => 'logo-ups',
                            'estafeta' => 'logo-estafeta', 'paquete' => 'logo-paq', '99minutos' => 'logo-99min',
                            'sandex' => 'logo-sandex', 'punto' => 'logo-puntopost', 'tresguerras' => 'logo-tresguerras',
                            'lalamove' => 'logo-lalamove', 'pullman' => 'logo-pullman', 'afimex' => 'logo-afimex',
                            'coordi' => 'logo-coordi', 'estrella' => 'logo-estrellablanca', 'yaslan' => 'logo-yaslan',
                            'ampm' => 'logo-ampm', 'jyt' => 'logo-jyt', 'carssa' => 'logo-carssa', 'skydropx' => 'logo-skydropx',
                        ];
                    @endphp
                    <div class="quote-options-list">
                        @foreach ($quoteOptions as $option)
                            @php
                                $optCarrier = $option['carrier'] ?? '';
                                $optService = $option['service'] ?? '';
                                $optPrice = $option['price'] ?? 0;
                                $isSelected = $optCarrier === $selectedCarrier && $optService === $selectedService;
                                $optLogoClass = $option['logoClass'] ?? '';
                                if ($optLogoClass === '') {
                                    $optCarrierNorm = preg_replace('/[^a-z0-9]/', '', mb_strtolower($optCarrier));
                                    foreach ($logoByCarrier as $needle => $cls) {
                                        if (str_contains($optCarrierNorm, $needle)) { $optLogoClass = $cls; break; }
                                    }
                                }
                                $optLogoFile = $logoFiles[$optLogoClass] ?? null;
                            @endphp
                            <div class="quote-option {{ $isSelected ? 'selected' : '' }}"
                                 data-carrier="{{ $optCarrier }}"
                                 data-service="{{ $optService }}"
                                 data-price="{{ $optPrice }}">
                                <div class="qo-logo {{ $optLogoFile ? 'has-logo' : $optLogoClass }}">
                                    @if ($optLogoFile)
                                        <img src="{{ asset('images/carriers/'.$optLogoFile) }}" alt="{{ $optCarrier }}" loading="lazy" onerror="this.parentNode.classList.remove('has-logo'); this.parentNode.classList.add('{{ $optLogoClass }}'); this.parentNode.textContent='{{ $optCarrier }}';">
                                    @else
                                        {{ mb_substr($optCarrier, 0, 3) }}
                                    @endif
                                </div>
                                <div class="qo-info">
                                    <strong>{{ $optCarrier }}</strong>
                                    <span>{{ $optService }}</span>
                                    <small>{{ $option['mode'] ?? '' }}@if (! empty($option['eta'])) · {{ $option['eta'] }} @endif</small>
                                </div>
                                <div class="qo-price">${{ number_format((float) $optPrice, 2) }} <small>MXN</small></div>
                                <button type="button" class="qo-select" onclick="selectQuoteOption(this)">{{ $isSelected ? 'Seleccionada' : 'Seleccionar' }}</button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="quote-options-empty">No hay opciones de cotización guardadas. <a href="{{ route('quotes.create') }}">Cotiza de nuevo</a>.</p>
                @endif
                </div>
            </div>
        </section>

        <div class="shipment-actions">
            <button type="button" class="btn-back requote-btn" onclick="requoteShipment(this)">Volver a cotizar</button>
            <button type="submit" class="btn-next carrier-colored" id="createShipmentBtn">Crear envío <i class="fa-solid fa-arrow-right"></i></button>
        </div>

    </form>

    {{-- Modal Mis direcciones (remitente / destinatario) --}}
    <div class="addr-overlay" id="addressModal" aria-hidden="true">
        <div class="addr-modal" role="dialog" aria-modal="true" aria-labelledby="addressModalTitle">
            <div class="addr-modal-head">
                <h3 id="addressModalTitle">Mis direcciones</h3>
                <button type="button" class="addr-close" onclick="closeAddressModal()" aria-label="Cerrar"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="addr-modal-list" id="addressModalList"></div>
            <form id="addressNewForm" class="addr-new-form" hidden>
                <input type="hidden" name="type" id="addressNewType" value="sender">
                @include('partials.address-form-fields', ['prefix' => 'an'])
                <div class="addr-form-error" id="addressNewError" hidden></div>
                <div class="addr-form-actions">
                    <button type="button" class="addr-cancel" onclick="cancelNewAddress()">Cancelar</button>
                    <button type="submit" class="addr-save" id="addressNewSubmit">Guardar dirección</button>
                </div>
            </form>
            <div class="addr-modal-foot" id="addressModalFoot">
                <button type="button" class="addr-new" onclick="newAddressFromModal()">＋ Nueva dirección</button>
                <button type="button" class="addr-cancel" onclick="closeAddressModal()">Cerrar</button>
            </div>
        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    .shipment-page { max-width: 1280px; }
    .page-head { margin-bottom: 18px; }
    .alert-error { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; }
    .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
    .service-banner { background: #f5f3ff; border: 1px solid #ddd6fe; color: #1e1b4b; border-radius: 14px; padding: 10px 16px; margin-bottom: 14px; font-size: 13px; }

    .people-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; align-items: stretch; margin-bottom: 16px; }
    .flow-card { background: #fff; border: 1px solid #e6e9f2; border-radius: 16px; padding: 18px; margin-bottom: 16px; box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 8px 24px rgba(15,23,42,.04); }
    .people-grid .flow-card { margin-bottom: 0; display: flex; flex-direction: column; height: 100%; }
    .people-grid .check-list { margin-top: auto; padding-top: 14px; }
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
    .contact-box {
        background: linear-gradient(135deg, #f5f3ff 0%, #fafbff 100%);
        border: 1px solid #ddd6fe; border-left: 4px solid #7c3aed;
        border-radius: 12px; padding: 14px; margin-top: 14px;
        box-shadow: 0 4px 14px rgba(124, 58, 237, .08);
    }
    .contact-box-title {
        display: flex; align-items: center; gap: 7px;
        margin: -2px 0 10px; padding-bottom: 8px;
        border-bottom: 1px dashed #ddd6fe;
        font-size: 12px; font-weight: 800; letter-spacing: .4px; text-transform: uppercase;
        color: #5b21b6;
    }
    .contact-box-title i { font-size: 13px; color: #7c3aed; }
    .contact-box label { color: #4c1d95; font-weight: 800; }
    .contact-box input[type="text"], .contact-box input[type="email"] {
        border-color: #c4b5fd; background: #fff; font-weight: 600; color: #0f172a;
    }
    .contact-box input[type="text"]::placeholder, .contact-box input[type="email"]::placeholder { font-weight: 400; }
    .contact-box .phone-field { border-color: #c4b5fd; background: #fff; }
    .contact-box .phone-prefix { background: #ede9fe; color: #4c1d95; border-right-color: #ddd6fe; }
    .contact-box.addr-box { margin-top: 0; margin-bottom: 14px; }

    /* Mismo estilo resaltado para Paquete, SOS Protección y Paquetería */
    .flow-card.highlight-card {
        background: linear-gradient(135deg, #f5f3ff 0%, #fafbff 100%);
        border: 1px solid #ddd6fe; border-left: 4px solid #7c3aed;
        box-shadow: 0 4px 14px rgba(124, 58, 237, .08);
    }
    .flow-card.highlight-card .flow-head,
    .flow-card.highlight-card .insurance-head {
        padding-bottom: 10px; border-bottom: 1px dashed #ddd6fe;
    }
    .flow-card.highlight-card .flow-title h2 { color: #4c1d95; }
    .flow-card.highlight-card .flow-icon { background: #ede9fe; color: #5b21b6; }
    .flow-card.highlight-card label { color: #4c1d95; font-weight: 800; }
    .flow-card.highlight-card input[type="text"],
    .flow-card.highlight-card input[type="number"],
    .flow-card.highlight-card input[type="email"],
    .flow-card.highlight-card select {
        border-color: #c4b5fd; background: #fff; font-weight: 600;
    }
    .flow-card.highlight-card .pkg-type-options { background: #ede9fe; }
    .flow-card.highlight-card .pkg-type-opt input:checked + span { color: #4c1d95; }
    .flow-card.highlight-card .selected-service { border-color: #c4b5fd; background: #fff; }
    .flow-card.highlight-card .money-field { border-color: #c4b5fd; }
    .flow-card.highlight-card .money-field > span:first-child { background: #ede9fe; color: #4c1d95; }

    /* ── Búsqueda de código postal ── */
    .cp-status { display: flex; align-items: center; gap: 6px; min-height: 18px; margin-top: 6px; font-size: 11.5px; font-weight: 600; color: #64748b; line-height: 1.3; }
    .cp-status.ok { color: #6d28d9; }
    .cp-status.error { color: #be123c; }
    .cp-status.loading { color: #64748b; }
    .cp-status .cp-spin { display: none; width: 11px; height: 11px; border: 2px solid #e2e8f0; border-top-color: #6d28d9; border-radius: 50%; animation: cpSpin .6s linear infinite; flex-shrink: 0; }
    .cp-status.loading .cp-spin { display: inline-block; }
    @keyframes cpSpin { to { transform: rotate(360deg); } }
    .cp-colonies { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 5px; }
    .cp-colony { background: #eef2ff; color: #3730a3; border: 1px solid transparent; font-size: 10.5px; padding: 3px 8px; border-radius: 999px; font-weight: 600; cursor: pointer; font-family: inherit; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cp-colony:hover, .cp-colony.active { background: #6d28d9; color: #fff; }

    /* ── Tipo de paquete (Caja / Sobre / Tarima) ── */
    .pkg-type-row { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 4px; }
    .pkg-type-label { font-size: 12px; font-weight: 700; color: #334155; }
    .pkg-type-options { display: inline-flex; background: #f1f3f9; border-radius: 10px; padding: 3px; gap: 3px; }
    .pkg-type-opt { margin: 0; cursor: pointer; }
    .pkg-type-opt input { position: absolute; opacity: 0; pointer-events: none; }
    .pkg-type-opt span { display: inline-flex; align-items: center; justify-content: center; min-width: 62px; padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: 700; color: #64748b; }
    .pkg-type-opt input:checked + span { background: #fff; color: #0f172a; box-shadow: 0 1px 3px rgba(15,23,42,.12); }
    .docs-only { margin-left: auto; }
    .docs-only input { accent-color: #6d28d9; }

    /* ── Carta Porte, descripción y código HS ── */
    .customs-note { display: flex; align-items: flex-start; gap: 8px; margin-top: 14px; padding: 10px 12px; border-radius: 10px; background: #fff7ed; border: 1px solid #fed7aa; color: #9a3412; font-size: 12px; font-weight: 600; line-height: 1.45; }
    .customs-grid { margin-top: 14px; }
    .help-tip { color: #94a3b8; font-size: 11px; margin-left: 4px; cursor: help; }
    .lang-badge { display: inline-flex; align-items: center; margin-left: 6px; padding: 2px 8px; border-radius: 999px; background: #fff7ed; border: 1px solid #fdba74; color: #c2410c; font-size: 10px; font-weight: 800; letter-spacing: .3px; text-transform: uppercase; vertical-align: middle; }
    .field-hint { margin: 5px 0 0; font-size: 11px; color: #64748b; line-height: 1.4; }
    .hs-row { display: grid; grid-template-columns: 170px 1fr; gap: 8px; }
    .hs-suggestions { margin-top: 6px; border: 1px solid #e2e8f0; border-radius: 10px; background: #fff; box-shadow: 0 10px 24px rgba(15,23,42,.08); overflow: hidden; max-height: 240px; overflow-y: auto; }
    .hs-suggestion { display: flex; align-items: flex-start; gap: 10px; width: 100%; text-align: left; border: none; border-bottom: 1px solid #f1f5f9; background: #fff; padding: 9px 11px; cursor: pointer; font-family: inherit; }
    .hs-suggestion:last-child { border-bottom: none; }
    .hs-suggestion:hover { background: #f5f3ff; }
    .hs-code { font-family: monospace; font-weight: 800; color: #5b21b6; font-size: 12px; white-space: nowrap; }
    .hs-desc { font-size: 11.5px; color: #334155; line-height: 1.35; }
    .hs-empty { padding: 10px 12px; font-size: 12px; color: #64748b; }
    .sat-keywords { display: block; margin-top: 2px; font-size: 10.5px; color: #64748b; }
    .sat-hazard { display: inline-block; margin-left: 6px; padding: 1px 6px; border-radius: 999px; background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 9.5px; font-weight: 800; text-transform: uppercase; letter-spacing: .3px; vertical-align: middle; }
    .sat-selected { margin: 8px 0 0; padding: 10px 12px; border-radius: 10px; background: #f5f3ff; border: 1px solid #ddd6fe; color: #1e1b4b; font-size: 12px; line-height: 1.45; }
    .sat-selected strong { font-family: monospace; font-size: 12.5px; color: #5b21b6; margin-right: 2px; }
    .sat-selected small { display: block; margin-top: 3px; color: #64748b; font-size: 11px; }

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


    .insurance-card { padding: 18px; }
    .insurance-head { display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; align-items: start; }
    .insurance-copy .flow-title { margin-bottom: 10px; }
    .insured-row { margin-bottom: 6px; }
    .insurance-note { margin: 0; font-size: 12px; color: #64748b; line-height: 1.5; }
    .insurance-note a { color: #6d28d9; font-weight: 600; text-decoration: none; }

    .shipment-actions { display: flex; justify-content: space-between; gap: 12px; margin-top: 18px; }
    .btn-back { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 22px; text-decoration: none; color: #64748b; font-weight: 700; font-size: 13.5px; cursor: pointer; font-family: inherit; }
    .btn-next { background: #1e3a8a; color: #fff; border: none; border-radius: 10px; padding: 12px 24px; font-weight: 700; font-size: 13.5px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; }
    .btn-next:hover { background: #172f6f; }
    body .btn-next.carrier-colored,
    body .qo-select.carrier-colored {
        background: var(--carrier-bg) !important;
        color: var(--carrier-fg) !important;
        box-shadow: 0 4px 14px rgba(15, 23, 42, .18) !important;
    }
    body .btn-next.carrier-colored:hover,
    body .qo-select.carrier-colored:hover {
        background: var(--carrier-bg) !important;
        filter: brightness(1.08);
    }
    body .quote-option.selected .qo-select.carrier-colored {
        filter: none;
    }

    /* ── Selector de dirección guardada + modal ── */
    .saved-picker { display: flex; align-items: center; justify-content: space-between; gap: 8px; width: 100%; height: 40px; border-radius: 10px; border: 1px solid #dfe3ee; background: #fff; padding: 0 11px; font: inherit; font-size: 13px; color: #64748b; cursor: pointer; text-align: left; }
    .saved-picker:hover { border-color: #a5b4fc; }
    .saved-picker-label { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .saved-picker i { color: #94a3b8; font-size: 11px; flex-shrink: 0; }
    .saved-picker.has-value { color: #0f172a; font-weight: 600; border-color: #c7d2fe; background: #f5f3ff; }

    .addr-overlay { position: fixed; inset: 0; z-index: 95; background: rgba(15, 23, 42, .45); display: flex; align-items: center; justify-content: center; padding: 16px; opacity: 0; visibility: hidden; transition: opacity .16s ease, visibility .16s ease; }
    .addr-overlay.show { opacity: 1; visibility: visible; }
    .addr-modal { width: min(520px, 100%); max-height: min(78vh, 640px); background: #fff; border-radius: 16px; box-shadow: 0 20px 50px rgba(15, 23, 42, .25); display: flex; flex-direction: column; overflow: hidden; }
    .addr-modal-head { display: flex; align-items: center; justify-content: space-between; padding: 16px 18px 12px; border-bottom: 1px solid #eef0f6; }
    .addr-modal-head h3 { margin: 0; font-size: 16px; font-weight: 800; color: #0f172a; }
    .addr-close { background: transparent; border: none; color: #64748b; font-size: 16px; cursor: pointer; width: 32px; height: 32px; border-radius: 8px; }
    .addr-close:hover { background: #f1f5f9; }
    .addr-modal-list { padding: 12px 14px; overflow-y: auto; display: grid; gap: 8px; }
    .addr-item { width: 100%; text-align: left; background: #fff; border: 1px solid #e6e9f2; border-radius: 12px; padding: 12px 14px; cursor: pointer; font-family: inherit; display: flex; flex-direction: column; gap: 3px; }
    .addr-item:hover { border-color: #a5b4fc; background: #faf9ff; }
    .addr-item.selected { border-color: #6d28d9; box-shadow: 0 0 0 2px rgba(109, 40, 217, .12); background: #faf9ff; }
    .addr-item strong { font-size: 13.5px; color: #0f172a; }
    .addr-item span { font-size: 12px; color: #64748b; }
    .addr-empty { margin: 6px 4px; font-size: 13px; color: #64748b; line-height: 1.5; }
    .addr-modal-foot { display: flex; justify-content: space-between; gap: 10px; padding: 12px 18px 16px; border-top: 1px solid #eef0f6; }
    .addr-new { background: #f5f3ff; border: 1px solid #ddd6fe; color: #5b21b6; border-radius: 10px; padding: 9px 14px; font-weight: 700; font-size: 12.5px; cursor: pointer; }
    .addr-cancel { background: #fff; border: 1px solid #e2e8f0; color: #334155; border-radius: 10px; padding: 9px 16px; font-weight: 700; font-size: 12.5px; cursor: pointer; }
    .addr-new-form { padding: 12px 14px 14px; overflow-y: auto; }
    .addr-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 12px; }
    .addr-form-grid .full { grid-column: span 2; }
    .addr-new-form label { display: block; font-size: 11.5px; font-weight: 700; color: #334155; margin-bottom: 4px; }
    .addr-form-error { margin-top: 10px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 10px; padding: 8px 10px; font-size: 12px; }
    .addr-form-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 12px; }
    .addr-save { background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%); border: none; color: #fff; border-radius: 10px; padding: 9px 16px; font-weight: 700; font-size: 12.5px; cursor: pointer; font-family: inherit; }
    .addr-save:disabled { opacity: .6; cursor: wait; }

    /* ── Paquetería seleccionada + opciones de cotización ── */
    .selected-service { display: flex; align-items: center; justify-content: space-between; gap: 14px; background: #f8f9fc; border: 1px solid #eef0f6; border-radius: 12px; padding: 14px 16px; }
    .selected-service.empty { opacity: .8; }
    .ss-info { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
    .ss-info strong { font-size: 14px; color: #0f172a; }
    .ss-info span { font-size: 12.5px; color: #64748b; }
    .ss-price { font-size: 18px; font-weight: 800; color: #0f172a; white-space: nowrap; }
    .quote-options { margin-top: 14px; }
    .quote-options-note { margin: 0 0 10px; font-size: 12.5px; color: #64748b; }
    .quote-options-list { display: grid; gap: 8px; }
    .quote-option { display: flex; align-items: center; gap: 12px; border: 1px solid #e6e9f2; border-radius: 12px; padding: 12px 14px; background: #fff; }
    .quote-option.selected { border-color: #6d28d9; background: #faf9ff; }
    .qo-logo { width: 64px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 8px; font-weight: 900; font-size: 11px; flex-shrink: 0; letter-spacing: -.3px; }
    .qo-logo.has-logo { background: #fff; padding: 3px 4px; border: 1px solid #e2e8f0; }
    .qo-logo.has-logo img { max-width: 100%; max-height: 28px; width: auto; height: auto; object-fit: contain; display: block; }
    .logo-dhl { background: #ffcc00; color: #7a2e00; }
    .logo-fedex { background: #4d148c; color: white; }
    .logo-ups { background: #340f0a; color: #ffb500; }
    .logo-senvios { background: var(--gradient); color: #fff; }
    .logo-estafeta { background: #db0032; color: white; }
    .logo-redpack { background: #e11d48; color: white; }
    .logo-paq { background: #0057b8; color: white; }
    .logo-99min { background: #ff7a00; color: white; }
    .logo-sandex { background: #e30613; color: white; }
    .logo-puntopost { background: #00a651; color: white; }
    .logo-tresguerras { background: #1e88e5; color: white; }
    .logo-lalamove { background: #f85f0f; color: white; }
    .logo-pullman { background: #c8102e; color: white; }
    .logo-afimex { background: #003b73; color: white; }
    .logo-coordi { background: #00a3a1; color: white; }
    .logo-estrellablanca { background: #0055a5; color: white; }
    .logo-yaslan { background: #16a34a; color: white; }
    .logo-ampm { background: #ff5a00; color: white; }
    .qo-info { display: flex; flex-direction: column; gap: 1px; min-width: 0; flex: 1; }
    .qo-info strong { font-size: 13px; color: #0f172a; }
    .qo-info span { font-size: 12.5px; color: #334155; }
    .qo-info small { font-size: 11.5px; color: #94a3b8; }
    .qo-price { font-size: 14px; font-weight: 800; color: #0f172a; white-space: nowrap; }
    .qo-price small { font-size: 10px; font-weight: 600; color: #64748b; }
    .qo-select { background: #1e3a8a; color: #fff; border: none; border-radius: 9px; padding: 8px 14px; font-size: 12.5px; font-weight: 700; cursor: pointer; white-space: nowrap; font-family: inherit; }
    .quote-option.selected .qo-select { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .quote-options-empty { font-size: 12.5px; color: #64748b; }
    .quote-options-empty a { color: #6d28d9; font-weight: 700; }

    .people-grid > *, .grid-2 > *, .grid-4 > *, .addr-form-grid > *, .insurance-head > *, .quote-option > * { min-width: 0; }
    @media (max-width: 900px) {
        .people-grid { grid-template-columns: 1fr; }
        .insurance-head { grid-template-columns: 1fr; }
        .grid-4 { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .grid-2, .grid-4, .hs-row { grid-template-columns: 1fr; }
        .grid-2 .full { grid-column: auto; }
        .docs-only { margin-left: 0; }
        .flow-card { padding: 16px 14px; }
        .shipment-actions { flex-direction: column-reverse; }
        .btn-next, .btn-back { text-align: center; justify-content: center; display: flex; }
    }
</style>
@endpush

@push('scripts')
@include('partials.carrier-themes')
<script>
'use strict';

const SAVED_ADDRESSES = {
    sender: @json($senderAddresses),
    receiver: @json($receiverAddresses),
};
const SAVED_PACKAGES = @json($packages);
const POSTAL_ENDPOINT = '{{ route("api.postal-code", [], false) }}';
const HS_ENDPOINT = '{{ route("api.hs-codes", [], false) }}';
const SAT_ENDPOINT = '{{ route("api.sat-clave-prodserv", [], false) }}';
const ADDRESS_STORE_ENDPOINT = '{{ route("account.addresses.store", [], false) }}';

const ADDRESS_FIELDS = ['company', 'phone', 'email', 'rfc', 'delivery_type', 'country', 'address', 'interior', 'postal_code', 'colony', 'city', 'state', 'references', 'additional_info', 'name'];

function setVal(id, value) {
    const el = document.getElementById(id);
    if (!el) return;
    el.value = value ?? '';
}

function setPickerLabel(prefix, text) {
    const label = document.getElementById(prefix + '_saved_label');
    const picker = label ? label.closest('.saved-picker') : null;
    if (label) label.textContent = text || 'Seleccionar dirección guardada';
    if (picker) picker.classList.toggle('has-value', !!text);
}

function applyAddress(prefix, id) {
    const hidden = document.getElementById(prefix + '_address_id');
    const updateBox = document.getElementById('update_' + prefix);
    const saveBox = document.getElementById('save_' + prefix);

    if (!id) {
        hidden.value = '';
        setPickerLabel(prefix, '');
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

    hidden.value = addr.id;
    setPickerLabel(prefix, [addr.name, addr.address, addr.colony].filter(Boolean).join(' · '));
    updateBox.disabled = false;
    updateBox.closest('label').classList.remove('muted');
    updateBox.checked = false;
    saveBox.checked = false;
}

function clearSection(prefix) {
    setVal(prefix + '_address_id', '');
    setPickerLabel(prefix, '');
    ADDRESS_FIELDS.forEach(function (field) {
        const target = field === 'name' ? prefix + '_name' : prefix + '_' + field;
        setVal(target, field === 'country' ? 'MX' : '');
    });
    resetCpUi(prefix);
    const updateBox = document.getElementById('update_' + prefix);
    updateBox.disabled = true;
    updateBox.checked = false;
    updateBox.closest('label').classList.add('muted');
}

/* ── Modal Mis direcciones ── */
let addressModalPrefix = 'sender';

function openAddressModal(prefix) {
    addressModalPrefix = prefix;
    const title = document.getElementById('addressModalTitle');
    title.textContent = prefix === 'sender' ? 'Mis direcciones · Remitente' : 'Mis direcciones · Destinatario';

    const list = document.getElementById('addressModalList');
    const items = SAVED_ADDRESSES[prefix] || [];
    list.innerHTML = '';

    if (!items.length) {
        const empty = document.createElement('p');
        empty.className = 'addr-empty';
        empty.textContent = 'Aún no tienes direcciones guardadas. Llena los datos y marca “Guardar en Mis direcciones”.';
        list.appendChild(empty);
    } else {
        const current = String(document.getElementById(prefix + '_address_id').value || '');
        items.forEach(function (addr) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'addr-item' + (String(addr.id) === current ? ' selected' : '');

            const name = document.createElement('strong');
            name.textContent = addr.name || 'Dirección';
            btn.appendChild(name);

            const line1 = document.createElement('span');
            line1.textContent = [addr.address, addr.interior ? 'Int. ' + addr.interior : ''].filter(Boolean).join(' ') || 'Sin calle';
            btn.appendChild(line1);

            const line2 = document.createElement('span');
            line2.textContent = [addr.colony, addr.city, addr.state, addr.postal_code].filter(Boolean).join(', ');
            btn.appendChild(line2);

            btn.addEventListener('click', function () {
                applyAddress(prefix, addr.id);
                closeAddressModal();
            });

            list.appendChild(btn);
        });
    }

    const newForm = document.getElementById('addressNewForm');
    const foot = document.getElementById('addressModalFoot');
    if (newForm) { newForm.hidden = true; newForm.reset(); }
    if (foot) foot.hidden = false;
    if (list) list.hidden = false;

    const modal = document.getElementById('addressModal');
    modal.classList.add('show');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    if (window._addressModalTrapCleanup) window._addressModalTrapCleanup();
    window._addressModalTrapCleanup = window.trapFocus ? window.trapFocus(modal) : function () {};
}

function closeAddressModal() {
    const modal = document.getElementById('addressModal');
    modal.classList.remove('show');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (window._addressModalTrapCleanup) { window._addressModalTrapCleanup(); window._addressModalTrapCleanup = null; }
}

function newAddressFromModal() {
    const list = document.getElementById('addressModalList');
    const foot = document.getElementById('addressModalFoot');
    const form = document.getElementById('addressNewForm');
    if (!form) {
        clearSection(addressModalPrefix);
        closeAddressModal();
        return;
    }
    const typeInput = document.getElementById('addressNewType');
    if (typeInput) typeInput.value = addressModalPrefix;
    form.reset();
    const err = document.getElementById('addressNewError');
    if (err) { err.hidden = true; err.textContent = ''; }
    resetCpUi('an');
    if (list) list.hidden = true;
    if (foot) foot.hidden = true;
    form.hidden = false;
    const first = document.getElementById('an_name');
    if (first) first.focus();
}

function cancelNewAddress() {
    const form = document.getElementById('addressNewForm');
    const list = document.getElementById('addressModalList');
    const foot = document.getElementById('addressModalFoot');
    if (form) form.hidden = true;
    if (list) list.hidden = false;
    if (foot) foot.hidden = false;
}

/* ── Paquetería seleccionada / volver a cotizar sin salir de la página ── */
const REQUOTE_ENDPOINT = '{{ route("quotes.calculate") }}';
const REQUOTE_CSRF = '{{ csrf_token() }}';
let requoteInFlight = false;

function showQuoteOptionsWrap() {
    const wrap = document.getElementById('quoteOptionsWrap');
    if (!wrap) return null;
    wrap.hidden = false;
    wrap.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    return wrap;
}

function requoteMessage(text, isError) {
    const content = document.getElementById('quoteOptionsContent');
    if (!content) return;
    content.innerHTML = '';
    const p = document.createElement('p');
    p.className = 'quote-options-note';
    if (isError) p.style.color = '#9f1239';
    p.textContent = text;
    content.appendChild(p);
}

const QUOTE_LOGO_BASE = '{{ asset('images/carriers') }}';
const QUOTE_LOGO_FILES = {
    'logo-senvios': 'senvios.svg', 'logo-dhl': 'dhl.svg', 'logo-fedex': 'fedex.svg', 'logo-ups': 'ups.svg',
    'logo-estafeta': 'estafeta.svg', 'logo-paq': 'paquetexpress.png', 'logo-99min': '99minutos.svg',
    'logo-sandex': 'sandex.svg', 'logo-puntopost': 'puntopost.webp', 'logo-tresguerras': 'tresguerras.png',
    'logo-lalamove': 'lalamove.png', 'logo-pullman': 'pullman.png', 'logo-afimex': 'afimex.webp',
    'logo-coordi': 'coordi.webp', 'logo-estrellablanca': 'estrella-blanca.svg', 'logo-yaslan': 'yaslan.svg',
    'logo-ampm': 'ampm.svg', 'logo-jyt': 'jyt.svg', 'logo-carssa': 'carssa.svg', 'logo-zr': 'zr.svg',
    'logo-skydropx': 'skydropx.svg'
};
const QUOTE_LOGO_BY_CARRIER = [
    ['senvios', 'logo-senvios'], ['dhl', 'logo-dhl'], ['fedex', 'logo-fedex'], ['ups', 'logo-ups'],
    ['estafeta', 'logo-estafeta'], ['paquete', 'logo-paq'], ['99minutos', 'logo-99min'],
    ['sandex', 'logo-sandex'], ['punto', 'logo-puntopost'], ['tresguerras', 'logo-tresguerras'],
    ['lalamove', 'logo-lalamove'], ['pullman', 'logo-pullman'], ['afimex', 'logo-afimex'],
    ['coordi', 'logo-coordi'], ['estrella', 'logo-estrellablanca'], ['yaslan', 'logo-yaslan'],
    ['ampm', 'logo-ampm'], ['jyt', 'logo-jyt'], ['carssa', 'logo-carssa'], ['skydropx', 'logo-skydropx']
];

function resolveQuoteLogoClass(logoClass, carrier) {
    if (logoClass) return logoClass;
    const norm = String(carrier || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]/g, '');
    for (let i = 0; i < QUOTE_LOGO_BY_CARRIER.length; i++) {
        if (norm.indexOf(QUOTE_LOGO_BY_CARRIER[i][0]) !== -1) return QUOTE_LOGO_BY_CARRIER[i][1];
    }
    return 'logo-senvios';
}

function createQuoteLogo(logoClass, carrier) {
    const cls = resolveQuoteLogoClass(logoClass, carrier);
    const file = QUOTE_LOGO_FILES[cls];
    const box = document.createElement('div');
    if (!file) {
        box.className = 'qo-logo ' + cls;
        box.textContent = String(carrier || '').substring(0, 3);
        return box;
    }
    box.className = 'qo-logo has-logo';
    const img = document.createElement('img');
    img.src = QUOTE_LOGO_BASE + '/' + file;
    img.alt = carrier || '';
    img.loading = 'lazy';
    img.onerror = function () {
        box.classList.remove('has-logo');
        box.classList.add(cls);
        box.textContent = carrier || '';
    };
    box.appendChild(img);
    return box;
}

function renderRequotedOptions(items) {
    const content = document.getElementById('quoteOptionsContent');
    if (!content) return;
    content.innerHTML = '';

    const note = document.createElement('p');
    note.className = 'quote-options-note';
    note.textContent = 'Elige otra paquetería. Tus datos capturados se conservan.';
    content.appendChild(note);

    const list = document.createElement('div');
    list.className = 'quote-options-list';

    const currentCarrier = (document.querySelector('input[name="service_carrier"]') || {}).value || '';
    const currentService = (document.querySelector('input[name="service_name"]') || {}).value || '';

    items.forEach(function (option) {
        const optCarrier = option.carrier || '';
        const optService = option.service || '';
        const optPrice = parseFloat(option.price || 0);
        const isSelected = optCarrier === currentCarrier && optService === currentService;

        const row = document.createElement('div');
        row.className = 'quote-option' + (isSelected ? ' selected' : '');
        row.dataset.carrier = optCarrier;
        row.dataset.service = optService;
        row.dataset.price = optPrice;
        row.dataset.logoClass = resolveQuoteLogoClass(option.logoClass || '', optCarrier);

        const info = document.createElement('div');
        info.className = 'qo-info';
        const strong = document.createElement('strong');
        strong.textContent = optCarrier;
        const span = document.createElement('span');
        span.textContent = optService;
        const small = document.createElement('small');
        small.textContent = [option.mode || '', option.eta || ''].filter(Boolean).join(' · ');
        info.appendChild(strong);
        info.appendChild(span);
        info.appendChild(small);

        const price = document.createElement('div');
        price.className = 'qo-price';
        price.textContent = '$' + optPrice.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ';
        const cur = document.createElement('small');
        cur.textContent = 'MXN';
        price.appendChild(cur);

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'qo-select';
        btn.textContent = isSelected ? 'Seleccionada' : 'Seleccionar';
        btn.addEventListener('click', function () { selectQuoteOption(btn); });

        row.appendChild(createQuoteLogo(option.logoClass || '', optCarrier));
        row.appendChild(info);
        row.appendChild(price);
        row.appendChild(btn);
        list.appendChild(row);
    });

    content.appendChild(list);
    applyQuoteOptionThemes();
}

async function requoteShipment(btn) {
    if (requoteInFlight) return;
    const wrap = showQuoteOptionsWrap();
    if (!wrap) return;

    if (btn) btn.disabled = true;
    requoteInFlight = true;
    requoteMessage('Cotizando con las paqueterías…', false);
    const requoteContent = document.getElementById('quoteOptionsContent');
    if (requoteContent && window.SenviosUI) window.SenviosUI.skeleton(requoteContent, 'options', 3);

    const val = function (id) {
        const el = document.getElementById(id);
        return el ? el.value : '';
    };

    const body = new URLSearchParams();
    body.set('shipment_type', val('shipment_type') || 'nacional');
    body.set('origin_country', val('sender_country') || 'MX');
    body.set('origin_zip', val('sender_postal_code'));
    body.set('destination_country', val('receiver_country') || 'MX');
    body.set('destination_zip', val('receiver_postal_code'));
    body.set('weight', val('weight'));
    body.set('length', val('length'));
    body.set('width', val('width'));
    body.set('height', val('height'));
    body.set('declared_value', val('declared_value'));
    body.set('delivery_type', val('receiver_delivery_type') || 'domicilio');

    if (!body.get('origin_zip') || !body.get('destination_zip') || !body.get('weight')) {
        requoteMessage('Captura los códigos postales de origen y destino y el peso para volver a cotizar.', true);
        if (btn) btn.disabled = false;
        requoteInFlight = false;
        return;
    }

    try {
        const res = await (window.senviosFetch || fetch)(REQUOTE_ENDPOINT, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': REQUOTE_CSRF,
                'Accept': 'application/json',
                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
            },
            body: body.toString()
        });

        const payload = await res.json().catch(function () { return {}; });
        const carrierErrors = Array.isArray(payload.errors) ? payload.errors : [];

        if (!res.ok) {
            const firstError = payload.errors ? Object.values(payload.errors)[0][0] : (payload.message || ('HTTP ' + res.status));
            requoteMessage(firstError || 'No se pudo cotizar.', true);
            return;
        }

        const results = payload.results || [];
        if (!results.length) {
            const detail = carrierErrors.length
                ? carrierErrors.map(function (e) { return (e.carrier || e.type || 'Paquetería') + ': ' + (e.message || 'Error desconocido'); }).join(' | ')
                : 'No hay opciones disponibles.';
            requoteMessage(detail, true);
            return;
        }

        if (payload.quote_number) {
            const quoteInput = document.querySelector('input[name="quote_number"]');
            if (quoteInput) quoteInput.value = payload.quote_number;
        }

        renderRequotedOptions(results);

        const currentCarrier = (document.querySelector('input[name="service_carrier"]') || {}).value || '';
        const currentService = (document.querySelector('input[name="service_name"]') || {}).value || '';
        const stillExists = results.some(function (o) {
            return (o.carrier || '') === currentCarrier && (o.service || '') === currentService;
        });
        if (!stillExists) {
            const cheapest = results.slice().sort(function (a, b) { return parseFloat(a.price || 0) - parseFloat(b.price || 0); })[0];
            const rows = document.querySelectorAll('#quoteOptionsContent .quote-option');
            for (let i = 0; i < rows.length; i++) {
                if (rows[i].dataset.carrier === (cheapest.carrier || '') && rows[i].dataset.service === (cheapest.service || '')) {
                    const selectBtn = rows[i].querySelector('.qo-select');
                    if (selectBtn) selectQuoteOption(selectBtn);
                    break;
                }
            }
        } else {
            document.querySelectorAll('#quoteOptionsContent .quote-option').forEach(function (el) {
                const isSel = el.dataset.carrier === currentCarrier && el.dataset.service === currentService;
                el.classList.toggle('selected', isSel);
                const label = el.querySelector('.qo-select');
                if (label) label.textContent = isSel ? 'Seleccionada' : 'Seleccionar';
            });
        }
    } catch (err) {
        requoteMessage((err && err.message) ? err.message : 'No se pudo volver a cotizar. Revisa los datos e intenta de nuevo.', true);
    } finally {
        requoteInFlight = false;
        if (btn) btn.disabled = false;
    }
}

function applyCreateButtonTheme(carrier) {
    const btn = document.getElementById('createShipmentBtn');
    if (!btn || !window.senviosCarrierTheme) return;
    const theme = window.senviosCarrierTheme(carrier || '', '');
    btn.classList.add('carrier-colored');
    btn.style.setProperty('--carrier-bg', theme.bg);
    btn.style.setProperty('--carrier-fg', theme.fg);
}

function applyQuoteOptionThemes() {
    if (!window.senviosCarrierTheme) return;
    document.querySelectorAll('.quote-option').forEach(function (opt) {
        const btn = opt.querySelector('.qo-select');
        if (!btn) return;
        const theme = window.senviosCarrierTheme(opt.dataset.carrier || '', '');
        btn.classList.add('carrier-colored');
        btn.style.setProperty('--carrier-bg', theme.bg);
        btn.style.setProperty('--carrier-fg', theme.fg);
    });
    const carrierInput = document.querySelector('input[name="service_carrier"]');
    applyCreateButtonTheme(carrierInput ? carrierInput.value : '');
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', applyQuoteOptionThemes);
} else {
    applyQuoteOptionThemes();
}

function selectQuoteOption(btn) {
    const option = btn.closest('.quote-option');
    if (!option) return;

    const carrier = option.dataset.carrier || '';
    const service = option.dataset.service || '';
    const price = parseFloat(option.dataset.price || '0');

    const carrierInput = document.querySelector('input[name="service_carrier"]');
    const serviceInput = document.querySelector('input[name="service_name"]');
    if (carrierInput) carrierInput.value = carrier;
    if (serviceInput) serviceInput.value = service;

    document.getElementById('selectedCarrier').textContent = carrier;
    document.getElementById('selectedService').textContent = service;
    applyCreateButtonTheme(carrier);
    document.getElementById('selectedPrice').textContent = '$' + price.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' MXN';
    document.getElementById('selectedServiceSummary').classList.remove('empty');

    document.querySelectorAll('.quote-option').forEach(function (el) {
        const isSelected = el === option;
        el.classList.toggle('selected', isSelected);
        const label = el.querySelector('.qo-select');
        if (label) label.textContent = isSelected ? 'Seleccionada' : 'Seleccionar';
    });

    const wrap = document.getElementById('quoteOptionsWrap');
    if (wrap) wrap.hidden = true;

    document.getElementById('serviceCard').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function setPackageType(value) {
    const map = { 'Documento': 'Sobre', 'Sobre': 'Sobre', 'Paquete': 'Caja', 'Carga ligera': 'Caja', 'Caja': 'Caja', 'Tarima': 'Tarima', 'Otro': 'Caja' };
    const normalized = map[value] || 'Caja';
    document.querySelectorAll('input[name="package_type"]').forEach(function (radio) {
        radio.checked = radio.value === normalized;
    });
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
    setPackageType(pkg.package_type || 'Caja');
    setVal('length', pkg.length);
    setVal('width', pkg.width);
    setVal('height', pkg.height);
    setVal('weight', pkg.weight);
    setVal('carta_porte_clave', pkg.carta_porte_clave || '');
    setVal('hs_code', pkg.hs_code || '');
    loadSatDescription(pkg.carta_porte_clave || '');
    const docs = document.getElementById('only_documents');
    if (docs) docs.checked = !!pkg.only_documents;

    hidden.value = pkg.id;
    updateBox.disabled = false;
    updateBox.closest('label').classList.remove('muted');
    updateBox.checked = false;
    saveBox.checked = false;
}

function clearPackage() {
    setVal('saved_package', '');
    setVal('package_id', '');
    ['package_content', 'length', 'width', 'height', 'weight', 'carta_porte_clave', 'hs_code', 'hs_search'].forEach(function (id) { setVal(id, ''); });
    setPackageType('Caja');
    const docs = document.getElementById('only_documents');
    if (docs) docs.checked = false;
    hideHsSuggestions();
    hideSatSuggestions();
    hideSatSelected();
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

/* ── Tipo de entrega mostrado (se elige en la cotización) ── */
function updateDeliveryChip() {
    const hidden = document.getElementById('receiver_delivery_type');
    const chip = document.getElementById('receiverDeliveryChip');
    const text = document.getElementById('receiverDeliveryChipText');
    if (!hidden || !chip || !text) return;

    const isBranch = hidden.value === 'sucursal';
    chip.querySelector('i').className = isBranch ? 'fa-solid fa-store' : 'fa-solid fa-house';
    text.textContent = isBranch ? 'Entrega en sucursal (Ocurre)' : 'Entrega a domicilio';
}

/* ── Lookup de código postal (SEPOMEX / Zippopotam vía servidor) ── */
function resetCpUi(prefix) {
    const status = document.getElementById(prefix + '_cp_status');
    const message = document.getElementById(prefix + '_cp_message');
    const colonies = document.getElementById(prefix + '_cp_colonies');
    if (status) status.className = 'cp-status idle';
    if (message) message.textContent = '';
    if (colonies) colonies.innerHTML = '';
}

function setCpStatus(prefix, state, text) {
    const status = document.getElementById(prefix + '_cp_status');
    const message = document.getElementById(prefix + '_cp_message');
    if (!status || !message) return;
    status.className = 'cp-status ' + state;
    message.textContent = text || '';
}

function renderColonies(prefix, colonies) {
    const wrap = document.getElementById(prefix + '_cp_colonies');
    const colonyInput = document.getElementById(prefix + '_colony');
    if (!wrap) return;
    wrap.innerHTML = '';
    if (!colonies || !colonies.length) return;

    colonies.forEach(function (name) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'cp-colony';
        btn.title = name;
        btn.textContent = name;
        if (colonyInput && colonyInput.value === name) btn.classList.add('active');
        btn.addEventListener('click', function () {
            if (colonyInput) colonyInput.value = name;
            wrap.querySelectorAll('.cp-colony').forEach(function (c) { c.classList.toggle('active', c === btn); });
        });
        wrap.appendChild(btn);
    });
}

function initPostalLookup(prefix) {
    const cpInput = document.getElementById(prefix + '_postal_code');
    const countrySelect = document.getElementById(prefix + '_country');
    if (!cpInput || !countrySelect) return;

    let timer = null;
    let requestId = 0;

    async function lookup() {
        const cp = cpInput.value.replace(/\s+/g, '');
        const country = (countrySelect.value || 'MX').toUpperCase();

        if (!cp) {
            resetCpUi(prefix);
            return;
        }

        if (country === 'MX' && cp.length !== 5) {
            setCpStatus(prefix, 'idle', 'Ingresa los 5 dígitos del código postal.');
            renderColonies(prefix, []);
            return;
        }

        if (country !== 'MX' && cp.length < 3) {
            setCpStatus(prefix, 'idle', 'Ingresa el código postal completo.');
            renderColonies(prefix, []);
            return;
        }

        const currentId = ++requestId;
        setCpStatus(prefix, 'loading', 'Buscando colonias, ciudad y estado…');
        renderColonies(prefix, []);

        try {
            const res = await fetch(POSTAL_ENDPOINT + '?cp=' + encodeURIComponent(cp) + '&country=' + encodeURIComponent(country), {
                headers: { Accept: 'application/json' }
            });
            const payload = await res.json().catch(function () { return {}; });

            if (currentId !== requestId) return;

            if (!res.ok || !payload.success || !payload.data) {
                setCpStatus(prefix, 'error', payload.message || 'Código postal no encontrado.');
                return;
            }

            const data = payload.data;
            setVal(prefix + '_city', data.city || data.municipality || '');
            setVal(prefix + '_state', data.state || '');

            const colonyInput = document.getElementById(prefix + '_colony');
            const colonies = data.colonies || [];
            if (colonyInput && !colonyInput.value && colonies.length === 1) {
                colonyInput.value = colonies[0];
            }

            renderColonies(prefix, colonies);
            setCpStatus(prefix, 'ok', '✓ ' + cp + ' · ' + [data.city, data.state, data.country].filter(Boolean).join(', '));
        } catch (err) {
            if (currentId !== requestId) return;
            setCpStatus(prefix, 'error', 'No se pudo consultar el código postal.');
        }
    }

    cpInput.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(lookup, 350);
    });
    countrySelect.addEventListener('change', function () {
        if (cpInput.value.trim()) lookup();
    });
}

/* ── Tipo de envío: campos en inglés para internacional ── */
function applyShipmentType() {
    const typeInput = document.getElementById('shipment_type');
    const isIntl = typeInput && typeInput.value === 'internacional';

    const note = document.getElementById('internationalNote');
    const descBadge = document.getElementById('productLangBadge');
    const hsBadge = document.getElementById('hsRequiredBadge');
    const desc = document.getElementById('package_content');
    const descHint = document.getElementById('productDescHint');
    const hs = document.getElementById('hs_code');
    const hsHint = document.getElementById('hsHint');

    if (note) note.hidden = !isIntl;
    if (descBadge) descBadge.hidden = !isIntl;
    if (hsBadge) hsBadge.hidden = !isIntl;

    if (desc) {
        desc.required = isIntl;
        desc.placeholder = isIntl ? 'Ej. Cotton t-shirts, 3 pcs' : 'Ej. accesorios, playeras de algodón...';
    }
    if (descHint) {
        descHint.textContent = isIntl
            ? 'Para envíos internacionales, el contenido se usa en aduana: descríbelo en inglés y sé específico.'
            : 'Si lo dejas vacío, se usa el nombre de la clave de Carta Porte.';
    }
    if (hs) hs.required = isIntl;
    if (hsHint) {
        hsHint.textContent = isIntl
            ? 'Obligatorio en envíos internacionales. Busca el producto en inglés o captura los 6 dígitos.'
            : 'Busca por nombre en inglés o captura el código HS de 6 dígitos.';
    }
}

/* ── Búsqueda de código HS (Harmonized System) ── */
function hideHsSuggestions() {
    const wrap = document.getElementById('hsSuggestions');
    if (wrap) {
        wrap.hidden = true;
        wrap.innerHTML = '';
    }
}

function formatHsCode(code) {
    const digits = String(code || '').replace(/\D/g, '');
    if (digits.length <= 4) return digits;
    return digits.slice(0, 4) + '.' + digits.slice(4);
}

function selectHsCode(code) {
    setVal('hs_code', code);
    hideHsSuggestions();
}

function renderHsSuggestions(results) {
    const wrap = document.getElementById('hsSuggestions');
    if (!wrap) return;
    wrap.innerHTML = '';

    if (!results || !results.length) {
        const empty = document.createElement('div');
        empty.className = 'hs-empty';
        empty.textContent = 'Sin resultados. Prueba con otra palabra en inglés o captura el código manualmente.';
        wrap.appendChild(empty);
        wrap.hidden = false;
        return;
    }

    results.forEach(function (item) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'hs-suggestion';

        const code = document.createElement('span');
        code.className = 'hs-code';
        code.textContent = formatHsCode(item.code);
        btn.appendChild(code);

        const desc = document.createElement('span');
        desc.className = 'hs-desc';
        desc.textContent = item.description || '';
        btn.appendChild(desc);

        btn.addEventListener('click', function () { selectHsCode(item.code); });
        wrap.appendChild(btn);
    });

    wrap.hidden = false;
}

/* ── Búsqueda de clave SAT de Carta Porte (catálogo oficial c_ClaveProdServCP) ── */
function hideSatSuggestions() {
    const wrap = document.getElementById('satSuggestions');
    if (wrap) {
        wrap.hidden = true;
        wrap.innerHTML = '';
    }
}

function hideSatSelected() {
    const el = document.getElementById('satSelected');
    if (!el) return;
    el.hidden = true;
    el.innerHTML = '';
}

function renderSatSelected(item) {
    const el = document.getElementById('satSelected');
    if (!el) return;

    if (!item) {
        hideSatSelected();
        return;
    }

    el.innerHTML = '';

    const code = document.createElement('strong');
    code.textContent = item.code;
    el.appendChild(code);

    el.appendChild(document.createTextNode(' · ' + (item.description || '')));

    if (item.keywords) {
        const keywords = document.createElement('small');
        keywords.textContent = 'Palabras similares: ' + item.keywords;
        el.appendChild(keywords);
    }

    if (item.hazardous) {
        const hazard = document.createElement('span');
        hazard.className = 'sat-hazard';
        hazard.textContent = 'Material peligroso';
        el.appendChild(hazard);
    }

    el.hidden = false;
}

async function loadSatDescription(rawCode) {
    const code = String(rawCode || '').replace(/\D/g, '');

    if (code.length !== 8) {
        hideSatSelected();
        return;
    }

    try {
        const res = await fetch(SAT_ENDPOINT + '?q=' + encodeURIComponent(code), {
            headers: { Accept: 'application/json' }
        });
        const payload = await res.json().catch(function () { return {}; });
        const item = (payload.results || []).find(function (row) { return row.code === code; });
        renderSatSelected(item || null);
    } catch (err) {
        hideSatSelected();
    }
}

function selectSatClave(item) {
    setVal('carta_porte_clave', item.code);
    renderSatSelected(item);
    hideSatSuggestions();
}

function renderSatSuggestions(results) {
    const wrap = document.getElementById('satSuggestions');
    if (!wrap) return;
    wrap.innerHTML = '';

    if (!results || !results.length) {
        const empty = document.createElement('div');
        empty.className = 'hs-empty';
        empty.textContent = 'Sin resultados en el catálogo vigente del SAT. Revisa la palabra o captura la clave de 8 dígitos.';
        wrap.appendChild(empty);
        wrap.hidden = false;
        return;
    }

    results.forEach(function (item) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'hs-suggestion';

        const code = document.createElement('span');
        code.className = 'hs-code';
        code.textContent = item.code;
        btn.appendChild(code);

        const info = document.createElement('span');
        info.className = 'hs-desc';
        info.textContent = item.description || '';

        if (item.keywords) {
            const keywords = document.createElement('small');
            keywords.className = 'sat-keywords';
            keywords.textContent = 'También: ' + item.keywords;
            info.appendChild(keywords);
        }

        if (item.hazardous) {
            const hazard = document.createElement('span');
            hazard.className = 'sat-hazard';
            hazard.textContent = 'Material peligroso';
            info.appendChild(hazard);
        }

        btn.appendChild(info);
        btn.addEventListener('click', function () { selectSatClave(item); });
        wrap.appendChild(btn);
    });

    wrap.hidden = false;
}

function initSatSearch() {
    const input = document.getElementById('carta_porte_clave');
    if (!input) return;

    let timer = null;
    let requestId = 0;

    input.addEventListener('input', function () {
        clearTimeout(timer);
        hideSatSelected();

        const q = input.value.trim();

        if (q.length < 2) {
            hideSatSuggestions();
            return;
        }

        timer = setTimeout(async function () {
            const currentId = ++requestId;
            try {
                const res = await fetch(SAT_ENDPOINT + '?q=' + encodeURIComponent(q), {
                    headers: { Accept: 'application/json' }
                });
                const payload = await res.json().catch(function () { return {}; });
                if (currentId !== requestId) return;
                renderSatSuggestions(payload.results || []);
            } catch (err) {
                if (currentId !== requestId) return;
                renderSatSuggestions([]);
            }
        }, 350);
    });

    input.addEventListener('blur', function () {
        const value = input.value.replace(/\D/g, '');
        const selected = document.getElementById('satSelected');
        if (value.length === 8 && selected && selected.hidden) {
            loadSatDescription(value);
        }
    });

    document.addEventListener('click', function (e) {
        const wrap = document.getElementById('satSuggestions');
        if (!wrap || wrap.hidden) return;
        if (!wrap.contains(e.target) && e.target !== input) hideSatSuggestions();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') hideSatSuggestions();
    });

    const initial = input.value.replace(/\D/g, '');
    if (initial.length === 8) loadSatDescription(initial);
}

function initHsSearch() {
    const search = document.getElementById('hs_search');
    if (!search) return;

    let timer = null;
    let requestId = 0;

    search.addEventListener('input', function () {
        clearTimeout(timer);
        const q = search.value.trim();

        if (q.length < 2) {
            hideHsSuggestions();
            return;
        }

        timer = setTimeout(async function () {
            const currentId = ++requestId;
            try {
                const res = await fetch(HS_ENDPOINT + '?q=' + encodeURIComponent(q), {
                    headers: { Accept: 'application/json' }
                });
                const payload = await res.json().catch(function () { return {}; });
                if (currentId !== requestId) return;
                renderHsSuggestions(payload.results || []);
            } catch (err) {
                if (currentId !== requestId) return;
                renderHsSuggestions([]);
            }
        }, 400);
    });

    const hsInput = document.getElementById('hs_code');
    if (hsInput) {
        hsInput.addEventListener('input', function () {
            const digits = hsInput.value.replace(/[^0-9]/g, '').slice(0, 12);
            if (hsInput.value !== digits) hsInput.value = digits;
        });
    }

    document.addEventListener('click', function (e) {
        const wrap = document.getElementById('hsSuggestions');
        if (!wrap || wrap.hidden) return;
        if (!wrap.contains(e.target) && e.target !== search) hideHsSuggestions();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') hideHsSuggestions();
    });
}

/* ── Borrador del formulario para no perder datos al ir atrás ── */
const SHIPMENT_DRAFT_KEY = 'senvios_shipment_draft';
const RESTORE_SHIPMENT_DRAFT = @json(! $errors->any());

function saveShipmentDraft() {
    const form = document.getElementById('shipmentForm');
    if (!form) return;
    const data = {};
    form.querySelectorAll('input[name], select[name], textarea[name]').forEach(function (el) {
        if (['_token', 'quote_number', 'service_carrier', 'service_name', 'shipment_type'].includes(el.name)) return;
        if (el.type === 'checkbox') {
            data['check::' + el.name] = el.checked;
        } else if (el.type === 'radio') {
            if (el.checked) data['radio::' + el.name] = el.value;
        } else if (el.type !== 'file') {
            data['val::' + el.name] = el.value;
        }
    });
    try { sessionStorage.setItem(SHIPMENT_DRAFT_KEY, JSON.stringify(data)); } catch (e) {}
    if (window.SenviosUI) window.SenviosUI.saveState(SHIPMENT_DRAFT_KEY, data);
}

function restoreShipmentDraft() {
    const form = document.getElementById('shipmentForm');
    if (!form || !RESTORE_SHIPMENT_DRAFT) return;
    let data = null;
    try { data = JSON.parse(sessionStorage.getItem(SHIPMENT_DRAFT_KEY) || 'null'); } catch (e) {}
    if (!data && window.SenviosUI) data = window.SenviosUI.loadState(SHIPMENT_DRAFT_KEY);
    if (!data) return;
    form.querySelectorAll('input[name], select[name], textarea[name]').forEach(function (el) {
        if (el.type === 'checkbox') {
            if (Object.prototype.hasOwnProperty.call(data, 'check::' + el.name)) el.checked = !!data['check::' + el.name];
        } else if (el.type === 'radio') {
            if (data['radio::' + el.name] === el.value) el.checked = true;
        } else if (el.type !== 'file' && Object.prototype.hasOwnProperty.call(data, 'val::' + el.name)) {
            el.value = data['val::' + el.name];
        }
    });
}

/* Evita doble envío y muestra estado de carga al crear el envío. */
(function initShipmentSubmitGuard() {
    const form = document.getElementById('shipmentForm');
    if (!form) return;
    let submitting = false;
    const btn = document.getElementById('createShipmentBtn');
    const restoreBtn = function () {
        submitting = false;
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = 'Crear envío <i class="fa-solid fa-arrow-right"></i>';
        }
    };
    form.addEventListener('submit', function (e) {
        if (submitting) { e.preventDefault(); return; }
        submitting = true;
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Creando envío…';
        }
    });
    window.addEventListener('pageshow', restoreBtn);
})();

(function initShipmentDraft() {
    const form = document.getElementById('shipmentForm');
    if (!form) return;
    restoreShipmentDraft();
    form.addEventListener('input', saveShipmentDraft);
    form.addEventListener('change', saveShipmentDraft);
    form.addEventListener('submit', function () {
        try { sessionStorage.removeItem(SHIPMENT_DRAFT_KEY); } catch (e) {}
        if (window.SenviosUI) window.SenviosUI.clearState(SHIPMENT_DRAFT_KEY);
    });
    window.addEventListener('pagehide', saveShipmentDraft);
})();

document.addEventListener('DOMContentLoaded', function () {
    ['sender', 'receiver'].forEach(function (prefix) {
        const selected = document.getElementById(prefix + '_address_id').value;
        if (selected) applyAddress(prefix, selected);
    });
    const pkg = document.getElementById('saved_package').value;
    if (pkg) applyPackage(pkg);

    updateDeliveryChip();
    applyShipmentType();
    initPostalLookup('sender');
    initPostalLookup('receiver');
    initPostalLookup('an');
    initHsSearch();
    initSatSearch();

    const modal = document.getElementById('addressModal');
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeAddressModal();
        });
    }

    const newAddressForm = document.getElementById('addressNewForm');
    if (newAddressForm) {
        newAddressForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const prefix = addressModalPrefix;
            const err = document.getElementById('addressNewError');
            const submit = document.getElementById('addressNewSubmit');
            if (err) { err.hidden = true; err.textContent = ''; }
            if (submit) submit.disabled = true;
            try {
                const res = await fetch(ADDRESS_STORE_ENDPOINT, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(Object.fromEntries(new FormData(newAddressForm).entries()))
                });
                const payload = await res.json().catch(function () { return {}; });
                if (!res.ok || !payload.ok || !payload.address) {
                    let message = 'No se pudo guardar la dirección.';
                    if (res.status === 422 && payload.errors) {
                        message = Object.values(payload.errors).flat().join(' ');
                    }
                    throw new Error(message);
                }
                ['sender', 'receiver'].forEach(function (key) {
                    SAVED_ADDRESSES[key] = SAVED_ADDRESSES[key] || [];
                    SAVED_ADDRESSES[key].unshift(payload.address);
                });
                newAddressForm.hidden = true;
                newAddressForm.reset();
                closeAddressModal();
                applyAddress(prefix, payload.address.id);
            } catch (error) {
                if (err) {
                    err.textContent = error.message || 'No se pudo guardar la dirección.';
                    err.hidden = false;
                }
            } finally {
                if (submit) submit.disabled = false;
            }
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeAddressModal();
    });
});
</script>
@endpush
