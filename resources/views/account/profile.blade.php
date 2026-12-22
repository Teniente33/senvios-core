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
            <span class="acct-head-icon"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
            <div>
                <h2>Datos de perfil</h2>
                <p>Estos datos se usan en tu cuenta y en los correos que enviamos.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('account.profile') }}">
            @csrf
            <div class="acct-form">
                <div class="acct-field">
                    <label for="acct_name">Nombre</label>
                    <input type="text" id="acct_name" name="name" value="{{ old('name', $user->name) }}" required @if($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif>
                </div>
                <div class="acct-field">
                    <label for="acct_company">Empresa</label>
                    <input type="text" id="acct_company" name="company" value="{{ old('company', $user->company) }}" @if($errors->has('company')) aria-invalid="true" aria-describedby="company-error" @endif>
                </div>
                <div class="acct-field">
                    <label for="acct_email">Correo electrónico</label>
                    <input type="email" id="acct_email" name="email" value="{{ old('email', $user->email) }}" required @if($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif>
                </div>
                <div class="acct-field">
                    <label for="acct_phone">Teléfono</label>
                    <input type="text" id="acct_phone" name="phone" value="{{ old('phone', $user->phone) }}" @if($errors->has('phone')) aria-invalid="true" aria-describedby="phone-error" @endif>
                </div>
                <div class="acct-form-actions">
                    <button type="submit" class="btn-primary">Guardar cambios</button>
                </div>
            </div>
        </form>
    </div>
</div>
@include('wallet.partials.styles')
@include('account._styles')
@endsection
