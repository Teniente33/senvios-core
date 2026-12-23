@extends('layouts.app')

@section('title', 'Apariencia por organización · Senvios')

@section('content')
<div class="admin-page">
    <div class="page-head">
        <div>
            <h1 class="ph-title">Apariencia por organización</h1>
            <p class="ph-sub">Define el skin predeterminado para todas las cuentas de una organización. Cada usuario puede sobrescribirlo en Configuración → Apariencia.</p>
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

    <div class="card">
        <h2 class="section-title">Asignar skin a una organización</h2>
        <p class="muted">Escribe o elige el nombre de la organización tal como aparece en el campo Empresa del perfil de sus usuarios.</p>
        <form method="POST" action="{{ route('admin.appearance.update') }}" class="org-skin-form">
            @csrf
            <div>
                <label for="organization">Organización</label>
                <input type="text" id="organization" name="organization" list="orgList" maxlength="255"
                       value="{{ old('organization') }}" placeholder="Ej. Despacho Contable Norte" required>
                <datalist id="orgList">
                    @foreach ($organizations as $org)
                        <option value="{{ $org }}"></option>
                    @endforeach
                </datalist>
            </div>
            <div>
                <label for="skin">Skin</label>
                <select id="skin" name="skin" required>
                    @foreach ($skins as $key => $label)
                        <option value="{{ $key }}" @selected(old('skin') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="org-skin-actions">
                <button type="submit" class="btn-primary">Guardar</button>
            </div>
        </form>
    </div>

    <div class="table-card">
        <h2 class="section-title">Organizaciones</h2>
        @if (empty($organizations))
            <p class="muted">Todavía no hay organizaciones. Aparecerán aquí cuando los usuarios capturen su Empresa en el perfil o cuando guardes una aquí arriba.</p>
        @else
            <div class="org-skin-table-wrap">
                <table class="wallet-table org-skin-table">
                    <thead>
                        <tr>
                            <th>Organización</th>
                            <th>Skin predeterminado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($organizations as $org)
                            <tr>
                                <td><strong>{{ $org }}</strong></td>
                                <td>
                                    <form method="POST" action="{{ route('admin.appearance.update') }}" id="orgForm-{{ $loop->index }}">
                                        @csrf
                                        <input type="hidden" name="organization" value="{{ $org }}">
                                        <select name="skin" aria-label="Skin para {{ $org }}">
                                            @foreach ($skins as $key => $label)
                                                <option value="{{ $key }}" @selected(($organizationSkins[$org] ?? 'classic') === $key)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="actions">
                                    <button type="submit" form="orgForm-{{ $loop->index }}" class="btn-mini primary">Guardar</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="table-card" style="margin-top:24px;">
        <h2 class="section-title">Skin por usuario</h2>
        <p class="muted">Asigna un skin directamente a cada cuenta. Si el usuario tiene "Heredar", tomará el skin de su organización.</p>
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
    .org-skin-form { display: grid; grid-template-columns: 2fr 1fr auto; gap: 14px; align-items: end; }
    .org-skin-form label { display: block; margin-bottom: 6px; font-size: 12.5px; font-weight: 700; color: #4c1d95; }
    .org-skin-form input:not([type="hidden"]),
    .org-skin-form select { width: 100%; height: 44px; padding: 0 12px; border: 1px solid #c4b5fd; border-radius: 12px; background: #fff; color: #0f172a; font-family: inherit; font-size: 14px; }
    .org-skin-form .btn-primary { height: 44px; padding: 0 22px; border: none; border-radius: 12px; cursor: pointer; }
    .org-skin-table { width: 100%; border-collapse: collapse; }
    .org-skin-table th, .org-skin-table td { padding: 10px 12px; text-align: left; border-bottom: 1px solid #ede9fe; font-size: 13.5px; }
    .org-skin-table select { height: 36px; padding: 0 10px; border: 1px solid #c4b5fd; border-radius: 10px; background: #fff; font-family: inherit; font-size: 13px; }
    .org-skin-table-wrap { overflow-x: auto; }
    @media (max-width: 700px) {
        .org-skin-form { grid-template-columns: 1fr; }
    }
</style>
@endpush
@endsection
