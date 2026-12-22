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
            <span class="acct-head-icon"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
            <div>
                <h2>Seguridad</h2>
                <p>Actualiza y confirma tu contraseña.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('account.password') }}">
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
            <div class="acct-form-actions">
                <button type="submit" class="btn-primary">Actualizar contraseña</button>
            </div>
        </form>
    </div>
</div>
@include('wallet.partials.styles')
@include('account._styles')
@endsection
