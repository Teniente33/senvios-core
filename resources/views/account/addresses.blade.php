@extends('layouts.app')
@section('content')
<div class="wallet-page acct-page" style="max-width:880px;margin:0 auto;">
    <div class="page-head">
        <div>
            <h1 class="ph-title">Cuenta</h1>
            <p class="ph-sub">Administra tu perfil, seguridad y notificaciones.</p>
        </div>
    </div>

    @include('account._tabs')

    @if (session('status')) <div class="flash-ok">{{ session('status') }}</div> @endif
    @if ($errors->any()) <div class="alert-error"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div> @endif

    <div class="card" id="mis-direcciones">
        <div class="acct-head">
            <span class="acct-head-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
            <div style="flex:1;min-width:0;">
                <h2>Mis direcciones</h2>
                <p>Guarda tus direcciones con nombre de cliente, empresa, RFC, correo y teléfono. Cualquier dirección se puede usar como origen (remitente) o destino (destinatario).</p>
            </div>
            <button type="button" class="btn-light" style="flex-shrink:0;" onclick="toggleAddressForm()">Agregar dirección</button>
        </div>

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
                        <div class="acct-address-summary" onclick="toggleAddressDetails({{ $addr->id }})" role="button" tabindex="0">
                            <div class="acct-address-main">
                                <strong style="font-size:15px;color:#0f172a;">{{ $addr->name ?: 'Dirección' }}</strong>
                                @if ($addr->company)
                                    <span style="font-size:13px;color:#475569;margin-left:6px;">{{ $addr->company }}</span>
                                @endif
                                <span style="display:inline-block;margin-left:6px;padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:700;background:#eef2ff;color:#4338ca;">{{ $addr->type === 'sender' ? 'Remitente' : 'Destinatario' }}</span>
                            </div>
                            <i class="fa-solid fa-chevron-down acct-address-chevron" id="addrChevron{{ $addr->id }}" aria-hidden="true"></i>
                        </div>

                        <div class="acct-address-details" id="addrDetails{{ $addr->id }}" style="display:none;">
                            <div style="font-size:13px;color:#475569;margin-top:6px;">{{ $addr->address }} {{ $addr->interior ? 'Int. '.$addr->interior : '' }}</div>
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

                        <div class="acct-address-actions" onclick="event.stopPropagation();">
                            <button type="button" class="btn-light" onclick="toggleEditAddress({{ $addr->id }})">Editar</button>
                            <form method="POST" action="{{ route('account.addresses.destroy', $addr) }}" onsubmit="return confirm('¿Eliminar esta dirección?');" class="acct-delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-light" style="color:#dc2626;">Eliminar</button>
                            </form>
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
</div>
@include('partials.postal-lookup')
@include('wallet.partials.styles')
@include('account._styles')
@push('styles')
<style>
    .acct-address-list { display:flex; flex-direction:column; gap:14px; margin-top:8px; }
    .acct-address { border:1px solid #e2e8f0; border-radius:16px; padding:16px 18px; background:#fff; box-shadow:0 6px 18px rgba(15,23,42,.05); }
    .acct-address-summary { display:flex; justify-content:space-between; align-items:center; gap:12px; cursor:pointer; user-select:none; }
    .acct-address-main { min-width:0; flex:1; display:flex; flex-wrap:wrap; align-items:center; gap:4px; }
    .acct-address-chevron { color:#64748b; transition:transform .2s ease; }
    .acct-address.open .acct-address-chevron { transform:rotate(180deg); }
    .acct-address-details { margin-top:10px; padding-top:10px; border-top:1px solid #f1f5f9; }
    .acct-address-actions { display:flex; gap:8px; margin-top:12px; }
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
        .acct-address { padding:14px 16px; }
        .acct-address-actions { flex-direction:column; }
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
        const details = document.getElementById('addrDetails' + id);
        if (details) details.style.display = 'block';
        const card = details ? details.closest('.acct-address') : null;
        if (card) card.classList.add('open');
        const cp = document.getElementById('edit' + id + '_postal_code');
        if (cp && cp.value.trim()) cp.dispatchEvent(new Event('input'));
        const first = document.getElementById('edit' + id + '_name');
        if (first) first.focus();
    }
}
function toggleAddressDetails(id) {
    const details = document.getElementById('addrDetails' + id);
    const card = details ? details.closest('.acct-address') : null;
    if (!details) return;
    const open = details.style.display === 'none' || details.style.display === '';
    details.style.display = open ? 'block' : 'none';
    if (card) card.classList.toggle('open', open);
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