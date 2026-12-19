@extends('layouts.app')

@section('content')

    <div class="shipment-page">

        <span class="section-kicker">// NEW SHIPMENT</span>
        <h1 class="page-title">Crear envío</h1>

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

            <div class="shipment-grid">

                {{-- REMITENTE --}}
                <div class="location-card">
                    <div class="card-header-custom">
                        <h4>Remitente</h4>
                        <span>Quién envía el paquete</span>
                    </div>

                    <div class="form-grid">
                        <div>
                            <label>Nombre completo *</label>
                            <input type="text" name="sender_name" value="{{ old('sender_name') }}" required>
                        </div>
                        <div>
                            <label>Empresa</label>
                            <input type="text" name="sender_company" value="{{ old('sender_company') }}">
                        </div>
                        <div>
                            <label>Teléfono</label>
                            <input type="text" name="sender_phone" value="{{ old('sender_phone') }}">
                        </div>
                        <div>
                            <label>Correo</label>
                            <input type="email" name="sender_email" value="{{ old('sender_email') }}">
                        </div>
                    </div>

                    <div class="address-grid">
                        <div class="full">
                            <label>Calle y número</label>
                            <input type="text" name="sender_address" value="{{ old('sender_address') }}">
                        </div>
                        <div>
                            <label>No. interior</label>
                            <input type="text" name="sender_interior" value="{{ old('sender_interior') }}">
                        </div>
                        <div>
                            <label>Colonia</label>
                            <input type="text" name="sender_colony" value="{{ old('sender_colony') }}">
                        </div>
                        <div>
                            <label>Código Postal</label>
                            <input type="text" name="sender_postal_code" value="{{ old('sender_postal_code', request('sender_postal_code')) }}">
                        </div>
                        <div>
                            <label>Ciudad / Municipio</label>
                            <input type="text" name="sender_city" value="{{ old('sender_city') }}">
                        </div>
                        <div>
                            <label>Estado</label>
                            <input type="text" name="sender_state" value="{{ old('sender_state') }}">
                        </div>
                        <div>
                            <label>País</label>
                            <input type="text" name="sender_country" value="{{ old('sender_country', 'MX') }}">
                        </div>
                        <div>
                            <label>Referencias</label>
                            <input type="text" name="sender_references" value="{{ old('sender_references') }}">
                        </div>
                    </div>
                </div>

                {{-- DESTINATARIO --}}
                <div class="location-card">
                    <div class="card-header-custom">
                        <h4>Destinatario</h4>
                        <span>Quién recibe el paquete</span>
                    </div>

                    <div class="form-grid">
                        <div>
                            <label>Nombre completo *</label>
                            <input type="text" name="receiver_name" value="{{ old('receiver_name') }}" required>
                        </div>
                        <div>
                            <label>Empresa</label>
                            <input type="text" name="receiver_company" value="{{ old('receiver_company') }}">
                        </div>
                        <div>
                            <label>Teléfono</label>
                            <input type="text" name="receiver_phone" value="{{ old('receiver_phone') }}">
                        </div>
                        <div>
                            <label>Correo</label>
                            <input type="email" name="receiver_email" value="{{ old('receiver_email') }}">
                        </div>
                    </div>

                    <div class="address-grid">
                        <div class="full">
                            <label>Calle y número</label>
                            <input type="text" name="receiver_address" value="{{ old('receiver_address') }}">
                        </div>
                        <div>
                            <label>No. interior</label>
                            <input type="text" name="receiver_interior" value="{{ old('receiver_interior') }}">
                        </div>
                        <div>
                            <label>Colonia</label>
                            <input type="text" name="receiver_colony" value="{{ old('receiver_colony') }}">
                        </div>
                        <div>
                            <label>Código Postal</label>
                            <input type="text" name="receiver_postal_code" value="{{ old('receiver_postal_code', request('receiver_postal_code')) }}">
                        </div>
                        <div>
                            <label>Ciudad / Municipio</label>
                            <input type="text" name="receiver_city" value="{{ old('receiver_city') }}">
                        </div>
                        <div>
                            <label>Estado</label>
                            <input type="text" name="receiver_state" value="{{ old('receiver_state') }}">
                        </div>
                        <div>
                            <label>País</label>
                            <input type="text" name="receiver_country" value="{{ old('receiver_country', 'MX') }}">
                        </div>
                        <div>
                            <label>Referencias</label>
                            <input type="text" name="receiver_references" value="{{ old('receiver_references') }}">
                        </div>
                    </div>
                </div>

            </div>

            {{-- PAQUETE --}}
            <div class="package-box">
                <div class="card-header-custom">
                    <h4>Información del paquete</h4>
                    <span>Detalles físicos del envío</span>
                </div>

                <div class="package-grid">
                    <div>
                        <label>Tipo</label>
                        <select name="package_type">
                            @foreach (['Documento', 'Sobre', 'Paquete', 'Carga ligera', 'Tarima', 'Otro'] as $type)
                                <option value="{{ $type }}" @selected(old('package_type', 'Paquete') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Peso kg *</label>
                        <input type="number" step="0.01" min="0.1" name="weight" value="{{ old('weight', request('weight')) }}" required>
                    </div>
                    <div>
                        <label>Largo (cm)</label>
                        <input type="number" step="0.01" min="1" name="length" value="{{ old('length', request('length')) }}">
                    </div>
                    <div>
                        <label>Ancho (cm)</label>
                        <input type="number" step="0.01" min="1" name="width" value="{{ old('width', request('width')) }}">
                    </div>
                    <div>
                        <label>Altura (cm)</label>
                        <input type="number" step="0.01" min="1" name="height" value="{{ old('height', request('height')) }}">
                    </div>
                    <div>
                        <label>Valor declarado</label>
                        <input type="number" step="0.01" min="0" name="declared_value" value="{{ old('declared_value', request('declared_value')) }}">
                    </div>
                </div>
            </div>

            <div class="shipment-actions">
                <a href="{{ route('quotes.create') }}" class="btn-back">Volver a cotizar</a>
                <button type="submit" class="btn-next">Crear envío <i class="fa-solid fa-arrow-right"></i></button>
            </div>

        </form>

    </div>

@endsection

@push('styles')
    <style>
        .shipment-page { max-width: 1280px; }
        .page-title { font-size: 44px; font-weight: 900; color: #1e1b4b; margin: 6px 0 22px; }
        .section-kicker { color: #7c3aed; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; }
        .alert-error { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; }
        .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
        .service-banner { background: #f5f3ff; border: 1px solid #ddd6fe; color: #1e1b4b; border-radius: 14px; padding: 12px 18px; margin-bottom: 18px; }
        .shipment-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .location-card, .package-box { background: #fff; border: 1px solid #edf2f7; border-radius: 20px; padding: 24px; }
        .package-box { margin-top: 24px; }
        .card-header-custom { margin-bottom: 20px; }
        .card-header-custom h4 { font-weight: 800; margin: 0 0 4px; color: #1e1b4b; }
        .card-header-custom span { color: #64748b; font-size: 14px; }
        .form-grid, .address-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .address-grid { margin-top: 20px; }
        .address-grid .full { grid-column: span 2; }
        .package-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px; color: #64748b; }
        input, select { width: 100%; height: 50px; border-radius: 14px; border: 1px solid #e2e8f0; padding: 0 16px; background: #fff; }
        .shipment-actions { display: flex; justify-content: space-between; margin-top: 28px; }
        .btn-back { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 14px 24px; text-decoration: none; color: #64748b; font-weight: 700; }
        .btn-next { background: #1e1b4b; color: #fff; border: none; border-radius: 14px; padding: 14px 24px; font-weight: 700; cursor: pointer; }
        @media (max-width: 991px) {
            .shipment-grid, .form-grid, .address-grid, .package-grid { grid-template-columns: 1fr; }
            .address-grid .full { grid-column: auto; }
            .page-title { font-size: 34px; }
        }
    </style>
@endpush
