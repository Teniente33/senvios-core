@extends('layouts.app')

@section('content')

    <div class="quote-page">

        <div class="quote-head">
            <div>
                <div class="eyebrow">// RATE ENGINE</div>
                <h1>Cotizar envío</h1>
                <p>Compara servicios, tiempos y precios entre carriers.</p>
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

        <section class="quote-box">
            <form id="quoteForm">
                <div class="location-grid">
                    <div class="location-card">
                        <label>Origen</label>
                        <div class="inline-fields">
                            <select id="origin_country">
                                <option value="MX">MX</option>
                                <option value="US">US</option>
                            </select>
                            <input id="origin_zip" value="62000" placeholder="Código postal">
                        </div>
                        <small id="origin_location">62000 · Cuernavaca, Morelos, MX</small>
                    </div>

                    <div class="location-card">
                        <label>Destino</label>
                        <div class="inline-fields">
                            <select id="destination_country">
                                <option value="US">US</option>
                                <option value="MX">MX</option>
                            </select>
                            <input id="destination_zip" value="77001" placeholder="Código postal">
                        </div>
                        <small id="destination_location">77001 · Houston, Texas, US</small>
                    </div>
                </div>

                <div class="package-grid">
                    <div>
                        <label>Largo</label>
                        <input id="length" type="number" value="30">
                    </div>

                    <div>
                        <label>Ancho</label>
                        <input id="width" type="number" value="20">
                    </div>

                    <div>
                        <label>Altura</label>
                        <input id="height" type="number" value="15">
                    </div>

                    <div>
                        <label>Peso kg</label>
                        <input id="weight" type="number" value="5">
                    </div>

                    <div>
                        <label>Valor declarado USD</label>
                        <input id="declared_value" type="number" value="200">
                    </div>

                    <div class="action-cell">
                        <button type="submit">
                            <i class="fa-solid fa-calculator"></i>
                            Cotizar
                        </button>
                    </div>
                </div>
            </form>
        </section>

        <section class="result-toolbar">
            <div>
                <strong id="totalResults">0 resultados</strong>
                <span>para tu búsqueda</span>
            </div>

            <select id="sortBy">
                <option value="best">Mejor opción</option>
                <option value="price">Precio</option>
                <option value="time">Tiempo</option>
            </select>
        </section>

        <div class="quote-metrics">
            <div class="metric-card">
                <span>Total carriers</span>
                <strong id="metricCarriers">0</strong>
            </div>

            <div class="metric-card">
                <span>Mejor precio</span>
                <strong id="metricBestPrice">$0</strong>
            </div>

            <div class="metric-card">
                <span>Más rápido</span>
                <strong id="metricFastest">0 h</strong>
            </div>

            <div class="metric-card">
                <span>Ahorro</span>
                <strong id="metricSavings">$0</strong>
            </div>
        </div>

        <div class="quick-filters">
            <button class="filter-btn active" data-filter="all">Todos</button>
            <button class="filter-btn" data-filter="air">Aéreo</button>
            <button class="filter-btn" data-filter="ground">Terrestre</button>
            <button class="filter-btn" data-filter="cheap">Más barato</button>
            <button class="filter-btn" data-filter="vuela">123Vuela</button>
        </div>

        <section id="results" class="results-list"></section>

        <section class="compare-box">
            <div class="compare-head">
                <h3>Comparativa rápida</h3>
            </div>

            <div class="table-responsive">
                <table class="compare-table">
                    <thead>
                    <tr>
                        <th class="sortable" data-sort="carrier">Carrier</th>
                        <th class="sortable" data-sort="service">Servicio</th>
                        <th class="sortable" data-sort="eta">ETA</th>
                        <th class="sortable" data-sort="sla">SLA</th>
                        <th class="sortable" data-sort="mode">Modalidad</th>
                        <th class="sortable" data-sort="price">Precio</th>
                    </tr>
                    </thead>
                    <tbody id="compareBody"></tbody>
                </table>
            </div>
        </section>

    </div>

@endsection

@push('styles')
    <style>
        .quote-page { max-width: 1500px; }

        .quote-head {
            display: flex;
            justify-content: space-between;
            align-items: end;
            margin-bottom: 24px;
        }

        .eyebrow {
            color: var(--orange);
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 3px;
            margin-bottom: 8px;
        }

        .quote-head h1 {
            font-size: 42px;
            font-weight: 900;
            color: var(--blue-zodiac);
            margin: 0;
        }

        .quote-head p {
            margin: 6px 0 0;
            color: #64748b;
        }

        .view-toggle {
            display: flex;
            background: white;
            border: 1px solid var(--border);
            padding: 4px;
        }

        .view-toggle button {
            border: none;
            background: transparent;
            padding: 9px 14px;
            font-weight: 800;
            color: #64748b;
            cursor: pointer;
        }

        .view-toggle button.active {
            background: var(--blue-zodiac);
            color: white;
        }

        .quote-box {
            background: white;
            border: 1px solid var(--border);
            padding: 24px;
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 900;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            height: 46px;
            border: 1px solid var(--border);
            background: white;
            padding: 0 12px;
            color: var(--blue-zodiac);
            font-size: 15px;
        }

        .location-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 18px;
        }

        .location-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 18px;
        }

        .inline-fields {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 10px;
        }

        .location-card small {
            display: block;
            margin-top: 8px;
            color: #596699;
            font-weight: 700;
        }

        .package-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 14px;
            align-items: end;
        }

        .action-cell button {
            width: 100%;
            height: 46px;
            border: none;
            background: var(--atlantis);
            color: white;
            font-weight: 900;
            cursor: pointer;
        }

        .result-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0 12px;
            color: var(--blue-zodiac);
        }

        .result-toolbar span { color: #64748b; }

        .result-toolbar select {
            width: 190px;
            height: 40px;
        }

        .quote-metrics {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .metric-card {
            background: white;
            border: 1px solid var(--border);
            padding: 18px;
        }

        .metric-card span {
            display: block;
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 8px;
            font-weight: 800;
        }

        .metric-card strong {
            font-size: 28px;
            color: var(--blue-zodiac);
            font-weight: 900;
        }

        .quick-filters {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .filter-btn {
            border: 1px solid var(--border);
            background: white;
            padding: 10px 16px;
            cursor: pointer;
            font-weight: 800;
            color: #64748b;
        }

        .filter-btn.active {
            background: var(--blue-zodiac);
            color: white;
        }

        .results-list {
            display: grid;
            gap: 12px;
        }

        .rate-row {
            background: white;
            border: 1px solid var(--border);
            padding: 18px;
            display: grid;
            grid-template-columns: 240px 1.3fr 140px 120px 160px 150px;
            gap: 16px;
            align-items: center;
            transition: .2s ease;
        }

        .rate-row:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(15,23,42,.08);
        }

        .rate-logo {
            width: 76px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            border-radius: 8px;
            font-size: 13px;
        }

        .carrier-box {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .carrier-box strong, .service-box strong {
            color: var(--blue-zodiac);
            font-size: 16px;
        }

        .muted {
            color: #64748b;
            font-size: 13px;
        }

        .price {
            color: var(--blue-zodiac);
            font-size: 24px;
            font-weight: 900;
            text-align: right;
        }

        .badge {
            display: inline-flex;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .badge.best { background: #ecfdf5; color: #059669; }
        .badge.fast { background: #fff7ed; color: #ea580c; }
        .badge.dark { background: #111827; color: white; }

        .create-btn {
            background: var(--blue-zodiac);
            color: white;
            border: none;
            padding: 11px 16px;
            font-weight: 900;
            cursor: pointer;
        }

        .results-cards {
            grid-template-columns: repeat(3, 1fr);
        }

        .results-cards .rate-row {
            display: block;
            min-height: 260px;
        }

        .results-cards .carrier-box,
        .results-cards .service-box,
        .results-cards .muted-cell,
        .results-cards .badge-cell {
            margin-bottom: 14px;
        }

        .results-cards .price {
            text-align: left;
            margin-bottom: 16px;
        }

        .logo-dhl { background: #ffcc00; color: #7a2e00; }
        .logo-fedex { background: #5b1997; color: white; }
        .logo-ups { background: #3b1d14; color: white; }
        .logo-vuela { background: var(--loafer); color: var(--atlantis); border: 1px solid var(--deco); }
        .logo-estafeta { background: #db0032; color: white; }
        .logo-redpack { background: #e11d48; color: white; }
        .logo-paq { background: #1d4ed8; color: white; }

        .compare-box {
            margin-top: 22px;
            background: white;
            border: 1px solid var(--border);
        }

        .compare-head {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
        }

        .compare-head h3 {
            margin: 0;
            color: var(--blue-zodiac);
            font-size: 18px;
            font-weight: 900;
        }

        .compare-table {
            width: 100%;
            border-collapse: collapse;
        }

        .compare-table th {
            background: #f8fafc;
            text-align: left;
            padding: 14px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #64748b;
            cursor: pointer;
        }

        .compare-table td {
            padding: 16px 14px;
            border-top: 1px solid #eef2f7;
            color: var(--blue-zodiac);
            font-weight: 700;
        }

        .compare-table tr:hover {
            background: #f8fafc;
        }

        @media(max-width: 1200px) {
            .package-grid { grid-template-columns: repeat(3, 1fr); }
            .rate-row { grid-template-columns: 1fr; }
            .price { text-align: left; }
            .results-cards { grid-template-columns: 1fr; }
            .quote-metrics { grid-template-columns: repeat(2,1fr); }
        }

        @media(max-width: 768px) {
            .quote-head, .result-toolbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }

            .location-grid,
            .package-grid,
            .quote-metrics {
                grid-template-columns: 1fr;
            }

            .inline-fields {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        const mockPostalCodes = {
            '62000': '62000 · Cuernavaca, Morelos, MX',
            '77001': '77001 · Houston, Texas, US',
            '64000': '64000 · Monterrey, Nuevo León, MX',
            '44100': '44100 · Guadalajara, Jalisco, MX',
            '10001': '10001 · New York, NY, US',
        };

        const quotes = [
            {
                carrier: '123Vuela',
                service: 'Carga aérea consolidada',
                mode: 'Aéreo',
                eta: '24-36 h',
                eta_hours: 24,
                sla: 'Mañana 22:00',
                price: 1280,
                currency: 'MXN',
                badge: 'Recomendado',
                badgeType: 'best',
                logoClass: 'logo-vuela'
            },
            {
                carrier: '123Vuela',
                service: 'Terrestre 48h',
                mode: 'Terrestre',
                eta: '48 h',
                eta_hours: 48,
                sla: 'Pasado mañana 18:00',
                price: 180,
                currency: 'MXN',
                badge: 'Mejor precio',
                badgeType: 'best',
                logoClass: 'logo-vuela'
            },
            {
                carrier: '123Vuela',
                service: 'Carga ligera',
                mode: 'Terrestre',
                eta: '30 h',
                eta_hours: 30,
                sla: 'Mañana 16:00',
                price: 150,
                currency: 'MXN',
                badge: 'Ideal paquete pequeño',
                badgeType: 'best',
                logoClass: 'logo-vuela'
            },
            {
                carrier: 'DHL',
                service: 'Express Worldwide',
                mode: 'Aéreo',
                eta: '26 h',
                eta_hours: 26,
                sla: 'Mañana 10:00',
                price: 340,
                currency: 'MXN',
                badge: 'Rastreo internacional',
                badgeType: 'fast',
                logoClass: 'logo-dhl'
            },
            {
                carrier: 'FedEx',
                service: 'Priority Overnight',
                mode: 'Aéreo',
                eta: '24 h',
                eta_hours: 24,
                sla: 'Mañana 09:00',
                price: 355,
                currency: 'MXN',
                badge: 'Excelente puntualidad',
                badgeType: 'fast',
                logoClass: 'logo-fedex'
            },
            {
                carrier: 'UPS',
                service: 'Saver',
                mode: 'Aéreo',
                eta: '28 h',
                eta_hours: 28,
                sla: 'Mañana 13:00',
                price: 330,
                currency: 'MXN',
                badge: 'Entregas comerciales',
                badgeType: 'fast',
                logoClass: 'logo-ups'
            },
            {
                carrier: 'Estafeta',
                service: 'Terrestre 48h',
                mode: 'Terrestre',
                eta: '44 h',
                eta_hours: 44,
                sla: 'Mañana 18:00',
                price: 199,
                currency: 'MXN',
                badge: 'Mejor precio',
                badgeType: 'best',
                logoClass: 'logo-estafeta'
            },
            {
                carrier: 'Redpack',
                service: 'Next Day',
                mode: 'Terrestre',
                eta: '36 h',
                eta_hours: 36,
                sla: 'Mañana 12:00',
                price: 230,
                currency: 'MXN',
                badge: 'Entrega siguiente día',
                badgeType: 'best',
                logoClass: 'logo-redpack'
            },
            {
                carrier: 'Paquetexpress',
                service: 'Express Nacional',
                mode: 'Terrestre',
                eta: '40 h',
                eta_hours: 40,
                sla: 'Mañana 14:00',
                price: 240,
                currency: 'MXN',
                badge: 'Cobertura amplia',
                badgeType: 'best',
                logoClass: 'logo-paq'
            }
        ];

        let currentView = 'list';
        let currentItems = [...quotes];

        const results = document.getElementById('results');
        const totalResults = document.getElementById('totalResults');
        const compareBody = document.getElementById('compareBody');

        function money(value, currency = 'MXN') {
            return value.toLocaleString('es-MX', { style: 'currency', currency });
        }

        function updateMetrics(items) {
            const prices = items.map(q => q.price);
            const times = items.map(q => q.eta_hours);

            const minPrice = Math.min(...prices);
            const maxPrice = Math.max(...prices);
            const minTime = Math.min(...times);

            document.getElementById('metricCarriers').innerText = items.length;
            document.getElementById('metricBestPrice').innerText = money(minPrice);
            document.getElementById('metricFastest').innerText = `${minTime} h`;
            document.getElementById('metricSavings').innerText = money(maxPrice - minPrice);
        }

        function renderQuotes(items) {
            currentItems = [...items];
            totalResults.innerText = `${items.length} resultados`;
            updateMetrics(items);

            results.className = currentView === 'cards'
                ? 'results-list results-cards'
                : 'results-list';

            results.innerHTML = items.map(q => `
            <article class="rate-row">
                <div class="carrier-box">
                    <div class="rate-logo ${q.logoClass}">
                        ${q.carrier}
                    </div>
                    <div>
                        <strong>${q.carrier}</strong>
                        <div class="muted">${q.mode}</div>
                    </div>
                </div>

                <div class="service-box">
                    <strong>${q.service}</strong>
                    <div class="muted">SLA ${q.sla}</div>
                </div>

                <div class="muted-cell">
                    <strong>${q.eta}</strong>
                    <div class="muted">Entrega estimada</div>
                </div>

                <div class="badge-cell">
                    <span class="badge ${q.badgeType}">
                        ${q.badge}
                    </span>
                </div>

                <div class="price">
                    ${money(q.price, q.currency)}
                </div>

                <div>
                    <button class="create-btn" type="button" onclick='createShipment(${JSON.stringify(q)})'>
                        Crear envío
                    </button>
                </div>
            </article>
        `).join('');

            renderComparison(items);
        }

        function renderComparison(items) {
            compareBody.innerHTML = items.map(q => `
            <tr>
                <td>${q.carrier}</td>
                <td>${q.service}</td>
                <td>${q.eta}</td>
                <td>${q.sla}</td>
                <td>${q.mode}</td>
                <td>${money(q.price, q.currency)}</td>
            </tr>
        `).join('');
        }

        function sortQuotes(type, sourceItems = quotes) {
            let items = [...sourceItems];

            if (type === 'price') {
                items.sort((a, b) => a.price - b.price);
            }

            if (type === 'time') {
                items.sort((a, b) => a.eta_hours - b.eta_hours);
            }

            if (type === 'best') {
                items.sort((a, b) => {
                    if (a.carrier === '123Vuela' && b.carrier !== '123Vuela') return -1;
                    if (b.carrier === '123Vuela' && a.carrier !== '123Vuela') return 1;
                    return a.price - b.price;
                });
            }

            renderQuotes(items);
        }

        function createShipment(quote) {
            localStorage.setItem('selected_quote', JSON.stringify(quote));
            window.location.href = '/shipments/create';
        }

        document.getElementById('quoteForm').addEventListener('submit', function(e) {
            e.preventDefault();
            sortQuotes(document.getElementById('sortBy').value, currentItems);
        });

        document.getElementById('sortBy').addEventListener('change', function() {
            sortQuotes(this.value, currentItems);
        });

        document.getElementById('btnList').addEventListener('click', function() {
            currentView = 'list';
            this.classList.add('active');
            document.getElementById('btnCards').classList.remove('active');
            renderQuotes(currentItems);
        });

        document.getElementById('btnCards').addEventListener('click', function() {
            currentView = 'cards';
            this.classList.add('active');
            document.getElementById('btnList').classList.remove('active');
            renderQuotes(currentItems);
        });

        document.getElementById('origin_zip').addEventListener('input', function() {
            document.getElementById('origin_location').innerText =
                mockPostalCodes[this.value] || 'Código postal no encontrado';
        });

        document.getElementById('destination_zip').addEventListener('input', function() {
            document.getElementById('destination_location').innerText =
                mockPostalCodes[this.value] || 'Código postal no encontrado';
        });

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const type = btn.dataset.filter;
                let filtered = [...quotes];

                if (type === 'air') filtered = filtered.filter(q => q.mode === 'Aéreo');
                if (type === 'ground') filtered = filtered.filter(q => q.mode === 'Terrestre');
                if (type === 'cheap') filtered.sort((a, b) => a.price - b.price);
                if (type === 'vuela') filtered = filtered.filter(q => q.carrier === '123Vuela');

                sortQuotes(document.getElementById('sortBy').value, filtered);
            });
        });

        document.querySelectorAll('.sortable').forEach(th => {
            th.addEventListener('click', () => {
                const key = th.dataset.sort;
                let sorted = [...currentItems];

                if (key === 'price') sorted.sort((a, b) => a.price - b.price);
                if (key === 'eta') sorted.sort((a, b) => a.eta_hours - b.eta_hours);
                if (key === 'carrier') sorted.sort((a, b) => a.carrier.localeCompare(b.carrier));
                if (key === 'service') sorted.sort((a, b) => a.service.localeCompare(b.service));
                if (key === 'sla') sorted.sort((a, b) => a.sla.localeCompare(b.sla));
                if (key === 'mode') sorted.sort((a, b) => a.mode.localeCompare(b.mode));

                renderComparison(sorted);
            });
        });

        renderQuotes(quotes);
    </script>


    <script>
        $('#quoteForm').on('submit', function(e){

            e.preventDefault();

            $('#loading').show();

            $.ajax({
                url:'/quotes/calculate',
                method:'POST',
                data: $(this).serialize(),

                success:function(response){

                    $('#loading').hide();

                    renderResults(response.results);

                    $('#resultsContainer').show();

                }
            });

        });
    </script>
@endpush
