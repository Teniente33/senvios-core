@php
    $afPrefix = $prefix ?? 'addr';
    $afCountry = old('country', $address->country ?? 'MX');
@endphp
@once
@push('styles')
<style>
    .af-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 12px; }
    .af-grid .full { grid-column: span 2; }
    .af-grid > * { min-width: 0; }
    @media (max-width: 600px) {
        .af-grid { grid-template-columns: 1fr; }
        .af-grid .full { grid-column: auto; }
    }
</style>
@endpush
@endonce
<div class="af-grid">
    <div class="full">
        <label for="{{ $afPrefix }}_name">Nombre de cliente*</label>
        <input type="text" name="name" id="{{ $afPrefix }}_name" value="{{ old('name', $address->name ?? '') }}" autocomplete="name" required>
    </div>
    <div>
        <label for="{{ $afPrefix }}_company">Empresa</label>
        <input type="text" name="company" id="{{ $afPrefix }}_company" value="{{ old('company', $address->company ?? '') }}" autocomplete="organization">
    </div>
    <div>
        <label for="{{ $afPrefix }}_rfc">RFC</label>
        <input type="text" name="rfc" id="{{ $afPrefix }}_rfc" value="{{ old('rfc', $address->rfc ?? '') }}" maxlength="20" style="text-transform:uppercase" placeholder="RFC registrado ante el SAT" autocomplete="off">
    </div>
    <div>
        <label for="{{ $afPrefix }}_email">Correo electrónico</label>
        <input type="email" name="email" id="{{ $afPrefix }}_email" value="{{ old('email', $address->email ?? '') }}" autocomplete="email">
    </div>
    <div>
        <label for="{{ $afPrefix }}_phone">Teléfono</label>
        <input type="text" name="phone" id="{{ $afPrefix }}_phone" value="{{ old('phone', $address->phone ?? '') }}" placeholder="123-456-7890" autocomplete="tel" inputmode="tel">
    </div>
    <div>
        <label for="{{ $afPrefix }}_country">País*</label>
        <select name="country" id="{{ $afPrefix }}_country" autocomplete="country">
            @foreach (['MX' => '🇲🇽 México', 'US' => '🇺🇸 Estados Unidos', 'CA' => '🇨🇦 Canadá', 'CO' => '🇨🇴 Colombia'] as $code => $label)
                <option value="{{ $code }}" @selected($afCountry === $code)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="{{ $afPrefix }}_postal_code">Código postal*</label>
        <input type="text" name="postal_code" id="{{ $afPrefix }}_postal_code" value="{{ old('postal_code', $address->postal_code ?? '') }}" maxlength="10" inputmode="numeric" autocomplete="postal-code" required>
        <div class="cp-status idle" id="{{ $afPrefix }}_cp_status"><span class="cp-spin"></span><span id="{{ $afPrefix }}_cp_message"></span></div>
    </div>
    <div class="full">
        <label for="{{ $afPrefix }}_colony">Colonia* <span style="font-weight:500;color:#94a3b8;">(elige una o escríbela manualmente)</span></label>
        <input type="text" name="colony" id="{{ $afPrefix }}_colony" value="{{ old('colony', $address->colony ?? '') }}" autocomplete="address-level3" required>
        <div class="cp-colonies" id="{{ $afPrefix }}_cp_colonies"></div>
    </div>
    <div>
        <label for="{{ $afPrefix }}_city">Ciudad*</label>
        <input type="text" name="city" id="{{ $afPrefix }}_city" value="{{ old('city', $address->city ?? '') }}" autocomplete="address-level2" required>
    </div>
    <div>
        <label for="{{ $afPrefix }}_state">Estado*</label>
        <input type="text" name="state" id="{{ $afPrefix }}_state" value="{{ old('state', $address->state ?? '') }}" autocomplete="address-level1" required>
    </div>
    <div class="full">
        <label for="{{ $afPrefix }}_address">Calle y número*</label>
        <input type="text" name="address" id="{{ $afPrefix }}_address" value="{{ old('address', $address->address ?? '') }}" autocomplete="street-address" required>
    </div>
    <div>
        <label for="{{ $afPrefix }}_interior">Número interior</label>
        <input type="text" name="interior" id="{{ $afPrefix }}_interior" value="{{ old('interior', $address->interior ?? '') }}" autocomplete="address-line2">
    </div>
    <div class="full">
        <label for="{{ $afPrefix }}_references">Referencias</label>
        <input type="text" name="references" id="{{ $afPrefix }}_references" value="{{ old('references', $address->references ?? '') }}" placeholder="Ej. entre calle 5 y 7">
    </div>
</div>
