@extends('layouts.app')

@section('content')

    <div class="carrier-create-page">

        <div class="carrier-header">
            <div>
                <div class="section-kicker">// INTEGRACIONES</div>
                <h1 class="page-title">Nueva integración Carrier</h1>
                <p class="page-subtitle">
                    Alta de carrier, cuenta operativa y credenciales API.
                </p>
            </div>

            <a href="{{ route('admin.carriers.index') }}" class="btn-secondary-sv">
                <i class="fa-solid fa-arrow-left"></i>
                Volver
            </a>
        </div>

        <form method="POST" action="{{ route('admin.carriers.store') }}">
            @csrf

            <div class="quote-box">

                <div class="box-head">
                    <div>
                        <h3>
                            <i class="fa-solid fa-plug"></i>
                            Datos del carrier
                        </h3>
                        <p>Configura el proveedor logístico que participará en cotizaciones, guías y rastreo.</p>
                    </div>
                </div>

                <div class="carrier-grid">

                    <div class="form-group">
                        <label>Nombre Carrier</label>
                        <input type="text" name="name" class="form-control-sv" placeholder="ZR Soluciones" required>
                    </div>

                    <div class="form-group">
                        <label>Slug</label>
                        <input type="text" name="slug" class="form-control-sv" placeholder="zr" required>
                    </div>

                    <div class="form-group">
                        <label>Tipo</label>
                        <select name="carrier_type" class="form-control-sv">
                            <option value="courier">Courier</option>
                            <option value="cargo">Cargo</option>
                            <option value="airline">Airline</option>
                            <option value="local">Local</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Estado</label>
                        <select name="status" class="form-control-sv">
                            <option value="active">Activo</option>
                            <option value="inactive">Inactivo</option>
                        </select>
                    </div>

                </div>

            </div>

            <div class="quote-box mt-4">

                <div class="box-head">
                    <div>
                        <h3>
                            <i class="fa-solid fa-building-user"></i>
                            Cuenta del carrier
                        </h3>
                        <p>Registra alias, número de cuenta y ambiente de operación.</p>
                    </div>
                </div>

                <div class="carrier-grid">

                    <div class="form-group">
                        <label>Alias</label>
                        <input type="text" name="account_alias" class="form-control-sv" placeholder="ZR Producción">
                    </div>

                    <div class="form-group">
                        <label>Número de cuenta</label>
                        <input type="text" name="account_number" class="form-control-sv" placeholder="ZR001">
                    </div>

                    <div class="form-group">
                        <label>Ambiente</label>
                        <select name="environment" class="form-control-sv">
                            <option value="sandbox">Sandbox</option>
                            <option value="production">Producción</option>
                        </select>
                    </div>

                </div>

            </div>

            <div class="quote-box mt-4">

                <div class="box-head">
                    <div>
                        <h3>
                            <i class="fa-solid fa-key"></i>
                            Credenciales API
                        </h3>
                        <p>Guarda la URL base, token y llaves de integración. Los datos sensibles se cifran.</p>
                    </div>
                </div>

                <div class="carrier-grid">

                    <div class="form-group wide">
                        <label>API URL</label>
                        <input type="text" name="api_url" class="form-control-sv" placeholder="https://envios.zrsoluciones.com/api/v1">
                    </div>

                    <div class="form-group wide">
                        <label>API Token</label>
                        <input type="password" name="api_token" class="form-control-sv" placeholder="Bearer token / API Key">
                    </div>

                    <div class="form-group">
                        <label>Client ID</label>
                        <input type="text" name="client_id" class="form-control-sv" placeholder="Opcional">
                    </div>

                    <div class="form-group">
                        <label>Client Secret</label>
                        <input type="password" name="client_secret" class="form-control-sv" placeholder="Opcional">
                    </div>

                </div>

            </div>

            <div class="action-row">
                <button type="submit" class="btn-primary-sv">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Guardar Carrier
                </button>
            </div>

        </form>

    </div>

@endsection

@push('styles')
    <style>
        .carrier-create-page{
            max-width:1180px;
            margin:0 auto;
        }

        .carrier-header{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            margin-bottom:28px;
            gap:20px;
        }

        .section-kicker{
            color:#92c832;
            letter-spacing:4px;
            font-size:12px;
            font-weight:900;
            text-transform:uppercase;
            margin-bottom:8px;
        }

        .page-title{
            font-size:52px;
            line-height:1;
            font-weight:900;
            color:#071b3a;
            margin:0;
        }

        .page-subtitle{
            margin-top:14px;
            color:#5f7596;
            font-size:16px;
        }

        .quote-box{
            background:#fff;
            border:1px solid #e5edf7;
            border-radius:28px;
            padding:28px;
            box-shadow:0 14px 40px rgba(15,23,42,.04);
        }

        .box-head{
            display:flex;
            justify-content:space-between;
            margin-bottom:24px;
        }

        .box-head h3{
            margin:0;
            color:#071b3a;
            font-size:22px;
            font-weight:900;
        }

        .box-head h3 i{
            color:#92c832;
            margin-right:8px;
        }

        .box-head p{
            margin:8px 0 0;
            color:#5f7596;
            font-size:14px;
        }

        .carrier-grid{
            display:grid;
            grid-template-columns:repeat(4,minmax(0,1fr));
            gap:18px;
        }

        .form-group{
            display:flex;
            flex-direction:column;
            gap:8px;
        }

        .form-group.wide{
            grid-column:span 2;
        }

        .form-group label{
            font-size:12px;
            text-transform:uppercase;
            letter-spacing:1.5px;
            color:#071b3a;
            font-weight:900;
        }

        .form-control-sv{
            width:100%;
            height:56px;
            border:1px solid #d9e7c9;
            border-radius:18px;
            padding:0 18px;
            color:#071b3a;
            font-weight:800;
            background:#fff;
            outline:none;
        }

        .form-control-sv:focus{
            border-color:#92c832;
            box-shadow:0 0 0 4px rgba(146,200,50,.14);
        }

        .action-row{
            display:flex;
            justify-content:flex-end;
            margin-top:26px;
        }

        .btn-primary-sv,
        .btn-secondary-sv{
            display:inline-flex;
            align-items:center;
            gap:10px;
            min-height:52px;
            padding:0 24px;
            border-radius:18px;
            text-decoration:none;
            border:none;
            font-weight:900;
            cursor:pointer;
        }

        .btn-primary-sv{
            background:#071b3a;
            color:#fff;
            box-shadow:0 12px 30px rgba(7,27,58,.18);
        }

        .btn-secondary-sv{
            background:#fff;
            color:#071b3a;
            border:1px solid #dfe7f2;
        }

        .mt-4{
            margin-top:24px;
        }

        @media(max-width:992px){
            .carrier-grid{
                grid-template-columns:1fr 1fr;
            }

            .page-title{
                font-size:38px;
            }
        }

        @media(max-width:640px){
            .carrier-header{
                flex-direction:column;
            }

            .carrier-grid{
                grid-template-columns:1fr;
            }

            .form-group.wide{
                grid-column:span 1;
            }
        }
    </style>
@endpush
