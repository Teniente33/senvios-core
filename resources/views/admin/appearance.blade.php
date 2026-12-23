@extends('layouts.app')

@section('title', 'Apariencia · Senvios')

@section('content')
<div class="admin-page">
    <div class="page-head">
        <div>
            <h1 class="ph-title">Apariencia</h1>
            <p class="ph-sub">Asigna un skin a cada cuenta de usuario.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="flash-ok">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert-error">
            <strong>Revisa los datos:</strong>
            <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="table-card">
        <h2 class="section-title">Skin por usuario</h2>
        <div class="org-skin-table-wrap">
            <table class="wallet-table org-skin-table">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Empresa</th>
                        <th>Skin asignado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <td>
                                <strong>{{ $u->name }}</strong><br>
                                <small class="muted">{{ $u->email }}</small>
                            </td>
                            <td>{{ $u->company ?: '—' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.appearance.user.update') }}" id="userSkinForm-{{ $u->id }}">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $u->id }}">
                                    <select name="skin" aria-label="Skin para {{ $u->name }}">
                                        <option value="inherit" @selected($u->skin === null)>Heredar</option>
                                        @foreach ($skins as $key => $label)
                                            <option value="{{ $key }}" @selected($u->skin === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="actions">
                                <button type="submit" form="userSkinForm-{{ $u->id }}" class="btn-mini primary">Guardar</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('wallet.partials.styles')

@push('styles')
<style>
    .org-skin-table { width: 100%; border-collapse: collapse; }
    .org-skin-table th, .org-skin-table td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #ede9fe; font-size: 13.5px; }
    .org-skin-table select { height: 36px; padding: 0 10px; border: 1px solid #c4b5fd; border-radius: 10px; background: #fff; font-family: inherit; font-size: 13px; }
    .org-skin-table-wrap { overflow-x: auto; }
</style>
@endpush
@endsection