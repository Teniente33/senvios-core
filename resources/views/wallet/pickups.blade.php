@extends('layouts.app')

@section('content')

    @include('partials.table-styles')

    <div class="wallet-page" id="wallet-top">

        <div class="wallet-hero">
            <div class="wallet-hero-text">
                <span class="section-kicker">// RECOLECCIONES</span>
                <h1 class="page-title">Recolecciones</h1>
                <p class="muted">Agenda la recolección de un envío existente en tu domicilio.</p>
            </div>
        </div>

        @if (session('status'))
            <div class="flash-ok">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <strong>Revisa los datos:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="cm-box" method="POST" action="{{ route('wallet.pickups.store') }}">
            @csrf
            <label>Envío existente</label>
            <select name="shipment_id" required>
                <option value="">Selecciona un envío</option>
                @foreach ($shipments as $shipment)
                    <option value="{{ $shipment->id }}">{{ $shipment->tracking_number ?? $shipment->id }} — {{ $shipment->receiver_name }} ({{ $shipment->receiver_city }})</option>
                @endforeach
            </select>
            <div class="cm-grid-2" style="margin-top:12px;">
                <div>
                    <label>Fecha de recolección</label>
                    <input type="date" name="scheduled_date" required>
                </div>
                <div>
                    <label>Hora preferida</label>
                    <input type="time" name="preferred_time">
                </div>
            </div>
            <label>Dirección de recolección</label>
            <input type="text" name="address" placeholder="Calle, número, colonia, ciudad" required>
            <label>Paquetes (cantidad)</label>
            <input type="number" name="packages" min="1" value="1" required>
            <button type="submit" class="btn-primary" style="margin-top:12px;">Agendar recolección</button>
        </form>

        <form method="GET" action="{{ route('wallet.pickups') }}" class="table-toolbar" style="margin-top:14px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por folio o guía..." class="search-input">
            <div class="table-filters">
                <select name="carrier">
                    <option value="">Paquetería</option>
                    @foreach ($carriers as $c)
                        <option value="{{ $c }}" @selected(request('carrier') === $c)>{{ $c }}</option>
                    @endforeach
                </select>
                <select name="status">
                    <option value="">Estado</option>
                    @foreach (['scheduled','confirmed','in_progress','collected','cancelled','failed','requires_attention'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                    @endforeach
                </select>
                @include('partials.date-range-filter')
                <input type="date" name="date_from" value="{{ request('date_from') }}" title="Desde">
                <input type="date" name="date_to" value="{{ request('date_to') }}" title="Hasta">
                <select name="per_page">
                    @foreach ([10,25,50,100] as $pp)
                        <option value="{{ $pp }}" @selected((int)request('per_page',10) === $pp)>{{ $pp }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-compact primary"><i class="fa-solid fa-filter"></i> Filtrar</button>
            <a href="{{ route('wallet.pickups') }}" class="btn-compact"><i class="fa-solid fa-xmark"></i> Limpiar</a>
            <a href="{{ route('wallet.pickups.export', request()->query()) }}" class="btn-compact"><i class="fa-solid fa-download"></i> CSV</a>
        </form>

        <div class="table-card" style="margin-top:14px; overflow-x:auto;">
            @if ($pickups->isEmpty())
                <div class="empty-state-pro">
                    <i class="fa-solid fa-truck-pickup"></i>
                    <h3>No tienes recolecciones programadas</h3>
                    <p>Agenda una recolección para un envío existente.</p>
                </div>
            @else
                <table class="senvios-table">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Fecha de recolección</th>
                            <th>Horario</th>
                            <th>Paquetería</th>
                            <th>Número de guía</th>
                            <th>Paquetes</th>
                            <th>Dirección</th>
                            <th>Estado</th>
                            <th>Incidencias</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pickups as $pickup)
                            @php
                                $incCount = $pickup->shipment?->incidents?->count() ?? 0;
                            @endphp
                            <tr>
                                <td><strong>REC-{{ str_pad($pickup->id, 6, '0', STR_PAD_LEFT) }}</strong></td>
                                <td>{{ $pickup->scheduled_date?->format('d/m/Y') }}</td>
                                <td>{{ $pickup->preferred_time ?: '—' }}</td>
                                <td>{{ $pickup->shipment?->service_name ?? '—' }}</td>
                                <td>{{ $pickup->shipment?->tracking_number ?? '—' }}</td>
                                <td>{{ $pickup->packages }}</td>
                                <td title="{{ $pickup->address }}">{{ \Illuminate\Support\Str::limit($pickup->address, 30) }}</td>
                                <td><span class="pill {{ $pickup->status }}">{{ $pickup->status }}</span></td>
                                <td>
                                    @if ($incCount > 0)
                                        <a href="{{ route('incidents.index') }}" class="btn-compact">{{ $incCount }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="actions">
                                    <div class="ctx-menu">
                                        <button type="button" class="ctx-trigger" onclick="toggleCtx(this)"><i class="fa-solid fa-ellipsis-vertical"></i></button>
                                        <div class="ctx-dropdown">
                                            <a href="{{ route('shipments.show', $pickup->shipment) }}">Ver detalles</a>
                                            <a href="{{ route('shipments.show', $pickup->shipment) }}">Consultar guía</a>
                                            <form method="POST" action="{{ route('wallet.pickups.destroy', $pickup) }}" onsubmit="return confirm('¿Cancelar recolección?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit">Cancelar</button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mobile-cards">
                    @foreach ($pickups as $pickup)
                        <div class="mobile-card">
                            <div class="mc-row"><span class="mc-label">Folio</span><span>REC-{{ str_pad($pickup->id,6,'0',STR_PAD_LEFT) }}</span></div>
                            <div class="mc-row"><span class="mc-label">Fecha</span><span>{{ $pickup->scheduled_date?->format('d/m/Y') }}</span></div>
                            <div class="mc-row"><span class="mc-label">Horario</span><span>{{ $pickup->preferred_time ?: '—' }}</span></div>
                            <div class="mc-row"><span class="mc-label">Paquetería</span><span>{{ $pickup->shipment?->service_name ?? '—' }}</span></div>
                            <div class="mc-row"><span class="mc-label">Guía</span><span>{{ $pickup->shipment?->tracking_number ?? '—' }}</span></div>
                            <div class="mc-row"><span class="mc-label">Paquetes</span><span>{{ $pickup->packages }}</span></div>
                            <div class="mc-row"><span class="mc-label">Dirección</span><span>{{ $pickup->address }}</span></div>
                            <div class="mc-row"><span class="mc-label">Estado</span><span class="pill {{ $pickup->status }}">{{ $pickup->status }}</span></div>
                            <div style="margin-top:10px;">
                                <form method="POST" action="{{ route('wallet.pickups.destroy', $pickup) }}" onsubmit="return confirm('¿Cancelar recolección?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-light">Cancelar</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="pagination-bar">
                    <div>Mostrando {{ $pickups->firstItem() }}–{{ $pickups->lastItem() }} de {{ $pickups->total() }}</div>
                    <div>{{ $pickups->links() }}</div>
                </div>
            @endif
        </div>

    </div>

@endsection

@include('wallet.partials.styles')