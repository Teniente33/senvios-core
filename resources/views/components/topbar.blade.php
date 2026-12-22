@php
    $user = auth()->user();
    $balance = optional($user?->wallet)->balance ?? 0;
    $initial = strtoupper(substr($user?->name ?? 'A', 0, 1));
    $roleLabel = $user?->hasRole('super_admin') ? 'Administrador' : ucfirst($user?->getRoleNames()->first() ?? 'Cliente');
    $referralCode = strtoupper(substr(md5(($user?->id ?? 0).'|'.($user?->email ?? 'invitado')), 0, 6));
    $referralUrl = route('register', ['ref' => $referralCode], false);

    $rawTitle = trim($__env->yieldContent('topbar_title'));
    if ($rawTitle === '') {
        $pageTitle = trim($__env->yieldContent('title'));
        $rawTitle = $pageTitle !== '' ? trim(explode('·', $pageTitle)[0]) : '';
    }
    if ($rawTitle === 'Panel de control') $rawTitle = '';

    $quickLinks = [
        ['route' => 'dashboard', 'label' => 'Inicio', 'icon' => 'fa-house', 'active' => request()->routeIs('dashboard')],
        ['route' => 'quotes.index', 'label' => 'Cotizaciones', 'icon' => 'fa-file-invoice', 'active' => request()->routeIs('quotes.index')],
        ['route' => 'shipments.index', 'label' => 'Envíos', 'icon' => 'fa-cube', 'active' => request()->routeIs('shipments.index', 'shipments.show')],
        ['route' => 'tracking.index', 'label' => 'Rastreo', 'icon' => 'fa-location-dot', 'active' => request()->routeIs('tracking.*')],
    ];
@endphp

<header class="topbar-senvios">

    <div class="top-row">
        <div class="top-left">
            @if ($rawTitle !== '')
                <span class="topbar-title">{{ $rawTitle }}</span>
            @endif
        </div>

        <div class="top-right">

            <div class="top-clock" id="topClock" title="Hora de tu ubicación">
                <i aria-hidden="true" class="fa-regular fa-clock"></i>
                <span class="tc-time" id="topClockTime">--:--:--</span>
                <span class="tc-zone" id="topClockZone"></span>
            </div>

            <span class="top-divider" aria-hidden="true"></span>

            <a href="{{ route('wallet.index', [], false) }}#recargar" class="credits-pill" title="Agregar créditos" aria-label="Agregar créditos">
                <i aria-hidden="true" class="fa-solid fa-wallet"></i>
                <strong class="credits-amount">${{ number_format((float) $balance, 2) }} MXN</strong>
                <span class="credits-plus" aria-hidden="true"><i class="fa-solid fa-plus"></i></span>
            </a>

            <span class="top-divider" aria-hidden="true"></span>

            <a href="{{ route('incidents.index') }}" class="top-square-btn" title="Incidencias" aria-label="Incidencias">
                <i aria-hidden="true" class="fa-regular fa-bell"></i>
                <span class="top-dot"></span>
            </a>

            <div class="user-menu" id="userMenu">
                <button type="button" class="user-trigger" id="userMenuBtn"
                        aria-haspopup="true" aria-expanded="false" aria-controls="userMenuPanel"
                        onclick="toggleUserMenu(event)">
                    <span class="user-avatar">{{ $initial }}</span>
                </button>

                <div class="user-panel" id="userMenuPanel" role="menu" aria-labelledby="userMenuBtn">
                    <div class="up-account">
                        <span class="up-label">Cuenta activa</span>
                        <strong class="up-email">{{ $user?->email }}</strong>
                        <span class="up-role">{{ $roleLabel }}</span>
                    </div>

                    <div class="up-referral">
                        <div class="up-referral-head">
                            <span class="up-referral-title">Código de referido</span>
                            <span class="up-badge">Invita y gana</span>
                        </div>
                        <div class="up-copy-row">
                            <input type="text" class="up-link" id="referralLink" value="{{ $referralUrl }}" readonly
                                   aria-label="Enlace de referido" onclick="this.select()">
                            <button type="button" class="up-copy-btn" id="copyReferralBtn" onclick="copyReferral()">
                                <span class="copy-text">Copiar</span>
                                <i aria-hidden="true" class="fa-regular fa-copy"></i>
                            </button>
                        </div>
                    </div>

                    <nav class="up-links" role="none">
                        <a href="{{ route('wallet.index') }}" class="up-link-item" role="menuitem">
                            <i aria-hidden="true" class="fa-solid fa-wallet"></i>
                            <span>Wallet</span>
                        </a>
                        <a href="{{ route('account.index') }}" class="up-link-item" role="menuitem">
                            <i aria-hidden="true" class="fa-regular fa-circle-user"></i>
                            <span>Cuenta</span>
                        </a>
                        <a href="{{ route('team.index') }}" class="up-link-item" role="menuitem">
                            <i aria-hidden="true" class="fa-solid fa-user-group"></i>
                            <span>Mi equipo</span>
                        </a>
                        <a href="{{ route('brand.index') }}" class="up-link-item" role="menuitem">
                            <i aria-hidden="true" class="fa-solid fa-tag"></i>
                            <span>Mi marca</span>
                        </a>
                    </nav>

                    <form method="POST" action="{{ route('logout') }}" class="up-logout-form">
                        @csrf
                        <button type="submit" class="up-logout" role="menuitem">
                            Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    {{-- Accesos directos: visibles cuando el sidebar está oculto o en móvil --}}
    <nav class="top-quick-nav" aria-label="Accesos directos">
        @foreach ($quickLinks as $link)
            <a href="{{ route($link['route']) }}" class="tqn-link {{ $link['active'] ? 'active' : '' }}" title="{{ $link['label'] }}">
                <i aria-hidden="true" class="fa-solid {{ $link['icon'] }}"></i>
                <span>{{ $link['label'] }}</span>
            </a>
        @endforeach
    </nav>

</header>

{{-- Footer móvil: accesos directos --}}
<nav class="mobile-footer" aria-label="Accesos directos">
    <div class="mf-links">
        <button type="button" class="mf-sidebar-btn" id="mobileSidebarBtn" onclick="toggleSidebar()"
                aria-controls="senviosSidebar" aria-label="Abrir menú" title="Abrir menú">
            <i aria-hidden="true" class="fa-solid fa-angles-left"></i>
            <span>Menú</span>
        </button>
        @foreach ($quickLinks as $link)
            <a href="{{ route($link['route']) }}" class="mf-link {{ $link['active'] ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid {{ $link['icon'] }}"></i>
                <span>{{ $link['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>

<style>
    .topbar-senvios {
        background: rgba(255, 255, 255, .96);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid var(--border);
        position: sticky;
        top: 0;
        z-index: 40;
        padding: env(safe-area-inset-top, 0px) 28px 0;
    }

    .top-row {
        min-height: 68px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .top-left,
    .top-right {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .topbar-title {
        font-family: "Sora", system-ui, sans-serif;
        font-size: 21px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -.4px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .top-icon-btn {
        border: none;
        background: transparent;
        color: #0f172a;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        cursor: pointer;
        flex-shrink: 0;
        font-size: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: background-color .15s ease, color .15s ease;
    }
    .top-icon-btn:hover { background: #f1f5f9; color: #2563eb; }

    /* ── Reloj de ubicación ───────────────────────────── */
    .top-clock {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 7px 12px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .top-clock > i { color: #2563eb; font-size: 14px; }
    .tc-time {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        font-variant-numeric: tabular-nums;
        min-width: 68px;
    }
    .tc-zone {
        font-size: 11px;
        font-weight: 700;
        color: #7c3aed;
        text-transform: uppercase;
        letter-spacing: .3px;
    }
    .tc-zone:empty { display: none; }

    /* ── Saldo ─────────────────────────────────────────── */
    .credits-pill {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: #fff;
        border: 1.5px solid #2563eb;
        color: #0f172a;
        padding: 7px 14px;
        border-radius: 12px;
        text-decoration: none;
        white-space: nowrap;
        transition: box-shadow .15s ease, transform .15s ease;
    }
    .credits-pill:hover { box-shadow: 0 6px 18px rgba(37, 99, 235, .16); transform: translateY(-1px); }
    .credits-pill > i { color: #2563eb; font-size: 14px; }
    .credits-amount { font-size: 14px; font-weight: 700; color: #0f172a; }
    .credits-plus {
        display: inline-flex; align-items: center; justify-content: center;
        width: 20px; height: 20px; border-radius: 50%;
        background: #2563eb; color: #fff; font-size: 9px; flex-shrink: 0;
    }

    .top-divider {
        width: 1px;
        height: 30px;
        background: var(--border);
        flex-shrink: 0;
    }

    /* ── Campana ───────────────────────────────────────── */
    .top-square-btn {
        position: relative;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        border: none;
        background: transparent;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        cursor: pointer;
        flex-shrink: 0;
        text-decoration: none;
        transition: background-color .15s ease, color .15s ease;
    }
    .top-square-btn:hover { background: #f1f5f9; color: #7c3aed; }

    .top-dot {
        position: absolute;
        top: 8px;
        right: 9px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #ef4444;
        box-shadow: 0 0 0 2px #fff;
    }

    /* ── Menú de usuario ───────────────────────────────── */
    .user-menu { position: relative; }

    .user-trigger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: none;
        background: transparent;
        cursor: pointer;
        border-radius: 50%;
    }
    .user-trigger:focus-visible { outline: 3px solid rgba(37, 99, 235, .35); outline-offset: 2px; }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 15px;
        transition: box-shadow .15s ease;
    }
    .user-trigger:hover .user-avatar,
    .user-trigger[aria-expanded="true"] .user-avatar { box-shadow: 0 0 0 4px rgba(124, 58, 237, .18); }

    .user-panel {
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        width: 340px;
        max-width: calc(100vw - 24px);
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 18px;
        box-shadow: 0 18px 50px rgba(15, 23, 42, .16), 0 2px 6px rgba(15, 23, 42, .06);
        padding: 16px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-8px) scale(.98);
        transform-origin: top right;
        transition: opacity .16s ease, transform .16s ease, visibility .16s ease;
        z-index: 60;
    }
    .user-panel.open { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }

    .up-account { display: flex; flex-direction: column; gap: 2px; padding: 4px 4px 14px; border-bottom: 1px solid #f1f5f9; }
    .up-label { font-size: 12px; color: #94a3b8; font-weight: 500; }
    .up-email { font-size: 15px; font-weight: 600; color: var(--ink); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .up-role { font-size: 11px; font-weight: 600; color: var(--violet); text-transform: uppercase; letter-spacing: .6px; }

    .up-referral { padding: 14px 4px; border-bottom: 1px solid #f1f5f9; }
    .up-referral-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 10px; }
    .up-referral-title { font-size: 13.5px; font-weight: 600; color: var(--ink); }
    .up-badge { font-size: 12px; font-weight: 600; color: #2563eb; background: #eff6ff; border-radius: 8px; padding: 4px 10px; white-space: nowrap; }
    .up-copy-row { display: flex; gap: 8px; }
    .up-link {
        flex: 1; min-width: 0;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px; color: #334155; background: #fff;
        border: 1px dashed #cbd5e1; border-radius: 10px; padding: 9px 10px; text-overflow: ellipsis;
    }
    .up-link:focus { outline: none; border-color: #2563eb; border-style: solid; box-shadow: 0 0 0 3px rgba(37, 99, 235, .12); }
    .up-copy-btn {
        display: inline-flex; align-items: center; gap: 6px;
        border: none; border-radius: 10px; background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%); color: #fff;
        font-size: 13px; font-weight: 600; padding: 0 13px; cursor: pointer; flex-shrink: 0;
        transition: filter .15s ease;
    }
    .up-copy-btn:hover { filter: brightness(.94); }
    .up-copy-btn.copied { background: #059669; }

    .up-links { display: flex; flex-direction: column; gap: 2px; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
    .up-link-item {
        display: flex; align-items: center; gap: 12px; width: 100%;
        padding: 10px 6px; border: none; background: transparent; border-radius: 10px;
        color: var(--ink); font-size: 14.5px; font-family: inherit; text-decoration: none;
        text-align: left; cursor: pointer; transition: background-color .15s ease, color .15s ease;
    }
    .up-link-item i { width: 20px; text-align: center; font-size: 15px; color: #334155; }
    .up-link-item:hover { background: var(--lilac); color: var(--violet); }
    .up-link-item:hover i { color: var(--violet); }

    .up-logout-form { margin: 0; padding-top: 8px; }
    .up-logout {
        width: 100%; border: none; background: transparent; color: #dc2626;
        font-size: 14.5px; font-family: inherit; font-weight: 500; text-align: left;
        padding: 10px 6px; border-radius: 10px; cursor: pointer; transition: background-color .15s ease;
    }
    .up-logout:hover { background: #fef2f2; }

    /* ── Accesos directos en topbar ────────────────────── */
    .top-quick-nav {
        display: none;
        align-items: center;
        gap: 6px;
        padding: 0 0 10px;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .top-quick-nav::-webkit-scrollbar { display: none; }

    .tqn-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 10px;
        border: 1px solid var(--border);
        background: #fff;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        flex-shrink: 0;
        transition: background-color .15s ease, color .15s ease, border-color .15s ease;
    }
    .tqn-link i { font-size: 12px; color: #64748b; }
    .tqn-link:hover { background: #f1f0ff; color: #2563eb; border-color: #ddd6fe; }
    .tqn-link:hover i { color: #7c3aed; }
    .tqn-link.active { background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%); border-color: transparent; color: #fff; }
    .tqn-link.active i { color: #fff; }

    @media (min-width: 993px) {
        body.sidebar-collapsed .top-quick-nav { display: flex; }
    }

    /* ── Footer móvil ─────────────────────────────────── */
    .mobile-footer {
        display: none;
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 55;
        padding: 10px 12px calc(10px + env(safe-area-inset-bottom, 0px));
        background: linear-gradient(170deg, rgba(30, 27, 75, .94) 0%, rgba(49, 26, 102, .92) 55%, rgba(88, 28, 135, .92) 100%);
        -webkit-backdrop-filter: blur(20px) saturate(160%);
        backdrop-filter: blur(20px) saturate(160%);
        border-top: 1px solid rgba(255, 255, 255, .16);
        box-shadow: 0 -10px 32px rgba(30, 27, 75, .28);
    }
    .mf-links { display: grid; grid-template-columns: 54px repeat(4, 1fr); gap: 5px; align-items: stretch; }
    .mf-sidebar-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        min-width: 54px;
        padding: 7px 10px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, .28);
        background: linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #6d28d9 100%);
        color: #ffffff;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 6px 16px rgba(37, 99, 235, .30);
    }
    .mf-sidebar-btn i { font-size: 15px; animation: mfNudgeLeft 1.5s ease-in-out infinite; }
    .mf-sidebar-btn:active { transform: translateY(1px); }
    @keyframes mfNudgeLeft {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(-3px); }
    }
    .mf-link {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        padding: 7px 2px;
        border-radius: 12px;
        color: #c7d2fe;
        text-decoration: none;
        font-size: 10.5px;
        font-weight: 600;
        white-space: nowrap;
        transition: background-color .15s ease, color .15s ease;
    }
    .mf-link i { font-size: 15px; }
    .mf-link.active, .mf-link:hover { background: rgba(255, 255, 255, .16); color: #ffffff; }
    @media (max-width: 992px) {
        .mobile-footer { display: flex; }
        body.sidebar-open .mobile-footer { display: none; }
        .app-content { padding-bottom: calc(96px + env(safe-area-inset-bottom, 0px)) !important; }
    }

    @media (max-width: 768px) {
        .topbar-senvios { padding-left: 12px; padding-right: 12px; }
        .top-left, .top-right { gap: 6px; }
        .topbar-title { font-size: 18px; }
        .top-divider { height: 26px; }
        .top-square-btn { width: 38px; height: 38px; }
        .credits-pill { padding: 6px 10px; gap: 6px; }
        .credits-amount { font-size: 13px; }
        .user-avatar { width: 36px; height: 36px; }
        .top-clock { padding: 6px 9px; gap: 6px; }
        .tc-time { font-size: 13px; min-width: 62px; }
        .tc-zone { display: none; }
    }

    @media (max-width: 600px) {
        .top-clock > i { display: none; }
        .top-clock { padding: 6px 8px; }
        .credits-pill { padding: 6px 8px; gap: 5px; }
        .credits-pill > i { display: none; }
        .credits-amount { font-size: 12.5px; max-width: 98px; overflow: hidden; text-overflow: ellipsis; }
    }

    @media (max-width: 480px) {
        .top-divider { display: none; }
        .user-panel { position: fixed; top: 72px; left: 12px; right: 12px; width: auto; max-width: none; transform-origin: top center; }
    }

    @media (max-width: 380px) {
        .credits-amount { max-width: 92px; overflow: hidden; text-overflow: ellipsis; }
        .credits-pill > i { display: none; }
    }
</style>

<script>
    (function () {
        var timeEl = document.getElementById('topClockTime');
        var zoneEl = document.getElementById('topClockZone');
        var box = document.getElementById('topClock');
        if (!timeEl) return;
        var tz = 'UTC';
        try { tz = Intl.DateTimeFormat().resolvedOptions().timeZone || tz; } catch (e) {}
        var timeFmt = null;
        var zoneFmt = null;
        try {
            timeFmt = new Intl.DateTimeFormat('es-MX', {
                timeZone: tz, hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
            });
            zoneFmt = new Intl.DateTimeFormat('es-MX', {
                timeZone: tz, timeZoneName: 'shortOffset'
            });
        } catch (e) {}
        function zoneLabel() {
            var label = '';
            if (zoneFmt) {
                try {
                    var parts = zoneFmt.formatToParts(new Date());
                    for (var i = 0; i < parts.length; i++) {
                        if (parts[i].type === 'timeZoneName') { label = parts[i].value.replace('GMT', 'UTC'); break; }
                    }
                } catch (e) {}
            }
            if (!label) label = tz.split('/').pop().replace(/_/g, ' ');
            return label;
        }
        var zoneText = zoneLabel();
        if (zoneEl) zoneEl.textContent = zoneText;
        if (box) {
            var city = tz.split('/').pop().replace(/_/g, ' ');
            box.setAttribute('title', 'Hora de tu ubicación: ' + city + ' (' + tz + ')' + (zoneText ? ' · ' + zoneText : ''));
        }
        function tick() {
            var now = new Date();
            var text = now.toLocaleTimeString('es-MX', { hour12: false });
            if (timeFmt) {
                try { text = timeFmt.format(now); } catch (e) {}
            }
            timeEl.textContent = text;
        }
        tick();
        setInterval(tick, 1000);
    })();

    function updateSidebarToggle() {
        var btn = document.getElementById('mobileSidebarBtn');
        if (!btn) return;
        var open = window.innerWidth <= 992 && document.body.classList.contains('sidebar-open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        btn.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
        btn.setAttribute('title', open ? 'Cerrar menú' : 'Abrir menú');
    }

    function toggleSidebar() {
        if (window.innerWidth <= 992) {
            document.body.classList.toggle('sidebar-open');
        } else {
            document.body.classList.remove('sidebar-open');
        }
        updateSidebarToggle();
    }

    function closeSidebar() {
        document.body.classList.remove('sidebar-open');
        updateSidebarToggle();
    }
    window.closeSidebar = closeSidebar;
    window.toggleSidebar = toggleSidebar;
    window.updateSidebarToggle = updateSidebarToggle;

    window.addEventListener('resize', function () {
        if (window.innerWidth > 992) document.body.classList.remove('sidebar-open');
        updateSidebarToggle();
    });
    document.addEventListener('DOMContentLoaded', function () {
        updateSidebarToggle();
        document.querySelectorAll('.senvios-sidebar .sb-nav a').forEach(function (a) {
            a.addEventListener('click', function () {
                if (window.innerWidth <= 992) closeSidebar();
            });
        });
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && document.body.classList.contains('sidebar-open')) closeSidebar();
    });

    function toggleUserMenu(event) {
        if (event) event.stopPropagation();
        var btn = document.getElementById('userMenuBtn');
        var panel = document.getElementById('userMenuPanel');
        if (!btn || !panel) return;
        var isOpen = panel.classList.toggle('open');
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }

    function copyReferral() {
        var input = document.getElementById('referralLink');
        var btn = document.getElementById('copyReferralBtn');
        if (!input) return;
        var value = input.value;
        var done = function () {
            if (!btn) return;
            btn.classList.add('copied');
            var text = btn.querySelector('.copy-text');
            var icon = btn.querySelector('i');
            if (text) text.textContent = '¡Copiado!';
            if (icon) icon.className = 'fa-solid fa-check';
            window.setTimeout(function () {
                btn.classList.remove('copied');
                if (text) text.textContent = 'Copiar';
                if (icon) icon.className = 'fa-regular fa-copy';
            }, 2000);
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(value).then(done).catch(function () {
                input.select();
                document.execCommand('copy');
                done();
            });
        } else {
            input.select();
            document.execCommand('copy');
            done();
        }
    }

    document.addEventListener('click', function (event) {
        var menu = document.getElementById('userMenu');
        var btn = document.getElementById('userMenuBtn');
        var panel = document.getElementById('userMenuPanel');
        if (!menu || !panel || !panel.classList.contains('open')) return;
        if (!menu.contains(event.target)) {
            panel.classList.remove('open');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;
        var panel = document.getElementById('userMenuPanel');
        var btn = document.getElementById('userMenuBtn');
        if (panel && panel.classList.contains('open')) {
            panel.classList.remove('open');
            if (btn) {
                btn.setAttribute('aria-expanded', 'false');
                btn.focus();
            }
        }
    });
</script>
