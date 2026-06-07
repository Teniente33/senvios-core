<div class="clients-kpi-grid">
    <div class="clients-kpi-card">
        <span>Total clientes</span>
        <strong>{{ $kpis['total'] }}</strong>
    </div>

    <div class="clients-kpi-card">
        <span>Activos</span>
        <strong>{{ $kpis['active'] }}</strong>
    </div>

    <div class="clients-kpi-card">
        <span>Inactivos</span>
        <strong>{{ $kpis['inactive'] }}</strong>
    </div>

    <div class="clients-kpi-card">
        <span>Personas morales</span>
        <strong>{{ $kpis['business'] }}</strong>
    </div>

    <div class="clients-kpi-card">
        <span>Nuevos este mes</span>
        <strong>{{ $kpis['new_this_month'] }}</strong>
    </div>
</div>
