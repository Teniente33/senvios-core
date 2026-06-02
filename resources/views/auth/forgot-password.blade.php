<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar contraseña · 123 Vuela</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>

        /* ============================================================
           VARIABLES DE MARCA
        ============================================================ */
        :root {
            --brand-blue:        #0c2d67;
            --brand-green:       #64ef52;
            --brand-blue-10:     rgba(12, 45, 103, .10);
            --brand-blue-20:     rgba(12, 45, 103, .20);
            --brand-shadow:      rgba(12, 45, 103, .25);
            --ring:              rgba(100, 239, 82, .25);
            --border-input:      #e7ecf4;
            --text-muted:        #6a7b97;
            --text-heading:      #0b1e40;
        }


        /* ============================================================
           RESET / BASE
        ============================================================ */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, sans-serif;
            background: #f6f8fb;
            color: var(--text-heading);
        }


        /* ============================================================
           LAYOUT PRINCIPAL
        ============================================================ */
        .login-wrap {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }


        /* ============================================================
           PANEL IZQUIERDO
        ============================================================ */
        .pane-left {
            flex: 1 1 50%;
            padding: clamp(2rem, 5vw, 4rem);
            color: #fff;
            position: relative;
            display: flex;
            align-items: center;
            background:
                radial-gradient(1200px 600px at -10% 0%, rgba(100, 239, 82, .18) 0%, rgba(100, 239, 82, 0) 60%),
                linear-gradient(135deg, var(--brand-blue) 0%, #13408a 60%);
            overflow: hidden;
        }

        /* Patrón de fondo logístico */
        .pane-left::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="140" height="140" viewBox="0 0 140 140"><g fill="none" stroke="rgba(255,255,255,0.10)" stroke-width="2"><rect x="20" y="20" width="40" height="40" rx="6"/><path d="M20 40h40"/><rect x="80" y="20" width="40" height="30" rx="6"/><path d="M85 45h30"/><path d="M10 100h50l10 20H20z"/><path d="M95 95h30M85 115h50"/><circle cx="35" cy="120" r="6"/><circle cx="65" cy="120" r="6"/></g></svg>') repeat;
            opacity: .6;
            mix-blend-mode: screen;
        }

        /* Orbe verde decorativo */
        .pane-left::after {
            content: "";
            position: absolute;
            bottom: -120px;
            right: -80px;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(100, 239, 82, .12) 0%, transparent 70%);
            pointer-events: none;
        }


        /* ============================================================
           BLOQUE DE MARCA (dentro del panel izquierdo)
        ============================================================ */
        .brand-block {
            position: relative;
            z-index: 1;
            max-width: 640px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-bottom: 2rem;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .brand-title {
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 1rem;
            font-size: clamp(1.9rem, 2.2rem + 1vw, 3rem);
        }

        .brand-sub {
            color: rgba(255, 255, 255, .9);
            font-size: clamp(.95rem, .9rem + .3vw, 1.05rem);
            margin-bottom: 1.5rem;
        }


        /* ============================================================
           FEATURE CARDS (panel izquierdo)
        ============================================================ */
        .feature {
            display: flex;
            gap: .85rem;
            align-items: flex-start;
            background: rgba(0, 0, 0, .15);
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 14px;
            padding: .85rem 1rem;
            margin-bottom: .75rem;
            backdrop-filter: blur(6px);
            transition: background .25s ease, border-color .25s ease;
        }

        .feature:hover {
            background: rgba(0, 0, 0, .22);
            border-color: rgba(100, 239, 82, .35);
        }

        .feature i {
            color: var(--brand-green);
            margin-top: .15rem;
            flex-shrink: 0;
        }

        /* Feature activo / resaltado para el contexto de recuperación */
        .feature.feature--active {
            background: rgba(100, 239, 82, .12);
            border-color: rgba(100, 239, 82, .45);
        }

        .feature.feature--active i {
            color: var(--brand-green);
        }

        /* Pasos del proceso de recuperación */
        .recovery-steps {
            margin-top: 1.75rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, .15);
        }

        .recovery-steps h6 {
            color: rgba(255, 255, 255, .65);
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .step-item {
            display: flex;
            gap: .85rem;
            align-items: center;
            padding: .6rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .step-item:last-child {
            border-bottom: none;
        }

        .step-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(100, 239, 82, .18);
            border: 1px solid rgba(100, 239, 82, .4);
            color: var(--brand-green);
            font-size: .78rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .step-text {
            font-size: .88rem;
            color: rgba(255, 255, 255, .85);
            line-height: 1.35;
        }


        /* ============================================================
           PANEL DERECHO
        ============================================================ */
        .pane-right {
            flex: 1 1 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(2rem, 5vw, 4rem);
            background: #fff;
        }


        /* ============================================================
           TARJETA DEL FORMULARIO
        ============================================================ */
        .card-login {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border: 1px solid #e9eef5;
            border-radius: 18px;
            box-shadow: 0 12px 30px var(--brand-shadow);
            padding: 1.5rem;
        }

        .hdr {
            text-align: center;
            margin-bottom: 1rem;
        }

        /* Badge de sección */
        .badge-log {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: var(--brand-blue-10);
            color: var(--brand-blue);
            border: 1px solid var(--brand-blue-20);
            padding: .35rem .6rem;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 600;
        }

        /* Badge alternativo con tono naranja/aviso para flujo de recuperación */
        .badge-recovery {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: rgba(245, 158, 11, .10);
            color: #92400e;
            border: 1px solid rgba(245, 158, 11, .30);
            padding: .35rem .6rem;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 600;
        }


        /* ============================================================
           FORMULARIO — INPUTS Y LABELS
        ============================================================ */
        .form-label {
            font-weight: 600;
            color: #0c2048;
        }

        .form-control {
            border: 2px solid var(--border-input);
            border-radius: 12px;
            padding: .8rem .9rem;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .form-control:focus {
            border-color: var(--brand-green);
            box-shadow: 0 0 0 .25rem var(--ring);
            outline: none;
        }

        .form-control::placeholder {
            color: #b0bdd4;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            box-shadow: none;
        }

        .form-control.is-invalid:focus {
            box-shadow: 0 0 0 .25rem rgba(220, 53, 69, .20);
        }

        /* Icono dentro del input */
        .input-icon-wrap {
            position: relative;
        }

        .input-icon-wrap .input-icon {
            position: absolute;
            left: .9rem;
            top: 50%;
            transform: translateY(-50%);
            color: #0c2d67;
            font-size: .9rem;
            pointer-events: none;
        }

        .input-icon-wrap .form-control {
            padding-left: 2.5rem;
        }


        /* ============================================================
           BOTÓN PRINCIPAL
        ============================================================ */
        .btn-brand {
            border-radius: 12px;
            border: 0;
            background-image: linear-gradient(135deg, var(--brand-blue) 0%, #174594 60%, var(--brand-green) 120%);
            color: #fff;
            font-weight: 700;
            padding: .8rem 1rem;
            box-shadow: 0 10px 24px var(--brand-shadow);
            transition: filter .2s ease, box-shadow .2s ease, transform .15s ease;
        }

        .btn-brand:hover {
            color: #fff;
            filter: brightness(1.08);
            box-shadow: 0 14px 32px var(--brand-shadow);
            transform: translateY(-1px);
        }

        .btn-brand:active {
            transform: translateY(0);
        }

        /* Estado de carga del botón */
        .btn-brand .spinner-border {
            width: 1rem;
            height: 1rem;
            border-width: 2px;
        }


        /* ============================================================
           BOTÓN SECUNDARIO (volver al login)
        ============================================================ */
        .btn-outline-brand {
            border-radius: 12px;
            border: 2px solid var(--brand-blue-20);
            color: var(--brand-blue);
            font-weight: 600;
            padding: .65rem 1rem;
            background: transparent;
            transition: background .2s ease, border-color .2s ease, color .2s ease;
        }

        .btn-outline-brand:hover {
            background: var(--brand-blue-10);
            border-color: var(--brand-blue);
            color: var(--brand-blue);
        }


        /* ============================================================
           ENLACES
        ============================================================ */
        .link-brand {
            color: var(--brand-blue);
            text-decoration: none;
            font-weight: 600;
            transition: color .15s ease;
        }

        .link-brand:hover {
            color: #0a4dbf;
            text-decoration: underline;
        }


        /* ============================================================
           DIVISOR
        ============================================================ */
        .divider {
            display: flex;
            align-items: center;
            gap: .75rem;
            color: #7b8aa6;
            font-size: .9rem;
            margin: .75rem 0 1rem;
        }

        .divider::before,
        .divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: #e6ebf3;
        }


        /* ============================================================
           TEXTOS AUXILIARES
        ============================================================ */
        .small-text {
            color: var(--text-muted);
            font-size: .88rem;
        }

        .info-box {
            background: rgba(12, 45, 103, .05);
            border: 1px solid var(--brand-blue-20);
            border-radius: 12px;
            padding: .85rem 1rem;
            font-size: .86rem;
            color: #334e7a;
            line-height: 1.55;
        }

        .info-box i {
            color: var(--brand-blue);
        }


        /* ============================================================
           ALERTA DE ÉXITO (link enviado)
        ============================================================ */
        .alert-success-custom {
            background: rgba(100, 239, 82, .12);
            border: 1px solid rgba(100, 239, 82, .45);
            border-radius: 12px;
            color: #1a4d14;
            padding: .85rem 1rem;
            font-size: .9rem;
            display: flex;
            align-items: flex-start;
            gap: .65rem;
        }

        .alert-success-custom i {
            color: #22a216;
            margin-top: .1rem;
            flex-shrink: 0;
        }


        /* ============================================================
           ALERTA DE ERROR
        ============================================================ */
        .alert-danger-custom {
            background: rgba(220, 53, 69, .08);
            border: 1px solid rgba(220, 53, 69, .30);
            border-radius: 12px;
            color: #7b1d1d;
            padding: .85rem 1rem;
            font-size: .9rem;
            display: flex;
            align-items: flex-start;
            gap: .65rem;
        }

        .alert-danger-custom i {
            color: #dc3545;
            margin-top: .1rem;
            flex-shrink: 0;
        }


        /* ============================================================
           SEPARADOR DE SECCIÓN CON ÍCONO
        ============================================================ */
        .section-sep {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #9aaac4;
            margin: 1.1rem 0 .85rem;
        }

        .section-sep::before,
        .section-sep::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e9eef5;
        }


        /* ============================================================
           INDICADOR DE SEGURIDAD
        ============================================================ */
        .security-row {
            display: flex;
            align-items: center;
            gap: .5rem;
            justify-content: center;
            color: #9aaac4;
            font-size: .8rem;
            margin-top: 1.1rem;
        }

        .security-row i {
            color: #64ef52;
            font-size: .78rem;
        }

        .security-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: #c5cfe0;
            display: inline-block;
        }


        /* ============================================================
           FOOTER DE TARJETA
        ============================================================ */
        .card-footer-hint {
            text-align: center;
            padding-top: 1rem;
            margin-top: .75rem;
            border-top: 1px solid #f0f3f8;
            font-size: .85rem;
            color: var(--text-muted);
        }


        /* ============================================================
           ANIMACIÓN DE ENTRADA
        ============================================================ */
        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-login {
            animation: fadeSlideUp .45s ease both;
        }

        .brand-block > * {
            animation: fadeSlideUp .5s ease both;
        }

        .brand-block > *:nth-child(1) { animation-delay: .05s; }
        .brand-block > *:nth-child(2) { animation-delay: .12s; }
        .brand-block > *:nth-child(3) { animation-delay: .18s; }
        .brand-block > *:nth-child(4) { animation-delay: .24s; }
        .brand-block > *:nth-child(5) { animation-delay: .30s; }
        .brand-block > *:nth-child(6) { animation-delay: .36s; }
        .brand-block > *:nth-child(7) { animation-delay: .42s; }


        /* ============================================================
           RESPONSIVE — ocultar panel izquierdo en móvil
        ============================================================ */
        @media (max-width: 992px) {
            .pane-left {
                display: none;
            }

            .pane-right {
                flex: 1 1 100%;
            }
        }


        /* ============================================================
           RESPONSIVE — ajustes mínimos para pantallas pequeñas
        ============================================================ */
        @media (max-width: 480px) {
            .card-login {
                border-radius: 14px;
                padding: 1.25rem;
            }
        }

    </style>
</head>

<body>

<main class="login-wrap">

    {{-- ========================================================
         PANEL IZQUIERDO — Marca y contexto logístico
    ======================================================== --}}
    <section class="pane-left">

        <div class="brand-block">

            {{-- Logo / nombre --}}
            <div class="brand-logo">
                <h3 class="fw-bold m-0">
                    123 Vuela · Logística y Carga Aérea
                </h3>
            </div>

            {{-- Título principal --}}
            <h1 class="brand-title">
                Recupera el acceso a tu
                <span style="color:var(--brand-green)">cuenta operativa</span>
                en segundos
            </h1>

            {{-- Subtítulo --}}
            <p class="brand-sub">
                Ingresa tu correo electrónico y recibirás un enlace seguro
                para restablecer tu contraseña. Sin fricciones, sin complicaciones.
            </p>

            {{-- Features de plataforma --}}
            <div class="feature feature--active">
                <i class="fa-solid fa-shield-halved"></i>
                <div>
                    <strong>Enlace de recuperación seguro</strong><br>
                    El link expira en 60 minutos y es de un solo uso.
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

            {{-- Pasos del proceso --}}
            <div class="recovery-steps">

                <h6>Cómo funciona</h6>

                <div class="step-item">
                    <div class="step-num">1</div>
                    <div class="step-text">
                        Ingresa el correo asociado a tu cuenta.
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-num">2</div>
                    <div class="step-text">
                        Recibirás un correo con un enlace de restablecimiento.
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-num">3</div>
                    <div class="step-text">
                        Haz clic en el enlace y elige tu nueva contraseña.
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-num">4</div>
                    <div class="step-text">
                        Accede normalmente a la plataforma operativa.
                    </div>
                </div>

            </div>

        </div>

    </section>


    {{-- ========================================================
         PANEL DERECHO — Formulario de recuperación
    ======================================================== --}}
    <section class="pane-right">

        <div class="card-login">

            {{-- Encabezado de tarjeta --}}
            <div class="hdr">

                <span class="badge-recovery">
                    <i class="fa-solid fa-key"></i>
                    Recuperar acceso
                </span>

                <h2 class="mt-3 fw-bold" style="color:var(--brand-blue)">
                    ¿Olvidaste tu contraseña?
                </h2>

                <p class="small-text mb-0">
                    No hay problema. Ingresa tu dirección de correo y te enviaremos
                    un enlace para elegir una nueva contraseña.
                </p>

            </div>


            {{-- ------------------------------------------------
                 ESTADO DE SESIÓN (enlace enviado exitosamente)
            ------------------------------------------------ --}}
            @if (session('status'))
                <div class="alert-success-custom mt-3">
                    <i class="fa-solid fa-circle-check"></i>
                    <div>
                        <strong>¡Enlace enviado!</strong><br>
                        {{ session('status') }}
                    </div>
                </div>
            @endif


            {{-- ------------------------------------------------
                 ERRORES DE VALIDACIÓN
            ------------------------------------------------ --}}
            @if ($errors->any())
                <div class="alert-danger-custom mt-3">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>
                        <strong>Verifica la información:</strong><br>
                        {{ $errors->first() }}
                    </div>
                </div>
            @endif


            <div class="divider mt-3">
                <span>Restablecimiento seguro</span>
            </div>


            {{-- ------------------------------------------------
                 FORMULARIO
            ------------------------------------------------ --}}
            <form method="POST" action="{{ route('password.email') }}" id="forgotForm">

                @csrf

                {{-- CAMPO EMAIL --}}
                <div class="mb-3">

                    <label class="form-label" for="email">
                        <i class="fa-solid fa-envelope me-1"></i>
                        Correo electrónico
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fa-regular fa-envelope input-icon"></i>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="operaciones@123vuela.com.mx"
                            required
                            autofocus
                            autocomplete="email"
                        >
                    </div>

                    @error('email')
                    <div class="invalid-feedback d-block mt-1" style="font-size:.83rem;">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i>
                        {{ $message }}
                    </div>
                    @enderror

                </div>


                {{-- CAJA DE INFORMACIÓN --}}
                <div class="info-box mb-3">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Usaremos este correo <strong>únicamente</strong> para enviarte el
                    enlace de recuperación. El acceso a la plataforma será
                    restringido mientras el proceso esté en curso.
                </div>


                {{-- BOTÓN PRINCIPAL --}}
                <button
                    class="btn btn-brand w-100"
                    type="submit"
                    id="submitBtn"
                >
                    <i class="fa-solid fa-paper-plane me-2"></i>
                    Enviar enlace de recuperación
                </button>


                {{-- SEPARADOR --}}
                <div class="section-sep mt-3">
                    o
                </div>


                {{-- BOTÓN VOLVER AL LOGIN --}}
                <a
                    href="{{ route('login') }}"
                    class="btn btn-outline-brand w-100"
                >
                    <i class="fa-solid fa-arrow-left me-2"></i>
                    Volver a iniciar sesión
                </a>

            </form>


            {{-- ------------------------------------------------
                 INDICADOR DE SEGURIDAD
            ------------------------------------------------ --}}
            <div class="security-row">
                <i class="fa-solid fa-lock"></i>
                <span>Conexión cifrada</span>
                <span class="security-dot"></span>
                <span>Enlace de un solo uso</span>
                <span class="security-dot"></span>
                <span>Expira en 60 min</span>
            </div>


            {{-- ------------------------------------------------
                 FOOTER DE TARJETA
            ------------------------------------------------ --}}
            <div class="card-footer-hint">
                ¿No tienes cuenta?
                <a href="mailto:soporte@123vuela.com.mx" class="link-brand">
                    Contacta a soporte
                </a>
            </div>

        </div>

    </section>

</main>


{{-- ============================================================
     SCRIPTS
============================================================ --}}
<script>

    /**
     * Efecto de carga en el botón de envío para evitar
     * doble clic y dar retroalimentación visual al usuario.
     */
    (function () {

        const form      = document.getElementById('forgotForm');
        const submitBtn = document.getElementById('submitBtn');

        if (!form || !submitBtn) return;

        form.addEventListener('submit', function (e) {

            const email = document.getElementById('email');

            // Validación mínima antes de mostrar estado de carga
            if (!email || !email.value.trim()) return;

            // Deshabilitar botón y mostrar spinner
            submitBtn.disabled = true;

            submitBtn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                'Enviando enlace...';
        });

    })();

</script>

</body>
</html>
