{{-- resources/views/dashboard/index.blade.php --}}

@extends('layouts.app')

@section('content')

    <div class="dashboard-wrapper">

        {{-- PAGE HEADER --}}
        <div class="dashboard-header mb-4">
            <span class="dashboard-label">// CONTROL ROOM</span>

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h1 class="dashboard-title">Panel de Control</h1>
                    <p class="dashboard-subtitle">
                        Resumen operacional en tiempo real
                    </p>
                </div>


            </div>
        </div>

        {{-- KPI ROW --}}
        <div class="kpi-wrapper">

            {{-- KPI 1 --}}
            <div class="metric-card metric-blue">

                <div class="metric-top">
                    <div class="metric-icon">
                        <i class="fa-solid fa-box"></i>
                    </div>

                    <span class="metric-badge">
                +12%
            </span>
                </div>

                <div class="metric-content">
            <span class="metric-label">
                ENVÍOS HOY
            </span>

                    <h2 class="metric-number">
                        53
                    </h2>

                    <span class="metric-footer">
                12 envíos nuevos
            </span>
                </div>

            </div>

            {{-- KPI 2 --}}
            <div class="metric-card metric-orange">

                <div class="metric-top">
                    <div class="metric-icon">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>

                    <span class="metric-badge">
                Activos
            </span>
                </div>

                <div class="metric-content">
            <span class="metric-label">
                EN TRÁNSITO
            </span>

                    <h2 class="metric-number">
                        6
                    </h2>

                    <span class="metric-footer">
                3 próximos a entrega
            </span>
                </div>

            </div>

            {{-- KPI 3 --}}
            <div class="metric-card metric-green">

                <div class="metric-top">
                    <div class="metric-icon">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                    <span class="metric-badge">
                98%
            </span>
                </div>

                <div class="metric-content">
            <span class="metric-label">
                ENTREGADOS
            </span>

                    <h2 class="metric-number">
                        19
                    </h2>

                    <span class="metric-footer">
                SLA cumplido
            </span>
                </div>

            </div>

            {{-- KPI 4 --}}
            <div class="metric-card metric-red">

                <div class="metric-top">
                    <div class="metric-icon">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>

                    <span class="metric-badge">
                Atención
            </span>
                </div>

                <div class="metric-content">
            <span class="metric-label">
                INCIDENCIAS
            </span>

                    <h2 class="metric-number">
                        2
                    </h2>

                    <span class="metric-footer">
                Requieren seguimiento
            </span>
                </div>

            </div>

        </div>

        {{-- QUICK ACTIONS --}}
        <div class="quick-actions mb-4">

            <a href="quotes/create" class="quick-action-card">
                <div class="quick-action-icon">
                    <i class="fa-solid fa-calculator"></i>
                </div>

                <div>
                    <h6>Cotizar</h6>
                    <p>Comparar tarifas</p>
                </div>
            </a>

            <a href="shipments/create" class="quick-action-card">
                <div class="quick-action-icon">
                    <i class="fa-solid fa-box"></i>
                </div>

                <div>
                    <h6>Crear envío</h6>
                    <p>Generar guía</p>
                </div>
            </a>

            <a href="tracking/index" class="quick-action-card">
                <div class="quick-action-icon">
                    <i class="fa-solid fa-route"></i>
                </div>

                <div>
                    <h6>Rastrear</h6>
                    <p>Tracking en vivo</p>
                </div>
            </a>

            <a href="#" class="quick-action-card">
                <div class="quick-action-icon">
                    <i class="fa-solid fa-truck-pickup"></i>
                </div>

                <div>
                    <h6>Recolección</h6>
                    <p>Programar pickup</p>
                </div>
            </a>

        </div>

        {{-- CHARTS --}}
        {{-- =========================
RESPONSIVE CHARTS SECTION
REEMPLAZA SOLO ESTA PARTE
========================= --}}

        <div class="row g-4 mb-4">

            {{-- ENVÍOS POR DÍA --}}
            <div class="col-12 col-xl-8">

                <div class="panel-card chart-panel">

                    <div class="panel-header mb-3">
                        <div>
                            <h5>Envíos por día</h5>
                            <span>Últimos 14 días</span>
                        </div>
                    </div>

                    <div class="chart-container chart-line-container">
                        <canvas id="shipmentsChart"></canvas>
                    </div>

                </div>

            </div>

            {{-- DISTRIBUCIÓN --}}
            <div class="col-12 col-xl-4">

                <div class="panel-card chart-panel">

                    <div class="panel-header mb-3">
                        <div>
                            <h5>Distribución por courier</h5>
                            <span>Participación operacional</span>
                        </div>
                    </div>

                    <div class="chart-container chart-donut-container">
                        <canvas id="courierChart"></canvas>
                    </div>

                </div>

            </div>

        </div>


        {{-- SEGUNDA FILA --}}
        <div class="row g-4 mb-4">

            {{-- INGRESOS --}}
            <div class="col-12 col-lg-5">

                <div class="panel-card chart-panel">

                    <div class="panel-header mb-3">
                        <div>
                            <h5>Ingresos por courier</h5>
                            <span>Facturación mensual</span>
                        </div>
                    </div>

                    <div class="chart-container chart-bar-container">
                        <canvas id="incomeChart"></canvas>
                    </div>

                </div>

            </div>

            {{-- TABLA --}}
            <div class="col-12 col-lg-7">

                <div class="panel-card">

                    <div class="panel-header mb-3">
                        <div>
                            <h5>Envíos recientes</h5>
                            <span>Últimos movimientos</span>
                        </div>
                    </div>

                    <div class="table-responsive">

                        <table class="table operational-table align-middle">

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

                                <td>
                            <span class="status-badge pending">
                                Pendiente
                            </span>
                                </td>

                                <td>$180</td>
                            </tr>

                            <tr>
                                <td>FDX9834389505</td>
                                <td>FedEx</td>

                                <td>
                            <span class="status-badge transit">
                                En tránsito
                            </span>
                                </td>

                                <td>$240</td>
                            </tr>

                            <tr>
                                <td>UPS1380032774</td>
                                <td>UPS</td>

                                <td>
                            <span class="status-badge delivered">
                                Entregado
                            </span>
                                </td>

                                <td>$310</td>
                            </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

        {{-- OPERATIONS TABLE --}}
        <div class="panel-card mb-4">

            <div class="panel-header mb-3">
                <div>
                    <h5>Actividad Operacional</h5>
                    <span>Últimos movimientos</span>
                </div>
            </div>

            <div class="table-responsive">

                <table class="table operational-table align-middle">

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

                        <td>
                        <span class="status-badge pending">
                            Pendiente
                        </span>
                        </td>

                        <td>Hoy 18:00</td>
                        <td>$180.00</td>

                        <td>
                            <button class="btn-action">
                                Ver
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>FDX9834389505</td>
                        <td>Importadora MX</td>
                        <td>FedEx</td>

                        <td>
                        <span class="status-badge transit">
                            En tránsito
                        </span>
                        </td>

                        <td>Mañana</td>
                        <td>$240.00</td>

                        <td>
                            <button class="btn-action">
                                Ver
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>UPS1380032774</td>
                        <td>Retail Express</td>
                        <td>UPS</td>

                        <td>
                        <span class="status-badge delivered">
                            Entregado
                        </span>
                        </td>

                        <td>Completado</td>
                        <td>$310.00</td>

                        <td>
                            <button class="btn-action">
                                Ver
                            </button>
                        </td>
                    </tr>

                    </tbody>

                </table>

            </div>

        </div>

        {{-- ALERTS --}}
        <div class="panel-card">

            <div class="panel-header mb-4">
                <div>
                    <h5>Alertas operacionales</h5>
                    <span>Eventos que requieren atención</span>
                </div>
            </div>

            <div class="alerts-list">

                <div class="alert-item">
                    <div class="alert-icon red">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>

                    <div>
                        <h6>DHL retrasado en Monterrey</h6>
                        <p>Entrega reprogramada +12h</p>
                    </div>
                </div>

                <div class="alert-item">
                    <div class="alert-icon orange">
                        <i class="fa-solid fa-clock"></i>
                    </div>

                    <div>
                        <h6>Pickup pendiente CDMX</h6>
                        <p>Esperando confirmación del courier</p>
                    </div>
                </div>

                <div class="alert-item">
                    <div class="alert-icon blue">
                        <i class="fa-solid fa-box"></i>
                    </div>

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

        .dashboard-wrapper{
            padding:24px;
        }

        .dashboard-label{
            color:#ff6b00;
            text-transform:uppercase;
            letter-spacing:4px;
            font-size:12px;
            font-weight:700;
        }

        .dashboard-title{
            font-size:56px;
            font-weight:900;
            color:#111d48;
            line-height:1;
            margin-top:10px;
        }

        .dashboard-subtitle{
            color:#64748b;
            font-size:20px;
            margin-top:10px;
        }

        .live-pill{
            display:flex;
            align-items:center;
            gap:10px;
            background:#fff;
            border-radius:50px;
            padding:12px 20px;
            border:1px solid #e2e8f0;
            font-weight:700;
        }

        .live-dot{
            width:10px;
            height:10px;
            border-radius:50%;
            background:#22c55e;
        }

        .kpi-wrapper{
            display:flex;
            gap:18px;
            width:100%;
            margin-bottom:24px;
            flex-wrap:wrap;
        }

        .metric-card{
            flex:1;
            min-width:220px;
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:24px;
            padding:22px;
            transition:.2s ease;
        }

        .metric-card:hover{
            transform:translateY(-10px);
            box-shadow:0 180px 90px rgba(146,200,50,.1);
        }

        .metric-top{
            display:flex;
            align-items:center;
            justify-content:space-between;
            margin-bottom:18px;
        }

        .metric-icon{
            width:64px;
            height:64px;
            border-radius:20px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:24px;
        }

        .metric-badge{
            background:#f8fafc;
            padding:10px 14px;
            border-radius:999px;
            font-size:14px;
            font-weight:800;
            color:#0f172a;
        }

        .metric-label{
            display:block;
            font-size:14px;
            font-weight:800;
            letter-spacing:2px;
            color:#64748b;
            margin-bottom:10px;
        }

        .metric-number{
            font-size:58px;
            line-height:1;
            font-weight:900;
            color:#111d48;
            margin:0;
        }

        .metric-footer{
            display:block;
            margin-top:10px;
            font-size:15px;
            color:#94a3b8;
        }

        .metric-blue .metric-icon{
            background:#eef4ff;
            color:#2563eb;
        }

        .metric-orange .metric-icon{
            background:#fff4eb;
            color:#f97316;
        }

        .metric-green .metric-icon{
            background:#ecfdf5;
            color:#10b981;
        }

        .metric-red .metric-icon{
            background:#fff1f2;
            color:#ef4444;
        }

        @media(max-width:1200px){

            .metric-card{
                min-width:calc(50% - 9px);
            }

        }

        @media(max-width:768px){

            .kpi-wrapper{
                flex-direction:column;
            }



        }


        .metrics-grid{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:18px;
            margin-bottom:24px;
        }
        .metric-footer{
            font-size:13px;
            color:#94a3b8;
        }

        .quick-actions{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:18px;
        }

        .quick-action-card{
            background:#fff;
            border-radius:22px;
            padding:22px;
            border:1px solid #e2e8f0;
            display:flex;
            align-items:center;
            gap:18px;
            text-decoration:none;
        }

        .quick-action-card h6{
            margin:0;
            font-size:18px;
            font-weight:800;
            color:#111d48;
        }

        .quick-action-card p{
            margin:0;
            color:#64748b;
        }

        .quick-action-icon{
            width:60px;
            height:60px;
            border-radius:18px;
            background:#f6fef0;
            color:#92c832;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:24px;
        }

        .quick-action-card:hover{
            transform:translateY(-10px);
            box-shadow:0 90px 100px rgba(146,200,50,.15);
        }

        .panel-card{
            background:#fff;
            border-radius:24px;
            padding:24px;
            border:1px solid #e2e8f0;
        }

        .panel-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .panel-header h5{
            font-size:24px;
            font-weight:800;
            color:#111d48;
            margin:0;
        }

        .panel-header span{
            color:#64748b;
        }

        .operational-table{
            border-collapse:separate;
            border-spacing:0 14px;
        }

        .operational-table tbody tr{
            background:#f8fafc;
        }

        .operational-table td{
            padding:18px;
            border:none;
        }

        .status-badge{
            border-radius:50px;
            padding:8px 14px;
            font-size:12px;
            font-weight:800;
        }

        .status-badge.pending{
            background:#fff7ed;
            color:#ea580c;
        }

        .status-badge.transit{
            background:#eff6ff;
            color:#2563eb;
        }

        .status-badge.delivered{
            background:#ecfdf5;
            color:#10b981;
        }

        .btn-action{
            background:#111d48;
            color:#fff;
            border:none;
            border-radius:12px;
            padding:10px 16px;
            font-weight:700;
        }

        .alerts-list{
            display:flex;
            flex-direction:column;
            gap:18px;
        }

        .alert-item{
            display:flex;
            align-items:center;
            gap:18px;
            background:#f8fafc;
            border-radius:18px;
            padding:18px;
        }

        .alert-icon{
            width:52px;
            height:52px;
            border-radius:16px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
        }

        .alert-icon.red{
            background:#ef4444;
        }

        .alert-icon.orange{
            background:#f59e0b;
        }

        .alert-icon.blue{
            background:#2563eb;
        }

        /* =========================
        RESPONSIVE CHARTS
        ========================= */

        .chart-panel{
            overflow:hidden;
        }

        .chart-container{
            position:relative;
            width:100%;
        }

        /* LINE */
        .chart-line-container{
            height:320px;
        }

        /* DONUT */
        .chart-donut-container{
            height:320px;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        /* BAR */
        .chart-bar-container{
            height:300px;
        }

        /* MOBILE */
        @media (max-width: 768px){

            .dashboard-wrapper{
                padding:14px;
            }

            .dashboard-title{
                font-size:38px;
                line-height:1.1;
            }

            .dashboard-subtitle{
                font-size:15px;
            }


            .metric-number{
                font-size:38px;
            }

            .quick-actions{
                grid-template-columns:1fr;
            }

            .quick-action-card{
                padding:18px;
            }

            .panel-card{
                border-radius:18px;
                padding:18px;
            }

            .panel-header h5{
                font-size:18px;
            }

            .chart-line-container{
                height:240px;
            }

            .chart-donut-container{
                height:260px;
            }

            .chart-bar-container{
                height:240px;
            }

            .operational-table td{
                padding:12px;
                font-size:13px;
            }

        }

        /* SMALL MOBILE */
        @media (max-width: 480px){

            .dashboard-title{
                font-size:30px;
            }


            .metric-icon{
                width:48px;
                height:48px;
                font-size:18px;
            }

            .metric-number{
                font-size:32px;
            }

            .chart-line-container{
                height:220px;
            }

            .chart-donut-container{
                height:220px;
            }

            .chart-bar-container{
                height:220px;
            }

            /* =========================
            RESPONSIVE CHARTS
            ========================= */

            .chart-panel{
                overflow:hidden;
            }

            .chart-container{
                position:relative;
                width:100%;
            }

            /* LINE */
            .chart-line-container{
                height:320px;
            }

            /* DONUT */
            .chart-donut-container{
                height:320px;
                display:flex;
                align-items:center;
                justify-content:center;
            }

            /* BAR */
            .chart-bar-container{
                height:300px;
            }

            /* MOBILE */
            @media (max-width: 768px){

                .dashboard-wrapper{
                    padding:14px;
                }

                .dashboard-title{
                    font-size:38px;
                    line-height:1.1;
                }

                .dashboard-subtitle{
                    font-size:15px;
                }

                .metric-card{
                    min-height:auto;
                    min-width:100%;
                    padding:20px;
                    border-radius:18px;
                }

                .metric-number{
                    font-size:38px;
                }

                .quick-actions{
                    grid-template-columns:1fr;
                }

                .quick-action-card{
                    padding:18px;
                }

                .panel-card{
                    border-radius:18px;
                    padding:18px;
                }

                .panel-header h5{
                    font-size:18px;
                }

                .chart-line-container{
                    height:240px;
                }

                .chart-donut-container{
                    height:260px;
                }

                .chart-bar-container{
                    height:240px;
                }

                .operational-table td{
                    padding:12px;
                    font-size:13px;
                }

            }

            /* SMALL MOBILE */
            @media (max-width: 480px){

                .dashboard-title{
                    font-size:30px;
                }


                .metric-icon{
                    width:48px;
                    height:48px;
                    font-size:18px;
                }

                .metric-number{
                    font-size:32px;
                }

                .chart-line-container{
                    height:220px;
                }

                .chart-donut-container{
                    height:220px;
                }

                .chart-bar-container{
                    height:220px;
                }

            }
        }
        .page-title{
            font-size:52px;
            font-weight:900;
            color:#081c3a;
        }

        .section-kicker{
            color:#ff6b00;
            font-size:12px;
            letter-spacing:4px;
            text-transform:uppercase;
        }

        /* =========================================
        TABS
        ========================================= */

        .shipment-tabs{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
        }

        .tab-btn{
            border:none;
            background:#fff;
            border:1px solid #dce8d2;
            border-radius:14px;
            padding:12px 18px;
            font-weight:700;
            color:#64748b;
            transition:.2s;
        }

        .tab-btn:hover{
            border-color:#9ACA3C;
        }

        .tab-btn.active{
            background:#081c3a;
            color:#fff;
            border-color:#081c3a;
        }

        /* =========================================
        TAB CONTENT
        ========================================= */

        .tab-content{
            display:none;
        }

        .tab-content.active{
            display:block;
        }

        /* =========================================
        CARD
        ========================================= */

        .shipment-card{
            background:#fff;
            border-radius:24px;
            padding:32px;
            border:1px solid #e7edf5;
            box-shadow:0 10px 25px rgba(15,23,42,.04);
        }

        /* =========================================
        HEADER
        ========================================= */

        .card-header-custom{
            margin-bottom:28px;
        }

        .card-header-custom h4{
            font-size:24px;
            font-weight:800;
            margin-bottom:4px;
            color:#081c3a;
        }

        .card-header-custom span{
            color:#64748b;
            font-size:14px;
        }

        /* =========================================
        GRID
        ========================================= */

        .form-grid{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:18px;
        }

        .address-grid{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:18px;
            margin-top:22px;
        }

        .address-grid .full{
            grid-column:span 2;
        }

        .package-grid{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:18px;
        }

        /* =========================================
        INPUTS
        ========================================= */

        label{
            display:block;
            margin-bottom:8px;
            font-size:12px;
            font-weight:700;
            letter-spacing:1px;
            text-transform:uppercase;
            color:#64748b;
        }

        input,
        select{
            width:100%;
            height:52px;
            border-radius:16px;
            border:1.5px solid #dce8d2;
            padding:0 16px;
            background:#fff;
            font-size:15px;
            transition:.2s;
        }

        input:focus,
        select:focus{
            outline:none;
            border-color:#9ACA3C;
            box-shadow:0 0 0 4px rgba(154,202,60,.12);
        }

        /* =========================================
        TOGGLE
        ========================================= */

        .delivery-section{
            margin-top:28px;
        }

        .delivery-label{
            margin-bottom:14px;
        }

        .delivery-toggle{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
        }

        .toggle-btn{
            border:none;
            background:#f3f6f1;
            padding:12px 20px;
            border-radius:999px;
            font-weight:700;
            color:#64748b;
            transition:.2s;
        }

        .toggle-btn:hover{
            background:#e9f4d8;
            color:#081c3a;
        }

        .toggle-btn.active{
            background:#9ACA3C;
            color:#fff;
        }

        /* =========================================
        DELIVERY BOX
        ========================================= */

        .delivery-box{
            display:none;
        }

        .delivery-box.active{
            display:block;
        }

        /* =========================================
        SERVICE CARDS
        ========================================= */

        .service-grid{
            display:grid;
            gap:18px;
        }

        .service-card{
            border:1.5px solid #dce8d2;
            border-radius:18px;
            padding:22px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            cursor:pointer;
            transition:.2s;
        }

        .service-card:hover{
            border-color:#9ACA3C;
        }

        .service-card.active{
            border:2px solid #9ACA3C;
            background:#f8fff0;
        }

        .service-card h5{
            margin:0;
            font-weight:800;
            color:#081c3a;
        }

        .service-card span{
            color:#64748b;
        }

        /* =========================================
        CONFIRM BOX
        ========================================= */

        .confirm-box{
            display:grid;
            gap:18px;
        }

        .confirm-row{
            display:flex;
            justify-content:space-between;
            padding-bottom:14px;
            border-bottom:1px solid #edf2f7;
        }

        .confirm-row span{
            color:#64748b;
        }

        .confirm-row strong{
            color:#081c3a;
        }

        /* =========================================
        BUTTONS
        ========================================= */

        .shipment-actions{
            display:flex;
            justify-content:space-between;
            margin-top:32px;
        }

        .btn-back{
            border:none;
            background:#eef2f7;
            color:#64748b;
            border-radius:16px;
            padding:14px 24px;
            font-weight:700;
        }

        .btn-next{
            border:none;
            background:#081c3a;
            color:#fff;
            border-radius:16px;
            padding:14px 26px;
            font-weight:700;
        }

        .btn-next:hover{
            background:#0d2954;
        }

        /* =========================================
        RESPONSIVE
        ========================================= */

        @media(max-width:991px){

            .page-title{
                font-size:38px;
            }

            .form-grid{
                grid-template-columns:1fr;
            }

            .address-grid{
                grid-template-columns:1fr;
            }

            .address-grid .full{
                grid-column:auto;
            }

            .package-grid{
                grid-template-columns:1fr;
            }

            .shipment-card{
                padding:22px;
            }

        }

    </style>

@endpush

@push('scripts')

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

        const shipmentsCtx = document.getElementById('shipmentsChart');

        new Chart(shipmentsCtx, {
            type: 'line',
            data: {
                labels: ['14 may','15 may','16 may','17 may','18 may','19 may','20 may'],
                datasets: [{
                    label: 'Envíos',
                    data: [2,4,3,5,8,6,9],
                    borderColor: '#92c832',
                    backgroundColor: 'rgba(146,200,50,.12)',
                    fill: true,
                    tension: .4
                }]
            },
            options: {
                responsive:true,
                plugins:{
                    legend:{display:false}
                }
            }
        });



    </script>
    {{-- =========================
SCRIPTS CHART RESPONSIVE
========================= --}}

    <script>

        Chart.defaults.maintainAspectRatio = false;
        Chart.defaults.responsive = true;





        courierCtx = document.getElementById('courierChart');

        new Chart(courierCtx,{
            type:'doughnut',

            data:{
                labels:['DHL','FedEx','UPS','Estafeta'],
                datasets:[{
                    data:[40,30,20,10],
                    backgroundColor:[
                        '#ffcc00',
                        '#4d148c',
                        '#5b2c18',
                        '#ef4444'
                    ],
                    borderWidth:0
                }]
            },

            options:{
                responsive:true,
                maintainAspectRatio:false,

                cutout:'72%',

                plugins:{
                    legend:{
                        position:'bottom',
                        labels:{
                            padding:18,
                            usePointStyle:true
                        }
                    }
                }
            }
        });

        const incomeCtx = document.getElementById('incomeChart');

        new Chart(incomeCtx,{
            type:'bar',

            data:{
                labels:['DHL','UPS','FedEx'],
                datasets:[{
                    data:[2800,1400,2500],
                    backgroundColor:[
                        '#ffcc00',
                        '#5b2c18',
                        '#4d148c'
                    ],
                    borderRadius:10
                }]
            },

            options:{
                responsive:true,
                maintainAspectRatio:false,

                plugins:{
                    legend:{
                        display:false
                    }
                },

                scales:{
                    x:{
                        grid:{
                            display:false
                        }
                    },
                    y:{
                        beginAtZero:true,
                        grid:{
                            color:'#eef2f7'
                        }
                    }
                }
            }
        });

    </script>

@endpush
