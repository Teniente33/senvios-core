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
@endsection

@push('scripts')
<script>
'use strict';

const SENVIOS = {
    csrfToken: '{{ csrf_token() }}',
    quotesEndpoint: '{{ route("quotes.calculate") }}',
    shipmentsUrl: '{{ route("shipments.create") }}',
    useMockWhenApiFails: true
};

const FACTORS = { 'AAA':1.15,'AA':1.20,'A':1.25,'B+':1.35,'B':1.45,'C':1.50,'D':1.55,'M':1.10,'P':1.05,'H':1.80,'I':0 };
const LOGO_CLASS = { 'FedEx':'logo-fedex','DHL':'logo-dhl','UPS':'logo-ups','Estafeta':'logo-estafeta','ZR':'logo-zr','CopaCourier':'logo-copa','123 Vuela':'logo-vuela','Senvios':'logo-senvios' };
const POSTAL_MOCK = {
    'MX:62000': { label:'62000 · Cuernavaca, Morelos, MX', colonias:['Centro','Las Palmas','Vista Hermosa'] },
    'MX:06600': { label:'06600 · Cuauhtémoc, CDMX, MX', colonias:['Juárez','Zona Rosa','Cuauhtémoc'] },
    'MX:64000': { label:'64000 · Monterrey, Nuevo León, MX', colonias:['Centro','Obispado','Mitre'] },
    'MX:44100': { label:'44100 · Guadalajara, Jalisco, MX', colonias:['Centro','Americana','Lafayette'] },
    'MX:77500': { label:'77500 · Cancún, Quintana Roo, MX', colonias:['Centro','SM 22','SM 44'] },
    'US:77001': { label:'77001 · Houston, Texas, US', colonias:[] },
    'US:10001': { label:'10001 · New York, New York, US', colonias:[] },
    'US:90001': { label:'90001 · Los Angeles, California, US', colonias:[] },
    'PA:0801': { label:'0801 · Panamá, Panamá, PA', colonias:[] },
    'CU:10400': { label:'10400 · La Habana, Cuba, CU', colonias:[] }
};

let allQuotes = [];
let currentItems = [];
let currentView = 'list';
let currentFilter = 'all';
let currentSort = 'best';

const money = (value, currency = 'MXN') => new Intl.NumberFormat('es-MX', { style:'currency', currency }).format(Number(value || 0));
const n2 = value => Number(value || 0).toFixed(2);
const el = id => document.getElementById(id);

function formPayload(){
    return {
        origin_country: el('origin_country').value,
        origin_zip: el('origin_zip').value.trim(),
        destination_country: el('destination_country').value,
        destination_zip: el('destination_zip').value.trim(),
        length: Number(el('length').value || 0),
        width: Number(el('width').value || 0),
        height: Number(el('height').value || 0),
        weight: Number(el('weight').value || 0),
        declared_value: Number(el('declared_value').value || 0),
        pricing_code: el('pricing_code').value
    };
}

function validatePayload(p){
    const required = ['origin_zip','destination_zip','length','width','height','weight'];
    for (const key of required) if (!p[key] || p[key] <= 0) throw new Error('Completa origen, destino, peso y dimensiones.');
}

function calculateMockQuotes(p){
    const factor = FACTORS[p.pricing_code] ?? 1.55;
    const volumetric = (p.length * p.width * p.height) / 5000;
    const billable = Math.max(p.weight, volumetric);
    const isIntl = p.origin_country !== p.destination_country;
    const routeMultiplier = isIntl ? 1.55 : 1.00;
    const declared = Number(p.declared_value || 0);

    const baseRows = [
        { carrier:'123 Vuela', service:isIntl ? 'Carga aérea internacional personalizada' : 'Express nacional personalizado', mode:'Aéreo', eta:'24-48 h', eta_hours:36, base: isIntl ? 420 : 180, perKg: isIntl ? 92 : 42, badge:'Recomendado', badgeType:'best' },
        { carrier:'CopaCourier', service:'CopaCourier Internacional', mode:'Aéreo', eta:'2-4 días', eta_hours:72, base:520, perKg:118, badge:'Aéreo', badgeType:'air' },
        { carrier:'FedEx', service:isIntl ? 'International Priority' : 'Nacional Express', mode:'Aéreo', eta:isIntl ? '2-3 días' : '1-2 días', eta_hours:isIntl ? 60 : 30, base:isIntl ? 465 : 215, perKg:isIntl ? 105 : 48, badge:'Rápido', badgeType:'fast' },
        { carrier:'DHL', service:isIntl ? 'Express Worldwide' : 'Express Domestic', mode:'Aéreo', eta:isIntl ? '2-5 días' : '1-2 días', eta_hours:isIntl ? 84 : 28, base:isIntl ? 490 : 235, perKg:isIntl ? 112 : 52, badge:'Global', badgeType:'air' },
        { carrier:'UPS', service:isIntl ? 'Worldwide Saver' : 'Standard', mode:isIntl ? 'Aéreo' : 'Terrestre', eta:isIntl ? '3-5 días' : '2-4 días', eta_hours:isIntl ? 96 : 72, base:isIntl ? 440 : 165, perKg:isIntl ? 99 : 36, badge:'Balance', badgeType:'ground' },
        { carrier:'ZR', service:'Mensajería consolidada', mode:'Terrestre', eta:isIntl ? '5-8 días' : '2-5 días', eta_hours:isIntl ? 148 : 96, base:isIntl ? 330 : 125, perKg:isIntl ? 72 : 28, badge:'Económico', badgeType:'ground' },
        { carrier:'Estafeta', service:'Terrestre económico', mode:'Terrestre', eta:'3-6 días', eta_hours:120, base:145, perKg:31, badge:'Económico', badgeType:'ground' }
    ];

    return baseRows
        .filter(row => isIntl || row.carrier !== 'CopaCourier')
        .map((row, idx) => {
            const carrierCost = (row.base + (billable * row.perKg)) * routeMultiplier;
            const fuel = carrierCost * (row.mode === 'Aéreo' ? 0.18 : 0.12);
            const handling = row.carrier === '123 Vuela' ? 65 : 45;
            const insurance = declared > 0 ? Math.max(25, declared * 0.012) : 0;
            const customs = isIntl ? (row.carrier === 'CopaCourier' ? 185 : 135) : 0;
            const adjustments = fuel + handling + insurance + customs;
            const subtotal = carrierCost + adjustments;
            const salePrice = subtotal * factor;
            const iva = salePrice * 0.16;
            const total = salePrice + iva;
            return {
                id: `mock-${Date.now()}-${idx}`,
                carrier: row.carrier,
                logoClass: LOGO_CLASS[row.carrier] || 'logo-senvios',
                service: row.service,
                mode: row.mode,
                eta: row.eta,
                eta_hours: row.eta_hours,
                currency: 'MXN',
                real_weight: p.weight,
                volumetric_weight: volumetric,
                billable_weight: billable,
                base_cost: carrierCost,
                fuel_surcharge: fuel,
                handling_fee: handling,
                insurance_fee: insurance,
                customs_fee: customs,
                adjustments: adjustments,
                pricing_code: p.pricing_code,
                factor: factor,
                sale_price: salePrice,
                iva: iva,
                total: total,
                badge: row.badge,
                badgeType: row.badgeType,
                raw_response: { source:'mock', payload:p }
            };
        });
}

function normalizeApiResults(data, payload){
    const rows = Array.isArray(data) ? data : (data.results || data.quotes || []);
    return rows.map((q, idx) => {
        const carrier = q.carrier || q.carrier_name || q.name || 'Carrier';
        const total = Number(q.total ?? q.final_total ?? q.price ?? q.sale_price ?? 0);
        const salePrice = Number(q.sale_price ?? q.price_without_tax ?? (total ? total / 1.16 : 0));
        const iva = Number(q.iva ?? q.tax ?? (salePrice * 0.16));
        return {
            id: q.id || q.ulid || `api-${idx}`,
            carrier,
            logoClass: LOGO_CLASS[carrier] || 'logo-senvios',
            service: q.service || q.service_name || 'Servicio estándar',
            mode: q.mode || q.transport_mode || 'Aéreo',
            eta: q.eta || q.delivery_time || 'Por confirmar',
            eta_hours: Number(q.eta_hours || 999),
            currency: q.currency || 'MXN',
            real_weight: Number(q.real_weight ?? payload.weight),
            volumetric_weight: Number(q.volumetric_weight ?? ((payload.length * payload.width * payload.height) / 5000)),
            billable_weight: Number(q.billable_weight ?? Math.max(payload.weight, ((payload.length * payload.width * payload.height) / 5000))),
            base_cost: Number(q.base_cost ?? q.carrier_cost ?? 0),
            fuel_surcharge: Number(q.fuel_surcharge ?? 0),
            handling_fee: Number(q.handling_fee ?? 0),
            insurance_fee: Number(q.insurance_fee ?? 0),
            customs_fee: Number(q.customs_fee ?? 0),
            adjustments: Number(q.adjustments ?? q.surcharges ?? 0),
            pricing_code: q.pricing_code || payload.pricing_code,
            factor: Number(q.factor ?? FACTORS[payload.pricing_code] ?? 1.55),
            sale_price: salePrice,
            iva,
            total: total || (salePrice + iva),
            badge: q.badge || (carrier === '123 Vuela' ? 'Recomendado' : 'Disponible'),
            badgeType: q.badge_type || (carrier === '123 Vuela' ? 'best' : 'air'),
            raw_response: q
        };
    });
}

async function fetchQuotes(payload){
    const fd = new FormData();
    Object.entries(payload).forEach(([k,v]) => fd.append(k, v));
    const res = await fetch(SENVIOS.quotesEndpoint, {
        method:'POST',
        headers:{ 'X-CSRF-TOKEN': SENVIOS.csrfToken, 'Accept':'application/json' },
        body: fd
    });
    if (!res.ok) throw new Error(`API de cotización HTTP ${res.status}`);
    return normalizeApiResults(await res.json(), payload);
}

function filterItems(items){
    let out = [...items];
    if (currentFilter === 'air') out = out.filter(q => q.mode === 'Aéreo');
    if (currentFilter === 'ground') out = out.filter(q => q.mode === 'Terrestre');
    if (currentFilter === 'vuela') out = out.filter(q => q.carrier === '123 Vuela');
    if (currentFilter === 'copa') out = out.filter(q => q.carrier === 'CopaCourier');
    if (currentFilter === 'cheap') out = out.sort((a,b) => a.total - b.total).slice(0,1);
    return out;
}

function sortItems(items){
    const out = [...items];
    if (currentSort === 'price') out.sort((a,b) => a.total - b.total);
    if (currentSort === 'time') out.sort((a,b) => a.eta_hours - b.eta_hours);
    if (currentSort === 'carrier') out.sort((a,b) => a.carrier.localeCompare(b.carrier));
    if (currentSort === 'best') out.sort((a,b) => {
        if (a.carrier === '123 Vuela' && b.carrier !== '123 Vuela') return -1;
        if (b.carrier === '123 Vuela' && a.carrier !== '123 Vuela') return 1;
        return (a.total + (a.eta_hours * 3)) - (b.total + (b.eta_hours * 3));
    });
    return out;
}

function renderMetrics(items){
    if (!items.length) return;
    const sortedPrice = [...items].sort((a,b) => a.total - b.total);
    const sortedTime = [...items].sort((a,b) => a.eta_hours - b.eta_hours);
    const diff = sortedPrice.length > 1 ? sortedPrice[sortedPrice.length - 1].total - sortedPrice[0].total : 0;
    el('metricCarriers').textContent = new Set(items.map(q => q.carrier)).size;
    el('metricBillable').textContent = `${n2(items[0].billable_weight)} kg`;
    el('metricBestPrice').textContent = money(sortedPrice[0].total, sortedPrice[0].currency);
    el('metricFastest').textContent = sortedTime[0].eta;
    el('metricSavings').textContent = money(diff, sortedPrice[0].currency);
}

function renderQuotes(){
    currentItems = sortItems(filterItems(allQuotes));
    el('totalResults').textContent = `${currentItems.length} resultados`;
    renderMetrics(allQuotes);
    const results = el('results');
    results.className = currentView === 'cards' ? 'results-list results-cards' : 'results-list';
    if (!currentItems.length) {
        results.innerHTML = `<div class="empty-state"><i class="fa-solid fa-filter-circle-xmark"></i><h3 style="color:var(--sv-navy);font-weight:950">Sin resultados para este filtro</h3><p>Cambia el filtro o vuelve a cotizar.</p></div>`;
        el('compareBody').innerHTML = '';
        return;
    }
    results.innerHTML = currentItems.map((q, idx) => `
        <article class="rate-row">
            <div class="carrier-box">
                <div class="rate-logo ${q.logoClass}">${q.carrier.substring(0,8)}</div>
                <div><strong>${q.carrier}</strong><div class="muted-txt">${q.mode} · ${q.badge}</div></div>
            </div>
            <div class="service-box"><strong>${q.service}</strong><div class="muted-txt">ETA ${q.eta}</div></div>
            <div><span class="mini-label">Peso</span><strong class="numeric">${n2(q.billable_weight)} kg</strong><div class="muted-txt">Real ${n2(q.real_weight)} / Vol ${n2(q.volumetric_weight)}</div></div>
            <div><span class="mini-label">Costo carrier</span><strong class="numeric">${money(q.base_cost,q.currency)}</strong></div>
            <div><span class="mini-label">Recargos</span><strong class="numeric">${money(q.adjustments,q.currency)}</strong></div>
            <div><span class="mini-label">Factor</span><strong class="numeric">${q.pricing_code} × ${Number(q.factor).toFixed(2)}</strong></div>
            <div><span class="mini-label">Total</span><div class="total-price">${money(q.total,q.currency)}</div><div class="muted-txt">IVA ${money(q.iva,q.currency)}</div></div>
            <div>
                <button class="create-btn" type="button" data-create="${idx}"><i class="fa-solid fa-box-open"></i> Crear envío</button>
                <button class="detail-btn" type="button" data-detail="${idx}"><i class="fa-solid fa-circle-info"></i> Ver detalle</button>
            </div>
        </article>`).join('');

    document.querySelectorAll('[data-create]').forEach(btn => btn.addEventListener('click', () => createShipment(currentItems[Number(btn.dataset.create)])));
    document.querySelectorAll('[data-detail]').forEach(btn => btn.addEventListener('click', () => showDetail(currentItems[Number(btn.dataset.detail)])));
    renderComparison(currentItems);
}

function renderComparison(items){
    el('compareBody').innerHTML = items.map((q, idx) => `
        <tr>
            <td><span class="rate-logo ${q.logoClass}" style="width:48px;height:28px;font-size:9px;display:inline-flex;margin-right:8px">${q.carrier.substring(0,3)}</span>${q.carrier}</td>
            <td>${q.service}</td><td>${q.mode}</td><td>${q.eta}</td>
            <td>${n2(q.billable_weight)} kg</td>
            <td>${money(q.base_cost,q.currency)}</td><td>${money(q.adjustments,q.currency)}</td>
            <td>${q.pricing_code} × ${Number(q.factor).toFixed(2)}</td>
            <td class="td-price">${money(q.total,q.currency)}</td>
            <td><button class="create-btn" style="padding:8px 10px" type="button" data-cmp-create="${idx}">Crear Envio</button></td>
        </tr>`).join('');
    document.querySelectorAll('[data-cmp-create]').forEach(btn => btn.addEventListener('click', () => createShipment(items[Number(btn.dataset.cmpCreate)])));
}

function showSections(){ ['resultToolbar','quoteMetrics','quickFilters','compareBox'].forEach(id => el(id).style.display = ''); }
function setLoading(text){ el('loadingText').textContent = text || 'Consultando carriers…'; el('loadingOverlay').style.display = 'flex'; }
function hideLoading(){ el('loadingOverlay').style.display = 'none'; }
function toast(msg, error=false){ const t=el('toastMsg'); t.textContent=msg; t.className='toast-msg' + (error?' error':''); t.style.display='block'; setTimeout(()=>t.style.display='none',3400); }

function showDetail(q){
    el('detailTitle').textContent = `${q.carrier} · ${q.service}`;
    el('detailSubtitle').textContent = `${q.mode} · ${q.eta} · ${q.pricing_code}`;
    el('detailContent').innerHTML = `
        <div class="detail-grid">
            <div class="detail-item"><span>Peso real</span><strong>${n2(q.real_weight)} kg</strong></div>
            <div class="detail-item"><span>Peso volumétrico</span><strong>${n2(q.volumetric_weight)} kg</strong></div>
            <div class="detail-item"><span>Peso cobrable</span><strong>${n2(q.billable_weight)} kg</strong></div>
            <div class="detail-item"><span>Costo carrier</span><strong>${money(q.base_cost,q.currency)}</strong></div>
            <div class="detail-item"><span>Combustible</span><strong>${money(q.fuel_surcharge,q.currency)}</strong></div>
            <div class="detail-item"><span>Manejo</span><strong>${money(q.handling_fee,q.currency)}</strong></div>
            <div class="detail-item"><span>Seguro</span><strong>${money(q.insurance_fee,q.currency)}</strong></div>
            <div class="detail-item"><span>Aduana / liberación</span><strong>${money(q.customs_fee,q.currency)}</strong></div>
            <div class="detail-item"><span>Subtotal venta</span><strong>${money(q.sale_price,q.currency)}</strong></div>
            <div class="detail-item"><span>IVA</span><strong>${money(q.iva,q.currency)}</strong></div>
            <div class="detail-item" style="grid-column:1/-1;background:#f0fdf4"><span>Total cliente</span><strong style="font-size:24px;color:var(--sv-green)">${money(q.total,q.currency)}</strong></div>
        </div>
        <button class="create-btn" style="margin-top:16px" type="button" id="modalCreate"><i class="fa-solid fa-box-open"></i> Crear envío con esta tarifa</button>`;
    el('modalCreate').addEventListener('click', () => createShipment(q));
    el('detailModal').style.display = 'flex';
}

function createShipment(q){
    sessionStorage.setItem('senvios_selected_quote', JSON.stringify(q));
    toast(`Tarifa seleccionada: ${q.carrier} · ${money(q.total,q.currency)}`);
    // Cuando tengas controlador listo, descomenta:
    // window.location.href = `${SENVIOS.shipmentsUrl}?quote_id=${encodeURIComponent(q.id)}`;
}

function updatePostal(prefix){
    const country = el(`${prefix}_country`).value;
    const zip = el(`${prefix}_zip`).value.trim();
    const status = el(`${prefix}_status`), loc = el(`${prefix}_location`), cols = el(`${prefix}_colonies`);
    const key = `${country}:${zip}`;
    if (!zip) { status.className='cp-status idle'; loc.textContent='Ingresa código postal'; cols.innerHTML=''; return; }
    if (POSTAL_MOCK[key]) {
        status.className='cp-status ok'; loc.textContent = `✓ ${POSTAL_MOCK[key].label}`;
        cols.innerHTML = (POSTAL_MOCK[key].colonias || []).map(c => `<span class="cp-colony">${c}</span>`).join('');
    } else {
        status.className='cp-status idle'; loc.textContent = `${zip} · ${country} · pendiente de validar`; cols.innerHTML='';
    }
}

el('quoteForm').addEventListener('submit', async e => {
    e.preventDefault();
    const btn = el('btnCotizar');
    try {
        const payload = formPayload();
        validatePayload(payload);
        btn.disabled = true; setLoading('Consultando 123 Vuela, CopaCourier y carriers…');
        try {
            allQuotes = await fetchQuotes(payload);
            if (!allQuotes.length) throw new Error('La API no devolvió tarifas.');
        } catch(apiError) {
            if (!SENVIOS.useMockWhenApiFails) throw apiError;
            console.warn('[Senvios] API no disponible, usando mock:', apiError);
            await new Promise(r => setTimeout(r, 650));
            allQuotes = calculateMockQuotes(payload);
            toast('Mostrando tarifas demo porque la API aún no respondió.');
        }
        showSections(); currentFilter='all'; document.querySelectorAll('.filter-btn').forEach(b => b.classList.toggle('active', b.dataset.filter === 'all'));
        renderQuotes();
        el('resultToolbar').scrollIntoView({behavior:'smooth',block:'start'});
    } catch(err) { toast(err.message, true); }
    finally { hideLoading(); btn.disabled = false; }
});

el('sortBy').addEventListener('change', e => { currentSort = e.target.value; renderQuotes(); });
el('btnList').addEventListener('click', () => { currentView='list'; el('btnList').classList.add('active'); el('btnCards').classList.remove('active'); renderQuotes(); });
el('btnCards').addEventListener('click', () => { currentView='cards'; el('btnCards').classList.add('active'); el('btnList').classList.remove('active'); renderQuotes(); });
el('btnReset').addEventListener('click', () => { allQuotes=[]; currentItems=[]; ['resultToolbar','quoteMetrics','quickFilters','compareBox'].forEach(id => el(id).style.display='none'); el('results').innerHTML='<div class="empty-state"><i class="fa-solid fa-route"></i><h3 style="color:var(--sv-navy);font-weight:950;margin:0 0 6px">Sin resultados todavía</h3><p>Captura los datos del paquete y presiona <strong>Cotizar</strong>.</p></div>'; });

document.querySelectorAll('.filter-btn').forEach(btn => btn.addEventListener('click', () => { currentFilter=btn.dataset.filter; document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active')); btn.classList.add('active'); renderQuotes(); }));
document.querySelectorAll('.compare-table th[data-sort]').forEach(th => th.addEventListener('click', () => { currentSort = th.dataset.sort === 'eta_hours' ? 'time' : (th.dataset.sort === 'total' ? 'price' : th.dataset.sort); el('sortBy').value = currentSort === 'eta_hours' ? 'time' : currentSort; renderQuotes(); }));
['origin','destination'].forEach(prefix => { el(`${prefix}_zip`).addEventListener('input', () => updatePostal(prefix)); el(`${prefix}_country`).addEventListener('change', () => updatePostal(prefix)); updatePostal(prefix); });
el('closeDetail').addEventListener('click', () => el('detailModal').style.display='none');
el('detailModal').addEventListener('click', e => { if (e.target.id === 'detailModal') el('detailModal').style.display='none'; });
</script>
@endpush
