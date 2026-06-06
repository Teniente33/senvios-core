{{-- resources/views/dashboard/index.blade.php --}}

@extends('layouts.app')

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="dash-wrap">

        {{-- PAGE HEADER --}}
        <div class="dash-header">
            <span class="dash-kicker">// CONTROL ROOM</span>
            <h1 class="dash-title">Panel de Control</h1>
            <p class="dash-sub">Resumen operacional en tiempo real</p>
        </div>

        {{-- KPI ROW --}}
        <div class="kpi-row">

            <div class="kpi-card kpi-blue">
                <div class="kpi-top">
                    <div class="kpi-icon"><i class="fa-solid fa-box"></i></div>
                    <span class="kpi-badge">+12%</span>
                </div>
                <span class="kpi-label">ENVÍOS HOY</span>
                <div class="kpi-num">53</div>
                <span class="kpi-foot">12 envíos nuevos</span>
            </div>

            <div class="kpi-card kpi-orange">
                <div class="kpi-top">
                    <div class="kpi-icon"><i class="fa-solid fa-truck-fast"></i></div>
                    <span class="kpi-badge">Activos</span>
                </div>
                <span class="kpi-label">EN TRÁNSITO</span>
                <div class="kpi-num">6</div>
                <span class="kpi-foot">3 próximos a entrega</span>
            </div>

            <div class="kpi-card kpi-green">
                <div class="kpi-top">
                    <div class="kpi-icon"><i class="fa-solid fa-circle-check"></i></div>
                    <span class="kpi-badge">98%</span>
                </div>
                <span class="kpi-label">ENTREGADOS</span>
                <div class="kpi-num">19</div>
                <span class="kpi-foot">SLA cumplido</span>
            </div>

            <div class="kpi-card kpi-red">
                <div class="kpi-top">
                    <div class="kpi-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <span class="kpi-badge">Atención</span>
                </div>
                <span class="kpi-label">INCIDENCIAS</span>
                <div class="kpi-num">2</div>
                <span class="kpi-foot">Requieren seguimiento</span>
            </div>

        </div>

        {{-- QUICK ACTIONS --}}
        <div class="qa-row">

            <a href="quotes/create" class="qa-card">
                <div class="qa-icon"><i class="fa-solid fa-calculator"></i></div>
                <div>
                    <h6>Cotizar</h6>
                    <p>Comparar tarifas</p>
                </div>
            </a>

            <a href="shipments/create" class="qa-card">
                <div class="qa-icon"><i class="fa-solid fa-box"></i></div>
                <div>
                    <h6>Crear envío</h6>
                    <p>Generar guía</p>
                </div>
            </a>

            <a href="tracking/index" class="qa-card">
                <div class="qa-icon"><i class="fa-solid fa-route"></i></div>
                <div>
                    <h6>Rastrear</h6>
                    <p>Tracking en vivo</p>
                </div>
            </a>

            <a href="#" class="qa-card">
                <div class="qa-icon"><i class="fa-solid fa-truck-pickup"></i></div>
                <div>
                    <h6>Recolección</h6>
                    <p>Programar pickup</p>
                </div>
            </a>

        </div>

        {{-- CHARTS ROW 1 --}}
        <div class="row g-4 mb-4">

            <div class="col-12 col-xl-8">
                <div class="panel">
                    <div class="panel-hdr">
                        <div>
                            <h5>Envíos por día</h5>
                            <span>Últimos 14 días</span>
                        </div>
                        <div class="chart-legend">
                            <span class="leg-dot" style="background:#64ef52"></span>Volumen
                            <span class="leg-dot ms-3" style="background:#0c2d67"></span>Promedio
                        </div>
                    </div>
                    <div class="chart-box" style="height:300px">
                        <canvas id="shipmentsChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="panel">
                    <div class="panel-hdr">
                        <div>
                            <h5>Distribución por courier</h5>
                            <span>Participación operacional</span>
                        </div>
                    </div>
                    <div class="chart-box donut-box" style="height:300px">
                        <canvas id="courierChart"></canvas>
                    </div>
                </div>
            </div>

        </div>

        {{-- CHARTS ROW 2 --}}
        <div class="row g-4 mb-4">

            <div class="col-12 col-lg-5">
                <div class="panel">
                    <div class="panel-hdr">
                        <div>
                            <h5>Ingresos por courier</h5>
                            <span>Facturación mensual</span>
                        </div>
                    </div>
                    <div class="chart-box" style="height:260px">
                        <canvas id="incomeChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-7">
                <div class="panel">
                    <div class="panel-hdr mb-3">
                        <div>
                            <h5>Envíos recientes</h5>
                            <span>Últimos movimientos</span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="op-table align-middle">
                            <thead>
                            <tr>
                                <th>AWB</th>
                                <th>Courier</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>DHL3240286883</td>
                                <td>DHL</td>
                                <td><span class="sbadge pending">Pendiente</span></td>
                                <td>$180</td>
                            </tr>
                            <tr>
                                <td>FDX9834389505</td>
                                <td>FedEx</td>
                                <td><span class="sbadge transit">En tránsito</span></td>
                                <td>$240</td>
                            </tr>
                            <tr>
                                <td>UPS1380032774</td>
                                <td>UPS</td>
                                <td><span class="sbadge delivered">Entregado</span></td>
                                <td>$310</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- OPERATIONS TABLE --}}
        <div class="panel mb-4">

            <div class="panel-hdr mb-3">
                <div>
                    <h5>Actividad Operacional</h5>
                    <span>Últimos movimientos</span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="op-table align-middle">
                    <thead>
                    <tr>
                        <th>AWB</th>
                        <th>Cliente</th>
                        <th>Carrier</th>
                        <th>Status</th>
                        <th>ETA</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>DHL3240286883</td>
                        <td>Logística MTY</td>
                        <td>DHL</td>
                        <td><span class="sbadge pending">Pendiente</span></td>
                        <td>Hoy 18:00</td>
                        <td>$180.00</td>
                        <td><button class="btn-ver">Ver</button></td>
                    </tr>
                    <tr>
                        <td>FDX9834389505</td>
                        <td>Importadora MX</td>
                        <td>FedEx</td>
                        <td><span class="sbadge transit">En tránsito</span></td>
                        <td>Mañana</td>
                        <td>$240.00</td>
                        <td><button class="btn-ver">Ver</button></td>
                    </tr>
                    <tr>
                        <td>UPS1380032774</td>
                        <td>Retail Express</td>
                        <td>UPS</td>
                        <td><span class="sbadge delivered">Entregado</span></td>
                        <td>Completado</td>
                        <td>$310.00</td>
                        <td><button class="btn-ver">Ver</button></td>
                    </tr>
                    </tbody>
                </table>
            </div>

        </div>

        {{-- ALERTS --}}
        <div class="panel">

            <div class="panel-hdr mb-4">
                <div>
                    <h5>Alertas operacionales</h5>
                    <span>Eventos que requieren atención</span>
                </div>
            </div>

            <div class="alerts-list">

                <div class="alert-item">
                    <div class="alert-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <div>
                        <h6>DHL retrasado en Monterrey</h6>
                        <p>Entrega reprogramada +12h</p>
                    </div>
                </div>

                <div class="alert-item">
                    <div class="alert-icon orange"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <h6>Pickup pendiente CDMX</h6>
                        <p>Esperando confirmación del courier</p>
                    </div>
                </div>

                <div class="alert-item">
                    <div class="alert-icon blue"><i class="fa-solid fa-box"></i></div>
                    <div>
                        <h6>Guía sin manifestar</h6>
                        <p>AWB FDX9834389505</p>
                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection

@push('styles')
    <style>

        /* =============================================
           VARIABLES — same brand as login
        ============================================= */
        :root{
            --green:#64ef52;       /* brand green */
            --bg:var(--bd);
            --green:#64ef52;       /* brand green */
            --green-dim:rgba(100,239,82,.15);
            --green-ring:rgba(100,239,82,.25);
            --bd-10:rgba(12,45,103,.10);
            --bd-20:rgba(12,45,103,.20);
            --bd-shadow:rgba(12,45,103,.20);
            --surface:#fff;
            --surface2:#f6f8fb;
            --border:#e9eef5;
            --muted:#6a7b97;
            --text:#0b1e40;
            --radius-xl:18px;
            --radius-lg:14px;
            --radius-md:12px;
        }

        /* =============================================
           WRAPPER
        ============================================= */
        .dash-wrap{
            padding:28px;
            background:var(--surface2);
            min-height:100vh;
        }

        /* =============================================
           HEADER
        ============================================= */
        .dash-header{
            margin-bottom:28px;
        }

        .dash-kicker{
            display:inline-block;
            color:var(--green);
            font-size:11px;
            font-weight:700;
            letter-spacing:4px;
            text-transform:uppercase;
            background:var(--bd-10);
            border:1px solid var(--bd-20);
            border-radius:999px;
            padding:4px 14px;
            margin-bottom:10px;
        }

        .dash-title{
            font-size:clamp(2rem,4vw,3.2rem);
            font-weight:900;
            color:var(--bd);
            line-height:1;
            margin:0 0 6px;
        }

        .dash-sub{
            color:var(--muted);
            font-size:15px;
            margin:0;
        }

        /* =============================================
           KPI CARDS
        ============================================= */
        .kpi-row{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:18px;
            margin-bottom:24px;
        }

        .kpi-card{
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:var(--radius-xl);
            padding:22px;
            transition:.2s ease;
            position:relative;
            overflow:hidden;
        }

        .kpi-card::before{
            content:"";
            position:absolute;
            inset:0;
            background:
                radial-gradient(600px 300px at -10% 0%,rgba(100,239,82,.07) 0%,rgba(100,239,82,0) 70%),
                linear-gradient(135deg,rgba(12,45,103,.04) 0%,rgba(12,45,103,0) 60%);
            pointer-events:none;
        }

        .kpi-card:hover{
            transform:translateY(-6px);
            box-shadow:0 20px 50px var(--bd-shadow);
        }

        .kpi-top{
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:18px;
        }

        .kpi-icon{
            width:56px;
            height:56px;
            border-radius:16px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:22px;
        }

        .kpi-badge{
            background:var(--surface2);
            border:1px solid var(--border);
            padding:6px 12px;
            border-radius:999px;
            font-size:13px;
            font-weight:700;
            color:var(--text);
        }

        .kpi-label{
            display:block;
            font-size:11px;
            font-weight:800;
            letter-spacing:2px;
            color:var(--muted);
            margin-bottom:8px;
        }

        .kpi-num{
            font-size:clamp(2rem,3.5vw,3.2rem);
            font-weight:900;
            color:var(--bd);
            line-height:1;
        }

        .kpi-foot{
            display:block;
            margin-top:8px;
            font-size:13px;
            color:var(--muted);
        }

        /* icon tints */
        .kpi-blue  .kpi-icon{ background:#eef4ff; color:#2563eb; }
        .kpi-orange .kpi-icon{ background:#fff4eb; color:#f97316; }
        .kpi-green .kpi-icon{ background:var(--green-dim); color:#16a34a; }
        .kpi-red   .kpi-icon{ background:#fff1f2; color:#ef4444; }

        @media(max-width:1100px){ .kpi-row{ grid-template-columns:repeat(2,1fr); } }
        @media(max-width:600px){  .kpi-row{ grid-template-columns:1fr; } }

        /* =============================================
           QUICK ACTIONS
        ============================================= */
        .qa-row{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:18px;
            margin-bottom:28px;
        }

        .qa-card{
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:var(--radius-xl);
            padding:20px;
            display:flex;
            align-items:center;
            gap:16px;
            text-decoration:none;
            transition:.2s ease;
        }

        .qa-card:hover{
            transform:translateY(-5px);
            box-shadow:0 16px 40px var(--bd-shadow);
            border-color:var(--green);
        }

        .qa-icon{
            width:52px;
            height:52px;
            border-radius:16px;
            background:var(--green-dim);
            color:var(--bd);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:22px;
            flex-shrink:0;
        }

        .qa-card h6{
            margin:0;
            font-size:16px;
            font-weight:800;
            color:var(--bd);
        }

        .qa-card p{
            margin:0;
            font-size:13px;
            color:var(--muted);
        }

        @media(max-width:900px){ .qa-row{ grid-template-columns:repeat(2,1fr); } }
        @media(max-width:500px){ .qa-row{ grid-template-columns:1fr; } }

        /* =============================================
           PANEL (cards)
        ============================================= */
        .panel{
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:var(--radius-xl);
            padding:24px;
            box-shadow:0 4px 20px var(--bd-shadow);
        }

        .panel-hdr{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:18px;
        }

        .panel-hdr h5{
            font-size:20px;
            font-weight:800;
            color:var(--bd);
            margin:0;
        }

        .panel-hdr span{
            font-size:13px;
            color:var(--muted);
        }

        .chart-legend{
            display:flex;
            align-items:center;
            gap:6px;
            font-size:13px;
            color:var(--muted);
        }

        .leg-dot{
            width:10px;
            height:10px;
            border-radius:50%;
            display:inline-block;
        }

        .chart-box{
            position:relative;
            width:100%;
        }

        .donut-box{
            display:flex;
            align-items:center;
            justify-content:center;
        }

        /* =============================================
           OPERATIONAL TABLE
        ============================================= */
        .op-table{
            width:100%;
            border-collapse:separate;
            border-spacing:0 10px;
        }

        .op-table thead th{
            font-size:11px;
            font-weight:700;
            letter-spacing:1.5px;
            text-transform:uppercase;
            color:var(--muted);
            padding:0 18px 4px;
            border:none;
        }

        .op-table tbody tr{
            background:var(--surface2);
            transition:.15s;
        }

        .op-table tbody tr:hover{
            background:var(--green-dim);
        }

        .op-table td{
            padding:14px 18px;
            border:none;
            font-size:14px;
            color:var(--text);
        }

        .op-table tbody tr td:first-child{ border-radius:var(--radius-md) 0 0 var(--radius-md); }
        .op-table tbody tr td:last-child{  border-radius:0 var(--radius-md) var(--radius-md) 0; }

        /* STATUS BADGES */
        .sbadge{
            border-radius:999px;
            padding:5px 12px;
            font-size:12px;
            font-weight:700;
        }

        .sbadge.pending{  background:#fff7ed; color:#ea580c; }
        .sbadge.transit{  background:var(--bd-10); color:var(--bd); }
        .sbadge.delivered{ background:var(--green-dim); color:#16a34a; }

        /* VER BUTTON */
        .btn-ver{
            background:var(--bd);
            color:#fff;
            border:none;
            border-radius:var(--radius-md);
            padding:8px 16px;
            font-size:13px;
            font-weight:700;
            cursor:pointer;
            transition:.15s;
        }

        .btn-ver:hover{
            background:var(--green);
            color:var(--bd);
        }

        /* =============================================
           ALERTS
        ============================================= */
        .alerts-list{
            display:flex;
            flex-direction:column;
            gap:14px;
        }

        .alert-item{
            display:flex;
            align-items:center;
            gap:16px;
            background:var(--surface2);
            border:1px solid var(--border);
            border-radius:var(--radius-lg);
            padding:16px 20px;
            transition:.15s;
        }

        .alert-item:hover{
            border-color:var(--bd-20);
        }

        .alert-item h6{
            margin:0 0 2px;
            font-size:15px;
            font-weight:700;
            color:var(--bd);
        }

        .alert-item p{
            margin:0;
            font-size:13px;
            color:var(--muted);
        }

        .alert-icon{
            width:46px;
            height:46px;
            border-radius:14px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
            flex-shrink:0;
            font-size:18px;
        }

        .alert-icon.red    { background:#ef4444; }
        .alert-icon.orange { background:#f59e0b; }
        .alert-icon.blue   { background:var(--bd); }

        /* =============================================
           RESPONSIVE
        ============================================= */
        @media(max-width:768px){
            .dash-wrap{ padding:16px; }
            .panel{ padding:18px; }
        }

    </style>
@endpush

{{--@push('scripts')--}}
{{--    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>--}}
{{--    <script>--}}

{{--        /* ── shared palette ── */--}}
{{--        const BD   = '#0c2d67';--}}
{{--        const GRN  = '#64ef52';--}}
{{--        const GRNA = 'rgba(100,239,82,';--}}

{{--        Chart.defaults.font.family = "system-ui,-apple-system,'Segoe UI',Roboto,sans-serif";--}}
{{--        Chart.defaults.color       = '#6a7b97';--}}

{{--        /* ─────────────────────────────────────────--}}
{{--           1. ENVÍOS POR DÍA — area + average line--}}
{{--        ───────────────────────────────────────── */--}}
{{--        (() => {--}}
{{--            const labels = ['19 may','20 may','21 may','22 may','23 may','24 may','25 may',--}}
{{--                '26 may','27 may','28 may','29 may','30 may','31 may','1 jun'];--}}
{{--            const data   = [3,5,4,7,6,9,8,11,7,10,13,9,12,14];--}}
{{--            const avg    = Array(data.length).fill(data.reduce((a,b)=>a+b,0)/data.length);--}}

{{--            new Chart(document.getElementById('shipmentsChart'),{--}}
{{--                type:'line',--}}
{{--                data:{--}}
{{--                    labels,--}}
{{--                    datasets:[--}}
{{--                        {--}}
{{--                            label:'Envíos',--}}
{{--                            data,--}}
{{--                            borderColor: GRN,--}}
{{--                            backgroundColor: ctx => {--}}
{{--                                const g = ctx.chart.ctx.createLinearGradient(0,0,0,280);--}}
{{--                                g.addColorStop(0, GRNA+'0.35)');--}}
{{--                                g.addColorStop(1, GRNA+'0)');--}}
{{--                                return g;--}}
{{--                            },--}}
{{--                            fill:true,--}}
{{--                            tension:.45,--}}
{{--                            pointRadius:4,--}}
{{--                            pointBackgroundColor:GRN,--}}
{{--                            pointBorderColor:'#fff',--}}
{{--                            pointBorderWidth:2,--}}
{{--                            borderWidth:2.5--}}
{{--                        },--}}
{{--                        {--}}
{{--                            label:'Promedio',--}}
{{--                            data:avg,--}}
{{--                            borderColor: BD,--}}
{{--                            borderDash:[6,4],--}}
{{--                            borderWidth:1.5,--}}
{{--                            pointRadius:0,--}}
{{--                            fill:false,--}}
{{--                            tension:0--}}
{{--                        }--}}
{{--                    ]--}}
{{--                },--}}
{{--                options:{--}}
{{--                    responsive:true,--}}
{{--                    maintainAspectRatio:false,--}}
{{--                    interaction:{ mode:'index', intersect:false },--}}
{{--                    plugins:{--}}
{{--                        legend:{ display:false },--}}
{{--                        tooltip:{--}}
{{--                            backgroundColor:BD,--}}
{{--                            titleColor:'#fff',--}}
{{--                            bodyColor:GRNA+'0.9)',--}}
{{--                            padding:12,--}}
{{--                            cornerRadius:10,--}}
{{--                            callbacks:{--}}
{{--                                label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y} envíos`--}}
{{--                            }--}}
{{--                        }--}}
{{--                    },--}}
{{--                    scales:{--}}
{{--                        x:{--}}
{{--                            grid:{ display:false },--}}
{{--                            ticks:{ maxTicksLimit:7 }--}}
{{--                        },--}}
{{--                        y:{--}}
{{--                            beginAtZero:true,--}}
{{--                            grid:{ color:'#e9eef5' },--}}
{{--                            ticks:{ stepSize:2 }--}}
{{--                        }--}}
{{--                    }--}}
{{--                }--}}
{{--            });--}}
{{--        })();--}}

{{--        /* ─────────────────────────────────────────--}}
{{--           2. DISTRIBUCIÓN COURIER — doughnut mejorado--}}
{{--        ───────────────────────────────────────── */--}}
{{--        (() => {--}}
{{--            new Chart(document.getElementById('courierChart'),{--}}
{{--                type:'doughnut',--}}
{{--                data:{--}}
{{--                    labels:['DHL','FedEx','UPS','Estafeta'],--}}
{{--                    datasets:[{--}}
{{--                        data:[40,30,20,10],--}}
{{--                        backgroundColor:['#ffcc00','#4d148c','#5b2c18',GRN],--}}
{{--                        borderWidth:3,--}}
{{--                        borderColor:'#fff',--}}
{{--                        hoverBorderWidth:0,--}}
{{--                        hoverOffset:8--}}
{{--                    }]--}}
{{--                },--}}
{{--                options:{--}}
{{--                    responsive:true,--}}
{{--                    maintainAspectRatio:false,--}}
{{--                    cutout:'74%',--}}
{{--                    plugins:{--}}
{{--                        legend:{--}}
{{--                            position:'bottom',--}}
{{--                            labels:{--}}
{{--                                padding:16,--}}
{{--                                usePointStyle:true,--}}
{{--                                pointStyleWidth:10,--}}
{{--                                font:{ weight:'700', size:13 }--}}
{{--                            }--}}
{{--                        },--}}
{{--                        tooltip:{--}}
{{--                            backgroundColor:BD,--}}
{{--                            titleColor:'#fff',--}}
{{--                            bodyColor:'rgba(255,255,255,.85)',--}}
{{--                            padding:12,--}}
{{--                            cornerRadius:10,--}}
{{--                            callbacks:{--}}
{{--                                label: ctx => `  ${ctx.label}: ${ctx.parsed}%`--}}
{{--                            }--}}
{{--                        }--}}
{{--                    }--}}
{{--                },--}}
{{--                plugins:[{--}}
{{--                    id:'centerText',--}}
{{--                    afterDraw(chart){--}}
{{--                        const { ctx, chartArea:{ width, height, top } } = chart;--}}
{{--                        ctx.save();--}}
{{--                        ctx.font = 'bold 28px system-ui';--}}
{{--                        ctx.fillStyle = BD;--}}
{{--                        ctx.textAlign = 'center';--}}
{{--                        ctx.textBaseline = 'middle';--}}
{{--                        ctx.fillText('100', width/2, top + height/2 - 10);--}}
{{--                        ctx.font = '500 13px system-ui';--}}
{{--                        ctx.fillStyle = '#6a7b97';--}}
{{--                        ctx.fillText('envíos', width/2, top + height/2 + 16);--}}
{{--                        ctx.restore();--}}
{{--                    }--}}
{{--                }]--}}
{{--            });--}}
{{--        })();--}}

{{--        /* ─────────────────────────────────────────--}}
{{--           3. INGRESOS — horizontal bar mejorado--}}
{{--        ───────────────────────────────────────── */--}}
{{--        (() => {--}}
{{--            new Chart(document.getElementById('incomeChart'),{--}}
{{--                type:'bar',--}}
{{--                data:{--}}
{{--                    labels:['DHL','UPS','FedEx'],--}}
{{--                    datasets:[{--}}
{{--                        label:'MXN',--}}
{{--                        data:[2800,1400,2500],--}}
{{--                        backgroundColor: ctx => {--}}
{{--                            const g = ctx.chart.ctx.createLinearGradient(0,0,ctx.chart.width,0);--}}
{{--                            g.addColorStop(0, BD);--}}
{{--                            g.addColorStop(1, GRN);--}}
{{--                            return g;--}}
{{--                        },--}}
{{--                        borderRadius:10,--}}
{{--                        borderSkipped:false--}}
{{--                    }]--}}
{{--                },--}}
{{--                options:{--}}
{{--                    indexAxis:'y',--}}
{{--                    responsive:true,--}}
{{--                    maintainAspectRatio:false,--}}
{{--                    plugins:{--}}
{{--                        legend:{ display:false },--}}
{{--                        tooltip:{--}}
{{--                            backgroundColor:BD,--}}
{{--                            titleColor:'#fff',--}}
{{--                            bodyColor:'rgba(255,255,255,.85)',--}}
{{--                            padding:12,--}}
{{--                            cornerRadius:10,--}}
{{--                            callbacks:{--}}
{{--                                label: ctx => `  $${ctx.parsed.x.toLocaleString()} MXN`--}}
{{--                            }--}}
{{--                        }--}}
{{--                    },--}}
{{--                    scales:{--}}
{{--                        x:{--}}
{{--                            beginAtZero:true,--}}
{{--                            grid:{ color:'#e9eef5' },--}}
{{--                            ticks:{--}}
{{--                                callback: v => `$${(v/1000).toFixed(0)}k`--}}
{{--                            }--}}
{{--                        },--}}
{{--                        y:{--}}
{{--                            grid:{ display:false },--}}
{{--                            ticks:{ font:{ weight:'700', size:14 }, color:BD }--}}
{{--                        }--}}
{{--                    }--}}
{{--                }--}}
{{--            });--}}
{{--        })();--}}

{{--    </script>--}}
{{--@endpush--}}
