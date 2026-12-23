@php
    $user = auth()->user();
    $isAdmin = $user?->hasRole('super_admin');
    $roleLabel = $isAdmin ? 'ADMIN' : strtoupper($user?->getRoleNames()->first() ?? 'CLIENTE');
    $businessSkinEnabled = app(\App\Services\Skins\SkinService::class)->enabled();
    $logisticsAccess = app(\App\Services\Logistics\LogisticsAccess::class);
    $showLogistics = $logisticsAccess->canAccess($user);
    $logisticsFlag = $logisticsAccess->enabled();
@endphp

<aside class="senvios-sidebar" id="senviosSidebar" aria-label="Menú principal">

    <div class="sb-brand">
        <a href="{{ route('dashboard') }}" class="sb-brand-link">
            <span class="sb-logo">
                <img src="{{ asset('images/senvios-logo-white.svg') }}" alt="Senvios" width="38" height="34">
            </span>
            <span class="sb-brand-text">Senvios</span>
        </a>
        <button type="button" class="sb-close sb-close-mobile" title="Cerrar menú" aria-label="Cerrar menú"
                onclick="closeSidebar()">
            <i aria-hidden="true" class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="sb-user">
        <div class="sb-avatar">{{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}</div>
        <div class="sb-user-info">
            <strong>{{ $user->name ?? 'Admin' }}</strong>
            <small>{{ $user->email ?? 'admin@senvios.com' }}</small>
        </div>
        <span class="sb-role">{{ $roleLabel }}</span>
    </div>

    <nav class="sb-nav">

        <div class="sb-panel sb-panel-single">
            <a href="{{ route('dashboard') }}" class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-house"></i>
                <span>Inicio</span>
            </a>
        </div>

        <div class="sb-group">
            <div class="sb-group-title">
                <i aria-hidden="true" class="fa-solid fa-boxes-stacked"></i>
                <span>Operación</span>
            </div>
            <div class="sb-group-sub">Envíos</div>
            <div class="sb-panel">

            <a href="{{ route('quotes.create') }}" class="sb-link {{ request()->routeIs('quotes.create') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-calculator"></i>
                <span>Cotizar</span>
            </a>

            <a href="{{ route('shipments.index') }}" class="sb-link {{ request()->routeIs('shipments.index', 'shipments.show') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-cube"></i>
                <span>Envíos</span>
            </a>

            <a href="{{ route('shipments.create') }}" class="sb-link {{ request()->routeIs('shipments.create') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-paper-plane"></i>
                <span>Crear envío</span>
            </a>

            <a href="{{ route('tracking.index') }}" class="sb-link {{ request()->routeIs('tracking.*') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-location-dot"></i>
                <span>Rastreo</span>
            </a>

            <a href="{{ route('wallet.pickups') }}" class="sb-link {{ request()->routeIs('wallet.pickups') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-truck-pickup"></i>
                <span>Recolecciones</span>
            </a>

            <a href="{{ route('incidents.index') }}" class="sb-link {{ request()->routeIs('incidents.*') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-triangle-exclamation"></i>
                <span>Incidencias</span>
            </a>
            </div>
        </div>

        <div class="sb-group">
            <button type="button" class="sb-group-title sb-group-toggle" aria-expanded="{{ request()->routeIs('wallet.index', 'wallet.extra-charges', 'wallet.billing*') ? 'true' : 'false' }}">
                <i aria-hidden="true" class="fa-solid fa-coins"></i>
                <span>Finanzas</span>
                <i aria-hidden="true" class="fa-solid fa-chevron-down sb-group-chevron"></i>
            </button>
            <div class="sb-group-body {{ request()->routeIs('wallet.index', 'wallet.extra-charges', 'wallet.billing*') ? '' : 'is-collapsed' }}">
            <div class="sb-panel">

            <a href="{{ route('wallet.index') }}" class="sb-link {{ request()->routeIs('wallet.index') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-wallet"></i>
                <span>Wallet</span>
            </a>

            <a href="{{ route('wallet.extra-charges') }}" class="sb-link {{ request()->routeIs('wallet.extra-charges') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-receipt"></i>
                <span>Cargos extras</span>
            </a>

            <a href="{{ route('wallet.billing') }}" class="sb-link {{ request()->routeIs('wallet.billing*') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-file-invoice-dollar"></i>
                <span>Facturación</span>
            </a>
            </div>
            </div>
        </div>

        <div class="sb-group">
            <button type="button" class="sb-group-title sb-group-toggle" aria-expanded="{{ request()->routeIs('wallet.reports', 'stats.*', 'quotes.index', 'wallet.integrations', 'wallet.notices', 'admin.*') ? 'true' : 'false' }}">
                <i aria-hidden="true" class="fa-solid fa-briefcase"></i>
                <span>Gestión</span>
                <i aria-hidden="true" class="fa-solid fa-chevron-down sb-group-chevron"></i>
            </button>
            <div class="sb-group-body {{ request()->routeIs('wallet.reports', 'stats.*', 'quotes.index', 'wallet.integrations', 'wallet.notices', 'admin.*') ? '' : 'is-collapsed' }}">
            <div class="sb-panel">

            <a href="{{ route('wallet.reports') }}" class="sb-link {{ request()->routeIs('wallet.reports') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-chart-line"></i>
                <span>Reportes</span>
            </a>

            <a href="{{ route('stats.index') }}" class="sb-link {{ request()->routeIs('stats.*') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-chart-pie"></i>
                <span>Estadísticas</span>
            </a>

            <a href="{{ route('quotes.index') }}" class="sb-link {{ request()->routeIs('quotes.index') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-file-invoice"></i>
                <span>Cotizaciones</span>
            </a>

            <a href="{{ route('wallet.integrations') }}" class="sb-link {{ request()->routeIs('wallet.integrations') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-store"></i>
                <span>Integraciones</span>
            </a>

            <a href="{{ route('wallet.notices') }}" class="sb-link {{ request()->routeIs('wallet.notices') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-circle-info"></i>
                <span>Avisos</span>
            </a>
            </div>

            @if ($isAdmin)
                <div class="sb-group-sub">Administrador</div>
                <div class="sb-panel">

                <a href="{{ route('admin.dashboard') }}" class="sb-link {{ request()->is('admin') ? 'active' : '' }}">
                    <i aria-hidden="true" class="fa-solid fa-gauge-high"></i>
                    <span>Panel admin</span>
                </a>

                <a href="{{ route('admin.carriers.index') }}" class="sb-link {{ request()->is('admin/carriers*') ? 'active' : '' }}">
                    <i aria-hidden="true" class="fa-solid fa-truck-fast"></i>
                    <span>Paqueterías y APIs</span>
                </a>

                <a href="{{ route('admin.announcements.index') }}" class="sb-link {{ request()->is('admin/anuncios*') ? 'active' : '' }}">
                    <i aria-hidden="true" class="fa-solid fa-bullhorn"></i>
                    <span>Anuncios de Inicio</span>
                </a>

                <a href="{{ route('admin.wallet.index') }}" class="sb-link {{ request()->is('admin/wallet*') ? 'active' : '' }}">
                    <i aria-hidden="true" class="fa-solid fa-money-bill-transfer"></i>
                    <span>Recargas y saldos</span>
                </a>
                @if ($businessSkinEnabled)
                <a href="{{ route('admin.appearance.index') }}" class="sb-link {{ request()->routeIs('admin.appearance.*') ? 'active' : '' }}">
                    <i aria-hidden="true" class="fa-solid fa-palette"></i>
                    <span>Apariencia por organización</span>
                </a>
                @endif
                @if ($logisticsFlag)
                <a href="{{ route('admin.logistics.index') }}" class="sb-link {{ request()->routeIs('admin.logistics.*') ? 'active' : '' }}">
                    <i aria-hidden="true" class="fa-solid fa-warehouse"></i>
                    <span>Logística por organización</span>
                </a>
                @endif
                </div>
            @endif
            </div>
        </div>

        @if ($showLogistics)
        <div class="sb-group">
            <div class="sb-group-title">
                <i aria-hidden="true" class="fa-solid fa-warehouse"></i>
                <span>Logística</span>
            </div>
            <div class="sb-panel">
                <a href="{{ route('logistics.index') }}" class="sb-link {{ request()->routeIs('logistics.*') ? 'active' : '' }}">
                    <i aria-hidden="true" class="fa-solid fa-truck-ramp-box"></i>
                    <span>Panel logístico</span>
                </a>
            </div>
        </div>
        @endif

        <div class="sb-group">
            <button type="button" class="sb-group-title sb-group-toggle" aria-expanded="{{ request()->routeIs('account.*') || request()->routeIs('admin.carriers.*') || request()->routeIs('admin.appearance.*') ? 'true' : 'false' }}">
                <i aria-hidden="true" class="fa-solid fa-gear"></i>
                <span>Configuración</span>
                <i aria-hidden="true" class="fa-solid fa-chevron-down sb-group-chevron"></i>
            </button>
            <div class="sb-group-body {{ request()->routeIs('account.*') || request()->routeIs('admin.carriers.*') || request()->routeIs('admin.appearance.*') ? '' : 'is-collapsed' }}">
            <div class="sb-panel">
            <a href="{{ route('account.index') }}" class="sb-link {{ request()->routeIs('account.index', 'account.profile.*') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-user"></i>
                <span>Datos de perfil</span>
            </a>
            <a href="{{ route('account.security') }}" class="sb-link {{ request()->routeIs('account.security') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-shield-halved"></i>
                <span>Seguridad</span>
            </a>
            <a href="{{ route('account.addresses.index') }}" class="sb-link {{ request()->routeIs('account.addresses.*') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-map-location-dot"></i>
                <span>Mis direcciones</span>
            </a>
            <a href="{{ route('account.notifications.index') }}" class="sb-link {{ request()->routeIs('account.notifications.*') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-bell"></i>
                <span>Notificaciones</span>
            </a>
            <a href="{{ route('account.printing') }}" class="sb-link {{ request()->routeIs('account.printing*') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-print"></i>
                <span>Impresión</span>
            </a>
            @if ($businessSkinEnabled)
            <a href="{{ route('account.appearance') }}" class="sb-link {{ request()->routeIs('account.appearance*') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-palette"></i>
                <span>Apariencia</span>
            </a>
            @endif
            @if ($isAdmin)
            <a href="{{ route('admin.carriers.index') }}" class="sb-link {{ request()->routeIs('admin.carriers.*') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-truck"></i>
                <span>Carriers</span>
            </a>
            @endif
            </div>
            </div>
        </div>

    </nav>

    <div class="sb-footer">
        <form method="POST" action="{{ route('logout') }}" class="sb-logout-form" id="sbLogoutForm">
            @csrf
            <button type="submit" class="sb-logout" aria-label="Cerrar Sesión">
                <span class="sb-logout-label">Cerrar Sesión</span>
                <span class="sb-logout-stage" aria-hidden="true">
                    <span class="sb-door"><span class="sb-door-knob"></span></span>
                    <span class="sb-package"><i class="fa-solid fa-box"></i></span>
                </span>
            </button>
            <div class="sb-logout-slider" id="logoutSlider" aria-label="Desliza el paquete para cerrar sesión">
                <span class="sb-slider-fill" id="logoutSliderFill"></span>
                <span class="sb-slider-text">Desliza para cerrar sesión</span>
                <button type="button" class="sb-slider-handle" id="logoutSliderHandle" aria-label="Desliza el paquete para cerrar sesión">
                    <i class="fa-solid fa-box" aria-hidden="true"></i>
                    <i class="fa-solid fa-chevron-right sb-slider-chevron" aria-hidden="true"></i>
                </button>
            </div>
        </form>
    </div>

</aside>

<button type="button" class="sb-pin" id="sidebarPinBtn" onclick="toggleSidebarDesktop()"
        title="Ocultar menú (dejar iconos)" aria-label="Ocultar menú (dejar iconos)" aria-controls="senviosSidebar" aria-expanded="true">
    <i aria-hidden="true" class="fa-solid fa-angles-left"></i>
</button>

<style>
    .senvios-sidebar {
        position: fixed;
        left: 12px;
        top: 12px;
        bottom: 12px;
        width: calc(var(--sidebar-w, 248px) - 12px);
        background:
            radial-gradient(120% 60% at 100% 0%, rgba(147, 197, 253, .35), transparent 60%),
            linear-gradient(165deg, #2563eb 0%, #3b5bdb 35%, #4f46e5 65%, #6d28d9 100%);
        -webkit-backdrop-filter: blur(24px) saturate(170%);
        backdrop-filter: blur(24px) saturate(170%);
        color: #eef2ff;
        display: flex;
        flex-direction: column;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 24px;
        box-shadow: 0 20px 50px rgba(37, 99, 235, .30), inset 0 1px 0 rgba(255, 255, 255, .22);
        z-index: 60;
        transition: width .22s ease, transform .22s ease, box-shadow .22s ease;
        overflow: hidden;
    }

    /* Escritorio: menú colapsado en riel de iconos */
    @media (min-width: 993px) {
        body.sidebar-collapsed .senvios-sidebar {
            width: 72px;
            border-radius: 22px;
        }
        body.sidebar-collapsed .sb-nav { scrollbar-width: none; }
        body.sidebar-collapsed .sb-nav::-webkit-scrollbar { display: none; }
        body.sidebar-collapsed .sb-brand { padding: 16px 0 8px; justify-content: center; gap: 0; }
        body.sidebar-collapsed .sb-brand-link { flex: 0 0 auto; justify-content: center; gap: 0; }
        body.sidebar-collapsed .sb-brand-text,
        body.sidebar-collapsed .sb-user-info,
        body.sidebar-collapsed .sb-role,
        body.sidebar-collapsed .sb-group-title > span,
        body.sidebar-collapsed .sb-group-toggle > span,
        body.sidebar-collapsed .sb-group-sub,
        body.sidebar-collapsed .sb-group-chevron,
        body.sidebar-collapsed .sb-link > span,
        body.sidebar-collapsed .sb-link::after,
        body.sidebar-collapsed .sb-logout { display: none !important; }
        body.sidebar-collapsed .sb-user { padding: 4px 0 10px; justify-content: center; gap: 0; }
        body.sidebar-collapsed .sb-avatar { width: 38px; height: 38px; font-size: 14px; }
        body.sidebar-collapsed .sb-nav { padding: 6px 8px 10px; }
        body.sidebar-collapsed .sb-group-title,
        body.sidebar-collapsed .sb-group-toggle { justify-content: center; padding: 8px 0; pointer-events: none; }
        body.sidebar-collapsed .sb-group-body.is-collapsed { display: block; }
        body.sidebar-collapsed .sb-panel { padding: 5px 4px; border-radius: 14px; align-items: center; }
        body.sidebar-collapsed .sb-link { justify-content: center; gap: 0; padding: 11px 0; width: 100%; }
        body.sidebar-collapsed .sb-link i { width: auto; font-size: 15px; }
        body.sidebar-collapsed .sb-footer { align-items: center; padding: 4px 8px 10px; }
    }

    /* Botón exterior: pequeña flecha doble sobre el borde derecho del menú */
    .sb-pin {
        position: fixed;
        bottom: 32px;
        left: calc(var(--sidebar-w, 248px) - 13px);
        z-index: 61;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        padding: 0;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, .35);
        background: linear-gradient(135deg, #2563eb 0%, #7c3aed 60%, #6d28d9 100%);
        color: #ffffff;
        cursor: pointer;
        font-size: 9px;
        line-height: 1;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .30);
        transition: left .22s ease, filter .15s ease, box-shadow .15s ease;
    }
    .sb-pin:hover { filter: brightness(1.1); box-shadow: 0 6px 16px rgba(37, 99, 235, .42); }
    .sb-pin:focus-visible { outline: 3px solid rgba(196, 181, 253, .55); outline-offset: 2px; }
    .sb-pin i { transition: transform .22s ease; }
    body.sidebar-collapsed .sb-pin { left: calc(var(--sidebar-rail, 84px) - 13px); }
    body.sidebar-collapsed .sb-pin i { transform: rotate(180deg); }
    @media (max-width: 992px) {
        .sb-pin { display: none; }
    }

    .sb-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 16px 10px;
        min-height: 62px;
    }

    .sb-brand-link {
        display: flex;
        align-items: center;
        gap: 11px;
        text-decoration: none;
        flex: 1;
        min-width: 0;
    }

    .sb-logo {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .sb-logo img { width: 100%; height: auto; display: block; }

    .sb-brand-text {
        font-family: "Sora", system-ui, sans-serif;
        font-size: 21px;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -.4px;
        white-space: nowrap;
    }

    .sb-close {
        border: 1px solid rgba(255, 255, 255, .18);
        background: rgba(255, 255, 255, .1);
        color: #e2e8f0;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 13px;
        flex-shrink: 0;
    }
    .sb-close:hover { background: rgba(255, 255, 255, .2); color: #fff; }
    .sb-close-mobile { display: none; }

    .sb-nav {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 6px 10px 12px;
        display: flex;
        flex-direction: column;
        gap: 0;
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, .25) transparent;
    }

    .sb-link {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 12px;
        color: rgba(255, 255, 255, .95);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
        transition: background-color .15s ease, color .15s ease, box-shadow .15s ease;
    }

    .sb-link::after {
        content: "\f105";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        font-size: 11px;
        margin-left: auto;
        opacity: .75;
        flex-shrink: 0;
    }

    .sb-link i {
        width: 20px;
        text-align: center;
        font-size: 14px;
        color: #ffffff;
        opacity: .95;
        flex-shrink: 0;
        transition: color .15s ease;
    }

    .sb-link:hover { background: rgba(255, 255, 255, .14); color: #ffffff; }

    .sb-link.active {
        background: rgba(255, 255, 255, .24);
        color: #ffffff;
        font-weight: 700;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .28), 0 6px 16px rgba(15, 23, 42, .14);
        -webkit-backdrop-filter: blur(8px);
        backdrop-filter: blur(8px);
    }
    .sb-link.active i { color: #ffffff; }

    .sb-panel {
        background: rgba(255, 255, 255, .10);
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 18px;
        padding: 6px;
        margin-bottom: 14px;
        display: flex;
        flex-direction: column;
        gap: 2px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .10), inset 0 1px 0 rgba(255, 255, 255, .14);
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
    }
    .sb-panel-single { padding: 5px; }

    .sb-group { margin-top: 4px; padding-top: 0; border-top: none; }
    .sb-group-toggle {
        width: 100%;
        border: none;
        background: transparent;
        color: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 8px 8px;
        font: inherit;
        font-size: 13px;
        font-weight: 800;
        letter-spacing: .2px;
        white-space: nowrap;
    }
    .sb-group-toggle:hover { opacity: .9; }
    .sb-group-toggle .sb-group-chevron { margin-left: auto; font-size: 10px; transition: transform .2s ease; }
    .sb-group-toggle[aria-expanded="false"] .sb-group-chevron { transform: rotate(-90deg); }
    .sb-group-body.is-collapsed { display: none; }

    .sb-group-title {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 8px 8px;
        color: #ffffff;
        font-size: 13px;
        letter-spacing: .2px;
        font-weight: 800;
        white-space: nowrap;
    }
    .sb-group-title i { width: 20px; text-align: center; font-size: 12px; color: rgba(255, 255, 255, .85); flex-shrink: 0; }

    .sb-group-sub {
        padding: 0 10px 6px;
        color: rgba(255, 255, 255, .68);
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        white-space: nowrap;
    }

    .sb-user {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 6px 16px 12px;
        border-top: none;
        min-height: 0;
        flex-shrink: 0;
        position: relative;
        z-index: 2;
        background: transparent;
    }

    .sb-avatar {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .18);
        border: 1.5px solid rgba(255, 255, 255, .38);
        color: #fff;
        font-weight: 700;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 6px 16px rgba(15, 23, 42, .16);
    }

    .sb-user-info { min-width: 0; flex: 1; display: flex; flex-direction: column; line-height: 1.3; }
    .sb-user-info strong {
        font-size: 14.5px;
        font-weight: 700;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .sb-user-info small {
        font-size: 11.5px;
        color: rgba(255, 255, 255, .78);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sb-role {
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 1px;
        padding: 3px 8px;
        border-radius: 999px;
        color: #ffffff;
        background: rgba(255, 255, 255, .18);
        border: 1px solid rgba(255, 255, 255, .30);
        flex-shrink: 0;
    }

    .sb-footer {
        padding: 4px 10px 10px;
        border-top: none;
        display: flex;
        flex-direction: column;
        align-items: stretch;
    }

    .sb-logout-form { margin: 0; }

    /* Botón escritorio: paquete que sale por la puerta */
    .sb-logout {
        position: relative;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, .20);
        background: rgba(255, 255, 255, .12);
        -webkit-backdrop-filter: blur(12px) saturate(160%);
        backdrop-filter: blur(12px) saturate(160%);
        color: #ffffff;
        font-family: inherit;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        overflow: hidden;
        transition: box-shadow .2s ease;
    }
    .sb-logout::before {
        content: "";
        position: absolute;
        inset: 0;
        background: #1e2235;
        z-index: 0;
        transform: translateX(-101%);
        transition: transform .28s ease;
    }
    .sb-logout:hover::before,
    .sb-logout:focus-visible::before,
    .sb-logout-form.logging-out .sb-logout::before { transform: translateX(0); }
    .sb-logout:hover { box-shadow: 0 10px 24px rgba(15, 23, 42, .32); }
    .sb-logout:focus-visible { outline: 3px solid rgba(196, 181, 253, .55); outline-offset: 2px; }
    .sb-logout-label,
    .sb-logout-stage { position: relative; z-index: 1; }
    .sb-logout-label { letter-spacing: .2px; }

    .sb-logout-stage {
        position: relative;
        width: 58px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        flex-shrink: 0;
    }
    .sb-door {
        position: relative;
        width: 24px;
        height: 30px;
        border-radius: 6px 6px 2px 2px;
        background: linear-gradient(180deg, #60a5fa 0%, #2563eb 100%);
        border: 2px solid rgba(255, 255, 255, .55);
        box-shadow: inset -5px 0 0 rgba(15, 23, 42, .22), 0 0 12px rgba(59, 130, 246, .55);
        transform-origin: right center;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .sb-door-knob {
        position: absolute;
        right: 4px;
        top: 50%;
        width: 3px;
        height: 3px;
        border-radius: 50%;
        background: #ffffff;
        transform: translateY(-50%);
    }
    .sb-package {
        position: absolute;
        left: 0;
        top: 50%;
        margin-top: -11px;
        width: 22px;
        height: 22px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #fcd34d;
        filter: drop-shadow(0 3px 6px rgba(0, 0, 0, .35));
    }
    .sb-logout:hover .sb-package,
    .sb-logout:focus-visible .sb-package,
    .sb-logout-form.logging-out .sb-package {
        animation: sbParcelExit .75s cubic-bezier(.45, 0, .2, 1) forwards;
    }
    .sb-logout:hover .sb-door,
    .sb-logout:focus-visible .sb-door,
    .sb-logout-form.logging-out .sb-door {
        transform: perspective(120px) rotateY(-38deg);
        box-shadow: inset 8px 0 10px rgba(15, 23, 42, .35);
    }
    @keyframes sbParcelExit {
        0%   { transform: translate(0, 0) rotate(-8deg); opacity: 1; }
        22%  { transform: translate(2px, -6px) rotate(10deg); opacity: 1; }
        45%  { transform: translate(6px, 0) rotate(-6deg); opacity: 1; }
        100% { transform: translate(35px, 0) rotate(0deg) scale(.35); opacity: 0; }
    }

    /* Slider móvil: deslizar para cerrar sesión */
    .sb-logout-slider {
        position: relative;
        display: none;
        align-items: center;
        height: 48px;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, .2);
        background: rgba(15, 23, 42, .35);
        overflow: hidden;
        user-select: none;
        -webkit-user-select: none;
        touch-action: none;
    }
    .sb-slider-fill {
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 0;
        background: linear-gradient(90deg, rgba(37, 99, 235, .85) 0%, rgba(147, 51, 234, .9) 100%);
    }
    .sb-slider-text {
        position: relative;
        z-index: 1;
        width: 100%;
        text-align: center;
        padding: 0 20px 0 46px;
        font-size: 12.5px;
        font-weight: 600;
        color: #e0e7ff;
        letter-spacing: .2px;
        pointer-events: none;
        white-space: nowrap;
    }
    .sb-slider-handle {
        position: absolute;
        left: 4px;
        top: 4px;
        z-index: 2;
        width: 52px;
        height: 38px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, .28);
        background: linear-gradient(135deg, #2563eb 0%, #7c3aed 60%, #ec4899 130%);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 3px;
        font-size: 15px;
        cursor: grab;
        box-shadow: 0 6px 16px rgba(15, 23, 42, .35);
        padding: 0;
    }
    .sb-slider-handle:active { cursor: grabbing; }
    .sb-slider-handle i.fa-box { color: #fde68a; font-size: 15px; }
    .sb-slider-chevron { font-size: 9px; opacity: .85; animation: sbNudge 1.4s ease-in-out infinite; }
    @keyframes sbNudge {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(3px); }
    }
    .sb-logout-slider.dragging .sb-slider-fill,
    .sb-logout-slider.dragging .sb-slider-handle { transition: none; }
    .sb-logout-slider:not(.dragging) .sb-slider-fill,
    .sb-logout-slider:not(.dragging) .sb-slider-handle { transition: width .2s ease, transform .2s ease; }

    @media (prefers-reduced-motion: reduce) {
        .sb-slider-chevron,
        .sb-logout:hover .sb-package,
        .sb-logout:focus-visible .sb-package,
        .sb-logout-form.logging-out .sb-package { animation: none; }
        .sb-logout::before { transition: none; }
    }

    @media (max-width: 992px) {
        .senvios-sidebar {
            left: 10px;
            top: 10px;
            bottom: 10px;
            width: min(290px, 84vw);
            transform: translateX(-120%);
            box-shadow: none;
            visibility: hidden;
            transition: transform .22s ease, visibility .22s ease;
        }
        body.sidebar-open .senvios-sidebar {
            transform: translateX(0);
            visibility: visible;
            box-shadow: 0 0 40px rgba(37, 99, 235, .2);
        }
        body.sidebar-open { overflow: hidden; }
        .sb-close-mobile { display: inline-flex; align-items: center; justify-content: center; }
        .sb-logout { display: none; }
        .sb-logout-slider { display: flex; }
    }
</style>

<script>
(function () {
    var form = document.getElementById('sbLogoutForm');
    if (!form) return;

    // Escritorio: animación del paquete y luego enviar el formulario.
    form.addEventListener('submit', function (e) {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        e.preventDefault();
        if (form.dataset.submitting === '1') return;
        form.dataset.submitting = '1';
        form.classList.add('logging-out');
        window.setTimeout(function () { form.submit(); }, 680);
    });

    // Móvil: deslizar el paquete hasta el final para cerrar sesión.
    var slider = document.getElementById('logoutSlider');
    var handle = document.getElementById('logoutSliderHandle');
    var fill = document.getElementById('logoutSliderFill');
    if (!slider || !handle) return;

    var max = 0, startX = 0, current = 0, dragging = false, done = false;

    function measure() {
        max = Math.max(0, slider.clientWidth - handle.offsetWidth - 8);
    }
    function setPos(x) {
        current = Math.max(0, Math.min(max, x));
        handle.style.transform = 'translateX(' + current + 'px)';
        if (fill) fill.style.width = (current + handle.offsetWidth / 2) + 'px';
    }
    function reset() {
        slider.classList.remove('dragging');
        setPos(0);
    }
    function finish() {
        if (done) return;
        done = true;
        slider.classList.remove('dragging');
        setPos(max);
        handle.style.background = 'linear-gradient(135deg, #059669 0%, #16a34a 100%)';
        window.setTimeout(function () { form.submit(); }, 220);
    }

    handle.addEventListener('pointerdown', function (e) {
        if (done) return;
        measure();
        dragging = true;
        startX = e.clientX - current;
        slider.classList.add('dragging');
        try { handle.setPointerCapture(e.pointerId); } catch (err) {}
        e.preventDefault();
    });
    handle.addEventListener('pointermove', function (e) {
        if (!dragging || done) return;
        setPos(e.clientX - startX);
        if (current >= max * 0.82) finish();
    });
    function endDrag() {
        if (!dragging || done) return;
        dragging = false;
        reset();
    }
    handle.addEventListener('pointerup', endDrag);
    handle.addEventListener('pointercancel', endDrag);
    handle.addEventListener('lostpointercapture', endDrag);
    handle.addEventListener('keydown', function (e) {
        if (done) return;
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            measure();
            finish();
        }
    });
    window.addEventListener('resize', function () { if (!dragging) { measure(); setPos(0); } });
    measure();
})();
</script>

<script>
(function () {
    var nav = document.querySelector('.senvios-sidebar .sb-nav');
    if (!nav) return;
    var KEY = 'senvios-sidebar-scroll';
    var LINK_KEY = 'senvios-sidebar-link';
    var clicked = false;

    function save() {
        try { sessionStorage.setItem(KEY, String(nav.scrollTop)); } catch (e) {}
    }

    function rememberLink(link) {
        try {
            var href = link.getAttribute('href');
            if (!href) return;
            var same = Array.prototype.slice.call(nav.querySelectorAll('a[href]')).filter(function (a) {
                return a.getAttribute('href') === href;
            });
            var navRect = nav.getBoundingClientRect();
            var linkRect = link.getBoundingClientRect();
            sessionStorage.setItem(LINK_KEY, JSON.stringify({
                href: href,
                index: Math.max(0, same.indexOf(link)),
                offset: Math.round(linkRect.top - navRect.top),
                top: Math.round(nav.scrollTop)
            }));
            sessionStorage.setItem(KEY, String(nav.scrollTop));
        } catch (e) {}
    }

    function restore() {
        try {
            var raw = sessionStorage.getItem(LINK_KEY);
            if (raw) {
                sessionStorage.removeItem(LINK_KEY);
                var data = JSON.parse(raw);
                var matches = Array.prototype.slice.call(nav.querySelectorAll('a[href]')).filter(function (a) {
                    return a.getAttribute('href') === data.href;
                });
                var target = matches[data.index] || matches[0];
                nav.scrollTop = Math.max(0, data.top || 0);
                if (target) {
                    var navRect = nav.getBoundingClientRect();
                    var currentOffset = target.getBoundingClientRect().top - navRect.top;
                    var delta = currentOffset - (typeof data.offset === 'number' ? data.offset : currentOffset);
                    if (Math.abs(delta) > 1) {
                        var max = Math.max(0, nav.scrollHeight - nav.clientHeight);
                        nav.scrollTop = Math.max(0, Math.min(max, nav.scrollTop + delta));
                    }
                }
                return;
            }
            var saved = sessionStorage.getItem(KEY);
            if (saved !== null) {
                var maxScroll = Math.max(0, nav.scrollHeight - nav.clientHeight);
                nav.scrollTop = Math.min(maxScroll, parseInt(saved, 10) || 0);
            }
        } catch (e) {}
    }

    restore();
    window.addEventListener('load', function () { if (!clicked) restore(); });
    window.addEventListener('pagehide', function () { if (!clicked) save(); });
    nav.addEventListener('scroll', function () { if (!clicked) save(); }, { passive: true });
    nav.addEventListener('click', function (e) {
        var link = e.target && e.target.closest ? e.target.closest('a') : null;
        if (!link) return;
        clicked = true;
        rememberLink(link);
        window.setTimeout(function () { clicked = false; }, 1500);
    });
    // Si la navegación no ocurre (p. ej. enlace cancelado), volver a guardar el scroll normal.
    window.addEventListener('pageshow', function () { clicked = false; });
})();
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.senvios-sidebar .sb-link, .senvios-sidebar .sb-group-title').forEach(function (el) {
        var text = (el.textContent || '').replace(/\s+/g, ' ').trim();
        if (text && !el.getAttribute('title')) el.setAttribute('title', text);
    });
    document.querySelectorAll('.sb-group-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var body = btn.nextElementSibling;
            if (!body) return;
            var collapsed = body.classList.toggle('is-collapsed');
            btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            if (!collapsed) {
                var nav = btn.closest('.sb-nav');
                if (nav) {
                    var target = Math.max(0, btn.offsetTop - 8);
                    try { nav.scrollTo({ top: target, behavior: 'smooth' }); }
                    catch (e) { nav.scrollTop = target; }
                }
            }
        });
    });
});
</script>
