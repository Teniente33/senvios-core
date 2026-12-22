@extends('layouts.app')
@section('content')
<div class="wallet-page" style="max-width:820px;margin:0 auto;">
    <div class="page-head">
        <div>
            <h1 class="ph-title">Cuenta</h1>
            <p class="ph-sub">Administra tu perfil, seguridad y notificaciones.</p>
        </div>
    </div>

    @include('account._tabs')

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
</div>
@endsection
