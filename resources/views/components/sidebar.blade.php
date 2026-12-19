@php
    $user = auth()->user();
    $isAdmin = $user?->hasRole('super_admin');
    $roleLabel = $isAdmin ? 'ADMIN' : strtoupper($user?->getRoleNames()->first() ?? 'CLIENTE');
@endphp

<aside class="senvios-sidebar">

    <div class="sb-brand">
        <div class="sb-logo">
            <i class="fa-solid fa-cubes-stacked"></i>
        </div>
        <div class="sb-brand-text">
            <strong>Senvios</strong>
            <span>Centro de envíos</span>
        </div>
        <button type="button" class="sb-close sb-close-mobile" title="Cerrar menú" aria-label="Cerrar menú"
                onclick="document.body.classList.remove('sidebar-open')">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <button type="button" class="sb-close sb-close-desktop" title="Ocultar menú" aria-label="Ocultar menú"
                onclick="document.body.classList.toggle('sidebar-hidden')">
            <i class="fa-solid fa-chevron-left"></i>
        </button>
    </div>

    <nav class="sb-nav">

        <a href="{{ route('dashboard') }}" class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-border-all"></i>
            <span>Inicio</span>
        </a>

        <div class="sb-group">
            <div class="sb-group-title">
                <i class="fa-solid fa-truck-fast"></i>
                <span>Envíos</span>
            </div>

            <a href="{{ route('quotes.create') }}" class="sb-link sb-sublink {{ request()->routeIs('quotes.*') ? 'active' : '' }}">
                <i class="fa-solid fa-calculator"></i>
                <span>Cotizador</span>
            </a>

            <a href="{{ route('shipments.create') }}" class="sb-link sb-sublink {{ request()->routeIs('shipments.create') ? 'active' : '' }}">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Crear envío</span>
                <kbd class="sb-key">N</kbd>
            </a>

            <a href="{{ route('shipments.index') }}" class="sb-link sb-sublink {{ request()->routeIs('shipments.index', 'shipments.show') ? 'active' : '' }}">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Mis envíos</span>
            </a>

            <a href="{{ route('tracking.index') }}" class="sb-link sb-sublink {{ request()->routeIs('tracking.*') ? 'active' : '' }}">
                <i class="fa-solid fa-magnifying-glass-location"></i>
                <span>Rastreo</span>
            </a>
        </div>

        <div class="sb-group">
            <div class="sb-group-title">
                <i class="fa-solid fa-wallet"></i>
                <span>Cuenta</span>
            </div>

            <a href="{{ route('wallet.index') }}" class="sb-link sb-sublink {{ request()->is('wallet') ? 'active' : '' }}">
                <i class="fa-solid fa-money-bill-wave"></i>
                <span>Mi saldo</span>
            </a>

            <a href="{{ route('wallet.index') }}#recargar" class="sb-link sb-sublink">
                <i class="fa-solid fa-circle-plus"></i>
                <span>Recargar saldo</span>
            </a>
        </div>

        @if ($isAdmin)
            <div class="sb-group">
                <div class="sb-group-title">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Administración</span>
                </div>

                <a href="{{ route('admin.dashboard') }}" class="sb-link sb-sublink {{ request()->is('admin') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Panel admin</span>
                </a>

                <a href="{{ route('admin.carriers.index') }}" class="sb-link sb-sublink {{ request()->is('admin/carriers*') ? 'active' : '' }}">
                    <i class="fa-solid fa-truck-fast"></i>
                    <span>Paqueterías y APIs</span>
                </a>

                <a href="{{ route('admin.wallet.index') }}" class="sb-link sb-sublink {{ request()->is('admin/wallet*') ? 'active' : '' }}">
                    <i class="fa-solid fa-money-bill-transfer"></i>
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
        width: var(--sidebar-w);
        background: #ffffff;
        color: var(--ink);
        display: flex;
        flex-direction: column;
        border-right: 1px solid var(--border);
        z-index: 50;
        transition: transform .22s ease;
    }

    .sb-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 18px 16px;
        border-bottom: 1px solid #eef2f7;
    }

    .sb-logo {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        background: var(--gradient);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 18px;
        box-shadow: 0 8px 18px rgba(124, 58, 237, .25);
        flex-shrink: 0;
    }

    .sb-brand-text { flex: 1; min-width: 0; line-height: 1.2; }

    .sb-brand-text strong {
        display: block;
        font-family: "Sora", system-ui, sans-serif;
        font-size: 17px;
        font-weight: 700;
        color: var(--ink);
        letter-spacing: -.2px;
    }

    .sb-brand-text span { font-size: 12px; color: var(--muted); }

    .sb-close {
        border: 1px solid var(--border);
        background: #fff;
        color: var(--muted);
        width: 32px;
        height: 32px;
        border-radius: 10px;
        cursor: pointer;
        font-size: 13px;
        flex-shrink: 0;
    }

    .sb-close:hover { background: var(--lilac); color: var(--violet); border-color: #ddd6fe; }
    .sb-close-mobile { display: none; }

    .sb-nav {
        flex: 1;
        overflow-y: auto;
        padding: 12px 12px 18px;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .sb-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 12px;
        border-radius: 12px;
        color: #334155;
        text-decoration: none;
        font-size: 14.5px;
        font-weight: 500;
        transition: background .15s ease, color .15s ease;
    }

    .sb-link i {
        width: 20px;
        text-align: center;
        font-size: 14px;
        color: #64748b;
    }

    .sb-link:hover { background: #f1f5f9; color: var(--ink); }

    .sb-link.active {
        background: var(--btn-primary);
        color: #fff;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(30, 58, 138, .22);
    }

    .sb-link.active i { color: #fff; }

    .sb-group { margin-top: 10px; }

    .sb-group-title {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        color: #475569;
        font-size: 13.5px;
        font-weight: 600;
    }

    .sb-group-title i { width: 20px; text-align: center; font-size: 13px; color: #64748b; }

    .sb-sublink { margin-left: 20px; padding: 10px 12px; font-size: 14px; }

    .sb-key {
        margin-left: auto;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 10.5px;
        font-weight: 600;
        color: var(--muted);
        background: #f8fafc;
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 2px 6px;
    }

    .sb-link.active .sb-key { color: #fff; background: rgba(255,255,255,.16); border-color: rgba(255,255,255,.25); }

    .sb-user {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 14px 16px calc(14px + env(safe-area-inset-bottom, 0px));
        border-top: 1px solid #eef2f7;
        background: #fff;
    }

    .sb-avatar {
        width: 40px;
        height: 40px;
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

    .sb-user-info { min-width: 0; flex: 1; display: flex; flex-direction: column; line-height: 1.3; }

    .sb-user-info strong {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sb-user-info small {
        font-size: 11.5px;
        color: var(--muted);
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
        color: #6d28d9;
        background: #f1f0ff;
        border: 1px solid #ddd6fe;
        flex-shrink: 0;
    }

    body.sidebar-hidden .senvios-sidebar { transform: translateX(-100%); }
    body.sidebar-hidden .app-main { margin-left: 0; }

    @media (max-width: 992px) {
        .senvios-sidebar {
            width: min(310px, 86vw);
            transform: translateX(-100%);
            box-shadow: 0 0 40px rgba(15, 23, 42, .18);
        }
        body.sidebar-open .senvios-sidebar { transform: translateX(0); }
        .sb-close-desktop { display: none; }
        .sb-close-mobile { display: inline-flex; align-items: center; justify-content: center; }
    }
</style>
