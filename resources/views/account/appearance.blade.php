@extends('layouts.app')

@section('title', 'Apariencia · Senvios')

@section('content')
<div class="wallet-page acct-page" style="max-width:880px;margin:0 auto;">
    <div class="page-head">
        <div>
            <h1 class="ph-title">Cuenta</h1>
            <p class="ph-sub">Elige la apariencia de tu interfaz.</p>
        </div>
    </div>

    @include('account._tabs')

    @if (session('status')) <div class="flash-ok">{{ session('status') }}</div> @endif
    @if ($errors->any())
        <div class="alert-error">
            <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card">
        <div class="acct-head">
            <span class="acct-head-icon"><i class="fa-solid fa-palette" aria-hidden="true"></i></span>
            <div>
                <h2>Apariencia</h2>
                <p>Selecciona el diseño de Senvios. La apariencia solo cambia estilos visuales; los módulos, permisos y datos son los mismos.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('account.appearance.update') }}">
            @csrf
            @php $selected = old('skin', $user->skin ?? 'inherit'); @endphp

            <div class="skin-options">
                @if ($company !== '')
                    <label class="skin-option {{ $selected === 'inherit' ? 'selected' : '' }}">
                        <input type="radio" name="skin" value="inherit" @checked($selected === 'inherit')>
                        <span class="skin-option-body">
                            <strong>Heredar de mi organización ({{ $company }})</strong>
                            <small>Usa la apariencia definida por el administrador para tu organización ({{ $organizationSkin ? ($skins[$organizationSkin] ?? $organizationSkin) : 'sin definir; se usa Senvios Classic' }}).</small>
                        </span>
                    </label>
                @else
                    <label class="skin-option {{ $selected === 'inherit' ? 'selected' : '' }}">
                        <input type="radio" name="skin" value="inherit" @checked($selected === 'inherit')>
                        <span class="skin-option-body">
                            <strong>Predeterminada</strong>
                            <small>Tu cuenta no tiene una empresa asignada. Se usa Senvios Classic.</small>
                        </span>
                    </label>
                @endif

                <label class="skin-option {{ $selected === 'classic' ? 'selected' : '' }}">
                    <input type="radio" name="skin" value="classic" @checked($selected === 'classic')>
                    <span class="skin-option-body">
                        <strong>{{ $skins['classic'] }}</strong>
                        <small>Diseño original de Senvios: colorido, con tarjetas degradadas y tipografía Sora/DM Sans.</small>
                    </span>
                </label>

                <label class="skin-option {{ $selected === 'business' ? 'selected' : '' }}">
                    <input type="radio" name="skin" value="business" @checked($selected === 'business')>
                    <span class="skin-option-body">
                        <strong>{{ $skins['business'] }}</strong>
                        <small>Diseño corporativo y minimalista: blanco, azul marino y turquesa, tipografía Inter, tablas compactas e iconos Lucide.</small>
                    </span>
                </label>

                <label class="skin-option {{ $selected === 'corporativo' ? 'selected' : '' }}">
                    <input type="radio" name="skin" value="corporativo" @checked($selected === 'corporativo')>
                    <span class="skin-option-body">
                        <strong>{{ $skins['corporativo'] }}</strong>
                        <small>Diseño corporativo oscuro: azul marino profundo, acentos turquesa, tipografía Inter, tarjetas con borde y animaciones discretas.</small>
                    </span>
                </label>
            </div>

            <p class="acct-note">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                <span>Apariencia actual: <strong>{{ $skins[$resolvedSkin] ?? $resolvedSkin }}</strong>. Puedes volver a Senvios Classic en cualquier momento desde esta pantalla.</span>
            </p>

            <div class="acct-form-actions">
                <button type="submit" class="btn-primary">Guardar apariencia</button>
            </div>
        </form>
    </div>
</div>

@include('wallet.partials.styles')
@include('account._styles')

@push('styles')
<style>
    .skin-options { display: flex; flex-direction: column; gap: 10px; margin-bottom: 16px; }
    .skin-option { display: flex; align-items: flex-start; gap: 12px; padding: 14px 16px; border: 1px solid #ede9fe; border-radius: 12px; background: #fff; cursor: pointer; }
    .skin-option:hover { border-color: #c4b5fd; }
    .skin-option.selected { background: #f8f7ff; border-color: #c4b5fd; }
    .skin-option input { width: 18px; height: 18px; margin: 2px 0 0; accent-color: #7c3aed; flex-shrink: 0; }
    .skin-option-body strong { display: block; font-size: 14px; font-weight: 700; color: #1e1b4b; }
    .skin-option-body small { display: block; margin-top: 3px; font-size: 12.5px; line-height: 1.5; color: #64748b; }
</style>
@endpush
@endsection
