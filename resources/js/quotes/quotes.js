function pageReady() {

    return document.getElementById(
        'quoteForm'
    );

}
const SENVIOS =
    window.SENVIOS || {};

window.quoteModule = {

    init() {

        const quoteForm =
            document.getElementById(
                'quoteForm'
            );

        if (!quoteForm) {

            console.log(
                'Quotes module skipped'
            );

            return;
        }

        console.log(
            'Quotes module loaded'
        );

        this.bindEvents();

    },

    bindEvents() {

        document
            .getElementById('quoteForm')
            ?.addEventListener(
                'submit',
                async (e) => {

                    e.preventDefault();

                    console.log(
                        'Quote submit'
                    );

                    // TU CODIGO ACTUAL
                    // DE COTIZACION
                    // VA AQUI

                }
            );

        document
            .getElementById('sortBy')
            ?.addEventListener(
                'change',
                () => {}
            );

        document
            .getElementById('btnList')
            ?.addEventListener(
                'click',
                () => {}
            );

        document
            .getElementById('btnCards')
            ?.addEventListener(
                'click',
                () => {}
            );

        document
            .getElementById('btnReset')
            ?.addEventListener(
                'click',
                () => {}
            );

        document
            .getElementById('closeDetail')
            ?.addEventListener(
                'click',
                () => {}
            );

        document
            .getElementById('detailModal')
            ?.addEventListener(
                'click',
                () => {}
            );

    }

};

document.addEventListener(
    'DOMContentLoaded',
    () => {

        window.quoteModule.init();

    }
);



'use strict';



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

