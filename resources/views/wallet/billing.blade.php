@extends('layouts.app')

@section('content')

    <div class="wallet-page" id="wallet-top">

        <div class="page-head">
            <div>
                <h1 class="ph-title">Facturación</h1>
                <p class="ph-sub">Administra tus datos fiscales y la facturación automática de tus recargas.</p>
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

        @if ($profile)
            <div class="card billing-summary">
                <div class="billing-summary-head">
                    <div>
                        <h2>Datos de facturación</h2>
                        <p class="muted">Estos datos se usan para emitir tus facturas.</p>
                    </div>
                    <button type="button" class="btn-primary billing-edit-btn" onclick="openBillingForm()">
                        <i class="fa-solid fa-pen" aria-hidden="true"></i> Editar datos
                    </button>
                </div>
                <div class="billing-summary-grid">
                    <div><span>Tipo de persona</span><strong>{{ $personTypes[$profile->person_type] ?? $profile->person_type }}</strong></div>
                    <div><span>RFC</span><strong>{{ $profile->rfc ?: '—' }}</strong></div>
                    <div><span>Razón social</span><strong>{{ $profile->legal_name ?: '—' }}</strong></div>
                    <div><span>Régimen fiscal</span><strong>{{ $profile->tax_regime ? ($taxRegimes[$profile->tax_regime] ?? $profile->tax_regime) : '—' }}</strong></div>
                    <div><span>Forma de pago</span><strong>{{ $profile->payment_method ? ($paymentMethods[$profile->payment_method] ?? $profile->payment_method) : '—' }}</strong></div>
                    <div><span>Uso de CFDI</span><strong>{{ $profile->cfdi_use ? ($cfdiUses[$profile->cfdi_use] ?? $profile->cfdi_use) : '—' }}</strong></div>
                    <div><span>Domicilio fiscal</span><strong>{{ $profile->street ?: '—' }}</strong></div>
                    <div><span>Código postal</span><strong>{{ $profile->postal_code ?: '—' }}</strong></div>
                    <div><span>Facturación automática</span><strong>{{ $profile->auto_invoice ? 'Activada' : 'Desactivada' }}{{ $profile->auto_invoice ? ' · '.($profile->auto_invoice_mode === 'recharge' ? 'Factura por recarga' : 'Factura mensual') : '' }}</strong></div>
                </div>
            </div>
        @else
            <div class="billing-empty">
                <div class="billing-empty-icon" aria-hidden="true">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    <span class="billing-empty-plus">+</span>
                </div>
                <h2>Agrega tus datos de facturación</h2>
                <p>Asegúrate de tener a la mano tus documentos de identificación y fiscales requeridos.</p>
                <div class="billing-empty-actions">
                    <a href="{{ route('wallet.index') }}" class="btn-light">
                        <i class="fa-regular fa-credit-card" aria-hidden="true"></i> Agregar créditos
                    </a>
                    <button type="button" class="btn-primary billing-edit-btn" onclick="openBillingForm()">
                        <i class="fa-solid fa-plus" aria-hidden="true"></i> Agregar datos
                    </button>
                </div>
            </div>
        @endif

    </div>

    {{-- Modal de datos de facturación --}}
    <div class="billing-modal" id="billingModal" role="dialog" aria-modal="true" aria-labelledby="billingModalTitle" {{ ($errors->any() || ! $profile) ? 'hidden' : 'hidden' }}>
        <div class="billing-modal-backdrop" onclick="closeBillingForm()"></div>
        <div class="billing-modal-panel">
            <div class="billing-modal-head">
                <h2 id="billingModalTitle">Agregar datos de facturación</h2>
                <button type="button" class="billing-modal-close" onclick="closeBillingForm()" aria-label="Cerrar">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('wallet.billing.store') }}" id="billingForm">
                @csrf
                <div class="billing-info-note">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    <div>
                        <strong>Asegúrate de ingresar tu información correctamente ya que será validada.</strong>
                        <a href="https://www.sat.gob.mx" target="_blank" rel="noopener noreferrer" class="inline-link">Consulta tus datos en el SAT</a>
                    </div>
                </div>

                <section class="billing-section">
                    <h3 class="billing-section-title"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> Información fiscal</h3>

                    <div class="billing-field">
                        <label>Selecciona tu tipo de persona contribuyente.</label>
                        <div class="billing-segment">
                            @foreach ($personTypes as $key => $label)
                                <label class="billing-segment-item {{ old('person_type', $profile->person_type ?? 'fisica') === $key ? 'selected' : '' }}">
                                    <input type="radio" name="person_type" value="{{ $key }}" @checked(old('person_type', $profile->person_type ?? 'fisica') === $key)>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="billing-field">
                        <label for="billing_rfc">RFC*</label>
                        <input type="text" id="billing_rfc" name="rfc" maxlength="13" value="{{ old('rfc', $profile->rfc ?? '') }}" placeholder="Escribe tu RFC" required autocomplete="off" style="text-transform:uppercase;">
                        <small>Son 13 caracteres para persona física o 12 para persona moral.</small>
                    </div>

                    <div class="billing-field">
                        <label for="billing_legal_name">Razón social*</label>
                        <input type="text" id="billing_legal_name" name="legal_name" maxlength="255" value="{{ old('legal_name', $profile->legal_name ?? '') }}" placeholder="Ej. Mi empresa o nombre propio" required>
                        <small>No incluyas conceptos mercantiles como S.A. de C.V. u otros.</small>
                    </div>

                    <div class="billing-field">
                        <label for="billing_tax_regime">Régimen fiscal*</label>
                        <select id="billing_tax_regime" name="tax_regime" required>
                            <option value="">Selecciona tu régimen fiscal</option>
                            @foreach ($taxRegimes as $code => $label)
                                <option value="{{ $code }}" @selected(old('tax_regime', $profile->tax_regime ?? '') === $code)>{{ $code }} - {{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="billing-row-2">
                        <div class="billing-field">
                            <label for="billing_payment_method">Forma de pago*</label>
                            <select id="billing_payment_method" name="payment_method" required>
                                <option value="">Selecciona una opción</option>
                                @foreach ($paymentMethods as $code => $label)
                                    <option value="{{ $code }}" @selected(old('payment_method', $profile->payment_method ?? '01') === $code)>{{ $code }} - {{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="billing-field">
                            <label for="billing_cfdi_use">Clave de uso CFDI*</label>
                            <select id="billing_cfdi_use" name="cfdi_use" required>
                                <option value="">Selecciona una opción</option>
                                @foreach ($cfdiUses as $code => $label)
                                    <option value="{{ $code }}" @selected(old('cfdi_use', $profile->cfdi_use ?? 'G03') === $code)>{{ $code }} - {{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="billing-field">
                        <label for="billing_street">Calle y número*</label>
                        <input type="text" id="billing_street" name="street" maxlength="255" value="{{ old('street', $profile->street ?? '') }}" placeholder="Calle, número exterior e interior" required>
                    </div>

                    <div class="billing-field billing-field-half">
                        <label for="billing_postal_code">Código postal*</label>
                        <input type="text" id="billing_postal_code" name="postal_code" maxlength="5" inputmode="numeric" pattern="\d{5}" value="{{ old('postal_code', $profile->postal_code ?? '') }}" placeholder="00000" required>
                    </div>
                </section>

                <section class="billing-section billing-auto">
                    <div class="billing-auto-head">
                        <h3 class="billing-section-title"><i class="fa-solid fa-bolt" aria-hidden="true"></i> Facturación automática</h3>
                        <label class="billing-switch" aria-label="Activar facturación automática">
                            <input type="checkbox" name="auto_invoice" value="1" @checked(old('auto_invoice', $profile->auto_invoice ?? true))>
                            <span class="billing-switch-track"></span>
                        </label>
                    </div>

                    <div class="billing-auto-options">
                        <label class="billing-auto-option {{ old('auto_invoice_mode', $profile->auto_invoice_mode ?? 'monthly') === 'recharge' ? 'selected' : '' }}">
                            <input type="radio" name="auto_invoice_mode" value="recharge" @checked(old('auto_invoice_mode', $profile->auto_invoice_mode ?? 'monthly') === 'recharge')>
                            <span class="billing-auto-icon"><i class="fa-regular fa-file-lines" aria-hidden="true"></i></span>
                            <span>
                                <strong>Factura por recarga</strong>
                                <small>Cada recarga de créditos generará su propia factura automáticamente.</small>
                            </span>
                        </label>
                        <label class="billing-auto-option {{ old('auto_invoice_mode', $profile->auto_invoice_mode ?? 'monthly') === 'monthly' ? 'selected' : '' }}">
                            <input type="radio" name="auto_invoice_mode" value="monthly" @checked(old('auto_invoice_mode', $profile->auto_invoice_mode ?? 'monthly') === 'monthly')>
                            <span class="billing-auto-icon"><i class="fa-regular fa-calendar" aria-hidden="true"></i></span>
                            <span>
                                <strong>Factura mensual</strong>
                                <small>Se crea una factura al fin de mes con todos los movimientos realizados en el periodo.</small>
                            </span>
                        </label>
                    </div>
                </section>

                <div class="billing-modal-actions">
                    <button type="button" class="btn-light" onclick="closeBillingForm()">Cancelar</button>
                    <button type="submit" class="btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@include('wallet.partials.styles')

@push('styles')
<style>
    .inline-link { color: #6d28d9; font-weight: 700; text-decoration: none; }
    .inline-link:hover { text-decoration: underline; }
    .billing-empty { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 56px 24px; text-align: center; box-shadow: 0 6px 18px rgba(15,23,42,.04); }
    .billing-empty-icon { position: relative; width: 86px; height: 86px; margin: 0 auto 14px; display: inline-flex; align-items: center; justify-content: center; border-radius: 24px; background: #f5f3ff; color: #6d28d9; font-size: 38px; }
    .billing-empty-plus { position: absolute; right: -6px; bottom: -6px; width: 30px; height: 30px; border-radius: 50%; background: #6d28d9; color: #fff; font-size: 18px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; border: 3px solid #fff; }
    .billing-empty h2 { margin: 6px 0 6px; font-size: 20px; font-weight: 800; color: #1e1b4b; }
    .billing-empty p { margin: 0 auto 20px; max-width: 520px; font-size: 14px; color: #64748b; }
    .billing-empty-actions { display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; }
    .billing-empty-actions .btn-light,
    .billing-empty-actions .btn-primary { display: inline-flex; align-items: center; gap: 8px; min-height: 44px; padding: 0 20px; }
    .billing-edit-btn { border: none; cursor: pointer; font: inherit; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; border-radius: 12px; padding: 11px 18px; }

    .billing-summary { padding: 22px; }
    .billing-summary-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }
    .billing-summary-head h2 { margin: 0 0 4px; font-size: 19px; color: #1e1b4b; }
    .billing-summary-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px 18px; }
    .billing-summary-grid span { display: block; font-size: 10.5px; font-weight: 800; letter-spacing: .5px; text-transform: uppercase; color: #7c3aed; margin-bottom: 3px; }
    .billing-summary-grid strong { display: block; font-size: 13.5px; color: #0f172a; word-break: break-word; }

    .billing-modal[hidden] { display: none; }
    .billing-modal { position: fixed; inset: 0; z-index: 120; display: flex; align-items: center; justify-content: center; padding: 16px; }
    .billing-modal-backdrop { position: absolute; inset: 0; background: rgba(15, 23, 42, .55); backdrop-filter: blur(2px); }
    .billing-modal-panel { position: relative; width: min(560px, 100%); max-height: calc(100vh - 32px); overflow-y: auto; background: #fff; border-radius: 20px; box-shadow: 0 30px 70px rgba(15, 23, 42, .35); padding: 20px; }
    .billing-modal-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 14px; }
    .billing-modal-head h2 { margin: 0; font-size: 17px; font-weight: 800; color: #1e1b4b; }
    .billing-modal-close { width: 34px; height: 34px; border-radius: 10px; border: 1px solid #e2e8f0; background: #fff; color: #334155; cursor: pointer; }
    .billing-info-note { display: flex; gap: 10px; align-items: flex-start; padding: 12px 14px; border-radius: 12px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; font-size: 12.5px; line-height: 1.5; margin-bottom: 14px; }
    .billing-info-note strong { display: block; color: #1e3a8a; }
    .billing-section { border: 1px solid #ede9fe; border-radius: 16px; padding: 14px; margin-bottom: 14px; }
    .billing-section-title { margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #4c1d95; display: flex; align-items: center; gap: 8px; }
    .billing-field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 12px; }
    .billing-field:last-child { margin-bottom: 0; }
    .billing-field label { font-size: 12px; font-weight: 700; color: #334155; }
    .billing-field input,
    .billing-field select { width: 100%; height: 44px; border-radius: 12px; border: 1px solid #dbe2ee; padding: 0 12px; background: #fff; color: #0f172a; font: inherit; font-size: 13.5px; }
    .billing-field input:focus,
    .billing-field select:focus { outline: none; border-color: #7c3aed; box-shadow: 0 0 0 3px rgba(124, 58, 237, .15); }
    .billing-field small { font-size: 11.5px; color: #64748b; }
    .billing-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px; }
    .billing-row-2 .billing-field { margin-bottom: 0; }
    .billing-field-half { max-width: 190px; }
    .billing-segment { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .billing-segment-item { position: relative; display: flex; align-items: center; justify-content: center; gap: 6px; min-height: 42px; border-radius: 12px; border: 1.5px solid #dbe2ee; background: #fff; color: #334155; font-size: 13px; font-weight: 700; cursor: pointer; }
    .billing-segment-item input { position: absolute; opacity: 0; width: 0; height: 0; }
    .billing-segment-item.selected { border-color: #7c3aed; color: #5b21b6; background: #f5f3ff; }
    .billing-auto-head { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 12px; }
    .billing-auto-head .billing-section-title { margin: 0; }
    .billing-switch { position: relative; display: inline-flex; cursor: pointer; }
    .billing-switch input { position: absolute; opacity: 0; width: 0; height: 0; }
    .billing-switch-track { width: 44px; height: 24px; border-radius: 999px; background: #cbd5e1; position: relative; transition: background-color .15s ease; display: inline-block; }
    .billing-switch-track::after { content: ""; position: absolute; top: 3px; left: 3px; width: 18px; height: 18px; border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(15,23,42,.25); transition: transform .15s ease; }
    .billing-switch input:checked + .billing-switch-track { background: #7c3aed; }
    .billing-switch input:checked + .billing-switch-track::after { transform: translateX(20px); }
    .billing-auto-options { display: flex; flex-direction: column; gap: 8px; }
    .billing-auto-option { position: relative; display: flex; align-items: flex-start; gap: 10px; padding: 12px; border: 1.5px solid #dbe2ee; border-radius: 12px; cursor: pointer; background: #fff; }
    .billing-auto-option input { position: absolute; opacity: 0; width: 0; height: 0; }
    .billing-auto-option.selected { border-color: #7c3aed; background: #f5f3ff; }
    .billing-auto-icon { width: 26px; height: 26px; border-radius: 8px; background: #ede9fe; color: #6d28d9; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 12px; }
    .billing-auto-option strong { display: block; font-size: 13px; color: #1e1b4b; }
    .billing-auto-option small { display: block; font-size: 11.5px; color: #64748b; line-height: 1.45; margin-top: 2px; }
    .billing-modal-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 4px; }
    .billing-modal-actions .btn-primary,
    .billing-modal-actions .btn-light { min-height: 42px; display: inline-flex; align-items: center; justify-content: center; padding: 0 20px; }
    @media (max-width: 640px) {
        .billing-summary-grid { grid-template-columns: 1fr 1fr; }
        .billing-row-2 { grid-template-columns: 1fr; }
        .billing-field-half { max-width: none; }
        .billing-modal { padding: 10px; align-items: flex-end; }
        .billing-modal-panel { max-height: 92vh; width: 100%; padding: 16px; border-radius: 20px 20px 14px 14px; }
        .billing-modal-actions { flex-direction: column-reverse; }
        .billing-modal-actions .btn-primary,
        .billing-modal-actions .btn-light { width: 100%; }
    }
</style>
@endpush

@push('scripts')
<script>
    function openBillingForm() {
        var modal = document.getElementById('billingModal');
        if (modal) modal.hidden = false;
        document.body.style.overflow = 'hidden';
    }
    function closeBillingForm() {
        var modal = document.getElementById('billingModal');
        if (modal) modal.hidden = true;
        document.body.style.overflow = '';
    }
    document.addEventListener('DOMContentLoaded', function () {
        @if ($errors->any())
        openBillingForm();
        @endif
        document.querySelectorAll('.billing-segment-item input[type="radio"]').forEach(function (input) {
            input.addEventListener('change', function () {
                document.querySelectorAll('.billing-segment-item').forEach(function (el) { el.classList.remove('selected'); });
                input.closest('.billing-segment-item').classList.add('selected');
            });
        });
        document.querySelectorAll('.billing-auto-option input[type="radio"]').forEach(function (input) {
            input.addEventListener('change', function () {
                document.querySelectorAll('.billing-auto-option').forEach(function (el) { el.classList.remove('selected'); });
                input.closest('.billing-auto-option').classList.add('selected');
            });
        });
    });
</script>
@endpush
