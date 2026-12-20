@extends('layouts.app')
@section('content')
<div class="wallet-page" style="max-width:820px;margin:0 auto;">
    <div class="wallet-hero"><div class="wallet-hero-text">
        <span class="section-kicker">// MI EQUIPO</span>
        <h1 class="page-title">Mi equipo</h1>
        <p class="muted">Gestiona invitaciones, accesos y funciones de cada integrante en tu operación logística.</p>
    </div></div>

    @if (session('status')) <div class="flash-ok">{{ session('status') }}</div> @endif

    <form method="GET" action="{{ route('team.index') }}" style="display:flex;gap:8px;margin-bottom:12px;">
        <input type="text" name="q" placeholder="Busca por correo, función o nombre" style="flex:1;">
        <button type="submit" class="btn-light">Buscar</button>
    </form>

    <div class="card" style="margin-bottom:16px;">
        <h2 class="section-title" style="margin-top:0;"><i class="fa-solid fa-user-plus" style="color:#059669;margin-right:8px;"></i>Invitar integrante</h2>
        <form method="POST" action="{{ route('team.store') }}">
            @csrf
            <div class="cm-grid-2">
                <div><label>Nombre</label><input type="text" name="name" required></div>
                <div><label>Correo electrónico</label><input type="email" name="email" required></div>
            </div>
            <div class="cm-grid-2" style="margin-top:10px;">
                <div><label>Teléfono</label><input type="text" name="phone"></div>
                <div><label>Función</label>
                    <select name="role" required>
                        <option value="general">Gestión general</option>
                        <option value="operator">Operador</option>
                        <option value="viewer">Solo lectura</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn-primary" style="margin-top:12px;">Invitar</button>
        </form>
    </div>

    <div class="table-card">
        <table class="wallet-table">
            <thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Función</th><th>Estado</th><th>Registro</th><th></th></tr></thead>
            <tbody>
                @forelse ($members as $m)
                    <tr>
                        <td><strong>{{ $m->name }}</strong></td>
                        <td>{{ $m->email }}</td>
                        <td>{{ $m->phone ?: '—' }}</td>
                        <td>{{ $m->role }}</td>
                        <td><span class="pill {{ $m->status === 'active' ? 'paid' : 'pending' }}">{{ ucfirst($m->status) }}</span></td>
                        <td>{{ $m->created_at?->format('d/m/Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('team.destroy',$m) }}" onsubmit="return confirm('¿Eliminar?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-light">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted pad">Sin integrantes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@include('wallet.partials.styles')