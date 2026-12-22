@php
    $user = auth()->user();
    $isAdmin = $user?->hasRole('super_admin');
    $roleLabel = $isAdmin ? 'ADMIN' : strtoupper($user?->getRoleNames()->first() ?? 'CLIENTE');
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
                onclick="document.body.classList.remove('sidebar-open')">
            <i aria-hidden="true" class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <nav class="sb-nav">

        <a href="{{ route('dashboard') }}" class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i aria-hidden="true" class="fa-solid fa-house"></i>
            <span>Inicio</span>
        </a>

        <a href="{{ route('quotes.create') }}" class="sb-link {{ request()->routeIs('quotes.create') ? 'active' : '' }}">
            <i aria-hidden="true" class="fa-solid fa-calculator"></i>
            <span>Cotizar</span>
        </a>

        <a href="{{ route('quotes.index') }}" class="sb-link {{ request()->routeIs('quotes.index') ? 'active' : '' }}">
            <i aria-hidden="true" class="fa-solid fa-file-invoice"></i>
            <span>Cotizaciones</span>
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

        <a href="{{ route('stats.index') }}" class="sb-link {{ request()->routeIs('stats.*') ? 'active' : '' }}">
            <i aria-hidden="true" class="fa-solid fa-chart-pie"></i>
            <span>Estadísticas</span>
        </a>

        <div class="sb-group">
            <div class="sb-group-title">
                <i aria-hidden="true" class="fa-solid fa-wallet"></i>
                <span>Monedero</span>
            </div>

            <a href="{{ route('wallet.index') }}" class="sb-link {{ request()->routeIs('wallet.index') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-wallet"></i>
                <span>Mi monedero</span>
            </a>

            <a href="{{ route('wallet.integrations') }}" class="sb-link {{ request()->routeIs('wallet.integrations') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-store"></i>
                <span>Integraciones</span>
            </a>

            <a href="{{ route('wallet.extra-charges') }}" class="sb-link {{ request()->routeIs('wallet.extra-charges') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-receipt"></i>
                <span>Cargos extras</span>
            </a>

            <a href="{{ route('wallet.reports') }}" class="sb-link {{ request()->routeIs('wallet.reports') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-chart-line"></i>
                <span>Reportes</span>
            </a>

            <a href="{{ route('wallet.notices') }}" class="sb-link {{ request()->routeIs('wallet.notices') ? 'active' : '' }}">
                <i aria-hidden="true" class="fa-solid fa-bell"></i>
                <span>Avisos</span>
            </a>

            <a href="{{ route('wallet.index', [], false) }}#recargar" class="sb-link">
                <i aria-hidden="true" class="fa-solid fa-circle-plus"></i>
                <span>Recargar saldo</span>
            </a>
        </div>

        <a href="{{ route('account.index') }}" class="sb-link {{ request()->routeIs('account.*') ? 'active' : '' }}">
            <i aria-hidden="true" class="fa-solid fa-gear"></i>
            <span>Configuración</span>
        </a>

        @if ($isAdmin)
            <div class="sb-group">
                <div class="sb-group-title">
                    <i aria-hidden="true" class="fa-solid fa-shield-halved"></i>
                    <span>Administración</span>
                </div>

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

    <div class="sb-footer">
        <form method="POST" action="{{ route('logout') }}" class="sb-logout-form">
            @csrf
            <button type="submit" class="sb-logout">
                <span class="sb-logout-left"><i aria-hidden="true" class="fa-solid fa-right-from-bracket"></i><span>Cerrar Sesión</span></span>
                <i aria-hidden="true" class="fa-solid fa-chevron-right sb-logout-arrow"></i>
            </button>
        </form>
        <button type="button" class="sb-collapse" id="sidebarToggle" aria-controls="senviosSidebar" aria-expanded="true"
                title="Ocultar menú" aria-label="Ocultar menú" onclick="toggleSidebar()">
            <i aria-hidden="true" class="fa-solid fa-chevron-left"></i>
        </button>
    </div>

</aside>

<style>
    .senvios-sidebar {
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        width: var(--sidebar-w, 248px);
        background: linear-gradient(170deg, rgba(30, 27, 75, .80) 0%, rgba(49, 26, 102, .76) 55%, rgba(88, 28, 135, .72) 100%);
        -webkit-backdrop-filter: blur(24px) saturate(170%);
        backdrop-filter: blur(24px) saturate(170%);
        color: #e2e8f0;
        display: flex;
        flex-direction: column;
        border-right: 1px solid rgba(255, 255, 255, .14);
        box-shadow: 8px 0 40px rgba(30, 27, 75, .28);
        z-index: 60;
        transition: transform .22s ease, box-shadow .22s ease;
    }

    @media (min-width: 993px) {
        body.sidebar-collapsed .senvios-sidebar {
            transform: translateX(-100%);
            box-shadow: none;
        }
    }

    .sb-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 18px 16px;
        min-height: 74px;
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
        padding: 6px 14px 18px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, .25) transparent;
    }

    .sb-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 14px;
        border-radius: 12px;
        color: #e2e8f0;
        text-decoration: none;
        font-size: 14.5px;
        font-weight: 500;
        white-space: nowrap;
        transition: background-color .15s ease, color .15s ease;
    }

    .sb-link i {
        width: 20px;
        text-align: center;
        font-size: 15px;
        color: #a5b4fc;
        flex-shrink: 0;
        transition: color .15s ease;
    }

    .sb-link:hover { background: rgba(255, 255, 255, .09); color: #ffffff; }
    .sb-link:hover i { color: #c4b5fd; }

    .sb-link.active {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 60%, #9333ea 100%);
        color: #ffffff;
        font-weight: 600;
        box-shadow: 0 6px 18px rgba(79, 70, 229, .35);
    }
    .sb-link.active i { color: #ffffff; }

    .sb-group { margin-top: 10px; padding-top: 8px; border-top: 1px solid rgba(255, 255, 255, .1); }

    .sb-group-title {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 4px 14px 6px;
        color: #a5b4fc;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        white-space: nowrap;
    }
    .sb-group-title i { width: 20px; text-align: center; font-size: 12px; color: #a5b4fc; flex-shrink: 0; }

    .sb-user {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 14px 16px calc(14px + env(safe-area-inset-bottom, 0px));
        border-top: 1px solid rgba(255, 255, 255, .1);
        min-height: 68px;
    }

    .sb-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #4f46e5 0%, #9333ea 100%);
        color: #fff;
        font-weight: 700;
        font-size: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sb-user-info { min-width: 0; flex: 1; display: flex; flex-direction: column; line-height: 1.3; }
    .sb-user-info strong {
        font-size: 13.5px;
        font-weight: 600;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .sb-user-info small {
        font-size: 11.5px;
        color: #c4b5fd;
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
        color: #e9d5ff;
        background: rgba(147, 51, 234, .25);
        border: 1px solid rgba(196, 181, 253, .35);
        flex-shrink: 0;
    }

    .sb-footer {
        padding: 8px 14px calc(12px + env(safe-area-inset-bottom, 0px));
        border-top: 1px solid rgba(255, 255, 255, .1);
        display: flex;
        flex-direction: column;
        gap: 8px;
        align-items: stretch;
    }

    .sb-logout-form { margin: 0; }
    .sb-logout {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, .18);
        background: linear-gradient(135deg, rgba(79, 70, 229, .42) 0%, rgba(147, 51, 234, .42) 100%);
        -webkit-backdrop-filter: blur(12px) saturate(160%);
        backdrop-filter: blur(12px) saturate(160%);
        color: #ffffff;
        font-family: inherit;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color .15s ease, transform .15s ease;
    }
    .sb-logout:hover { transform: translateY(-1px); filter: brightness(1.12); }
    .sb-logout:focus-visible { outline: 3px solid rgba(37, 99, 235, .35); outline-offset: 2px; }
    .sb-logout-left { display: inline-flex; align-items: center; gap: 10px; }
    .sb-logout-left i { font-size: 14px; }
    .sb-logout-arrow { font-size: 11px; opacity: .85; }

    .sb-collapse {
        width: 100%;
        height: 38px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, .16);
        background: rgba(255, 255, 255, .08);
        -webkit-backdrop-filter: blur(12px) saturate(160%);
        backdrop-filter: blur(12px) saturate(160%);
        color: #c4b5fd;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        padding: 0;
        transition: background-color .15s ease, color .15s ease, transform .15s ease;
    }
    .sb-collapse:hover {
        background: linear-gradient(135deg, rgba(79, 70, 229, .45) 0%, rgba(147, 51, 234, .45) 100%);
        color: #ffffff;
        transform: translateY(-1px);
    }
    .sb-collapse:focus-visible { outline: 3px solid rgba(37, 99, 235, .35); outline-offset: 2px; }
    .sb-collapse i { transition: transform .22s ease; }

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
            box-shadow: 0 0 40px rgba(37, 99, 235, .2);
        }
        body.sidebar-open { overflow: hidden; }
        .sb-close-mobile { display: inline-flex; align-items: center; justify-content: center; }
    }
</style>
