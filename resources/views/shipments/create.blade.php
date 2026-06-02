@extends('layouts.app')

@section('content')

    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="shipment-header mb-4">

        <span class="section-kicker">
            // NEW SHIPMENT
        </span>

            <h1 class="page-title">
                Crear envío
            </h1>

        </div>

        {{-- TABS --}}
        <div class="shipment-tabs mb-4">

            <button class="tab-btn active">
                <i class="fa-regular fa-user"></i>
                Remitente
            </button>

            <button class="tab-btn">
                <i class="fa-regular fa-user"></i>
                Destinatario
            </button>

            <button class="tab-btn">
                <i class="fa-solid fa-box"></i>
                Paquete
            </button>

            <button class="tab-btn">
                <i class="fa-solid fa-truck"></i>
                Servicio
            </button>

            <button class="tab-btn">
                <i class="fa-regular fa-file"></i>
                Confirmar
            </button>

        </div>

        {{-- MAIN BOX --}}
        <section class="quote-box">

            <form id="shipmentForm">

                <div class="shipment-grid">

                    {{-- REMITENTE --}}
                    <div class="location-card">

                        <div class="card-header-custom">
                            <h4>Remitente</h4>
                            <span>Quién envía el paquete</span>
                        </div>

                        {{-- DATOS --}}
                        <div class="form-grid">

                            <div>
                                <label>Nombre completo</label>
                                <input type="text"
                                       placeholder="Juan Pérez">
                            </div>

                            <div>
                                <label>Empresa</label>
                                <input type="text"
                                       placeholder="123 Vuela">
                            </div>

                            <div>
                                <label>Teléfono</label>
                                <input type="text"
                                       placeholder="+52 777 000 0000">
                            </div>

                            <div>
                                <label>Correo</label>
                                <input type="email"
                                       placeholder="correo@email.com">
                            </div>

                        </div>

                        {{-- TIPO ENTREGA --}}
                        <div class="delivery-section">

                            <label class="delivery-label">
                                Tipo de entrega
                            </label>

                            <div class="delivery-toggle">

                                <button type="button" class="toggle-btn active">
                                    Domicilio
                                </button>

                                <button type="button" class="toggle-btn">
                                    Ocurre
                                </button>

                                <button type="button" class="toggle-btn">
                                    Terminal
                                </button>

                                <button type="button" class="toggle-btn">
                                    Puerto
                                </button>

                            </div>

                        </div>

                        {{-- DIRECCIÓN --}}
                        <div class="address-grid">

                            <div class="full">
                                <label>Calle y número</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>No. interior</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>Colonia</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>Código Postal</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>Ciudad / Municipio</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>Estado</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>País</label>

                                <select>
                                    <option>México</option>
                                    <option>USA</option>
                                </select>
                            </div>

                            <div>
                                <label>Referencias</label>
                                <input type="text">
                            </div>

                        </div>

                    </div>

                    {{-- DESTINATARIO --}}
                    <div class="location-card">

                        <div class="card-header-custom">
                            <h4>Destinatario</h4>
                            <span>Quién recibe el paquete</span>
                        </div>

                        {{-- DATOS --}}
                        <div class="form-grid">

                            <div>
                                <label>Nombre completo</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>Empresa</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>Teléfono</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>Correo</label>
                                <input type="email">
                            </div>

                        </div>

                        {{-- TIPO ENTREGA --}}
                        <div class="delivery-section">

                            <label class="delivery-label">
                                Tipo de entrega
                            </label>

                            <div class="delivery-toggle">

                                <button type="button" class="toggle-btn active">
                                    Domicilio
                                </button>

                                <button type="button" class="toggle-btn">
                                    Ocurre
                                </button>

                                <button type="button" class="toggle-btn">
                                    Terminal
                                </button>

                                <button type="button" class="toggle-btn">
                                    Puerto
                                </button>

                            </div>

                        </div>

                        {{-- DIRECCIÓN --}}
                        <div class="address-grid">

                            <div class="full">
                                <label>Calle y número</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>No. interior</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>Colonia</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>Código Postal</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>Ciudad / Municipio</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>Estado</label>
                                <input type="text">
                            </div>

                            <div>
                                <label>País</label>

                                <select>
                                    <option>México</option>
                                    <option>USA</option>
                                </select>
                            </div>

                            <div>
                                <label>Referencias</label>
                                <input type="text">
                            </div>

                        </div>

                    </div>

                </div>

                {{-- PACKAGE --}}
                <div class="package-box mt-4">

                    <div class="card-header-custom mb-4">
                        <h4>Información del paquete</h4>
                        <span>Detalles físicos del envío</span>
                    </div>

                    <div class="package-grid">

                        <div>
                            <label>Tipo</label>

                            <select>
                                <option>Documento</option>
                                <option>Sobre</option>
                                <option>Paquete</option>
                                <option>Carga ligera</option>
                                <option>Tarima</option>
                                <option>Otro</option>
                            </select>
                        </div>

                        <div>
                            <label>Peso kg</label>
                            <input type="number">
                        </div>

                        <div>
                            <label>Largo</label>
                            <input type="number">
                        </div>

                        <div>
                            <label>Ancho</label>
                            <input type="number">
                        </div>

                        <div>
                            <label>Altura</label>
                            <input type="number">
                        </div>

                        <div>
                            <label>Valor declarado</label>
                            <input type="number">
                        </div>

                    </div>

                </div>

                {{-- ACTIONS --}}
                <div class="shipment-actions">

                    <button type="button"
                            class="btn-back">
                        Atrás
                    </button>

                    <button type="submit"
                            class="btn-next">

                        Continuar

                        <i class="fa-solid fa-arrow-right"></i>

                    </button>

                </div>

            </form>

        </section>

    </div>

@endsection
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
    }

    .shipment-tabs{
        display:flex;
        gap:12px;
        flex-wrap:wrap;
    }

    .tab-btn{
        border:none;
        background:#fff;
        border:1px solid #dbe5f0;
        border-radius:14px;
        padding:12px 18px;
        font-weight:600;
        color:#64748b;
    }

    .tab-btn.active{
        background:#081c3a;
        color:#fff;
    }

    .shipment-grid{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:24px;
    }

    .location-card{
        border:1px solid #edf2f7;
        border-radius:20px;
        padding:24px;
    }

    .card-header-custom{
        margin-bottom:24px;
    }

    .card-header-custom h4{
        font-weight:800;
        margin-bottom:4px;
    }

    .card-header-custom span{
        color:#64748b;
        font-size:14px;
    }

    .form-grid{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:16px;
    }

    .address-grid{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:16px;
        margin-top:20px;
    }

    .address-grid .full{
        grid-column:span 2;
    }

    .package-grid{
        display:grid;
        grid-template-columns:repeat(3,1fr);
        gap:16px;
    }

    PHP ARTISAN SERVE,
    select{
        width:100%;
        height:50px;
        border-radius:14px;
        border:1px solid #dbe5f0;
        padding:0 16px;
    }

    label{
        display:block;
        margin-bottom:8px;
        font-weight:600;
        font-size:13px;
        color:#64748b;
    }

    .delivery-section{
        margin-top:24px;
    }

    .delivery-toggle{
        display:flex;
        gap:10px;
        flex-wrap:wrap;
    }

    .toggle-btn{
        border:none;
        background:#f1f5f9;
        padding:10px 16px;
        border-radius:999px;
        font-weight:600;
    }

    .toggle-btn.active{
        background:#081c3a;
        color:#fff;
    }

    .package-box{
        border:1px solid #edf2f7;
        border-radius:20px;
        padding:24px;
    }

    .shipment-actions{
        display:flex;
        justify-content:space-between;
        margin-top:32px;
    }

    .btn-back{
        background:#fff;
        border:1px solid #dbe5f0;
        border-radius:14px;
        padding:14px 24px;
    }

    .btn-next{
        background:#081c3a;
        color:#fff;
        border:none;
        border-radius:14px;
        padding:14px 24px;
    }

    @media(max-width:991px){

        .shipment-grid{
            grid-template-columns:1fr;
        }

        .form-grid{
            grid-template-columns:1fr;
        }

        .address-grid{
            grid-template-columns:1fr;
        }

        .address-grid .full{
            grid-column:auto;
        }

        .package-grid{
            grid-template-columns:1fr;
        }

    }
</style>
