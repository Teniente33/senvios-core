@extends('layouts.app')

@section('content')

    <div class="wallet-page" id="wallet-top">

        <div class="wallet-hero" style="background:linear-gradient(135deg,#064e3b 0%,#059669 55%,#34d399 100%);">
            <div class="wallet-hero-text">
                <span class="section-kicker">// INTEGRACIONES</span>
                <h1 class="page-title">Integraciones y tiendas</h1>
                <p class="muted">Conecta tu tienda para generar envíos automáticamente.</p>
            </div>
        </div>


        @if (session('status'))
            <div class="flash-ok">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <strong>Revisa los datos:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="integrations-grid">
            @php
                $stores = [
                    ['key' => 'shopify', 'name' => 'Shopify', 'icon' => 'fa-shop', 'color' => '#96bf48', 'fields' => ['Tienda (URL)', 'Token de acceso (Admin API)']],
                    ['key' => 'woocommerce', 'name' => 'WooCommerce', 'icon' => 'fa-wordpress', 'color' => '#7f54b3', 'fields' => ['URL del sitio', 'Consumer key', 'Consumer secret']],
                    ['key' => 'tiendatube', 'name' => 'Tiendatube', 'icon' => 'fa-store', 'color' => '#0ea5e9', 'fields' => ['ID de tienda', 'API key']],
                    ['key' => 'wix', 'name' => 'Wix', 'icon' => 'fa-globe', 'color' => '#0c6eef', 'fields' => ['Site ID', 'API key']],
                    ['key' => 'prestashop', 'name' => 'PrestaShop', 'icon' => 'fa-bag-shopping', 'color' => '#df0067', 'fields' => ['URL de la tienda', 'API key (webservice)']],
                    ['key' => 'mercadolibre', 'name' => 'Mercado Libre', 'icon' => 'fa-handshake', 'color' => '#ffe600', 'fields' => ['Client ID', 'Client secret', 'Código de autorización']],
                    ['key' => 'temu', 'name' => 'Temu', 'icon' => 'fa-box', 'color' => '#fb7299', 'fields' => ['App key', 'App secret']],
                    ['key' => 'walmart', 'name' => 'Walmart', 'icon' => 'fa-building', 'color' => '#0071ce', 'fields' => ['Client ID', 'Client secret', 'Tipo de canal']],
                ];
            @endphp

            @foreach ($stores as $store)
                <article class="integration-card">
                    <div class="integration-head">
                        <span class="integration-logo" style="background: {{ $store['color'] }}22; color: {{ $store['color'] }};">
                            <i class="fa-solid {{ $store['icon'] }}"></i>
                        </span>
                        <div>
                            <strong>{{ $store['name'] }}</strong>
                            <small>{{ implode(' · ', $store['fields']) }}</small>
                        </div>
                    </div>
                    @php $conn = $connectedStores[$store['key']] ?? null; @endphp
                    <div class="integration-status">
                        @if ($conn)
                            <span class="pill credit">Conectada</span>
                        @else
                            <span class="pill pending">No conectada</span>
                        @endif
                    </div>
                    @if ($conn)
                        <form method="POST" action="{{ route('wallet.integrations.destroy', $conn) }}" onsubmit="return confirm('¿Desconectar {{ $store['name'] }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-light integration-connect">Desconectar</button>
                        </form>
                    @else
                        <button type="button" class="btn-primary integration-connect" data-store="{{ $store['key'] }}" data-store-name="{{ $store['name'] }}" onclick="openIntegration(this)">
                            Conectar
                        </button>
                    @endif
                </article>
            @endforeach
        </div>

    </div>

    {{-- ══════════ MODAL INTEGRACIÓN ══════════ --}}
    <div class="credits-overlay" id="integrationOverlay" aria-hidden="true">
        <aside class="credits-drawer" role="dialog" aria-modal="true" aria-labelledby="integrationTitle">
            <div class="cm-head">
                <h2 id="integrationTitle">Conectar tienda</h2>
                <button type="button" class="cm-close" onclick="closeIntegration()" aria-label="Cerrar"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="cm-body">
                <p class="cm-lead" id="integrationLead">Ingresa los datos de tu tienda para conectarla.</p>
                <form class="cm-box" onsubmit="return false;">
                    <div id="integrationFields"></div>
                    <button type="button" class="btn-primary" style="margin-top:12px;" onclick="saveIntegration()">Guardar conexión</button>
                </form>
            </div>
        </aside>
    </div>

@endsection

@include('wallet.partials.styles')

@include('wallet.partials.integration-scripts')