@extends('layouts.app')

@section('content')
    <div class="recharges
s-page">
        <div class="page-heading">
            <div>
                <span class="eyebrow">Finanzas</span>
                <h1>Recargas</h1>
            </div>

            <div class="balance-box">
                <span>Saldo disponible</span>
                <strong>${{ number_format((float) $recharges->balance, 2) }} {{ $recharges->currency }}</strong>
            </div>
        </div>

        @if (session('status'))
            <div class="alert success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                <i class="fa-solid fa-triangle-exclamation"></i>
                Revisa los datos de la recarga.
            </div>
        @endif

        <div class="recharges
s-grid">
            <section class="panel recharges
-form-panel">
                <div class="panel-header">
                    <div>
                        <h2>Nueva recarga</h2>
                        <p>Registra saldo a favor para operar envios.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('recharges
s.store') }}" class="recharges
-form">
                    @csrf

                    <label>
                        <span>Monto</span>
                        <div class="money-input">
                            <i class="fa-solid fa-dollar-sign"></i>
                            <input
                                type="number"
                                name="amount"
                                value="{{ old('amount') }}"
                                min="1"
                                max="999999.99"
                                step="0.01"
                                required
                                autofocus
                            >
                        </div>
                        @error('amount')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>

                    <label>
                        <span>Metodo</span>
                        <select name="method" required>
                            @foreach ($methods as $value => $label)
                                <option value="{{ $value }}" @selected(old('method', 'transfer') === $value)>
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
                        <span>Notas</span>
                        <textarea name="notes" rows="4" maxlength="500">{{ old('notes') }}</textarea>
                        @error('notes')
                            <small>{{ $message }}</small>
                        @enderror
                    </label>

                    <button type="submit" class="primary-action">
                        <i class="fa-solid fa-plus"></i>
                        Registrar recarga
                    </button>
                </form>
            </section>

            <section class="panel history-panel">
                <div class="panel-header">
                    <div>
                        <h2>Historial</h2>
                        <p>Ultimas recargas registradas.</p>
                    </div>
                </div>

                <div class="history-list">
                    @forelse ($recharges
s as $recharges
)
                        <article class="history-row">
                            <div class="history-icon">
                                <i class="fa-solid fa-coins"></i>
                            </div>

                            <div class="history-main">
                                <strong>${{ number_format((float) $recharges
->amount, 2) }} {{ $recharges
->currency }}</strong>
                                <span>{{ $methods[$recharges
->method] ?? ucfirst((string) $recharges
->method) }}</span>
                                @if ($recharges
->reference)
                                    <small>Ref. {{ $recharges
->reference }}</small>
                                @endif
                            </div>

                            <div class="history-meta">
                                <span>{{ $recharges
->created_at->format('d/m/Y') }}</span>
                                <small>{{ $recharges
->created_at->format('H:i') }}</small>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state">
                            <i class="fa-regular fa-folder-open"></i>
                            <strong>Sin recargas</strong>
                            <span>Aqui apareceran los abonos registrados.</span>
                        </div>
                    @endforelse
                </div>

                {{ $recharges
s->links() }}
            </section>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .recharges
s-page {
            display: grid;
            gap: 18px;
        }

        .page-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
        }

        .eyebrow {
            color: var(--waikawa-gray);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .page-heading h1 {
            margin: 4px 0 0;
            color: var(--blue-zodiac);
            font-size: 30px;
            line-height: 1.1;
        }

        .balance-box {
            min-width: 260px;
            background: var(--blue-zodiac);
            color: white;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 8px;
            padding: 16px 18px;
            text-align: right;
        }

        .balance-box span {
            display: block;
            color: var(--casper);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .balance-box strong {
            display: block;
            margin-top: 6px;
            font-size: 24px;
        }

        .alert {
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 8px;
            padding: 12px 14px;
            font-weight: 700;
        }

        .alert.success {
            background: #eff8e6;
            color: #42651f;
            border: 1px solid #cfe6b5;
        }

        .alert.error {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
        }

        .recharges
s-grid {
            display: grid;
            grid-template-columns: minmax(320px, 420px) minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 18px;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }

        .panel-header h2 {
            margin: 0;
            color: var(--blue-zodiac);
            font-size: 18px;
        }

        .panel-header p {
            margin: 4px 0 0;
            color: var(--waikawa-gray);
            font-size: 13px;
        }

        .recharges
-form {
            display: grid;
            gap: 14px;
        }

        .recharges
-form label {
            display: grid;
            gap: 7px;
        }

        .recharges
-form label > span {
            color: var(--blue-zodiac);
            font-size: 13px;
            font-weight: 800;
        }

        .recharges
-form input,
        .recharges
-form select,
        .recharges
-form textarea {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font: inherit;
            padding: 11px 12px;
            outline: none;
        }

        .recharges
-form input:focus,
        .recharges
-form select:focus,
        .recharges
-form textarea:focus {
            border-color: var(--atlantis);
            box-shadow: 0 0 0 3px rgba(146, 200, 50, .16);
        }

        .recharges
-form small {
            color: #be123c;
            font-weight: 700;
        }

        .money-input {
            position: relative;
        }

        .money-input i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--waikawa-gray);
        }

        .money-input input {
            padding-left: 34px;
        }

        .primary-action {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            border: none;
            border-radius: 8px;
            background: var(--atlantis);
            color: white;
            cursor: pointer;
            font-weight: 900;
            padding: 12px 16px;
        }

        .history-list {
            display: grid;
            gap: 10px;
        }

        .history-row {
            display: grid;
            grid-template-columns: 42px minmax(0, 1fr) auto;
            align-items: center;
            gap: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px;
        }

        .history-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: #eff8e6;
            color: var(--sushi);
        }

        .history-main {
            min-width: 0;
            display: grid;
            gap: 2px;
        }

        .history-main strong {
            color: var(--blue-zodiac);
        }

        .history-main span,
        .history-main small,
        .history-meta {
            color: var(--waikawa-gray);
            font-size: 13px;
        }

        .history-meta {
            text-align: right;
            display: grid;
            gap: 2px;
        }

        .empty-state {
            min-height: 240px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: var(--waikawa-gray);
            border: 1px dashed var(--border);
            border-radius: 8px;
        }

        .empty-state i {
            font-size: 26px;
            color: var(--casper);
        }

        @media(max-width: 900px) {
            .page-heading,
            .recharges
s-grid {
                grid-template-columns: 1fr;
            }

            .page-heading {
                display: grid;
            }

            .balance-box {
                min-width: 0;
                text-align: left;
            }
        }
    </style>
@endpush
