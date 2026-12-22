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

    <div class="card">
        <div class="acct-head">
            <span class="acct-head-icon"><i class="fa-solid fa-print" aria-hidden="true"></i></span>
            <div>
                <h2>Configuración de Impresión</h2>
                <p>Elige tus preferencias de impresión y descarga para tus archivos.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('account.printing.update') }}">
            @csrf
            <div class="print-block">
                <h3>Impresión de guía</h3>
                <p class="print-sub">Selecciona el formato de impresión según el tipo de impresora que usas.</p>
                <p class="print-label">Formato de impresión de tus guías:</p>

                <label class="print-radio {{ old('print_format', $user->print_format ?? 'letter') === 'letter' ? 'selected' : '' }}" for="print_letter">
                    <input type="radio" id="print_letter" name="print_format" value="letter"
                           @checked(old('print_format', $user->print_format ?? 'letter') === 'letter')>
                    <span class="print-radio-dot" aria-hidden="true"></span>
                    <span class="print-radio-text"><strong>8.5x11 pulgadas</strong> (Tamaño carta - Impresora común)</span>
                </label>

                <label class="print-radio {{ old('print_format', $user->print_format ?? 'letter') === 'thermal' ? 'selected' : '' }}" for="print_thermal">
                    <input type="radio" id="print_thermal" name="print_format" value="thermal"
                           @checked(old('print_format', $user->print_format ?? 'letter') === 'thermal')>
                    <span class="print-radio-dot" aria-hidden="true"></span>
                    <span class="print-radio-text">
                        <strong>4x6 pulgadas (Impresora térmica)</strong>
                        <small>Si el formato de la paquetería no es compatible con la impresora térmica, cambiaremos a impresora común.</small>
                    </span>
                </label>
            </div>

            <div class="print-block">
                <h3>Detalle de orden</h3>
                <p class="print-sub">Activa esta opción para incluir el PDF con el listado del producto y datos del pedido.</p>

                <label class="print-toggle-row" for="print_order_detail">
                    <input type="checkbox" id="print_order_detail" name="print_order_detail" value="1"
                           @checked(old('print_order_detail', $user->print_order_detail ?? true))>
                    <span class="print-switch" aria-hidden="true"></span>
                    <span class="print-radio-text">
                        <strong>Descargar el detalle de orden junto con la guía</strong>
                        <small>Se incluirá en el mismo archivo PDF de la guía.</small>
                    </span>
                </label>
            </div>

            <div class="acct-form-actions">
                <button type="submit" class="btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>
@include('wallet.partials.styles')
@include('account._styles')
@endsection

@push('styles')
<style>
    .print-block { padding-bottom: 20px; margin-bottom: 20px; border-bottom: 1px solid #ede9fe; }
    .print-block:last-of-type { border-bottom: none; margin-bottom: 0; }
    .print-block h3 { margin: 0 0 4px; font-size: 16px; font-weight: 800; color: #1e1b4b; }
    .print-sub { margin: 0 0 14px; font-size: 13.5px; color: #64748b; }
    .print-label { margin: 0 0 10px; font-size: 14px; font-weight: 700; color: #334155; }
    .print-radio { display: flex; align-items: flex-start; gap: 12px; padding: 16px 18px; margin-bottom: 10px; border: 1px solid #ede9fe; border-radius: 14px; background: #fff; cursor: pointer; transition: border-color .15s ease, background-color .15s ease; }
    .print-radio:hover { border-color: #c4b5fd; }
    .print-radio.selected { background: #f8f7ff; border-color: #c4b5fd; }
    .print-radio input { position: absolute; opacity: 0; width: 0; height: 0; }
    .print-radio-dot { width: 20px; height: 20px; margin-top: 1px; border-radius: 50%; border: 2px solid #cbd5e1; flex-shrink: 0; display: inline-flex; align-items: center; justify-content: center; background: #fff; }
    .print-radio.selected .print-radio-dot { border-color: #7c3aed; }
    .print-radio.selected .print-radio-dot::after { content: ""; width: 10px; height: 10px; border-radius: 50%; background: #7c3aed; }
    .print-radio-text { font-size: 14px; color: #0f172a; line-height: 1.5; }
    .print-radio-text strong { font-weight: 700; }
    .print-radio-text small { display: block; margin-top: 3px; font-size: 12.5px; color: #64748b; }
    .print-toggle-row { display: flex; align-items: flex-start; gap: 12px; padding: 16px 18px; border: 1px solid #ede9fe; border-radius: 14px; background: #fff; cursor: pointer; }
    .print-toggle-row input { position: absolute; opacity: 0; width: 0; height: 0; }
    .print-switch { position: relative; width: 44px; height: 24px; margin-top: 2px; border-radius: 999px; background: #cbd5e1; flex-shrink: 0; transition: background-color .15s ease; }
    .print-switch::after { content: ""; position: absolute; top: 3px; left: 3px; width: 18px; height: 18px; border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(15,23,42,.25); transition: transform .15s ease; }
    .print-toggle-row input:checked + .print-switch { background: #7c3aed; }
    .print-toggle-row input:checked + .print-switch::after { transform: translateX(20px); }
    .print-toggle-row input:focus-visible + .print-switch { outline: 3px solid rgba(124, 58, 237, .25); outline-offset: 2px; }
</style>
@endpush
