<nav class="wallet-tabs" aria-label="Secciones de Wallet">
    <a href="{{ route('wallet.index') }}" class="wallet-tab {{ request()->routeIs('wallet.index') ? 'active' : '' }}">Resumen</a>
    <a href="{{ route('wallet.integrations') }}" class="wallet-tab {{ request()->routeIs('wallet.integrations') ? 'active' : '' }}">Integraciones</a>
    <a href="{{ route('wallet.extra-charges') }}" class="wallet-tab {{ request()->routeIs('wallet.extra-charges') ? 'active' : '' }}">Cargos extras</a>
    <a href="{{ route('wallet.billing') }}" class="wallet-tab {{ request()->routeIs('wallet.billing*') ? 'active' : '' }}">Facturación</a>
    <a href="{{ route('wallet.pickups') }}" class="wallet-tab {{ request()->routeIs('wallet.pickups') ? 'active' : '' }}">Recolecciones</a>
    <a href="{{ route('wallet.reports') }}" class="wallet-tab {{ request()->routeIs('wallet.reports') ? 'active' : '' }}">Reportes</a>
    <a href="{{ route('wallet.notices') }}" class="wallet-tab {{ request()->routeIs('wallet.notices') ? 'active' : '' }}">Avisos</a>
</nav>