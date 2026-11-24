<style>
    /* Policy & Advisory — screen styles. Theme tokens follow the app's html.dark hook. */
    .pa-scope {
        --pa-navy: #1f3864;
        --pa-navy-text: #ffffff;
        --pa-red: #c00000;
        --pa-paper: #ffffff;
        --pa-surface: #ffffff;
        --pa-page: #f8fafc;
        --pa-border: #8c8c8c;
        --pa-soft-border: #e2e8f0;
        --pa-label: #f2f2f2;
        --pa-text: #1a1a1a;
        --pa-muted: #595959;
        --pa-ok-bg: #dcfce7; --pa-ok-fg: #166534;
        --pa-warn-bg: #ffedd5; --pa-warn-fg: #9a3412;
        --pa-info-bg: #dbeafe; --pa-info-fg: #1e40af;
        --pa-gray-bg: #e4e6f2; --pa-gray-fg: #4a5568;
        --pa-manual-bg: #f3e8ff; --pa-manual-fg: #6b21a8;
        color: var(--pa-text);
    }
    html.dark .pa-scope {
        --pa-navy: #2b4c80;
        --pa-red: #ff7b7b;
        --pa-paper: #1e293b;
        --pa-surface: #1e293b;
        --pa-page: #0f172a;
        --pa-border: #475569;
        --pa-soft-border: #334155;
        --pa-label: #273449;
        --pa-text: #e2e8f0;
        --pa-muted: #94a3b8;
        --pa-ok-bg: #14532d; --pa-ok-fg: #bbf7d0;
        --pa-warn-bg: #7c2d12; --pa-warn-fg: #fed7aa;
        --pa-info-bg: #1e3a8a; --pa-info-fg: #bfdbfe;
        --pa-gray-bg: #334155; --pa-gray-fg: #cbd5e1;
        --pa-manual-bg: #581c87; --pa-manual-fg: #e9d5ff;
    }

    .pa-card {
        background: var(--pa-surface); border: 1px solid var(--pa-soft-border);
        border-radius: 12px; padding: 20px; margin-bottom: 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .pa-stat { display: flex; flex-direction: column; gap: 4px; height: 100%; }
    .pa-stat .pa-stat-value { font-size: 26px; font-weight: 700; line-height: 1.1; }
    .pa-stat .pa-stat-label { font-size: 13px; color: var(--pa-muted); }

    .pa-badge {
        display: inline-block; padding: 3px 10px; border-radius: 6px;
        font-size: 12px; font-weight: 600; white-space: nowrap;
    }
    .pa-badge.ok      { background: var(--pa-ok-bg);     color: var(--pa-ok-fg); }
    .pa-badge.pending { background: var(--pa-warn-bg);   color: var(--pa-warn-fg); }
    .pa-badge.info    { background: var(--pa-info-bg);   color: var(--pa-info-fg); }
    .pa-badge.muted   { background: var(--pa-gray-bg);   color: var(--pa-gray-fg); }
    .pa-badge.manual  { background: var(--pa-manual-bg); color: var(--pa-manual-fg); }

    .pa-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        min-height: 40px; padding: 0 16px; border-radius: 8px; cursor: pointer;
        font-size: 14px; font-weight: 600; text-decoration: none; white-space: nowrap;
        border: 1px solid var(--pa-soft-border); background: var(--pa-surface); color: var(--pa-info-fg);
    }
    .pa-btn:hover { opacity: .9; color: var(--pa-info-fg); }
    .pa-btn.primary, .pa-btn.primary:hover { background: #15803d; border-color: #15803d; color: #fff; }
    .pa-btn.navy, .pa-btn.navy:hover { background: var(--pa-navy); border-color: var(--pa-navy); color: #fff; }
    .pa-btn.danger, .pa-btn.danger:hover { color: #b42318; }
    html.dark .pa-btn.danger { color: #fca5a5; }
    .pa-scope button.action-btn { padding: 0; font: inherit; font-size: 12px; }
    .pa-scope .action-group form { margin: 0; }
    .pa-btn.sm { min-height: 34px; padding: 0 10px; font-size: 13px; }
    .pa-btn[disabled] { opacity: .5; cursor: not-allowed; }

    .pa-progress { height: 8px; border-radius: 99px; background: var(--pa-gray-bg); overflow: hidden; min-width: 90px; }
    .pa-progress > span { display: block; height: 100%; background: #15803d; }

    .pa-scope .table { color: var(--pa-text); }
    .pa-scope .table > :not(caption) > * > * { background-color: transparent; color: var(--pa-text); border-color: var(--pa-soft-border); }
    .pa-scope .table thead th { background: var(--pa-page); font-weight: 600; font-size: 13px; }
    .pa-scope .form-control, .pa-scope .form-select {
        background-color: var(--pa-surface); color: var(--pa-text); border-color: var(--pa-soft-border);
    }
    .pa-scope .form-label { font-weight: 600; font-size: 13px; }
    .pa-scope .text-muted { color: var(--pa-muted) !important; }
    .pa-scope .dataTables_wrapper { color: var(--pa-text); }

    /* ---------- Document (mirrors the original advisory layout) ---------- */
    .pdoc {
        background: var(--pa-paper); color: var(--pa-text); max-width: 900px; margin: 0 auto;
        padding: 28px; border: 1px solid var(--pa-soft-border); border-radius: 6px;
        font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.4;
    }
    .pdoc-head {
        display: grid; grid-template-columns: 150px 1fr 150px; align-items: center;
        border: 1px solid var(--pa-border); padding: 10px 14px; margin-bottom: 18px;
    }
    .pdoc-head .pdoc-org { text-align: center; }
    .pdoc-head .pdoc-org h3 { font-size: 20px; font-weight: 700; margin: 0; letter-spacing: .3px; }
    .pdoc-head .pdoc-org .pdoc-dept { font-size: 13px; margin-top: 2px; }
    .pdoc-head .pdoc-org .pdoc-ver { font-size: 11.5px; color: var(--pa-muted); margin-top: 10px; white-space: pre; }
    .pdoc-head .pdoc-copy { text-align: right; align-self: end; color: var(--pa-text); letter-spacing: .4px; font-weight: 700; font-size: 12px; }

    .pdoc-box { border: 1px solid var(--pa-border); margin-bottom: 18px; }
    /* Printer-friendly: light gray headers only, black text, thin rules. */
    .pdoc-bar {
        background: var(--pa-label); color: var(--pa-text); font-weight: 700; letter-spacing: .3px;
        padding: 4px 8px; font-size: 13.5px; text-transform: uppercase; border-bottom: 1px solid var(--pa-border);
    }
    .pdoc-box > table { border-style: hidden; }
    .pdoc-intro { padding: 4px 8px; }
    .pdoc-intro p:last-child { margin-bottom: 0; }

    .pdoc table { width: 100% !important; max-width: 100%; border-collapse: collapse; table-layout: fixed; }
    .pdoc table td, .pdoc table th {
        border: 1px solid var(--pa-border); padding: 4px 8px; vertical-align: middle;
        white-space: normal !important; overflow-wrap: anywhere; word-break: normal;
    }
    .pdoc .pdoc-details td:nth-child(odd) { width: 18%; }
    .pdoc .pdoc-rules th { background: var(--pa-label); font-weight: 700; text-align: left; }
    .pdoc .pdoc-rules th:first-child, .pdoc .pdoc-rules td:first-child { width: 56px; text-align: center; }
    .pdoc .pdoc-rules p { margin: 0; }
    .pdoc .pdoc-label { background: transparent; font-weight: 700; width: 18%; white-space: nowrap; }
    .pdoc .pdoc-ack-text { font-weight: 700; padding: 6px 8px; border-bottom: 1px solid var(--pa-border); }
    .pdoc .pdoc-note { font-style: italic; font-size: 11.5px; margin-top: -8px; }

    .pdoc-accept {
        display: flex; gap: 12px; align-items: flex-start; padding: 12px 8px; cursor: pointer;
    }
    .pdoc-accept input { width: 22px; height: 22px; margin-top: 1px; flex: 0 0 auto; cursor: pointer; }

    @media (max-width: 640px) {
        .pdoc { padding: 12px; font-size: 13px; }
        .pdoc-head { grid-template-columns: 1fr; text-align: center; gap: 6px; }
        .pdoc-head .pdoc-copy { text-align: center; }
        .pdoc-head .pdoc-org .pdoc-ver { white-space: normal; }
        .pdoc .pdoc-details td { display: block; width: 100% !important; border-top: 0; }
        .pdoc .pdoc-details tr:first-child td:first-child { border-top: 1px solid var(--pa-border); }
        .pdoc .pdoc-label { white-space: normal; }
    }

    /* ---------- 3-dot menu, PDF/print modal ---------- */
    .action-btn-more { --ab-bg: #f1f5f9; --ab-fg: #475569; --ab-hover: #cbd5e1; }
    html.dark .action-btn-more { --ab-bg: rgba(71, 85, 105, .5); --ab-fg: #cbd5e1; --ab-hover: rgba(71, 85, 105, .8); }

    .pa-menu {
        position: fixed; z-index: 1080; min-width: 190px; padding: 6px;
        background: var(--pa-surface); border: 1px solid var(--pa-soft-border); border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0,0,0,.18);
    }
    .pa-menu[hidden] { display: none; }
    .pa-menu button {
        display: flex; align-items: center; gap: 10px; width: 100%; min-height: 42px; padding: 0 12px;
        border: 0; border-radius: 8px; background: transparent; color: var(--pa-text);
        font-size: 14px; font-weight: 600; text-align: left; cursor: pointer;
    }
    .pa-menu button i { width: 18px; text-align: center; color: var(--pa-muted); }
    .pa-menu button:hover, .pa-menu button:focus-visible { background: var(--pa-page); outline: none; }

    .pa-scope .pa-modal { background: var(--pa-surface); color: var(--pa-text); border: 1px solid var(--pa-soft-border); border-radius: 12px; }
    .pa-scope .pa-modal .modal-header, .pa-scope .pa-modal .modal-footer { border-color: var(--pa-soft-border); }
    html.dark .pa-scope .pa-modal .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }

    .pa-choice {
        display: flex; align-items: flex-start; gap: 12px; margin: 0 0 10px; padding: 12px 14px; min-height: 56px;
        border: 1px solid var(--pa-soft-border); border-radius: 10px; cursor: pointer;
    }
    .pa-choice:hover { border-color: var(--pa-border); }
    .pa-choice.is-selected { border-color: #1e40af; box-shadow: 0 0 0 1px #1e40af inset; }
    html.dark .pa-choice.is-selected { border-color: #93c5fd; box-shadow: 0 0 0 1px #93c5fd inset; }
    .pa-choice > input { width: 18px; height: 18px; margin-top: 2px; flex: 0 0 auto; }
    .pa-choice-text { flex: 1; min-width: 0; }
    .pa-choice-text strong { display: block; font-size: 14px; }
    .pa-choice-text small { display: block; color: var(--pa-muted); font-size: 12.5px; line-height: 1.4; }

    .pa-results {
        display: block; margin-top: 6px; max-height: 230px; overflow-y: auto;
        border: 1px solid var(--pa-soft-border); border-radius: 8px; background: var(--pa-surface);
    }
    .pa-results[hidden], .pa-chosen[hidden], #paEmpPicker[hidden] { display: none; }
    .pa-result { display: block; width: 100%; padding: 8px 12px; border: 0; border-bottom: 1px solid var(--pa-soft-border); background: transparent; color: var(--pa-text); text-align: left; cursor: pointer; }
    .pa-result:last-child { border-bottom: 0; }
    .pa-result:hover, .pa-result:focus-visible { background: var(--pa-page); outline: none; }
    .pa-result-sub { display: block; color: var(--pa-muted); font-size: 12px; }
    .pa-result-empty { display: block; padding: 10px 12px; color: var(--pa-muted); font-size: 13px; }
    .pa-chosen {
        display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 8px 12px;
        border: 1px solid var(--pa-soft-border); border-radius: 8px; background: var(--pa-page); font-weight: 600; font-size: 14px;
    }
    .pa-chosen button { border: 0; background: transparent; color: var(--pa-muted); font-size: 22px; line-height: 1; min-width: 32px; min-height: 32px; cursor: pointer; }
</style>
