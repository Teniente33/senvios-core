<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión · Senvios</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root{
            --brand-blue:#0c2d67;
            --brand-green:#64ef52;
            --brand-blue-10: rgba(12,45,103,.10);
            --brand-blue-20: rgba(12,45,103,.20);
            --brand-shadow: rgba(12,45,103,.25);
            --ring: rgba(100,239,82,.25);
        }

        *{
            box-sizing:border-box
        }

        body{
            margin:0;
            font-family: system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,sans-serif;
            background:#f6f8fb;
            color:#0b1e40;
        }

        .login-wrap{
            min-height:100vh;
            display:flex;
            align-items:stretch;
        }

        .pane-left{
            flex:1 1 50%;
            padding:clamp(2rem,5vw,4rem);
            color:#fff;
            position:relative;
            display:flex;
            align-items:center;
            background:
                radial-gradient(1200px 600px at -10% 0%, rgba(100,239,82,.18) 0%, rgba(100,239,82,0) 60%),
                linear-gradient(135deg, var(--brand-blue) 0%, #13408a 60%);
            overflow:hidden;
        }

        .pane-left::before{
            content:"";
            position:absolute;
            inset:0;
            background:
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="140" height="140" viewBox="0 0 140 140"><g fill="none" stroke="rgba(255,255,255,0.10)" stroke-width="2"><rect x="20" y="20" width="40" height="40" rx="6"/><path d="M20 40h40"/><rect x="80" y="20" width="40" height="30" rx="6"/><path d="M85 45h30"/><path d="M10 100h50l10 20H20z"/><path d="M95 95h30M85 115h50"/><circle cx="35" cy="120" r="6"/><circle cx="65" cy="120" r="6"/></g></svg>') repeat;
            opacity:.6;
            mix-blend-mode:screen;
        }

        .brand-block{
            position:relative;
            z-index:1;
            max-width:640px;
        }

        .brand-logo{
            display:flex;
            align-items:center;
            gap:.75rem;
            margin-bottom:2rem;
            font-weight:700;
            letter-spacing:.5px;
        }

        .brand-title{
            font-weight:800;
            line-height:1.15;
            margin-bottom:1rem;
            font-size:clamp(1.9rem, 2.2rem + 1vw, 3rem);
        }

        .brand-sub{
            color:rgba(255,255,255,.9);
            font-size:clamp(.95rem, .9rem + .3vw, 1.05rem);
            margin-bottom:1.5rem;
        }

        .feature{
            display:flex;
            gap:.85rem;
            align-items:flex-start;
            background:rgba(0,0,0,.15);
            border:1px solid rgba(255,255,255,.18);
            border-radius:14px;
            padding:.85rem 1rem;
            margin-bottom:.75rem;
            backdrop-filter:blur(6px);
        }

        .feature i{
            color:var(--brand-green);
            margin-top:.15rem;
        }

        .pane-right{
            flex:1 1 50%;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:clamp(2rem,5vw,4rem);
            background:#fff;
        }

        .card-login{
            width:100%;
            max-width:420px;
            background:#fff;
            border:1px solid #e9eef5;
            border-radius:18px;
            box-shadow:0 12px 30px var(--brand-shadow);
            padding:1.5rem;
        }

        .hdr{
            text-align:center;
            margin-bottom:1rem;
        }

        .badge-log{
            display:inline-flex;
            align-items:center;
            gap:.5rem;
            background:var(--brand-blue-10);
            color:var(--brand-blue);
            border:1px solid var(--brand-blue-20);
            padding:.35rem .6rem;
            border-radius:999px;
            font-size:.78rem;
            font-weight:600;
        }

        .form-label{
            font-weight:600;
            color:#0c2048;
        }

        .form-control{
            border:2px solid #e7ecf4;
            border-radius:12px;
            padding:.8rem .9rem;
        }

        .form-control:focus{
            border-color:var(--brand-green);
            box-shadow:0 0 0 .25rem var(--ring);
        }

        .input-group-text{
            background:#f5f8ff;
            border-color:#e7ecf4;
            border-width:2px;
            border-right:0;
            border-radius:12px 0 0 12px;
            color:#0c2d67;
        }

        .toggle-pass{
            position:absolute;
            right:.75rem;
            top:50%;
            transform:translateY(-50%);
            border:none;
            background:transparent;
            color:#6880a8;
        }

        .btn-brand{
            border-radius:12px;
            border:0;
            background-image:linear-gradient(135deg, var(--brand-blue) 0%, #174594 60%, var(--brand-green) 120%);
            color:#fff;
            font-weight:700;
            padding:.8rem 1rem;
            box-shadow:0 10px 24px var(--brand-shadow);
        }

        .btn-brand:hover{
            color:#fff;
        }

        .link-brand{
            color:var(--brand-blue);
            text-decoration:none;
            font-weight:600;
        }

        .divider{
            display:flex;
            align-items:center;
            gap:.75rem;
            color:#7b8aa6;
            font-size:.9rem;
            margin:.75rem 0 1rem;
        }

        .divider::before,
        .divider::after{
            content:"";
            height:1px;
            flex:1;
            background:#e6ebf3;
        }

        .small-text{
            color:#6a7b97;
            font-size:.88rem;
        }

        @media (max-width:992px){
            .pane-left{
                display:none;
            }

            .pane-right{
                flex:1 1 100%;
            }
        }
    </style>
</head>

<body>

<main class="login-wrap">

    {{-- LEFT --}}
    <section class="pane-left">

        <div class="brand-block">

            <div class="brand-logo">
                <h3 class="fw-bold m-0">
                    123 Vuela · Logística y Carga Aérea
                </h3>
            </div>

            <h1 class="brand-title">
                Gestión de envíos
                <span style="color:var(--brand-green)">rápida</span>,
                <span style="color:var(--brand-green)">segura</span>
                y
                <span style="color:var(--brand-green)">aérea</span>
            </h1>

            <p class="brand-sub">
                Emite guías, rastrea paquetes en tiempo real y controla tu operación logística.
            </p>

            <div class="feature">
                <i class="fa-solid fa-box-open"></i>
                <div>
                    <strong>Etiquetas y guías</strong><br>
                    Genera PDF con QR y tracking.
                </div>
            </div>

            <div class="feature">
                <i class="fa-solid fa-plane-departure"></i>
                <div>
                    <strong>Carga aérea consolidada</strong><br>
                    Optimiza slots y peso volumétrico.
                </div>
            </div>

            <div class="feature">
                <i class="fa-solid fa-truck-fast"></i>
                <div>
                    <strong>Última milla</strong><br>
                    Integra aliados y operadores.
                </div>
            </div>

        </div>

    </section>

    {{-- RIGHT --}}
    <section class="pane-right">

        <div class="card-login">

            <div class="hdr">
                <span class="badge-log">
                    <i class="fa-solid fa-warehouse"></i>
                    Plataforma Operativa
                </span>

                <h2 class="mt-3 fw-bold" style="color:var(--brand-blue)">
                    Iniciar sesión
                </h2>

                <p class="small-text mb-0">
                    Accede para emitir guías y rastrear envíos.
                </p>
            </div>

            {{-- SESSION STATUS --}}
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            {{-- ERRORS --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="divider">
                <span>Acceso seguro</span>
            </div>

            <form method="POST" action="{{ route('login') }}">

                @csrf

                {{-- EMAIL --}}
                <div class="mb-3">

                    <label class="form-label">
                        <i class="fa-solid fa-envelope me-1"></i>
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control"
                        placeholder="operaciones@123vuela.com.mx"
                        required
                        autofocus
                    >
                </div>

                {{-- PASSWORD --}}
                <div class="mb-3 position-relative">

                    <label class="form-label">
                        <i class="fa-solid fa-lock me-1"></i>
                        Contraseña
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="fa-solid fa-key"></i>
                        </span>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="••••••••"
                            required
                        >
                    </div>

                    <button
                        class="toggle-pass"
                        type="button"
                        id="togglePassword"
                    >
                        <i class="fa-regular fa-eye"></i>
                    </button>

                </div>

                {{-- REMEMBER --}}
                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div class="form-check">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            id="remember"
                        >

                        <label class="form-check-label">
                            Recordarme
                        </label>

                    </div>

                    @if (Route::has('password.request'))
                        <a class="link-brand" href="{{ route('password.request') }}">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif

                </div>

                {{-- BUTTON --}}
                <button class="btn btn-brand w-100" type="submit">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>
                    Entrar a la plataforma
                </button>

            </form>

        </div>

    </section>

</main>

<script>

    const passInput = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePassword');

    toggleBtn.addEventListener('click', () => {

        const isPwd = passInput.type === 'password';

        passInput.type = isPwd ? 'text' : 'password';

        toggleBtn.innerHTML = isPwd
            ? '<i class="fa-regular fa-eye-slash"></i>'
            : '<i class="fa-regular fa-eye"></i>';
    });

</script>

</body>
</html>
