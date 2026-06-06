<aside class="senvios-sidebar">

    <div class="brand-box">
        <div class="brand-mark">
            <i class="fa-solid fa-cubes-stacked"></i>
        </div>

        <div>
            <div class="brand-title">Centro de Envíos</div>
            <div class="brand-version">v1.0</div>
        </div>
    </div>

    <nav class="side-nav">

        <a href="/admin" class="side-link {{ request()->is('admin') ? 'active' : '' }}">
            <i class="fa-solid fa-table-cells-large"></i>
            <span>Dashboard</span>
        </a>

        <a href="/quotes/create" class="side-link {{ request()->is('quotes*') ? 'active' : '' }}">
            <i class="fa-solid fa-calculator"></i>
            <span>Cotizar</span>
        </a>

        <a href="/shipments/create" class="side-link {{ request()->is('shipments/create') ? 'active' : '' }}">
            <i class="fa-solid fa-cube"></i>
            <span>Crear Envío</span>
        </a>

        <a href="/shipments" class="side-link {{ request()->is('shipments') ? 'active' : '' }}">
            <i class="fa-solid fa-boxes-stacked"></i>
            <span>Envíos</span>
        </a>

        <a href="/tracking" class="side-link {{ request()->is('tracking*') ? 'active' : '' }}">
            <i class="fa-solid fa-magnifying-glass-location"></i>
            <span>Rastreo</span>
        </a>

        <div class="side-section">Finanzas</div>

        <a href="#" class="side-link">
            <i class="fa-solid fa-wallet"></i>
            <span>Wallet</span>
        </a>

        <a href="#" class="side-link">
            <i class="fa-solid fa-coins"></i>
            <span>Recargas</span>
        </a>

        <div class="side-section">Administración</div>

        <a href="#" class="side-link">
            <i class="fa-solid fa-users"></i>
            <span>Clientes</span>
        </a>

        <a href="#" class="side-link">
            <i class="fa-solid fa-users"></i>
            <span>Reportes</span>
        </a>

        <a href="#" class="side-link">
            <i class="fa-solid fa-users"></i>
            <span>Finanzas</span>
        </a>

        <a href="#" class="side-link">
            <i class="fa-solid fa-users"></i>
            <span>Catalogos</span>
        </a>

        <a href="{{ route('admin.carriers.index') }}" class="side-link" {{ request()->is('carriers/create') ? 'active' : '' }}>
            <i class="fa-solid fa-plug"></i>
            <span>Integraciones</span>
        </a>

        <a href="#" class="side-link">
            <i class="fa-solid fa-user-shield"></i>
            <span>Usuarios</span>
        </a>

    </nav>

    <div class="sidebar-user">

        <div class="user-left">

            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>

            <div class="user-info">
                <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                <small>{{ auth()->user()->email ?? 'admin@senvios.com' }}</small>
            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="logout-icon">
                <i class="fa-solid fa-right-from-bracket"></i>
            </button>
        </form>

    </div>

</aside>

<style>
    .senvios-sidebar {
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        width: 250px;
        background: var(--blue-zodiac);
        color: white;
        display: flex;
        flex-direction: column;
        border-right: 1px solid rgba(255,255,255,.08);
        z-index: 50;
    }

    .brand-box {
        height: 74px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 18px;
        border-bottom: 1px solid rgba(255,255,255,.08);
    }

    .brand-mark {
        width: 38px;
        height: 38px;
        border-radius: 0;
        color: var(--atlantis);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .brand-title {
        font-size: 15px;
        font-weight: 800;
        line-height: 1.1;
    }

    .brand-version {
        font-size: 11px;
        color: var(--casper);
        margin-top: 3px;
    }

    .side-nav {
        flex: 1;
        padding: 20px 10px;
        overflow-y: auto;
    }

    .side-section {
        color: var(--waikawa-gray);
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin: 22px 12px 8px;
    }

    .side-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        margin-bottom: 6px;
        border-radius: 10px;
        color: #dbe4ff;
        text-decoration: none;
        font-size: 15px;
        font-weight: 600;
        transition: .2s ease;
    }

    .side-link i {
        width: 22px;
        text-align: center;
    }

    .side-link:hover {
        background: rgba(146, 200, 50, .12);
        color: var(--atlantis);
    }

    .side-link.active {
        background: var(--atlantis);
        color: white;
        box-shadow: 0 8px 20px rgba(255,107,0,.28);
    }

    .sidebar-user {
        border-top: 1px solid rgba(255,255,255,.08);
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sidebar-user .avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #0b1535;
        border: 1px solid var(--orange);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
    }

    .sidebar-user small {
        display: block;
        font-size: 11px;
        color: var(--casper);
    }

    @media(max-width: 992px) {
        .senvios-sidebar {
            display: none;
        }
    }

    .sidebar-user{
        border-top:1px solid rgba(255,255,255,.08);
        padding:16px;

        display:flex;
        align-items:center;
        justify-content:space-between;
    }

    .user-left{
        display:flex;
        align-items:center;
        gap:12px;
    }

    .sidebar-user .avatar{
        width:34px;
        height:34px;
        border-radius:50%;
        background:#0b1535;
        border:1px solid var(--orange);

        display:flex;
        align-items:center;
        justify-content:center;

        font-weight:800;
        flex-shrink:0;
    }

    .user-info strong{
        display:block;
        color:#fff;
        font-size:14px;
    }

    .user-info small{
        display:block;
        color:var(--casper);
        font-size:11px;
    }

    .logout-icon{
        width:38px;
        height:38px;

        border:none;
        border-radius:10px;

        background:rgba(220,38,38,.15);
        color:#ef4444;

        cursor:pointer;

        display:flex;
        align-items:center;
        justify-content:center;

        transition:.2s ease;
    }

    .logout-icon:hover{
        background:#dc2626;
        color:white;
    }
</style>
