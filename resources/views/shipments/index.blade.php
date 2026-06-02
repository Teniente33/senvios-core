@extends('layouts.app')

@section('content')

    @php
        $statusCards = [
            ['key' => 'created', 'label' => 'Creados', 'icon' => 'fa-box', 'count' => 0],
            ['key' => 'quoted', 'label' => 'Cotizados', 'icon' => 'fa-calculator', 'count' => 0],
            ['key' => 'paid', 'label' => 'Pagados', 'icon' => 'fa-credit-card', 'count' => 0],
            ['key' => 'pickup_pending', 'label' => 'Pickup Pendiente', 'icon' => 'fa-clock', 'count' => 0],
            ['key' => 'collected', 'label' => 'Recolectados', 'icon' => 'fa-truck-ramp-box', 'count' => 0],
            ['key' => 'in_transit', 'label' => 'En Tránsito', 'icon' => 'fa-truck-fast', 'count' => 0],
            ['key' => 'in_route', 'label' => 'En Ruta', 'icon' => 'fa-route', 'count' => 0],
            ['key' => 'customs', 'label' => 'Aduana', 'icon' => 'fa-building-shield', 'count' => 0],
            ['key' => 'delivered', 'label' => 'Entregados', 'icon' => 'fa-circle-check', 'count' => 0],
            ['key' => 'incident', 'label' => 'Incidencias', 'icon' => 'fa-triangle-exclamation', 'count' => 0],
            ['key' => 'returned', 'label' => 'Retornos', 'icon' => 'fa-rotate-left', 'count' => 0],
            ['key' => 'cancelled', 'label' => 'Cancelados', 'icon' => 'fa-circle-xmark', 'count' => 0],
        ];
    @endphp

    <div class="shipments-page">

        {{-- HEADER --}}
        <section class="shipments-header">
            <div>
                <span class="section-kicker">// ENVÍOS</span>
                <h1>Mis envíos</h1>
                <p>Sigue de cerca tus envíos, consulta y gestiona cada detalle.</p>
            </div>

            <a href="{{ route('shipments.create') }}" class="btn-create-shipment">
                <i class="fa-solid fa-plus"></i>
                Crear envío
            </a>
        </section>

        {{-- KPI GRID --}}
        <section class="shipment-status-grid">
            @foreach($statusCards as $card)
                <button class="shipment-status-card"
                        type="button"
                        data-status-filter="{{ $card['key'] }}">

                    <div class="status-icon">
                        <i class="fa-solid {{ $card['icon'] }}"></i>
                    </div>

                    <div class="status-info">
                        <span>{{ $card['label'] }}</span>
                        <strong>{{ $card['count'] }}</strong>
                    </div>

                </button>
            @endforeach
        </section>

        {{-- FILTERS --}}
        <section class="shipment-filters">
            <div class="filter-main">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text"
                           id="shipmentSearch"
                           placeholder="Busca por nombre, cliente o número de rastreo">
                </div>

                <button class="filter-button" type="button">
                    <i class="fa-solid fa-sliders"></i>
                    Filtros
                </button>
            </div>

            <div class="filter-row">
                <select id="carrierFilter">
                    <option value="">Carrier</option>
                    <option value="DHL">DHL</option>
                    <option value="FedEx">FedEx</option>
                    <option value="UPS">UPS</option>
                    <option value="Estafeta">Estafeta</option>
                    <option value="123Vuela">123Vuela</option>
                </select>

                <select id="statusFilter">
                    <option value="">Estado</option>
                    @foreach($statusCards as $card)
                        <option value="{{ $card['key'] }}">{{ $card['label'] }}</option>
                    @endforeach
                </select>

                <input type="date" id="dateFilter">

                <button type="button" id="clearShipmentFilters">
                    Limpiar filtros
                </button>
            </div>
        </section>

        {{-- LIST --}}
        <section class="shipment-list">

            @forelse($shipments as $shipment)

                <article class="shipment-card"
                         data-status="{{ $shipment->status ?? 'created' }}"
                         data-carrier="{{ $shipment->carrier ?? '' }}"
                         data-search="{{ strtolower(($shipment->tracking_number ?? '') . ' ' . ($shipment->receiver_name ?? '') . ' ' . ($shipment->sender_name ?? '')) }}"
                         data-date="{{ optional($shipment->created_at)->format('Y-m-d') }}">

                    {{-- TOP --}}
                    <div class="shipment-card-top">
                        <div class="shipment-created">
                            <input type="checkbox">
                            <div class="shipment-cube">
                                <i class="fa-solid fa-cube"></i>
                            </div>
                            <span>
                            {{ optional($shipment->created_at)->format('d/M/Y h:i a') ?? 'Fecha no disponible' }}
                        </span>
                        </div>

                        <span class="shipment-status-pill status-{{ $shipment->status ?? 'created' }}">
                        {{ strtoupper(str_replace('_', ' ', $shipment->status ?? 'created')) }}
                    </span>
                    </div>

                    {{-- BODY --}}
                    <div class="shipment-card-body">

                        {{-- CARRIER --}}
                        <div class="shipment-column carrier-column">
                            <span class="column-label">Paquetería</span>

                            <div class="carrier-block">
                                <div class="carrier-logo">
                                    {{ strtoupper(substr($shipment->carrier ?? 'SV', 0, 3)) }}
                                </div>

                                <div>
                                    <strong>{{ $shipment->carrier ?? 'Sin carrier' }}</strong>
                                    <small>{{ $shipment->service ?? 'Servicio no definido' }}</small>
                                </div>
                            </div>
                        </div>

                        {{-- TRACKING --}}
                        <div class="shipment-column">
                            <span class="column-label">Número de rastreo</span>

                            <div class="tracking-code">
                                {{ $shipment->tracking_number ?? 'SIN-GUIA' }}

                                <button type="button" title="Copiar">
                                    <i class="fa-regular fa-copy"></i>
                                </button>
                            </div>
                        </div>

                        {{-- DESTINATION --}}
                        <div class="shipment-column">
                            <span class="column-label">Destino</span>

                            <strong>
                                {{ $shipment->receiver_name ?? 'Destinatario no definido' }}
                            </strong>

                            <small>
                                {{ $shipment->destination_city ?? 'Destino pendiente' }}
                            </small>
                        </div>

                        {{-- DELIVERY --}}
                        <div class="shipment-column">
                            <span class="column-label">Entrega estimada</span>

                            <strong>
                                {{ $shipment->estimated_delivery ?? 'Programada' }}
                            </strong>

                            <small>
                                {{ optional($shipment->created_at)->addDays(3)->format('d/M/Y') ?? '-' }}
                            </small>
                        </div>

                        {{-- COST --}}
                        <div class="shipment-column price-column">
                            <span class="column-label">Precio</span>

                            <strong>
                                ${{ number_format($shipment->cost ?? 0, 2) }}
                            </strong>
                        </div>

                        {{-- ACTIONS --}}
                        <div class="shipment-actions">
                            <a href="{{ route('shipments.show', $shipment->id) }}" title="Ver">
                                <i class="fa-solid fa-eye"></i>
                            </a>

                            <a href="{{ route('shipments.edit', $shipment->id) }}" title="Editar">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>

                            <a href="#" title="Tracking">
                                <i class="fa-solid fa-location-dot"></i>
                            </a>

                            <a href="#" title="Etiqueta">
                                <i class="fa-solid fa-download"></i>
                            </a>
                        </div>

                    </div>

                    {{-- FOOTER --}}
                    <div class="shipment-card-footer">
                    <span>
                        <i class="fa-solid fa-location-dot"></i>
                        Origen: {{ $shipment->origin_city ?? 'No definido' }}
                    </span>

                        <span>
                        <i class="fa-solid fa-shield-halved"></i>
                        Protección: Sin SOS Protección
                    </span>

                        <span>
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        Cargo por aranceles: Destinatario
                    </span>
                    </div>

                </article>

            @empty

                <div class="shipment-empty-state">
                    <i class="fa-solid fa-box-open"></i>
                    <h3>No existen envíos registrados</h3>
                    <p>Cuando generes tu primer envío aparecerá aquí.</p>

                    <a href="{{ route('shipments.create') }}">
                        Crear primer envío
                    </a>
                </div>

            @endforelse

        </section>

    </div>

@endsection

@push('styles')
    <style>
        /* =========================================================
           SHIPMENTS PAGE
        ========================================================= */

        .shipments-page{
            padding:28px;
            background:#f4f7fb;
            min-height:calc(100vh - 80px);
        }

        /* =========================================================
           HEADER
        ========================================================= */

        .shipments-header{
            display:flex;
            align-items:flex-start;
            justify-content:space-between;
            gap:24px;
            margin-bottom:22px;
        }

        .section-kicker{
            display:block;
            color:#92c832;
            font-size:12px;
            font-weight:800;
            letter-spacing:3px;
            text-transform:uppercase;
            margin-bottom:8px;
        }

        .shipments-header h1{
            margin:0;
            color:#081c3a;
            font-size:42px;
            font-weight:900;
            line-height:1;
        }

        .shipments-header p{
            margin:10px 0 0;
            color:#64748b;
            font-size:15px;
        }

        .btn-create-shipment{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:10px;
            height:46px;
            padding:0 18px;
            border-radius:14px;
            background:#081c3a;
            color:#fff;
            font-size:14px;
            font-weight:800;
            text-decoration:none;
            transition:.2s ease;
        }

        .btn-create-shipment:hover{
            background:#0d2b5c;
            color:#fff;
            transform:translateY(-2px);
        }

        /* =========================================================
           KPI GRID
        ========================================================= */

        .shipment-status-grid{
            display:grid;
            grid-template-columns:repeat(6, minmax(0, 1fr));
            gap:14px;
            margin-bottom:18px;
        }

        .shipment-status-card{
            border:1px solid #e2e8f0;
            background:#fff;
            border-radius:18px;
            padding:16px;
            min-height:96px;
            display:flex;
            align-items:center;
            gap:14px;
            text-align:left;
            cursor:pointer;
            transition:.22s ease;
        }

        .shipment-status-card:hover,
        .shipment-status-card.active{
            transform:translateY(-4px);
            border-color:#92c832;
            box-shadow:0 18px 35px rgba(15,23,42,.08);
        }

        .status-icon{
            width:44px;
            height:44px;
            border-radius:14px;
            background:#f0f9e8;
            color:#92c832;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:18px;
            flex-shrink:0;
        }

        .status-info span{
            display:block;
            color:#64748b;
            font-size:12px;
            font-weight:800;
            text-transform:uppercase;
            letter-spacing:.6px;
        }

        .status-info strong{
            display:block;
            color:#081c3a;
            font-size:26px;
            font-weight:900;
            line-height:1.1;
            margin-top:4px;
        }

        /* =========================================================
           FILTERS
        ========================================================= */

        .shipment-filters{
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:18px;
            padding:16px;
            margin-bottom:18px;
        }

        .filter-main{
            display:flex;
            align-items:center;
            gap:14px;
        }

        .search-box{
            flex:1;
            height:48px;
            border:1px solid #dbe3ef;
            border-radius:14px;
            display:flex;
            align-items:center;
            gap:12px;
            padding:0 14px;
            background:#fff;
        }

        .search-box i{
            color:#64748b;
        }

        .search-box input{
            border:none;
            outline:none;
            width:100%;
            color:#081c3a;
            font-size:14px;
        }

        .filter-button{
            height:48px;
            padding:0 18px;
            border:1px solid #081c3a;
            border-radius:14px;
            background:#fff;
            color:#081c3a;
            font-weight:800;
            display:flex;
            align-items:center;
            gap:8px;
        }

        .filter-row{
            display:grid;
            grid-template-columns:repeat(4, minmax(0, 1fr));
            gap:12px;
            margin-top:14px;
        }

        .filter-row select,
        .filter-row input,
        .filter-row button{
            height:44px;
            border:1px solid #dbe3ef;
            border-radius:12px;
            padding:0 12px;
            background:#fff;
            color:#081c3a;
            font-size:14px;
        }

        .filter-row button{
            background:#f8fafc;
            font-weight:800;
        }

        /* =========================================================
           SHIPMENT LIST
        ========================================================= */

        .shipment-list{
            display:flex;
            flex-direction:column;
            gap:16px;
        }

        .shipment-card{
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:18px;
            overflow:hidden;
            box-shadow:0 8px 20px rgba(15,23,42,.04);
            transition:.22s ease;
        }

        .shipment-card:hover{
            transform:translateY(-3px);
            box-shadow:0 18px 40px rgba(15,23,42,.08);
        }

        .shipment-card-top{
            height:56px;
            padding:0 18px;
            border-bottom:1px solid #edf2f7;
            display:flex;
            align-items:center;
            justify-content:space-between;
        }

        .shipment-created{
            display:flex;
            align-items:center;
            gap:12px;
            color:#64748b;
            font-size:13px;
        }

        .shipment-created input{
            width:16px;
            height:16px;
        }

        .shipment-cube{
            width:34px;
            height:34px;
            border-radius:10px;
            background:#eef4ff;
            color:#2563eb;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .shipment-status-pill{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:7px 12px;
            border-radius:999px;
            font-size:12px;
            font-weight:900;
            background:#eef2ff;
            color:#1e3a8a;
        }

        .shipment-status-pill::before{
            content:"";
            width:8px;
            height:8px;
            border-radius:50%;
            background:currentColor;
        }

        .status-delivered{
            background:#dcfce7;
            color:#166534;
        }

        .status-incident,
        .status-returned,
        .status-cancelled{
            background:#fee2e2;
            color:#991b1b;
        }

        .status-in_transit,
        .status-pickup_pending{
            background:#fef3c7;
            color:#92400e;
        }

        .shipment-card-body{
            display:grid;
            grid-template-columns:1.25fr 1.15fr 1.6fr 1.25fr .9fr auto;
            gap:20px;
            align-items:center;
            padding:22px 18px;
        }

        .shipment-column{
            min-width:0;
        }

        .column-label{
            display:block;
            color:#334a9a;
            font-size:11px;
            font-weight:900;
            letter-spacing:.7px;
            text-transform:uppercase;
            margin-bottom:8px;
        }

        .shipment-column strong{
            display:block;
            color:#081c3a;
            font-size:15px;
            font-weight:900;
        }

        .shipment-column small{
            display:block;
            color:#64748b;
            font-size:13px;
            margin-top:4px;
        }

        .carrier-block{
            display:flex;
            align-items:center;
            gap:12px;
        }

        .carrier-logo{
            width:58px;
            height:48px;
            border-radius:10px;
            background:#ffcc00;
            color:#081c3a;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:13px;
            font-weight:900;
            flex-shrink:0;
        }

        .tracking-code{
            display:flex;
            align-items:center;
            gap:8px;
            color:#4338ca;
            font-size:14px;
            font-weight:900;
        }

        .tracking-code button{
            width:28px;
            height:28px;
            border:1px solid #dbe3ef;
            background:#fff;
            border-radius:8px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#081c3a;
        }

        .price-column strong{
            font-size:20px;
        }

        .shipment-actions{
            display:flex;
            align-items:center;
            gap:8px;
        }

        .shipment-actions a{
            width:38px;
            height:38px;
            border-radius:10px;
            background:#f4f7fb;
            color:#081c3a;
            display:flex;
            align-items:center;
            justify-content:center;
            text-decoration:none;
            transition:.2s ease;
        }

        .shipment-actions a:hover{
            background:#081c3a;
            color:#fff;
        }

        .shipment-card-footer{
            display:flex;
            flex-wrap:wrap;
            gap:18px;
            padding:14px 18px;
            border-top:1px solid #edf2f7;
            color:#64748b;
            font-size:12px;
        }

        .shipment-card-footer span{
            display:inline-flex;
            align-items:center;
            gap:6px;
        }

        .shipment-card-footer i{
            color:#92c832;
        }

        /* =========================================================
           EMPTY STATE
        ========================================================= */

        .shipment-empty-state{
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:18px;
            padding:70px 20px;
            text-align:center;
        }

        .shipment-empty-state i{
            color:#92c832;
            font-size:52px;
            margin-bottom:16px;
        }

        .shipment-empty-state h3{
            color:#081c3a;
            font-weight:900;
            margin-bottom:8px;
        }

        .shipment-empty-state p{
            color:#64748b;
        }

        .shipment-empty-state a{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            height:42px;
            padding:0 18px;
            border-radius:12px;
            background:#081c3a;
            color:#fff;
            font-weight:800;
            text-decoration:none;
            margin-top:10px;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media(max-width:1400px){
            .shipment-status-grid{
                grid-template-columns:repeat(4, minmax(0, 1fr));
            }

            .shipment-card-body{
                grid-template-columns:1fr 1fr 1fr;
            }

            .shipment-actions{
                grid-column:1 / -1;
            }
        }

        @media(max-width:992px){
            .shipments-page{
                padding:18px;
            }

            .shipments-header{
                flex-direction:column;
            }

            .shipment-status-grid{
                grid-template-columns:repeat(2, minmax(0, 1fr));
            }

            .filter-main{
                flex-direction:column;
            }

            .search-box,
            .filter-button{
                width:100%;
            }

            .filter-row{
                grid-template-columns:1fr;
            }

            .shipment-card-body{
                grid-template-columns:1fr;
            }
        }

        @media(max-width:576px){
            .shipments-header h1{
                font-size:34px;
            }

            .shipment-status-grid{
                grid-template-columns:1fr;
            }

            .shipment-card-top{
                height:auto;
                padding:14px;
                align-items:flex-start;
                gap:12px;
                flex-direction:column;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cards = document.querySelectorAll('[data-status-filter]');
            const shipments = document.querySelectorAll('.shipment-card');

            const searchInput = document.getElementById('shipmentSearch');
            const carrierFilter = document.getElementById('carrierFilter');
            const statusFilter = document.getElementById('statusFilter');
            const dateFilter = document.getElementById('dateFilter');
            const clearButton = document.getElementById('clearShipmentFilters');

            let activeStatus = '';

            function applyFilters() {
                const search = searchInput.value.toLowerCase();
                const carrier = carrierFilter.value;
                const status = statusFilter.value || activeStatus;
                const date = dateFilter.value;

                shipments.forEach(function (item) {
                    const matchesSearch = !search || item.dataset.search.includes(search);
                    const matchesCarrier = !carrier || item.dataset.carrier === carrier;
                    const matchesStatus = !status || item.dataset.status === status;
                    const matchesDate = !date || item.dataset.date === date;

                    item.style.display = matchesSearch && matchesCarrier && matchesStatus && matchesDate
                        ? ''
                        : 'none';
                });
            }

            cards.forEach(function (card) {
                card.addEventListener('click', function () {
                    cards.forEach(c => c.classList.remove('active'));

                    if (activeStatus === card.dataset.statusFilter) {
                        activeStatus = '';
                        statusFilter.value = '';
                    } else {
                        activeStatus = card.dataset.statusFilter;
                        statusFilter.value = activeStatus;
                        card.classList.add('active');
                    }

                    applyFilters();
                });
            });

            [searchInput, carrierFilter, statusFilter, dateFilter].forEach(function (input) {
                input.addEventListener('input', applyFilters);
                input.addEventListener('change', applyFilters);
            });

            clearButton.addEventListener('click', function () {
                activeStatus = '';
                searchInput.value = '';
                carrierFilter.value = '';
                statusFilter.value = '';
                dateFilter.value = '';

                cards.forEach(c => c.classList.remove('active'));

                applyFilters();
            });
        });
    </script>
@endpush
