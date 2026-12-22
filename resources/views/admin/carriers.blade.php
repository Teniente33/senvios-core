@extends('layouts.app')

@section('content')

    <div class="admin-page">

        <div class="page-head">
            <div>
                <h1 class="ph-title">Carriers</h1>
                <p class="ph-sub">Cuentas de paquetería: administra las cuentas y APIs con las que cotizas.</p>
            </div>
            <div class="ph-actions">
                <button type="button" class="btn-add-carrier" onclick="toggleCarrierForm()">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i> Agregar Carrier
                </button>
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

        <div class="card" id="carrierFormCard" style="{{ $errors->any() || old('carrier') ? '' : 'display:none;' }}">
            <h2 class="section-title">Nuevo carrier</h2>
            <p class="muted">Puedes tener varias cuentas de la misma paquetería (por ejemplo DHL Home1 y DHL Home2). Todas las cuentas activas se cotizan y el cliente ve la de mejor precio.</p>
            <form method="POST" action="{{ route('admin.carriers.store') }}" class="carrier-form">
                @csrf
                <div>
                    <label for="carrier">Selecciona el Carrier</label>
                    <select id="carrier" name="carrier" required onchange="updateAuthNote()">
                        <option value="">Selecciona una paquetería</option>
                        @foreach ($carriers as $key => $carrier)
                            <option value="{{ $key }}" @selected(! old('edit_id') && old('carrier') === $key)>{{ $carrier['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="name">Código (nombre o alias para identificar)</label>
                    <input type="text" id="name" name="name" maxlength="255" value="{{ old('name') }}" placeholder="Ej. DHL Home1" required @if($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif>
                </div>
                <div>
                    <label for="api_key">API Key</label>
                    <input type="password" id="api_key" name="api_key" maxlength="2000" value="{{ old('api_key') }}" placeholder="API key de la cuenta" autocomplete="off" @if($errors->has('api_key')) aria-invalid="true" aria-describedby="api_key-error" @endif>
                </div>
                <div class="carrier-form-actions">
                    <button type="submit" class="btn-mini">Guardar carrier</button>
                    <button type="button" class="btn-mini ghost" onclick="toggleCarrierForm(false)">Cancelar</button>
                </div>
                <p class="auth-note" id="carrierAuthNote" hidden></p>
            </form>
        </div>

        <div class="card" id="editCarrierCard" style="{{ $errors->any() && old('edit_id') ? '' : 'display:none;' }}">
            <h2 class="section-title">Editar carrier</h2>
            <p class="muted">Cambia el alias, la paquetería o la API key. Si dejas la API key vacía, se conserva la actual.</p>
            <form method="POST" action="{{ old('edit_id') ? url('admin/carriers/'.old('edit_id')) : url('admin/carriers') }}" class="carrier-form" id="editCarrierForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="edit_id" id="edit_id" value="{{ old('edit_id') }}">
                <div>
                    <label for="edit_carrier">Selecciona el Carrier</label>
                    <select id="edit_carrier" name="carrier" required onchange="updateEditAuthNote()">
                        <option value="">Selecciona una paquetería</option>
                        @foreach ($carriers as $key => $carrier)
                            <option value="{{ $key }}" @selected(old('edit_id') && old('carrier') === $key)>{{ $carrier['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="edit_name">Código (nombre o alias para identificar)</label>
                    <input type="text" id="edit_name" name="name" maxlength="255" value="{{ old('edit_id') ? old('name') : '' }}" placeholder="Ej. DHL Home1" required>
                </div>
                <div>
                    <label for="edit_api_key">API Key</label>
                    <input type="password" id="edit_api_key" name="api_key" maxlength="2000" value="" placeholder="Dejar vacío para conservar la actual" autocomplete="off">
                </div>
                <div class="carrier-form-actions">
                    <button type="submit" class="btn-mini">Guardar cambios</button>
                    <button type="button" class="btn-mini ghost" onclick="closeEditCarrier()">Cancelar</button>
                </div>
                <p class="auth-note" id="editCarrierAuthNote" hidden></p>
            </form>
        </div>

        <div class="card info-card">
            <div class="info-icon"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></div>
            <div>
                <h3>Paqueterías que necesitan verificación de seguridad</h3>
                <p>Para validarlas solo necesitas tu celular y tu INE o pasaporte para comenzar el proceso.</p>
                <div class="info-pills">
                    @foreach ($carriers as $key => $carrier)
                        @if (in_array($key, $securityVerification, true))
                            <span class="info-pill">{{ $carrier['label'] }}</span>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <h2 class="section-title">Cuentas registradas</h2>
        <div class="table-card">
            <table class="wallet-table">
                <thead>
                <tr>
                    <th>Código</th>
                    <th>Carrier</th>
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
                            <button type="button" class="btn-mini ghost"
                                    data-id="{{ $account->id }}"
                                    data-name="{{ $account->name }}"
                                    data-carrier="{{ $account->carrier }}"
                                    onclick="openEditCarrier(this)">Editar</button>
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
        .page-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; flex-wrap: wrap; margin-bottom: 18px; }
        .flash-ok { background: #f5f3ff; border: 1px solid #ddd6fe; color: #2f6b12; border-radius: 14px; padding: 12px 18px; margin-bottom: 18px; font-weight: 600; }
        .alert-error { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; }
        .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
        .section-title { font-size: 20px; color: #1e1b4b; margin: 24px 0 12px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 22px; margin-bottom: 18px; }
        .card .section-title { margin-top: 0; }
        .muted { color: #64748b; font-size: 14px; }
        .btn-add-carrier { display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%); color: #fff; border: none; border-radius: 12px; padding: 12px 18px; font-weight: 700; cursor: pointer; font-size: 14px; box-shadow: 0 8px 18px rgba(124, 58, 237, .25); }
        .btn-add-carrier:hover { filter: brightness(1.05); }
        .carrier-form { display: grid; grid-template-columns: 1.2fr 1.4fr 1.6fr auto; gap: 14px; align-items: end; margin-top: 12px; }
        .carrier-form-actions { display: flex; gap: 8px; align-items: center; }
        .auth-note { grid-column: 1 / -1; margin: 0; padding: 12px 14px; border-radius: 12px; background: #f5f3ff; border: 1px solid #ede9fe; color: #4c1d95; font-size: 13px; line-height: 1.5; }
        label { display: block; margin-bottom: 6px; font-weight: 700; font-size: 13px; color: #334155; }
        input, select { width: 100%; height: 46px; border-radius: 12px; border: 1px solid #e2e8f0; padding: 0 14px; background: #fff; font: inherit; }
        .info-card { display: flex; gap: 14px; align-items: flex-start; background: #faf9ff; border-color: #ede9fe; }
        .info-icon { width: 42px; height: 42px; border-radius: 12px; background: #ede9fe; color: #6d28d9; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .info-card h3 { margin: 0 0 4px; font-size: 15px; color: #1e1b4b; }
        .info-card p { margin: 0 0 10px; font-size: 13px; color: #64748b; }
        .info-pills { display: flex; flex-wrap: wrap; gap: 6px; }
        .info-pill { display: inline-block; padding: 4px 10px; border-radius: 999px; background: #ede9fe; color: #5b21b6; font-size: 12px; font-weight: 700; }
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
        .btn-mini.ghost { background: #f1f5f9; color: #334155; }
        .btn-mini.danger { background: #9f1239; }
        .pad { padding: 16px; color: #64748b; }
        @media (max-width: 900px) { .carrier-form { grid-template-columns: 1fr; } .carrier-form-actions { flex-wrap: wrap; } }
    </style>
@endpush

@push('scripts')
    <script>
        var CARRIER_AUTH_NOTES = @json($authNotes);
        var CARRIER_DEFAULT_NOTE = 'Consulta con tu ejecutivo los datos de acceso de esta paquetería.';
        var CARRIER_BASE_URL = @json(url('admin/carriers'));

        function toggleCarrierForm(show) {
            var card = document.getElementById('carrierFormCard');
            if (!card) return;
            var visible = typeof show === 'boolean' ? show : card.style.display === 'none';
            card.style.display = visible ? '' : 'none';
            if (visible) {
                var sel = document.getElementById('carrier');
                if (sel) sel.focus();
            }
        }

        function updateAuthNote() {
            var sel = document.getElementById('carrier');
            var note = document.getElementById('carrierAuthNote');
            if (!sel || !note) return;
            var text = CARRIER_AUTH_NOTES[sel.value] || (sel.value ? CARRIER_DEFAULT_NOTE : '');
            note.hidden = !text;
            note.textContent = text;
        }

        function updateEditAuthNote() {
            var sel = document.getElementById('edit_carrier');
            var note = document.getElementById('editCarrierAuthNote');
            if (!sel || !note) return;
            var text = CARRIER_AUTH_NOTES[sel.value] || (sel.value ? CARRIER_DEFAULT_NOTE : '');
            note.hidden = !text;
            note.textContent = text;
        }

        function openEditCarrier(btn) {
            var card = document.getElementById('editCarrierCard');
            var form = document.getElementById('editCarrierForm');
            if (!card || !form || !btn) return;
            form.action = CARRIER_BASE_URL + '/' + btn.dataset.id;
            var idInput = document.getElementById('edit_id');
            if (idInput) idInput.value = btn.dataset.id;
            document.getElementById('edit_carrier').value = btn.dataset.carrier;
            document.getElementById('edit_name').value = btn.dataset.name;
            document.getElementById('edit_api_key').value = '';
            updateEditAuthNote();
            card.style.display = '';
            card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function closeEditCarrier() {
            var card = document.getElementById('editCarrierCard');
            if (card) card.style.display = 'none';
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateAuthNote();
            updateEditAuthNote();
        });
    </script>
@endpush
