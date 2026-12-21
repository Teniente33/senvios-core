<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Senvios · Centro de Envíos')</title>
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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            /* Design system Senvios */
            --primary: #123BFF;
            --primary-dark: #101D52;
            --violet: #783BFF;
            --pink: #ec4899;
            --gradient: linear-gradient(135deg, #123BFF 0%, #783BFF 100%);
            --btn-primary: #123BFF;
            --btn-primary-hover: #0e2fd6;
            --btn-primary-active: #0a24ad;
            --ink: #101828;
            --muted: #667085;
            --bg: #F4F6FF;
            --surface: #ffffff;
            --border: #e4e7ec;
            --lilac: #eef2ff;
            --success: #16A34A;
            --warning: #F59E0B;
            --error: #EF4444;

            /* Alias legacy usados por las vistas */
            --celery: #783BFF;
            --bay-of-many: #123BFF;
            --casper: #c4b5fd;
            --blue-zodiac: #101D52;
            --deco: #ddd6fe;
            --loafer: #f5f3ff;
            --waikawa-gray: #667085;
            --sushi: #6d28d9;
            --atlantis: #783BFF;
            --orange: #ec4899;
            --text: #101828;

            --sidebar-w: 250px;
            --sidebar-rail: 0px;

            --radius: 18px;
            --shadow-sm: 0 1px 2px rgba(16, 24, 40, .05);
            --shadow-md: 0 4px 12px rgba(16, 24, 40, .08);
            --shadow-lg: 0 12px 32px rgba(16, 24, 40, .12);
        }

        html.dark {
            --ink: #f1f5f9;
            --muted: #94a3b8;
            --bg: #0b1226;
            --surface: #111c3a;
            --border: rgba(148, 163, 184, .18);
            --lilac: rgba(120, 59, 255, .12);
        }

        * { box-sizing: border-box; }

        .skip-link {
            position: absolute;
            left: -9999px;
            top: 8px;
            z-index: 100;
            background: var(--btn-primary);
            color: #fff;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
        }
        .skip-link:focus { left: 8px; outline: 3px solid rgba(37, 99, 235, .4); }

        html, body { margin: 0; }

        body {
            background: var(--bg);
            font-family: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, .page-title, .dashboard-title, .card-title {
            font-family: "Plus Jakarta Sans", "Inter", system-ui, sans-serif;
        }

        a { color: var(--primary); }

        ::selection { background: rgba(124, 58, 237, .18); }

        /* ── Shell ─────────────────────────────────────────── */
        .app-shell { display: flex; min-height: 100vh; }

        .app-main {
            flex: 1;
            min-width: 0;
            margin-left: var(--sidebar-w);
            display: flex;
            flex-direction: column;
            transition: margin-left .25s ease;
        }

        body.sidebar-collapsed .app-main { margin-left: 0; }

        /* Expanded sidebar is the default on desktop */
        .senvios-sidebar { width: var(--sidebar-w); }
        body.sidebar-collapsed .senvios-sidebar {
            transform: translateX(-100%);
            visibility: hidden;
        }

        .app-content {
            padding: 26px 32px calc(40px + env(safe-area-inset-bottom, 0px));
            width: 100%;
        }

        .mobile-bottom-nav {
            display: none;
        }
        @media (max-width: 992px) {
            .mobile-bottom-nav {
                display: flex;
                position: fixed;
                left: 0; right: 0; bottom: 0;
                padding: 6px 8px calc(6px + env(safe-area-inset-bottom, 0px));
                background: rgba(255,255,255,.96);
                backdrop-filter: blur(10px);
                border-top: 1px solid var(--border);
                z-index: 50;
                justify-content: space-around;
                gap: 4px;
            }
            .mbn-item {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 2px;
                padding: 6px 4px;
                border: none;
                background: transparent;
                color: #64748b;
                font-size: 10.5px;
                font-weight: 600;
                border-radius: 10px;
                text-decoration: none;
                cursor: pointer;
            }
            .mbn-item i { font-size: 18px; }
            .mbn-item.active { color: var(--primary); }
            .mbn-item.active i { color: var(--primary); }
            .app-content { padding-bottom: 72px; }
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .45);
            backdrop-filter: blur(2px);
            z-index: 45;
        }

        @media (max-width: 992px) {
            .app-main { margin-left: 0; }
            .app-content { padding: 18px 16px 32px; }
            body.sidebar-open .sidebar-backdrop { display: block; }
        }

        /* ── Superficies ───────────────────────────────────── */
        .app-content .stat-card,
        .app-content .panel-card,
        .app-content .table-card,
        .app-content .quote-box,
        .app-content .location-card,
        .app-content .package-box,
        .app-content .shipment-card,
        .app-content .card,
        .app-content .recharge-card {
            border-radius: 18px !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px rgba(15, 23, 42, .04);
        }

        /* ── Botones primarios ─────────────────────────────── */
        body .btn-primary,
        body .btn-next,
        body .btn-mini,
        body .btn-action,
        body .btn-cotizar,
        body .btn-brand,
        body .btn-submit,
        body .create-btn,
        body .action-cell button {
            background: var(--btn-primary) !important;
            background-image: none !important;
            color: #fff !important;
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .12) !important;
            transition: background-color .15s ease, box-shadow .15s ease, transform .1s ease;
        }

        body .btn-primary:hover,
        body .btn-next:hover,
        body .btn-mini:hover,
        body .btn-action:hover,
        body .btn-cotizar:hover,
        body .btn-brand:hover,
        body .btn-submit:hover,
        body .create-btn:hover,
        body .action-cell button:hover {
            background: var(--btn-primary-hover) !important;
            background-image: none !important;
            box-shadow: 0 4px 12px rgba(30, 58, 138, .28) !important;
        }

        body .btn-primary:active,
        body .btn-next:active,
        body .btn-mini:active,
        body .btn-action:active,
        body .btn-cotizar:active,
        body .btn-brand:active,
        body .btn-submit:active,
        body .create-btn:active,
        body .action-cell button:active {
            background: var(--btn-primary-active) !important;
            transform: translateY(1px);
        }

        body .btn-primary:focus-visible,
        body .btn-next:focus-visible,
        body .btn-mini:focus-visible,
        body .btn-action:focus-visible,
        body .btn-cotizar:focus-visible,
        body .btn-brand:focus-visible,
        body .btn-submit:focus-visible,
        body .create-btn:focus-visible,
        body .action-cell button:focus-visible {
            outline: 3px solid rgba(37, 99, 235, .35);
            outline-offset: 2px;
        }

        body .btn-mini.danger {
            background: #dc2626 !important;
            box-shadow: none !important;
        }

        body .btn-sim {
            background: #f5f3ff !important;
            border: 1px solid #ddd6fe !important;
            color: #6d28d9 !important;
        }

        /* ── Inputs ────────────────────────────────────────── */
        .app-content input:not([type="checkbox"]):not([type="radio"]),
        .app-content select,
        .app-content textarea {
            font-family: inherit;
            border-radius: 12px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .app-content input:not([type="checkbox"]):not([type="radio"]):focus,
        .app-content select:focus,
        .app-content textarea:focus {
            outline: none;
            border-color: var(--violet);
            box-shadow: 0 0 0 3px rgba(124, 58, 237, .15);
        }

        /* ── KPI cards ─────────────────────────────────────── */
        .kpi-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px; display: flex; gap: 12px; align-items: flex-start; position: relative; overflow: hidden; transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; will-change: transform; }
        .kpi-card.magnetic { cursor: pointer; }
        .kpi-card.active { border-color: #1e3a8a; box-shadow: 0 0 0 2px rgba(30,58,138,.15); }
        .kpi-icon { width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .kpi-body { flex: 1; min-width: 0; }
        .kpi-label { font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: .5px; font-weight: 600; }
        .kpi-value { font-size: 24px; font-weight: 900; color: #1e3a8a; margin-top: 2px; }
        .kpi-desc { font-size: 12px; color: #94a3b8; margin-top: 2px; }
        .kpi-side { display: flex; flex-direction: column; align-items: flex-end; gap: 4px; }
        .kpi-variation { font-size: 12px; font-weight: 700; }
        .kpi-variation.up { color: #059669; }
        .kpi-variation.down { color: #dc2626; }
        .kpi-trend { font-size: 11px; color: #94a3b8; }
        .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; }

        /* ── Avisos ────────────────────────────────────────── */
        .app-content .alert-success,
        .app-content .flash-status {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 16px;
        }
    </style>

    @stack('styles')
</head>

<body>

<script>
(function () {
    try {
        if (localStorage.getItem('sidebar-collapsed') === '1') {
            document.body.classList.add('sidebar-collapsed');
        }
        var t = localStorage.getItem('theme');
        if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    } catch (e) {}
})();
</script>

<a href="#main-content" class="skip-link">Saltar al contenido principal</a>

<div class="app-shell">

    @include('components.sidebar')

    <div class="sidebar-backdrop" onclick="document.body.classList.remove('sidebar-open')"></div>

    <div class="app-main">
        @include('components.topbar')

        <main class="app-content" id="main-content" tabindex="-1">
            @if (session('status'))
                <div class="flash-status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

</div>

@stack('scripts')

<script>
(function () {
    // Reusable focus trap for custom modals.
    window.trapFocus = function (modal) {
        if (!modal) return function () {};
        var selector = 'a[href], button:not([disabled]), input:not([type="hidden"]):not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])';
        function focusables() {
            return Array.prototype.slice.call(modal.querySelectorAll(selector))
                .filter(function (el) { return el.offsetParent !== null || el === document.activeElement; });
        }
        var previouslyFocused = document.activeElement;
        var nodes = focusables();
        if (nodes.length) nodes[0].focus();
        function handler(e) {
            if (e.key !== 'Tab') return;
            var list = focusables();
            if (!list.length) { e.preventDefault(); return; }
            var first = list[0], last = list[list.length - 1];
            if (e.shiftKey) {
                if (document.activeElement === first) { e.preventDefault(); last.focus(); }
            } else {
                if (document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        }
        modal.addEventListener('keydown', handler);
        return function () {
            modal.removeEventListener('keydown', handler);
            if (previouslyFocused && typeof previouslyFocused.focus === 'function') previouslyFocused.focus();
        };
    };
})();
</script>

<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<script>
(function () {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const touch = ('ontouchstart' in window) || navigator.maxTouchPoints > 0;
    if (reduce || touch) return;
    document.querySelectorAll('.magnetic').forEach(card => {
        let raf = null;
        card.addEventListener('mousemove', e => {
            const r = card.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5;
            const y = (e.clientY - r.top) / r.height - 0.5;
            if (raf) cancelAnimationFrame(raf);
            raf = requestAnimationFrame(() => {
                card.style.transform = `translate(${x*4}px, ${y*4}px) scale(1.02)`;
                card.style.boxShadow = '0 8px 24px rgba(15,23,42,.12)';
            });
        });
        card.addEventListener('mouseleave', () => {
            if (raf) cancelAnimationFrame(raf);
            card.style.transform = '';
            card.style.boxShadow = '';
        });
    });
    // CountUp simple
    document.querySelectorAll('[data-countup]').forEach(el => {
        const target = parseFloat(el.dataset.countup) || 0;
        const dur = 400;
        const start = performance.now();
        const from = 0;
        function step(t) {
            const p = Math.min((t - start) / dur, 1);
            el.textContent = Math.round(from + (target - from) * p);
            if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    });
})();
</script>
<script>
    if (window.lucide) { window.lucide.createIcons(); }
</script>

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js').catch(function () {});
        });
    }
</script>

<nav class="mobile-bottom-nav" aria-label="Navegación móvil">
    <a href="{{ route('dashboard') }}" class="mbn-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i aria-hidden="true" class="fa-solid fa-border-all"></i><span>Inicio</span>
    </a>
    <a href="{{ route('quotes.create') }}" class="mbn-item {{ request()->routeIs('quotes.*') ? 'active' : '' }}">
        <i aria-hidden="true" class="fa-solid fa-calculator"></i><span>Cotizar</span>
    </a>
    <a href="{{ route('shipments.index') }}" class="mbn-item {{ request()->routeIs('shipments.*') ? 'active' : '' }}">
        <i aria-hidden="true" class="fa-solid fa-boxes-stacked"></i><span>Envíos</span>
    </a>
    <a href="{{ route('tracking.index') }}" class="mbn-item {{ request()->routeIs('tracking.*') ? 'active' : '' }}">
        <i aria-hidden="true" class="fa-solid fa-magnifying-glass-location"></i><span>Rastreo</span>
    </a>
    <button type="button" class="mbn-item" onclick="document.body.classList.toggle('sidebar-open')">
        <i aria-hidden="true" class="fa-solid fa-ellipsis"></i><span>Más</span>
    </button>
</nav>

<div id="pwa-install-banner" role="dialog" aria-live="polite"
     style="display:none;position:fixed;bottom:16px;left:50%;transform:translateX(-50%);z-index:80;background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:12px 16px;box-shadow:0 12px 40px rgba(15,23,42,.18);max-width:calc(100vw - 24px);width:360px;align-items:center;gap:12px;">
    <div style="display:flex;align-items:center;gap:12px;flex:1;min-width:0;">
        <img src="/icons/icon-192.png" alt="" width="40" height="40" style="border-radius:10px;flex-shrink:0;" aria-hidden="true">
        <div style="min-width:0;">
            <strong style="display:block;font-size:14px;color:#0f172a;">Instalar Senvios</strong>
            <small style="color:#64748b;font-size:12px;">Acceso rápido desde tu pantalla de inicio</small>
        </div>
    </div>
    <button type="button" id="pwa-install-btn" style="border:none;background:#1e3a8a;color:#fff;border-radius:10px;padding:8px 14px;font-weight:600;font-size:13px;cursor:pointer;flex-shrink:0;">Instalar</button>
    <button type="button" id="pwa-install-dismiss" aria-label="Cerrar" style="border:none;background:transparent;color:#64748b;font-size:18px;cursor:pointer;padding:4px;flex-shrink:0;">&times;</button>
</div>

<script>
(function () {
    var deferredPrompt = null;
    var banner = document.getElementById('pwa-install-banner');
    var installBtn = document.getElementById('pwa-install-btn');
    var dismissBtn = document.getElementById('pwa-install-dismiss');
    if (!banner) return;

    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferredPrompt = e;
        if (sessionStorage.getItem('pwa-dismissed')) return;
        banner.style.display = 'flex';
    });

    if (installBtn) {
        installBtn.addEventListener('click', function () {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            deferredPrompt.userChoice.then(function (choice) {
                if (choice.outcome === 'accepted') banner.style.display = 'none';
                deferredPrompt = null;
            });
        });
    }
    if (dismissBtn) {
        dismissBtn.addEventListener('click', function () {
            banner.style.display = 'none';
            sessionStorage.setItem('pwa-dismissed', '1');
        });
    }
    window.addEventListener('appinstalled', function () {
        banner.style.display = 'none';
        deferredPrompt = null;
    });
})();
</script>

</body>
</html>
