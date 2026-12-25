@extends('layouts.app')

@section('content')

    <div class="admin-page">
        <div class="page-head">
            <div>
                <h1 class="ph-title">Proveedores de paquetería</h1>
                <p class="ph-sub">Capacidades, prioridad e interruptor del Motor Universal de Integración. Las integraciones nuevas quedan desactivadas hasta validarlas.</p>
            </div>
            <div class="ph-actions">
                <a href="{{ route('admin.carriers.index') }}" class="btn-mini ghost">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Volver a cuentas
                </a>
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
            <p class="muted" style="margin-top:0">El motor está {{ config('carriers.engine.enabled') ? 'ENCENDIDO' : 'APAGADO' }} (<code>CARRIER_ENGINE_ENABLED</code>). Los webhooks están {{ config('carriers.webhooks.enabled') ? 'encendidos' : 'apagados' }} (<code>CARRIER_WEBHOOKS_ENABLED</code>).</p>
        </div>

        <div class="table-card">
            <table class="wallet-table">
                <thead>
                <tr>
                    <th>Proveedor</th>
                    <th>Categoría</th>
                    <th>Capacidades</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($providers as $key => $provider)
                    @php($enabled = (bool) ($provider['enabled'] ?? false))
                    @php($caps = $provider['capabilities'] ?? [])
                    <tr>
                        <td>
                            <strong>{{ $provider['name'] ?? $key }}</strong>
                            <div class="mono muted">{{ $key }}</div>
                        </td>
                        <td>{{ $provider['category'] ?? 'direct' }}</td>
                        <td>
                            <div class="caps">
                                @foreach ($allCapabilities as $cap)
                                    <span class="pill {{ in_array($cap, $caps, true) ? 'paid' : 'cancelled' }}">{{ $cap }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td colspan="3">
                            <form method="POST" action="{{ route('admin.carriers.providers.update', $key) }}" class="provider-form">
                                @csrf
                                @method('PUT')
                                <input type="number" name="priority" min="1" max="999" value="{{ $provider['priority'] ?? 100 }}" aria-label="Prioridad de {{ $key }}" style="width:90px">
                                <label class="provider-toggle">
                                    <input type="hidden" name="is_enabled" value="0">
                                    <input type="checkbox" name="is_enabled" value="1" @checked($enabled)>
                                    Activo
                                </label>
                                <span class="pill {{ $enabled ? 'paid' : 'cancelled' }}">{{ $enabled ? 'Habilitado' : 'Deshabilitado' }}</span>
                                <button type="submit" class="btn-mini primary">
                                    <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Guardar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('styles')
    <style>
        .admin-page { max-width: 1280px; }
        .page-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; flex-wrap: wrap; margin-bottom: 18px; }
        .flash-ok { background: #f5f3ff; border: 1px solid #ddd6fe; color: #2f6b12; border-radius: 14px; padding: 12px 18px; margin-bottom: 18px; font-weight: 600; }
        .alert-error { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 18px 22px; margin-bottom: 18px; }
        .muted { color: #64748b; font-size: 13px; }
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 10px; overflow-x: auto; }
        .wallet-table { width: 100%; border-collapse: collapse; }
        .wallet-table th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding: 12px; }
        .wallet-table td { padding: 12px; border-top: 1px solid #eef2ff; font-size: 14px; vertical-align: middle; }
        .caps { display: flex; flex-wrap: wrap; gap: 4px; max-width: 360px; }
        .pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; background: #f5f3ff; color: #6d28d9; }
        .pill.paid { background: #ecfdf5; color: #059669; }
        .pill.cancelled { background: #fff1f2; color: #9f1239; }
        .provider-form { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .provider-form input[type="number"] { height: 38px; border-radius: 10px; border: 1px solid #e2e8f0; padding: 0 10px; font: inherit; }
        .provider-toggle { display: inline-flex; align-items: center; gap: 6px; margin: 0; font-weight: 600; font-size: 13px; color: #334155; }
        .provider-toggle input[type="checkbox"] { width: auto; height: auto; }
        .btn-mini { display: inline-flex; align-items: center; gap: 6px; background: linear-gradient(135deg, #6d28d9 0%, #4f46e5 100%); color: #fff; border: 1px solid transparent; border-radius: 9px; padding: 8px 14px; font-weight: 700; cursor: pointer; font-size: 12px; white-space: nowrap; text-decoration: none; }
        .btn-mini.primary { background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%); }
        .btn-mini.ghost { background: #f1f5f9; color: #334155; border: 1px solid #e2e8f0; }
        .mono { font-family: ui-monospace, monospace; }
    </style>
@endpush
