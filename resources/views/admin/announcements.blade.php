@extends('layouts.app')

@section('content')

    <div class="admin-page">

        <div class="page-head">
            <div>
                <h1 class="ph-title">Anuncios de Inicio</h1>
                <p class="ph-sub">Publica anuncios que se muestran y rotan en la caja de Inicio.</p>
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

        <div class="card">
            <h2 class="section-title">Nuevo anuncio</h2>
            <p class="muted">Los anuncios activos y vigentes se muestran en la caja de Inicio y rotan automáticamente. Si dejas la vigencia vacía, el anuncio es permanente.</p>
            <form method="POST" action="{{ route('admin.announcements.store') }}" class="ann-form">
                @csrf
                <div>
                    <label for="type">Tipo</label>
                    <select id="type" name="type" required>
                        @foreach ($types as $key => $type)
                            <option value="{{ $key }}" @selected(old('type', 'promo') === $key)>{{ $type['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="title">Etiqueta (opcional)</label>
                    <input type="text" id="title" name="title" maxlength="100" value="{{ old('title') }}" placeholder="Promoción">
                </div>
                <div class="ann-msg">
                    <label for="message">Mensaje</label>
                    <input type="text" id="message" name="message" maxlength="500" value="{{ old('message') }}" placeholder="Escribe el anuncio que verán los clientes" required>
                </div>
                <div>
                    <label for="starts_at">Vigencia desde</label>
                    <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at') }}">
                </div>
                <div>
                    <label for="ends_at">Vigencia hasta</label>
                    <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at') }}">
                </div>
                <div>
                    <button type="submit" class="btn-mini primary">Publicar</button>
                </div>
            </form>
        </div>

        <h2 class="section-title">Anuncios registrados</h2>
        <div class="table-card">
            <table class="wallet-table">
                <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Etiqueta</th>
                    <th>Mensaje</th>
                    <th>Vigencia</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($announcements as $announcement)
                    <tr>
                        <td><span class="pill">{{ $announcement->typeLabel() }}</span></td>
                        <td>{{ $announcement->title ?: '—' }}</td>
                        <td>{{ $announcement->message }}</td>
                        <td class="vigencia">{{ $announcement->validityText() }}</td>
                        <td><span class="pill {{ $announcement->statusClass() }}">{{ $announcement->statusLabel() }}</span></td>
                        <td>{{ $announcement->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="actions">
                            <form method="POST" action="{{ route('admin.announcements.toggle', $announcement) }}">
                                @csrf
                                <button type="submit" class="btn-mini {{ $announcement->is_active ? 'warn' : 'success' }}">{{ $announcement->is_active ? 'Desactivar' : 'Activar' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}"
                                  onsubmit="return confirm('¿Eliminar este anuncio?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-mini danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="pad">Sin anuncios registrados. Publica uno para mostrarlo en Inicio.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection

@push('styles')
    <style>
        .admin-page { max-width: 1280px; }
        .section-kicker { color: #7c3aed; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; }
        .page-title { font-size: 40px; font-weight: 900; color: #1e1b4b; margin: 6px 0 18px; }
        .flash-ok { background: #f5f3ff; border: 1px solid #ddd6fe; color: #2f6b12; border-radius: 14px; padding: 12px 18px; margin-bottom: 18px; font-weight: 600; }
        .alert-error { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; }
        .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
        .section-title { font-size: 20px; color: #1e1b4b; margin: 24px 0 12px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 22px; }
        .card .section-title { margin-top: 0; }
        .muted { color: #64748b; font-size: 14px; }
        .ann-form { display: grid; grid-template-columns: 1fr 1.2fr 2.4fr 1fr 1fr auto; gap: 14px; align-items: end; margin-top: 12px; }
        label { display: block; margin-bottom: 6px; font-weight: 700; font-size: 13px; color: #334155; }
        input, select { width: 100%; height: 46px; border-radius: 12px; border: 1px solid #e2e8f0; padding: 0 14px; background: #fff; }
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 10px; overflow-x: auto; }
        .wallet-table { width: 100%; border-collapse: collapse; }
        .wallet-table th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding: 12px; }
        .wallet-table td { padding: 12px; border-top: 1px solid #eef2ff; font-size: 14px; vertical-align: middle; }
        .actions { display: flex; gap: 8px; }
        .vigencia { font-size: 12.5px; color: #475569; white-space: nowrap; }
        .pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f5f3ff; color: #6d28d9; }
        .pill.paid { background: #ecfdf5; color: #059669; }
        .pill.cancelled { background: #fff1f2; color: #9f1239; }
        .pill.scheduled { background: #eff6ff; color: #1d4ed8; }
        .pill.expired { background: #fefce8; color: #a16207; }
        .btn-mini { display: inline-flex; align-items: center; gap: 6px; background: linear-gradient(135deg, #6d28d9 0%, #4f46e5 100%); color: #fff; border: 1px solid transparent; border-radius: 9px; padding: 8px 14px; font-weight: 700; cursor: pointer; font-size: 12px; white-space: nowrap; transition: background .12s ease, box-shadow .12s ease, transform .12s ease; }
        .btn-mini:hover { filter: brightness(1.06); box-shadow: 0 4px 12px rgba(79, 70, 229, .25); }
        .btn-mini:active { transform: translateY(1px); }
        .btn-mini:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(139, 92, 246, .35); }
        .admin-page .btn-mini.primary { background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%) !important; color: #fff !important; border: none !important; }
        .admin-page .btn-mini.warn { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important; color: #fff !important; border: none !important; box-shadow: 0 4px 14px rgba(217, 119, 6, .25) !important; }
        .admin-page .btn-mini.warn:hover { box-shadow: 0 8px 20px rgba(217, 119, 6, .35) !important; }
        .admin-page .btn-mini.success { background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important; color: #fff !important; border: none !important; box-shadow: 0 4px 14px rgba(5, 150, 105, .25) !important; }
        .admin-page .btn-mini.success:hover { box-shadow: 0 8px 20px rgba(5, 150, 105, .35) !important; }
        .admin-page .btn-mini.danger { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important; color: #fff !important; border: none !important; box-shadow: 0 4px 14px rgba(220, 38, 38, .25) !important; }
        .admin-page .btn-mini.danger:hover { box-shadow: 0 8px 20px rgba(220, 38, 38, .35) !important; }
        .pad { padding: 16px; color: #64748b; }
        @media (max-width: 1100px) { .ann-form { grid-template-columns: 1fr 1fr; } .ann-msg { grid-column: 1 / -1; } }
        @media (max-width: 640px) { .ann-form { grid-template-columns: 1fr; } }
    </style>
@endpush
