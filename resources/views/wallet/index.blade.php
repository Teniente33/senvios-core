@extends('layouts.app')

@section('content')

    <div class="wallet-page" id="wallet-top">

        <div class="wallet-hero">
            <div class="wallet-hero-text">
                <span class="section-kicker">// CARTERA DIGITAL</span>
                <h1 class="page-title">Wallet</h1>
                <p class="muted">Administra tu saldo, recargas, integraciones y operaciones en un solo lugar.</p>
            </div>
            <div class="wallet-hero-balance">
                <span class="hero-label">Saldo disponible</span>
                <strong class="hero-amount">${{ number_format((float) $wallet->balance, 2) }} <small>{{ $wallet->currency }}</small></strong>
                <a href="#recargar" class="btn-primary hero-btn" onclick="openCredits()">Recargar saldo</a>
            </div>
        </div>

        <nav class="wallet-tabs" aria-label="Secciones de Wallet">
            <a href="#wallet-top" class="wallet-tab active">Resumen</a>
            <a href="#integraciones" class="wallet-tab">Integraciones</a>
            <a href="#cargos-extras" class="wallet-tab">Cargos extras</a>
            <a href="#recolecciones" class="wallet-tab">Recolecciones</a>
            <a href="#reportes" class="wallet-tab">Reportes</a>
            <a href="#avisos" class="wallet-tab">Avisos</a>
        </nav>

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

        <div class="cards-grid cards-grid-single">

            <div class="card">
                <h3>Recarga pendiente</h3>
                @if ($pendingRecharge)
                    <p class="big">${{ number_format((float) $pendingRecharge->amount, 2) }} {{ $pendingRecharge->currency }}</p>
                    <p class="muted">Orden: <strong>{{ $pendingRecharge->recharge_number }}</strong></p>
                    <p class="muted">Método: {{ $pendingRecharge->methodLabel() }}</p>
                    <p class="muted">Referencia: <strong>{{ $pendingRecharge->reference }}</strong></p>
                    <a href="{{ route('wallet.recharges.show', $pendingRecharge) }}" class="btn-primary">Ver datos para pagar</a>
                @else
                    <p class="muted">No tienes recargas pendientes.</p>
                @endif
            </div>

        </div>

        <h2 class="section-title">Movimientos de saldo</h2>
        <div class="table-card">
            @if ($transactions->isEmpty())
                <p class="muted pad">Aún no tienes movimientos.</p>
            @else
                <table class="wallet-table">
                    <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Concepto</th>
                        <th>Monto</th>
                        <th>Saldo después</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($transactions as $tx)
                        <tr>
                            <td>{{ $tx->created_at?->format('d/m/Y H:i') }}</td>
                            <td><span class="pill {{ $tx->type }}">{{ $tx->isCredit() ? 'Abono' : 'Cargo' }}</span></td>
                            <td>{{ $tx->concept }}</td>
                            <td class="{{ $tx->isCredit() ? 'amount-in' : 'amount-out' }}">
                                {{ $tx->isCredit() ? '+' : '-' }}${{ number_format((float) $tx->amount, 2) }}
                            </td>
                            <td>${{ number_format((float) $tx->balance_after, 2) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <h2 class="section-title">Historial de recargas</h2>
        <div class="table-card">
            @if ($recharges->isEmpty())
                <p class="muted pad">Sin recargas registradas.</p>
            @else
                <table class="wallet-table">
                    <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Monto</th>
                        <th>Método</th>
                        <th>Referencia</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($recharges as $recharge)
                        <tr>
                            <td><strong>{{ $recharge->recharge_number }}</strong></td>
                            <td>${{ number_format((float) $recharge->amount, 2) }} {{ $recharge->currency }}</td>
                            <td>{{ $recharge->methodLabel() }}</td>
                            <td class="mono">{{ $recharge->reference }}</td>
                            <td><span class="pill {{ $recharge->status }}">{{ $recharge->status }}</span></td>
                            <td>{{ ($recharge->paid_at ?? $recharge->created_at)?->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('wallet.recharges.show', $recharge) }}">Ver</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>

    </div>

    {{-- ══════════ INTEGRACIONES Y TIENDAS EN LÍNEA ══════════ --}}
    <section class="wallet-section" id="integraciones">
        <h2 class="section-title">Integraciones y tiendas en línea</h2>
        <p class="muted">Conecta tu tienda para generar envíos automáticamente. Cada plataforma pide datos distintos.</p>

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
    </section>

    {{-- ══════════ CARGOS EXTRAS ══════════ --}}
    <section class="wallet-section" id="cargos-extras">
        <h2 class="section-title">Cargos extras</h2>
        <p class="muted">Cargos adicionales a tus envíos: seguro, empaque, recolección especial, etc.</p>

        <div class="table-card">
            <table class="wallet-table">
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th>Envío</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($extraCharges as $charge)
                        <tr>
                            <td>{{ $charge->concept }}</td>
                            <td>{{ $charge->shipment_id ? '#'.$charge->shipment_id : '—' }}</td>
                            <td>${{ number_format((float) $charge->amount, 2) }}</td>
                            <td><span class="pill {{ $charge->status }}">{{ $charge->status }}</span></td>
                            <td>{{ $charge->created_at?->format('d/m/Y H:i') }}</td>
                            <td>
                                <form method="POST" action="{{ route('wallet.extra-charges.destroy', $charge) }}" onsubmit="return confirm('¿Eliminar cargo extra?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-light">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted pad">Aún no tienes cargos extras registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form class="cm-box" style="margin-top:14px;" method="POST" action="{{ route('wallet.extra-charges.store') }}">
            @csrf
            <div class="cm-grid-2">
                <div>
                    <label>Concepto</label>
                    <input type="text" name="concept" placeholder="Ej. Seguro adicional" required>
                </div>
                <div>
                    <label>Monto (MXN)</label>
                    <input type="number" name="amount" step="0.01" placeholder="0.00" required>
                </div>
            </div>
            <button type="submit" class="btn-primary" style="margin-top:12px;">Agregar cargo extra</button>
        </form>
    </section>

    {{-- ══════════ RECOLECCIONES ══════════ --}}
    <section class="wallet-section" id="recolecciones">
        <h2 class="section-title">Recolecciones</h2>
        <p class="muted">Agenda la recolección de tus paquetes en tu domicilio.</p>

        <form class="cm-box" method="POST" action="{{ route('wallet.pickups.store') }}">
            @csrf
            <div class="cm-grid-2">
                <div>
                    <label>Fecha de recolección</label>
                    <input type="date" name="scheduled_date" required>
                </div>
                <div>
                    <label>Hora preferida</label>
                    <input type="time" name="preferred_time">
                </div>
            </div>
            <label>Dirección de recolección</label>
            <input type="text" name="address" placeholder="Calle, número, colonia, ciudad" required>
            <label>Paquetes (cantidad)</label>
            <input type="number" name="packages" min="1" value="1" required>
            <button type="submit" class="btn-primary" style="margin-top:12px;">Agendar recolección</button>
        </form>

        <div class="table-card" style="margin-top:14px;">
            <table class="wallet-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Dirección</th>
                        <th>Paquetes</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pickups as $pickup)
                        <tr>
                            <td>{{ $pickup->scheduled_date?->format('d/m/Y') }}</td>
                            <td>{{ $pickup->preferred_time ?: '—' }}</td>
                            <td>{{ $pickup->address }}</td>
                            <td>{{ $pickup->packages }}</td>
                            <td><span class="pill {{ $pickup->status }}">{{ $pickup->status }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('wallet.pickups.destroy', $pickup) }}" onsubmit="return confirm('¿Cancelar recolección?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-light">Cancelar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted pad">Aún no tienes recolecciones agendadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- ══════════ REPORTES ══════════ --}}
    <section class="wallet-section" id="reportes">
        <h2 class="section-title">Reportes</h2>
        <p class="muted">Descarga reportes de tus envíos, recargas y movimientos.</p>

        <div class="reports-grid">
            <a href="{{ route('wallet.reports.shipments') }}" class="report-card">
                <i class="fa-solid fa-truck-fast"></i>
                <strong>Envíos</strong>
                <small>Historial de guías y costos (CSV)</small>
            </a>
            <a href="{{ route('wallet.reports.recharges') }}" class="report-card">
                <i class="fa-solid fa-wallet"></i>
                <strong>Recargas</strong>
                <small>Órdenes y métodos de pago (CSV)</small>
            </a>
            <a href="{{ route('wallet.reports.transactions') }}" class="report-card">
                <i class="fa-solid fa-list"></i>
                <strong>Movimientos</strong>
                <small>Abonos y cargos de saldo (CSV)</small>
            </a>
            <a href="{{ route('wallet.reports.extra-charges') }}" class="report-card">
                <i class="fa-solid fa-receipt"></i>
                <strong>Cargos extras</strong>
                <small>Seguros y servicios adicionales (CSV)</small>
            </a>
        </div>
    </section>

    {{-- ══════════ AVISOS ══════════ --}}
    <section class="wallet-section" id="avisos">
        <h2 class="section-title">Avisos</h2>
        <p class="muted">Notificaciones y avisos de tu cuenta.</p>

        <div class="avisos-list">
            <div class="aviso-item aviso-info">
                <i class="fa-solid fa-circle-info"></i>
                <div>
                    <strong>Bienvenido a tu cartera</strong>
                    <p>Recarga saldo para crear tus envíos. Sin suscripciones.</p>
                </div>
            </div>
            <div class="aviso-item aviso-warn">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div>
                    <strong>Depósitos STP</strong>
                    <p>En quincena los depósitos SPEI pueden tardar más de lo habitual.</p>
                </div>
            </div>
        </div>
    </section>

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

    {{-- ══════════ VENTANA "AGREGAR CRÉDITOS" ══════════ --}}
    <div class="credits-overlay" id="creditsOverlay" aria-hidden="true">
        <aside class="credits-drawer" role="dialog" aria-modal="true" aria-labelledby="creditsTitle">

            <div class="cm-head">
                <h2 id="creditsTitle">Agregar créditos</h2>
                <button type="button" class="cm-close" onclick="closeCredits()" aria-label="Cerrar">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="cm-body">

                {{-- Selección de método --}}
                <section id="panelMethods" class="cm-panel active">
                    <p class="cm-lead">Elige un método de pago para cargar tus créditos o programar la recarga automática, y gestionar tus tarjetas guardadas.</p>

                    <div class="methods-grid">
                        <button type="button" class="method-item" onclick="openPanel('spei')">
                            <span class="method-box"><span class="method-logo spei-logo">SPEI<small>STP</small></span></span>
                            <span class="method-name">Transferencia</span>
                        </button>

                        <button type="button" class="method-item" onclick="openPanel('paypal')">
                            <span class="method-box"><span class="method-logo paypal-logo">Pay<span>Pal</span></span></span>
                            <span class="method-name">PayPal</span>
                        </button>

                        <button type="button" class="method-item" onclick="openPanel('oxxo')">
                            <span class="method-box"><span class="method-logo oxxo-logo"><b>OXXO</b> PAY</span></span>
                            <span class="method-name">OXXO Pay</span>
                        </button>

                        <button type="button" class="method-item" onclick="openPanel('mercadopago')">
                            <span class="method-box"><span class="method-logo mp-logo"><i class="fa-solid fa-handshake"></i> mercado pago</span></span>
                            <span class="method-name">Mercado Pago</span>
                        </button>

                        <button type="button" class="method-item" onclick="openPanel('tarjeta')">
                            <span class="method-box"><span class="method-logo card-logo"><i class="fa-regular fa-credit-card"></i></span></span>
                            <span class="method-name">Tarjetas</span>
                        </button>

                        <button type="button" class="method-item" onclick="openPanel('codi')">
                            <span class="method-box"><span class="method-logo codi-logo"><i class="fa-solid fa-qrcode"></i> CoDi</span></span>
                            <span class="method-name">CoDi</span>
                        </button>
                    </div>

                    <div class="methods-extra">
                        <div class="extra-card">
                            <div class="extra-title"><i class="fa-solid fa-bolt"></i> Recarga automática</div>
                            <p class="muted">Activa la recarga automática para mantener créditos disponibles.</p>
                            <button type="button" class="extra-link" disabled>Programar recarga</button>
                        </div>
                        <div class="extra-card">
                            <div class="extra-title"><i class="fa-regular fa-credit-card"></i> Cartera</div>
                            <p class="muted">Tarjetas guardadas (0). Adminístralas cuando lo necesites.</p>
                            <button type="button" class="extra-link" disabled>Gestionar tarjetas</button>
                        </div>
                    </div>
                </section>

                {{-- ── SPEI / STP ── --}}
                <section id="panelSpei" class="cm-panel">
                    <div class="spei-warning">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <div>
                            <strong>Tus depósitos STP pueden tardar más de lo habitual</strong>
                            <p>En quincena y catorcena, se recibe mayor volumen de transferencias. Esto no afecta tu operación: tu saldo se reflejará, aunque puede tomar más tiempo del usual.</p>
                        </div>
                    </div>

                    <p class="cm-text">Esta opción no genera ninguna comisión. Los créditos se verán reflejados en un lapso de aproximadamente una hora.</p>

                    <div class="spei-info">Para generar la transferencia se te solicitarán los siguientes datos</div>

                    <div class="spei-card">
                        <div class="spei-row">
                            <span>Banco:</span>
                            <strong>STP</strong>
                        </div>
                        <div class="spei-row">
                            <span>No. de cuenta:</span>
                            <strong class="mono">{{ $wallet->stp_account_number ?: 'Por asignar' }}</strong>
                            @if ($wallet->stp_account_number)
                                <button type="button" class="copy-icon" onclick="copyValue(this)" data-copy="{{ $wallet->stp_account_number }}" aria-label="Copiar número de cuenta"><i class="fa-regular fa-copy"></i></button>
                            @endif
                        </div>
                        <div class="spei-row">
                            <span>CLABE:</span>
                            <strong class="mono">{{ $wallet->stp_clabe ?: 'Por asignar' }}</strong>
                            @if ($wallet->stp_clabe)
                                <button type="button" class="copy-icon" onclick="copyValue(this)" data-copy="{{ $wallet->stp_clabe }}" aria-label="Copiar CLABE"><i class="fa-regular fa-copy"></i></button>
                            @endif
                        </div>
                        <div class="spei-row">
                            <span>Beneficiario:</span>
                            <strong>{{ $beneficiary }}</strong>
                            <button type="button" class="copy-icon" onclick="copyValue(this)" data-copy="{{ $beneficiary }}" aria-label="Copiar beneficiario"><i class="fa-regular fa-copy"></i></button>
                        </div>
                        <div class="spei-row">
                            <span>RFC:</span>
                            <strong class="mono">{{ $beneficiaryRfc }}</strong>
                            <button type="button" class="copy-icon" onclick="copyValue(this)" data-copy="{{ $beneficiaryRfc }}" aria-label="Copiar RFC"><i class="fa-regular fa-copy"></i></button>
                        </div>
                    </div>

                    <p class="cm-hint">Transfiere por SPEI a esta CLABE. Tu saldo se acredita automáticamente cuando STP confirma el depósito.</p>

                    <div class="cm-footer">
                        <button type="button" class="btn-back-panel" onclick="showMethods()"><i class="fa-solid fa-arrow-left"></i> Regresar</button>
                    </div>
                </section>

                {{-- ── PayPal ── --}}
                <section id="panelPaypal" class="cm-panel">
                    <div class="cm-title-sub">PayPal</div>
                    <p class="cm-text">PayPal cobra un {{ number_format($fees['paypal'], 2) }}% + ${{ number_format($fees['paypal_fixed'], 2) }} por su servicio en cada transacción.</p>

                    <form id="formPaypal" onsubmit="submitRecharge(event, 'paypal')" class="cm-box">
                        <label for="paypal_amount">Cantidad a depositar</label>
                        <div class="money-input">
                            <span>$</span>
                            <input type="number" step="0.01" min="{{ $fees['low_min'] }}" max="{{ $maxRecharge }}" id="paypal_amount" name="amount" value="0" required oninput="updateQuote('paypal')">
                        </div>
                        <small class="cm-hint">El depósito mínimo es de ${{ number_format($fees['low_min'], 0) }} MXN.</small>

                        <div class="quote-line"><span>Comisión PayPal</span><b id="paypal_fee">$0.00</b></div>
                        <div class="quote-line total"><span>Créditos a agregar</span><b id="paypal_credits">$0.00</b></div>

                        <button type="submit" class="btn-paypal"><span class="paypal-logo">Pay<span>Pal</span></span></button>
                        <button type="submit" class="btn-card-dark"><i class="fa-regular fa-credit-card"></i> Tarjeta de débito o crédito</button>
                        <div class="powered">Desarrollado por <span class="paypal-logo">Pay<span>Pal</span></span></div>
                        <div class="cm-error" data-error></div>
                    </form>

                    <div class="cm-footer">
                        <button type="button" class="btn-back-panel" onclick="showMethods()"><i class="fa-solid fa-arrow-left"></i> Regresar</button>
                    </div>
                </section>

                {{-- ── OXXO Pay ── --}}
                <section id="panelOxxo" class="cm-panel">
                    <div class="cm-title-sub">OXXO Pay</div>
                    <p class="cm-text">Se generará una referencia para que puedas pagar en tiendas OXXO.</p>

                    <div class="method-info-box">
                        <span class="oxxo-badge"><b>OXXO</b> PAY</span>
                        <p>Paga con efectivo o tarjetas bancarias Visa o Mastercard. No se aceptan tarjetas AMEX ni vales de despensa.</p>
                    </div>

                    <div id="oxxoFormWrap">
                        <p class="cm-text">Ingresa el monto que deseas depositar y revisa el resumen de tu referencia.</p>

                        <form id="formOxxo" onsubmit="submitRecharge(event, 'oxxo')" class="cm-box">
                            <label for="oxxo_amount">Cantidad a depositar</label>
                            <div class="money-input">
                                <span>$</span>
                                <input type="number" step="0.01" min="{{ $minRecharge }}" max="{{ $maxRecharge }}" id="oxxo_amount" name="amount" value="1000" required oninput="updateQuote('oxxo')">
                                <em>MXN</em>
                            </div>

                            <div class="summary-box">
                                <div class="summary-title">Resumen de la referencia de pago</div>
                                <div class="quote-line"><span>Depósito</span><b id="oxxo_deposit">$1,000.00 MXN</b></div>
                                <div class="quote-line"><span>Costo por transacción OXXO del {{ number_format($fees['oxxo'], 2) }}%</span><b id="oxxo_fee">-$45.20 MXN</b></div>
                                <div class="quote-line total"><span>Créditos a agregar:</span><b id="oxxo_credits">$954.80 MXN</b></div>
                            </div>

                            <p class="cm-hint">OXXO aplica un cargo del {{ number_format($fees['oxxo'], 2) }}% por transacción, más un cobro adicional que se paga en caja.</p>

                            <button type="submit" class="btn-purple">Crear referencia de pago</button>
                            <div class="cm-error" data-error></div>
                        </form>
                    </div>

                    <div id="oxxoResult" class="oxxo-result" hidden>
                        <div class="oxxo-result-title">Tu referencia de pago OXXO</div>
                        <div class="oxxo-ref mono" id="oxxo_ref">—</div>
                        <button type="button" class="btn-purple" onclick="copyValue(this)" data-copy="" id="oxxoCopyBtn">Copiar referencia</button>
                        <div class="summary-box">
                            <div class="quote-line"><span>Depósito</span><b id="oxxo_res_deposit">—</b></div>
                            <div class="quote-line"><span>Comisión OXXO</span><b id="oxxo_res_fee">—</b></div>
                            <div class="quote-line total"><span>Créditos a agregar</span><b id="oxxo_res_credits">—</b></div>
                        </div>
                        <p class="cm-hint">Paga en cualquier tienda OXXO con esta referencia. Tu saldo se acredita al confirmarse el pago.</p>
                        <a id="oxxoVoucherLink" href="#" target="_blank" rel="noopener" class="btn-purple" style="text-decoration:none;text-align:center;display:none;">Abrir cupón OXXO</a>
                        <a id="oxxoShowLink" href="#" class="btn-purple" style="text-decoration:none;display:block;text-align:center;">Ver estado de la orden</a>
                    </div>

                    <div class="cm-footer">
                        <button type="button" class="btn-back-panel" onclick="showMethods()"><i class="fa-solid fa-arrow-left"></i> Regresar</button>
                    </div>
                </section>

                {{-- ── Mercado Pago ── --}}
                <section id="panelMercadopago" class="cm-panel">
                    <div class="cm-title-sub">Mercado Pago</div>

                    <div class="method-info-box">
                        <span class="mp-badge"><i class="fa-solid fa-handshake"></i> mercado pago</span>
                        <p>Completa el pago con Mercado Pago. Al confirmarse, los créditos se verán reflejados en tu cuenta.</p>
                    </div>

                    <form id="formMercadopago" onsubmit="submitRecharge(event, 'mercadopago')" class="cm-box">
                        <label for="mp_amount">Cantidad a depositar</label>
                        <div class="money-input">
                            <span>$</span>
                            <input type="number" step="0.01" min="{{ $fees['low_min'] }}" max="{{ $maxRecharge }}" id="mp_amount" name="amount" value="0" required oninput="updateQuote('mercadopago')">
                            <em>MXN</em>
                        </div>
                        <small class="cm-hint">El depósito mínimo es de ${{ number_format($fees['low_min'], 0) }} MXN.</small>

                        <div class="summary-box">
                            <div class="summary-title">Resumen de la transacción</div>
                            <div class="quote-line"><span>Depósito</span><b id="mp_deposit">$0.00</b></div>
                            <div class="quote-line"><span>Costo por transacción Mercado Pago ({{ number_format($fees['mercadopago'], 2) }}%)</span><b id="mp_fee">-$0.00</b></div>
                            <div class="quote-line total"><span>Créditos a agregar</span><b id="mp_credits">$0.00</b></div>
                        </div>

                        <button type="submit" class="btn-mp">Pagar con Mercado Pago</button>
                        <div class="cm-error" data-error></div>
                    </form>

                    <div class="cm-footer">
                        <button type="button" class="btn-back-panel" onclick="showMethods()"><i class="fa-solid fa-arrow-left"></i> Regresar</button>
                    </div>
                </section>

                {{-- ── Tarjetas ── --}}
                <section id="panelTarjeta" class="cm-panel">
                    <div class="cm-title-sub">Tarjetas</div>
                    <p class="cm-text">Agrega créditos con una tarjeta guardada o con una nueva. Mercado Pago cobra un {{ number_format($fees['tarjeta'], 2) }}% por su servicio en cada transacción.</p>

                    <form id="formTarjeta" class="cm-box">
                        <label for="card_amount">Cuánto vas a agregar</label>
                        <div class="money-input">
                            <span>$</span>
                            <input type="number" step="0.01" min="{{ $fees['low_min'] }}" max="{{ $maxRecharge }}" id="card_amount" name="amount" value="1000" required oninput="updateQuote('tarjeta')">
                            <em>MXN</em>
                        </div>
                        <small class="cm-hint">El monto mínimo es de ${{ number_format($fees['low_min'], 2) }} MXN · El cobro lo procesa Mercado Pago de forma segura.</small>

                        <label for="card_number">Número de tarjeta</label>
                        @if ($mpPublicKey !== '')
                            <div id="card_number" class="mp-field"></div>
                        @else
                            <div class="money-input">
                                <input type="text" id="card_number" name="card_number" inputmode="numeric" autocomplete="cc-number" placeholder="•••• •••• •••• ••••">
                                <i class="fa-regular fa-credit-card"></i>
                            </div>
                        @endif

                        <div class="cm-grid-2">
                            <div>
                                <label for="card_exp">Fecha de expiración</label>
                                @if ($mpPublicKey !== '')
                                    <div id="card_exp" class="mp-field"></div>
                                @else
                                    <input type="text" id="card_exp" name="card_exp" placeholder="MM/AA" maxlength="5" autocomplete="cc-exp">
                                @endif
                            </div>
                            <div>
                                <label for="card_cvv">Código de seguridad</label>
                                @if ($mpPublicKey !== '')
                                    <div id="card_cvv" class="mp-field"></div>
                                @else
                                    <input type="text" id="card_cvv" name="card_cvv" placeholder="CVV" maxlength="4" autocomplete="cc-csc">
                                @endif
                            </div>
                        </div>

                        <label for="card_name">Titular de la tarjeta</label>
                        <input type="text" id="card_name" name="card_name" placeholder="Como aparece en la tarjeta" autocomplete="cc-name" required>

                        @if ($mpPublicKey !== '')
                            <div class="cm-grid-2">
                                <div>
                                    <label for="card_id_type">Tipo de documento</label>
                                    <select id="card_id_type" name="identification_type"></select>
                                </div>
                                <div>
                                    <label for="card_id_number">Número de documento</label>
                                    <input type="text" id="card_id_number" name="identification_number" placeholder="RFC / CURP" autocomplete="off" required>
                                </div>
                            </div>

                            <label for="card_issuer">Banco emisor</label>
                            <select id="card_issuer" name="issuer_id"></select>

                            <label for="card_installments">Meses sin intereses</label>
                            <select id="card_installments" name="installments"></select>

                            <input type="hidden" id="card_email" value="{{ $userEmail }}">
                        @else
                            <div class="cm-hint" style="margin-top:12px;">
                                Tarjetas en modo pruebas sin credenciales de Mercado Pago: la orden quedará pendiente y podrás simularla.
                            </div>
                        @endif

                        <div class="summary-box">
                            <div class="quote-line"><span>Depósito:</span><b id="card_deposit">$0.00</b></div>
                            <div class="quote-line"><span>Costo por transacción:</span><b id="card_fee">-$0.00</b></div>
                            <div class="quote-line total"><span>Créditos a agregar:</span><b id="card_credits">$0.00</b></div>
                        </div>

                        <label class="terms-row"><input type="checkbox" required> Al pagar aceptas los <a href="#">Términos y Condiciones</a>.</label>

                        <button type="submit" class="btn-purple">Pagar con tarjeta</button>
                        <div class="cm-error" data-error></div>
                    </form>

                    <div class="cm-footer">
                        <button type="button" class="btn-back-panel" onclick="showMethods()"><i class="fa-solid fa-arrow-left"></i> Regresar</button>
                    </div>
                </section>

                {{-- ── CoDi ── --}}
                <section id="panelCodi" class="cm-panel">
                    <div class="cm-title-sub">CoDi (STP)</div>
                    <p class="cm-text">Paga con CoDi desde tu app bancaria. No genera comisión.</p>

                    <form id="formCodi" onsubmit="submitRecharge(event, 'codi')" class="cm-box">
                        <label for="codi_amount">Cantidad a depositar</label>
                        <div class="money-input">
                            <span>$</span>
                            <input type="number" step="0.01" min="{{ $minRecharge }}" max="{{ $maxRecharge }}" id="codi_amount" name="amount" value="1000" required>
                            <em>MXN</em>
                        </div>
                        <small class="cm-hint">Mínimo ${{ number_format($minRecharge, 2) }} MXN.</small>
                        <button type="submit" class="btn-purple">Generar orden CoDi</button>
                        <div class="cm-error" data-error></div>
                    </form>

                    <div class="cm-footer">
                        <button type="button" class="btn-back-panel" onclick="showMethods()"><i class="fa-solid fa-arrow-left"></i> Regresar</button>
                    </div>
                </section>

            </div>
        </aside>
    </div>

    <div id="toast" class="toast">Copiado</div>

@endsection

@push('styles')
    <style>
        .wallet-page { max-width: 1200px; }
        .wallet-hero { display: flex; justify-content: space-between; align-items: center; gap: 24px; flex-wrap: wrap; background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%); color: #fff; border-radius: 24px; padding: 30px 32px; margin-bottom: 20px; box-shadow: 0 18px 40px rgba(30, 58, 138, .25); }
        .wallet-hero-text { flex: 1; min-width: 240px; }
        .wallet-hero-text .section-kicker { color: #93c5fd; }
        .wallet-hero-text .page-title { color: #fff; }
        .wallet-hero-text .muted { color: #cbd5e1; }
        .wallet-hero-balance { display: flex; flex-direction: column; align-items: flex-end; gap: 10px; }
        .hero-label { font-size: 12px; text-transform: uppercase; letter-spacing: 1.5px; color: #93c5fd; font-weight: 700; }
        .hero-amount { font-size: 34px; font-weight: 900; color: #fff; }
        .hero-amount small { font-size: 13px; font-weight: 600; color: #93c5fd; }
        .hero-btn { background: #fff; color: #1e3a8a; }
        .hero-btn:hover { background: #eff6ff; }
        .wallet-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 10px; padding: 6px; background: #f1f5f9; border-radius: 14px; }
        .wallet-tab { padding: 9px 16px; border-radius: 10px; font-size: 13px; font-weight: 700; color: #475569; text-decoration: none; transition: background .15s, color .15s; }
        .wallet-tab:hover { background: #fff; color: #1e3a8a; }
        .wallet-tab.active { background: #fff; color: #1e3a8a; box-shadow: 0 2px 6px rgba(30, 58, 138, .12); }
        .cards-grid-single { grid-template-columns: 1fr; max-width: 480px; }
        .head-row { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 18px; gap: 12px; flex-wrap: wrap; }
        .section-kicker { color: #7c3aed; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; }
        .page-title { font-size: 42px; font-weight: 900; color: #1e1b4b; margin: 6px 0 0; }
        .flash-ok { background: #f5f3ff; border: 1px solid #ddd6fe; color: #2f6b12; border-radius: 14px; padding: 12px 18px; margin-bottom: 18px; font-weight: 600; }
        .alert-error { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; }
        .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
        .btn-light { background: #fff; border: 1px solid #e2e8f0; color: #1e1b4b; padding: 10px 16px; border-radius: 12px; font-weight: 700; cursor: pointer; font: inherit; font-weight: 700; }
        .cards-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 22px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 22px; }
        .card h3 { margin: 0 0 10px; color: #1e1b4b; }
        .balance-card { background: linear-gradient(135deg, #0f1f4b, #1d4ed8); color: #fff; border: none; }
        .balance-card h3 { color: #cbd5f5; }
        .big { font-size: 26px; font-weight: 800; color: #1e1b4b; margin: 4px 0; }
        .balance { color: #fff; font-size: 40px; }
        .balance small { font-size: 14px; font-weight: 600; color: #cbd5f5; }
        .balance-card .muted { color: #cbd5f5; }
        .muted { color: #64748b; font-size: 14px; margin: 4px 0; }
        .pad { padding: 18px; }
        .section-title { font-size: 20px; color: #1e1b4b; margin: 26px 0 12px; }
        .btn-primary { display: inline-block; background: #1e1b4b; color: #fff; border: none; padding: 12px 20px; border-radius: 12px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 10px; overflow-x: auto; }
        .wallet-table { width: 100%; border-collapse: collapse; }
        .wallet-table th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding: 12px; }
        .wallet-table td { padding: 12px; border-top: 1px solid #eef2ff; font-size: 14px; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
        .amount-in { color: #059669; font-weight: 700; }
        .amount-out { color: #b91c1c; font-weight: 700; }
        .pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f5f3ff; color: #6d28d9; }
        .pill.credit, .pill.paid { background: #ecfdf5; color: #059669; }
        .pill.debit, .pill.cancelled, .pill.failed { background: #fff1f2; color: #9f1239; }
        .pill.pending { background: #eff6ff; color: #2563eb; }

        /* ── Ventana "Agregar créditos" (panel lateral compacto) ── */
        .credits-overlay {
            position: fixed; inset: 0; z-index: 90;
            background: rgba(15, 23, 42, .45);
            display: flex; justify-content: flex-end;
            opacity: 0; visibility: hidden; transition: opacity .18s ease, visibility .18s ease;
        }
        .credits-overlay.show { opacity: 1; visibility: visible; }
        .credits-drawer {
            width: min(430px, 100vw); height: 100%; background: #fff;
            box-shadow: -12px 0 40px rgba(15, 23, 42, .18);
            display: flex; flex-direction: column;
            transform: translateX(24px); transition: transform .2s ease;
        }
        .credits-overlay.show .credits-drawer { transform: translateX(0); }
        .cm-head { display: flex; align-items: center; justify-content: space-between; padding: 20px 22px 12px; }
        .cm-head h2 { margin: 0; font-size: 19px; font-weight: 800; color: #0f172a; }
        .cm-close { background: transparent; border: none; font-size: 20px; color: #64748b; cursor: pointer; padding: 6px; border-radius: 8px; }
        .cm-close:hover { background: #f1f5f9; color: #0f172a; }
        .cm-body { flex: 1; overflow-y: auto; padding: 6px 22px 26px; }
        .cm-panel { display: none; }
        .cm-panel.active { display: block; }
        .cm-lead { margin: 0 0 16px; color: #64748b; font-size: 13.5px; line-height: 1.55; }
        .cm-text { margin: 0 0 12px; color: #475569; font-size: 13.5px; line-height: 1.55; }
        .cm-title-sub { font-size: 17px; font-weight: 800; color: #0f172a; margin: 2px 0 12px; }
        .cm-hint { display: block; color: #64748b; font-size: 12px; line-height: 1.5; margin: 6px 0 0; }
        .cm-error { color: #b91c1c; font-size: 12.5px; font-weight: 600; margin-top: 10px; }
        .cm-error:empty { display: none; }
        .cm-box { background: #fff; border: 1px solid #e6e9f2; border-radius: 14px; padding: 16px; margin-bottom: 14px; }
        .cm-box label { display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin: 12px 0 6px; }
        .cm-box label:first-child { margin-top: 0; }
        .cm-box input[type="text"], .cm-box input[type="number"], .cm-box input[type="email"], .cm-box select {
            width: 100%; height: 42px; border-radius: 10px; border: 1px solid #dfe3ee;
            padding: 0 12px; background: #fff; color: #0f172a; font-size: 13.5px; font-family: inherit;
        }
        .mp-field {
            width: 100%; height: 42px; border-radius: 10px; border: 1px solid #dfe3ee;
            padding: 0 8px; background: #fff; display: flex; align-items: center; overflow: hidden;
        }
        .cm-box input::placeholder { color: #94a3b8; }
        .money-input { display: flex; align-items: center; height: 42px; border: 1px solid #dfe3ee; border-radius: 10px; padding: 0 12px; background: #fff; gap: 6px; }
        .money-input input { border: none !important; height: 100% !important; padding: 0 !important; box-shadow: none !important; background: transparent !important; }
        .money-input span { color: #64748b; font-size: 14px; }
        .money-input em { font-style: normal; color: #94a3b8; font-size: 12px; font-weight: 700; }
        .money-input i { color: #94a3b8; }
        .cm-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .summary-box { background: #f8fafc; border: 1px solid #eef0f6; border-radius: 12px; padding: 14px; margin-top: 14px; }
        .summary-title { font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 8px; }
        .quote-line { display: flex; justify-content: space-between; gap: 10px; font-size: 12.5px; color: #475569; padding: 5px 0; }
        .quote-line b { color: #0f172a; white-space: nowrap; }
        .quote-line.total { color: #5b21b6; font-weight: 800; border-top: 1px solid #e6e9f2; margin-top: 8px; padding-top: 10px; }
        .quote-line.total b { color: #5b21b6; }
        .cm-footer { display: flex; justify-content: flex-end; margin-top: 18px; }
        .btn-back-panel { background: #fff; border: 1px solid #e2e8f0; color: #334155; border-radius: 10px; padding: 9px 14px; font-weight: 700; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; }
        .btn-back-panel:hover { background: #f8fafc; }
        .btn-purple { display: block; width: 100%; margin-top: 14px; background: #5b34ea; color: #fff; border: none; border-radius: 10px; padding: 12px 14px; font-weight: 700; font-size: 13.5px; cursor: pointer; }
        .btn-purple:hover { background: #4b28d6; }
        .btn-paypal { display: flex; align-items: center; justify-content: center; width: 100%; margin-top: 16px; height: 44px; background: #ffc439; border: none; border-radius: 22px; cursor: pointer; }
        .btn-card-dark { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; margin-top: 10px; height: 42px; background: #1f1f1f; color: #fff; border: none; border-radius: 6px; font-weight: 700; font-size: 13px; cursor: pointer; }
        .btn-mp { display: block; width: 100%; margin-top: 14px; background: #009ee3; color: #fff; border: none; border-radius: 10px; padding: 12px 14px; font-weight: 700; font-size: 13.5px; cursor: pointer; }
        .powered { text-align: center; font-size: 11px; color: #64748b; font-style: italic; margin-top: 10px; }
        .powered .paypal-logo { font-size: 14px; }
        .switch-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: 14px; }
        .switch-row strong { display: block; font-size: 13px; color: #0f172a; }
        .switch-row small { color: #64748b; font-size: 11.5px; }
        .switch { position: relative; display: inline-block; width: 40px; height: 22px; margin: 0; flex-shrink: 0; }
        .switch input { position: absolute; opacity: 0; width: 0; height: 0; }
        .switch span { position: absolute; inset: 0; background: #cbd5e1; border-radius: 999px; transition: background .15s; cursor: pointer; }
        .switch span::before { content: ""; position: absolute; width: 16px; height: 16px; left: 3px; top: 3px; background: #fff; border-radius: 50%; transition: transform .15s; box-shadow: 0 1px 2px rgba(0,0,0,.2); }
        .switch input:checked + span { background: #5b34ea; }
        .switch input:checked + span::before { transform: translateX(18px); }
        .terms-row { display: flex; align-items: center; gap: 8px; font-size: 11.5px; color: #475569; font-weight: 500; margin-top: 12px; }
        .terms-row a { color: #5b34ea; font-weight: 700; text-decoration: none; }
        .terms-row input { width: auto !important; height: auto !important; accent-color: #5b34ea; }

        .methods-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px 10px; margin-bottom: 16px; }
        .method-item { background: transparent; border: none; padding: 0; cursor: pointer; font: inherit; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 7px; }
        .method-box { width: 100%; height: 74px; border: 1px solid #e2e6f0; border-radius: 10px; background: #fff; display: flex; align-items: center; justify-content: center; transition: border-color .15s ease, box-shadow .15s ease; }
        .method-item:hover .method-box { border-color: #a5b4fc; box-shadow: 0 0 0 2px rgba(79, 70, 229, .12); }
        .method-name { font-size: 12.5px; color: #334155; font-weight: 500; }
        .method-logo { display: inline-flex; align-items: center; justify-content: center; gap: 4px; font-weight: 800; letter-spacing: -.3px; white-space: nowrap; }
        .spei-logo { color: #2563eb; font-size: 20px; font-style: italic; }
        .spei-logo small { color: #f97316; font-size: 11px; font-style: normal; align-self: flex-end; margin-bottom: 3px; }
        .codi-logo { color: #0f766e; font-size: 15px; }
        .codi-logo i { font-size: 18px; }
        .paypal-logo { color: #1565c0; font-size: 17px; font-style: italic; }
        .paypal-logo span { color: #0b3d91; }
        .oxxo-logo { font-size: 12px; color: #e11d48; }
        .oxxo-logo b { background: #e11d48; color: #fff; padding: 2px 5px; border-radius: 3px; font-size: 10px; }
        .mp-logo { color: #0b5fa5; font-size: 12px; }
        .mp-logo i { color: #111827; font-size: 16px; }
        .card-logo { color: #334155; font-size: 22px; }
        .methods-extra { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 8px; }
        .extra-card { background: #fff; border: 1px solid #e6e9f2; border-radius: 12px; padding: 12px; text-align: center; }
        .extra-title { display: inline-flex; align-items: center; gap: 6px; font-weight: 700; color: #0f172a; font-size: 12.5px; }
        .extra-card .muted { margin: 6px 0 8px; font-size: 11.5px; line-height: 1.45; }
        .extra-link { background: transparent; border: none; color: #5b34ea; font-weight: 700; font-size: 11.5px; cursor: pointer; }
        .extra-link:disabled { opacity: .7; cursor: not-allowed; }

        .spei-warning { display: flex; gap: 10px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 12px 14px; margin-bottom: 12px; color: #78350f; }
        .spei-warning i { color: #b45309; font-size: 16px; margin-top: 2px; }
        .spei-warning strong { display: block; font-size: 13px; margin-bottom: 4px; }
        .spei-warning p { margin: 0; font-size: 12px; line-height: 1.5; }
        .spei-info { background: #eff6ff; border-radius: 10px; padding: 12px 14px; color: #1d4ed8; font-size: 12.5px; margin-bottom: 12px; }
        .spei-card { background: #fff; border: 1px solid #e6e9f2; border-radius: 12px; padding: 6px 14px; }
        .spei-row { display: flex; align-items: center; gap: 10px; padding: 12px 0; border-top: 1px solid #f1f5f9; }
        .spei-row:first-child { border-top: none; }
        .spei-row span { width: 92px; flex-shrink: 0; color: #64748b; font-size: 12px; }
        .spei-row strong { font-size: 13px; color: #0f172a; word-break: break-all; }
        .spei-row .mono { font-size: 12.5px; }
        .copy-icon { margin-left: auto; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; width: 30px; height: 30px; color: #475569; cursor: pointer; flex-shrink: 0; }
        .copy-icon:hover { background: #eef2ff; color: #1e1b4b; }
        .spei-row strong + .copy-icon { margin-left: auto; }
        .method-info-box { display: flex; gap: 12px; align-items: center; background: #f8f9fc; border: 1px solid #eef0f6; border-radius: 12px; padding: 12px; margin-bottom: 12px; }
        .method-info-box p { margin: 0; font-size: 12px; color: #475569; line-height: 1.5; }
        .oxxo-badge { background: #fff; border: 1px solid #e6e9f2; border-radius: 8px; padding: 12px 14px; font-size: 12px; color: #e11d48; font-weight: 800; white-space: nowrap; }
        .oxxo-badge b { background: #e11d48; color: #fff; padding: 2px 5px; border-radius: 3px; font-size: 10px; }
        .mp-badge { background: #fff; border: 1px solid #e6e9f2; border-radius: 8px; padding: 10px 12px; font-size: 11px; color: #0b5fa5; font-weight: 800; white-space: nowrap; display: inline-flex; align-items: center; gap: 4px; }
        .oxxo-result { background: #fff; border: 1px solid #e6e9f2; border-radius: 14px; padding: 16px; margin-bottom: 14px; }
        .oxxo-result-title { font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 8px; }
        .oxxo-ref { font-size: 22px; font-weight: 800; text-align: center; letter-spacing: 1px; color: #0f172a; padding: 12px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px; margin-bottom: 12px; word-break: break-all; }

        .wallet-section { margin-top: 28px; }
        .integrations-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 14px; margin-top: 14px; }
        .integration-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 12px; }
        .integration-head { display: flex; align-items: center; gap: 12px; }
        .integration-logo { width: 42px; height: 42px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .integration-head strong { display: block; font-size: 14px; color: #0f172a; }
        .integration-head small { color: #64748b; font-size: 11.5px; line-height: 1.4; }
        .integration-status { margin-top: -4px; }
        .integration-connect { width: 100%; }
        .reports-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 12px; margin-top: 14px; }
        .report-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; text-align: left; cursor: pointer; display: flex; flex-direction: column; gap: 6px; font: inherit; }
        .report-card i { font-size: 22px; color: #2563eb; }
        .report-card strong { font-size: 14px; color: #0f172a; }
        .report-card small { color: #64748b; font-size: 12px; }
        .report-card:hover { border-color: #bfdbfe; box-shadow: 0 4px 14px rgba(37, 99, 235, .12); }
        .avisos-list { display: flex; flex-direction: column; gap: 10px; margin-top: 14px; }
        .aviso-item { display: flex; gap: 12px; padding: 14px; border-radius: 12px; border: 1px solid #e2e8f0; background: #fff; }
        .aviso-item i { font-size: 18px; margin-top: 2px; }
        .aviso-item strong { display: block; font-size: 13.5px; color: #0f172a; margin-bottom: 4px; }
        .aviso-item p { margin: 0; font-size: 12.5px; color: #475569; line-height: 1.5; }
        .aviso-info i { color: #2563eb; }
        .aviso-warn i { color: #d97706; }
        .toast { position: fixed; bottom: 24px; right: 24px; z-index: 120; background: #1e1b4b; color: #fff; padding: 10px 16px; border-radius: 10px; opacity: 0; transition: opacity .2s; pointer-events: none; }
        .toast.show { opacity: 1; }

        @media (max-width: 900px) { .cards-grid { grid-template-columns: 1fr; } .page-title { font-size: 32px; } }
        @media (max-width: 480px) { .cm-body { padding: 6px 16px 22px; } .cm-head { padding: 16px 16px 10px; } .methods-grid { gap: 10px 8px; } }
    </style>
@endpush

@push('scripts')
    @if ($mpPublicKey !== '')
        <script src="https://sdk.mercadopago.com/js/v2"></script>
    @endif
    <script>
        'use strict';

        const RECHARGE_FEES = @json($fees);
        const RECHARGE_URL = @json(route('wallet.recharges.store', [], false));

        function openCredits() {
            const overlay = document.getElementById('creditsOverlay');
            overlay.classList.add('show');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            showMethods();
        }

        function closeCredits() {
            const overlay = document.getElementById('creditsOverlay');
            overlay.classList.remove('show');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (window.location.hash === '#recargar') {
                history.replaceState(null, '', window.location.pathname + window.location.search);
            }
        }

        function showMethods() {
            document.querySelectorAll('.cm-panel').forEach(function (p) { p.classList.remove('active'); });
            document.querySelectorAll('[data-error]').forEach(function (e) { e.textContent = ''; });
            document.getElementById('panelMethods').classList.add('active');
        }

        function openPanel(method) {
            const names = {
                spei: 'panelSpei',
                paypal: 'panelPaypal',
                oxxo: 'panelOxxo',
                mercadopago: 'panelMercadopago',
                tarjeta: 'panelTarjeta',
                codi: 'panelCodi',
            };
            const target = names[method];
            if (!target) return;

            document.querySelectorAll('.cm-panel').forEach(function (p) { p.classList.remove('active'); });
            document.querySelectorAll('[data-error]').forEach(function (e) { e.textContent = ''; });
            document.getElementById(target).classList.add('active');

            if (method === 'oxxo') {
                const formWrap = document.getElementById('oxxoFormWrap');
                const result = document.getElementById('oxxoResult');
                if (formWrap && result && !result.hidden) {
                    // Si ya hay una referencia generada, mostrar la forma para crear otra.
                    result.hidden = true;
                    formWrap.hidden = false;
                }
                updateQuote('oxxo');
            }
            if (method === 'paypal') updateQuote('paypal');
            if (method === 'mercadopago') updateQuote('mercadopago');
            if (method === 'tarjeta') updateQuote('tarjeta');
        }

        function formatMoney(n) {
            return '$' + (Number(n) || 0).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function calcQuote(method, deposit) {
            const base = Number(deposit) || 0;
            let rate = 0, fixed = 0;
            if (method === 'oxxo') rate = RECHARGE_FEES.oxxo;
            if (method === 'mercadopago') rate = RECHARGE_FEES.mercadopago;
            if (method === 'tarjeta') rate = RECHARGE_FEES.tarjeta;
            if (method === 'paypal') { rate = RECHARGE_FEES.paypal; fixed = RECHARGE_FEES.paypal_fixed; }
            const fee = Math.min(base, Math.round((base * rate / 100 + fixed) * 100) / 100);
            return { deposit: base, fee: fee, credits: Math.max(0, Math.round((base - fee) * 100) / 100) };
        }

        function updateQuote(method) {
            const input = document.getElementById(({ paypal: 'paypal_amount', oxxo: 'oxxo_amount', mercadopago: 'mp_amount', tarjeta: 'card_amount' })[method]);
            if (!input) return;
            const q = calcQuote(method, input.value);

            const set = function (id, value) {
                const el = document.getElementById(id);
                if (el) el.textContent = value;
            };

            if (method === 'paypal') {
                set('paypal_fee', '-' + formatMoney(q.fee));
                set('paypal_credits', formatMoney(q.credits));
            }
            if (method === 'oxxo') {
                set('oxxo_deposit', formatMoney(q.deposit) + ' MXN');
                set('oxxo_fee', '-' + formatMoney(q.fee) + ' MXN');
                set('oxxo_credits', formatMoney(q.credits) + ' MXN');
            }
            if (method === 'mercadopago') {
                set('mp_deposit', formatMoney(q.deposit));
                set('mp_fee', '-' + formatMoney(q.fee));
                set('mp_credits', formatMoney(q.credits));
            }
            if (method === 'tarjeta') {
                set('card_deposit', formatMoney(q.deposit));
                set('card_fee', '-' + formatMoney(q.fee));
                set('card_credits', formatMoney(q.credits));
            }
        }

        async function submitRecharge(event, method, extra) {
            event.preventDefault();
            const form = event.target;
            const errorBox = form.querySelector('[data-error]');
            if (errorBox) errorBox.textContent = '';

            const amount = form.querySelector('input[name="amount"]').value;
            const button = form.querySelector('button[type="submit"]');
            if (button) button.disabled = true;

            const payload = Object.assign({ amount: amount, method: method }, extra || {});

            try {
                const res = await fetch(RECHARGE_URL, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json().catch(function () { return {}; });

                if (!res.ok) {
                    const firstError = data.errors ? Object.values(data.errors)[0] : null;
                    const msg = data.message || (Array.isArray(firstError) ? firstError[0] : firstError) || 'No se pudo generar la orden.';
                    if (errorBox) errorBox.textContent = msg;
                    return;
                }

                if (method === 'oxxo') {
                    document.getElementById('oxxoFormWrap').hidden = true;
                    const result = document.getElementById('oxxoResult');
                    result.hidden = false;
                    const reference = data.oxxo_reference || data.reference;
                    document.getElementById('oxxo_ref').textContent = reference;
                    const copyBtn = document.getElementById('oxxoCopyBtn');
                    copyBtn.dataset.copy = reference;
                    document.getElementById('oxxo_res_deposit').textContent = formatMoney(data.deposit) + ' MXN';
                    document.getElementById('oxxo_res_fee').textContent = '-' + formatMoney(data.fee) + ' MXN';
                    document.getElementById('oxxo_res_credits').textContent = formatMoney(data.credits) + ' MXN';
                    document.getElementById('oxxoShowLink').href = data.show_url;
                    const voucher = document.getElementById('oxxoVoucherLink');
                    if (voucher) {
                        if (data.oxxo_url) {
                            voucher.href = data.oxxo_url;
                            voucher.style.display = 'block';
                        } else {
                            voucher.style.display = 'none';
                        }
                    }
                    return;
                }

                if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                    return;
                }

                if (data.show_url) {
                    window.location.href = data.show_url;
                }
            } catch (e) {
                if (errorBox) errorBox.textContent = 'Sin conexión. Intenta de nuevo.';
            } finally {
                if (button) button.disabled = false;
            }
        }

        function copyValue(btn) {
            const text = btn.getAttribute('data-copy') || '';
            if (navigator.clipboard) navigator.clipboard.writeText(text).catch(function () {});
            const toast = document.getElementById('toast');
            toast.classList.add('show');
            setTimeout(function () { toast.classList.remove('show'); }, 1400);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeCredits();
        });

        document.addEventListener('DOMContentLoaded', function () {
            const overlay = document.getElementById('creditsOverlay');
            overlay.addEventListener('click', function (e) {
                if (e.target === overlay) closeCredits();
            });
            if (window.location.hash === '#recargar') openCredits();
            window.addEventListener('hashchange', function () {
                if (window.location.hash === '#recargar') openCredits();
            });

            const mpPublicKey = @json($mpPublicKey);
            const tarjetaForm = document.getElementById('formTarjeta');

            if (tarjetaForm && !mpPublicKey) {
                // Respaldo de pruebas sin credenciales: solo crea la orden pendiente.
                tarjetaForm.addEventListener('submit', function (event) {
                    submitRecharge(event, 'tarjeta');
                });
            }

            if (tarjetaForm && mpPublicKey && window.MercadoPago) {
                try {
                    const mp = new MercadoPago(mpPublicKey, { locale: 'es-MX' });
                    const cardForm = mp.cardForm({
                        amount: '1000',
                        iframe: true,
                        form: {
                            id: 'formTarjeta',
                            cardNumber: { id: 'card_number', placeholder: '•••• •••• •••• ••••' },
                            expirationDate: { id: 'card_exp', placeholder: 'MM/AA' },
                            securityCode: { id: 'card_cvv', placeholder: 'CVV' },
                            cardholderName: { id: 'card_name', placeholder: 'Como aparece en la tarjeta' },
                            cardholderEmail: { id: 'card_email' },
                            identificationType: { id: 'card_id_type' },
                            identificationNumber: { id: 'card_id_number', placeholder: 'RFC / CURP' },
                            issuer: { id: 'card_issuer' },
                            installments: { id: 'card_installments' },
                        },
                        callbacks: {
                            onFormMounted: function (error) {
                                if (error) console.error('MercadoPago CardForm:', error);
                            },
                            onError: function (errors) {
                                const box = tarjetaForm.querySelector('[data-error]');
                                if (box && errors && errors.length) {
                                    box.textContent = errors.map(function (e) { return e.message || e; }).join(' ');
                                }
                            },
                            onSubmit: function (event) {
                                event.preventDefault();
                                const data = cardForm.getCardFormData();
                                submitRecharge(event, 'tarjeta', {
                                    token: data.token,
                                    payment_method_id: data.paymentMethodId,
                                    installments: parseInt(data.installments || '1', 10),
                                    issuer_id: data.issuerId,
                                    identification_type: data.identificationType,
                                    identification_number: data.identificationNumber,
                                });
                            },
                        },
                    });
                    cardForm.mount();
                } catch (e) {
                    console.error('No se pudo iniciar MercadoPago.js:', e);
                }
            }
        });
        const INTEGRATION_STORE_URL = @json(route('wallet.integrations.store'));
        let currentIntegrationStore = null;
        const integrationFieldsMap = {
            shopify: ['Tienda (URL)', 'Token de acceso (Admin API)'],
            woocommerce: ['URL del sitio', 'Consumer key', 'Consumer secret'],
            tiendatube: ['ID de tienda', 'API key'],
            wix: ['Site ID', 'API key'],
            prestashop: ['URL de la tienda', 'API key (webservice)'],
            mercadolibre: ['Client ID', 'Client secret', 'Código de autorización'],
            temu: ['App key', 'App secret'],
            walmart: ['Client ID', 'Client secret', 'Tipo de canal'],
        };

        function openIntegration(btn) {
            const key = btn.getAttribute('data-store');
            currentIntegrationStore = key;
            const name = btn.getAttribute('data-store-name');
            document.getElementById('integrationTitle').textContent = 'Conectar ' + name;
            document.getElementById('integrationLead').textContent = 'Ingresa los datos de ' + name + ' para conectarla.';
            const fields = integrationFieldsMap[key] || [];
            const container = document.getElementById('integrationFields');
            container.innerHTML = '';
            fields.forEach(function (label) {
                const wrap = document.createElement('div');
                wrap.style.marginBottom = '10px';
                const l = document.createElement('label');
                l.textContent = label;
                const input = document.createElement('input');
                input.type = 'text';
                input.placeholder = label;
                input.style.width = '100%';
                input.style.height = '42px';
                input.style.borderRadius = '10px';
                input.style.border = '1px solid #dfe3ee';
                input.style.padding = '0 12px';
                wrap.appendChild(l);
                wrap.appendChild(input);
                container.appendChild(wrap);
            });
            const overlay = document.getElementById('integrationOverlay');
            overlay.classList.add('show');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }

        function closeIntegration() {
            const overlay = document.getElementById('integrationOverlay');
            overlay.classList.remove('show');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        async function saveIntegration() {
            if (!currentIntegrationStore) return;
            const container = document.getElementById('integrationFields');
            const inputs = container.querySelectorAll('input');
            const credentials = {};
            const labels = integrationFieldsMap[currentIntegrationStore] || [];
            inputs.forEach(function (input, idx) {
                const label = labels[idx] || ('campo_' + idx);
                credentials[label] = input.value;
            });

            try {
                const res = await fetch(INTEGRATION_STORE_URL, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify({ store: currentIntegrationStore, credentials: credentials }),
                });
                if (!res.ok) {
                    alert('No se pudo guardar la integración.');
                    return;
                }
                window.location.reload();
            } catch (e) {
                alert('Sin conexión. Intenta de nuevo.');
            }
        }

    </script>
@endpush
