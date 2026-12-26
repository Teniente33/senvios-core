@php
    $senviosSkin = app(\App\Services\Skins\SkinService::class)->resolve(auth()->user());
    $senviosBusinessSkin = $senviosSkin === \App\Services\Skins\SkinService::BUSINESS;
    $senviosCorporativoSkin = $senviosSkin === \App\Services\Skins\SkinService::CORPORATIVO;
@endphp
<!DOCTYPE html>
<html lang="es" data-skin="{{ $senviosSkin }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Senvios · Centro de Envíos')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    {{-- PWA --}}
    <link rel="manifest" href="/manifest.webmanifest">
    <meta name="theme-color" content="{{ $senviosCorporativoSkin ? '#0a1f3d' : ($senviosBusinessSkin ? '#0f2742' : '#2563eb') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Senvios">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" href="/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            /* Paleta Senvios */
            /* Paleta oficial de senvios.com */
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --indigo: #4f46e5;
            --violet: #7c3aed;
            --purple: #9333ea;
            --pink: #ec4899;
            --rose: #ec4899;
            --gradient: linear-gradient(135deg, #2563eb 0%, #7c3aed 50%, #ec4899 100%);
            --btn-primary: #2563eb;
            --btn-primary-hover: #1d4ed8;
            --btn-primary-active: #1e40af;
            --btn-gradient: linear-gradient(135deg, #2563eb 0%, #7c3aed 50%, #ec4899 100%);
            --btn-gradient-hover: linear-gradient(135deg, #1d4ed8 0%, #6d28d9 50%, #db2777 100%);
            --ink: #0f172a;
            --muted: #64748b;
            --bg: #f8fafc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --lilac: #f1f0ff;

            /* Alias legacy usados por las vistas */
            --celery: #7c3aed;
            --bay-of-many: #2563eb;
            --casper: #c4b5fd;
            --blue-zodiac: #1e1b4b;
            --deco: #ddd6fe;
            --loafer: #f5f3ff;
            --waikawa-gray: #64748b;
            --sushi: #6d28d9;
            --atlantis: #7c3aed;
            --orange: #ec4899;
            --text: #0f172a;

            --sidebar-w: 248px;
            --sidebar-rail: 84px;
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

        html, body { margin: 0; max-width: 100%; overflow-x: hidden; overflow-x: clip; }
        .app-shell, .app-main { max-width: 100%; }
        .app-main { overflow-x: clip; }

        body {
            background-color: #ffffff;
            background-image:
                radial-gradient(640px 440px at 4% 0%, rgba(37, 99, 235, .10), transparent 62%),
                radial-gradient(620px 480px at 96% 6%, rgba(124, 58, 237, .10), transparent 62%),
                radial-gradient(720px 520px at 72% 100%, rgba(236, 72, 153, .07), transparent 62%);
            background-attachment: fixed;
            font-family: "DM Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, .page-title, .dashboard-title, .card-title {
            font-family: "Sora", "DM Sans", system-ui, sans-serif;
        }

        a { color: var(--primary); }

        ::selection { background: rgba(124, 58, 237, .18); }

        /* ── Shell ─────────────────────────────────────────── */
        .app-shell { display: flex; min-height: 100vh; }

        .app-main {
            flex: 1;
            min-width: 0;
            width: 100%;
            margin-left: var(--sidebar-w);
            display: flex;
            flex-direction: column;
        }

        @media (min-width: 993px) {
            body.sidebar-collapsed .app-main { margin-left: var(--sidebar-rail) !important; }
        }

        .app-content {
            padding: 26px 32px calc(40px + env(safe-area-inset-bottom, 0px));
            width: 100%;
            min-width: 0;
            max-width: 100%;
        }

        /* Los módulos llenan el ancho disponible (sin hueco al ocultar la sidebar) */
        .app-content .admin-page,
        .app-content .tracking-page,
        .app-content .stats-page,
        .app-content .shipments-page,
        .app-content .shipment-page,
        .app-content .detail-page,
        .app-content .simple-page,
        .app-content .pay-page,
        .app-content .dashboard-wrapper,
        .app-content .dash,
        .app-content .wallet-page:not(.acct-page) {
            max-width: none !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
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
            .app-main { margin-left: 0 !important; }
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

        /* ── Cajas resaltadas en todos los módulos ─────────── */
        .app-content .card,
        .app-content .panel-card,
        .app-content .table-card,
        .app-content .quote-box,
        .app-content .location-card,
        .app-content .package-box,
        .app-content .shipment-card,
        .app-content .recharge-card,
        .app-content .stat-card,
        .app-content .flow-card,
        .app-content .chart-card,
        .app-content .stat-tile,
        .app-content .kpi-card,
        .app-content .wallet-kpi {
            background: linear-gradient(135deg, #f5f3ff 0%, #fafbff 100%) !important;
            border: 1px solid #ddd6fe !important;
            border-left: 4px solid #7c3aed !important;
            box-shadow: 0 4px 14px rgba(124, 58, 237, .08) !important;
        }
        .app-content .card h2,
        .app-content .card h3,
        .app-content .panel-card h2,
        .app-content .panel-card h3,
        .app-content .flow-card h2,
        .app-content .flow-card h3,
        .app-content .quote-box h2,
        .app-content .quote-box h3,
        .app-content .shipment-card h3,
        .app-content .chart-card h3,
        .app-content .package-box h2,
        .app-content .location-card h2,
        .app-content .recharge-card h2,
        .app-content .table-card h2 {
            color: #4c1d95 !important;
        }
        .app-content .card label,
        .app-content .panel-card label,
        .app-content .flow-card label,
        .app-content .quote-box label,
        .app-content .shipment-card label,
        .app-content .package-box label,
        .app-content .location-card label,
        .app-content .recharge-card label {
            color: #4c1d95;
            font-weight: 700;
        }
        .app-content .card input:not([type="checkbox"]):not([type="radio"]),
        .app-content .panel-card input:not([type="checkbox"]):not([type="radio"]),
        .app-content .card select,
        .app-content .panel-card select,
        .app-content .quote-box input:not([type="checkbox"]):not([type="radio"]),
        .app-content .shipment-card input:not([type="checkbox"]):not([type="radio"]),
        .app-content .recharge-card input:not([type="checkbox"]):not([type="radio"]) {
            border-color: #c4b5fd;
            background: #fff;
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
            background: var(--btn-gradient) !important;
            color: #fff !important;
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 14px rgba(124, 58, 237, .25) !important;
            transition: box-shadow .15s ease, transform .1s ease, filter .15s ease;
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
            background: var(--btn-gradient-hover) !important;
            box-shadow: 0 8px 24px rgba(124, 58, 237, .38) !important;
            transform: translateY(-1px);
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
            background: var(--btn-gradient-hover) !important;
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(124, 58, 237, .25) !important;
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

        /* ── Encabezado homologado con Inicio ──────────────── */
        .page-head {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 18px;
            padding: 26px 32px;
            border-radius: 22px;
            background: linear-gradient(115deg, #2563eb 0%, #7c3aed 55%, #ec4899 130%);
            color: #fff;
            box-shadow: 0 18px 40px rgba(124, 58, 237, .25);
        }
        .page-head::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 82% 20%, rgba(255, 255, 255, .22), transparent 46%),
                        radial-gradient(circle at 8% 110%, rgba(255, 255, 255, .14), transparent 42%);
            pointer-events: none;
        }
        .page-head > * { position: relative; z-index: 1; }
        .page-head .ph-title {
            margin: 0;
            font-family: "Sora", "DM Sans", system-ui, sans-serif;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -.8px;
            line-height: 1.1;
            color: #fff;
        }
        .page-head .ph-sub { margin: 6px 0 0; font-size: 15px; color: #dbeafe; }
        .page-head .ph-crumb { font-size: 11.5px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #dbeafe; opacity: .92; margin-bottom: 4px; }
        .page-head .ph-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .page-head .status-badge { box-shadow: 0 4px 12px rgba(15, 23, 42, .16); }
        @media (max-width: 640px) {
            .page-head { padding: 20px 20px; border-radius: 18px; }
            .page-head .ph-title { font-size: 26px; }
        }
        .ph-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 44px;
            padding: 0 20px;
            border: none;
            border-radius: 12px;
            background: #fff;
            color: #2563eb;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(15, 23, 42, .18);
            transition: filter .15s ease, transform .1s ease;
        }
        .ph-btn:hover { transform: translateY(-1px); color: #1d4ed8; filter: brightness(.97); }

        /* ── KPI cards (estilo Inicio) ─────────────────────── */
        .kpi-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 18px 20px; display: flex; gap: 16px; align-items: center; position: relative; overflow: hidden; box-shadow: 0 2px 6px rgba(15, 23, 42, .05), 0 10px 26px rgba(15, 23, 42, .06); transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; will-change: transform; }
        .kpi-card.magnetic { cursor: pointer; }
        .kpi-card:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(15, 23, 42, .10); border-color: #dbeafe; }
        .kpi-card.active { border-color: #2563eb; box-shadow: 0 0 0 2px rgba(37,99,235,.15); }
        .kpi-icon { width: 52px; height: 52px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 21px; flex-shrink: 0; }
        .kpi-body { flex: 1; min-width: 0; }
        .kpi-label { font-size: 13.5px; color: #475569; font-weight: 600; }
        .kpi-value { font-family: "Sora", system-ui, sans-serif; font-size: 30px; font-weight: 800; line-height: 1.1; color: #2563eb; margin-top: 2px; }
        .kpi-desc { font-size: 12.5px; color: #64748b; margin-top: 2px; }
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

    @if ($senviosBusinessSkin)
        @include('partials.skin-business')
    @endif
    @if ($senviosCorporativoSkin)
        @include('partials.skin-corporativo')
    @endif
</head>

<body class="{{ $senviosBusinessSkin ? 'skin-business' : '' }}{{ $senviosCorporativoSkin ? ' skin-corporativo' : '' }}">

<script>
    try {
        // En escritorio el menú inicia como riel de iconos; solo se fija abierto si el usuario lo elige.
        if (localStorage.getItem('senvios-sidebar-collapsed') !== '0') {
            document.body.classList.add('sidebar-collapsed');
        }
    } catch (e) {}
</script>

<a href="#main-content" class="skip-link">Saltar al contenido principal</a>

<div class="app-shell">

    @include('components.sidebar')

    <div class="sidebar-backdrop" onclick="closeSidebar()"></div>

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

<script>
(function () {
    function isDesktop() { return window.innerWidth > 992; }
    function isCollapsed() { return document.body.classList.contains('sidebar-collapsed'); }

    function updatePinButton() {
        var btn = document.getElementById('sidebarPinBtn');
        if (!btn) return;
        var collapsed = isCollapsed();
        var label = collapsed ? 'Fijar menú abierto' : 'Ocultar menú (dejar iconos)';
        btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        btn.setAttribute('title', label);
        btn.setAttribute('aria-label', label);
    }

    function setCollapsed(collapsed) {
        document.body.classList.toggle('sidebar-collapsed', collapsed);
        try { localStorage.setItem('senvios-sidebar-collapsed', collapsed ? '1' : '0'); } catch (e) {}
        updatePinButton();
        if (window.updateSidebarToggle) window.updateSidebarToggle();
    }

    window.toggleSidebarDesktop = function () {
        if (!isDesktop()) return;
        setCollapsed(!isCollapsed());
    };

    updatePinButton();

    window.addEventListener('resize', function () {
        if (isDesktop()) document.body.classList.remove('sidebar-open');
        updatePinButton();
    });
})();
</script>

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

<style>
    @media (max-width: 992px) {
        #pwa-install-banner { bottom: calc(90px + env(safe-area-inset-bottom, 0px)) !important; }
    }
</style>
<div id="pwa-install-banner" role="dialog" aria-live="polite"
     style="display:none;position:fixed;bottom:16px;left:50%;transform:translateX(-50%);z-index:80;background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:12px 16px;box-shadow:0 12px 40px rgba(15,23,42,.18);max-width:calc(100vw - 24px);width:360px;align-items:center;gap:12px;">
    <div style="display:flex;align-items:center;gap:12px;flex:1;min-width:0;">
        <img src="/icons/icon-192.png" alt="" width="40" height="40" style="border-radius:10px;flex-shrink:0;" aria-hidden="true">
        <div style="min-width:0;">
            <strong style="display:block;font-size:14px;color:#0f172a;">¿Instalar Senvios?</strong>
            <small style="color:#64748b;font-size:12px;">Acceso rápido desde tu pantalla de inicio</small>
        </div>
    </div>
    <button type="button" id="pwa-install-btn" style="border:none;background:linear-gradient(135deg,#2563eb 0%,#7c3aed 55%,#ec4899 100%);color:#fff;border-radius:10px;padding:8px 14px;font-weight:600;font-size:13px;cursor:pointer;flex-shrink:0;">Instalar</button>
    <button type="button" id="pwa-install-dismiss" aria-label="Cerrar" style="border:none;background:transparent;color:#64748b;font-size:18px;cursor:pointer;padding:4px;flex-shrink:0;">&times;</button>
</div>

<script>
(function () {
    var deferredPrompt = null;
    var banner = document.getElementById('pwa-install-banner');
    var installBtn = document.getElementById('pwa-install-btn');
    var dismissBtn = document.getElementById('pwa-install-dismiss');
    if (!banner) return;

    function isStandalone() {
        return window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    }
    function isMobile() {
        return window.matchMedia('(max-width: 820px)').matches || /Android|iPhone|iPad|iPod/i.test(navigator.userAgent || '');
    }
    function showBanner() {
        if (isStandalone() || !isMobile()) return;
        try { if (sessionStorage.getItem('pwa-dismissed')) return; } catch (e) {}
        banner.style.display = 'flex';
    }

    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferredPrompt = e;
        showBanner();
    });

    // En móvil preguntar siempre al abrir, aunque el navegador no emita el evento (iPhone/iPad).
    if (document.readyState === 'complete') {
        window.setTimeout(showBanner, 1200);
    } else {
        window.addEventListener('load', function () { window.setTimeout(showBanner, 1200); });
    }

    if (installBtn) {
        installBtn.addEventListener('click', function () {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then(function (choice) {
                    if (choice.outcome === 'accepted') banner.style.display = 'none';
                    deferredPrompt = null;
                });
                return;
            }
            var isIOS = /iPhone|iPad|iPod/i.test(navigator.userAgent || '');
            var small = banner.querySelector('small');
            if (small) {
                small.textContent = isIOS
                    ? 'Toca Compartir y elige "Agregar a pantalla de inicio".'
                    : 'Abre el menú del navegador y elige "Instalar app" o "Agregar a pantalla de inicio".';
            }
            installBtn.textContent = 'Entendido';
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

@include('partials.password-ui')
@include('partials.ui-feedback')

</body>
</html>
