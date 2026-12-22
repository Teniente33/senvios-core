@extends('layouts.app')

@section('content')

    <div class="wallet-page" id="incidents-top">

        <div class="page-head">
            <div>
                <h1 class="ph-title">Incidencias</h1>
                <p class="ph-sub">Reporta y da seguimiento a incidencias de tus envíos.</p>
            </div>
        </div>

        @if (session('status'))
            <div class="flash-ok">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <strong>Revisa los datos:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="incidents-toolbar">
            <form method="GET" action="{{ route('incidents.index') }}" class="incidents-filters">
                <input type="text" name="search" class="incidents-search" value="{{ $filters['search'] ?? '' }}" placeholder="Buscar por número de guía">
                <select name="status">
                    <option value="all" @selected(($filters['status'] ?? 'all') === 'all')>Todas</option>
                    <option value="open" @selected(($filters['status'] ?? '') === 'open')>Abierto</option>
                    <option value="in_progress" @selected(($filters['status'] ?? '') === 'in_progress')>En progreso</option>
                    <option value="resolved" @selected(($filters['status'] ?? '') === 'resolved')>Resuelto</option>
                    <option value="closed" @selected(($filters['status'] ?? '') === 'closed')>Cerrado</option>
                </select>
                <select name="origin">
                    <option value="all" @selected(($filters['origin'] ?? 'all') === 'all')>Todos</option>
                    <option value="proactive" @selected(($filters['origin'] ?? '') === 'proactive')>Proactivos</option>
                    <option value="my_reports" @selected(($filters['origin'] ?? '') === 'my_reports')>Mis reportes</option>
                </select>
                <select name="type">
                    <option value="all" @selected(($filters['type'] ?? 'all') === 'all')>Todos</option>
                    @foreach ($types as $key => $label)
                        <option value="{{ $key }}" @selected(($filters['type'] ?? '') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="date_filter">
                    <option value="all" @selected(($filters['date_filter'] ?? 'all') === 'all')>Todos</option>
                    <option value="today" @selected(($filters['date_filter'] ?? '') === 'today')>Hoy</option>
                    <option value="this_week" @selected(($filters['date_filter'] ?? '') === 'this_week')>Esta semana</option>
                    <option value="last_week" @selected(($filters['date_filter'] ?? '') === 'last_week')>Sem. anterior</option>
                    <option value="this_month" @selected(($filters['date_filter'] ?? '') === 'this_month')>Este mes</option>
                    <option value="last_month" @selected(($filters['date_filter'] ?? '') === 'last_month')>Mes anterior</option>
                    <option value="custom" @selected(($filters['date_filter'] ?? '') === 'custom')>Personalizado</option>
                </select>
                <input type="date" name="from" value="{{ $filters['from'] ?? '' }}">
                <input type="date" name="to" value="{{ $filters['to'] ?? '' }}">
                <button type="submit" class="btn-light">Filtrar</button>
            </form>
            <button type="button" class="btn-danger incidents-report" onclick="document.getElementById('incident-modal').style.display='flex'">
                <i class="fa-solid fa-triangle-exclamation"></i> Reportar Incidencia
            </button>
        </div>

        <div class="table-card">
            <table class="wallet-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Folio plataforma</th>
                        <th>Tracking</th>
                        <th>Destinatario</th>
                        <th>Creado por</th>
                        <th>Tipo</th>
                        <th>Asignado a</th>
                        <th>Descripción</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($incidents as $incident)
                        <tr>
                            <td>{{ $incident->created_at?->format('d/m/Y H:i') }}</td>
                            <td>{{ $incident->folio }}</td>
                            <td>{{ $incident->tracking_number }}</td>
                            <td>{{ $incident->shipment?->receiver_name ?? '—' }}</td>
                            <td>{{ $incident->creator?->name ?? $incident->user?->name ?? '—' }}</td>
                            <td>{{ $incident->typeLabel() }}</td>
                            <td>{{ $incident->assignee?->name ?? '—' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($incident->description, 60) }}</td>
                            <td><span class="pill {{ $incident->status }}">{{ $incident->statusLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="muted pad">Sin incidencias</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div style="padding:10px 12px;">
                {{ $incidents->links() }}
            </div>
        </div>

    </div>

    <!-- Modal reportar incidencia -->
    <div id="incident-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:100; align-items:center; justify-content:center;">
        <div style="background:#fff; border-radius:16px; padding:24px; max-width:560px; width:90%; max-height:90vh; overflow:auto;">
            <h2 style="margin:0 0 12px; color:#9f1239;">Reportar Incidencia</h2>
            <form method="POST" action="{{ route('incidents.store') }}" enctype="multipart/form-data">
                @csrf
                <label>Número de rastreo</label>
                <input type="text" name="tracking_number" required placeholder="Ej. TRK-12345">
                <label style="margin-top:10px; display:block;">Tipo de incidencia</label>
                <select name="type" required>
                    @foreach ($types as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
                <label style="margin-top:10px; display:block;">Descripción</label>
                <textarea name="description" required rows="4" style="width:100%; border-radius:10px; border:1px solid #e2e8f0; padding:10px;"></textarea>
                <label style="margin-top:10px; display:block;">Evidencia (jpg, jpeg, png, webp, pdf)</label>
                <input type="file" name="evidence" accept=".jpg,.jpeg,.png,.webp,.pdf">
                <div style="margin-top:16px; display:flex; gap:8px; justify-content:flex-end;">
                    <button type="button" class="btn-light" onclick="document.getElementById('incident-modal').style.display='none'">Cancelar</button>
                    <button type="submit" class="btn-danger">Reportar</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('styles')
<style>
    .btn-danger { background:#9f1239; color:#fff; border:none; border-radius:8px; padding:10px 16px; font-weight:700; cursor:pointer; }
    .btn-danger:hover { background:#7f1d1d; }
    .pill.open { background:#fff1f2; color:#9f1239; }
    .pill.in_progress { background:#fef3c7; color:#92400e; }
    .pill.resolved { background:#ecfdf5; color:#059669; }
    .pill.closed { background:#e2e8f0; color:#475569; }
    .wallet-page#incidents-top .table-card { overflow-x:auto; max-width:100%; }
    .incidents-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        flex-wrap: wrap;
        margin: 14px 0;
        max-width: 100%;
    }
    .incidents-filters {
        display: flex;
        gap: 8px;
        flex: 1 1 520px;
        flex-wrap: wrap;
        min-width: 0;
        max-width: 100%;
    }
    .incidents-filters input,
    .incidents-filters select {
        flex: 1 1 150px;
        min-width: 0;
        max-width: 100%;
        width: auto;
        height: 42px;
        box-sizing: border-box;
    }
    .incidents-filters .incidents-search { flex: 1 1 220px; max-width: 260px; }
    .incidents-filters input[type="date"] { flex: 1 1 150px; }
    .incidents-filters button { flex: 0 0 auto; white-space: nowrap; }
    .incidents-report { flex: 0 0 auto; white-space: nowrap; }
    @media (max-width:768px){
        .incidents-filters { flex: 1 1 100%; }
        .incidents-filters .incidents-search { max-width: none; flex: 1 1 100%; }
        .incidents-filters input,
        .incidents-filters select { flex: 1 1 45%; }
        .incidents-filters button { flex: 1 1 100%; }
        .incidents-report { width: 100%; justify-content: center; }
        #incident-modal > div { width:95%; padding:16px; }
    }
</style>
@endpush

@include('wallet.partials.styles')