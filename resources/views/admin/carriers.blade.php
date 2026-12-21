@extends('layouts.app')

@section('content')

    <div class="admin-page">

        <div class="page-head">
            <div>
                <h1 class="ph-title">Cuentas de paquetería</h1>
                <p class="ph-sub">Administra las cuentas de paquetería con las que cotizas.</p>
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
            <h2 class="section-title">Agregar cuenta</h2>
            <p class="muted">Puedes tener varias cuentas de la misma paquetería (por ejemplo DHL Home1 y DHL Home2). Todas las cuentas activas se cotizan y el cliente ve la de mejor precio.</p>
            <form method="POST" action="{{ route('admin.carriers.store') }}" class="carrier-form">
                @csrf
                <div>
                    <label for="name">Nombre de la cuenta</label>
                    <input type="text" id="name" name="name" maxlength="255" value="{{ old('name') }}" placeholder="DHL Home1" required @if($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif>
                </div>
                <div>
                    <label for="carrier">Paquetería</label>
                    <select id="carrier" name="carrier" required>
                        <option value="">Selecciona una paquetería</option>
                        @foreach ($carriers as $key => $carrier)
                            <option value="{{ $key }}" @selected(old('carrier') === $key)>{{ $carrier['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="api_key">API key</label>
                    <input type="password" id="api_key" name="api_key" maxlength="2000" value="{{ old('api_key') }}" placeholder="API key de la cuenta" autocomplete="off" @if($errors->has('api_key')) aria-invalid="true" aria-describedby="api_key-error" @endif>
                </div>
                <div>
                    <button type="submit" class="btn-mini">Agregar cuenta</button>
                </div>
            </form>
        </div>

        <h2 class="section-title">Cuentas registradas</h2>
        <div class="table-card">
            <table class="wallet-table">
                <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Paquetería</th>
                    <th>API key</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($accounts as $account)
                    <tr>
                        <td><strong>{{ $account->name }}</strong></td>
                        <td>{{ $account->carrierLabel() }}</td>
                        <td class="mono">{{ $account->apiKeyHint() }}</td>
                        <td><span class="pill {{ $account->is_active ? 'paid' : 'cancelled' }}">{{ $account->is_active ? 'Activa' : 'Inactiva' }}</span></td>
                        <td>{{ $account->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="actions">
                            <form method="POST" action="{{ route('admin.carriers.toggle', $account) }}">
                                @csrf
                                <button type="submit" class="btn-mini">{{ $account->is_active ? 'Desactivar' : 'Activar' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.carriers.destroy', $account) }}"
                                  onsubmit="return confirm('¿Eliminar la cuenta {{ $account->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-mini danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="pad">Sin cuentas registradas. Agrega una para cotizar.</td></tr>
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
        .carrier-form { display: grid; grid-template-columns: 2fr 1.2fr 2fr auto; gap: 14px; align-items: end; margin-top: 12px; }
        label { display: block; margin-bottom: 6px; font-weight: 700; font-size: 13px; color: #334155; }
        input, select { width: 100%; height: 46px; border-radius: 12px; border: 1px solid #e2e8f0; padding: 0 14px; background: #fff; }
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 10px; overflow-x: auto; }
        .wallet-table { width: 100%; border-collapse: collapse; }
        .wallet-table th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding: 12px; }
        .wallet-table td { padding: 12px; border-top: 1px solid #eef2ff; font-size: 14px; vertical-align: middle; }
        .actions { display: flex; gap: 8px; }
        .mono { font-family: ui-monospace, monospace; }
        .pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f5f3ff; color: #6d28d9; }
        .pill.paid { background: #ecfdf5; color: #059669; }
        .pill.cancelled { background: #fff1f2; color: #9f1239; }
        .btn-mini { background: #1e1b4b; color: #fff; border: none; border-radius: 8px; padding: 8px 14px; font-weight: 700; cursor: pointer; font-size: 12px; white-space: nowrap; }
        .btn-mini.danger { background: #9f1239; }
        .pad { padding: 16px; color: #64748b; }
        @media (max-width: 900px) { .carrier-form { grid-template-columns: 1fr; } }
    </style>
@endpush
