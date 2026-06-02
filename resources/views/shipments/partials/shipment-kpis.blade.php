<div class="row g-3 mb-4">

    @php

        $cards = [

            'Creados',
            'Cotizados',
            'Pagados',
            'Pickup',
            'Recolectados',
            'En Tránsito',

            'En Ruta',
            'Aduana',
            'Entregados',
            'Incidencias',
            'Retornos',
            'Cancelados'

        ];

    @endphp

    @foreach($cards as $card)

        <div class="col-lg-2 col-md-3 col-sm-6">

            <a href="#"
               class="shipment-kpi">

            <span>

                {{ $card }}

            </span>

                <h3>

                    0

                </h3>

            </a>

        </div>

    @endforeach

</div>
