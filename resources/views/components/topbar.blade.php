@php
    $user = auth()->user();
    $balance = optional($user?->wallet)->balance ?? 0;
@endphp

<header class="topbar-vuela">

    <div class="top-left">
        <button type="button" class="top-icon-btn menu-toggle" title="Menú" aria-label="Abrir menú"
                onclick="document.body.classList.toggle('sidebar-open')">
            <i class="fa-solid fa-bars"></i>
        </button>

        <span class="brand-pill">
            <span class="brand-dot"></span>
            Senvios
        </span>

        <a href="{{ route('tracking.index') }}" class="top-icon-btn top-search" title="Rastrear guía" aria-label="Rastrear guía">
            <i class="fa-solid fa-magnifying-glass"></i>
        </a>
    </div>

    <div class="top-right">

        <a href="{{ route('wallet.index', [], false) }}#recargar" class="credits-pill" title="Agregar créditos" aria-label="Agregar créditos">
            <i class="fa-solid fa-wallet"></i>
            <strong class="credits-amount">${{ number_format((float) $balance, 2) }} MXN</strong>
            <span class="credits-plus"><i class="fa-solid fa-plus"></i></span>
        </a>

        <div class="user-pill">
            <span class="user-icon">{{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}</span>

            <span class="user-name">
                <strong>{{ $user->name ?? 'Administrador' }}</strong>
                <small>{{ $user->hasRole('super_admin') ? 'Administrador' : 'Cliente' }}</small>
            </span>

            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn" title="Cerrar sesión" aria-label="Cerrar sesión">
                    <i class="fa-solid fa-power-off"></i>
                </button>
            </form>
        </div>

    </div>

</header>

<style>
    .topbar-vuela {
        min-height: 64px;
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
        z-index: 30;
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

    .credits-pill {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: #f5f3ff;
        border: 1px solid #ddd6fe;
        color: var(--ink);
        padding: 5px 6px 5px 13px;
        border-radius: 999px;
        text-decoration: none;
        white-space: nowrap;
        transition: box-shadow .15s ease, transform .15s ease;
    }

    .credits-pill:hover { box-shadow: 0 6px 18px rgba(124, 58, 237, .18); transform: translateY(-1px); }

    .credits-pill > i { color: var(--violet); font-size: 13px; }

    .credits-amount { font-size: 14px; font-weight: 700; color: var(--violet); }

    .credits-plus {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: var(--btn-primary);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        transition: background-color .15s ease;
    }

    .credits-pill:hover .credits-plus { background: var(--btn-primary-hover); }

    .user-pill {
        display: flex;
        align-items: center;
        gap: 9px;
        background: #fff;
        border: 1px solid var(--border);
        padding: 4px 6px 4px 4px;
        border-radius: 999px;
    }

    .user-icon {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: var(--gradient);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
    }

    .user-name { display: flex; flex-direction: column; line-height: 1.15; }

    .user-name strong { font-size: 13px; font-weight: 600; color: var(--ink); }

    .user-name small { font-size: 11px; color: var(--muted); }

    .logout-form { margin: 0; }

    .logout-btn {
        border: none;
        background: #fef2f2;
        color: #dc2626;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 13px;
    }

    .logout-btn:hover { background: #dc2626; color: #fff; }

    @media (max-width: 768px) {
        .topbar-vuela { padding-left: 12px; padding-right: 12px; gap: 8px; }
        .top-left, .top-right { gap: 6px; }
        .user-pill { border: none; padding: 0; background: transparent; }
        .user-name, .logout-form { display: none; }
        .credits-amount { font-size: 13px; }
    }

    @media (max-width: 380px) {
        .credits-amount { max-width: 96px; overflow: hidden; text-overflow: ellipsis; }
    }
</style>
