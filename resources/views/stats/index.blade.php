@extends('layouts.app')

@section('title', 'Estadísticas · Senvios')
@section('topbar_title', 'Estadísticas')

@section('content')

    <div class="stats-page">
        <div class="page-head">
            <div>
                <h1 class="ph-title">Estadísticas</h1>
                <p class="ph-sub">Indicadores generales de tu operación de envíos.</p>
            </div>
            <div class="ph-actions">
                <a href="{{ route('wallet.reports') }}" class="ph-btn">
                    <i class="fa-solid fa-chart-line" aria-hidden="true"></i> Ver reportes
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-tile">
                <span class="st-icon st-blue"><i class="fa-solid fa-cubes-stacked" aria-hidden="true"></i></span>
                <small>Envíos totales</small>
                <strong>{{ number_format($stats['shipments']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-amber"><i class="fa-solid fa-clock" aria-hidden="true"></i></span>
                <small>Pendientes</small>
                <strong>{{ number_format($stats['pending']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-blue"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i></span>
                <small>En tránsito</small>
                <strong>{{ number_format($stats['in_transit']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-green"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
                <small>Entregados</small>
                <strong>{{ number_format($stats['delivered']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-violet"><i class="fa-solid fa-calculator" aria-hidden="true"></i></span>
                <small>Cotizaciones</small>
                <strong>{{ number_format($stats['quotes']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-amber"><i class="fa-solid fa-arrow-trend-up" aria-hidden="true"></i></span>
                <small>Cotizaciones convertidas</small>
                <strong>{{ number_format($stats['converted']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-red"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></span>
                <small>Incidencias abiertas</small>
                <strong>{{ number_format($stats['incidents']) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-green"><i class="fa-solid fa-sack-dollar" aria-hidden="true"></i></span>
                <small>Gasto total</small>
                <strong>${{ number_format($stats['spent'], 2) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-blue"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span>
                <small>Ticket promedio</small>
                <strong>${{ number_format($stats['avg'], 2) }}</strong>
            </div>
            <div class="stat-tile">
                <span class="st-icon st-violet"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
                <small>Valor declarado</small>
                <strong>${{ number_format($stats['declared'], 2) }}</strong>
            </div>
        </div>

        <div class="charts-toolbar">
            <div>
                <h2 class="charts-title">Gráficas de operación</h2>
                <p class="charts-sub">Elige el periodo que quieres ver en el eje horizontal.</p>
            </div>
            <div class="range-tabs" role="tablist" aria-label="Periodo de las gráficas">
                @foreach ($ranges as $key => $label)
                    <a href="{{ route('stats.index', ['range' => $key]) }}" class="range-tab {{ $range === $key ? 'active' : '' }}" role="tab" aria-selected="{{ $range === $key ? 'true' : 'false' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        <div class="charts-grid">
            <div class="chart-card wide">
                <h3>Ganancias por envíos (MXN)</h3>
                <p>Suma del precio de servicio de los envíos creados en cada periodo.</p>
                <div class="chart-wrap"><canvas id="gananciasChart" aria-label="Gráfica de ganancias por envíos"></canvas></div>
            </div>

            <div class="chart-card wide">
                <h3>Envíos creados, entregados e incidencias</h3>
                <p>Envíos creados en el periodo, cuántos ya se entregaron y las incidencias registradas.</p>
                <div class="chart-wrap"><canvas id="enviosChart" aria-label="Gráfica de envíos creados, entregados e incidencias"></canvas></div>
            </div>

            <div class="chart-card">
                <h3>Envíos por estado</h3>
                <p>Destino de los envíos del periodo: estados de la república e internacionales.</p>
                <div class="chart-wrap" id="stateChartWrap"><canvas id="stateChart" aria-label="Gráfica de envíos por estado"></canvas></div>
            </div>

            <div class="chart-card">
                <h3>Envíos por Carrier</h3>
                <p>Paquetería usada en los envíos del periodo.</p>
                <div class="chart-wrap" id="carrierChartWrap"><canvas id="carrierChart" aria-label="Gráfica de envíos por Carrier"></canvas></div>
            </div>

            <div class="chart-card wide">
                <h3>Cotizaciones y convertidos</h3>
                <p>Cotizaciones generadas y cuántas se convirtieron en envío en cada periodo.</p>
                <div class="chart-wrap"><canvas id="actividadChart" aria-label="Gráfica de cotizaciones y convertidos"></canvas></div>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <style>
        .stats-page { max-width: 1320px; display: flex; flex-direction: column; gap: 18px; --tb-gutter: 32px; }
        .stats-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 14px; flex-wrap: wrap; }
        .stats-head h1 { margin: 0; font-size: 26px; font-weight: 800; letter-spacing: -.5px; color: var(--ink); }
        .stats-head p { margin: 4px 0 0; color: var(--muted); font-size: 14px; }
        .stats-report-link {
            display: inline-flex; align-items: center; gap: 8px;
            height: 40px; padding: 0 16px; border-radius: 12px;
            background: #123BFF; color: #fff; font-size: 14px; font-weight: 600;
            text-decoration: none; box-shadow: 0 4px 12px rgba(18, 59, 255, .25);
        }
        .stats-report-link:hover { background: #0b2fd6; color: #fff; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 16px;
        }
        .stat-tile {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, .05), 0 10px 26px rgba(15, 23, 42, .06);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .stat-tile:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(15, 23, 42, .10); border-color: #dbeafe; }
        .st-icon {
            width: 46px; height: 46px; border-radius: 13px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 18px; margin-bottom: 8px;
        }
        .st-blue { background: #e8f0ff; color: #1d4ed8; }
        .st-green { background: #e6f7ee; color: #16a34a; }
        .st-amber { background: #fff4e5; color: #d97706; }
        .st-red { background: #ffe9ec; color: #dc2626; }
        .st-violet { background: #f1ecff; color: #7c3aed; }
        .stat-tile small { font-size: 12px; text-transform: uppercase; letter-spacing: .8px; color: var(--muted); font-weight: 700; }
        .stat-tile strong { font-family: "Sora", system-ui, sans-serif; font-size: 24px; font-weight: 800; color: var(--ink); line-height: 1.1; }

        .charts-toolbar {
            display: flex; align-items: flex-end; justify-content: space-between; gap: 14px; flex-wrap: wrap;
            position: sticky; top: var(--stats-sticky-top, 68px); z-index: 30;
            width: 100%; max-width: 100%; min-width: 0;
            background: #fff;
            border: 1px solid var(--border); border-radius: 14px; padding: 14px 16px;
            box-shadow: 0 6px 16px rgba(15, 23, 42, .07);
            transition: border-radius .12s ease, box-shadow .12s ease;
        }
        /* Al fijarse, la caja se vuelve una banda completa pegada a la barra superior */
        .charts-toolbar.is-stuck {
            border-radius: 0;
            border-left: 0; border-right: 0; border-top: 0;
            margin-left: calc(-1 * var(--tb-gutter));
            margin-right: calc(-1 * var(--tb-gutter));
            width: calc(100% + 2 * var(--tb-gutter));
            max-width: none;
            padding-left: var(--tb-gutter);
            padding-right: var(--tb-gutter);
            box-shadow: 0 8px 18px rgba(15, 23, 42, .08);
        }
        .charts-title { margin: 0; font-size: 20px; font-weight: 800; color: var(--ink); letter-spacing: -.3px; }
        .charts-sub { margin: 4px 0 0; color: var(--muted); font-size: 13px; }
        .range-tabs { display: inline-flex; background: #fff; border: 1px solid var(--border); border-radius: 12px; padding: 4px; gap: 2px; box-shadow: 0 2px 6px rgba(15,23,42,.05); }
        .range-tab {
            display: inline-flex; align-items: center; height: 34px; padding: 0 14px; border-radius: 9px;
            font-size: 12.5px; font-weight: 700; color: #475569; text-decoration: none;
            transition: background .15s ease, color .15s ease;
        }
        .range-tab:hover { background: #f1f5f9; color: #0f172a; }
        .range-tab.active { background: #123BFF; color: #fff; box-shadow: 0 4px 10px rgba(18,59,255,.25); }

        .charts-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .chart-card {
            background: #fff; border: 1px solid var(--border); border-radius: 18px; padding: 18px 20px;
            box-shadow: 0 2px 6px rgba(15,23,42,.05), 0 10px 26px rgba(15,23,42,.06); min-width: 0;
        }
        .chart-card.wide { grid-column: 1 / -1; }
        .chart-card h3 { margin: 0; font-size: 15px; font-weight: 800; color: var(--ink); }
        .chart-card p { margin: 4px 0 12px; color: var(--muted); font-size: 12.5px; }
        .chart-wrap { position: relative; height: 280px; width: 100%; }
        .chart-empty { display: flex; align-items: center; justify-content: center; height: 100%; color: var(--muted); font-size: 13px; }
        .charts-grid { transition: opacity .15s ease; }
        .charts-grid.is-loading { opacity: .55; pointer-events: none; }

        @media (max-width: 992px) {
            .stats-page { --tb-gutter: 16px; }
        }
        @media (max-width: 900px) {
            .charts-grid { grid-template-columns: 1fr; }
            .chart-card.wide { grid-column: auto; }
        }
        @media (max-width: 520px) {
            .stats-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
            .stat-tile { padding: 14px; }
            .stat-tile strong { font-size: 19px; }
            .chart-wrap { height: 220px; }
            .charts-toolbar { padding: 12px; gap: 10px; }
            .charts-sub { display: none; }
            .charts-toolbar > div { min-width: 0; max-width: 100%; }
            .range-tabs { width: 100%; max-width: 100%; overflow-x: auto; }
            .range-tab { flex: 1 0 auto; justify-content: center; padding: 0 10px; }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const data = @json($charts);

            // La barra fija se coloca justo debajo de la barra superior, sin taparse.
            (function () {
                const toolbar = document.querySelector('.charts-toolbar');
                const topbar = document.querySelector('.topbar-senvios');
                if (!toolbar || !topbar) return;
                function updateStuck() {
                    const top = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--stats-sticky-top')) || 68;
                    toolbar.classList.toggle('is-stuck', toolbar.getBoundingClientRect().top <= top + 0.5);
                }
                function syncStickyTop() {
                    const h = Math.ceil(topbar.getBoundingClientRect().height);
                    document.documentElement.style.setProperty('--stats-sticky-top', h + 'px');
                    updateStuck();
                }
                syncStickyTop();
                window.addEventListener('resize', syncStickyTop);
                window.addEventListener('scroll', updateStuck, { passive: true });
                if (window.ResizeObserver) new ResizeObserver(syncStickyTop).observe(topbar);
            })();

            if (typeof Chart === 'undefined') return;

            Chart.defaults.font.family = "Inter, system-ui, sans-serif";
            Chart.defaults.color = '#64748b';
            Chart.defaults.font.size = 11;

            const grid = { color: '#eef2ff' };
            const ticks = { maxRotation: 45, minRotation: 0, autoSkip: true, maxTicksLimit: 14 };
            const tooltip = {
                backgroundColor: '#0f172a', padding: 10, cornerRadius: 8, displayColors: true,
                titleFont: { weight: '700' }, bodyFont: { weight: '500' }
            };

            const gananciasChart = new Chart(document.getElementById('gananciasChart'), {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Ganancias (MXN)',
                        data: data.ganancias,
                        backgroundColor: 'rgba(18, 59, 255, .78)',
                        hoverBackgroundColor: '#123BFF',
                        borderRadius: 7,
                        maxBarThickness: 34
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: Object.assign({}, tooltip, {
                            callbacks: { label: function (c) { return ' $' + Number(c.parsed.y).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' MXN'; } }
                        })
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: ticks },
                        y: { beginAtZero: true, grid: grid, ticks: { callback: function (v) { return '$' + Number(v).toLocaleString('es-MX'); } } }
                    }
                }
            });

            const enviosChart = new Chart(document.getElementById('enviosChart'), {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: 'Creados', data: data.envios,
                            borderColor: '#7c3aed', backgroundColor: 'rgba(124,58,237,.12)',
                            fill: true, tension: .35, borderWidth: 2.5, pointRadius: 2.5, pointHoverRadius: 5
                        },
                        {
                            label: 'Entregados', data: data.entregados,
                            borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,.08)',
                            fill: false, tension: .35, borderWidth: 2.5, pointRadius: 2.5, pointHoverRadius: 5
                        },
                        {
                            label: 'Incidencias', data: data.incidencias,
                            borderColor: '#dc2626', backgroundColor: 'rgba(220,38,38,.08)',
                            fill: false, tension: .35, borderWidth: 2.5, pointRadius: 2.5, pointHoverRadius: 5, borderDash: [5, 4]
                        }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14 } }, tooltip: tooltip },
                    scales: {
                        x: { grid: { display: false }, ticks: ticks },
                        y: { beginAtZero: true, grid: grid, ticks: { precision: 0 } }
                    }
                }
            });

            let stateChart = null;
            function renderStates(c) {
                const wrap = document.getElementById('stateChartWrap');
                if (stateChart) { stateChart.destroy(); stateChart = null; }
                if (!wrap) return;
                if (c.stateData && c.stateData.length) {
                    if (!document.getElementById('stateChart')) {
                        wrap.innerHTML = '<canvas id="stateChart" aria-label="Gráfica de envíos por estado"></canvas>';
                    }
                    stateChart = new Chart(document.getElementById('stateChart'), {
                        type: 'bar',
                        data: {
                            labels: c.stateLabels,
                            datasets: [{ label: 'Envíos', data: c.stateData, backgroundColor: c.stateColors, borderRadius: 6, maxBarThickness: 20 }]
                        },
                        options: {
                            indexAxis: 'y', responsive: true, maintainAspectRatio: false,
                            plugins: { legend: { display: false }, tooltip: tooltip },
                            scales: {
                                x: { beginAtZero: true, grid: grid, ticks: { precision: 0 } },
                                y: { grid: { display: false }, ticks: { autoSkip: false } }
                            }
                        }
                    });
                } else {
                    wrap.innerHTML = '<div class="chart-empty">Sin datos en este periodo.</div>';
                }
            }
            renderStates(data);

            let carrierChart = null;
            function renderCarriers(c) {
                const wrap = document.getElementById('carrierChartWrap');
                if (carrierChart) { carrierChart.destroy(); carrierChart = null; }
                if (!wrap) return;
                if (c.carrierData && c.carrierData.length) {
                    if (!document.getElementById('carrierChart')) {
                        wrap.innerHTML = '<canvas id="carrierChart" aria-label="Gráfica de envíos por Carrier"></canvas>';
                    }
                    carrierChart = new Chart(document.getElementById('carrierChart'), {
                        type: 'doughnut',
                        data: {
                            labels: c.carrierLabels,
                            datasets: [{ data: c.carrierData, backgroundColor: c.carrierColors, borderWidth: 0, hoverOffset: 6 }]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false, cutout: '68%',
                            plugins: {
                                legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 12 } },
                                tooltip: tooltip
                            }
                        }
                    });
                } else {
                    wrap.innerHTML = '<div class="chart-empty">Sin datos en este periodo.</div>';
                }
            }
            renderCarriers(data);

            const actividadChart = new Chart(document.getElementById('actividadChart'), {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: 'Cotizaciones', data: data.cotizaciones,
                            backgroundColor: 'rgba(245,158,11,.78)', hoverBackgroundColor: '#f59e0b',
                            borderRadius: 6, maxBarThickness: 24, order: 2
                        },
                        {
                            label: 'Convertidos', data: data.convertidos,
                            type: 'line', borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,.10)',
                            fill: false, tension: .35, borderWidth: 2.5, pointRadius: 2.5, pointHoverRadius: 5, order: 1
                        }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 14 } }, tooltip: tooltip },
                    scales: {
                        x: { grid: { display: false }, ticks: ticks },
                        y: { beginAtZero: true, grid: grid, ticks: { precision: 0 } }
                    }
                }
            });

            // Cambiar periodo sin recargar la página: mantiene el scroll donde está.
            const tabs = Array.from(document.querySelectorAll('.range-tab'));
            const gridEl = document.querySelector('.charts-grid');
            let loading = false;

            async function changeRange(url, tab) {
                if (loading) return;
                loading = true;
                if (gridEl) gridEl.classList.add('is-loading');
                try {
                    const res = await fetch(url, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                    if (!res.ok) throw new Error('bad status');
                    const payload = await res.json();
                    const c = payload.charts;

                    gananciasChart.data.labels = c.labels;
                    gananciasChart.data.datasets[0].data = c.ganancias;
                    gananciasChart.update();

                    enviosChart.data.labels = c.labels;
                    enviosChart.data.datasets[0].data = c.envios;
                    enviosChart.data.datasets[1].data = c.entregados;
                    enviosChart.data.datasets[2].data = c.incidencias;
                    enviosChart.update();

                    renderStates(c);
                    renderCarriers(c);

                    actividadChart.data.labels = c.labels;
                    actividadChart.data.datasets[0].data = c.cotizaciones;
                    actividadChart.data.datasets[1].data = c.convertidos;
                    actividadChart.update();

                    tabs.forEach(function (t) {
                        const active = t === tab;
                        t.classList.toggle('active', active);
                        t.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    if (window.history && window.history.replaceState) {
                        window.history.replaceState(null, '', url);
                    }
                } catch (err) {
                    window.location.href = url;
                } finally {
                    loading = false;
                    if (gridEl) gridEl.classList.remove('is-loading');
                }
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function (e) {
                    if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
                    e.preventDefault();
                    if (tab.classList.contains('active')) return;
                    changeRange(tab.getAttribute('href'), tab);
                });
            });
        });
    </script>
@endpush
