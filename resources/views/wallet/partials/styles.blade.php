@push('styles')
    <style>
        .wallet-page { max-width: 1200px; }
        .wallet-hero { display: flex; justify-content: space-between; align-items: center; gap: 24px; flex-wrap: wrap; background: transparent; color: inherit; border-radius: 0; padding: 8px 0 18px; margin-bottom: 12px; box-shadow: none; border-bottom: 1px solid #e2e8f0; }
        .wallet-hero-text .section-kicker { color: #7c3aed; }
        .wallet-hero .page-title { font-size: 34px; font-weight: 900; color: #111827; transition: transform .18s ease; display: inline-block; }
        .wallet-hero .page-title:hover { transform: translateY(-3px); }
        .wallet-hero-text { flex: 1; min-width: 240px; }
        .wallet-hero-text .section-kicker { color: #7c3aed; }
        .wallet-hero-text .muted { color: #64748b; }
        .wallet-hero-balance { display: flex; flex-direction: column; align-items: flex-end; gap: 10px; }
        .hero-label { font-size: 12px; text-transform: uppercase; letter-spacing: 1.5px; color: #93c5fd; font-weight: 700; }
        .hero-amount { font-size: 34px; font-weight: 900; color: #fff; }
        .hero-amount small { font-size: 13px; font-weight: 600; color: #93c5fd; }
        .hero-btn { background: #fff; color: #1e3a8a; }
        .hero-btn:hover { background: #eff6ff; }
        .wallet-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 10px; padding: 6px; background: #f1f5f9; border-radius: 14px; }
        .wallet-tab { padding: 9px 16px; border-radius: 10px; font-size: 13px; font-weight: 700; color: #475569; text-decoration: none; transition: background .15s, color .15s; }
        .wallet-tab:hover { background: #fff; color: #1e3a8a; }
        .wallet-tab.active { background: #fff; color: #1e3a8a; box-shadow: 0 2px 6px rgba(30, 58, 138, .12); }
        button.wallet-tab { border: none; background: transparent; cursor: pointer; font-family: inherit; font-size: 13px; }
        button.wallet-tab.active { background: #fff; }
        .wallet-kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 18px; }
        .wallet-kpi { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px 18px; box-shadow: 0 6px 18px rgba(15,23,42,.04); }
        .wallet-kpi span { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; font-weight: 700; margin-bottom: 6px; }
        .wallet-kpi strong { font-size: 22px; font-weight: 800; color: #1e1b4b; }
        .wallet-kpi strong small { font-size: 11px; color: #64748b; }
        .wallet-table tr[data-kind].is-hidden { display: none; }
        .cards-grid-single { grid-template-columns: 1fr; max-width: 480px; }
        .head-row { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 18px; gap: 12px; flex-wrap: wrap; }
        .section-kicker { color: #7c3aed; font-size: 12px; letter-spacing: 4px; text-transform: uppercase; }
        .page-title { font-size: 42px; font-weight: 900; color: #1e1b4b; margin: 6px 0 0; }
        .flash-ok { background: #f5f3ff; border: 1px solid #ddd6fe; color: #2f6b12; border-radius: 14px; padding: 12px 18px; margin-bottom: 18px; font-weight: 600; }
        .alert-error { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 14px; padding: 14px 18px; margin-bottom: 18px; }
        .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
        .btn-light { background: #fff; border: 1px solid #e2e8f0; color: #1e1b4b; padding: 10px 16px; border-radius: 12px; font-weight: 700; cursor: pointer; font: inherit; font-weight: 700; }
        .cards-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 22px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px; box-shadow: 0 6px 18px rgba(15,23,42,.05); transition: box-shadow .18s ease, transform .18s ease; }
        .card:hover { box-shadow: 0 14px 34px rgba(15,23,42,.10); transform: translateY(-4px) scale(1.02); }
        .card label { display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin: 12px 0 6px; }
        .card label:first-child { margin-top: 0; }
        .card input:not([type="checkbox"]):not([type="radio"]), .card select, .card textarea {
            width: 100%; height: 40px; border-radius: 10px; border: 1px solid #dfe3ee;
            padding: 0 12px; background: #fff; color: #0f172a; font-size: 13.5px; font-family: inherit;
        }
        .card textarea { height: auto; padding: 10px 12px; }
        .card input::placeholder { color: #94a3b8; }
        .card h3 { margin: 0 0 10px; color: #1e1b4b; }
        .balance-card { background: linear-gradient(135deg, #0f1f4b, #1d4ed8); color: #fff; border: none; }
        .balance-card h3 { color: #cbd5f5; }
        .big { font-size: 26px; font-weight: 800; color: #1e1b4b; margin: 4px 0; }
        .balance { color: #fff; font-size: 40px; }
        .balance small { font-size: 14px; font-weight: 600; color: #cbd5f5; }
        .balance-card .muted { color: #cbd5f5; }
        .muted { color: #64748b; font-size: 14px; margin: 4px 0; }
        .pad { padding: 18px; }
        .section-title { font-size: 17px; color: #1e1b4b; margin: 16px 0 10px; }
        .btn-primary { display: inline-block; background: #1e1b4b; color: #fff; border: none; padding: 12px 20px; border-radius: 12px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 10px; overflow-x: auto; }
        .wallet-table { width: 100%; border-collapse: collapse; }
        .wallet-table th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; padding: 12px; }
        .wallet-table td { padding: 12px; border-top: 1px solid #eef2ff; font-size: 14px; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
        .amount-in { color: #059669; font-weight: 700; }
        .amount-out { color: #b91c1c; font-weight: 700; }
        .pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #f5f3ff; color: #6d28d9; }
        .pill.credit, .pill.paid { background: #ecfdf5; color: #059669; }
        .pill.debit, .pill.cancelled, .pill.failed { background: #fff1f2; color: #9f1239; }
        .pill.pending { background: #eff6ff; color: #2563eb; }

        /* ── Ventana "Agregar créditos" (panel lateral compacto) ── */
        .credits-overlay {
            position: fixed; inset: 0; z-index: 90;
            background: rgba(15, 23, 42, .45);
            display: flex; justify-content: flex-end;
            opacity: 0; visibility: hidden; transition: opacity .18s ease, visibility .18s ease;
        }
        .credits-overlay.show { opacity: 1; visibility: visible; }
        .credits-drawer {
            width: min(430px, 100vw); height: 100%; background: #fff;
            box-shadow: -12px 0 40px rgba(15, 23, 42, .18);
            display: flex; flex-direction: column;
            transform: translateX(24px); transition: transform .2s ease;
        }
        .credits-overlay.show .credits-drawer { transform: translateX(0); }
        .cm-head { display: flex; align-items: center; justify-content: space-between; padding: 20px 22px 12px; }
        .cm-head h2 { margin: 0; font-size: 19px; font-weight: 800; color: #0f172a; }
        .cm-close { background: transparent; border: none; font-size: 20px; color: #64748b; cursor: pointer; padding: 6px; border-radius: 8px; }
        .cm-close:hover { background: #f1f5f9; color: #0f172a; }
        .cm-body { flex: 1; overflow-y: auto; padding: 6px 22px 26px; }
        .cm-panel { display: none; }
        .cm-panel.active { display: block; }
        .cm-lead { margin: 0 0 16px; color: #64748b; font-size: 13.5px; line-height: 1.55; }
        .cm-text { margin: 0 0 12px; color: #475569; font-size: 13.5px; line-height: 1.55; }
        .cm-title-sub { font-size: 17px; font-weight: 800; color: #0f172a; margin: 2px 0 12px; }
        .cm-hint { display: block; color: #64748b; font-size: 12px; line-height: 1.5; margin: 6px 0 0; }
        .cm-error { color: #b91c1c; font-size: 12.5px; font-weight: 600; margin-top: 10px; }
        .cm-error:empty { display: none; }
        .cm-box { background: #fff; border: 1px solid #e6e9f2; border-radius: 14px; padding: 16px; margin-bottom: 14px; }
        .cm-box label { display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin: 12px 0 6px; }
        .cm-box label:first-child { margin-top: 0; }
        .cm-box input[type="text"], .cm-box input[type="number"], .cm-box input[type="email"], .cm-box select {
            width: 100%; height: 42px; border-radius: 10px; border: 1px solid #dfe3ee;
            padding: 0 12px; background: #fff; color: #0f172a; font-size: 13.5px; font-family: inherit;
        }
        .mp-field {
            width: 100%; height: 42px; border-radius: 10px; border: 1px solid #dfe3ee;
            padding: 0 8px; background: #fff; display: flex; align-items: center; overflow: hidden;
        }
        .cm-box input::placeholder { color: #94a3b8; }
        .money-input { display: flex; align-items: center; height: 42px; border: 1px solid #dfe3ee; border-radius: 10px; padding: 0 12px; background: #fff; gap: 6px; }
        .money-input input { border: none !important; height: 100% !important; padding: 0 !important; box-shadow: none !important; background: transparent !important; }
        .money-input span { color: #64748b; font-size: 14px; }
        .money-input em { font-style: normal; color: #94a3b8; font-size: 12px; font-weight: 700; }
        .money-input i { color: #94a3b8; }
        .cm-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .summary-box { background: #f8fafc; border: 1px solid #eef0f6; border-radius: 12px; padding: 14px; margin-top: 14px; }
        .summary-title { font-weight: 800; font-size: 13px; color: #0f172a; margin-bottom: 8px; }
        .quote-line { display: flex; justify-content: space-between; gap: 10px; font-size: 12.5px; color: #475569; padding: 5px 0; }
        .quote-line b { color: #0f172a; white-space: nowrap; }
        .quote-line.total { color: #5b21b6; font-weight: 800; border-top: 1px solid #e6e9f2; margin-top: 8px; padding-top: 10px; }
        .quote-line.total b { color: #5b21b6; }
        .cm-footer { display: flex; justify-content: flex-end; margin-top: 18px; }
        .btn-back-panel { background: #fff; border: 1px solid #e2e8f0; color: #334155; border-radius: 10px; padding: 9px 14px; font-weight: 700; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; }
        .btn-back-panel:hover { background: #f8fafc; }
        .btn-purple { display: block; width: 100%; margin-top: 14px; background: #5b34ea; color: #fff; border: none; border-radius: 10px; padding: 12px 14px; font-weight: 700; font-size: 13.5px; cursor: pointer; }
        .btn-purple:hover { background: #4b28d6; }
        .btn-paypal { display: flex; align-items: center; justify-content: center; width: 100%; margin-top: 16px; height: 44px; background: #ffc439; border: none; border-radius: 22px; cursor: pointer; }
        .btn-card-dark { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; margin-top: 10px; height: 42px; background: #1f1f1f; color: #fff; border: none; border-radius: 6px; font-weight: 700; font-size: 13px; cursor: pointer; }
        .btn-mp { display: block; width: 100%; margin-top: 14px; background: #009ee3; color: #fff; border: none; border-radius: 10px; padding: 12px 14px; font-weight: 700; font-size: 13.5px; cursor: pointer; }
        .powered { text-align: center; font-size: 11px; color: #64748b; font-style: italic; margin-top: 10px; }
        .powered .paypal-logo { font-size: 14px; }
        .switch-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: 14px; }
        .switch-row strong { display: block; font-size: 13px; color: #0f172a; }
        .switch-row small { color: #64748b; font-size: 11.5px; }
        .switch { position: relative; display: inline-block; width: 40px; height: 22px; margin: 0; flex-shrink: 0; }
        .switch input { position: absolute; opacity: 0; width: 0; height: 0; }
        .switch span { position: absolute; inset: 0; background: #cbd5e1; border-radius: 999px; transition: background .15s; cursor: pointer; }
        .switch span::before { content: ""; position: absolute; width: 16px; height: 16px; left: 3px; top: 3px; background: #fff; border-radius: 50%; transition: transform .15s; box-shadow: 0 1px 2px rgba(0,0,0,.2); }
        .switch input:checked + span { background: #5b34ea; }
        .switch input:checked + span::before { transform: translateX(18px); }
        .terms-row { display: flex; align-items: center; gap: 8px; font-size: 11.5px; color: #475569; font-weight: 500; margin-top: 12px; }
        .terms-row a { color: #5b34ea; font-weight: 700; text-decoration: none; }
        .terms-row input { width: auto !important; height: auto !important; accent-color: #5b34ea; }

        .methods-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px 10px; margin-bottom: 16px; }
        .method-item { background: transparent; border: none; padding: 0; cursor: pointer; font: inherit; text-align: center; display: flex; flex-direction: column; align-items: center; gap: 7px; }
        .method-box { width: 100%; height: 74px; border: 1px solid #e2e6f0; border-radius: 10px; background: #fff; display: flex; align-items: center; justify-content: center; transition: border-color .15s ease, box-shadow .15s ease; }
        .method-item:hover .method-box { border-color: #a5b4fc; box-shadow: 0 0 0 2px rgba(79, 70, 229, .12); }
        .method-name { font-size: 12.5px; color: #334155; font-weight: 500; }
        .method-logo { display: inline-flex; align-items: center; justify-content: center; gap: 4px; font-weight: 800; letter-spacing: -.3px; white-space: nowrap; }
        .spei-logo { color: #2563eb; font-size: 20px; font-style: italic; }
        .spei-logo small { color: #f97316; font-size: 11px; font-style: normal; align-self: flex-end; margin-bottom: 3px; }
        .codi-logo { color: #0f766e; font-size: 15px; }
        .codi-logo i { font-size: 18px; }
        .paypal-logo { color: #1565c0; font-size: 17px; font-style: italic; }
        .paypal-logo span { color: #0b3d91; }
        .oxxo-logo { font-size: 12px; color: #e11d48; }
        .oxxo-logo b { background: #e11d48; color: #fff; padding: 2px 5px; border-radius: 3px; font-size: 10px; }
        .mp-logo { color: #0b5fa5; font-size: 12px; }
        .mp-logo i { color: #111827; font-size: 16px; }
        .card-logo { color: #334155; font-size: 22px; }
        .methods-extra { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 8px; }
        .extra-card { background: #fff; border: 1px solid #e6e9f2; border-radius: 12px; padding: 12px; text-align: center; }
        .extra-title { display: inline-flex; align-items: center; gap: 6px; font-weight: 700; color: #0f172a; font-size: 12.5px; }
        .extra-card .muted { margin: 6px 0 8px; font-size: 11.5px; line-height: 1.45; }
        .extra-link { background: transparent; border: none; color: #5b34ea; font-weight: 700; font-size: 11.5px; cursor: pointer; }
        .extra-link:disabled { opacity: .7; cursor: not-allowed; }

        .spei-warning { display: flex; gap: 10px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 12px 14px; margin-bottom: 12px; color: #78350f; }
        .spei-warning i { color: #b45309; font-size: 16px; margin-top: 2px; }
        .spei-warning strong { display: block; font-size: 13px; margin-bottom: 4px; }
        .spei-warning p { margin: 0; font-size: 12px; line-height: 1.5; }
        .spei-info { background: #eff6ff; border-radius: 10px; padding: 12px 14px; color: #1d4ed8; font-size: 12.5px; margin-bottom: 12px; }
        .spei-card { background: #fff; border: 1px solid #e6e9f2; border-radius: 12px; padding: 6px 14px; }
        .spei-row { display: flex; align-items: center; gap: 10px; padding: 12px 0; border-top: 1px solid #f1f5f9; }
        .spei-row:first-child { border-top: none; }
        .spei-row span { width: 92px; flex-shrink: 0; color: #64748b; font-size: 12px; }
        .spei-row strong { font-size: 13px; color: #0f172a; word-break: break-all; }
        .spei-row .mono { font-size: 12.5px; }
        .copy-icon { margin-left: auto; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; width: 30px; height: 30px; color: #475569; cursor: pointer; flex-shrink: 0; }
        .copy-icon:hover { background: #eef2ff; color: #1e1b4b; }
        .spei-row strong + .copy-icon { margin-left: auto; }
        .method-info-box { display: flex; gap: 12px; align-items: center; background: #f8f9fc; border: 1px solid #eef0f6; border-radius: 12px; padding: 12px; margin-bottom: 12px; }
        .method-info-box p { margin: 0; font-size: 12px; color: #475569; line-height: 1.5; }
        .oxxo-badge { background: #fff; border: 1px solid #e6e9f2; border-radius: 8px; padding: 12px 14px; font-size: 12px; color: #e11d48; font-weight: 800; white-space: nowrap; }
        .oxxo-badge b { background: #e11d48; color: #fff; padding: 2px 5px; border-radius: 3px; font-size: 10px; }
        .mp-badge { background: #fff; border: 1px solid #e6e9f2; border-radius: 8px; padding: 10px 12px; font-size: 11px; color: #0b5fa5; font-weight: 800; white-space: nowrap; display: inline-flex; align-items: center; gap: 4px; }
        .oxxo-result { background: #fff; border: 1px solid #e6e9f2; border-radius: 14px; padding: 16px; margin-bottom: 14px; }
        .oxxo-result-title { font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 8px; }
        .oxxo-ref { font-size: 22px; font-weight: 800; text-align: center; letter-spacing: 1px; color: #0f172a; padding: 12px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px; margin-bottom: 12px; word-break: break-all; }

        .wallet-section { margin-top: 28px; }
        .integrations-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 14px; margin-top: 14px; }
        .integration-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px; display: flex; flex-direction: column; gap: 12px; transition: transform .18s cubic-bezier(.2,.8,.2,1), box-shadow .18s ease, border-color .18s ease; box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 6px 18px rgba(15,23,42,.04); }
        .integration-card:hover { transform: translateY(-6px) scale(1.03); box-shadow: 0 18px 40px rgba(15,23,42,.12); border-color: #ddd6fe; }
        .integration-card .integration-connect { margin-top: auto; width: 100%; text-align: center; }
        .integration-head { display: flex; align-items: center; gap: 12px; }
        .integration-logo { width: 42px; height: 42px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .integration-head strong { display: block; font-size: 14px; color: #0f172a; }
        .integration-head small { color: #64748b; font-size: 11.5px; line-height: 1.4; }
        .integration-status { margin-top: -4px; }
        .integration-connect { width: 100%; }
        .reports-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 12px; margin-top: 14px; }
        .report-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; text-align: left; cursor: pointer; display: flex; flex-direction: column; gap: 6px; font: inherit; }
        .report-card i { font-size: 22px; color: #2563eb; }
        .report-card strong { font-size: 14px; color: #0f172a; }
        .report-card small { color: #64748b; font-size: 12px; }
        .report-card:hover { border-color: #bfdbfe; box-shadow: 0 4px 14px rgba(37, 99, 235, .12); }
        .avisos-list { display: flex; flex-direction: column; gap: 10px; margin-top: 14px; }
        .aviso-item { display: flex; gap: 12px; padding: 14px; border-radius: 12px; border: 1px solid #e2e8f0; background: #fff; }
        .aviso-item i { font-size: 18px; margin-top: 2px; }
        .aviso-item strong { display: block; font-size: 13.5px; color: #0f172a; margin-bottom: 4px; }
        .aviso-item p { margin: 0; font-size: 12.5px; color: #475569; line-height: 1.5; }
        .aviso-info i { color: #2563eb; }
        .aviso-warn i { color: #d97706; }
        .toast { position: fixed; bottom: 24px; right: 24px; z-index: 120; background: #1e1b4b; color: #fff; padding: 10px 16px; border-radius: 10px; opacity: 0; transition: opacity .2s; pointer-events: none; }
        .toast.show { opacity: 1; }

        .btn-excel, .btn-pdf, .btn-csv { display: inline-flex; align-items: center; gap: 6px; color: #fff; border: none; border-radius: 10px; padding: 9px 14px; font-weight: 700; font-size: 13px; text-decoration: none; cursor: pointer; transition: filter .15s ease, transform .1s ease; }
        .btn-excel { background: linear-gradient(135deg,#16a34a,#22c55e); box-shadow: 0 4px 12px rgba(22,163,74,.25); }
        .btn-pdf { background: linear-gradient(135deg,#dc2626,#f87171); box-shadow: 0 4px 12px rgba(220,38,38,.25); }
        .btn-csv { background: linear-gradient(135deg,#475569,#94a3b8); box-shadow: 0 4px 12px rgba(71,85,105,.25); }
        .btn-excel:hover, .btn-pdf:hover, .btn-csv:hover { filter: brightness(1.08); transform: translateY(-1px); }
        .report-card.active { border-color: #7c3aed; box-shadow: 0 4px 14px rgba(124,58,237,.18); }
        .report-card i { transition: transform .15s ease; }
        .report-card:hover i { transform: scale(1.12); }

        @media (max-width: 900px) { .cards-grid { grid-template-columns: 1fr; } .page-title { font-size: 32px; } }
        @media (max-width: 480px) { .cm-body { padding: 6px 16px 22px; } .cm-head { padding: 16px 16px 10px; } .methods-grid { gap: 10px 8px; } }

        /* ── Móvil: monedero sin scroll horizontal y fuente reducida ── */
        @media (max-width: 640px) {
            .wallet-page { max-width: 100%; overflow-x: hidden; }
            .page-head { flex-direction: column; align-items: flex-start; gap: 12px; }
            .wallet-hero-balance { align-items: flex-start; width: 100%; }
            .hero-amount { font-size: 24px; }
            .hero-label { font-size: 11px; }
            .wallet-kpis { grid-template-columns: repeat(2, 1fr); gap: 8px; margin-bottom: 12px; }
            .wallet-kpi { padding: 10px 12px; border-radius: 12px; }
            .wallet-kpi span { font-size: 9.5px; letter-spacing: .6px; margin-bottom: 4px; }
            .wallet-kpi strong { font-size: 15px; }
            .wallet-kpi strong small { font-size: 9px; }
            .section-title { font-size: 15px; }
            .table-card { padding: 6px; overflow-x: hidden; }
            .wallet-table { table-layout: fixed; width: 100%; font-size: 11.5px; }
            .wallet-table th, .wallet-table td { padding: 6px 4px; font-size: 11.5px; word-break: break-word; white-space: normal; }
            .wallet-table th { font-size: 9.5px; letter-spacing: .4px; }
            .cards-grid-single { max-width: 100%; }
            .card { padding: 12px; }
            .card h3 { font-size: 13px; }
            .muted { font-size: 12px; }
            .big { font-size: 20px; }
        }
    </style>
@endpush
