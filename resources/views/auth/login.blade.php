<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión · Senvios</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    {{-- PWA --}}
    <link rel="manifest" href="/manifest.webmanifest">
    <meta name="theme-color" content="#2563eb">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Senvios">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" href="/favicon.png">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root{
            --brand-blue:#2563eb;
            --brand-green:#ec4899;
            --brand-blue-10: rgba(37,99,235,.10);
            --brand-blue-20: rgba(37,99,235,.20);
            --brand-shadow: rgba(37,99,235,.25);
            --ring: rgba(236,72,153,.25);
        }
        *{box-sizing:border-box}
        body{
            margin:0;
            font-family: "DM Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background:#f8fafc;
            color:#0f172a;
        }

        .login-wrap{
            min-height:100vh;
            display:flex;
            align-items:stretch;
        }

        /* Left pane (branding) */
        .pane-left{
            flex: 1 1 50%;
            padding: clamp(2rem, 5vw, 4rem);
            color:#fff;
            position:relative;
            display:flex;
            align-items:center;
            background:
                radial-gradient(1200px 600px at -10% 0%, rgba(236,72,153,.22) 0%, rgba(236,72,153,0) 60%),
                linear-gradient(135deg, var(--brand-blue) 0%, #7c3aed 60%);
            overflow:hidden;
        }
        .pane-left::before{
            content:"";
            position:absolute; inset:0;
            background:
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="140" height="140" viewBox="0 0 140 140"><g fill="none" stroke="rgba(255,255,255,0.10)" stroke-width="2"><rect x="20" y="20" width="40" height="40" rx="6"/><path d="M20 40h40"/><rect x="80" y="20" width="40" height="30" rx="6"/><path d="M85 45h30"/><path d="M10 100h50l10 20H20z"/><path d="M95 95h30M85 115h50"/><circle cx="35" cy="120" r="6"/><circle cx="65" cy="120" r="6"/></g></svg>') repeat;
            opacity:.6;
            mix-blend-mode:screen;
        }
        .brand-block{position:relative;z-index:1;max-width:640px}
        .brand-logo{
            display:flex; align-items:center; gap:.75rem; margin-bottom:2rem; font-weight:700;
            letter-spacing:.5px;
        }
        .brand-logo-img{width:54px;height:auto;display:block}

        .brand-title{
            font-weight:800; line-height:1.15; margin-bottom:1rem;
            font-size: clamp(1.9rem, 2.2rem + 1vw, 3rem);
        }
        .brand-sub{
            color: rgba(255,255,255,.9);
            font-size: clamp(.95rem, .9rem + .3vw, 1.05rem);
            margin-bottom:1.5rem;
        }
        .feature{
            display:flex; gap:.85rem; align-items:flex-start;
            background: rgba(0,0,0,.15);
            border:1px solid rgba(255,255,255,.18);
            border-radius:14px;
            padding:.85rem 1rem;
            margin-bottom:.75rem;
            backdrop-filter: blur(6px);
        }
        .feature i{
            color: var(--brand-green);
            margin-top:.15rem;
        }

        /* Right pane (form) */
        .pane-right{
            flex: 1 1 50%;
            display:flex; align-items:center; justify-content:center;
            padding: clamp(2rem, 5vw, 4rem);
            background:#fff;
        }
        .card-login{
            width:100%;
            max-width: 420px;
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:18px;
            box-shadow: 0 12px 30px var(--brand-shadow);
            padding: 1.5rem;
        }
        .card-login .hdr{
            text-align:center; margin-bottom:1rem;
        }
        .badge-log{
            display:inline-flex; align-items:center; gap:.5rem;
            background: var(--brand-blue-10);
            color: var(--brand-blue);
            border:1px solid var(--brand-blue-20);
            padding:.35rem .6rem; border-radius:999px; font-size:.78rem; font-weight:600;
        }

        .form-label{font-weight:600; color:#0f172a}
        .form-control{
            border:2px solid #e2e8f0; border-radius:12px; padding:.8rem .9rem;
            transition:border-color .2s, box-shadow .2s, transform .2s;
            background:#fff;
        }
        .form-control:focus{
            border-color: var(--brand-green);
            box-shadow: 0 0 0 .25rem var(--ring);
            transform: translateY(-1px);
        }

        .input-group-text{
            background:#eef2ff; border-color:#e2e8f0; border-width:2px; border-right:0; border-radius:12px 0 0 12px;
            color:#2563eb;
        }
        .toggle-pass{
            position:absolute; right:.75rem; top:50%; transform:translateY(-50%);
            border:none; background:transparent; color:#64748b;
        }

        .btn-brand{
            border-radius:12px;
            border:0;
            background:#1e3a8a;
            color:#fff;
            font-weight:700;
            padding:.8rem 1rem;
            box-shadow:0 2px 8px rgba(30,58,138,.25);
            transition:background-color .15s ease, box-shadow .15s ease;
        }
        .btn-brand:hover{ background:#172f6f; color:#fff; box-shadow:0 4px 12px rgba(30,58,138,.3) }
        .btn-brand:active{ background:#122457 }

        .link-brand{ color: var(--brand-blue); text-decoration: none; font-weight:600 }
        .link-brand:hover{ color: #172f6f; text-decoration: underline }

        .divider{
            display:flex; align-items:center; gap:.75rem; color:#7b8aa6; font-size:.9rem; margin:.75rem 0 1rem;
        }
        .divider::before,.divider::after{content:""; height:1px; flex:1; background:#e6ebf3}

        .small-text{color:#6a7b97; font-size:.88rem}
        .kbd{font-family: ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace; padding:.1rem .35rem; border:1px solid #c9d6ea; border-radius:6px; background:#f5f8ff; color:#0c2d67}

        @media (max-width: 992px){
            .pane-left{display:none}
            .pane-right{flex:1 1 100%}
        }
    </style>
</head>
<body>

<main class="login-wrap">
    {{-- LEFT (branding) --}}
    <section class="pane-left">
        <div class="brand-block">
            <div class="brand-logo">
                <img src="{{ asset('images/senvios-logo-white.svg') }}" alt="Senvios" class="brand-logo-img">
                <span>Senvios · Centro de Envíos</span>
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
                <div><strong>Etiquetas y guías</strong><br>Genera PDF con QR y tracking.</div>
            </div>
            <div class="feature">
                <i class="fa-solid fa-plane-departure"></i>
                <div><strong>Carga aérea consolidada</strong><br>Optimiza slots y peso volumétrico.</div>
            </div>
            <div class="feature">
                <i class="fa-solid fa-truck-fast"></i>
                <div><strong>Última milla</strong><br>Integra aliados y operadores.</div>
            </div>
            <div class="feature">
                <i class="fa-solid fa-shield-halved"></i>
                <div><strong>Visibilidad &amp; control</strong><br>Estados del envío, incidencias y bitácora.</div>
            </div>
        </div>
    </section>

    {{-- RIGHT (form) --}}
    <section class="pane-right">
        <div class="card-login">
            <div class="hdr">
                <span class="badge-log"><i class="fa-solid fa-warehouse"></i> Plataforma Operativa</span>
                <h2 class="mt-3 fw-bold" style="color:var(--brand-blue)">Iniciar sesión</h2>
                <p class="small-text mb-0">Accede para emitir guías, rastrear envíos y gestionar tu operación.</p>
            </div>

            {{-- SESSION STATUS --}}
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            {{-- ERRORS --}}
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            {{-- Social login (optional) --}}
            <button type="button" class="btn w-100 mb-3 border" id="btnGoogle" style="border-color:#e2e8f0; border-width:2px;">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="" width="20" class="me-2">
                Continuar con Google
            </button>

            <div class="divider"><span>o con tu correo</span></div>

            <form method="POST" action="{{ route('login') }}" novalidate id="loginForm">
                @csrf

                {{-- EMAIL --}}
                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="fa-solid fa-envelope me-1"></i> Correo electrónico
                    </label>
                    <input type="email" class="form-control" id="email" name="email"
                           value="{{ old('email') }}" placeholder="tu@correo.com" autocomplete="username" required autofocus>
                    <div class="invalid-feedback">Ingresa un correo válido.</div>
                </div>

                {{-- PASSWORD --}}
                <div class="mb-3 position-relative">
                    <label for="password" class="form-label">
                        <i class="fa-solid fa-lock me-1"></i> Contraseña
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-key"></i></span>
                        <input type="password" class="form-control" id="password" name="password"
                               placeholder="••••••••" autocomplete="current-password" required minlength="6">
                    </div>
                    <button class="toggle-pass" type="button" id="togglePassword" aria-label="Mostrar u ocultar contraseña">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                    <div class="invalid-feedback">La contraseña debe tener al menos 6 caracteres.</div>
                </div>

                {{-- REMEMBER / FORGOT --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Recordarme</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a class="link-brand" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                    @endif
                </div>

                {{-- SUBMIT --}}
                <button class="btn btn-brand w-100" type="submit">
                    <i class="fa-solid fa-right-to-bracket me-2"></i> Entrar a la plataforma
                </button>
            </form>

            <div class="text-center mt-3">
                <span class="small-text">¿Aún no tienes cuenta?</span>
                @if (Route::has('register'))
                    <a class="link-brand ms-1" href="{{ route('register') }}">Crear cuenta</a>
                @endif
            </div>

            <hr class="my-4">

            <div class="small-text">
                <strong>Tips:</strong> Usa <span class="kbd">Ctrl</span> + <span class="kbd">Enter</span> para enviar. Mantén tu sesión segura activando 2FA en Ajustes.
            </div>
        </div>
    </section>
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Google (demo)
    document.getElementById('btnGoogle').addEventListener('click', () => {
        alert('Aquí iría tu integración real con Google Sign-In (OAuth).');
    });

    // Mostrar/ocultar contraseña
    const passInput = document.getElementById('password');
    const toggleBtn  = document.getElementById('togglePassword');
    toggleBtn.addEventListener('click', () => {
        const isPwd = passInput.type === 'password';
        passInput.type = isPwd ? 'text' : 'password';
        toggleBtn.innerHTML = isPwd
            ? '<i class="fa-regular fa-eye-slash"></i>'
            : '<i class="fa-regular fa-eye"></i>';
        passInput.focus();
    });

    // Validación Bootstrap + UX
    const form = document.getElementById('loginForm');
    form.addEventListener('submit', function (e) {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.classList.add('was-validated');
    }, false);

    // Ctrl+Enter para enviar
    document.addEventListener('keydown', (e) => {
        if (e.ctrlKey && e.key === 'Enter') {
            form.requestSubmit();
        }
    });
</script>

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js').catch(function () {});
        });
    }
</script>

</body>
</html>
