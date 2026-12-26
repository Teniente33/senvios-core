@extends('layouts.app')

@section('content')

    <div class="wallet-page" id="wallet-top">

        <div class="page-head">
            <div>
                <h1 class="ph-title">Mi monedero</h1>
                <p class="ph-sub">Saldo, recargas y gastos en envíos en un solo lugar.</p>
            </div>
            <div class="wallet-hero-balance">
                <span class="hero-label">Saldo disponible</span>
                <strong class="hero-amount">${{ number_format((float) $wallet->balance, 2) }} <small>{{ $wallet->currency }}</small></strong>
                <a href="#recargar" class="ph-btn" onclick="openCredits()">Recargar saldo</a>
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

        <div class="wallet-kpis">
            <div class="wallet-kpi">
                <span>Saldo disponible</span>
                <strong>${{ number_format((float) $walletStats['balance'], 2) }} <small>{{ $wallet->currency }}</small></strong>
            </div>
            <div class="wallet-kpi">
                <span>Total recargado</span>
                <strong>${{ number_format((float) $walletStats['recharged'], 2) }}</strong>
            </div>
            <div class="wallet-kpi">
                <span>Gastado en envíos</span>
                <strong>${{ number_format((float) $walletStats['spent_shipments'], 2) }}</strong>
            </div>
            <div class="wallet-kpi">
                <span>Envíos con cargo</span>
                <strong>{{ number_format((int) $walletStats['shipments']) }}</strong>
            </div>
        </div>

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
        <div class="wallet-tabs" id="walletTxTabs" role="tablist" aria-label="Filtrar movimientos">
            <button type="button" class="wallet-tab active" data-tx-filter="all">Todos ({{ $walletStats['transactions'] }})</button>
            <button type="button" class="wallet-tab" data-tx-filter="shipment">Envíos</button>
            <button type="button" class="wallet-tab" data-tx-filter="recharge">Recargas</button>
            <button type="button" class="wallet-tab" data-tx-filter="other">Otros</button>
        </div>
        <div class="table-card">
            @if ($transactions->isEmpty())
                <p class="muted pad">Aún no tienes movimientos.</p>
            @else
                <table class="wallet-table" id="walletTxTable">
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
                        @php
                            $txKind = $tx->shipment_id ? 'shipment' : ($tx->wallet_recharge_id ? 'recharge' : 'other');
                        @endphp
                        <tr data-kind="{{ $txKind }}">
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

    {{-- (secciones movidas a páginas separadas) --}}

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

                        @if ($stripeEnabled)
                        <button type="button" class="method-item" onclick="openPanel('stripe')">
                            <span class="method-box"><span class="method-logo card-logo"><i class="fa-brands fa-stripe"></i></span></span>
                            <span class="method-name">Tarjeta (Stripe)</span>
                        </button>
                        @endif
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

                {{-- ── Stripe (tarjeta) ── --}}
                @if ($stripeEnabled)
                <section id="panelStripe" class="cm-panel">
                    <div class="cm-title-sub">Tarjeta (Stripe)</div>
                    <p class="cm-text">Agrega créditos con tarjeta de débito o crédito. Stripe cobra un {{ number_format($fees['stripe'], 2) }}% + ${{ number_format($fees['stripe_fixed'], 2) }} por transacción y procesa el cobro de forma segura.</p>

                    <form id="formStripe" onsubmit="submitRecharge(event, 'stripe')" class="cm-box">
                        <label for="stripe_amount">Cuánto vas a agregar</label>
                        <div class="money-input">
                            <span>$</span>
                            <input type="number" step="0.01" min="{{ $fees['low_min'] }}" max="{{ $maxRecharge }}" id="stripe_amount" name="amount" value="1000" required oninput="updateQuote('stripe')">
                            <em>MXN</em>
                        </div>
                        <small class="cm-hint">El monto mínimo es de ${{ number_format($fees['low_min'], 2) }} MXN · El cobro lo procesa Stripe de forma segura.</small>

                        <div class="summary-box">
                            <div class="quote-line"><span>Depósito:</span><b id="stripe_deposit">$0.00</b></div>
                            <div class="quote-line"><span>Costo por transacción Stripe ({{ number_format($fees['stripe'], 2) }}% + ${{ number_format($fees['stripe_fixed'], 2) }}):</span><b id="stripe_fee">-$0.00</b></div>
                            <div class="quote-line total"><span>Créditos a agregar:</span><b id="stripe_credits">$0.00</b></div>
                        </div>

                        <button type="submit" class="btn-purple"><i class="fa-brands fa-stripe"></i> Pagar con tarjeta</button>
                        <div class="cm-error" data-error></div>
                    </form>

                    <div class="cm-footer">
                        <button type="button" class="btn-back-panel" onclick="showMethods()"><i class="fa-solid fa-arrow-left"></i> Regresar</button>
                    </div>
                </section>
                @endif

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

@include('wallet.partials.styles')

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
            if (window._creditsTrapCleanup) window._creditsTrapCleanup();
            window._creditsTrapCleanup = window.trapFocus ? window.trapFocus(overlay) : function () {};
        }

        function closeCredits() {
            const overlay = document.getElementById('creditsOverlay');
            overlay.classList.remove('show');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            if (window._creditsTrapCleanup) { window._creditsTrapCleanup(); window._creditsTrapCleanup = null; }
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
                stripe: 'panelStripe',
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
            if (method === 'stripe') updateQuote('stripe');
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
            if (method === 'stripe') { rate = RECHARGE_FEES.stripe; fixed = RECHARGE_FEES.stripe_fixed; }
            if (method === 'paypal') { rate = RECHARGE_FEES.paypal; fixed = RECHARGE_FEES.paypal_fixed; }
            const fee = Math.min(base, Math.round((base * rate / 100 + fixed) * 100) / 100);
            return { deposit: base, fee: fee, credits: Math.max(0, Math.round((base - fee) * 100) / 100) };
        }

        function updateQuote(method) {
            const input = document.getElementById(({ paypal: 'paypal_amount', oxxo: 'oxxo_amount', mercadopago: 'mp_amount', tarjeta: 'card_amount', stripe: 'stripe_amount' })[method]);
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
            if (method === 'stripe') {
                set('stripe_deposit', formatMoney(q.deposit));
                set('stripe_fee', '-' + formatMoney(q.fee));
                set('stripe_credits', formatMoney(q.credits));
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

        function initWalletTxTabs() {
            const tabs = document.querySelectorAll('#walletTxTabs [data-tx-filter]');
            const rows = document.querySelectorAll('#walletTxTable tr[data-kind]');
            if (!tabs.length || !rows.length) return;
            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    tabs.forEach(function (t) { t.classList.remove('active'); });
                    tab.classList.add('active');
                    const filter = tab.dataset.txFilter;
                    rows.forEach(function (row) {
                        row.classList.toggle('is-hidden', filter !== 'all' && row.dataset.kind !== filter);
                    });
                });
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            initWalletTxTabs();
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
