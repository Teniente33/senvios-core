<div class="shipment-card">

    <div class="shipment-left">

        <div class="carrier-logo">

            DHL

        </div>

        <div>

            <small>
                Carrier
            </small>

            <h5>
                DHL Express
            </h5>

        </div>

    </div>

    <div class="shipment-center">

        <div>

            <small>
                Tracking
            </small>

            <strong>

                {{ $shipment->tracking_number ?? 'SENV000001' }}

            </strong>

        </div>

        <div>

            <small>
                Destinatario
            </small>

            <strong>

                Juan Pérez

            </strong>

        </div>

        <div>

            <small>
                Ruta
            </small>

            <strong>

                Cuernavaca → Monterrey

            </strong>

        </div>

    </div>

    <div class="shipment-right">

        <div>

            <small>
                Estado
            </small>

            <span class="badge bg-success">

                ENTREGADO

            </span>

        </div>

        <div>

            <small>
                Costo
            </small>

            <h5>

                $325.00

            </h5>

        </div>

        <div class="actions">

            <a
                href="#"
                class="btn-action">

                <i class="fa-solid fa-eye"></i>

            </a>

            <a
                href="#"
                class="btn-action">

                <i class="fa-solid fa-pen"></i>

            </a>

            <a
                href="#"
                class="btn-action">

                <i class="fa-solid fa-location-dot"></i>

            </a>

        </div>

    </div>

</div>
