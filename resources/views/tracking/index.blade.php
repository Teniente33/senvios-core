@extends('layouts.app')

@section('content')

    <div class="tracking-page">

        <div class="page-head">
            <div>
                <h1 class="ph-title">Rastreo de envío</h1>
                <p class="ph-sub">Ingresa el número de guía para ver el estado y el historial de tu envío.</p>
            </div>
        </div>

        <form id="trackingForm" class="search-box" method="POST" action="{{ route('tracking.search') }}">
            @csrf
            <input type="text" id="trackingInput" name="tracking_number"
                   placeholder="Ej. SNV1A2B3C4D5"
                   value="{{ request('q') }}" required autocomplete="off" autocapitalize="characters">
            <button type="submit" id="trackBtn"><i class="fa-solid fa-magnifying-glass"></i> Rastrear</button>
            <button type="button" id="clearBtn" class="btn-clear"><i class="fa-solid fa-xmark"></i> Limpiar</button>
        </form>

        <div id="loadingBox" class="loading-box" hidden>
            <i class="fa-solid fa-spinner fa-spin"></i> Consultando rastreo…
        </div>

        <div id="trackingResult"></div>

    </div>

@endsection

@push('styles')
    <style>
        .tracking-page { max-width: 1280px; }
        .search-box { display: flex; gap: 10px; background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 16px; box-shadow: 0 2px 6px rgba(15,23,42,.05), 0 10px 26px rgba(15,23,42,.06); flex-wrap: wrap; }
        .search-box input { flex: 1; min-width: 200px; height: 48px; border: 1px solid #e2e8f0; border-radius: 12px; padding: 0 16px; font-size: 16px; }
        .search-box button { background: var(--gradient); color: #fff; border: none; border-radius: 12px; padding: 0 20px; font-weight: 700; cursor: pointer; height: 48px; box-shadow: 0 4px 14px rgba(124, 58, 237, .28); transition: filter .15s ease, transform .1s ease; }
        .search-box button:hover { filter: brightness(.94); transform: translateY(-1px); }
        .btn-clear { background: #f1f0ff; color: #6d28d9; border: 1px solid #ddd6fe; box-shadow: none; }
        .loading-box { margin-top: 16px; color: #2563eb; font-weight: 600; }
        .result-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 24px; margin-top: 20px; box-shadow: 0 8px 24px rgba(15,23,42,.06); }
        .summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin: 16px 0; }
        .summary-item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; }
        .summary-item .label { font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: .5px; }
        .summary-item .value { font-size: 15px; font-weight: 700; color: #1e293b; margin-top: 4px; }
        .status-badge { display: inline-block; padding: 6px 14px; border-radius: 999px; font-weight: 800; font-size: 13px; }
        .status-badge.created, .status-badge.pending { background: #fff7ed; color: #ea580c; }
        .status-badge.pickup_scheduled, .status-badge.picked_up { background: #f5f3ff; color: #7c3aed; }
        .status-badge.in_transit { background: #eff6ff; color: #2563eb; }
        .status-badge.out_for_delivery { background: #ecfeff; color: #0891b2; }
        .status-badge.delivered { background: #ecfdf5; color: #059669; }
        .status-badge.exception, .status-badge.delivery_failed { background: #fff1f2; color: #e11d48; }
        .status-badge.returned, .status-badge.cancelled { background: #f1f5f9; color: #475569; }
        .status-badge.unknown { background: #f1f5f9; color: #64748b; }
        .progress-wrap { margin: 20px 0; }
        .progress-steps { display: flex; justify-content: space-between; gap: 8px; position: relative; }
        .progress-steps::before { content: ''; position: absolute; top: 18px; left: 0; right: 0; height: 4px; background: #e2e8f0; z-index: 0; }
        .step { position: relative; z-index: 1; text-align: center; flex: 1; }
        .step .dot { width: 36px; height: 36px; border-radius: 50%; background: #e2e8f0; color: #94a3b8; display: flex; align-items: center; justify-content: center; margin: 0 auto 6px; font-size: 14px; border: 3px solid #fff; }
        .step.done .dot { background: #059669; color: #fff; }
        .step.current .dot { background: #2563eb; color: #fff; box-shadow: 0 0 0 4px rgba(37,99,235,.15); }
        .step .label { font-size: 11px; color: #64748b; font-weight: 600; }
        .step.current .label { color: #2563eb; }
        .step.done .label { color: #059669; }
        .actions-row { display: flex; gap: 10px; flex-wrap: wrap; margin: 16px 0; }
        .btn-act { background: #f1f5f9; color: #1e293b; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 14px; font-weight: 700; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn-act.primary { background: var(--gradient); color: #fff; border-color: transparent; box-shadow: 0 4px 12px rgba(124, 58, 237, .25); }
        .timeline-group { margin-top: 18px; }
        .timeline-group h4 { margin: 12px 0 6px; color: #2563eb; font-size: 14px; }
        .event { display: flex; gap: 12px; padding: 12px 0; border-top: 1px solid #eef2ff; }
        .event:first-child { border-top: none; }
        .event .dot { width: 12px; height: 12px; border-radius: 50%; background: #7c3aed; margin-top: 6px; flex-shrink: 0; }
        .event.latest .dot { background: #059669; box-shadow: 0 0 0 4px rgba(5,150,105,.15); }
        .event p { margin: 3px 0; color: #1e293b; }
        .event small { color: #64748b; }
        .event .meta { color: #94a3b8; font-size: 12px; }
        .error-box { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-top: 20px; }
        .warn-box { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; border-radius: 14px; padding: 12px 16px; margin-top: 12px; }
        @media (max-width:600px){ .search-box{flex-direction:column;} .search-box button{height:46px;} .progress-steps{flex-wrap:wrap;} }
    </style>
@endpush

@push('scripts')
    <script>
        (function () {
            const form = document.getElementById('trackingForm');
            const input = document.getElementById('trackingInput');
            const resultBox = document.getElementById('trackingResult');
            const loadingBox = document.getElementById('loadingBox');
            const trackBtn = document.getElementById('trackBtn');
            const clearBtn = document.getElementById('clearBtn');
            const token = form.querySelector('input[name="_token"]').value;

            const stages = ['Guía generada', 'Recolección', 'En tránsito', 'En reparto', 'Entregado'];
            const stageIndex = { created:0, pickup_scheduled:1, picked_up:1, in_transit:2, out_for_delivery:3, delivered:4 };

            function escapeHtml(value) {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
            }

            function formatDate(iso) {
                if (!iso) return '—';
                const d = new Date(iso);
                return d.toLocaleString('es-MX', { day:'2-digit', month:'2-digit', year:'numeric', hour:'2-digit', minute:'2-digit' });
            }

            function renderProgress(norm) {
                const cur = stageIndex[norm] ?? -1;
                const alt = ['exception','delivery_failed','returned','cancelled'].includes(norm);
                let html = '<div class="progress-wrap"><div class="progress-steps">';
                stages.forEach((label, i) => {
                    let cls = '';
                    if (alt) cls = '';
                    else if (i < cur) cls = 'done';
                    else if (i === cur) cls = 'current';
                    html += `<div class="step ${cls}"><div class="dot"><i class="fa-solid ${i < cur ? 'fa-check' : (i===cur ? 'fa-circle' : 'fa-circle')}"></i></div><div class="label">${label}</div></div>`;
                });
                html += '</div></div>';
                if (alt) html += `<div class="warn-box">Estado alternativo: ${escapeHtml(norm.replace('_',' '))}.</div>`;
                return html;
            }

            async function search(number) {
                loadingBox.hidden = true;
                if (window.SenviosUI) window.SenviosUI.skeleton(resultBox, 'tracking', 1); else resultBox.innerHTML = '';
                try {
                    const res = await (window.senviosFetch || fetch)(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ tracking_number: number }),
                    });
                    const data = await res.json();

                    if (!data.success) {
                        if (window.SenviosUI) window.SenviosUI.clearSkeleton(resultBox);
                        resultBox.innerHTML = `<div class="error-box">${escapeHtml(data.message || 'No se encontró el envío.')}</div>`;
                        return;
                    }
                    if (window.SenviosUI) window.SenviosUI.clearSkeleton(resultBox);

                    const s = data.shipment;
                    const events = data.events || [];
                    const norm = s.normalized_status || 'unknown';

                    // group events by date
                    const groups = {};
                    events.forEach((e, idx) => {
                        const d = e.event_date ? new Date(e.event_date).toLocaleDateString('es-MX') : 'Sin fecha';
                        if (!groups[d]) groups[d] = [];
                        groups[d].push({ ...e, _first: idx === 0 });
                    });

                    let timelineHtml = '';
                    if (events.length === 0) {
                        if (norm === 'delivered') {
                            timelineHtml = '<div class="warn-box">El envío figura como entregado, pero no hay eventos registrados. Historial no disponible.</div>';
                        } else {
                            timelineHtml = '<p class="muted">Sin eventos registrados.</p>';
                        }
                    } else {
                        Object.keys(groups).forEach(date => {
                            timelineHtml += `<div class="timeline-group"><h4>${escapeHtml(date)}</h4>`;
                            groups[date].forEach(e => {
                                const loc = [e.city || e.location, e.province, e.country].filter(Boolean).join(', ');
                                const desc = e.description || e.original_description || '';
                                timelineHtml += `
                                    <div class="event ${e._first ? 'latest' : ''}">
                                        <div class="dot"></div>
                                        <div>
                                            <strong>${escapeHtml(e.status_label || e.normalized_status || e.status)}</strong>
                                            <p>${escapeHtml(desc)}</p>
                                            <small>${escapeHtml(formatDate(e.event_date))}${loc ? ' · ' + escapeHtml(loc) : ''}</small>
                                            ${e.logistics_center ? `<div class="meta">Centro: ${escapeHtml(e.logistics_center)}</div>` : ''}
                                            ${e.source ? `<div class="meta">Fuente: ${escapeHtml(e.source)}</div>` : ''}
                                        </div>
                                    </div>`;
                            });
                            timelineHtml += '</div>';
                        });
                    }

                    const summaryHtml = `
                        <div class="result-card">
                            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
                                <div>
                                    <h2 style="margin:0;">${escapeHtml(s.tracking_number)}</h2>
                                    <p class="muted" style="margin:4px 0 0;">${escapeHtml(s.service_name || '—')}</p>
                                </div>
                                <span class="status-badge ${norm}">${escapeHtml(s.status_label || norm)}</span>
                            </div>
                            ${renderProgress(norm)}
                            <div class="summary-grid">
                                <div class="summary-item"><div class="label">Origen</div><div class="value">${escapeHtml(s.sender_city || '—')}${s.sender_state ? ', ' + escapeHtml(s.sender_state) : ''}</div></div>
                                <div class="summary-item"><div class="label">Destino</div><div class="value">${escapeHtml(s.receiver_city || '—')}${s.receiver_state ? ', ' + escapeHtml(s.receiver_state) : ''}</div></div>
                                <div class="summary-item"><div class="label">Creado</div><div class="value">${escapeHtml(formatDate(s.created_at))}</div></div>
                                <div class="summary-item"><div class="label">Última sync</div><div class="value">${escapeHtml(formatDate(s.last_synced_at))}</div></div>
                            </div>
                            <div class="actions-row">
                                <button class="btn-act" onclick="navigator.clipboard.writeText('${escapeHtml(s.tracking_number)}')"><i class="fa-solid fa-copy"></i> Copiar guía</button>
                                <button class="btn-act" onclick="if(navigator.share) navigator.share({title:'Rastreo', text:'${escapeHtml(s.tracking_number)}'})"><i class="fa-solid fa-share-nodes"></i> Compartir</button>
                                <button class="btn-act primary" onclick="search('${escapeHtml(s.tracking_number)}')"><i class="fa-solid fa-rotate"></i> Actualizar rastreo</button>
                            </div>
                            <h3 style="margin-top:18px; color:#2563eb;">Historial de eventos</h3>
                            ${timelineHtml}
                        </div>`;
                    resultBox.innerHTML = summaryHtml;
                } catch (err) {
                    loadingBox.hidden = true;
                    if (window.SenviosUI) window.SenviosUI.clearSkeleton(resultBox);
                    resultBox.innerHTML = `<div class="error-box">${escapeHtml((err && err.message) ? err.message : 'Error al consultar el rastreo.')}</div>`;
                }
            }

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const number = input.value.trim();
                if (number) search(number);
            });

            clearBtn.addEventListener('click', function () {
                input.value = '';
                resultBox.innerHTML = '';
            });

            @if (request('q'))
                search(@json(request('q')));
            @endif
        })();
    </script>
@endpush