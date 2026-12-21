@php
    $user = auth()->user();
    $balance = optional($user?->wallet)->balance ?? 0;
    $initial = strtoupper(substr($user?->name ?? 'A', 0, 1));
    $roleLabel = $user?->hasRole('super_admin') ? 'Administrador' : ucfirst($user?->getRoleNames()->first() ?? 'Cliente');
    $referralCode = strtoupper(substr(md5(($user?->id ?? 0).'|'.($user?->email ?? 'invitado')), 0, 6));
    $referralUrl = route('register', ['ref' => $referralCode], false);
@endphp

<header class="topbar-vuela">

    <div class="top-left">
        <button type="button" class="top-icon-btn menu-toggle" title="Menú" aria-label="Abrir menú"
                onclick="toggleSidebar()">
            <i aria-hidden="true" class="fa-solid fa-bars" id="menuIcon"></i>
        </button>

        <button type="button" class="top-icon-btn sidebar-collapse-btn" title="Ocultar menú" aria-label="Ocultar menú"
                onclick="toggleSidebar()" id="collapseBtn">
            <i aria-hidden="true" class="fa-solid fa-panel-left"></i>
        </button>

        <span class="brand-pill">
            <span class="brand-dot"></span>
            Senvios
        </span>

        <nav class="top-horizontal-nav" id="topHorizontalNav" aria-label="Navegación principal">
            <a href="{{ route('dashboard') }}" class="thn-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i aria-hidden="true" class="fa-solid fa-border-all"></i><span>Inicio</span></a>
            <a href="{{ route('quotes.create') }}" class="thn-link {{ request()->routeIs('quotes.*') ? 'active' : '' }}"><i aria-hidden="true" class="fa-solid fa-calculator"></i><span>Cotizar</span></a>
            <a href="{{ route('shipments.index') }}" class="thn-link {{ request()->routeIs('shipments.*') ? 'active' : '' }}"><i aria-hidden="true" class="fa-solid fa-boxes-stacked"></i><span>Envíos</span></a>
            <a href="{{ route('tracking.index') }}" class="thn-link {{ request()->routeIs('tracking.*') ? 'active' : '' }}"><i aria-hidden="true" class="fa-solid fa-magnifying-glass-location"></i><span>Rastreo</span></a>
        </nav>

        <a href="{{ route('tracking.index') }}" class="top-icon-btn top-search" title="Rastrear guía" aria-label="Rastrear guía">
            <i aria-hidden="true" class="fa-solid fa-magnifying-glass"></i>
        </a>
    </div>

    <div class="top-right">

        <a href="{{ route('wallet.index', [], false) }}#recargar" class="credits-pill" title="Agregar créditos" aria-label="Agregar créditos">
            <i aria-hidden="true" class="fa-solid fa-wallet"></i>
            <strong class="credits-amount">${{ number_format((float) $balance, 2) }} MXN</strong>
            <span class="credits-plus"><i aria-hidden="true" class="fa-solid fa-plus"></i></span>
        </a>

        <span class="top-divider" aria-hidden="true"></span>

        <button type="button" class="top-square-btn" id="themeToggle" title="Cambiar tema" aria-label="Cambiar tema" onclick="toggleTheme()">
            <i aria-hidden="true" class="fa-solid fa-moon" id="themeIcon"></i>
        </button>

        <a href="{{ route('shipments.index') }}" class="top-square-btn" title="Envíos recientes" aria-label="Envíos recientes">
            <i aria-hidden="true" class="fa-regular fa-bell"></i>
            <span class="top-dot"></span>
        </a>

        <button type="button" class="top-square-btn top-gift" title="Invita y gana" aria-label="Invita y gana"
                onclick="document.getElementById('userMenuBtn')?.click()">
            <i aria-hidden="true" class="fa-solid fa-gift"></i>
        </button>

        <div class="user-menu" id="userMenu">
            <button type="button" class="user-trigger" id="userMenuBtn"
                    aria-haspopup="true" aria-expanded="false" aria-controls="userMenuPanel"
                    onclick="toggleUserMenu(event)">
                <span class="user-avatar">{{ $initial }}</span>
                <i aria-hidden="true" class="fa-solid fa-chevron-down user-caret"></i>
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

</header>

<style>
    .topbar-vuela {
        min-height: 68px;
        background: rgba(255, 255, 255, .94);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: env(safe-area-inset-top, 0px) 28px 0;
        position: sticky;
        top: 0;
        z-index: 40;
    }

    .top-left,
    .top-right {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .top-icon-btn {
        border: none;
        background: transparent;
        color: var(--ink);
        width: 40px;
        height: 40px;
        border-radius: 12px;
        cursor: pointer;
        flex-shrink: 0;
        font-size: 17px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .top-icon-btn:hover { background: var(--lilac); color: var(--violet); }

    @media (min-width: 993px) {
        .topbar-vuela .menu-toggle { display: none; }
    }

    .brand-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        border: 1px solid var(--border);
        color: var(--ink);
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 13.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .brand-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--gradient);
    }

    .top-search {
        background: #fff;
        border: 1px solid var(--border);
        color: #475569;
        font-size: 14px;
    }

    /* ── Saldo ─────────────────────────────────────────── */
    .credits-pill {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: #fff;
        border: 2px solid #2563eb;
        color: var(--ink);
        padding: 4px 5px 4px 12px;
        border-radius: 14px;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 2px 8px rgba(37, 99, 235, .12);
        transition: box-shadow .15s ease, transform .15s ease;
    }

    .credits-pill:hover { box-shadow: 0 6px 18px rgba(37, 99, 235, .22); transform: translateY(-1px); }

    .credits-pill > i { color: #0f172a; font-size: 14px; }

    .credits-amount { font-size: 14px; font-weight: 700; color: #0f172a; }

    .credits-plus {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: #eff6ff;
        color: #2563eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        transition: background-color .15s ease, color .15s ease;
    }

    .credits-pill:hover .credits-plus { background: #2563eb; color: #fff; }

    .top-divider {
        width: 1px;
        height: 30px;
        background: var(--border);
        flex-shrink: 0;
    }

    /* ── Accesos rápidos ───────────────────────────────── */
    .top-square-btn {
        position: relative;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        border: 1px solid var(--border);
        background: #f8fafc;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        cursor: pointer;
        flex-shrink: 0;
        text-decoration: none;
        transition: background-color .15s ease, color .15s ease, transform .15s ease;
    }

    .top-square-btn:hover { background: var(--lilac); color: var(--violet); transform: translateY(-1px); }

    .top-gift { background: #eff6ff; color: #2563eb; border-color: #dbeafe; }
    .top-gift:hover { background: #2563eb; color: #fff; border-color: #2563eb; }

    .top-dot {
        position: absolute;
        top: 9px;
        right: 10px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #2563eb;
        box-shadow: 0 0 0 2px #f8fafc;
    }

    /* ── Menú de usuario ───────────────────────────────── */
    .user-menu { position: relative; }

    .user-trigger {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 6px 3px 3px;
        border-radius: 14px;
        border: 1px solid var(--border);
        background: #fff;
        cursor: pointer;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .user-trigger:hover,
    .user-trigger[aria-expanded="true"] {
        border-color: #bfdbfe;
        box-shadow: 0 4px 14px rgba(37, 99, 235, .14);
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #dbeafe;
        color: #1d4ed8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 15px;
    }

    .user-caret { font-size: 11px; color: #94a3b8; transition: transform .18s ease; }
    .user-trigger[aria-expanded="true"] .user-caret { transform: rotate(180deg); }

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

    .user-panel.open {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .up-account {
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding: 4px 4px 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    .up-label { font-size: 12px; color: #94a3b8; font-weight: 500; }

    .up-email {
        font-size: 15px;
        font-weight: 600;
        color: var(--ink);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .up-role {
        font-size: 11px;
        font-weight: 600;
        color: var(--violet);
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    .up-referral { padding: 14px 4px; border-bottom: 1px solid #f1f5f9; }

    .up-referral-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }

    .up-referral-title { font-size: 13.5px; font-weight: 600; color: var(--ink); }

    .up-badge {
        font-size: 12px;
        font-weight: 600;
        color: #1d4ed8;
        background: #eff6ff;
        border-radius: 8px;
        padding: 4px 10px;
        white-space: nowrap;
    }

    .up-copy-row { display: flex; gap: 8px; }

    .up-link {
        flex: 1;
        min-width: 0;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        color: #334155;
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        padding: 9px 10px;
        text-overflow: ellipsis;
    }

    .up-link:focus { outline: none; border-color: #2563eb; border-style: solid; box-shadow: 0 0 0 3px rgba(37, 99, 235, .12); }

    .up-copy-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: none;
        border-radius: 10px;
        background: #1d4ed8;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        padding: 0 13px;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color .15s ease;
    }

    .up-copy-btn:hover { background: #1e40af; }

    .up-copy-btn.copied { background: #059669; }

    .up-links {
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .up-link-item {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 10px 6px;
        border: none;
        background: transparent;
        border-radius: 10px;
        color: var(--ink);
        font-size: 14.5px;
        font-family: inherit;
        text-decoration: none;
        text-align: left;
        cursor: pointer;
        transition: background-color .15s ease, color .15s ease;
    }

    .up-link-item i { width: 20px; text-align: center; font-size: 15px; color: #334155; }

    .up-link-item:hover { background: var(--lilac); color: var(--violet); }
    .up-link-item:hover i { color: var(--violet); }

    .up-link-item.is-soon { cursor: not-allowed; opacity: .55; }
    .up-link-item.is-soon:hover { background: transparent; color: var(--ink); }
    .up-link-item.is-soon:hover i { color: #334155; }

    .up-link-item em {
        margin-left: auto;
        font-style: normal;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .4px;
        text-transform: uppercase;
        color: #64748b;
        background: #f1f5f9;
        border-radius: 6px;
        padding: 2px 6px;
    }

    .up-logout-form { margin: 0; padding-top: 8px; }

    .up-logout {
        width: 100%;
        border: none;
        background: transparent;
        color: #dc2626;
        font-size: 14.5px;
        font-family: inherit;
        font-weight: 500;
        text-align: left;
        padding: 10px 6px;
        border-radius: 10px;
        cursor: pointer;
        transition: background-color .15s ease;
    }

    .up-logout:hover { background: #fef2f2; }

    @media (max-width: 768px) {
        .topbar-vuela { padding-left: 12px; padding-right: 12px; gap: 8px; }
        .top-left, .top-right { gap: 6px; }
        .brand-pill { display: none; }
        .top-divider { height: 26px; }
        .top-square-btn { width: 38px; height: 38px; border-radius: 11px; }
        .credits-pill { padding: 3px 4px 3px 9px; gap: 6px; }
        .credits-amount { font-size: 13px; }
        .credits-plus { width: 28px; height: 28px; }
    }

    .top-horizontal-nav { display: none; align-items: center; gap: 4px; }
    .top-horizontal-nav .thn-link { display: inline-flex; align-items: center; gap: 6px; padding: 8px 12px; border-radius: 10px; color: #334155; text-decoration: none; font-size: 13.5px; font-weight: 600; white-space: nowrap; }
    .top-horizontal-nav .thn-link i { font-size: 13px; color: #64748b; }
    .top-horizontal-nav .thn-link:hover { background: var(--lilac); color: var(--violet); }
    .top-horizontal-nav .thn-link:hover i { color: var(--violet); }
    .top-horizontal-nav .thn-link.active { background: #eff6ff; color: var(--primary); }
    .top-horizontal-nav .thn-link.active i { color: var(--primary); }

    .sidebar-collapse-btn { display: none; }

    @media (min-width: 993px) {
        .sidebar-collapse-btn { display: inline-flex; }
        body.sidebar-collapsed .sidebar-collapse-btn { display: none; }
        body.sidebar-collapsed .menu-toggle { display: inline-flex; }
        body.sidebar-collapsed .top-horizontal-nav { display: flex; }
    }

    @media (max-width: 992px) {
        .top-horizontal-nav { display: none !important; }
        .sidebar-collapse-btn { display: none !important; }
    }

    @media (max-width: 480px) {
        .top-search { display: none; }
        .top-gift { display: none; }
        .top-divider { display: none; }
        .user-panel { position: fixed; top: 72px; left: 12px; right: 12px; width: auto; max-width: none; transform-origin: top center; }
    }

    @media (max-width: 380px) {
        .credits-amount { max-width: 92px; overflow: hidden; text-overflow: ellipsis; }
        .credits-pill > i { display: none; }
    }
</style>

<script>
    function toggleTheme() {
        var html = document.documentElement;
        var dark = html.classList.toggle('dark');
        try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
        var icon = document.getElementById('themeIcon');
        if (icon) icon.className = dark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }
    (function () {
        var dark = document.documentElement.classList.contains('dark');
        var icon = document.getElementById('themeIcon');
        if (icon) icon.className = dark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    })();

    function toggleSidebar() {
        if (window.innerWidth <= 992) {
            document.body.classList.toggle('sidebar-open');
            return;
        }
        var collapsed = document.body.classList.toggle('sidebar-collapsed');
        try { localStorage.setItem('sidebar-collapsed', collapsed ? '1' : '0'); } catch (e) {}
    }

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
