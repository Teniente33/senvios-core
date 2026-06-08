@extends('layouts.app')

@section('content')
    <div class="wallet-recharges">
        <div class="page-header">
            <h1 class="page-title">Recargas</h1>
            <p class="text-muted">Solicita saldo para tu wallet. Finanzas revisa y aprueba cada recarga.</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                Revisa los datos de la solicitud.
            </div>
        @endif

        <div class="wallet-recharges-grid">
            <section class="recharge-panel">
                <div class="panel-title">
                    <h2>Nueva solicitud</h2>
                    <span>Saldo actual: ${{ number_format((float) $wallet->balance, 2) }} {{ $wallet->currency }}</span>
                </div>

                <form method="POST" action="{{ route('wallet.recharges.store') }}" enctype="multipart/form-data">
                    @csrf

                    <label>
                        <span>Monto</span>
                        <input type="number" name="amount" value="{{ old('amount') }}" min="1" max="999999.99" step="0.01" required>
                        @error('amount')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>

                    <label>
                        <span>Metodo</span>
                        <select name="method" required>
                            @foreach ($methods as $value => $label)
                                <option value="{{ $value }}" @selected(old('method', 'spei') === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('method')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>

                    <label>
                        <span>Referencia</span>
                        <input type="text" name="reference" value="{{ old('reference') }}" maxlength="120">
                        @error('reference')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>

                    <label>
                        <span>Comprobante</span>
                        <input type="file" name="receipt_file" accept=".jpg,.jpeg,.png,.pdf">
                        @error('receipt_file')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>

                    <label>
                        <span>Notas</span>
                        <textarea name="notes" rows="4" maxlength="500">{{ old('notes') }}</textarea>
                        @error('notes')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>

                    <button type="submit" class="primary-action">
                        Enviar solicitud
                    </button>
                </form>
            </section>

            <section class="recharge-panel">
                <div class="panel-title">
                    <h2>Historial de solicitudes</h2>
                    <span>{{ $recharges->total() }} registros</span>
                </div>

                <div class="recharge-table-wrap">
                    <table class="recharge-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Monto</th>
                                <th>Metodo</th>
                                <th>Referencia</th>
                                <th>Estatus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recharges as $recharge)
                                <tr>
                                    <td>{{ $recharge->created_at?->format('d/m/Y H:i') }}</td>
                                    <td>${{ number_format((float) $recharge->amount, 2) }}</td>
                                    <td>{{ $methods[$recharge->method] ?? ucfirst($recharge->method) }}</td>
                                    <td>{{ $recharge->reference ?? '-' }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $recharge->status }}">
                                            {{ ucfirst($recharge->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty-row">No hay solicitudes de recarga.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $recharges->links() }}
            </section>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .wallet-recharges {
            display: grid;
            gap: 18px;
        }

        .wallet-recharges-grid {
            display: grid;
            grid-template-columns: minmax(320px, 400px) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        .recharge-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 18px;
        }

        .panel-title {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        .panel-title h2 {
            margin: 0;
            color: var(--blue-zodiac);
            font-size: 18px;
        }

        .panel-title span {
            color: var(--waikawa-gray);
            font-size: 13px;
            font-weight: 700;
        }

        .recharge-panel form {
            display: grid;
            gap: 14px;
        }

        .recharge-panel label {
            display: grid;
            gap: 7px;
        }

        .recharge-panel label > span {
            color: var(--blue-zodiac);
            font-size: 13px;
            font-weight: 800;
        }

        .recharge-panel input,
        .recharge-panel select,
        .recharge-panel textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font: inherit;
            padding: 11px 12px;
        }

        .recharge-panel small {
            color: #be123c;
            font-weight: 700;
        }

        .primary-action {
            border: 0;
            border-radius: 8px;
            background: var(--atlantis);
            color: white;
            cursor: pointer;
            font-weight: 900;
            padding: 12px 16px;
        }

        .recharge-table-wrap {
            overflow-x: auto;
        }

        .recharge-table {
            width: 100%;
            border-collapse: collapse;
        }

        .recharge-table th,
        .recharge-table td {
            border-bottom: 1px solid var(--border);
            padding: 12px 10px;
            text-align: left;
            white-space: nowrap;
        }

        .recharge-table th {
            color: var(--waikawa-gray);
            font-size: 12px;
            text-transform: uppercase;
        }

        .status-badge {
            border-radius: 999px;
            display: inline-flex;
            font-size: 12px;
            font-weight: 800;
            padding: 5px 9px;
        }

        .status-pending {
            background: #fff7ed;
            color: #c2410c;
        }

        .status-approved {
            background: #eff8e6;
            color: #4d7c0f;
        }

        .status-rejected,
        .status-cancelled {
            background: #fff1f2;
            color: #be123c;
        }

        .empty-row {
            color: var(--waikawa-gray);
            text-align: center;
        }

        @media(max-width: 900px) {
            .wallet-recharges-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush
