<a href="{{ route('clients.show', $client) }}" class="client-card">
    <div class="client-card-header">
        <div>
            <span class="client-type-badge">{{ $client->type_label }}</span>
            <h3>{{ $client->legal_name }}</h3>
            <p>RFC: {{ $client->tax_id ?: 'Pendiente' }}</p>
        </div>

        <span class="client-status client-status-{{ $client->status }}">
            {{ $client->status_label }}
        </span>
    </div>

    <div class="client-card-main">
        <div>
            <span>Email</span>
            <strong>{{ $client->email ?: 'Sin email' }}</strong>
        </div>

        <div>
            <span>Teléfono</span>
            <strong>{{ $client->phone ?: 'Sin teléfono' }}</strong>
        </div>

        <div>
            <span>Direcciones</span>
            <strong>{{ $client->addresses_count }}</strong>
        </div>

        <div>
            <span>Contactos</span>
            <strong>{{ $client->contacts_count }}</strong>
        </div>
    </div>

    <div class="client-card-footer">
        <span>Ficha logística y fiscal</span>
        <strong>Ver perfil →</strong>
    </div>
</a>
