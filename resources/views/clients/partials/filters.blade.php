<div class="shipment-status-grid">

    <div class="shipment-status-card">
        <h3>
            {{ \App\Models\Client::count() }}
        </h3>
        <span>Total Clientes</span>
    </div>

    <div class="shipment-status-card">
        <h3>
            {{ \App\Models\Client::where('status','active')->count() }}
        </h3>
        <span>Activos</span>
    </div>

    <div class="shipment-status-card">
        <h3>
            {{ \App\Models\Client::where('client_type','corporate')->count() }}
        </h3>
        <span>Corporativos</span>
    </div>

    <div class="shipment-status-card">
        <h3>
            {{ \App\Models\Client::where('client_type','agent')->count() }}
        </h3>
        <span>Agentes</span>
    </div>

</div>
