<x-app-layout>
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/modules/clients.css') }}">
    @endpush

    <div class="clients-shell">
        <div class="clients-header">
            <div>
                <div class="clients-kicker">SENVIOS · CLIENTES</div>
                <h1>Clientes</h1>
                <p>Maestro operativo, fiscal y logístico para CFDI 4.0, cotizaciones, envíos, contactos y direcciones.</p>
            </div>

            <a href="{{ route('clients.create') }}" class="senvios-btn-primary">
                + Nuevo cliente
            </a>
        </div>

        @if(session('success'))
            <div class="senvios-alert-success">{{ session('success') }}</div>
        @endif

        @include('clients.partials.kpis')
        @include('clients.partials.filters')

        <div class="clients-grid">
            @forelse($clients as $client)
                @include('clients.partials.card', ['client' => $client])
            @empty
                <div class="clients-empty">
                    <h3>No hay clientes registrados</h3>
                    <p>Crea tu primer cliente operativo para comenzar a cotizar y generar envíos.</p>
                </div>
            @endforelse
        </div>

        <div class="clients-pagination">
            {{ $clients->links() }}
        </div>
    </div>
</x-app-layout>
