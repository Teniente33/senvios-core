@extends('layouts.app')

@section('content')

    <div class="wallet-page" id="wallet-top">

        <div class="wallet-hero" style="background:linear-gradient(135deg,#78350f 0%,#d97706 55%,#fbbf24 100%);">
            <div class="wallet-hero-text">
                <span class="section-kicker">// CARGOS EXTRAS</span>
                <h1 class="page-title">Cargos extras</h1>
                <p class="muted">Cargos adicionales a tus envíos: seguro, empaque, recolección especial, etc.</p>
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

        <div class="table-card">
            <table class="wallet-table">
                <thead>
                    <tr>
                        <th>Concepto</th>
                        <th>Envío</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($extraCharges as $charge)
                        <tr>
                            <td>{{ $charge->concept }}</td>
                            <td>{{ $charge->shipment_id ? '#'.$charge->shipment_id : '—' }}</td>
                            <td>${{ number_format((float) $charge->amount, 2) }}</td>
                            <td><span class="pill {{ $charge->status }}">{{ $charge->status }}</span></td>
                            <td>{{ $charge->created_at?->format('d/m/Y H:i') }}</td>
                            <td>
                                <form method="POST" action="{{ route('wallet.extra-charges.destroy', $charge) }}" onsubmit="return confirm('¿Eliminar cargo extra?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-light">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted pad">Aún no tienes cargos extras registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form class="cm-box" style="margin-top:14px;" method="POST" action="{{ route('wallet.extra-charges.store') }}">
            @csrf
            <div class="cm-grid-2">
                <div>
                    <label>Concepto</label>
                    <input type="text" name="concept" placeholder="Ej. Seguro adicional" required>
                </div>
                <div>
                    <label>Monto (MXN)</label>
                    <input type="number" name="amount" step="0.01" placeholder="0.00" required>
                </div>
            </div>
            <button type="submit" class="btn-primary" style="margin-top:12px;">Agregar cargo extra</button>
        </form>

    </div>

@endsection

@include('wallet.partials.styles')