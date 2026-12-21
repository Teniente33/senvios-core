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
            <p class="muted">Los anuncios activos se muestran en la caja de Inicio y rotan automáticamente.</p>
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
                    <button type="submit" class="ph-btn">Publicar</button>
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
                        <td><span class="pill {{ $announcement->is_active ? 'paid' : 'cancelled' }}">{{ $announcement->is_active ? 'Activo' : 'Inactivo' }}</span></td>
                        <td>{{ $announcement->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="actions">
                            <form method="POST" action="{{ route('admin.announcements.toggle', $announcement) }}">
                                @csrf
                                <button type="submit" class="btn-mini">{{ $announcement->is_active ? 'Desactivar' : 'Activar' }}</button>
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
                    <tr><td colspan="6" class="pad">Sin anuncios registrados. Publica uno para mostrarlo en Inicio.</td></tr>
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
        .ann-form { display: grid; grid-template-columns: 1fr 1.2fr 3fr auto; gap: 14px; align-items: end; margin-top: 12px; }
        label { display: block; margin-bottom: 6px; font-weight: 700; font-size: 13px; color: #334155; }
        input, select { width: 100%; height: 46px; border-radius: 12px; border: 1px solid #e2e8f0; padding: 0 14px; background: #fff; }
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 10px; overflow-x: auto; }
        .wallet-table { width: 100%; border-collapse: collapse; }
        .wallet-table th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding: 12px; }
        .wallet-table td { padding: 12px; border-top: 1px solid #eef2ff; font-size: 14px; vertical-align: middle; }
        .actions { display: flex; gap: 8px; }
        .pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f5f3ff; color: #6d28d9; }
        .pill.paid { background: #ecfdf5; color: #059669; }
        .pill.cancelled { background: #fff1f2; color: #9f1239; }
        .btn-mini { background: #1e1b4b; color: #fff; border: none; border-radius: 8px; padding: 8px 14px; font-weight: 700; cursor: pointer; font-size: 12px; white-space: nowrap; }
        .btn-mini.danger { background: #9f1239; }
        .pad { padding: 16px; color: #64748b; }
        @media (max-width: 900px) { .ann-form { grid-template-columns: 1fr; } }
    </style>
@endpush
