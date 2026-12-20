@php
    $user = auth()->user();
    $isAdmin = $user?->hasRole('super_admin');
    $roleLabel = $isAdmin ? 'ADMIN' : strtoupper($user?->getRoleNames()->first() ?? 'CLIENTE');
@endphp

<aside class="senvios-sidebar" aria-label="Menú principal">

    <div class="sb-brand">
        <div class="sb-logo">
            <i aria-hidden="true" class="fa-solid fa-cubes-stacked"></i>
        </div>
        <div class="sb-brand-text">
            <strong>Senvios</strong>
            <span>Centro de envíos</span>
        </div>
        <button type="button" class="sb-close sb-close-mobile" title="Cerrar menú" aria-label="Cerrar menú"
                onclick="document.body.classList.remove('sidebar-open')">
            <i aria-hidden="true" class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <nav class="sb-nav">

        <a href="{{ route('dashboard') }}" class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Inicio">
            <i aria-hidden="true" class="fa-solid fa-border-all"></i>
            <span>Inicio</span>
        </a>

        <div class="sb-group">
            <div class="sb-group-title" title="Envíos">
                <i aria-hidden="true" class="fa-solid fa-truck-fast"></i>
                <span>Envíos</span>
            </div>

            <a href="{{ route('quotes.create') }}" class="sb-link sb-sublink {{ request()->routeIs('quotes.*') ? 'active' : '' }}" title="Cotizador">
                <i aria-hidden="true" class="fa-solid fa-calculator"></i>
                <span>Cotizador</span>
            </a>

            <a href="{{ route('shipments.create') }}" class="sb-link sb-sublink {{ request()->routeIs('shipments.create') ? 'active' : '' }}" title="Crear envío">
                <i aria-hidden="true" class="fa-solid fa-paper-plane"></i>
                <span>Crear envío</span>
                <kbd class="sb-key">N</kbd>
            </a>

            <a href="{{ route('shipments.index') }}" class="sb-link sb-sublink {{ request()->routeIs('shipments.index', 'shipments.show') ? 'active' : '' }}" title="Mis envíos">
                <i aria-hidden="true" class="fa-solid fa-boxes-stacked"></i>
                <span>Mis envíos</span>
            </a>

            <a href="{{ route('tracking.index') }}" class="sb-link sb-sublink {{ request()->routeIs('tracking.*') ? 'active' : '' }}" title="Rastreo">
                <i aria-hidden="true" class="fa-solid fa-magnifying-glass-location"></i>
                <span>Rastreo</span>
            </a>

            <a href="{{ route('incidents.index') }}" class="sb-link sb-sublink {{ request()->routeIs('incidents.*') ? 'active' : '' }}" title="Incidencias">
                <i aria-hidden="true" class="fa-solid fa-triangle-exclamation"></i>
                <span>Incidencias</span>
            </a>
        </div>

        <div class="sb-group">
            <a href="{{ route('wallet.index') }}" class="sb-link sb-sublink {{ request()->routeIs('wallet.index') ? 'active' : '' }}" title="Wallet">
                <i aria-hidden="true" class="fa-solid fa-wallet"></i>
                <span>Wallet</span>
            </a>

            <a href="{{ route('wallet.integrations') }}" class="sb-link sb-sublink {{ request()->routeIs('wallet.integrations') ? 'active' : '' }}" title="Integraciones">
                <i aria-hidden="true" class="fa-solid fa-store"></i>
                <span>Integraciones</span>
            </a>

            <a href="{{ route('wallet.extra-charges') }}" class="sb-link sb-sublink {{ request()->routeIs('wallet.extra-charges') ? 'active' : '' }}" title="Cargos extras">
                <i aria-hidden="true" class="fa-solid fa-receipt"></i>
                <span>Cargos extras</span>
            </a>

            <a href="{{ route('wallet.pickups') }}" class="sb-link sb-sublink {{ request()->routeIs('wallet.pickups') ? 'active' : '' }}" title="Recolecciones">
                <i aria-hidden="true" class="fa-solid fa-truck-pickup"></i>
                <span>Recolecciones</span>
            </a>

            <a href="{{ route('wallet.reports') }}" class="sb-link sb-sublink {{ request()->routeIs('wallet.reports') ? 'active' : '' }}" title="Reportes">
                <i aria-hidden="true" class="fa-solid fa-chart-line"></i>
                <span>Reportes</span>
            </a>

            <a href="{{ route('wallet.notices') }}" class="sb-link sb-sublink {{ request()->routeIs('wallet.notices') ? 'active' : '' }}" title="Avisos">
                <i aria-hidden="true" class="fa-solid fa-bell"></i>
                <span>Avisos</span>
            </a>

            <a href="{{ route('wallet.index', [], false) }}#recargar" class="sb-link sb-sublink" title="Recargar saldo">
                <i aria-hidden="true" class="fa-solid fa-circle-plus"></i>
                <span>Recargar saldo</span>
            </a>
        </div>

        @if ($isAdmin)
            <div class="sb-group">
                <div class="sb-group-title" title="Administración">
                    <i aria-hidden="true" class="fa-solid fa-shield-halved"></i>
                    <span>Administración</span>
                </div>

                <a href="{{ route('admin.dashboard') }}" class="sb-link sb-sublink {{ request()->is('admin') ? 'active' : '' }}" title="Panel admin">
                    <i aria-hidden="true" class="fa-solid fa-gauge-high"></i>
                    <span>Panel admin</span>
                </a>

                <a href="{{ route('admin.carriers.index') }}" class="sb-link sb-sublink {{ request()->is('admin/carriers*') ? 'active' : '' }}" title="Paqueterías y APIs">
                    <i aria-hidden="true" class="fa-solid fa-truck-fast"></i>
                    <span>Paqueterías y APIs</span>
                </a>

                <a href="{{ route('admin.wallet.index') }}" class="sb-link sb-sublink {{ request()->is('admin/wallet*') ? 'active' : '' }}" title="Recargas y saldos">
                    <i aria-hidden="true" class="fa-solid fa-money-bill-transfer"></i>
                    <span>Recargas y saldos</span>
                </a>
            </div>
        @endif

    </nav>

    <div class="sb-user">
        <div class="sb-avatar">{{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}</div>
        <div class="sb-user-info">
            <strong>{{ $user->name ?? 'Admin' }}</strong>
            <small>{{ $user->email ?? 'admin@senvios.com' }}</small>
        </div>
        <span class="sb-role">{{ $roleLabel }}</span>
    </div>

</aside>

<style>
    .senvios-sidebar {
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        width: var(--sidebar-rail, 76px);
        background: linear-gradient(180deg, #0b1226 0%, #111c3a 100%);
        color: #e2e8f0;
        display: flex;
        flex-direction: column;
        border-right: 1px solid rgba(148, 163, 184, .12);
        z-index: 60;
        overflow: hidden;
        transition: width .22s ease, box-shadow .22s ease, transform .22s ease;
    }

    @media (min-width: 993px) {
        .senvios-sidebar:hover,
        .senvios-sidebar:focus-within {
            width: var(--sidebar-w);
            box-shadow: 18px 0 40px rgba(2, 6, 23, .28);
        }
    }

    .sb-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 16px 16px;
        border-bottom: 1px solid rgba(148, 163, 184, .12);
        min-height: 78px;
    }

    .sb-logo {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: var(--gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 18px;
        box-shadow: 0 8px 20px rgba(37, 99, 235, .35);
        flex-shrink: 0;
    }

    .sb-brand-text { flex: 1; min-width: 0; line-height: 1.2; white-space: nowrap; }

    .sb-brand-text strong {
        display: block;
        font-family: "Sora", system-ui, sans-serif;
        font-size: 17px;
        font-weight: 700;
        color: #fff;
        letter-spacing: -.2px;
    }

    .sb-brand-text span { font-size: 12px; color: #94a3b8; }

    .sb-close {
        border: 1px solid rgba(148, 163, 184, .25);
        background: rgba(255, 255, 255, .05);
        color: #cbd5e1;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 13px;
        flex-shrink: 0;
    }

    .sb-close:hover { background: rgba(255, 255, 255, .12); color: #fff; }
    .sb-close-mobile { display: none; }

    .sb-nav {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 12px 12px 18px;
        display: flex;
        flex-direction: column;
        gap: 2px;
        scrollbar-width: thin;
        scrollbar-color: rgba(148, 163, 184, .3) transparent;
    }

    .sb-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 14px;
        border-radius: 12px;
        color: #cbd5e1;
        text-decoration: none;
        font-size: 14.5px;
        font-weight: 500;
        white-space: nowrap;
        transition: background .15s ease, color .15s ease;
    }

    .sb-link i {
        width: 20px;
        text-align: center;
        font-size: 14px;
        color: #94a3b8;
        flex-shrink: 0;
        transition: color .15s ease;
    }

    .sb-link > span { opacity: 1; transition: opacity .14s ease; }

    @media (min-width: 993px) {
        .sb-link > span { opacity: 0; }
        .senvios-sidebar:hover .sb-link > span,
        .senvios-sidebar:focus-within .sb-link > span { opacity: 1; }
    }

    .sb-link:hover { background: rgba(148, 163, 184, .12); color: #fff; }
    .sb-link:hover i { color: #fff; }

    .sb-link.active {
        background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
        color: #fff;
        font-weight: 600;
        box-shadow: 0 6px 16px rgba(37, 99, 235, .3);
    }

    .sb-link.active i { color: #fff; }

    .sb-group { margin-top: 10px; }

    .sb-group-title {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px 6px;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        white-space: nowrap;
    }

    .sb-group-title i { width: 20px; text-align: center; font-size: 12px; color: #64748b; flex-shrink: 0; }
    .sb-group-title > span { opacity: 1; transition: opacity .14s ease; }

    @media (min-width: 993px) {
        .sb-group-title > span { opacity: 0; }
        .senvios-sidebar:hover .sb-group-title > span,
        .senvios-sidebar:focus-within .sb-group-title > span { opacity: 1; }
    }

    .sb-sublink { margin-left: 0; padding: 10px 14px; font-size: 14px; }

    .sb-key {
        margin-left: auto;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 10.5px;
        font-weight: 600;
        color: #cbd5e1;
        background: rgba(255, 255, 255, .08);
        border: 1px solid rgba(255, 255, 255, .14);
        border-radius: 6px;
        padding: 2px 6px;
        opacity: 1;
        transition: opacity .14s ease;
    }

    @media (min-width: 993px) {
        .sb-key { opacity: 0; }
        .senvios-sidebar:hover .sb-key,
        .senvios-sidebar:focus-within .sb-key { opacity: 1; }
    }

    .sb-user {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 14px 16px calc(14px + env(safe-area-inset-bottom, 0px));
        border-top: 1px solid rgba(148, 163, 184, .12);
        background: rgba(2, 6, 23, .35);
        min-height: 70px;
    }

    .sb-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: var(--gradient);
        color: #fff;
        font-weight: 700;
        font-size: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sb-user-info { min-width: 0; flex: 1; display: flex; flex-direction: column; line-height: 1.3; opacity: 1; transition: opacity .14s ease; }

    @media (min-width: 993px) {
        .sb-user-info { opacity: 0; }
        .senvios-sidebar:hover .sb-user-info,
        .senvios-sidebar:focus-within .sb-user-info { opacity: 1; }
    }

    .sb-user-info strong {
        font-size: 13.5px;
        font-weight: 600;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sb-user-info small {
        font-size: 11.5px;
        color: #94a3b8;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sb-role {
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 1px;
        padding: 3px 8px;
        border-radius: 6px;
        color: #ddd6fe;
        background: rgba(124, 58, 237, .25);
        border: 1px solid rgba(167, 139, 250, .35);
        flex-shrink: 0;
        opacity: 1;
        transition: opacity .14s ease;
    }

    @media (min-width: 993px) {
        .sb-role { opacity: 0; }
        .senvios-sidebar:hover .sb-role,
        .senvios-sidebar:focus-within .sb-role { opacity: 1; }
    }

    @media (max-width: 992px) {
        .senvios-sidebar {
            width: min(290px, 84vw);
            transform: translateX(-100%);
            box-shadow: none;
            visibility: hidden;
            transition: transform .22s ease, visibility .22s ease;
        }
        body.sidebar-open .senvios-sidebar {
            transform: translateX(0);
            visibility: visible;
            box-shadow: 0 0 40px rgba(2, 6, 23, .35);
        }
        body.sidebar-open { overflow: hidden; }
        .sb-close-mobile { display: inline-flex; align-items: center; justify-content: center; }
        .sb-link { padding: 12px 14px; }
        .sb-sublink { padding: 11px 14px; }
    }
</style>
