<a
    href="{{ route('clients.show',$client) }}"
    class="shipment-card">

    <div>

        <strong>

            {{ $client->business_name
                ?: $client->first_name.' '.$client->last_name }}

        </strong>

    </div>

    <div>

        RFC:
        {{ $client->rfc }}

    </div>

    <div>

        {{ $client->email }}

    </div>

    <div>

        Tipo:
        {{ $client->client_type }}

    </div>

</a>
