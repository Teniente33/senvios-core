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
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            /* Paleta Senvios */
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --violet: #7c3aed;
            --pink: #ec4899;
            --gradient: linear-gradient(135deg, #2563eb 0%, #7c3aed 55%, #ec4899 100%);
            --btn-primary: #1e3a8a;
            --btn-primary-hover: #172f6f;
            --btn-primary-active: #122457;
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

            --sidebar-w: 268px;
            --sidebar-rail: 76px;
        }

        * { box-sizing: border-box; }

        html, body { margin: 0; }

        body {
            background: var(--bg);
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
            margin-left: var(--sidebar-rail);
            display: flex;
            flex-direction: column;
        }

        .app-content {
            padding: 26px 32px calc(40px + env(safe-area-inset-bottom, 0px));
            width: 100%;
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

<div class="app-shell">

    @include('components.sidebar')

    <div class="sidebar-backdrop" onclick="document.body.classList.remove('sidebar-open')"></div>

    <div class="app-main">
        @include('components.topbar')

        <main class="app-content">
            @if (session('status'))
                <div class="flash-status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

</div>

@stack('scripts')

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

</body>
</html>
