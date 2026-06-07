<form method="GET" action="{{ route('clients.index') }}" class="clients-filter-box">
    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Buscar cliente, RFC, email o teléfono"
    >

    <select name="client_type">
        <option value="">Tipo</option>
        <option value="individual" @selected(request('client_type') === 'individual')>Persona física</option>
        <option value="business" @selected(request('client_type') === 'business')>Persona moral</option>
    </select>

    <select name="status">
        <option value="">Estatus</option>
        <option value="active" @selected(request('status') === 'active')>Activo</option>
        <option value="inactive" @selected(request('status') === 'inactive')>Inactivo</option>
    </select>

    <button type="submit">Filtrar</button>

    <a href="{{ route('clients.index') }}">Limpiar</a>
</form>
