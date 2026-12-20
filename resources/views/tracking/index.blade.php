@extends('layouts.app')

@section('content')

    <div class="tracking-page">

        <span class="section-kicker">// TRACKING</span>
        <h1 class="page-title">Rastreo de envío</h1>
        <p class="subtitle">Ingresa el número de guía para ver el estado de tu envío.</p>

        <form id="trackingForm" class="search-box" method="POST" action="{{ route('tracking.search') }}">
            @csrf
            <input type="text" id="trackingInput" name="tracking_number"
                   placeholder="Ej. SNV1A2B3C4D5"
                   value="{{ request('q') }}" required autocomplete="off">
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Rastrear</button>
        </form>

        <div id="trackingResult"></div>

    </div>

@endsection

@push('styles')
    <style>
        .tracking-page { max-width: 900px; }
        .page-title { font-size: 34px; font-weight: 900; color: #111827; margin: 6px 0 8px; }
        .section-kicker { color: #7c3aed; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; }
        .subtitle { color: #64748b; margin-bottom: 22px; }
        .search-box { display: flex; gap: 10px; background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 12px; box-shadow: 0 6px 18px rgba(15,23,42,.05); }
        .search-box input { flex: 1; height: 50px; border: 1px solid #e2e8f0; border-radius: 12px; padding: 0 16px; font-size: 16px; }
        .search-box button { background: #1e3a8a; color: #fff; border: none; border-radius: 12px; padding: 0 22px; font-weight: 700; cursor: pointer; }
        .result-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 24px; margin-top: 20px; box-shadow: 0 8px 24px rgba(15,23,42,.06); }
        .result-card h2 { margin: 0 0 4px; color: #111827; }
        .result-card .muted { color: #64748b; font-size: 14px; }
        .status-badge { display:inline-block; padding:4px 12px; border-radius:999px; background:#f5f3ff; color:#6d28d9; font-weight:700; font-size:12px; }
        .event { display: flex; gap: 12px; padding: 14px 0; border-top: 1px solid #eef2ff; }
        .event .dot { width: 12px; height: 12px; border-radius: 50%; background: #7c3aed; margin-top: 5px; flex-shrink: 0; }
        .event p { margin: 3px 0; color: #111827; }
        .event small { color: #64748b; }
        .error-box { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-top: 20px; }
        @media (max-width:600px){ .search-box{flex-direction:column;} .search-box button{height:46px;} }
    </style>
@endpush

@push('scripts')
    <script>
        (function () {
            const form = document.getElementById('trackingForm');
            const input = document.getElementById('trackingInput');
            const resultBox = document.getElementById('trackingResult');
            const token = form.querySelector('input[name="_token"]').value;

            function escapeHtml(value) {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
            }

            async function search(number) {
                resultBox.innerHTML = '<div class="result-card"><p class="muted">Buscando guía…</p></div>';

                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ tracking_number: number }),
                    });
                    const data = await res.json();

                    if (!res.ok || !data.success) {
                        resultBox.innerHTML = `<div class="error-box">${escapeHtml(data.message || 'No se encontró el envío.')}</div>`;
                        return;
                    }

                    const s = data.shipment;
                    const events = (data.events || []).map(e => `
                        <div class="event">
                            <div class="dot"></div>
                            <div>
                                <strong>${escapeHtml(e.status)}</strong>
                                <p>${escapeHtml(e.description)}</p>
                                <small>${escapeHtml(e.event_date || '')}${e.location ? ' · ' + escapeHtml(e.location) : ''}</small>
                            </div>
                        </div>`).join('');

                    resultBox.innerHTML = `
                        <div class="result-card">
                            <h2>${escapeHtml(s.tracking_number)} <span class="status-badge">${escapeHtml(s.status)}</span></h2>
                            <p class="muted">Servicio: ${escapeHtml(s.service_name || '—')}</p>
                            <p class="muted">${escapeHtml(s.sender_name || '')} (${escapeHtml(s.sender_city || '—')}) → ${escapeHtml(s.receiver_name || '')} (${escapeHtml(s.receiver_city || '—')})</p>
                            ${events || '<p class="muted">Sin eventos registrados.</p>'}
                        </div>`;
                } catch (err) {
                    resultBox.innerHTML = '<div class="error-box">Error al consultar el rastreo.</div>';
                }
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const number = input.value.trim();
                if (number) search(number);
            });

            @if (request('q'))
                search(@json(request('q')));
            @endif
        })();
    </script>
@endpush
