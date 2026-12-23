@php
    $tabs = [
        ['route' => 'account.index', 'active' => request()->routeIs('account.index', 'account.profile.edit'), 'icon' => 'fa-user', 'label' => 'Datos de perfil'],
        ['route' => 'account.security', 'active' => request()->routeIs('account.security'), 'icon' => 'fa-shield-halved', 'label' => 'Seguridad'],
        ['route' => 'account.addresses.index', 'active' => request()->routeIs('account.addresses.*'), 'icon' => 'fa-location-dot', 'label' => 'Mis direcciones'],
        ['route' => 'account.notifications.index', 'active' => request()->routeIs('account.notifications.*'), 'icon' => 'fa-bell', 'label' => 'Notificaciones'],
        ['route' => 'account.printing', 'active' => request()->routeIs('account.printing*'), 'icon' => 'fa-print', 'label' => 'Impresión'],
    ];
    if (app(\App\Services\Skins\SkinService::class)->enabled()) {
        $tabs[] = ['route' => 'account.appearance', 'active' => request()->routeIs('account.appearance*'), 'icon' => 'fa-palette', 'label' => 'Apariencia'];
    }
@endphp
<nav class="acct-tabs" aria-label="Secciones de cuenta">
    @foreach ($tabs as $tab)
        <a href="{{ route($tab['route']) }}" class="acct-tab {{ $tab['active'] ? 'active' : '' }}" @if ($tab['active']) aria-current="page" @endif>
            <i aria-hidden="true" class="fa-solid {{ $tab['icon'] }}"></i>
            <span>{{ $tab['label'] }}</span>
        </a>
    @endforeach
</nav>
@once
@push('styles')
<style>
    .acct-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
        padding: 6px;
        border-radius: 16px;
        background: #f5f3ff;
        border: 1px solid #ddd6fe;
    }
    .acct-tab {
        flex: 1 1 160px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 700;
        color: #5b21b6;
        background: transparent;
        transition: background-color .15s ease, color .15s ease;
    }
    .acct-tab i { font-size: 13px; }
    .acct-tab:hover { background: #ede9fe; color: #4c1d95; }
    .acct-tab.active {
        background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%);
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(124, 58, 237, .28);
    }
    @media (max-width: 640px) {
        .acct-tabs { gap: 6px; padding: 5px; }
        .acct-tab { flex: 1 1 calc(50% - 6px); padding: 11px 8px; font-size: 13px; }
    }
</style>
@endpush
@endonce
