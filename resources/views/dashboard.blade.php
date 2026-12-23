@extends('layouts.app')

@section('title', 'Inicio · Senvios')

@section('content')

    <div class="dash">

        {{-- Hero cotizador --}}
        <section class="dash-hero">
            <div class="dash-hero-text">
                @if (!empty($announcements) && $announcements->isNotEmpty())
                    <div class="hero-promos" id="heroPromos" aria-live="polite">
                        <i class="fa-solid fa-bullhorn hp-icon" aria-hidden="true"></i>
                        <div class="hp-viewport">
                            <div class="hp-track" id="hpTrack">
                                @foreach ($announcements as $i => $a)
                                    <div class="hero-promo">
                                        <span class="hp-tag"><i class="fa-solid {{ $a->typeIcon() }}" aria-hidden="true"></i> {{ $a->title ?: $a->typeLabel() }}</span>
                                        <span class="hp-msg">{{ $a->message }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @if ($announcements->count() > 1)
                            <span class="hp-dots">
                                @foreach ($announcements as $i => $a)
                                    <button type="button" class="hp-dot {{ $i === 0 ? 'active' : '' }}" data-goto="{{ $i }}" aria-label="Ver anuncio {{ $i + 1 }}"></button>
                                @endforeach
                            </span>
                        @endif
                    </div>
                @endif
                <h1>Cotiza tu envío</h1>
                <p>Compara tarifas y elige tu paquetería.</p>

                <form class="hero-form" method="GET" action="{{ route('quotes.create') }}">
                    <div class="hf-field">
                        <label for="heroOrigin">CP origen</label>
                        <div class="hf-input">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            <input id="heroOrigin" name="origin_zip" type="text" value="62000" maxlength="10" inputmode="numeric" autocomplete="off">
                        </div>
                    </div>

                    <div class="hf-field">
                        <label for="heroDest">CP destino</label>
                        <div class="hf-input">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                            <input id="heroDest" name="destination_zip" type="text" value="44100" maxlength="10" inputmode="numeric" autocomplete="off">
                        </div>
                    </div>

                    <div class="hf-field hf-field-weight">
                        <label for="heroWeight">Peso</label>
                        <div class="hf-input">
                            <i class="fa-solid fa-weight-hanging" aria-hidden="true"></i>
                            <select id="heroWeight" name="weight">
                                @foreach ([1, 2, 5, 10, 20, 30] as $w)
                                    <option value="{{ $w }}" {{ $w === 2 ? 'selected' : '' }}>{{ $w }} kg</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="hf-submit">Cotizar</button>
                </form>
            </div>

            <div class="dash-hero-art" aria-hidden="true">
                <svg viewBox="0 0 280 220" xmlns="http://www.w3.org/2000/svg" role="presentation">
                    <defs>
                        <linearGradient id="boxTop" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#f6c88a"/>
                            <stop offset="1" stop-color="#e8a75c"/>
                        </linearGradient>
                        <linearGradient id="boxSide" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#e39d52"/>
                            <stop offset="1" stop-color="#c97f36"/>
                        </linearGradient>
                        <linearGradient id="pinGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#3b82f6"/>
                            <stop offset="1" stop-color="#1d4ed8"/>
                        </linearGradient>
                    </defs>
                    <ellipse cx="150" cy="196" rx="92" ry="14" fill="rgba(15,23,42,.18)"/>
                    <path d="M60 166 C 20 150, 40 100, 80 112" fill="none" stroke="rgba(255,255,255,.65)" stroke-width="3" stroke-dasharray="7 8" stroke-linecap="round"/>
                    <path d="M214 108 C 250 130, 236 178, 186 190" fill="none" stroke="rgba(255,255,255,.55)" stroke-width="3" stroke-dasharray="7 8" stroke-linecap="round"/>
                    <polygon points="92,88 150,60 208,88 150,118" fill="url(#boxTop)"/>
                    <polygon points="92,88 150,118 150,182 92,152" fill="url(#boxSide)"/>
                    <polygon points="208,88 150,118 150,182 208,152" fill="#d08a41"/>
                    <polygon points="111,78 169,50 181,56 123,85" fill="#2563eb"/>
                    <rect x="146" y="92" width="4" height="34" fill="#f8fafc" opacity=".85"/>
                    <path d="M80 116 l-10 10 M196 120 l10 8" stroke="rgba(255,255,255,.7)" stroke-width="3" stroke-linecap="round"/>
                    <g transform="translate(176, 30)">
                        <path d="M14 0 C 6 0, 0 6, 0 14 C 0 25, 14 40, 14 40 C 14 40, 28 25, 28 14 C 28 6, 22 0, 14 0 Z" fill="url(#pinGrad)"/>
                        <circle cx="14" cy="14" r="5.5" fill="#fff"/>
                    </g>
                    <path d="M48 60 l-8 -6 M56 44 l-2 -10 M74 38 l6 -8" stroke="rgba(255,255,255,.75)" stroke-width="3.5" stroke-linecap="round"/>
                </svg>
            </div>
        </section>

        {{-- KPIs (4 cards) --}}
        <section class="dash-kpis">
            <a href="{{ route('shipments.index') }}" class="dash-kpi">
                <span class="dk-icon dk-blue"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i></span>
                <span class="dk-body">
                    <small>En tránsito</small>
                    <strong class="dk-blue-text">{{ $stats['in_transit'] }}</strong>
                </span>
            </a>

            <a href="{{ route('shipments.index') }}" class="dash-kpi">
                <span class="dk-icon dk-green"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
                <span class="dk-body">
                    <small>Entregados</small>
                    <strong class="dk-green-text">{{ $stats['delivered'] }}</strong>
                </span>
            </a>

            <a href="{{ route('wallet.pickups') }}" class="dash-kpi">
                <span class="dk-icon dk-amber"><i class="fa-solid fa-truck-pickup" aria-hidden="true"></i></span>
                <span class="dk-body">
                    <small>Recolecciones</small>
                    <strong class="dk-amber-text">{{ $stats['pickups'] }}</strong>
                </span>
            </a>

            <a href="{{ route('incidents.index') }}" class="dash-kpi">
                <span class="dk-icon dk-red"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></span>
                <span class="dk-body">
                    <small>Incidencias</small>
                    <strong class="dk-red-text">{{ $stats['incidents'] }}</strong>
                </span>
            </a>
        </section>

        @if (app(\App\Services\Logistics\LogisticsAccess::class)->canAccess(auth()->user()))
        <section class="dash-kpis" style="margin-top:4px;">
            <a href="{{ route('logistics.index') }}" class="dash-kpi">
                <span class="dk-icon" style="background:#e0f2f1;color:#0e8c84;"><i class="fa-solid fa-warehouse" aria-hidden="true"></i></span>
                <span class="dk-body">
                    <small>Logística</small>
                    <strong style="color:#0e8c84;font-size:20px;">Panel</strong>
                </span>
            </a>
        </section>
        @endif

        {{-- Rastreo rápido actualizable --}}
        <section class="dash-track">
            <div class="track-head">
                <h2><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Rastrear envío</h2>
                <span class="track-updated" id="trackUpdated"></span>
            </div>

            <form id="dashTrackForm" class="track-form" method="POST" action="{{ route('tracking.search') }}">
                @csrf
                <div class="track-input">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="text" id="dashTrackInput" name="tracking_number" placeholder="Número de guía"
                           autocomplete="off" required aria-label="Número de guía">
                </div>
                <button type="submit" class="track-btn">
                    <i class="fa-solid fa-location-crosshairs" aria-hidden="true"></i> Rastrear
                </button>
                <button type="button" id="dashTrackRefresh" class="track-refresh" hidden>
                    <i class="fa-solid fa-rotate" aria-hidden="true"></i> Actualizar
                </button>
            </form>

            <div id="dashTrackResult" class="track-result" hidden></div>
        </section>

        {{-- Envíos recientes --}}
        <section class="dash-recent">
            <div class="recent-head">
                <h2><i class="fa-solid fa-cube" aria-hidden="true"></i> Envíos recientes</h2>

                <div class="recent-tools">
                    <div class="recent-search">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input type="search" id="recentSearch" placeholder="Buscar guía" aria-label="Buscar guía" autocomplete="off">
                    </div>

                    <label class="recent-filter" for="recentStatus">
                        <i class="fa-solid fa-filter" aria-hidden="true"></i>
                        <select id="recentStatus" aria-label="Filtrar por estado">
                            <option value="">Filtros</option>
                            <option value="pending">Pendientes</option>
                            <option value="in_transit">En tránsito</option>
                            <option value="delivered">Entregados</option>
                            <option value="incident">Incidencias</option>
                        </select>
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </label>

                    <a href="{{ route('shipments.create') }}" class="recent-new">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i> Nuevo envío
                    </a>
                </div>
            </div>

            @if ($recentShipments->isEmpty())
                <div class="empty-state">
                    <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                    <p>Aún no hay envíos. Empieza cotizando un envío.</p>
                    <a href="{{ route('quotes.create') }}" class="btn-primary">Cotizar ahora</a>
                </div>
            @else
                @php
                    $statusMeta = [
                        'pending' => ['Pendiente', 'st-pending', 'fa-clock'],
                        'draft' => ['Borrador', 'st-pending', 'fa-pen'],
                        'in_transit' => ['En tránsito', 'st-transit', 'fa-truck-fast'],
                        'delivered' => ['Entregado', 'st-delivered', 'fa-circle-check'],
                        'incident' => ['Incidencia', 'st-incident', 'fa-triangle-exclamation'],
                        'cancelled' => ['Cancelado', 'st-cancelled', 'fa-ban'],
                    ];
                @endphp

                <div class="table-responsive">
                    <table class="recent-table" id="recentTable">
                        <thead>
                        <tr>
                            <th style="width:34px;"><input type="checkbox" id="recentCheckAll" aria-label="Seleccionar todos"></th>
                            <th>Guía</th>
                            <th>Destinatario</th>
                            <th>Destino</th>
                            <th>Paquetería</th>
                            <th>Estado</th>
                            <th>Importe</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($recentShipments as $shipment)
                            @php
                                $meta = $statusMeta[$shipment->status] ?? [ucfirst(str_replace('_', ' ', $shipment->status ?? 'Pendiente')), 'st-pending', 'fa-circle-dot'];
                            @endphp
                            <tr data-status="{{ $shipment->status }}" data-search="{{ strtolower($shipment->tracking_number.' '.$shipment->receiver_name.' '.$shipment->receiver_city.' '.$shipment->service_name) }}">
                                <td><input type="checkbox" class="recent-check" aria-label="Seleccionar envío {{ $shipment->tracking_number }}"></td>
                                <td><strong class="trk">{{ $shipment->tracking_number ?? '#'.$shipment->id }}</strong></td>
                                <td>{{ $shipment->receiver_name ?: '—' }}</td>
                                <td>
                                    <span class="dest">
                                        <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                        {{ trim(($shipment->receiver_city ? $shipment->receiver_city.', ' : '').($shipment->receiver_state ?: '')) ?: '—' }}
                                        @if ($shipment->receiver_postal_code)
                                            ({{ $shipment->receiver_postal_code }})
                                        @endif
                                    </span>
                                </td>
                                <td><span class="carrier">{{ $shipment->service_name ?: '—' }}</span></td>
                                <td><span class="status-pill {{ $meta[1] }}"><i class="fa-solid {{ $meta[2] }}" aria-hidden="true"></i> {{ $meta[0] }}</span></td>
                                <td><strong class="amount">${{ number_format((float) $shipment->service_price, 2) }} MXN</strong></td>
                                <td>
                                    <a href="{{ route('shipments.show', $shipment) }}" class="row-more" title="Ver envío" aria-label="Ver envío {{ $shipment->tracking_number }}">
                                        <i class="fa-solid fa-ellipsis" aria-hidden="true"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <p class="recent-empty" id="recentEmpty" hidden>No hay envíos que coincidan con tu búsqueda.</p>
                </div>
            @endif
        </section>

    </div>

@endsection

@push('styles')
    <style>
        .dash {
            display: flex;
            flex-direction: column;
            gap: 18px;
            max-width: 1320px;
        }

        /* ── Hero ─────────────────────────────────────────── */
        .dash-hero {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 34px 38px;
            border-radius: 22px;
            background: linear-gradient(115deg, #2563eb 0%, #7c3aed 55%, #ec4899 130%);
            color: #fff;
            box-shadow: 0 18px 40px rgba(124, 58, 237, .25);
        }
        .dash-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 82% 20%, rgba(255, 255, 255, .22), transparent 46%),
                        radial-gradient(circle at 8% 110%, rgba(255, 255, 255, .14), transparent 42%);
            pointer-events: none;
        }
        .dash-hero-text { position: relative; z-index: 1; flex: 1; min-width: 0; }

        /* ── Anuncios dinámicos en la caja de Inicio ────── */
        .hero-promos {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .22);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            max-width: 100%;
        }
        .hp-icon { font-size: 14px; color: #fde68a; flex-shrink: 0; }
        .hp-viewport { min-width: 0; flex: 1; overflow: hidden; }
        .hp-track { display: flex; transition: transform .65s cubic-bezier(.4, 0, .2, 1); will-change: transform; }
        .hero-promo { flex: 0 0 100%; min-width: 0; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .hp-tag {
            display: inline-flex; align-items: center; gap: 6px; flex-shrink: 0;
            padding: 3px 10px; border-radius: 999px;
            background: #fff; color: #6d28d9;
            font-size: 11.5px; font-weight: 800; letter-spacing: .3px; text-transform: uppercase;
        }
        .hp-msg { font-size: 13.5px; font-weight: 600; color: #fff; line-height: 1.35; }
        .hp-dots { display: inline-flex; align-items: center; gap: 5px; flex-shrink: 0; }
        .hp-dot {
            width: 7px; height: 7px; padding: 0; border-radius: 50%; border: none;
            background: rgba(255, 255, 255, .45); cursor: pointer;
            transition: transform .15s ease, background-color .15s ease;
        }
        .hp-dot.active { background: #fff; transform: scale(1.25); }
        @media (max-width: 600px) {
            .hero-promos { border-radius: 16px; align-items: flex-start; }
            .hp-icon { display: none; }
        }

        .dash-hero-text h1 {
            margin: 0;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -.8px;
            color: #fff;
        }
        .dash-hero-text p { margin: 6px 0 20px; font-size: 15px; color: #dbeafe; }

        .hero-form {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .22);
            border-radius: 18px;
            padding: 14px;
            max-width: 760px;
        }
        .hf-field { display: flex; flex-direction: column; gap: 5px; flex: 1; min-width: 130px; }
        .hf-field-weight { flex: 0 0 120px; min-width: 110px; }
        .hf-field label { font-size: 12px; font-weight: 700; color: #e0e7ff; }
        .hf-input {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            border-radius: 12px;
            padding: 0 12px;
            height: 44px;
            border: 1px solid transparent;
            transition: box-shadow .15s ease, border-color .15s ease;
        }
        .hf-input:focus-within { border-color: #c4b5fd; box-shadow: 0 0 0 3px rgba(196, 181, 253, .55); }
        .hf-input i { color: #64748b; font-size: 14px; flex-shrink: 0; }
        .hf-input input,
        .hf-input select {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent !important;
            width: 100%;
            height: 100%;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 600;
            color: #0f172a;
            padding: 0 !important;
            border-radius: 0 !important;
            -webkit-appearance: none;
            appearance: none;
        }
        .hf-field-weight .hf-input { position: relative; }
        .hf-field-weight .hf-input::after {
            content: "\f078";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            font-size: 11px;
            color: #64748b;
            pointer-events: none;
        }
        .hf-submit {
            height: 44px;
            padding: 0 26px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 55%, #ec4899 100%);
            color: #fff;
            font-family: inherit;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(124, 58, 237, .35);
            transition: filter .15s ease, transform .1s ease;
            flex-shrink: 0;
        }
        .hf-submit:hover { filter: brightness(.94); transform: translateY(-1px); }
        .hf-submit:active { transform: translateY(1px); }
        .hf-submit:focus-visible { outline: 3px solid rgba(255, 255, 255, .65); outline-offset: 2px; }

        .dash-hero-art { position: relative; z-index: 1; width: 250px; flex-shrink: 0; }
        .dash-hero-art svg { display: block; width: 100%; height: auto; }

        /* ── KPIs ─────────────────────────────────────────── */
        .dash-kpis {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }
        .dash-kpi {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px 20px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            text-decoration: none;
            color: var(--ink);
            box-shadow: 0 2px 6px rgba(15, 23, 42, .05), 0 10px 26px rgba(15, 23, 42, .06);
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
            min-width: 0;
        }
        .dash-kpi:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(15, 23, 42, .10); border-color: #dbeafe; }
        .dk-icon {
            width: 56px;
            height: 56px;
            border-radius: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .dk-body { display: flex; flex-direction: column; min-width: 0; }
        .dk-body small { font-size: 13.5px; font-weight: 600; color: #475569; }
        .dk-body strong { font-family: "Sora", system-ui, sans-serif; font-size: 32px; font-weight: 800; line-height: 1.1; }

        .dk-blue { background: #eff6ff; color: #2563eb; }
        .dk-green { background: #e6f7ee; color: #16a34a; }
        .dk-amber { background: #fff4e5; color: #d97706; }
        .dk-red { background: #ffe9ec; color: #dc2626; }
        .dk-blue-text { color: #2563eb; }
        .dk-green-text { color: #15803d; }
        .dk-amber-text { color: #d97706; }
        .dk-red-text { color: #dc2626; }

        /* ── Rastreo rápido ───────────────────────────────── */
        .dash-track {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 18px 22px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, .05), 0 10px 26px rgba(15, 23, 42, .06);
        }
        .track-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
        .track-head h2 {
            display: inline-flex; align-items: center; gap: 10px; margin: 0;
            font-size: 18px; font-weight: 700; color: var(--ink);
        }
        .track-head h2 i { color: #7c3aed; font-size: 16px; }
        .track-updated { font-size: 12px; color: #64748b; }

        .track-form { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .track-input {
            display: flex; align-items: center; gap: 8px; flex: 1; min-width: 220px;
            height: 44px; padding: 0 14px; border: 1px solid var(--border);
            border-radius: 12px; background: #fff;
        }
        .track-input:focus-within { border-color: #c4b5fd; box-shadow: 0 0 0 3px rgba(124, 58, 237, .12); }
        .track-input i { color: #94a3b8; font-size: 13px; }
        .track-input input {
            border: none !important; outline: none !important; box-shadow: none !important;
            background: transparent !important; width: 100%; height: 100%;
            font-family: inherit; font-size: 14.5px; color: var(--ink);
            padding: 0 !important; border-radius: 0 !important;
        }
        .track-btn, .track-refresh {
            display: inline-flex; align-items: center; gap: 8px;
            height: 44px; padding: 0 20px; border: none; border-radius: 12px;
            font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer;
            transition: filter .15s ease, transform .1s ease;
        }
        .track-btn {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 55%, #ec4899 100%);
            color: #fff; box-shadow: 0 4px 14px rgba(124, 58, 237, .28);
        }
        .track-btn:hover { filter: brightness(.94); transform: translateY(-1px); }
        .track-refresh { background: #f1f0ff; color: #6d28d9; border: 1px solid #ddd6fe; }
        .track-refresh:hover { background: #e9e5ff; }
        .track-refresh.is-loading i { animation: spin .8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .track-result { margin-top: 14px; border-top: 1px solid #f1f5f9; padding-top: 14px; }
        .track-result.error { color: #b91c1c; font-size: 14px; }
        .tr-main { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .tr-code { font-size: 15px; font-weight: 800; color: var(--ink); }
        .tr-service { font-size: 12.5px; color: #64748b; }
        .tr-meta { margin-top: 8px; font-size: 13.5px; color: #334155; line-height: 1.5; }
        .tr-meta small { display: block; color: #94a3b8; font-size: 12px; margin-top: 2px; }

        /* ── Recientes ────────────────────────────────────── */
        .dash-recent {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 20px 22px 10px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, .05), 0 10px 26px rgba(15, 23, 42, .06);
        }
        .recent-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 14px;
        }
        .recent-head h2 {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            font-size: 19px;
            font-weight: 700;
            color: var(--ink);
        }
        .recent-head h2 i { color: #7c3aed; font-size: 17px; }
        .recent-tools { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

        .recent-search {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            height: 40px;
            padding: 0 12px;
            min-width: 220px;
        }
        .recent-search:focus-within { border-color: #c4b5fd; box-shadow: 0 0 0 3px rgba(124, 58, 237, .12); }
        .recent-search i { color: #94a3b8; font-size: 13px; }
        .recent-search input {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent !important;
            padding: 0 !important;
            width: 100%;
            font-family: inherit;
            font-size: 14px;
            color: var(--ink);
            border-radius: 0 !important;
        }

        .recent-filter {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 40px;
            padding: 0 12px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            color: #334155;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .recent-filter i { font-size: 12px; color: #64748b; }
        .recent-filter select {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent !important;
            padding: 0 2px !important;
            height: 100%;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            -webkit-appearance: none;
            appearance: none;
            border-radius: 0 !important;
        }
        .recent-filter select option { color: #0f172a; }

        .recent-new {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 40px;
            padding: 0 16px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 55%, #ec4899 100%);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(124, 58, 237, .28);
            transition: filter .15s ease, transform .1s ease;
        }
        .recent-new:hover { filter: brightness(.94); color: #fff; transform: translateY(-1px); }

        .table-responsive { overflow-x: auto; }
        .recent-table { width: 100%; border-collapse: collapse; min-width: 760px; }
        .recent-table th {
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            padding: 11px 10px;
            background: #f8fafc;
            border-bottom: 1px solid #eef2f7;
            white-space: nowrap;
        }
        .recent-table th:first-child { border-radius: 10px 0 0 10px; }
        .recent-table th:last-child { border-radius: 0 10px 10px 0; }
        .recent-table td {
            padding: 14px 10px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
            color: #334155;
            vertical-align: middle;
        }
        .recent-table tbody tr:hover { background: #f8faff; }
        .recent-table tbody tr:last-child td { border-bottom: none; }
        .recent-table input[type="checkbox"] { width: 16px; height: 16px; accent-color: #2563eb; cursor: pointer; }
        .trk { font-size: 13.5px; font-weight: 700; color: #0f172a; white-space: nowrap; }
        .dest { display: inline-flex; align-items: center; gap: 6px; }
        .dest i { color: #64748b; font-size: 12px; }
        .carrier { font-weight: 600; color: #2563eb; }
        .amount { font-size: 14px; font-weight: 700; color: #0f172a; white-space: nowrap; }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            white-space: nowrap;
        }
        .status-pill i { font-size: 11px; }
        .st-transit { background: #eff6ff; color: #2563eb; }
        .st-delivered { background: #e6f7ee; color: #15803d; }
        .st-pending { background: #fff4e5; color: #b45309; }
        .st-incident { background: #ffe9ec; color: #dc2626; }
        .st-cancelled { background: #f1f5f9; color: #64748b; }

        .row-more {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            text-decoration: none;
            transition: background-color .15s ease, color .15s ease;
        }
        .row-more:hover { background: #f1f0ff; color: #7c3aed; }

        .recent-empty { text-align: center; color: var(--muted); padding: 22px 0; font-size: 14px; }

        .empty-state { text-align: center; padding: 34px 16px; color: var(--muted); }
        .empty-state i { font-size: 30px; color: #7c3aed; margin-bottom: 10px; }
        .empty-state p { margin: 0 0 14px; }
        .empty-state .btn-primary { display: inline-block; text-decoration: none; padding: 10px 18px; border-radius: 12px; font-weight: 600; }

        @media (max-width: 1100px) {
            .dash-kpis { grid-template-columns: repeat(2, 1fr); }
            .dash-hero-art { width: 190px; }
        }
        @media (max-width: 768px) {
            .dash-hero { flex-direction: column; align-items: stretch; padding: 24px 20px; }
            .dash-hero-text h1 { font-size: 26px; }
            .dash-hero-art { display: none; }
            .hero-form { padding: 12px; }
            .hf-field { flex: 1 1 120px; }
            .hf-field-weight { flex: 1 1 100px; }
            .hf-submit { flex: 1 1 100%; }
            .dash-recent { padding: 16px 14px 8px; }
            .recent-tools { width: 100%; }
            .recent-search { flex: 1 1 100%; }
            .recent-new { flex: 1; justify-content: center; }
        }
        @media (max-width: 520px) {
            .dash-kpis { grid-template-columns: 1fr; }
            .dk-icon { width: 48px; height: 48px; font-size: 19px; }
            .dk-body strong { font-size: 26px; }
        }
    </style>
@endpush

@push('scripts')
    <script>
        (function () {
            var search = document.getElementById('recentSearch');
            var status = document.getElementById('recentStatus');
            var table = document.getElementById('recentTable');
            var empty = document.getElementById('recentEmpty');
            if (!table) return;

            var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
            function applyFilters() {
                var q = (search ? search.value : '').trim().toLowerCase();
                var s = status ? status.value : '';
                var visible = 0;
                rows.forEach(function (row) {
                    var hay = row.getAttribute('data-search') || row.textContent.toLowerCase();
                    var st = row.getAttribute('data-status') || '';
                    var matchQ = !q || hay.indexOf(q) !== -1;
                    var matchS = !s || st === s || (s === 'pending' && (st === 'pending' || st === 'draft'));
                    var show = matchQ && matchS;
                    row.style.display = show ? '' : 'none';
                    if (show) visible++;
                });
                if (empty) empty.hidden = visible !== 0;
            }
            if (search) search.addEventListener('input', applyFilters);
            if (status) status.addEventListener('change', applyFilters);

            var all = document.getElementById('recentCheckAll');
            if (all) {
                all.addEventListener('change', function () {
                    table.querySelectorAll('.recent-check').forEach(function (c) { c.checked = all.checked; });
                });
            }
        })();

        // Rastreo rápido + actualizar contenido
        (function () {
            var form = document.getElementById('dashTrackForm');
            var input = document.getElementById('dashTrackInput');
            var box = document.getElementById('dashTrackResult');
            var refresh = document.getElementById('dashTrackRefresh');
            var updated = document.getElementById('trackUpdated');
            if (!form || !input || !box) return;
            var token = form.querySelector('input[name="_token"]').value;
            var lastNumber = '';

            function esc(v) {
                var d = document.createElement('div');
                d.textContent = v == null ? '—' : v;
                return d.innerHTML;
            }
            function fmt(iso) {
                if (!iso) return '—';
                var d = new Date(iso);
                if (isNaN(d.getTime())) return '—';
                return d.toLocaleString('es-MX', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
            }
            function nowLabel() {
                if (!updated) return;
                updated.textContent = 'Actualizado ' + new Date().toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });
            }

            async function load(number, viaRefresh) {
                number = (number || '').trim();
                if (!number) return;
                lastNumber = number;
                if (refresh) {
                    refresh.hidden = false;
                    refresh.classList.add('is-loading');
                }
                box.hidden = false;
                if (!viaRefresh) {
                    box.classList.remove('error');
                    box.innerHTML = '<span style="color:#64748b;font-size:14px;"><i class="fa-solid fa-spinner fa-spin"></i> Consultando rastreo…</span>';
                }
                try {
                    var res = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'Content-Type': 'application/json' },
                        body: JSON.stringify({ tracking_number: number })
                    });
                    var data = await res.json();
                    if (refresh) refresh.classList.remove('is-loading');
                    if (!res.ok || !data.success) {
                        box.classList.add('error');
                        box.innerHTML = esc(data.message || 'No se encontró el envío.');
                        return;
                    }
                    box.classList.remove('error');
                    var s = data.shipment || {};
                    var ev = (data.events || [])[0];
                    var pill = {
                        created: 'st-pending', pending: 'st-pending', pickup_scheduled: 'st-transit', picked_up: 'st-transit',
                        in_transit: 'st-transit', out_for_delivery: 'st-transit', delivered: 'st-delivered',
                        exception: 'st-incident', delivery_failed: 'st-incident', returned: 'st-cancelled', cancelled: 'st-cancelled'
                    }[s.normalized_status] || 'st-pending';
                    var html = '<div class="tr-main"><div><span class="tr-code">' + esc(s.tracking_number) + '</span>'
                        + '<div class="tr-service">' + esc(s.service_name || '') + '</div></div>'
                        + '<span class="status-pill ' + pill + '">' + esc(s.status_label || s.normalized_status || '—') + '</span></div>';
                    if (ev) {
                        var loc = [ev.city || ev.location, ev.province].filter(Boolean).join(', ');
                        html += '<div class="tr-meta"><strong>' + esc(ev.status_label || ev.status || 'Último evento') + '</strong>'
                            + (ev.description ? '<br>' + esc(ev.description) : '')
                            + '<small>' + esc(fmt(ev.event_date)) + (loc ? ' · ' + esc(loc) : '') + '</small></div>';
                    } else {
                        html += '<div class="tr-meta">Sin eventos registrados.<small>Última sincronización: ' + esc(fmt(s.last_synced_at)) + '</small></div>';
                    }
                    box.innerHTML = html;
                    nowLabel();
                } catch (e) {
                    if (refresh) refresh.classList.remove('is-loading');
                    box.classList.add('error');
                    box.innerHTML = 'Error al consultar el rastreo.';
                }
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                load(input.value);
            });
            if (refresh) {
                refresh.addEventListener('click', function () {
                    load(lastNumber || input.value, true);
                });
            }
        })();
    </script>
    <script>
        (function () {
            var wrap = document.getElementById('heroPromos');
            if (!wrap) return;
            var track = wrap.querySelector('#hpTrack') || wrap.querySelector('.hp-track');
            var items = wrap.querySelectorAll('.hero-promo');
            var dots = wrap.querySelectorAll('.hp-dot');
            if (!track || items.length < 2) return;
            var current = 0;
            var timer = null;
            function show(index) {
                current = (index + items.length) % items.length;
                track.style.transform = 'translateX(-' + (current * 100) + '%)';
                dots.forEach(function (dot, i) {
                    dot.classList.toggle('active', i === current);
                });
            }
            function start() {
                clearInterval(timer);
                timer = setInterval(function () { show(current + 1); }, 5500);
            }
            dots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    show(parseInt(dot.dataset.goto, 10) || 0);
                    start();
                });
            });
            wrap.addEventListener('mouseenter', function () { clearInterval(timer); });
            wrap.addEventListener('mouseleave', start);
            start();
        })();
    </script>
@endpush
