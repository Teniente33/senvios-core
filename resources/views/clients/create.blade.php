@extends('layouts.app')

@section('content')

    <div class="section-kicker">
        CLIENTES
    </div>

    <h1 class="page-title">
        Nuevo Cliente
    </h1>

    <form
        method="POST"
        action="{{ route('clients.store') }}">

        @csrf

        <div class="quote-box">

            <div class="shipment-tabs">

                <button
                    type="button"
                    class="tab-btn active"
                    data-target="persona-fisica">

                    Persona Física

                </button>

                <button
                    type="button"
                    class="tab-btn"
                    data-target="persona-moral">

                    Persona Moral

                </button>

            </div>

            <input
                type="hidden"
                name="person_type"
                id="person_type"
                value="individual">

            {{-- PERSONA FISICA --}}

            <div id="persona-fisica" class="tab-content active">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nombre</label>

                        <input
                            type="text"
                            name="first_name"
                            class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Apellidos</label>

                        <input
                            type="text"
                            name="last_name"
                            class="form-control">
                    </div>

                    <div class="form-group">
                        <label>RFC</label>

                        <input
                            type="text"
                            name="rfc"
                            class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Correo</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Teléfono</label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control">
                    </div>

                </div>

            </div>

            {{-- PERSONA MORAL --}}

            <div id="persona-moral" class="tab-content">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Razón Social</label>

                        <input
                            type="text"
                            name="business_name"
                            class="form-control">
                    </div>

                    <div class="form-group">
                        <label>RFC</label>

                        <input
                            type="text"
                            name="rfc"
                            class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Correo</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Teléfono</label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control">
                    </div>

                </div>

            </div>

        </div>

        {{-- CLASIFICACIÓN CLIENTE --}}

        <div class="quote-box mt-4">

            <h3 class="section-title">
                Clasificación Comercial
            </h3>

            <div class="form-grid">

                <div class="form-group">

                    <label>Tipo de Cliente</label>

                    <select
                        name="client_type"
                        class="form-control">

                        <option value="public">
                            Público
                        </option>

                        <option value="corporate">
                            Corporativo
                        </option>

                        <option value="agent">
                            Agente
                        </option>

                        <option value="partner">
                            Partner
                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label>Límite de Crédito</label>

                    <input
                        type="number"
                        step="0.01"
                        name="credit_limit"
                        class="form-control"
                        value="0">

                </div>

            </div>

        </div>

        {{-- DIRECCIÓN PRINCIPAL --}}

        <div class="quote-box mt-4">

            <h3 class="section-title">
                Dirección Principal
            </h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Código Postal</label>

                    <input
                        type="text"
                        name="postal_code"
                        class="form-control">
                </div>

                <div class="form-group">
                    <label>Estado</label>

                    <input
                        type="text"
                        name="state"
                        class="form-control">
                </div>

                <div class="form-group">
                    <label>Ciudad</label>

                    <input
                        type="text"
                        name="city"
                        class="form-control">
                </div>

                <div class="form-group">
                    <label>Colonia</label>

                    <input
                        type="text"
                        name="neighborhood"
                        class="form-control">
                </div>

                <div class="form-group">
                    <label>Calle</label>

                    <input
                        type="text"
                        name="street"
                        class="form-control">
                </div>

                <div class="form-group">
                    <label>Número</label>

                    <input
                        type="text"
                        name="number"
                        class="form-control">
                </div>

            </div>

        </div>

        <div class="page-actions">

            <button
                type="submit"
                class="btn-primary-large">

                Guardar Cliente

            </button>

        </div>

    </form>

@endsection

@push('styles')

    <style>

        .page-title{
            font-size:52px;
            font-weight:900;
            color:#081c3a;
        }

        .section-kicker{
            color:#ff6b00;
            font-size:12px;
            letter-spacing:4px;
            text-transform:uppercase;
        }

        .quote-box{
            background:#fff;
            border-radius:24px;
            padding:32px;
            border:1px solid #e7edf5;
            margin-bottom:24px;
        }

        .section-title{
            margin-bottom:20px;
            color:#081c3a;
        }

        .form-grid{
            display:grid;
            grid-template-columns:repeat(2,minmax(0,1fr));
            gap:20px;
        }

        .form-group{
            display:flex;
            flex-direction:column;
        }

        .form-group label{
            font-size:13px;
            margin-bottom:8px;
            font-weight:700;
        }

        .form-control{
            border:1px solid #dfe6f1;
            border-radius:14px;
            padding:12px;
        }

        .shipment-tabs{
            display:flex;
            gap:12px;
            margin-bottom:24px;
        }

        .tab-btn{
            border:none;
            background:#eef3fa;
            padding:10px 18px;
            border-radius:14px;
            cursor:pointer;
        }

        .tab-btn.active{
            background:#081c3a;
            color:#fff;
        }

        .tab-content{
            display:none;
        }

        .tab-content.active{
            display:block;
        }

        .page-actions{
            margin-top:30px;
        }

        .btn-primary-large{
            background:#ff6b00;
            color:#fff;
            border:none;
            border-radius:16px;
            padding:16px 28px;
            font-weight:700;
            cursor:pointer;
        }

    </style>

@endpush

@push('scripts')

    <script>

        document.querySelectorAll('.tab-btn')
            .forEach(btn => {

                btn.addEventListener('click', () => {

                    document.querySelectorAll('.tab-btn')
                        .forEach(x => x.classList.remove('active'));

                    document.querySelectorAll('.tab-content')
                        .forEach(x => x.classList.remove('active'));

                    btn.classList.add('active');

                    document
                        .getElementById(
                            btn.dataset.target
                        )
                        .classList.add('active');

                    document
                        .getElementById('person_type')
                        .value =
                        btn.dataset.target === 'persona-moral'
                            ? 'company'
                            : 'individual';

                });

            });

    </script>

@endpush
