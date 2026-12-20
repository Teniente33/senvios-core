@extends('layouts.app')

@section('content')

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

        <div class="table-card" style="margin-top:14px; overflow-x:auto;">
            <table class="wallet-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Paquetería</th>
                        <th>Guía</th>
                        <th>Paquetes</th>
                        <th>Dirección</th>
                        <th>Horario</th>
                        <th>Folio</th>
                        <th>Estado</th>
                        <th>Qué corregir</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pickups as $pickup)
                        <tr>
                            <td>{{ $pickup->scheduled_date?->format('d/m/Y') }}</td>
                            <td>{{ $pickup->shipment?->service_name ?? '—' }}</td>
                            <td>{{ $pickup->shipment?->tracking_number ?? '—' }}</td>
                            <td>{{ $pickup->packages }}</td>
                            <td>{{ $pickup->address }}</td>
                            <td>{{ $pickup->preferred_time ?: '—' }}</td>
                            <td>REC-{{ str_pad($pickup->id, 6, '0', STR_PAD_LEFT) }}</td>
                            <td><span class="pill {{ $pickup->status }}">{{ $pickup->status }}</span></td>
                            <td>{{ $pickup->correction ?: '—' }}</td>
                            <td>
                                <form method="POST" action="{{ route('wallet.pickups.destroy', $pickup) }}" onsubmit="return confirm('¿Cancelar recolección?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-light">Cancelar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="muted pad">Aún no tienes recolecciones agendadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection

@include('wallet.partials.styles')