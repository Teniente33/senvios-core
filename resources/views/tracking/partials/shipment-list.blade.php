@php
    $shipments = $shipments ?? collect();
@endphp

<div class="tracking-section-title">
    Últimos envíos rastreados
    <span>20 más recientes</span>
</div>

<div class="tracking-list">

    @forelse($shipments as $shipment)

        @include('tracking.partials.shipment-card', [
            'shipment' => $shipment
        ])

    @empty

        <div class="shipment-empty-state">
            <i class="fa-solid fa-box-open"></i>

            <h3>No hay envíos para rastrear</h3>

            <p>Cuando generes tu primer envío aparecerá aquí.</p>
        </div>

    @endforelse

</div>
