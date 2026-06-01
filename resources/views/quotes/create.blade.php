@extends('layouts.app')

@section('content')
    {{-- LOADING OVERLAY --}}
    <div id="loading">
        <div class="loading-card">
            <div class="spinner"></div>
            <p id="loadingMsg">Consultando carriers…</p>
        </div>
    </div>

    {{-- TOAST --}}
    <div id="toast">
        <i class="fa-solid fa-check-circle"></i>
        <span id="toastMsg">Listo</span>
    </div>


    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="shipment-header mb-4">

        <span class="section-kicker">
            // NEW SHIPMENT
        </span>

            <h1 class="page-title">
                Crear envío
            </h1>

        </div>

        {{-- TABS --}}
        <div class="shipment-tabs mb-4">

            <button class="tab-btn active">
                <i class="fa-regular fa-user"></i>
                Remitente
            </button>

            <button class="tab-btn">
                <i class="fa-regular fa-user"></i>
                Destinatario
            </button>

            <button class="tab-btn">
                <i class="fa-solid fa-box"></i>
                Paquete
            </button>

            <button class="tab-btn">
                <i class="fa-solid fa-truck"></i>
                Servicio
            </button>

            <button class="tab-btn">
                <i class="fa-regular fa-file"></i>
                Confirmar
            </button>

        </div>



        <style>
            .quote-page{
                max-width:1400px;
                margin:0 auto;
                padding:24px;
            }

            /* ======================================
            HEADER
            ====================================== */

            .quote-head{
                display:flex;
                justify-content:space-between;
                align-items:center;
                gap:24px;
                margin-bottom:28px;
                flex-wrap:wrap;
            }

            .quote-head h1{
                font-size:52px;
                font-weight:900;
                color:#081c3a;
                margin:0;
            }

            .quote-head p{
                color:#64748b;
                margin-top:8px;
            }

            .eyebrow{
                color:#ff6b00;
                font-size:12px;
                letter-spacing:4px;
                text-transform:uppercase;
                font-weight:700;
            }

            /* ======================================
            VIEW TOGGLE
            ====================================== */

            .view-toggle{
                display:flex;
                gap:10px;
            }

            .view-toggle button{
                border:none;
                background:#fff;
                border:1px solid #dbe5f0;
                border-radius:14px;
                padding:12px 18px;
                font-weight:700;
                color:#64748b;
            }

            .view-toggle button.active{
                background:#081c3a;
                color:#fff;
            }

            /* ======================================
            MAIN BOX
            ====================================== */

            .quote-box{
                background:#fff;
                border-radius:24px;
                padding:32px;
                border:1px solid #e7edf5;
                box-shadow:0 10px 25px rgba(15,23,42,.04);
                margin-bottom:24px;
            }

            /* ======================================
            ORIGIN DESTINATION
            ====================================== */

            .location-grid{
                display:grid;
                grid-template-columns:1fr 1fr;
                gap:24px;
                margin-bottom:24px;
            }

            .location-card{
                border:1px solid #edf2f7;
                border-radius:20px;
                padding:24px;
                background:#fff;
            }

            .location-card label{
                display:block;
                margin-bottom:14px;
                font-weight:800;
                color:#081c3a;
            }

            .inline-fields{
                display:grid;
                grid-template-columns:140px 1fr;
                gap:12px;
            }

            /* ======================================
            FORMS
            ====================================== */

            input,
            select{
                width:100%;
                height:52px;
                border-radius:16px;
                border:1.5px solid #dce8d2;
                padding:0 16px;
                background:#fff;
                transition:.2s;
            }

            input:focus,
            select:focus{
                outline:none;
                border-color:#9ACA3C;
                box-shadow:0 0 0 4px rgba(154,202,60,.12);
            }

            /* ======================================
            PACKAGE GRID
            ====================================== */

            .package-grid{
                display:grid;
                grid-template-columns:repeat(6,1fr);
                gap:18px;
            }

            .package-grid label{
                display:block;
                margin-bottom:8px;
                font-size:12px;
                font-weight:700;
                letter-spacing:1px;
                text-transform:uppercase;
                color:#64748b;
            }

            .action-cell{
                display:flex;
                align-items:end;
            }

            #btnCotizar{
                width:100%;
                height:52px;
                border:none;
                border-radius:16px;
                background:#081c3a;
                color:#fff;
                font-weight:700;
                transition:.2s;
            }

            #btnCotizar:hover{
                background:#0d2954;
            }

            /* ======================================
            METRICS
            ====================================== */

            .quote-metrics{
                display:grid;
                grid-template-columns:repeat(4,1fr);
                gap:18px;
                margin-bottom:24px;
            }

            .quote-metrics .metric-card{
                background:#fff;
                border:1px solid #e7edf5;
                border-radius:20px;
                padding:22px;
            }

            .quote-metrics span{
                display:block;
                color:#64748b;
                margin-bottom:8px;
            }

            .quote-metrics strong{
                font-size:28px;
                color:#081c3a;
            }

            /* ======================================
            FILTERS
            ====================================== */

            .quick-filters{
                display:flex;
                gap:12px;
                flex-wrap:wrap;
                margin-bottom:24px;
            }

            .filter-btn{
                border:none;
                background:#f1f5f9;
                padding:10px 18px;
                border-radius:999px;
                font-weight:700;
            }

            .filter-btn.active{
                background:#081c3a;
                color:#fff;
            }

            /* ======================================
            RESULTS
            ====================================== */

            .results-list{
                display:flex;
                flex-direction:column;
                gap:18px;
                margin-bottom:24px;
            }

            .result-card{
                background:#fff;
                border:1px solid #e7edf5;
                border-radius:22px;
                padding:22px;
            }

            /* ======================================
            COMPARE TABLE
            ====================================== */

            .compare-box{
                background:#fff;
                border-radius:24px;
                padding:24px;
                border:1px solid #e7edf5;
            }

            .compare-table{
                width:100%;
            }

            .compare-table th{
                font-weight:800;
                color:#081c3a;
            }

            /* ======================================
            RESPONSIVE
            ====================================== */

            @media(max-width:991px){

                .location-grid{
                    grid-template-columns:1fr;
                }

                .package-grid{
                    grid-template-columns:1fr 1fr;
                }

                .quote-metrics{
                    grid-template-columns:1fr 1fr;
                }

            }

            @media(max-width:768px){

                .quote-head h1{
                    font-size:38px;
                }

                .package-grid{
                    grid-template-columns:1fr;
                }

                .quote-metrics{
                    grid-template-columns:1fr;
                }

                .inline-fields{
                    grid-template-columns:1fr;
                }

            }
        </style>




        {{-- ══════════════════════════════════════════════════════════════
             PAGE
             ══════════════════════════════════════════════════════════════ --}}
        <div class="quote-page">

            {{-- Page header --}}
            <div class="quote-head">
                <div>
                    <div class="eyebrow">// RATE ENGINE v2</div>
                    <h1>Cotizar envío</h1>
                    <p>Compara servicios, tiempos y precios entre carriers en tiempo real.</p>
                </div>
                <div class="view-toggle">
                    <button id="btnList" class="active" type="button">
                        <i class="fa-solid fa-list"></i> Lista
                    </button>
                    <button id="btnCards" type="button">
                        <i class="fa-solid fa-grip"></i> Cards
                    </button>
                </div>
            </div>

            {{-- ── FORM DE COTIZACIÓN ──────────────────────────────────────── --}}
            <section class="quote-box">
                <form id="quoteForm" novalidate>
                    @csrf

                    <div class="location-grid">

                        {{-- ORIGEN --}}
                        <div class="location-card">
                            <label>
                                <i class="fa-solid fa-location-dot" style="color:var(--atlantis)"></i>
                                &nbsp;Origen
                            </label>
                            <div class="inline-fields">
                                <select id="origin_country" name="origin_country">
                                    <option value="MX" selected>🇲🇽 MX</option>
                                    <option value="US">🇺🇸 US</option>
                                    <option value="CA">🇨🇦 CA</option>
                                    <option value="CO">🇨🇴 CO</option>
                                </select>
                                <input id="origin_zip"
                                       name="origin_zip"
                                       value="62000"
                                       placeholder="Código postal"
                                       maxlength="10"
                                       autocomplete="off">
                            </div>
                            <div class="cp-status idle" id="origin_status">
                                <div class="cp-spin"></div>
                                <span id="origin_location">62000 · Cuernavaca, Morelos, MX</span>
                            </div>
                            <div class="cp-colonies" id="origin_colonies"></div>
                        </div>

                        {{-- DESTINO --}}
                        <div class="location-card">
                            <label>
                                <i class="fa-solid fa-flag-checkered" style="color:var(--orange)"></i>
                                &nbsp;Destino
                            </label>
                            <div class="inline-fields">
                                <select id="destination_country" name="destination_country">
                                    <option value="US" selected>🇺🇸 US</option>
                                    <option value="MX">🇲🇽 MX</option>
                                    <option value="CA">🇨🇦 CA</option>
                                    <option value="CO">🇨🇴 CO</option>
                                </select>
                                <input id="destination_zip"
                                       name="destination_zip"
                                       value="77001"
                                       placeholder="Código postal"
                                       maxlength="10"
                                       autocomplete="off">
                            </div>
                            <div class="cp-status idle" id="destination_status">
                                <div class="cp-spin"></div>
                                <span id="destination_location">77001 · Houston, Texas, US</span>
                            </div>
                            <div class="cp-colonies" id="destination_colonies"></div>
                        </div>

                    </div>{{-- /location-grid --}}

                    <div class="package-grid">
                        <div>
                            <label>Largo (cm)</label>
                            <input id="length" name="length" type="number" value="30" min="1" max="270">
                        </div>
                        <div>
                            <label>Ancho (cm)</label>
                            <input id="width" name="width" type="number" value="20" min="1" max="270">
                        </div>
                        <div>
                            <label>Altura (cm)</label>
                            <input id="height" name="height" type="number" value="15" min="1" max="270">
                        </div>
                        <div>
                            <label>Peso (kg)</label>
                            <input id="weight" name="weight" type="number" value="5" min="0.1" max="500" step="0.1">
                        </div>
                        <div>
                            <label>Valor declarado</label>
                            <input id="declared_value" name="declared_value" type="number" value="200" min="0">
                        </div>
                        <div class="action-cell">
                            <button type="submit" id="btnCotizar">
                                <i class="fa-solid fa-calculator"></i>
                                Cotizar
                            </button>
                        </div>
                    </div>

                </form>
            </section>

            {{-- ── TOOLBAR (oculto hasta cotizar) ────────────────────────── --}}
            <section class="result-toolbar" id="resultToolbar" style="display:none">
                <div>
                    <strong id="totalResults">0 resultados</strong>
                    <span> · ordenados por mejor opción</span>
                </div>
                <select id="sortBy">
                    <option value="best">⭐ Mejor opción</option>
                    <option value="price">💰 Precio</option>
                    <option value="time">⚡ Tiempo</option>
                </select>
            </section>

            {{-- ── MÉTRICAS (oculto hasta cotizar) ───────────────────────── --}}
            <div class="quote-metrics" id="quoteMetrics" style="display:none">
                <div class="metric-card">
                    <span>Carriers activos</span>
                    <strong id="metricCarriers">—</strong>
                </div>
                <div class="metric-card">
                    <span>Mejor precio</span>
                    <strong id="metricBestPrice">—</strong>
                </div>
                <div class="metric-card">
                    <span>Más rápido</span>
                    <strong id="metricFastest">—</strong>
                </div>
                <div class="metric-card">
                    <span>Diferencia</span>
                    <strong id="metricSavings">—</strong>
                </div>
            </div>

            {{-- ── FILTROS RÁPIDOS (oculto hasta cotizar) ─────────────────── --}}
            <div class="quick-filters" id="quickFilters" style="display:none">
                <button class="filter-btn active" data-filter="all">Todos</button>
                <button class="filter-btn" data-filter="air">
                    <i class="fa-solid fa-plane"></i> Aéreo
                </button>
                <button class="filter-btn" data-filter="ground">
                    <i class="fa-solid fa-truck"></i> Terrestre
                </button>
                <button class="filter-btn" data-filter="cheap">
                    <i class="fa-solid fa-tag"></i> Más barato
                </button>
                <button class="filter-btn" data-filter="vuela">123Vuela</button>
            </div>

            {{-- ── RESULTADOS ──────────────────────────────────────────────── --}}
            <section id="results" class="results-list"></section>

            {{-- ── TABLA COMPARATIVA (oculto hasta cotizar) ──────────────── --}}
            <section class="compare-box" id="compareBox" style="display:none">
                <div class="compare-head">
                    <h3>
                        <i class="fa-solid fa-table-list" style="color:var(--blue-mid);margin-right:8px"></i>
                        Comparativa rápida
                    </h3>
                    <small>Haz clic en una columna para ordenar</small>
                </div>
                <div class="table-responsive">
                    <table class="compare-table">
                        <thead>
                        <tr>
                            <th class="sortable" data-sort="carrier">Carrier <i class="fa-solid fa-sort sort-icon"></i></th>
                            <th class="sortable" data-sort="service">Servicio <i class="fa-solid fa-sort sort-icon"></i></th>
                            <th class="sortable" data-sort="mode">Modalidad <i class="fa-solid fa-sort sort-icon"></i></th>
                            <th class="sortable" data-sort="eta">ETA <i class="fa-solid fa-sort sort-icon"></i></th>
                            <th class="sortable" data-sort="sla">SLA <i class="fa-solid fa-sort sort-icon"></i></th>
                            <th class="sortable" data-sort="price">Precio <i class="fa-solid fa-sort sort-icon"></i></th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody id="compareBody"></tbody>
                    </table>
                </div>
            </section>

        </div>{{-- /quote-page --}}


        @endsection

        @push('scripts')
            {{-- ══════════════════════════════════════════════════════════════
                 SCRIPTS
                 ══════════════════════════════════════════════════════════════ --}}
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>

            <script>
                'use strict';

                // ══════════════════════════════════════════════════════════════════════════
                // CONFIGURACIÓN GLOBAL
                // Datos inyectados desde el servidor via Blade / PHP
                // ══════════════════════════════════════════════════════════════════════════
                const SENVIOS = {
                    csrfToken:      '{{ csrf_token() }}',
                    quotesEndpoint: '{{ route("quotes.calculate") }}',
                    shipmentsUrl:   '{{ route("shipments.create") }}',

                    // Perfil del usuario autenticado (desde pricing_profiles JSON)
                    userProfile: @json(
    auth()->check()
      ? (auth()->user()->pricing_profiles ?? ['mensajeria' => 'D'])
      : ['mensajeria' => 'D']
  ),

                    // Env: 'production' | 'local' | 'staging'
                    env: '{{ app()->environment() }}',
                };

                // ══════════════════════════════════════════════════════════════════════════
                // MOCK POSTAL CODES
                // Lista precargada para lookup instantáneo sin llamada a API.
                // Formato: 'PAIS:CP' → { label, city, state, country, colonias[] }
                //
                // FUENTES:
                //   MX → SEPOMEX (datos oficiales)
                //   US → USPS / GeoNames
                //   CA → Canada Post / GeoNames
                //   CO → DANE Colombia
                //
                // NOTA: Si el CP no está aquí, el módulo PostalLookup hace el fetch real.
                // ══════════════════════════════════════════════════════════════════════════
                const POSTAL_MOCK = {

                    // ── MÉXICO ─────────────────────────────────────────────────────────────
                    'MX:62000': { label: '62000 · Cuernavaca, Morelos, MX',          city: 'Cuernavaca',      state: 'Morelos',            country: 'MX', colonias: ['Centro','Las Palmas','Vista Hermosa','Lomas de la Selva','Lomas de Tetela'] },
                    'MX:62050': { label: '62050 · Cuernavaca, Morelos, MX',          city: 'Cuernavaca',      state: 'Morelos',            country: 'MX', colonias: ['Chapultepec','Lomas de Ahuatlán','Ocotepec'] },
                    'MX:06600': { label: '06600 · Ciudad de México, CDMX, MX',       city: 'Cuauhtémoc',      state: 'Ciudad de México',   country: 'MX', colonias: ['Juárez','Zona Rosa','Cuauhtémoc','Roma Norte'] },
                    'MX:06700': { label: '06700 · Ciudad de México, CDMX, MX',       city: 'Cuauhtémoc',      state: 'Ciudad de México',   country: 'MX', colonias: ['Roma Norte','Condesa','Hipódromo'] },
                    'MX:11000': { label: '11000 · Miguel Hidalgo, CDMX, MX',         city: 'Miguel Hidalgo',  state: 'Ciudad de México',   country: 'MX', colonias: ['Lomas de Chapultepec','Polanco','Granada'] },
                    'MX:64000': { label: '64000 · Monterrey, Nuevo León, MX',        city: 'Monterrey',       state: 'Nuevo León',         country: 'MX', colonias: ['Centro','Obispado','Independencia','Mitre'] },
                    'MX:64010': { label: '64010 · Monterrey, Nuevo León, MX',        city: 'Monterrey',       state: 'Nuevo León',         country: 'MX', colonias: ['Contry','San Jerónimo','Cumbres'] },
                    'MX:44100': { label: '44100 · Guadalajara, Jalisco, MX',         city: 'Guadalajara',     state: 'Jalisco',            country: 'MX', colonias: ['Centro','Mexicaltzingo','Analco','San Juan de Dios'] },
                    'MX:44600': { label: '44600 · Guadalajara, Jalisco, MX',         city: 'Guadalajara',     state: 'Jalisco',            country: 'MX', colonias: ['Providencia','Americana','Lafayette'] },
                    'MX:22000': { label: '22000 · Tijuana, Baja California, MX',     city: 'Tijuana',         state: 'Baja California',    country: 'MX', colonias: ['Centro','Zona Río','Mesa de Otay'] },
                    'MX:21000': { label: '21000 · Mexicali, Baja California, MX',    city: 'Mexicali',        state: 'Baja California',    country: 'MX', colonias: ['Centro','Burocrática','Cuauhtémoc'] },
                    'MX:72000': { label: '72000 · Puebla, Puebla, MX',               city: 'Puebla',          state: 'Puebla',             country: 'MX', colonias: ['Centro Histórico','Los Ángeles','La Paz'] },
                    'MX:76000': { label: '76000 · Querétaro, Querétaro, MX',         city: 'Querétaro',       state: 'Querétaro',          country: 'MX', colonias: ['Centro Histórico','Hércules','El Mirador'] },
                    'MX:20000': { label: '20000 · Aguascalientes, Aguascalientes, MX', city: 'Aguascalientes', state: 'Aguascalientes',    country: 'MX', colonias: ['Centro','Morelos','Lindavista'] },
                    'MX:80000': { label: '80000 · Culiacán, Sinaloa, MX',            city: 'Culiacán',        state: 'Sinaloa',            country: 'MX', colonias: ['Centro','Las Quintas','Tierra Blanca'] },
                    'MX:83000': { label: '83000 · Hermosillo, Sonora, MX',           city: 'Hermosillo',      state: 'Sonora',             country: 'MX', colonias: ['Centro','Modelo','Pitic'] },
                    'MX:31000': { label: '31000 · Chihuahua, Chihuahua, MX',         city: 'Chihuahua',       state: 'Chihuahua',          country: 'MX', colonias: ['Centro','Mirador','San Felipe'] },
                    'MX:87000': { label: '87000 · Ciudad Victoria, Tamaulipas, MX',  city: 'Ciudad Victoria', state: 'Tamaulipas',         country: 'MX', colonias: ['Centro','Libertad','Formando Hogar'] },
                    'MX:97000': { label: '97000 · Mérida, Yucatán, MX',              city: 'Mérida',          state: 'Yucatán',            country: 'MX', colonias: ['Centro','García Ginerés','Itzimná'] },
                    'MX:77500': { label: '77500 · Cancún, Quintana Roo, MX',         city: 'Cancún',          state: 'Quintana Roo',       country: 'MX', colonias: ['Centro','Supermanzana 22','Supermanzana 44'] },
                    'MX:29000': { label: '29000 · Tuxtla Gutiérrez, Chiapas, MX',    city: 'Tuxtla Gutiérrez', state: 'Chiapas',           country: 'MX', colonias: ['Centro','Burócratas','Jardines de Tuxtla'] },
                    'MX:68000': { label: '68000 · Oaxaca, Oaxaca, MX',               city: 'Oaxaca de Juárez', state: 'Oaxaca',            country: 'MX', colonias: ['Centro','Jalatlaco','Reforma'] },
                    'MX:91000': { label: '91000 · Xalapa, Veracruz, MX',             city: 'Xalapa',          state: 'Veracruz',           country: 'MX', colonias: ['Centro','Xallitic','Zimpizahua'] },
                    'MX:94300': { label: '94300 · Orizaba, Veracruz, MX',            city: 'Orizaba',         state: 'Veracruz',           country: 'MX', colonias: ['Centro','Nogales','Sumidero'] },
                    'MX:66000': { label: '66000 · San Nicolás de los Garza, Nuevo León, MX', city: 'San Nicolás de los Garza', state: 'Nuevo León', country: 'MX', colonias: ['Centro','Anáhuac','Linda Vista'] },
                    'MX:45000': { label: '45000 · Zapopan, Jalisco, MX',             city: 'Zapopan',         state: 'Jalisco',            country: 'MX', colonias: ['Jardines del Sol','Arcos Sur','Las Fuentes'] },
                    'MX:52000': { label: '52000 · Metepec, Estado de México, MX',    city: 'Metepec',         state: 'Estado de México',   country: 'MX', colonias: ['Centro','San Jorge Pueblo Nuevo','San Gaspar Tlahuelilpan'] },
                    'MX:50000': { label: '50000 · Toluca, Estado de México, MX',     city: 'Toluca',          state: 'Estado de México',   country: 'MX', colonias: ['Centro','Santa Clara','Universidad'] },
                    'MX:36000': { label: '36000 · Guanajuato, Guanajuato, MX',       city: 'Guanajuato',      state: 'Guanajuato',         country: 'MX', colonias: ['Centro','Pastita','Embajadoras'] },
                    'MX:37000': { label: '37000 · León, Guanajuato, MX',             city: 'León',            state: 'Guanajuato',         country: 'MX', colonias: ['Centro','Medina','Arbide'] },

                    // ── ESTADOS UNIDOS ─────────────────────────────────────────────────────
                    'US:77001': { label: '77001 · Houston, Texas, US',               city: 'Houston',         state: 'Texas',              country: 'US', colonias: [] },
                    'US:77002': { label: '77002 · Houston, Texas, US',               city: 'Houston',         state: 'Texas',              country: 'US', colonias: [] },
                    'US:10001': { label: '10001 · New York, New York, US',           city: 'New York',        state: 'New York',           country: 'US', colonias: [] },
                    'US:10002': { label: '10002 · New York, New York, US',           city: 'New York',        state: 'New York',           country: 'US', colonias: [] },
                    'US:90001': { label: '90001 · Los Angeles, California, US',      city: 'Los Angeles',     state: 'California',         country: 'US', colonias: [] },
                    'US:90210': { label: '90210 · Beverly Hills, California, US',    city: 'Beverly Hills',   state: 'California',         country: 'US', colonias: [] },
                    'US:60601': { label: '60601 · Chicago, Illinois, US',            city: 'Chicago',         state: 'Illinois',           country: 'US', colonias: [] },
                    'US:85001': { label: '85001 · Phoenix, Arizona, US',             city: 'Phoenix',         state: 'Arizona',            country: 'US', colonias: [] },
                    'US:78201': { label: '78201 · San Antonio, Texas, US',           city: 'San Antonio',     state: 'Texas',              country: 'US', colonias: [] },
                    'US:75201': { label: '75201 · Dallas, Texas, US',                city: 'Dallas',          state: 'Texas',              country: 'US', colonias: [] },
                    'US:92101': { label: '92101 · San Diego, California, US',        city: 'San Diego',       state: 'California',         country: 'US', colonias: [] },
                    'US:32099': { label: '32099 · Jacksonville, Florida, US',        city: 'Jacksonville',    state: 'Florida',            country: 'US', colonias: [] },
                    'US:78205': { label: '78205 · San Antonio, Texas, US',           city: 'San Antonio',     state: 'Texas',              country: 'US', colonias: [] },
                    'US:94102': { label: '94102 · San Francisco, California, US',    city: 'San Francisco',   state: 'California',         country: 'US', colonias: [] },
                    'US:98101': { label: '98101 · Seattle, Washington, US',          city: 'Seattle',         state: 'Washington',         country: 'US', colonias: [] },
                    'US:80201': { label: '80201 · Denver, Colorado, US',             city: 'Denver',          state: 'Colorado',           country: 'US', colonias: [] },
                    'US:02101': { label: '02101 · Boston, Massachusetts, US',        city: 'Boston',          state: 'Massachusetts',      country: 'US', colonias: [] },
                    'US:30301': { label: '30301 · Atlanta, Georgia, US',             city: 'Atlanta',         state: 'Georgia',            country: 'US', colonias: [] },
                    'US:33101': { label: '33101 · Miami, Florida, US',               city: 'Miami',           state: 'Florida',            country: 'US', colonias: [] },
                    'US:89101': { label: '89101 · Las Vegas, Nevada, US',            city: 'Las Vegas',       state: 'Nevada',             country: 'US', colonias: [] },
                    'US:79901': { label: '79901 · El Paso, Texas, US',               city: 'El Paso',         state: 'Texas',              country: 'US', colonias: [] },
                    'US:88001': { label: '88001 · Las Cruces, New Mexico, US',       city: 'Las Cruces',      state: 'New Mexico',         country: 'US', colonias: [] },
                    'US:85701': { label: '85701 · Tucson, Arizona, US',              city: 'Tucson',          state: 'Arizona',            country: 'US', colonias: [] },
                    'US:92251': { label: '92251 · Calexico, California, US',         city: 'Calexico',        state: 'California',         country: 'US', colonias: [] },

                    // ── CANADÁ ─────────────────────────────────────────────────────────────
                    'CA:M5H': { label: 'M5H · Toronto, Ontario, CA',                 city: 'Toronto',         state: 'Ontario',            country: 'CA', colonias: [] },
                    'CA:V6B': { label: 'V6B · Vancouver, British Columbia, CA',      city: 'Vancouver',       state: 'British Columbia',   country: 'CA', colonias: [] },
                    'CA:H2X': { label: 'H2X · Montreal, Quebec, CA',                 city: 'Montreal',        state: 'Quebec',             country: 'CA', colonias: [] },
                    'CA:T2P': { label: 'T2P · Calgary, Alberta, CA',                 city: 'Calgary',         state: 'Alberta',            country: 'CA', colonias: [] },
                    'CA:T5J': { label: 'T5J · Edmonton, Alberta, CA',                city: 'Edmonton',        state: 'Alberta',            country: 'CA', colonias: [] },
                    'CA:K1A': { label: 'K1A · Ottawa, Ontario, CA',                  city: 'Ottawa',          state: 'Ontario',            country: 'CA', colonias: [] },
                    'CA:E1C': { label: 'E1C · Moncton, New Brunswick, CA',           city: 'Moncton',         state: 'New Brunswick',      country: 'CA', colonias: [] },
                    'CA:G1R': { label: 'G1R · Quebec City, Quebec, CA',              city: 'Quebec City',     state: 'Quebec',             country: 'CA', colonias: [] },

                    // ── COLOMBIA ───────────────────────────────────────────────────────────
                    'CO:110111': { label: '110111 · Bogotá, Cundinamarca, CO',        city: 'Bogotá',          state: 'Cundinamarca',        country: 'CO', colonias: ['La Candelaria','Santa Fe','Teusaquillo'] },
                    'CO:050001': { label: '050001 · Medellín, Antioquia, CO',         city: 'Medellín',        state: 'Antioquia',           country: 'CO', colonias: ['El Centro','El Poblado','Laureles'] },
                    'CO:760001': { label: '760001 · Cali, Valle del Cauca, CO',       city: 'Cali',            state: 'Valle del Cauca',     country: 'CO', colonias: ['Granada','El Peñón','San Antonio'] },
                    'CO:080001': { label: '080001 · Barranquilla, Atlántico, CO',     city: 'Barranquilla',    state: 'Atlántico',           country: 'CO', colonias: ['El Prado','Altos del Prado','El Recreo'] },
                    'CO:130001': { label: '130001 · Cartagena, Bolívar, CO',          city: 'Cartagena',       state: 'Bolívar',             country: 'CO', colonias: ['Ciudad Vieja','Getsemaní','Bocagrande'] },
                    'CO:170001': { label: '170001 · Manizales, Caldas, CO',           city: 'Manizales',       state: 'Caldas',              country: 'CO', colonias: ['Centro','Cable','La Enea'] },
                    'CO:630001': { label: '630001 · Armenia, Quindío, CO',            city: 'Armenia',         state: 'Quindío',             country: 'CO', colonias: ['Centro','El Bosque','La Castellana'] },
                    'CO:680001': { label: '680001 · Bucaramanga, Santander, CO',      city: 'Bucaramanga',     state: 'Santander',           country: 'CO', colonias: ['Centro','Cabecera','El Prado'] },
                };

                // ══════════════════════════════════════════════════════════════════════════
                // MOCK QUOTES (resultados de cotización)
                // Se reemplazarán por la respuesta real de QuotationEngine en producción
                // ══════════════════════════════════════════════════════════════════════════
                const MOCK_QUOTES = [
                    { carrier:'123Vuela', service:'Carga aérea consolidada', mode:'Aéreo',     eta:'24-36 h', eta_hours:24, sla:'Mañana 22:00',        price:1280, currency:'MXN', badge:'Recomendado',           badgeType:'best', logoClass:'logo-vuela'    },
                    { carrier:'123Vuela', service:'Terrestre 48h',           mode:'Terrestre', eta:'48 h',    eta_hours:48, sla:'Pasado mañana 18:00', price:180,  currency:'MXN', badge:'Mejor precio',          badgeType:'best', logoClass:'logo-vuela'    },
                    { carrier:'123Vuela', service:'Carga ligera',            mode:'Terrestre', eta:'30 h',    eta_hours:30, sla:'Mañana 16:00',        price:150,  currency:'MXN', badge:'Ideal paquete pequeño', badgeType:'best', logoClass:'logo-vuela'    },
                    { carrier:'DHL',      service:'Express Worldwide',       mode:'Aéreo',     eta:'26 h',    eta_hours:26, sla:'Mañana 10:00',        price:340,  currency:'MXN', badge:'Rastreo internacional', badgeType:'fast', logoClass:'logo-dhl'      },
                    { carrier:'FedEx',    service:'Priority Overnight',      mode:'Aéreo',     eta:'24 h',    eta_hours:24, sla:'Mañana 09:00',        price:355,  currency:'MXN', badge:'Excelente puntualidad', badgeType:'fast', logoClass:'logo-fedex'    },
                    { carrier:'UPS',      service:'Saver',                   mode:'Aéreo',     eta:'28 h',    eta_hours:28, sla:'Mañana 13:00',        price:330,  currency:'MXN', badge:'Entregas comerciales',  badgeType:'fast', logoClass:'logo-ups'      },
                    { carrier:'Estafeta', service:'Terrestre 48h',           mode:'Terrestre', eta:'44 h',    eta_hours:44, sla:'Mañana 18:00',        price:199,  currency:'MXN', badge:'Mejor precio',          badgeType:'best', logoClass:'logo-estafeta' },
                    { carrier:'Redpack',  service:'Next Day',                mode:'Terrestre', eta:'36 h',    eta_hours:36, sla:'Mañana 12:00',        price:230,  currency:'MXN', badge:'Entrega siguiente día',  badgeType:'best', logoClass:'logo-redpack'  },
                    { carrier:'Paquetexpress', service:'Express Nacional',   mode:'Terrestre', eta:'40 h',    eta_hours:40, sla:'Mañana 14:00',        price:240,  currency:'MXN', badge:'Cobertura amplia',       badgeType:'best', logoClass:'logo-paq'      },
                ];

                // ══════════════════════════════════════════════════════════════════════════
                // ESTADO GLOBAL
                // ══════════════════════════════════════════════════════════════════════════
                let selectedQuote = null;
                let currentView   = 'list';
                let currentItems  = [];

                // ── Helpers ─────────────────────────────────────────────────────────────
                const money = (v, cur = 'MXN') =>
                    v.toLocaleString('es-MX', { style: 'currency', currency: cur });

                function showToast(msg, error = false) {
                    const t  = document.getElementById('toast');
                    const ic = t.querySelector('i');
                    document.getElementById('toastMsg').textContent = msg;
                    ic.className = error
                        ? 'fa-solid fa-triangle-exclamation'
                        : 'fa-solid fa-check-circle';
                    t.classList.add('show');
                    setTimeout(() => t.classList.remove('show'), 3000);
                }

                function setLoading(msg = 'Consultando carriers…') {
                    document.getElementById('loadingMsg').textContent = msg;
                    document.getElementById('loading').classList.add('show');
                }
                function hideLoading() {
                    document.getElementById('loading').classList.remove('show');
                }

                // ── Métricas ─────────────────────────────────────────────────────────────
                function updateMetrics(items) {
                    if (!items.length) return;
                    const prices = items.map(q => q.price);
                    const times  = items.map(q => q.eta_hours);
                    document.getElementById('metricCarriers').innerText  = [...new Set(items.map(q => q.carrier))].length;
                    document.getElementById('metricBestPrice').innerText = money(Math.min(...prices));
                    document.getElementById('metricFastest').innerText   = Math.min(...times) + ' h';
                    document.getElementById('metricSavings').innerText   = money(Math.max(...prices) - Math.min(...prices));
                }

                // ── Render resultados ────────────────────────────────────────────────────
                function renderQuotes(items) {
                    currentItems = [...items];
                    document.getElementById('totalResults').innerText =
                        `${items.length} resultado${items.length !== 1 ? 's' : ''}`;
                    updateMetrics(items);

                    const results = document.getElementById('results');
                    results.className = currentView === 'cards'
                        ? 'results-list results-cards'
                        : 'results-list';

                    results.innerHTML = items.map((q, idx) => `
    <article class="rate-row" style="animation:fadeUp .2s ease both;animation-delay:${idx*40}ms">
      <div class="carrier-box">
        <div class="rate-logo ${q.logoClass}">${q.carrier}</div>
        <div>
          <strong>${q.carrier}</strong>
          <div class="muted-txt">${q.mode}</div>
        </div>
      </div>
      <div class="service-box">
        <strong>${q.service}</strong>
        <div class="muted-txt">SLA ${q.sla}</div>
      </div>
      <div>
        <strong style="color:var(--blue-zodiac);font-size:15px;display:block">${q.eta}</strong>
        <div class="muted-txt">Entrega estimada</div>
      </div>
      <div>
        <span class="badge ${q.badgeType}">${q.badge}</span>
      </div>
      <div class="price">${money(q.price, q.currency)}</div>
      <div>
        <button class="create-btn" type="button" data-idx="${idx}">
          <i class="fa-solid fa-box-open" style="font-size:11px;margin-right:5px"></i>Crear envío
        </button>
      </div>
    </article>`
                    ).join('');

                    results.querySelectorAll('.create-btn').forEach(btn => {
                        btn.addEventListener('click', () => {
                            createShipment(currentItems[parseInt(btn.dataset.idx)]);
                        });
                    });

                    renderComparison(items);
                }

                // ── Render tabla comparativa ─────────────────────────────────────────────
                function renderComparison(items) {
                    document.getElementById('compareBody').innerHTML = items.map((q, idx) => `
    <tr>
      <td>
        <span class="rate-logo ${q.logoClass}"
              style="width:48px;height:28px;font-size:9px;display:inline-flex;align-items:center;
                     justify-content:center;border-radius:4px;font-weight:900;margin-right:8px">
          ${q.carrier.substring(0,3)}
        </span>${q.carrier}
      </td>
      <td>${q.service}</td>
      <td>${q.mode}</td>
      <td>${q.eta}</td>
      <td style="font-size:12px;color:var(--muted)">${q.sla}</td>
      <td class="td-price">${money(q.price, q.currency)}</td>
      <td>
        <button class="create-btn"
                style="padding:7px 12px;font-size:12px;width:auto"
                data-cmp-idx="${idx}">
          Crear envío
        </button>
      </td>
    </tr>`
                    ).join('');

                    document.querySelectorAll('[data-cmp-idx]').forEach(btn => {
                        btn.addEventListener('click', () => {
                            createShipment(items[parseInt(btn.dataset.cmpIdx)]);
                        });
                    });
                }

                // ── Ordenar ──────────────────────────────────────────────────────────────
                function sortQuotes(type, source) {
                    let items = [...source];
                    if (type === 'price') items.sort((a, b) => a.price - b.price);
                    if (type === 'time')  items.sort((a, b) => a.eta_hours - b.eta_hours);
                    if (type === 'best')  items.sort((a, b) => {
                        if (a.carrier === '123Vuela' && b.carrier !== '123Vuela') return -1;
                        if (b.carrier === '123Vuela' && a.carrier !== '123Vuela') return  1;
                        return a.price - b.price;
                    });
                    renderQuotes(items);
                }

                // ── Crear envío ──────────────────────────────────────────────────────────
                function createShipment(quote) {
                    selectedQuote = { ...quote, created_at: new Date().toISOString() };
                    showToast(`Envío creado: ${quote.carrier} — ${quote.service}`);
                    // En producción:
                    // window.location.href = `${SENVIOS.shipmentsUrl}?quote_ulid=${quote.ulid}`;
                }

                // ── Mostrar secciones de resultados ─────────────────────────────────────
                function showResultSections() {
                    ['resultToolbar','quoteMetrics','quickFilters','compareBox'].forEach(id => {
                        document.getElementById(id).style.display = '';
                    });
                }

                // ── Submit del formulario ────────────────────────────────────────────────
                document.getElementById('quoteForm').addEventListener('submit', async function(e) {
                    e.preventDefault();

                    const btn = document.getElementById('btnCotizar');
                    btn.disabled = true;
                    setLoading('Consultando carriers…');

                    try {
                        // ── PRODUCCIÓN: descomenta estas líneas ──────────────────────────────
                        // const formData = new FormData(this);
                        // const res = await fetch(SENVIOS.quotesEndpoint, {
                        //   method: 'POST',
                        //   headers: {
                        //     'X-CSRF-TOKEN': SENVIOS.csrfToken,
                        //     'Accept': 'application/json',
                        //   },
                        //   body: formData,
                        // });
                        // if (!res.ok) throw new Error(`HTTP ${res.status}`);
                        // const data = await res.json();
                        // const quotes = data.results; // array de QuoteResultDTO
                        // ─────────────────────────────────────────────────────────────────────

                        // ── MOCK: simula latencia de API ─────────────────────────────────────
                        await new Promise(r => setTimeout(r, 800));
                        const quotes = MOCK_QUOTES;
                        // ─────────────────────────────────────────────────────────────────────

                        showResultSections();
                        sortQuotes(document.getElementById('sortBy').value, quotes);
                        showToast('Cotización completada');
                        document.getElementById('resultToolbar').scrollIntoView({ behavior: 'smooth', block: 'start' });

                    } catch (err) {
                        showToast('Error al cotizar: ' + err.message, true);
                        console.error('[Senvios]', err);
                    } finally {
                        hideLoading();
                        btn.disabled = false;
                    }
                });

                // ── Sort select ──────────────────────────────────────────────────────────
                document.getElementById('sortBy').addEventListener('change', function() {
                    if (currentItems.length) sortQuotes(this.value, currentItems);
                });

                // ── Toggle vista ─────────────────────────────────────────────────────────
                document.getElementById('btnList').addEventListener('click', function() {
                    currentView = 'list';
                    this.classList.add('active');
                    document.getElementById('btnCards').classList.remove('active');
                    if (currentItems.length) renderQuotes(currentItems);
                });
                document.getElementById('btnCards').addEventListener('click', function() {
                    currentView = 'cards';
                    this.classList.add('active');
                    document.getElementById('btnList').classList.remove('active');
                    if (currentItems.length) renderQuotes(currentItems);
                });

                // ── Filtros rápidos ──────────────────────────────────────────────────────
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                        const type = btn.dataset.filter;
                        let filtered = [...MOCK_QUOTES];
                        if (type === 'air')    filtered = filtered.filter(q => q.mode === 'Aéreo');
                        if (type === 'ground') filtered = filtered.filter(q => q.mode === 'Terrestre');
                        if (type === 'cheap')  filtered.sort((a, b) => a.price - b.price);
                        if (type === 'vuela')  filtered = filtered.filter(q => q.carrier === '123Vuela');
                        sortQuotes(document.getElementById('sortBy').value, filtered);
                    });
                });

                // ── Ordenar tabla comparativa ────────────────────────────────────────────
                const sortAsc = {};
                document.querySelectorAll('.sortable').forEach(th => {
                    th.addEventListener('click', () => {
                        const key = th.dataset.sort;
                        sortAsc[key] = !sortAsc[key];
                        const dir = sortAsc[key] ? 1 : -1;
                        const sorted = [...currentItems];
                        if (key === 'price')   sorted.sort((a, b) => dir * (a.price - b.price));
                        if (key === 'eta')     sorted.sort((a, b) => dir * (a.eta_hours - b.eta_hours));
                        if (key === 'carrier') sorted.sort((a, b) => dir * a.carrier.localeCompare(b.carrier));
                        if (key === 'service') sorted.sort((a, b) => dir * a.service.localeCompare(b.service));
                        if (key === 'sla')     sorted.sort((a, b) => dir * a.sla.localeCompare(b.sla));
                        if (key === 'mode')    sorted.sort((a, b) => dir * a.mode.localeCompare(b.mode));
                        renderComparison(sorted);
                    });
                });

                // ══════════════════════════════════════════════════════════════════════════
                // MÓDULO CP — Lookup de Código Postal
                // Estrategia: mock-first → si no está en POSTAL_MOCK → fetch API real
                // APIs:
                //   MX → api-sepomex.hckdrk.me   (SEPOMEX, sin token, CORS OK)
                //   US/CA/CO → api.zippopotam.us (GeoNames, sin token, CORS OK)
                // En producción → enrutar a /api/postal?cp=X&country=Y (PostalCodeController)
                // ══════════════════════════════════════════════════════════════════════════
                const PostalLookup = (() => {

                    const RUNTIME_CACHE = {};
                    const DEBOUNCE_MS   = 400;
                    const timers        = {};

                    const ZIPPOPOTAM_COUNTRIES = new Set([
                        'US','CA','GB','DE','FR','ES','IT','AU','NL','BR','IN','JP','AR','PT','CH','SE','NO','DK','FI','CO'
                    ]);

                    async function fetchMX(cp) {
                        const res = await fetch(`https://api-sepomex.hckdrk.me/query/info_cp/${cp}`, {
                            headers: { Accept: 'application/json' }
                        });
                        if (res.status === 404) throw new Error('CP no encontrado');
                        if (!res.ok) throw new Error(`SEPOMEX HTTP ${res.status}`);
                        const data  = await res.json();
                        const items = Array.isArray(data) ? data : (data.response || []);
                        if (!items.length) throw new Error('CP sin datos');
                        const first    = items[0];
                        const ciudad   = first.municipio || first.ciudad || '';
                        const estado   = first.estado || '';
                        const colonias = [...new Set(items.map(i => i.asentamiento).filter(Boolean))].slice(0, 6);
                        return { label: `${cp} · ${ciudad}, ${estado}, MX`, city: ciudad, state: estado, country: 'MX', colonias };
                    }

                    async function fetchIntl(cp, country) {
                        const res = await fetch(`https://api.zippopotam.us/${country.toLowerCase()}/${cp}`);
                        if (res.status === 404) throw new Error('ZIP no encontrado');
                        if (!res.ok) throw new Error(`Zippopotam HTTP ${res.status}`);
                        const data  = await res.json();
                        const place = data.places?.[0];
                        if (!place) throw new Error('ZIP sin datos');
                        const city  = place['place name'] || '';
                        const state = place['state'] || '';
                        const iso   = data['country abbreviation'] || country;
                        return { label: `${cp} · ${city}, ${state}, ${iso}`, city, state, country: iso, colonias: [] };
                    }

                    async function lookup(cp, country) {
                        cp = cp.trim();
                        if (!cp) throw new Error('empty');

                        // 1. Buscar en mock precargado
                        const mockKey = `${country}:${cp}`;
                        if (POSTAL_MOCK[mockKey]) return POSTAL_MOCK[mockKey];

                        // 2. Buscar en cache de runtime
                        if (RUNTIME_CACHE[mockKey]) return RUNTIME_CACHE[mockKey];

                        // 3. Validación básica antes de llamar API
                        if (country === 'MX' && cp.length !== 5) throw new Error('El CP debe tener 5 dígitos');
                        if (country === 'US' && cp.length < 4)   throw new Error('ZIP inválido');

                        // 4. Fetch API real
                        const result = country === 'MX'
                            ? await fetchMX(cp)
                            : ZIPPOPOTAM_COUNTRIES.has(country)
                                ? await fetchIntl(cp, country)
                                : (() => { throw new Error(`País ${country} no soportado`); })();

                        RUNTIME_CACHE[mockKey] = result;
                        return result;
                    }

                    function setStatus(prefix, state, text) {
                        const wrap = document.getElementById(`${prefix}_status`);
                        const span = document.getElementById(`${prefix}_location`);
                        wrap.className = `cp-status ${state}`;
                        span.textContent = text;
                    }

                    function setColonies(prefix, colonias) {
                        const el = document.getElementById(`${prefix}_colonies`);
                        if (!colonias?.length) { el.innerHTML = ''; return; }
                        el.innerHTML = colonias
                            .map(c => `<span class="cp-colony" title="${c}">${c}</span>`)
                            .join('');
                    }

                    function attachInput(zipId, countryId, prefix) {
                        const zipInput = document.getElementById(zipId);
                        const ctrySel  = document.getElementById(countryId);

                        async function doLookup() {
                            const cp      = zipInput.value.trim();
                            const country = ctrySel.value;
                            if (!cp) { setStatus(prefix, 'idle', 'Ingresa un código postal'); setColonies(prefix, []); return; }
                            setStatus(prefix, 'loading', 'Buscando…');
                            setColonies(prefix, []);
                            try {
                                const result = await lookup(cp, country);
                                setStatus(prefix, 'ok', `✓ ${result.label}`);
                                setColonies(prefix, result.colonias);
                            } catch (err) {
                                const msg = err.message === 'empty' ? '' : err.message;
                                setStatus(prefix, 'error', msg ? `⚠ ${msg}` : 'CP no encontrado');
                                setColonies(prefix, []);
                            }
                        }

                        zipInput.addEventListener('input', () => {
                            clearTimeout(timers[prefix]);
                            timers[prefix] = setTimeout(doLookup, DEBOUNCE_MS);
                        });
                        ctrySel.addEventListener('change', () => { if (zipInput.value.trim()) doLookup(); });
                        if (zipInput.value.trim()) doLookup();
                    }

                    return { attachInput, lookup };
                })();

                PostalLookup.attachInput('origin_zip',      'origin_country',      'origin');
                PostalLookup.attachInput('destination_zip', 'destination_country', 'destination');

                // ══════════════════════════════════════════════════════════════════════════
                // MÓDULO FX — Banxico SIE API
                // USE_PROXY = false → demo (Frankfurter/ECB, CORS abierto)
                // USE_PROXY = true  → producción (proxy Laravel, token server-side)
                // ══════════════════════════════════════════════════════════════════════════
                const FX = (() => {
                    const USE_PROXY = {{ app()->environment('production') ? 'true' : 'false' }};

                    const SERIES_META = {
                        SF43718: { label: 'USD / MXN', flag: '🇺🇸', desc: 'Fix Banxico' },
                        SF46410: { label: 'EUR / MXN', flag: '🇪🇺', desc: 'Euro' },
                        SF46407: { label: 'GBP / MXN', flag: '🇬🇧', desc: 'Libra esterlina' },
                        SF46406: { label: 'JPY / MXN', flag: '🇯🇵', desc: 'Yen (×100)' },
                        SF60632: { label: 'CAD / MXN', flag: '🇨🇦', desc: 'Dólar canadiense' },
                        SP68257: { label: 'UDIS',      flag: '🇲🇽', desc: 'Valor UDIS' },
                    };

                    let ratesCache = null, histCache = {}, chartInst = null, currentDays = 7, panelOpen = false;

                    async function fetchAllRates() {
                        if (USE_PROXY) {
                            const res = await fetch('/api/banxico/fx');
                            if (!res.ok) throw new Error(`HTTP ${res.status}`);
                            const d = await res.json();
                            if (!d.success) throw new Error(d.error);
                            return d.rates;
                        }
                        const res = await fetch('https://api.frankfurter.app/latest?from=MXN&to=USD,EUR,GBP,JPY,CAD');
                        if (!res.ok) throw new Error(`Frankfurter HTTP ${res.status}`);
                        const d = await res.json();
                        const [y, m, dy] = d.date.split('-');
                        const date = `${dy}/${m}/${y}`;
                        const inv = v => v ? parseFloat((1/v).toFixed(4)) : null;
                        return {
                            SF43718: { label:'USD/MXN Fix', value: inv(d.rates.USD), date },
                            SF46410: { label:'EUR/MXN',     value: inv(d.rates.EUR), date },
                            SF46407: { label:'GBP/MXN',     value: inv(d.rates.GBP), date },
                            SF46406: { label:'JPY/MXN',     value: d.rates.JPY ? parseFloat((d.rates.JPY/100).toFixed(4)) : null, date },
                            SF60632: { label:'CAD/MXN',     value: inv(d.rates.CAD), date },
                            SP68257: { label:'UDIS',        value: null, date },
                        };
                    }

                    async function fetchHistorico(days) {
                        const key = `hist_${days}`;
                        if (histCache[key]) return histCache[key];
                        const hasta = new Date(), desde = new Date();
                        desde.setDate(desde.getDate() - days);
                        const fmt = d => d.toISOString().split('T')[0];
                        if (USE_PROXY) {
                            const res = await fetch(`/api/banxico/historico/SF43718?desde=${fmt(desde)}&hasta=${fmt(hasta)}`);
                            const d = await res.json(); histCache[key] = d.datos || []; return histCache[key];
                        }
                        const res = await fetch(`https://api.frankfurter.app/${fmt(desde)}..${fmt(hasta)}?from=MXN&to=USD`);
                        if (!res.ok) throw new Error(`Frankfurter hist ${res.status}`);
                        const d = await res.json();
                        histCache[key] = Object.entries(d.rates).sort(([a],[b]) => a.localeCompare(b))
                            .map(([fecha, r]) => ({ fecha, value: r.USD ? parseFloat((1/r.USD).toFixed(4)) : null }));
                        return histCache[key];
                    }

                    function renderPill(rates) {
                        const usd = rates['SF43718'];
                        if (!usd?.value) return;
                        document.getElementById('fxRateDisplay').innerHTML = `<span class="fx-rate">$${usd.value.toFixed(4)}</span>`;
                        document.getElementById('fxDate').textContent = `Fix: ${usd.date}`;
                        document.getElementById('fxDot').classList.add('live');
                        document.getElementById('fxSource').textContent = USE_PROXY ? 'Banxico · Fix' : 'ECB ref.';
                        document.getElementById('fxPanelDate').textContent = usd.date;
                    }

                    function renderGrid(rates) {
                        document.getElementById('fxGrid').innerHTML = Object.entries(SERIES_META).map(([id, meta]) => {
                            const r = rates[id], val = r?.value;
                            const valStr = val
                                ? `<span class="fx-cell-val">${val.toFixed(4)}</span><span class="fx-cell-cur">MXN</span>`
                                : `<span class="fx-cell-val" style="color:var(--muted)">N/D</span>`;
                            return `<div class="fx-cell">
        <div class="fx-cell-label">${meta.flag} ${meta.label}</div>
        <div class="fx-cell-pair">${valStr}</div>
        <div class="fx-cell-date">${r?.date || '—'}</div>
      </div>`;
                        }).join('');
                    }

                    function renderChart(datos) {
                        const ctx = document.getElementById('fxChart').getContext('2d');
                        const labels = datos.map(d => {
                            const p = d.fecha.split('/');
                            return p.length === 3 && p[0].length === 4 ? `${p[2]}/${p[1]}` : `${p[0]}/${p[1]}`;
                        });
                        if (chartInst) chartInst.destroy();
                        chartInst = new Chart(ctx, {
                            type: 'line',
                            data: { labels, datasets: [{ data: datos.map(d => d.value), borderColor: '#1a3580', borderWidth: 1.5,
                                    fill: true, backgroundColor: 'rgba(26,53,128,.07)', pointRadius: 0, tension: 0.3 }] },
                            options: {
                                responsive: true, maintainAspectRatio: false, animation: { duration: 300 },
                                plugins: { legend: { display: false }, tooltip: {
                                        callbacks: { label: c => `$${c.parsed.y.toFixed(4)} MXN` },
                                        titleFont: { family: 'DM Mono' }, bodyFont: { family: 'DM Mono' },
                                    }},
                                scales: {
                                    x: { display: false },
                                    y: { display: true, grid: { color: '#f0f3f8' },
                                        ticks: { font: { family: 'DM Mono', size: 9 }, color: '#94a3b8',
                                            maxTicksLimit: 4, callback: v => `$${v.toFixed(2)}` } },
                                },
                            },
                        });
                    }

                    async function load(force = false) {
                        document.getElementById('fxRefreshBtn').classList.add('spinning');
                        try {
                            if (force) { ratesCache = null; histCache = {}; }
                            if (!ratesCache) ratesCache = await fetchAllRates();
                            renderPill(ratesCache);
                            if (panelOpen) { renderGrid(ratesCache); renderChart(await fetchHistorico(currentDays)); }
                        } catch(err) {
                            document.getElementById('fxRateDisplay').innerHTML =
                                `<span style="color:var(--orange);font-size:11px"><i class="fa-solid fa-triangle-exclamation"></i> No disponible</span>`;
                            document.getElementById('fxSource').textContent = 'Error';
                        } finally { document.getElementById('fxRefreshBtn').classList.remove('spinning'); }
                    }

                    async function togglePanel() {
                        panelOpen = !panelOpen;
                        document.getElementById('fxPill').classList.toggle('open', panelOpen);
                        document.getElementById('fxPanel').classList.toggle('open', panelOpen);
                        document.getElementById('fxPill').setAttribute('aria-expanded', panelOpen);
                        if (panelOpen) {
                            if (ratesCache) renderGrid(ratesCache);
                            renderChart(await fetchHistorico(currentDays));
                        }
                    }

                    async function changePeriod(days) {
                        currentDays = days;
                        document.querySelectorAll('.fx-hist-controls button').forEach(b => {
                            b.classList.toggle('active', parseInt(b.dataset.days) === days);
                        });
                        renderChart(await fetchHistorico(days));
                    }

                    document.addEventListener('click', e => {
                        if (!document.getElementById('fxWidget').contains(e.target) && panelOpen) togglePanel();
                    });
                    document.getElementById('fxPill').addEventListener('click', togglePanel);
                    document.getElementById('fxPill').addEventListener('keydown', e => {
                        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); togglePanel(); }
                    });
                    document.getElementById('fxRefreshBtn').addEventListener('click', e => {
                        e.stopPropagation(); load(true);
                    });
                    document.querySelectorAll('.fx-hist-controls button').forEach(btn => {
                        btn.addEventListener('click', e => { e.stopPropagation(); changePeriod(parseInt(btn.dataset.days)); });
                    });

                    return { load };
                })();

                FX.load();

            </script>


            <script>

                window.SENVIOS = {

                    csrfToken: '{{ csrf_token() }}',

                    quotesEndpoint: '{{ route("quotes.calculate") }}',

                    shipmentsUrl: '{{ route("shipments.create") }}'

                };

            </script>

    {{-- PEGA AQUÍ TODOS TUS SCRIPTS JS ACTUALES --}}

    @endpush
