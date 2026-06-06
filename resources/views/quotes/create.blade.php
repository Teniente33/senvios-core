    @extends('layouts.app')

    @section('content')
    <div class="container-fluid py-4">
        <style>
            :root{
                --sv-navy:#081c3a;
                --sv-blue:#123b78;
                --sv-green:#7DAB3C;
                --sv-green-2:#9ACA3C;
                --sv-orange:#ff6b00;
                --sv-muted:#64748b;
                --sv-line:#e7edf5;
                --sv-soft:#f6f9fc;
                --sv-danger:#dc2626;
                --sv-warning:#f59e0b;
                --sv-success:#16a34a;
            }

            .quote-page{max-width:1480px;margin:0 auto;padding:24px;}
            .quote-head{display:flex;justify-content:space-between;align-items:center;gap:24px;margin-bottom:28px;flex-wrap:wrap;}
            .quote-head h1{font-size:52px;font-weight:900;color:var(--sv-navy);margin:0;letter-spacing:-1px;}
            .quote-head p{color:var(--sv-muted);margin:8px 0 0;font-size:16px;}
            .eyebrow{color:var(--sv-orange);font-size:12px;letter-spacing:4px;text-transform:uppercase;font-weight:800;}
            .quote-box,.compare-box,.detail-box{background:#fff;border-radius:24px;padding:28px;border:1px solid var(--sv-line);box-shadow:0 10px 25px rgba(15,23,42,.045);margin-bottom:24px;}
            .quote-section-title{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:18px;}
            .quote-section-title h3{margin:0;color:var(--sv-navy);font-weight:900;font-size:20px;}
            .quote-section-title small{color:var(--sv-muted);}

            .view-toggle{display:flex;gap:10px;align-items:center;flex-wrap:wrap;}
            .view-toggle button,.secondary-btn{border:1px solid #dbe5f0;background:#fff;border-radius:14px;padding:12px 18px;font-weight:800;color:var(--sv-muted);transition:.2s;}
            .view-toggle button.active,.secondary-btn:hover{background:var(--sv-navy);color:#fff;border-color:var(--sv-navy);}

            .location-grid{display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-bottom:22px;}
            .location-card{border:1px solid #edf2f7;border-radius:22px;padding:22px;background:linear-gradient(180deg,#fff,#fbfdff);}
            .location-card label,.field label{display:block;margin-bottom:9px;font-size:12px;font-weight:900;letter-spacing:1px;text-transform:uppercase;color:#334155;}
            .inline-fields{display:grid;grid-template-columns:150px 1fr;gap:12px;}
            input,select{width:100%;height:52px;border-radius:16px;border:1.5px solid #dce8d2;padding:0 16px;background:#fff;transition:.2s;font-weight:700;color:#0f172a;}
            input:focus,select:focus{outline:none;border-color:var(--sv-green-2);box-shadow:0 0 0 4px rgba(154,202,60,.14);}
            .package-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:16px;align-items:end;}
            .action-cell{display:flex;align-items:end;}
            .primary-btn{width:100%;height:52px;border:none;border-radius:16px;background:linear-gradient(135deg,var(--sv-navy),var(--sv-blue));color:#fff;font-weight:900;transition:.2s;box-shadow:0 12px 22px rgba(8,28,58,.18);}
            .primary-btn:hover{transform:translateY(-1px);box-shadow:0 16px 28px rgba(8,28,58,.22);}
            .primary-btn:disabled{opacity:.65;cursor:not-allowed;transform:none;}

            .cp-status{margin-top:12px;min-height:31px;display:flex;align-items:center;gap:8px;font-size:13px;font-weight:800;color:var(--sv-muted);}
            .cp-status.ok{color:var(--sv-success)} .cp-status.error{color:var(--sv-danger)} .cp-status.loading{color:var(--sv-warning)}
            .cp-spin{display:none;width:14px;height:14px;border:2px solid #e2e8f0;border-top-color:var(--sv-green);border-radius:50%;animation:spin .7s linear infinite;}
            .cp-status.loading .cp-spin{display:block;}
            .cp-colonies{display:flex;gap:6px;flex-wrap:wrap;}
            .cp-colony{background:#f1f5f9;color:#334155;border-radius:999px;padding:5px 10px;font-size:11px;font-weight:800;}
            @keyframes spin{to{transform:rotate(360deg)}}

            .result-toolbar{display:flex;justify-content:space-between;align-items:center;gap:14px;background:#fff;border:1px solid var(--sv-line);border-radius:20px;padding:16px 18px;margin-bottom:18px;flex-wrap:wrap;}
            .result-toolbar strong{color:var(--sv-navy);}
            .quote-metrics{display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-bottom:20px;}
            .metric-card{background:#fff;border:1px solid var(--sv-line);border-radius:20px;padding:20px;}
            .metric-card span{display:block;color:var(--sv-muted);font-size:12px;font-weight:900;letter-spacing:1px;text-transform:uppercase;margin-bottom:8px;}
            .metric-card strong{font-size:26px;color:var(--sv-navy);font-weight:950;}
            .quick-filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;}
            .filter-btn{border:none;background:#f1f5f9;padding:10px 18px;border-radius:999px;font-weight:900;color:#334155;transition:.2s;}
            .filter-btn.active,.filter-btn:hover{background:var(--sv-navy);color:#fff;}

            .results-list{display:flex;flex-direction:column;gap:14px;margin-bottom:24px;}
            .rate-row{display:grid;grid-template-columns:1.4fr 1.4fr .95fr .9fr .9fr .9fr .95fr 160px;gap:16px;align-items:center;background:#fff;border:1px solid var(--sv-line);border-radius:24px;padding:20px;box-shadow:0 8px 20px rgba(15,23,42,.035);transition:.18s;}
            .rate-row:hover{transform:translateY(-2px);box-shadow:0 14px 32px rgba(15,23,42,.08);border-color:#d3e2f2;}
            .carrier-box{display:flex;align-items:center;gap:14px;min-width:0;}
            .rate-logo{width:64px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:950;font-size:11px;letter-spacing:.4px;box-shadow:inset 0 -12px 18px rgba(0,0,0,.12);}
            .logo-fedex{background:linear-gradient(135deg,#4d148c,#ff6600)} .logo-dhl{background:linear-gradient(135deg,#ffcc00,#d40511);color:#111}
            .logo-ups{background:linear-gradient(135deg,#351c15,#ffb500)} .logo-estafeta{background:linear-gradient(135deg,#e30613,#7a0011)}
            .logo-zr{background:linear-gradient(135deg,#0f766e,#22c55e)} .logo-copa{background:linear-gradient(135deg,#0032a0,#00a3e0)}
            .logo-vuela{background:linear-gradient(135deg,var(--sv-navy),var(--sv-green))} .logo-senvios{background:linear-gradient(135deg,#111827,#64748b)}
            .muted-txt{color:var(--sv-muted);font-size:12px;font-weight:700;margin-top:3px;}
            .service-box strong,.carrier-box strong{color:var(--sv-navy);font-size:15px;}
            .mini-label{display:block;color:var(--sv-muted);font-size:11px;font-weight:900;text-transform:uppercase;letter-spacing:.7px;margin-bottom:4px;}
            .numeric{font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;font-weight:900;color:#0f172a;}
            .price{font-size:24px;color:var(--sv-navy);font-weight:950;white-space:nowrap;}
            .total-price{font-size:26px;color:var(--sv-green);font-weight:950;white-space:nowrap;}
            .badge{display:inline-flex;align-items:center;gap:6px;padding:7px 11px;border-radius:999px;font-size:11px;font-weight:950;white-space:nowrap;}
            .badge.best{background:#e9f8d7;color:#3f6212}.badge.fast{background:#dbeafe;color:#1d4ed8}.badge.air{background:#e0f2fe;color:#0369a1}.badge.ground{background:#f1f5f9;color:#334155}.badge.warning{background:#fff7ed;color:#c2410c}
            .create-btn{border:none;border-radius:14px;background:var(--sv-green);color:#fff;font-weight:950;padding:12px 14px;width:100%;transition:.2s;}
            .create-btn:hover{background:#66972f;transform:translateY(-1px);}
            .detail-btn{border:1px solid #dbe5f0;background:#fff;color:var(--sv-navy);font-weight:900;border-radius:14px;padding:12px 14px;width:100%;margin-top:8px;}

            .results-cards{display:grid;grid-template-columns:repeat(3,1fr);}
            .results-cards .rate-row{grid-template-columns:1fr;gap:12px;}
            .results-cards .rate-row .total-price{font-size:32px;}

            .compare-head{display:flex;justify-content:space-between;align-items:center;gap:14px;margin-bottom:16px;}
            .compare-head h3{margin:0;color:var(--sv-navy);font-weight:950;}
            .table-responsive{overflow:auto;}
            .compare-table{width:100%;border-collapse:separate;border-spacing:0;min-width:1050px;}
            .compare-table th{font-weight:950;color:var(--sv-navy);background:#f8fafc;border-bottom:1px solid var(--sv-line);padding:14px;text-align:left;font-size:12px;text-transform:uppercase;letter-spacing:.8px;cursor:pointer;}
            .compare-table td{border-bottom:1px solid var(--sv-line);padding:14px;vertical-align:middle;font-size:13px;}
            .td-price{font-weight:950;color:var(--sv-green);font-size:15px;white-space:nowrap;}

            .empty-state{border:2px dashed #dbe5f0;border-radius:24px;background:#fff;padding:36px;text-align:center;color:var(--sv-muted);margin-bottom:24px;}
            .empty-state i{font-size:38px;color:#cbd5e1;margin-bottom:10px;}
            .loading-overlay{position:fixed;inset:0;background:rgba(8,28,58,.22);display:none;align-items:center;justify-content:center;z-index:9999;backdrop-filter:blur(4px);}
            .loading-card{background:#fff;border-radius:24px;padding:26px 32px;box-shadow:0 20px 60px rgba(0,0,0,.18);display:flex;align-items:center;gap:14px;color:var(--sv-navy);font-weight:950;}
            .toast-msg{position:fixed;right:22px;bottom:22px;background:var(--sv-navy);color:#fff;border-radius:16px;padding:14px 18px;font-weight:900;box-shadow:0 20px 40px rgba(0,0,0,.18);display:none;z-index:10000;max-width:420px;}
            .toast-msg.error{background:var(--sv-danger);}

            .modal-backdrop-sv{position:fixed;inset:0;background:rgba(15,23,42,.45);display:none;align-items:center;justify-content:center;z-index:9998;padding:20px;}
            .modal-card-sv{width:min(760px,100%);background:#fff;border-radius:26px;padding:26px;box-shadow:0 28px 80px rgba(0,0,0,.22);max-height:90vh;overflow:auto;}
            .modal-head-sv{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-bottom:18px;}
            .modal-head-sv h3{color:var(--sv-navy);font-weight:950;margin:0;}
            .x-btn{border:none;background:#f1f5f9;border-radius:12px;width:40px;height:40px;font-weight:950;color:var(--sv-navy);}
            .detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
            .detail-item{background:#f8fafc;border:1px solid var(--sv-line);border-radius:16px;padding:14px;}
            .detail-item span{display:block;color:var(--sv-muted);font-size:11px;font-weight:900;text-transform:uppercase;letter-spacing:.7px;margin-bottom:4px;}
            .detail-item strong{color:var(--sv-navy);font-size:15px;}

            @media(max-width:1200px){.package-grid{grid-template-columns:repeat(3,1fr)}.rate-row{grid-template-columns:1fr 1fr 1fr}.quote-metrics{grid-template-columns:repeat(3,1fr)}.results-cards{grid-template-columns:repeat(2,1fr)}}
            @media(max-width:900px){.location-grid{grid-template-columns:1fr}.quote-head h1{font-size:40px}.quote-metrics{grid-template-columns:1fr 1fr}.results-cards{grid-template-columns:1fr}.rate-row{grid-template-columns:1fr}.detail-grid{grid-template-columns:1fr}}
            @media(max-width:640px){.quote-page{padding:10px}.quote-box,.compare-box{padding:18px}.package-grid{grid-template-columns:1fr}.inline-fields{grid-template-columns:1fr}.quote-metrics{grid-template-columns:1fr}.result-toolbar{align-items:stretch}.result-toolbar select{width:100%}}
        </style>

        <div class="quote-page">
            <div class="quote-head">
                <div>
                    <div class="eyebrow">// SENVIOS RATE ENGINE</div>
                    <h1>Cotizar envío</h1>
                    <p>Compara 123 Vuela, CopaCourier y carriers integrados con cálculo de recargos, factor comercial e IVA.</p>
                </div>
                <div class="view-toggle">
                    <button id="btnList" class="active" type="button"><i class="fa-solid fa-list"></i> Lista</button>
                    <button id="btnCards" type="button"><i class="fa-solid fa-grip"></i> Cards</button>
                    <button id="btnReset" type="button" class="secondary-btn"><i class="fa-solid fa-rotate-left"></i> Limpiar</button>
                </div>
            </div>

            <section class="quote-box">
                <div class="quote-section-title">
                    <h3><i class="fa-solid fa-calculator" style="color:var(--sv-green)"></i> Datos de cotización</h3>
                    <small>El motor cobra el mayor entre peso real y volumétrico.</small>
                </div>

                <form id="quoteForm" method="POST" action="{{ route('quotes.calculate') }}" novalidate>
                    @csrf
                    <div class="location-grid">
                        <div class="location-card">
                            <label><i class="fa-solid fa-location-dot" style="color:var(--sv-green)"></i> Origen</label>
                            <div class="inline-fields">
                                <select id="origin_country" name="origin_country">
                                    <option value="MX" selected>🇲🇽 México</option>
                                    <option value="US">🇺🇸 Estados Unidos</option>
                                    <option value="CA">🇨🇦 Canadá</option>
                                    <option value="CO">🇨🇴 Colombia</option>
                                    <option value="PA">🇵🇦 Panamá</option>
                                </select>
                                <input id="origin_zip" name="origin_zip" value="62000" placeholder="Código postal" maxlength="12" autocomplete="off" required>
                            </div>
                            <div class="cp-status idle" id="origin_status"><div class="cp-spin"></div><span id="origin_location">62000 · Cuernavaca, Morelos, MX</span></div>
                            <div class="cp-colonies" id="origin_colonies"></div>
                        </div>

                        <div class="location-card">
                            <label><i class="fa-solid fa-flag-checkered" style="color:var(--sv-orange)"></i> Destino</label>
                            <div class="inline-fields">
                                <select id="destination_country" name="destination_country">
                                    <option value="US" selected>🇺🇸 Estados Unidos</option>
                                    <option value="MX">🇲🇽 México</option>
                                    <option value="CA">🇨🇦 Canadá</option>
                                    <option value="CO">🇨🇴 Colombia</option>
                                    <option value="PA">🇵🇦 Panamá</option>
                                    <option value="CU">🇨🇺 Cuba</option>
                                </select>
                                <input id="destination_zip" name="destination_zip" value="77001" placeholder="Código postal" maxlength="12" autocomplete="off" required>
                            </div>
                            <div class="cp-status idle" id="destination_status"><div class="cp-spin"></div><span id="destination_location">77001 · Houston, Texas, US</span></div>
                            <div class="cp-colonies" id="destination_colonies"></div>
                        </div>
                    </div>

                    <div class="package-grid">
                        <div class="field"><label>Largo cm</label><input id="length" name="length" type="number" value="30" min="1" max="300" step="0.01" required></div>
                        <div class="field"><label>Ancho cm</label><input id="width" name="width" type="number" value="20" min="1" max="300" step="0.01" required></div>
                        <div class="field"><label>Alto cm</label><input id="height" name="height" type="number" value="15" min="1" max="300" step="0.01" required></div>
                        <div class="field"><label>Peso kg</label><input id="weight" name="weight" type="number" value="5" min="0.1" max="500" step="0.01" required></div>
                        <div class="col-md-4">
                            <label class="form-label">
                                Tipo de Envío
                            </label>

                            <select
                                name="package_type"
                                id="package_type"
                                class="form-select"
                                required>

                                <option value="">
                                    Seleccione...
                                </option>

                                <option value="envelope">
                                    Sobre / Documento
                                </option>

                                <option value="box">
                                    Paquete / Caja
                                </option>

                                <option value="pallet">
                                    Tarima
                                </option>

                                <option value="other">
                                    Otro
                                </option>

                            </select>
                        </div>
                        <div class="field"><label>Valor declarado</label><input id="declared_value" name="declared_value" type="number" value="200" min="0" step="0.01"></div>
                        <div class="field"><label>Factor</label>
                            <select id="pricing_code" name="pricing_code">
                                <option value="D" selected>D Público</option><option value="C">C Corporativo</option><option value="B">B Business</option><option value="B+">B+ Business Plus</option><option value="A">A Preferente</option><option value="AA">AA Alto Volumen</option><option value="AAA">AAA Estratégico</option><option value="H">H High Priority</option><option value="M">M Marketing</option><option value="P">P Promoción</option>
                            </select>
                        </div>
                        <div class="action-cell"><button type="submit" id="btnCotizar" class="primary-btn"><i class="fa-solid fa-bolt"></i> Cotizar</button></div>
                    </div>
                </form>
            </section>

            <section class="result-toolbar" id="resultToolbar" style="display:none">
                <div><strong id="totalResults">0 resultados</strong><span style="color:var(--sv-muted)"> · ordenados por mejor opción</span></div>
                <select id="sortBy" style="max-width:260px">
                    <option value="best">⭐ Mejor opción</option>
                    <option value="price">💰 Menor precio</option>
                    <option value="time">⚡ Menor tiempo</option>
                    <option value="carrier">🚚 Carrier</option>
                </select>
            </section>

            <div class="quote-metrics" id="quoteMetrics" style="display:none">
                <div class="metric-card"><span>Carriers activos</span><strong id="metricCarriers">—</strong></div>
                <div class="metric-card"><span>Peso cobrable</span><strong id="metricBillable">—</strong></div>
                <div class="metric-card"><span>Mejor precio</span><strong id="metricBestPrice">—</strong></div>
                <div class="metric-card"><span>Más rápido</span><strong id="metricFastest">—</strong></div>
                <div class="metric-card"><span>Diferencia</span><strong id="metricSavings">—</strong></div>
            </div>

            <div class="quick-filters" id="quickFilters" style="display:none">
                <button class="filter-btn active" type="button" data-filter="all">Todos</button>
                <button class="filter-btn" type="button" data-filter="air"><i class="fa-solid fa-plane"></i> Aéreo</button>
                <button class="filter-btn" type="button" data-filter="ground"><i class="fa-solid fa-truck"></i> Terrestre</button>
                <button class="filter-btn" type="button" data-filter="vuela">123 Vuela</button>
                <button class="filter-btn" type="button" data-filter="copa">CopaCourier</button>
                <button class="filter-btn" type="button" data-filter="cheap"><i class="fa-solid fa-tag"></i> Más barato</button>
            </div>

            <section id="results" class="results-list">
                <div class="empty-state">
                    <i class="fa-solid fa-route"></i>
                    <h3 style="color:var(--sv-navy);font-weight:950;margin:0 0 6px">Sin resultados todavía</h3>
                    <p>Captura los datos del paquete y presiona <strong>Cotizar</strong>.</p>
                </div>
            </section>

            <section class="compare-box" id="compareBox" style="display:none">
                <div class="compare-head">
                    <h3><i class="fa-solid fa-table-list" style="color:var(--sv-blue)"></i> Comparativa rápida</h3>
                    <small>Clic en encabezados para ordenar</small>
                </div>
                <div class="table-responsive">
                    <table class="compare-table">
                        <thead>
                            <tr>
                                <th data-sort="carrier">Carrier <i class="fa-solid fa-sort"></i></th>
                                <th data-sort="service">Servicio <i class="fa-solid fa-sort"></i></th>
                                <th data-sort="mode">Modalidad <i class="fa-solid fa-sort"></i></th>
                                <th data-sort="eta_hours">ETA <i class="fa-solid fa-sort"></i></th>
                                <th>Peso</th>
                                <th>Costo carrier</th>
                                <th>Recargos</th>
                                <th>Factor</th>
                                <th data-sort="total">Total <i class="fa-solid fa-sort"></i></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="compareBody"></tbody>
                    </table>
                </div>
            </section>
        </div>

        <div class="loading-overlay" id="loadingOverlay"><div class="loading-card"><div class="cp-spin" style="display:block;width:22px;height:22px"></div><span id="loadingText">Consultando carriers…</span></div></div>
        <div class="toast-msg" id="toastMsg"></div>

        <div class="modal-backdrop-sv" id="detailModal">
            <div class="modal-card-sv">
                <div class="modal-head-sv">
                    <div><h3 id="detailTitle">Detalle de cotización</h3><p id="detailSubtitle" style="margin:6px 0 0;color:var(--sv-muted)"></p></div>
                    <button type="button" class="x-btn" id="closeDetail">×</button>
                </div>
                <div id="detailContent"></div>
            </div>
        </div>
    </div>
    <script>
        window.SENVIOS = {
            csrfToken: '{{ csrf_token() }}',
            quotesEndpoint: '{{ route("quotes.calculate") }}',
            shipmentsUrl: '{{ route("shipments.create") }}',
            useMockWhenApiFails: true
        };
    </script>
    @endsection


