@extends('layouts.app')
@section('content')
<div class="wallet-page" style="max-width:820px;margin:0 auto;">
    <div class="page-head">
        <div>
            <h1 class="ph-title">Cuenta</h1>
            <p class="ph-sub">Administra tu perfil, seguridad y notificaciones.</p>
        </div>
    </div>

    @if (session('status')) <div class="flash-ok">{{ session('status') }}</div> @endif
    @if ($errors->any()) <div class="alert-error"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div> @endif

    <!-- Perfil -->
    <div class="card" style="margin-bottom:16px;">
        <h2 class="section-title" style="margin-top:0;"><i class="fa-solid fa-user" style="color:#2563eb;margin-right:8px;"></i>Datos de perfil</h2>
        <form method="POST" action="{{ route('account.profile') }}">
            @csrf
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required @if($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif>
            <label style="margin-top:10px;display:block;">Empresa</label>
            <input type="text" name="company" value="{{ old('company', $user->company) }}" @if($errors->has('company')) aria-invalid="true" aria-describedby="company-error" @endif>
            <label style="margin-top:10px;display:block;">Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required @if($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif>
            <label style="margin-top:10px;display:block;">Teléfono</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" @if($errors->has('phone')) aria-invalid="true" aria-describedby="phone-error" @endif>
            <button type="submit" class="btn-primary" style="margin-top:12px;">Guardar</button>
        </form>
    </div>

    <!-- Seguridad -->
    <div class="card" style="margin-bottom:16px;">
        <h2 class="section-title" style="margin-top:0;"><i class="fa-solid fa-shield-halved" style="color:#dc2626;margin-right:8px;"></i>Seguridad</h2>
        <p class="muted">Actualiza y confirma tu contraseña.</p>
        <form method="POST" action="{{ route('account.password') }}" style="margin-top:10px;">
            @csrf
            <x-password-field
                name="current_password"
                id="current_password"
                label="Contraseña actual"
                autocomplete="current-password"
            />
            <x-password-field
                name="password"
                id="account_password"
                label="Nueva contraseña"
                autocomplete="new-password"
                :strength="true"
                :checklist="true"
            />
            <x-password-field
                name="password_confirmation"
                id="account_password_confirmation"
                label="Confirmar contraseña"
                autocomplete="new-password"
            />
            <button type="submit" class="btn-primary" style="margin-top:4px;">Actualizar contraseña</button>
        </form>
    </div>

    <!-- Mis direcciones -->
    <div class="card" id="mis-direcciones" style="margin-bottom:16px;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
            <h2 class="section-title" style="margin:0;"><i class="fa-solid fa-location-dot" style="color:#7c3aed;margin-right:8px;"></i>Mis direcciones</h2>
            <button type="button" class="btn-light" onclick="toggleAddressForm()">Agregar dirección</button>
        </div>
        <p class="muted" style="margin:6px 0 0;">Guarda tus direcciones con nombre de cliente, empresa, RFC, correo y teléfono. Cualquier dirección se puede usar como origen (remitente) o destino (destinatario).</p>

        <form id="accountAddressForm" method="POST" action="{{ route('account.addresses.store') }}" style="display:none;margin-top:14px;border:1px solid #e2e8f0;border-radius:12px;padding:14px;">
            @csrf
            <label for="acct_type">Tipo</label>
            <select name="type" id="acct_type">
                <option value="sender" @selected(old('type') === 'sender')>Remitente</option>
                <option value="receiver" @selected(old('type', 'receiver') === 'receiver')>Destinatario</option>
            </select>
            @include('partials.address-form-fields', ['prefix' => 'acct'])
            <div style="display:flex;gap:8px;margin-top:12px;">
                <button type="submit" class="btn-primary">Guardar dirección</button>
                <button type="button" class="btn-light" onclick="toggleAddressForm(false)">Cancelar</button>
            </div>
        </form>
        @if ($addresses->isEmpty())
            <p class="muted" style="margin:12px 0 0;">Aún no tienes direcciones guardadas.</p>
        @else
            <div class="acct-address-list">
                @foreach ($addresses as $addr)
                    <div class="acct-address">
                        <div class="acct-address-head">
                            <div class="acct-address-main">
                                <strong style="font-size:15px;color:#0f172a;">{{ $addr->name ?: 'Dirección' }}</strong>
                                <span style="display:inline-block;margin-left:6px;padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:700;background:#eef2ff;color:#4338ca;">{{ $addr->type === 'sender' ? 'Remitente' : 'Destinatario' }}</span>
                                <div style="font-size:13px;color:#475569;margin-top:3px;">{{ $addr->address }} {{ $addr->interior ? 'Int. '.$addr->interior : '' }}</div>
                                <div style="font-size:12.5px;color:#64748b;">{{ collect([$addr->colony, $addr->city, $addr->state, $addr->postal_code])->filter()->implode(', ') }}</div>
                                <div class="acct-contact-grid">
                                    <div style="min-width:0;">
                                        <span style="display:block;font-size:10px;font-weight:800;letter-spacing:.6px;text-transform:uppercase;color:#7c3aed;">Nombre completo</span>
                                        <span style="display:block;font-size:13px;font-weight:700;color:#0f172a;word-break:break-word;">{{ $addr->name ?: '—' }}</span>
                                    </div>
                                    <div style="min-width:0;">
                                        <span style="display:block;font-size:10px;font-weight:800;letter-spacing:.6px;text-transform:uppercase;color:#7c3aed;">Teléfono</span>
                                        <span style="display:block;font-size:13px;font-weight:700;color:#0f172a;word-break:break-word;">{{ $addr->phone ?: '—' }}</span>
                                    </div>
                                    <div style="min-width:0;">
                                        <span style="display:block;font-size:10px;font-weight:800;letter-spacing:.6px;text-transform:uppercase;color:#7c3aed;">Correo electrónico</span>
                                        <span style="display:block;font-size:13px;font-weight:700;color:#0f172a;word-break:break-word;">{{ $addr->email ?: '—' }}</span>
                                    </div>
                                    <div style="min-width:0;">
                                        <span style="display:block;font-size:10px;font-weight:800;letter-spacing:.6px;text-transform:uppercase;color:#7c3aed;">Empresa</span>
                                        <span style="display:block;font-size:13px;font-weight:700;color:#0f172a;word-break:break-word;">{{ $addr->company ?: '—' }}</span>
                                    </div>
                                    <div style="min-width:0;">
                                        <span style="display:block;font-size:10px;font-weight:800;letter-spacing:.6px;text-transform:uppercase;color:#7c3aed;">RFC</span>
                                        <span style="display:block;font-size:13px;font-weight:700;color:#0f172a;word-break:break-word;">{{ $addr->rfc ?: '—' }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="acct-address-actions">
                                <button type="button" class="btn-light" onclick="toggleEditAddress({{ $addr->id }})">Editar</button>
                                <form method="POST" action="{{ route('account.addresses.destroy', $addr) }}" onsubmit="return confirm('¿Eliminar esta dirección?');" class="acct-delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-light" style="color:#dc2626;">Eliminar</button>
                                </form>
                            </div>
                        </div>
                        <form id="editAddressForm{{ $addr->id }}" method="POST" action="{{ route('account.addresses.update', $addr) }}" style="display:none;margin-top:12px;border-top:1px solid #e2e8f0;padding-top:12px;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_edit_id" value="{{ $addr->id }}">
                            <label for="edit{{ $addr->id }}_type">Tipo</label>
                            <select name="type" id="edit{{ $addr->id }}_type">
                                <option value="sender" @selected($addr->type === 'sender')>Remitente</option>
                                <option value="receiver" @selected($addr->type !== 'sender')>Destinatario</option>
                            </select>
                            @include('partials.address-form-fields', ['prefix' => 'edit'.$addr->id, 'address' => $addr])
                            <div style="display:flex;gap:8px;margin-top:12px;">
                                <button type="submit" class="btn-primary">Guardar cambios</button>
                                <button type="button" class="btn-light" onclick="toggleEditAddress({{ $addr->id }}, false)">Cancelar</button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Notificaciones -->
    <div class="card">
        <h2 class="section-title" style="margin-top:0;"><i class="fa-solid fa-bell" style="color:#d97706;margin-right:8px;"></i>Notificaciones</h2>
        <p class="muted">Elige qué avisos quieres recibir. Puedes cambiarlo cuando quieras.</p>
        <form method="POST" action="{{ route('account.notifications') }}">
            @csrf
            @php $p = $user->notification_preferences ?? []; @endphp
            <div style="margin-top:10px;">
                <label><input type="checkbox" name="link_completed" value="1" @checked($p['link_completed'] ?? false) @if($errors->has('link_completed')) aria-invalid="true" aria-describedby="link_completed-error" @endif> Link de pedido completado</label>
                <p class="muted" style="margin:4px 0 12px 24px;font-size:12px;">Te avisamos cada vez que un cliente completa uno de tus links.</p>
                <label><input type="checkbox" name="weekly_summary" value="1" @checked($p['weekly_summary'] ?? false) @if($errors->has('weekly_summary')) aria-invalid="true" aria-describedby="weekly_summary-error" @endif> Resumen semanal</label>
                <p class="muted" style="margin:4px 0 12px 24px;font-size:12px;">Cada lunes te recordamos qué órdenes aún no tienen envío.</p>
                <label><input type="checkbox" name="order_edited" value="1" @checked($p['order_edited'] ?? false) @if($errors->has('order_edited')) aria-invalid="true" aria-describedby="order_edited-error" @endif> Edición de orden</label>
                <p class="muted" style="margin:4px 0 12px 24px;font-size:12px;">Cuando un cliente actualiza la información de su formulario.</p>
                <label><input type="checkbox" name="support_reply" value="1" @checked($p['support_reply'] ?? false) @if($errors->has('support_reply')) aria-invalid="true" aria-describedby="support_reply-error" @endif> Reportes de soporte — Respuesta en tu reporte</label>
                <p class="muted" style="margin:4px 0 12px 24px;font-size:12px;">Te enviamos un correo cuando nuestro equipo responde uno de tus reportes.</p>
            </div>
            <p class="muted" style="font-size:12px;">Las notificaciones llegan a: {{ $user->email }} <a href="#">Editar</a></p>
            <div style="display:flex;gap:8px;margin-top:12px;">
                <button type="submit" class="btn-primary">Guardar</button>
                <a href="{{ route('account.index') }}" class="btn-light">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@include('partials.postal-lookup')
@include('wallet.partials.styles')
@push('styles')
<style>
    .acct-address-list { display:flex; flex-direction:column; margin-top:12px; border-top:1px solid #e2e8f0; }
    .acct-address { border:0; border-radius:0; padding:14px 0; background:transparent; border-bottom:1px solid #e2e8f0; }
    .acct-address:last-child { border-bottom:0; padding-bottom:2px; }
    .acct-address-head { display:flex; justify-content:space-between; gap:12px; align-items:flex-start; }
    .acct-address-main { min-width:0; flex:1; }
    .acct-address-actions { display:flex; gap:8px; flex-shrink:0; }
    .acct-contact-grid {
        display:grid;
        grid-template-columns:repeat(3, minmax(0, 1fr));
        gap:10px 16px;
        margin-top:10px;
        padding:0;
        background:transparent;
        border:0;
    }
    @media (max-width: 640px) {
        .acct-address { padding:14px 0; }
        .acct-address-head { flex-direction:column; gap:12px; }
        .acct-address-main { width:100%; }
        .acct-address-actions { width:100%; }
        .acct-address-actions > button,
        .acct-address-actions .acct-delete-form { flex:1 1 0; }
        .acct-address-actions .btn-light { width:100%; }
        .acct-contact-grid { grid-template-columns:1fr; gap:0; margin-top:8px; }
        .acct-contact-grid > div {
            display:flex;
            justify-content:space-between;
            align-items:baseline;
            gap:10px;
            padding:8px 0;
            border-top:1px solid #f1f5f9;
            text-align:right;
        }
        .acct-contact-grid > div > span:first-child { flex-shrink:0; text-align:left; }
        .acct-address .btn-primary, .acct-address .btn-light { min-height:42px; }
    }
</style>
@endpush
<script>
function toggleAddressForm(show) {
    const form = document.getElementById('accountAddressForm');
    if (!form) return;
    const visible = typeof show === 'boolean' ? show : form.style.display === 'none';
    form.style.display = visible ? 'block' : 'none';
    if (visible) {
        const first = document.getElementById('acct_name');
        if (first) first.focus();
    }
}
function toggleEditAddress(id, show) {
    const form = document.getElementById('editAddressForm' + id);
    if (!form) return;
    const visible = typeof show === 'boolean' ? show : form.style.display === 'none';
    form.style.display = visible ? 'block' : 'none';
    if (visible) {
        const cp = document.getElementById('edit' + id + '_postal_code');
        if (cp && cp.value.trim()) cp.dispatchEvent(new Event('input'));
        const first = document.getElementById('edit' + id + '_name');
        if (first) first.focus();
    }
}
document.addEventListener('DOMContentLoaded', function () {
    if (window.initSenviosPostalLookup) {
        window.initSenviosPostalLookup('acct', '{{ route('api.postal-code', [], false) }}');
        @foreach ($addresses as $addr)
            window.initSenviosPostalLookup('edit{{ $addr->id }}', '{{ route('api.postal-code', [], false) }}');
        @endforeach
    }
    @if (old('_edit_id'))
        toggleEditAddress({{ (int) old('_edit_id') }}, true);
    @elseif ($errors->any())
        toggleAddressForm(true);
    @endif
});
</script>
@endsection