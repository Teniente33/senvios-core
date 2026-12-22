@once
@push('styles')
<style>
    .acct-page { max-width: 880px; margin: 0 auto; }
    .acct-page .card { padding: 28px; margin-bottom: 18px; transition: box-shadow .18s ease; }
    .acct-page .card:hover { transform: none; box-shadow: 0 4px 14px rgba(124, 58, 237, .08) !important; }

    .acct-head { display: flex; flex-wrap: wrap; align-items: flex-start; gap: 14px; padding-bottom: 18px; margin-bottom: 22px; border-bottom: 1px solid #ede9fe; }
    .acct-head-icon { width: 44px; height: 44px; border-radius: 13px; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; background: #ede9fe; color: #6d28d9; }
    .acct-head h2 { margin: 0; font-size: 19px; font-weight: 800; color: #4c1d95; line-height: 1.25; }
    .acct-head p { margin: 5px 0 0; font-size: 13.5px; color: #64748b; line-height: 1.5; }

    .acct-form { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px 20px; }
    .acct-field { display: flex; flex-direction: column; gap: 7px; min-width: 0; }
    .acct-field.full { grid-column: 1 / -1; }
    .acct-field label,
    .acct-form label { display: block; margin: 0; font-size: 12.5px; font-weight: 700; color: #4c1d95; }
    .acct-field input:not([type="checkbox"]):not([type="radio"]),
    .acct-field select,
    .acct-field textarea {
        width: 100%; height: 46px; padding: 0 14px; border-radius: 12px;
        border: 1px solid #c4b5fd; background: #fff; color: #0f172a;
        font-size: 14px; font-family: inherit;
    }
    .acct-field input:focus,
    .acct-field select:focus,
    .acct-field textarea:focus {
        outline: none; border-color: #7c3aed; box-shadow: 0 0 0 3px rgba(124, 58, 237, .15);
    }
    .acct-form-actions { grid-column: 1 / -1; display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 4px; padding-top: 18px; border-top: 1px solid #ede9fe; }
    .acct-form-actions .btn-primary,
    .acct-form-actions .btn-light { min-height: 44px; padding: 0 22px; display: inline-flex; align-items: center; justify-content: center; }

    .acct-prefs { display: flex; flex-direction: column; gap: 12px; }
    .acct-pref { display: flex; align-items: flex-start; gap: 14px; margin: 0; padding: 16px 18px; border: 1px solid #ede9fe; border-radius: 14px; background: #fff; cursor: pointer; }
    .acct-pref:hover { border-color: #c4b5fd; }
    .acct-pref input[type="checkbox"] { width: 20px; height: 20px; margin: 2px 0 0; flex-shrink: 0; accent-color: #7c3aed; }
    .acct-pref strong { display: block; font-size: 14px; font-weight: 700; color: #1e1b4b; }
    .acct-pref small { display: block; margin-top: 3px; font-size: 12.5px; line-height: 1.5; color: #64748b; }
    .acct-note { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin: 18px 0 0; padding: 12px 16px; border-radius: 12px; background: #f5f3ff; border: 1px solid #ede9fe; font-size: 13px; color: #475569; }
    .acct-note strong { color: #1e1b4b; }
    .acct-note a { font-weight: 700; color: #6d28d9; text-decoration: none; }

    .acct-page .sp-field { margin-bottom: 18px; margin-top: 6px; }

    @media (max-width: 640px) {
        .acct-page .card { padding: 20px 16px; }
        .acct-head { gap: 12px; padding-bottom: 14px; margin-bottom: 18px; }
        .acct-head h2 { font-size: 17px; }
        .acct-head .btn-light { width: 100%; min-height: 44px; margin-top: 4px; }
        .acct-form { grid-template-columns: 1fr; gap: 14px; }
        .acct-form-actions { flex-direction: column-reverse; align-items: stretch; }
        .acct-form-actions .btn-primary,
        .acct-form-actions .btn-light { width: 100%; }
    }
</style>
@endpush
@endonce
