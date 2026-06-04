<div class="tracking-card">

    <div class="tracking-left">
        <div class="tracking-status-icon">
            <i class="fa-solid fa-box"></i>
        </div>
    </div>

    <div class="tracking-center">
        <div class="tracking-row">
            <h5>{{ $shipment->tracking_number }}</h5>

            <span class="carrier-badge">
                {{ $shipment->carrier }}
            </span>
        </div>

        <div class="tracking-dates">
            <span>
                <i class="fa-regular fa-calendar"></i>
                Enviado: {{ $shipment->created_at?->format('d/m/Y') }}
            </span>

            <span>
                <i class="fa-regular fa-calendar-check"></i>
                Entrega: {{ $shipment->delivered_at?->format('d/m/Y') ?? 'Pendiente' }}
            </span>
        </div>
    </div>

    <div class="tracking-days">
        <div class="days-number">
            {{ $shipment->days_in_transit ?? 0 }}
        </div>
        <span>días ruta</span>
    </div>

    <div class="tracking-status">
        <span class="status-pill status-{{ strtolower($shipment->status) }}">
            {{ $shipment->status }}
        </span>
    </div>

    <div class="tracking-action">
        <a href="#" class="btn-track-detail">
            <i class="fa-solid fa-clock-rotate-left"></i>
            Ver tracking
        </a>
    </div>

</div>
