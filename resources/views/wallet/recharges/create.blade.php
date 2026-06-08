@extends('layouts.app')

@section('content')

    @include('partials.senvios-wallet-style')

    @php
        $wallet = auth()->user()->wallet;
    @endphp

    <div class="container-fluid">

        <div class="mb-4">
            <div class="section-kicker">Mi Wallet</div>
            <h1 class="page-title">Solicitar recarga</h1>
            <p class="text-muted">
                Registra tu transferencia SPEI y adjunta el comprobante para validación del área de Finanzas.
            </p>
        </div>

        <div class="shipment-tabs mb-4">
            <a href="{{ route('wallet.index') }}" class="tab-btn">
                Saldo
            </a>

            <a href="{{ route('wallet.transactions') }}" class="tab-btn">
                Movimientos
            </a>

            <a href="{{ route('wallet.recharges.index') }}" class="tab-btn active">
                Recargas
            </a>
        </div>

        <div class="shipment-grid">

            <div class="quote-box">

                <div class="card-header-custom">
                    <h4>Nueva solicitud</h4>
                    <span>Completa los datos de tu transferencia para solicitar saldo.</span>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        Revisa los campos marcados antes de continuar.
                    </div>
                @endif

                <form action="{{ route('wallet.recharges.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-grid">
                        <div>
                            <label>Monto a recargar</label>
                            <input
                                type="number"
                                name="amount"
                                min="100"
                                step="0.01"
                                value="{{ old('amount') }}"
                                placeholder="Ej. 5000"
                                required
                            >
                            @error('amount')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div>
                            <label>Método</label>
                            <select disabled>
                                <option>SPEI</option>
                            </select>
                            <small class="text-muted">
                                Por ahora las recargas se validan manualmente.
                            </small>
                        </div>
                    </div>

                    <div class="address-grid">
                        <div class="full">
                            <label>Referencia bancaria</label>
                            <input
                                type="text"
                                name="reference"
                                value="{{ old('reference') }}"
                                placeholder="Folio, referencia o clave de rastreo"
                            >
                            @error('reference')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="full">
                            <label>Comprobante</label>
                            <input
                                type="file"
                                name="receipt_file"
                                accept=".jpg,.jpeg,.png,.pdf"
                            >
                            <small class="text-muted">
                                Formatos permitidos: JPG, PNG o PDF. Máximo 5 MB.
                            </small>
                            @error('receipt_file')
                            <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="full">
                            <label>Observaciones</label>
                            <textarea
                                name="notes"
                                placeholder="Comentarios adicionales para Finanzas"
                            >{{ old('notes') }}</textarea>
                            @error('notes')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="shipment-actions">
                        <a href="{{ route('wallet.recharges.index') }}" class="btn-back">
                            Volver
                        </a>

                        <button type="submit" class="btn-next">
                            Enviar solicitud
                        </button>
                    </div>
                </form>

            </div>

            <div class="location-card">

                <div class="card-header-custom">
                    <h4>Datos de Wallet</h4>
                    <span>Información visible para identificar tu cuenta.</span>
                </div>

                <div class="package-box mb-3">
                    <label>Wallet</label>
                    <div class="folio">
                        {{ $wallet?->wallet_number ?? 'Wallet sin folio' }}
                    </div>
                </div>

                <div class="package-box mb-3">
                    <label>Saldo actual</label>
                    <div class="money" style="font-size:34px;">
                        ${{ number_format($wallet?->balance ?? 0, 2) }}
                    </div>
                </div>

                <div class="package-box mb-3">
                    <div class="card-header-custom">
                        <h4>Datos SPEI</h4>
                        <span>Estos datos se configurarán con tu banco operativo.</span>
                    </div>

                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Banco</span>
                        <strong>Pendiente</strong>
                    </div>

                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Beneficiario</span>
                        <strong>Senvios</strong>
                    </div>

                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">CLABE</span>
                        <strong>Pendiente</strong>
                    </div>

                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Concepto sugerido</span>
                        <strong>{{ $wallet?->wallet_number ?? 'WALLET' }}</strong>
                    </div>
                </div>

                <div class="info-note">
                    La solicitud quedará en estado <strong>pendiente</strong>. Finanzas validará el comprobante y, al aprobarlo, el saldo se acreditará automáticamente.
                </div>

            </div>

        </div>

    </div>

@endsection
