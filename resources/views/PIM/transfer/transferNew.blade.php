@extends('../layout/' . $layout)

@section('subhead')
    <title>New Employee Transfer</title>
    <style>
        .transfer-container { background: #f8fafc; padding: 15px; }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px; padding: 15px 20px; margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
            display: flex; flex-wrap: wrap; align-items: center;
            justify-content: space-between; gap: 12px;
        }
        .page-header h2 { color: #fff; font-weight: 600; font-size: 22px; margin: 0; }

        .card-box {
            background: #fff; border-radius: 12px; padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 15px;
        }

        .search-box {
            display: flex; align-items: center; gap: 10px;
            height: 44px; padding: 0 14px; border: 1px solid #e2e8f0; border-radius: 10px;
        }
        .search-box input { flex: 1; border: 0; outline: 0; font: inherit; font-size: 14px; }

        .emp-result {
            display: flex; align-items: center; gap: 14px;
            padding: 10px 12px; margin-top: 6px; border: 1px solid #e2e8f0;
            border-radius: 10px; cursor: pointer; transition: background .15s;
        }
        .emp-result:hover { background: #f8fafc; }

        .emp-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: #e4e3fb; color: #667eea; display: flex;
            align-items: center; justify-content: center; font-weight: 600; font-size: 14px;
        }
        body {
            overflow-x: visible !important;
        }

        .cols-layout {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: stretch; /* allows col-right to match col-left's full height */
        }

        .col-right {
            flex: 1 1 300px;
            min-width: 280px;
        }
        .col-left { flex: 999 1 600px; min-width: 0; }

        .col-right .card-box {
            position: sticky;
            top: 10px; /* leaves room below the top bar */
            z-index: 10;
            max-height: calc(100vh - 100px);
            overflow-y: auto; /* allows the summary to scroll internally if screen is short */
        }

        /* .cols-layout { display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-start; }
        .col-left { flex: 999 1 600px; min-width: 0; }
        .col-right { flex: 1 1 300px; min-width: 280px;  position: sticky; top: 80px; align-self: flex-start;} */
        /* .col-right .card-box {
            max-height: calc(100vh - 40px);
            overflow-y: auto;
        } */

        /* .detail-grid { overflow-x: auto; }
        .detail-row {
            display: grid;
            grid-template-columns: 140px minmax(0, 1fr) minmax(0, 1.2fr) 80px;
            gap: 12px;
            align-items: center;
            padding: 10px 16px;
            border-top: 1px solid #edf2f7;
        }
        .detail-row > * {
            min-width: 0 !important;
            overflow: hidden;
        }
        .detail-row.hd {
            border-top: 0; font-size: 12px; font-weight: 600;
            text-transform: uppercase; color: #718096;
        }
        .detail-row.changed { background: #fff7ed; } */
        .detail-row {
            transition: background-color 0.15s ease;
            border-top: 1px solid #edf2f7;
        }
        .detail-row.changed { 
            background-color: #fff7ed !important; 
        }
        .detail-row label { font-size: 14px; font-weight: 500; }
        .detail-row .cur { font-size: 14px; color: #718096; }

        .change-chip {
            padding: 10px; border-radius: 8px; background: #f8fafc;
            margin-bottom: 8px;
        }
        .change-chip .ck { font-size: 11px; font-weight: 600; text-transform: uppercase; color: #718096; }
        .change-chip .cf { font-size: 13px; color: #a0aec0; text-decoration: line-through; }
        .change-chip .ct { font-size: 14px; font-weight: 600; color: #1a202c; }

        .badge-status {
            padding: 3px 10px; border-radius: 6px;
            font-size: 12px; font-weight: 600; white-space: nowrap;
        }
        .badge-scheduled { background: #ffedd5; color: #9a3412; }
        .badge-applied   { background: #dbeafe; color: #1e40af; }
        .badge-cancelled { background: #e4e6f2; color: #4a5568; }

        .kv { display: flex; justify-content: space-between; gap: 8px; font-size: 13px; margin-top: 6px; }
        .kv span:first-child { color: #718096; }

        .btn-transfer {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 40px; padding: 0 16px; border: 1px solid #e2e8f0;
            border-radius: 8px; background: #fff; color: #667eea;
            font: inherit; font-size: 14px; font-weight: 600; cursor: pointer;
            text-decoration: none;
        }
        .btn-transfer:hover {
            color: #5a67d8;
        }
        .btn-transfer.primary {
            border: 0; background: #15803d; color: #fff;
            min-height: 44px; border-radius: 10px; font-size: 15px; width: 100%;
        }
        .btn-transfer.primary:disabled { opacity: .5; cursor: not-allowed; }
        .btn-transfer.plain { color: #718096; font-weight: 500; width: 100%; border-radius: 10px; }

        /* Select2 Custom Styling */
        .select2-container {
            width: 100% !important;
        }
        .select2-container--default .select2-selection--single {
            height: 42px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            background-color: #fff;
            font-size: 14px;
            position: relative;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #1e293b;
            padding-left: 12px;
            padding-right: 55px;
            line-height: normal;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            width: 100%;
        }
        .select2-container--default .select2-selection--single .select2-selection__clear {
            position: absolute !important;
            right: 28px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            float: none !important;
            margin: 0 !important;
            font-size: 16px;
            color: #94a3b8;
            cursor: pointer;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 6px;
            line-height: 1;
        }
        .select2-container--default .select2-selection--single .select2-selection__clear:hover {
            color: #ef4444;
        }
        .select2-container--default .select2-selection--single .select2-selection__clear::after {
            content: "|";
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 300;
            cursor: default;
            pointer-events: none;
            margin-left: 4px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
            right: 8px;
            position: absolute;
            top: 0;
        }
        .select2-dropdown {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            font-size: 14px;
        }

        /* Employee name becomes bright white on hover */
        .select2-container--default .select2-results__option--highlighted div:first-child {
            color: #ffffff !important;
        }
        /* Designation, department, and company become soft white on hover */
        .select2-container--default .select2-results__option--highlighted div:not(:first-child) {
            color: rgba(255, 255, 255, 0.85) !important;
        }

        /* ===== Salary distribution (card + modal) — theme tokens, follows html.dark ===== */
        .td-scope {
            --td-bg:#fff; --td-sub:#f8fafc; --td-line:#e2e8f0; --td-text:#1e293b; --td-muted:#64748b;
            --td-active:#eef2ff; --td-accent:#4f46e5; --td-ok:#15803d; --td-bad:#b91c1c; --td-warn:#9a3412;
        }
        html.dark .td-scope {
            --td-bg:#1e293b; --td-sub:#172033; --td-line:#334155; --td-text:#e2e8f0; --td-muted:#94a3b8;
            --td-active:#2e3a6b; --td-accent:#a5b4fc; --td-ok:#4ade80; --td-bad:#fca5a5; --td-warn:#fdba74;
        }
        #salaryDistCard { background: var(--td-bg); color: var(--td-text); }
        .td-card-h { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
        .td-card-title { font-weight:600; font-size:15px; }
        .td-card-sub { font-size:13px; color:var(--td-muted); margin-top:2px; }
        .td-card-sub.warn { color:var(--td-warn); }
        #distCardBody .td-tbl { margin-top:10px; }
        #distCardBody .table-responsive { margin:0; }

        .td-dialog { max-width:95%; width:95%; margin:1.25rem auto; }
        .td-content { background:var(--td-bg); color:var(--td-text); border:0; border-radius:12px; overflow:hidden; }
        .td-head { display:flex; align-items:center; gap:16px; flex-wrap:wrap; padding:10px 16px; border-bottom:1px solid var(--td-line); }
        .td-title { font-weight:600; font-size:16px; }
        .td-sub { font-size:12px; color:var(--td-muted); }
        .td-alloc { margin-left:auto; min-width:220px; font-size:12px; color:var(--td-muted); }
        .td-alloc b { color:var(--td-text); }
        .td-bar { height:6px; border-radius:3px; background:var(--td-line); margin-top:4px; overflow:hidden; }
        .td-bar > div { height:100%; width:0; background:var(--td-accent); transition:width .2s; }
        .td-bar > div.done { background:var(--td-ok); }
        .td-bar > div.over { background:var(--td-bad); }
        .td-head .btn-close { margin-left:4px; }
        html.dark .td-head .btn-close { filter: invert(1); }
        .td-body { padding:12px 16px; max-height:calc(100vh - 170px); overflow:auto; }
        .td-section-h { display:flex; align-items:center; justify-content:space-between; gap:8px; font-size:11px; font-weight:700;
            text-transform:uppercase; letter-spacing:.04em; color:var(--td-muted); margin:0 0 6px; }

        .td-tbl { width:100%; border-collapse:collapse; font-size:13px; color:var(--td-text); }
        .td-tbl th { font-size:11px; font-weight:600; text-transform:uppercase; color:var(--td-muted); background:var(--td-sub);
            padding:5px 8px; border:1px solid var(--td-line); white-space:nowrap; }
        .td-tbl td { border:1px solid var(--td-line); padding:0 8px; height:32px; vertical-align:middle; }
        .td-tbl td.td-c { padding:0; }
        .td-in { width:100%; height:31px; border:0; background:transparent; color:var(--td-text); padding:0 8px;
            font-size:13px; outline:0; border-radius:0; box-shadow:none; }
        .td-in:focus { background:var(--td-active); box-shadow:inset 0 0 0 1px var(--td-accent); }
        select.td-in { cursor:pointer; }
        .td-in option, .td-in optgroup { background:var(--td-bg); color:var(--td-text); }
        .td-num { text-align:right; font-variant-numeric:tabular-nums; }
        #dmCompanies { min-width:820px; }
        #dmCompanies tbody tr { cursor:pointer; }
        #dmCompanies tbody tr.active td { background:var(--td-active); }
        #dmCompanies tbody tr.active td:first-child { box-shadow:inset 3px 0 0 var(--td-accent); }
        .td-x { border:0; background:transparent; color:var(--td-muted); font-size:18px; line-height:1; width:100%; height:31px; cursor:pointer; }
        .td-x:hover { color:var(--td-bad); }
        .td-x:disabled { opacity:.3; cursor:not-allowed; }
        .td-btn-sm { border:1px solid var(--td-line); background:var(--td-bg); color:var(--td-accent); font-size:12px; font-weight:600;
            border-radius:6px; padding:4px 10px; text-transform:none; letter-spacing:0; cursor:pointer; }

        .td-items-h { margin-top:14px; }
        .td-items { display:grid; grid-template-columns:repeat(3, minmax(0, 1fr)); gap:12px; }
        @media (max-width: 991px) { .td-items { grid-template-columns:1fr; } }
        .td-col-h { display:flex; justify-content:space-between; gap:8px; padding:6px 8px; font-size:12px; font-weight:700;
            border-radius:6px 6px 0 0; color:#fff; }
        .td-col-h.salary { background:#4f46e5; }
        .td-col-h.allow  { background:#15803d; }
        .td-col-h.deduct { background:#b91c1c; }
        .td-add { width:100%; height:31px; border:1px dashed var(--td-line); border-top:0; background:var(--td-sub);
            color:var(--td-accent); font-size:12px; padding:0 8px; cursor:pointer; border-radius:0 0 6px 6px; outline:0; }
        .td-add:disabled { opacity:.5; cursor:not-allowed; }
        .td-amt { width:120px; }
        .td-xc { width:32px; }
        .td-pct { color:var(--td-muted); margin-left:4px; font-size:11px; }
        .td-ok { color:var(--td-ok); font-size:12px; font-weight:600; white-space:nowrap; }
        .td-bad { color:var(--td-bad); font-size:12px; font-weight:600; white-space:nowrap; }
        .td-empty { color:var(--td-muted); font-size:12px; text-align:center; }
        .td-foot { display:flex; align-items:center; gap:8px; flex-wrap:wrap; padding:10px 16px; border-top:1px solid var(--td-line); background:var(--td-sub); }
        .td-error { flex:1 1 240px; color:var(--td-bad); font-size:13px; min-height:18px; }
        .td-foot .btn-transfer { min-height:36px; }
        html.dark .td-foot .btn-transfer:not(.td-confirm) { background:var(--td-bg); color:var(--td-text); border-color:var(--td-line); }
        .td-confirm { background:#15803d !important; color:#fff !important; border:0 !important; }
        .td-confirm:disabled { opacity:.5; cursor:not-allowed; }
    </style>
@endsection

@section('subcontent')
<div class="transfer-container">

    {{-- Header --}}
     <div class="intro-y d-flex flex-column flex-sm-row align-items-center mb-4">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">{{ isset($transfer) ? 'Edit Scheduled Transfer' : 'New Employee Transfer' }}</h2>
        <a href="{{ route('transfer.index') }}"
            class="btn-transfer"
            style="background:rgba(255,255,255,0.9);color:#4a5568;"
            id="listNewBtn">
                <i data-feather="arrow-left" style="width:16px;"></i> Back to list
        </a>
    </div>
    <!-- <div class="page-header">
        <div>
            <div style="font-size:13px;color:rgba(255,255,255,.7);margin-bottom:4px">
                <a href="{{ route('transfer.index') }}" style="color:rgba(255,255,255,.8);text-decoration:none;">PIM / Transfer</a> / {{ isset($transfer) ? 'Edit' : 'New' }}
            </div>
            <h2>{{ isset($transfer) ? 'Edit Scheduled Transfer' : 'New Employee Transfer' }}</h2>
        </div>
        <div>
            <a href="{{ route('transfer.index') }}" class="btn-transfer" style="background:rgba(255,255,255,0.9);color:#4a5568;">
                <i data-feather="arrow-left" style="width:16px;"></i> Back to list
            </a>
        </div>
    </div> -->

    {{-- ===== NEW / EDIT TRANSFER VIEW ===== --}}
    <div id="viewNew">
        <div class="cols-layout">
            <div class="col-left">

                {{-- Employee search --}}
                <div class="card-box" id="empPickCard" style="{{ isset($transfer) ? 'display:none;' : '' }}">
                    <label style="font-weight:600;margin-bottom:8px;display:block">Who is being transferred?</label>
                    <div class="search-box">
                        <i data-feather="search" style="width:16px;color:#a0aec0"></i>
                        <input type="text" id="empSearch" placeholder="Search by name or employee code" autocomplete="off">
                    </div>
                    <div id="empResults"></div>
                </div>

                {{-- Selected employee card --}}
                <div class="card-box" id="empInfoCard" style="display:none">
                    <div id="empInfo" style="display:flex;flex-wrap:wrap;align-items:center;gap:16px"></div>
                </div>

                {{-- Dates --}}
                <div class="card-box" id="datesCard" style="display:none">
                    <div style="display:flex;flex-wrap:wrap;gap:16px">
                        <div style="flex:1 1 150px">
                            <label class="form-label" style="font-size:13px;font-weight:500;color:#718096">Transaction date</label>
                            <div class="form-control" id="txnDate" style="background:#f8fafc;border:0;color:#718096"></div>
                        </div>
                        <div style="flex:1 1 200px">
                            <label class="form-label" for="effDate" style="font-size:13px;font-weight:500;color:#718096">Transfer effective date</label>
                            <!-- <input class="form-control" id="effDate" type="date"> -->
                            <input class="form-control" id="effDate" type="text" placeholder="DD-MMM-YYYY" autocomplete="off" style="cursor: pointer; background-color: #fff;">
                        </div>
                        <!-- <div style="flex:1 1 200px">
                            <label class="form-label" for="actDate" style="font-size:13px;font-weight:500;color:#718096">Apply in portal on</label>
                            <div style="display:flex;flex-wrap:wrap;gap:8px">
                                <input class="form-control" id="actDate" type="date" style="flex:1 1 150px;width:auto">
                                <button type="button" class="btn-transfer" id="actSame">Same as effective date</button>
                            </div>
                            <div id="actHint" style="font-size:12px;color:#a0aec0;margin-top:4px"></div>
                        </div> -->
                        <div style="flex:1 1 200px">
                            <label class="form-label" for="actDate" style="font-size:13px;font-weight:500;color:#718096">Apply in portal on</label>
                            <!-- <input class="form-control" id="actDate" type="date"> -->
                            <input class="form-control" id="actDate" type="text" placeholder="DD-MMM-YYYY" autocomplete="off" style="cursor: pointer; background-color: #fff;">
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" id="sameAsEffDate" style="cursor:pointer; width:15px; height:15px;">
                                <label class="form-check-label" for="sameAsEffDate" style="font-size:12px; color:#64748b; cursor:pointer; margin-left:4px;">
                                    Same as effective date
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Transfer details grid --}}
                <!-- <div class="card-box" id="detailsCard" style="display:none">
                    <div class="detail-grid">
                        <div class="detail-row hd">
                            <span>Field</span>
                            <span>From (current)</span>
                            <span style="color:#667eea">To (leave as-is to keep)</span>
                            <span></span>
                        </div>
                        <div id="detailRows"></div>
                    </div>
                </div> -->
                <div class="card-box" id="detailsCard" style="display:none">
                    <!-- Header with Old Transfer Toggle -->
                    <div class="d-flex align-items-center justify-content-between pb-2 mb-2 border-bottom">
                        <span class="text-uppercase" style="font-size: 13px; font-weight: 700; color: #4a5568;">Transfer Fields</span>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" id="isOldTransfer" style="cursor: pointer; width: 35px; height: 18px;">
                            <label class="form-check-label fw-semibold text-muted ms-1" for="isOldTransfer" style="cursor: pointer; font-size: 13px;">
                                Old Transfer
                            </label>
                        </div>
                    </div>
                    <!-- <div class="row align-items-center py-2 px-3 border-bottom text-uppercase" style="font-size: 12px; font-weight: 600; color: #718096;">
                        <div class="col-md-2 col-12">Field</div>
                        <div class="col-md-4 col-12">From (current)</div>
                        <div class="col-md-4 col-10" style="color: #667eea;">To (leave as-is to keep)</div>
                        <div class="col-md-2 col-2 text-center"></div>
                    </div>
                    <div id="detailRows"></div> -->
                    <!-- Column Headers with IDs/Classes for responsive width toggling -->
                    <div class="row align-items-center py-2 px-3 border-bottom text-uppercase" style="font-size: 12px; font-weight: 600; color: #718096;">
                        <div class="col-md-2 col-12 col-field-header">Field</div>
                        <div class="col-md-4 col-12 col-from-header">From (current)</div>
                        <div class="col-md-4 col-10 col-to-header" style="color: #667eea;">To (leave as-is to keep)</div>
                        <div class="col-md-2 col-2 text-center"></div>
                    </div>
                    <div id="detailRows"></div>
                </div>

                {{-- Salary distribution (shown when salary or company changes) --}}
                <div class="card-box td-scope" id="salaryDistCard" style="display:none">
                    <div class="td-card-h">
                        <div>
                            <div class="td-card-title">Salary distribution</div>
                            <div class="td-card-sub" id="distCardSub"></div>
                        </div>
                        <button type="button" class="btn-transfer" id="openDistBtn">Configure</button>
                    </div>
                    <div id="distCardBody"></div>
                </div>
            </div>

            {{-- Change summary sidebar --}}
            <aside class="col-right">
                <div class="card-box">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px">
                        <h5 style="margin:0;font-weight:600">Change summary</h5>
                        <span class="badge-status badge-applied" id="changeCount">0 changes</span>
                    </div>
                    <div id="savedMsg" style="display:none;padding:12px;border-radius:10px;background:#dcfce7;color:#14532d;font-size:13px;margin-bottom:10px"></div>
                    <p id="emptyMsg" style="font-size:14px;color:#a0aec0">Pick an employee and change at least one field. Each change shows here before you save.</p>
                    <div id="changesList"></div>
                    <div style="padding-top:8px;border-top:1px solid #edf2f7;margin-top:8px">
                        <div class="kv"><span>Effective</span><span id="effLabel">Not set</span></div>
                        <div class="kv"><span>Applied in portal</span><span id="actLabel">Not set</span></div>
                    </div>
                    <p id="problemMsg" style="display:none;padding:10px;border-radius:8px;background:#fff7ed;color:#9a3412;font-size:13px;margin-top:8px"></p>
                    <div style="display:flex;flex-direction:column;gap:8px;margin-top:12px">
                        <button type="button" class="btn-transfer primary" id="saveBtn" disabled>Schedule transfer</button>
                        <button type="button" class="btn-transfer plain" id="resetBtn">Clear form</button>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    {{-- Salary distribution modal --}}
    <div class="modal fade td-scope" id="distModal" tabindex="-1" aria-labelledby="distModalTitle" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog td-dialog">
            <div class="modal-content td-content">
                <div class="td-head">
                    <div>
                        <div class="td-title" id="distModalTitle">Salary distribution</div>
                        <div class="td-sub"><span id="dmEmp"></span> · Effective <span id="dmEff"></span> · Entry type: Special Review Transfer</div>
                    </div>
                    <div class="td-alloc">
                        <div>Allocated <b id="dmAllocated">0</b> of <b id="dmGross">0</b> BDT</div>
                        <div class="td-bar"><div id="dmBar"></div></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="td-body">
                    <div class="td-section-h">
                        <span>Companies</span>
                        <button type="button" class="td-btn-sm" id="dmAddCompany">+ Add company</button>
                    </div>
                    <div class="table-responsive">
                        <table class="td-tbl" id="dmCompanies">
                            <thead>
                                <tr>
                                    <th style="width:30%">Company</th>
                                    <th style="width:11%">Payment</th>
                                    <th style="width:13%">Bank</th>
                                    <th>Account no</th>
                                    <th style="width:13%" class="text-end">Amount</th>
                                    <th style="width:12%">Breakdown</th>
                                    <th style="width:32px"></th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                    <div class="td-section-h td-items-h"><span id="dmItemsTitle">Breakdown</span></div>
                    <div class="td-items" id="dmItems">
                        <div>
                            <div class="td-col-h salary"><span>Salary</span><span id="dmSalaryTotal"></span></div>
                            <table class="td-tbl"><tbody id="dmSalary"></tbody></table>
                        </div>
                        <div>
                            <div class="td-col-h allow"><span>Allowances</span><span id="dmAllowTotal"></span></div>
                            <table class="td-tbl"><tbody id="dmAllow"></tbody></table>
                            <select class="td-add" id="dmAddAllow" aria-label="Add allowance"></select>
                        </div>
                        <div>
                            <div class="td-col-h deduct"><span>Deductions</span><span id="dmDeductTotal"></span></div>
                            <table class="td-tbl"><tbody id="dmDeduct"></tbody></table>
                            <select class="td-add" id="dmAddDeduct" aria-label="Add deduction"></select>
                        </div>
                    </div>
                </div>
                <div class="td-foot">
                    <div class="td-error" id="dmError"></div>
                    <button type="button" class="btn-transfer" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn-transfer td-confirm" id="dmConfirm" disabled>Confirm distribution</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function(){
    var CSRF = '{{ csrf_token() }}';
    var selectedEmp = null;
    var isSaved = false;
    var isEditMode = {{ isset($transfer) ? 'true' : 'false' }};
    var transferData = @json($transferData ?? null);

    if (typeof feather !== 'undefined') {
        feather.replace();
    }

    // Field definitions — maps to emps table columns
    var FIELDS = [
        {k:'company_id',     label:'Company',       type:'select', data: 'companies'},
        {k:'emp_code',       label:'Employee code',  type:'text'},
        {k:'department_id',  label:'Department',     type:'select', data: 'departments'},
        {k:'designation_id', label:'Designation',    type:'select', data: 'designations'},
        {k:'line_manager',   label:'Line manager',   type:'select', data: 'employees'},
        {k:'hobu',           label:'Head of BU',     type:'select', data: 'employees'},
        {k:'shift_id',       label:'Shift / Attendance group', type:'select', data: 'shifts'},
        {k:'gross_salary',   label:'Salary (BDT)',   type:'number'}
    ];

    // Dropdown data passed from controller
    var DATA = {
        departments: @json($departments->map(fn($d) => ['id' => $d->id, 'name' => $d->depart_name])),
        designations: @json($designations->map(fn($d) => ['id' => $d->id, 'name' => $d->desig_name])),
        shifts: @json($shifts->map(fn($s) => ['id' => $s->id, 'name' => $s->name ?? $s->shift_name ?? $s->id])),
        companies: [
            @foreach($buCompanies as $c)
                {key: 'BU_{{ $c->id }}', id: '{{ $c->id }}', name: '{{ addslashes($c->bu_name) }}', type: 'BU', code: '{{ $c->bu_code }}'},
            @endforeach
            @foreach($sbuCompanies as $c)
                {key: 'SBU_{{ $c->id }}', id: '{{ $c->id }}', name: '{{ addslashes($c->sbu_name) }}', type: 'SBU', code: '{{ $c->sbu_code }}'},
            @endforeach
            @foreach($brandCompanies as $c)
                {key: 'BO_{{ $c->id }}', id: '{{ $c->id }}', name: '{{ addslashes($c->brand_name) }}', type: 'BO', code: '{{ $c->brand_code }}'},
            @endforeach
        ],
        employees: @json($allEmployees)
    };

    function today(){ var d=new Date(); return d.getFullYear()+'-'+('0'+(d.getMonth()+1)).slice(-2)+'-'+('0'+d.getDate()).slice(-2); }
    function fmtDate(v){
        if(!v) return 'Not set';
        var m=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'], p=v.split('-');
        return p[2]+' '+m[parseInt(p[1],10)-1]+' '+p[0];
    }
    function initials(n){
        if (!n) return '';
        return n.trim().split(/\s+/).map(function(p){ return p[0]; }).slice(0, 2).join('').toUpperCase();
    }

    $('#txnDate').text(fmtDate(today()));

    // ===== EMPLOYEE SEARCH =====
    var searchTimer;
    var empSearchResults = {};
    $('#empSearch').on('input', function(){
        var q = $(this).val().trim();
        clearTimeout(searchTimer);
        if(q.length < 1){ $('#empResults').html(''); return; }
        searchTimer = setTimeout(function(){
            $.get('{{ route("transfer.search-employee") }}', {q: q}, function(data){
                var html = '';
                empSearchResults = {};
                data.forEach(function(e){
                    empSearchResults[e.id] = e;
                    html += '<div class="emp-result" data-id="' + e.id + '">' +
                        '<div class="emp-avatar">' + initials(e.full_name) + '</div>' +
                        '<div><div style="font-weight:600">' + e.full_name + '</div>' +
                        '<div style="font-size:13px;color:#a0aec0">' + e.emp_code + ' | ' + e.designation + ' - ' + e.company_name + '</div></div></div>';
                });
                $('#empResults').html(html);
            });
        }, 300);
    });

    $(document).on('click', '.emp-result', function(){
        var empId = $(this).data('id');
        selectedEmp = empSearchResults[empId];
        isSaved = false;
        resetDist();
        showSelectedEmployee();
    });

    function showSelectedEmployee(){
        if(!selectedEmp) return;
        $('#empPickCard').hide();
        $('#empInfoCard, #datesCard, #detailsCard').show();
        var changeEmpHtml = isEditMode ? '' : '<button type="button" class="btn-transfer" id="changeEmpBtn">Change employee</button>';
        $('#empInfo').html(
            '<div class="emp-avatar" style="width:50px;height:50px;font-size:18px">'+initials(selectedEmp.full_name)+'</div>' +
            '<div style="flex:1"><div style="font-size:18px;font-weight:600">'+selectedEmp.full_name+'</div>' +
            '<div style="color:#667eea;font-size:14px">'+selectedEmp.emp_code+' | '+selectedEmp.company_name+'</div>' +
            '<div style="color:#718096;font-size:14px">'+selectedEmp.designation+' - '+selectedEmp.department+'</div></div>' +
            changeEmpHtml
        );
        renderDetailRows();
        updateSummary();
    }

    $(document).on('click', '#changeEmpBtn', function(){
        selectedEmp = null; isSaved = false;
        resetDist();
        $('#empInfoCard, #datesCard, #detailsCard, #salaryDistCard').hide();
        $('#empPickCard').show();
        $('#empSearch').val(''); $('#empResults').html('');
        updateSummary();
    });

    // Renders the 3-line format in the dropdown list
    function formatEmployeeOption(state) {
        if (!state.id) return state.text;
        var el = $(state.element);
        var name = el.data('name') || state.text;
        var desig = el.data('desig') || '—';
        var dept = el.data('dept') || '—';
        var company = el.data('company') || '';

        return $(
            '<div style="padding: 4px 0; border-bottom: 1px solid #f1f5f9;">' +
                '<div style="font-weight: 600; font-size: 13px; color: #1e293b; line-height: 1.3;">' + name + '</div>' +
                '<div style="font-size: 12px; color: #64748b; line-height: 1.3; margin-top: 2px;">' + desig + ' | ' + dept + '</div>' +
                (company ? '<div style="font-size: 11px; color: #667eea; font-weight: 500; line-height: 1.3; margin-top: 2px;">' + company + '</div>' : '') +
            '</div>'
        );
    }

    // Shows a compact single-line label once selected
    function formatEmployeeSelection(state) {
        if (!state.id) return state.text;
        var el = $(state.element);
        var name = el.data('name');
        var desig = el.data('desig');
        return name ? (name + (desig ? ' (' + desig + ')' : '')) : state.text;
    }

    // ===== DETAIL ROWS =====
    function renderDetailRows(){
        var html = '';
        FIELDS.forEach(function(f){
            var curVal = selectedEmp[f.k] || '';
            var curDisplay = curVal;

            if (f.k === 'company_id' && selectedEmp.company_name) {
                curDisplay = selectedEmp.company_name;
            }

            // Use name returned from controller if available
            if (f.k === 'line_manager' && selectedEmp.line_manager_name) {
                curDisplay = selectedEmp.line_manager_name;
            } else if (f.k === 'hobu' && selectedEmp.hobu_name) {
                curDisplay = selectedEmp.hobu_name;
            }

            // Resolve display names for select fields
            if(f.data && DATA[f.data]){
                var match = DATA[f.data].find(function(item){ return String(item.id) === String(curVal); });
                if(match) curDisplay = match.name;
            }

            var ctl;
            if (f.type === 'select' && f.data) {
                var isEmpField = (f.data === 'employees');
                ctl = '<select class="form-control to-field select2-transfer ' + (isEmpField ? 'select2-employee' : '') + '" id="to-'+f.k+'" data-field="'+f.k+'">' +
                    '<option value="">No change</option>';
                    
                DATA[f.data].forEach(function(opt){
                    var optVal = (f.k === 'company_id' && opt.key) ? opt.key : opt.id;
                    
                    if (isEmpField) {
                        ctl += '<option value="' + opt.id + '" ' +
                            'data-name="' + (opt.name || '') + '" ' +
                            'data-desig="' + (opt.designation || '') + '" ' +
                            'data-dept="' + (opt.department || '') + '" ' +
                            'data-company="' + (opt.company || '') + '">' +
                            opt.name + '</option>';
                    } else {
                        ctl += '<option value="' + optVal + '">' + opt.name + '</option>';
                    }
                });
                ctl += '</select>';
            }
            // if(f.type === 'select' && f.data){
            //     ctl = '<select class="form-control to-field select2-transfer" id="to-'+f.k+'" data-field="'+f.k+'">' +
            //         '<option value="">No change</option>';
            //     DATA[f.data].forEach(function(opt){
            //         var optVal = (f.k === 'company_id' && opt.key) ? opt.key : opt.id;
            //         ctl += '<option value="'+optVal+'">'+opt.name+'</option>';
            //     });
            //     ctl += '</select>';
            // } 
            else {
                ctl = '<input class="form-control to-field" id="to-'+f.k+'" data-field="'+f.k+'" type="'+(f.type||'text')+'" placeholder="No change"'+(f.type==='number'?' min="0"':'')+'>';
            }

            // html += '<div class="row align-items-center detail-row py-2 px-3" id="row-'+f.k+'">' +
            //     '<div class="col-md-2 col-12 mb-1 mb-md-0"><label class="mb-0 fw-medium text-dark" style="font-size:14px;">'+f.label+'</label></div>' +
            //     '<div class="col-md-4 col-12 mb-2 mb-md-0 text-truncate"><span class="cur text-muted" style="font-size:14px;">'+curDisplay+'</span></div>' +
            //     '<div class="col-md-4 col-10" style="min-width:0;">' + ctl + '</div>' +
            //     '<div class="col-md-2 col-2 text-center"><span class="badge-status badge-scheduled" id="flag-'+f.k+'" style="display:none">Changed</span></div>' +
            // '</div>';

            var isOld = $('#isOldTransfer').is(':checked');
            var colField = isOld ? 'col-md-3' : 'col-md-2';
            var colFrom  = isOld ? 'd-none' : 'col-md-4';
            var colTo    = isOld ? 'col-md-7' : 'col-md-4';

            html += '<div class="row align-items-center detail-row py-2 px-3" id="row-'+f.k+'">' +
                '<div class="' + colField + ' col-12 mb-1 mb-md-0 col-field"><label class="mb-0 fw-medium text-dark" style="font-size:14px;">'+f.label+'</label></div>' +
                '<div class="' + colFrom + ' col-12 mb-2 mb-md-0 text-truncate col-from"><span class="cur text-muted" style="font-size:14px;">'+curDisplay+'</span></div>' +
                '<div class="' + colTo + ' col-10 col-to" style="min-width:0;">' + ctl + '</div>' +
                '<div class="col-md-2 col-2 text-center"><span class="badge-status badge-scheduled" id="flag-'+f.k+'" style="display:none">Changed</span></div>' +
            '</div>';
        });
        $('#detailRows').html(html);

        // $('.select2-transfer').select2({
        //     width: '100%',
        //     placeholder: 'No change',
        //     allowClear: true
        // });

        // Regular dropdowns (Company, Department, Designation, Shift)
        $('.select2-transfer:not(.select2-employee)').select2({
            width: '100%',
            placeholder: 'No change',
            allowClear: true
        });
        // Employee dropdowns (Line Manager, Head of BU) with 3-line format
        $('.select2-employee').select2({
            width: '100%',
            placeholder: 'No change',
            allowClear: true,
            templateResult: formatEmployeeOption,
            templateSelection: formatEmployeeSelection
        });

        // Bind change events
        $('.to-field').on('input change', function(){ 
            isSaved = false; 
            updateSummary(); 
        });
    }

    function applyOldTransferUI() {
        var isOld = $('#isOldTransfer').is(':checked');
        if (isOld) {
            $('.col-from-header, .col-from').addClass('d-none');
            $('.col-field-header, .col-field').removeClass('col-md-2').addClass('col-md-3');
            $('.col-to-header, .col-to').removeClass('col-md-4').addClass('col-md-7');

            var todayFormatted = moment().format('DD-MMM-YYYY');
            $('#actDate').val(todayFormatted).trigger('change');
            $('#actDate').prop('readonly', true).css({
                'pointer-events': 'none',
                'background-color': '#e9ecef'
            });

            $('#sameAsEffDate').prop('checked', false).prop('disabled', true);
            $('#sameAsEffDate').closest('.form-check').addClass('d-none');
        } else {
            $('.col-from-header, .col-from').removeClass('d-none');
            $('.col-field-header, .col-field').removeClass('col-md-3').addClass('col-md-2');
            $('.col-to-header, .col-to').removeClass('col-md-7').addClass('col-md-4');

            $('#actDate').prop('readonly', false).css({
                'pointer-events': '',
                'background-color': '#fff'
            });

            $('#sameAsEffDate').prop('disabled', false);
            $('#sameAsEffDate').closest('.form-check').removeClass('d-none');
        }
        updateSummary();
    }

    $('#isOldTransfer').on('change', function() {
        applyOldTransferUI();
    });

    // ===== SUMMARY & VALIDATION =====
    function getChanges(){
        if(!selectedEmp) return [];
        var out = [];
        FIELDS.forEach(function(f){
            var el = $('#to-'+f.k);
            var v = el.val() ? el.val().trim() : '';
            var changed = false;

            var isOld = $('#isOldTransfer').is(':checked');
            if (isOld) {
                changed = (v !== '');
            } else {
                if (f.k === 'company_id') {
                    var curCompanyKey = selectedEmp.company_type + '_' + selectedEmp.company_id;
                    changed = v !== '' && v !== curCompanyKey;
                } else {
                    changed = v !== '' && v !== String(selectedEmp[f.k] || '');
                }
            }

            // Accurate change detection for company using key (e.g. SBU_1):
            // if (f.k === 'company_id') {
            //     var curCompanyKey = selectedEmp.company_type + '_' + selectedEmp.company_id;
            //     changed = v !== '' && v !== curCompanyKey;
            // } else {
            //     changed = v !== '' && v !== String(selectedEmp[f.k] || '');
            // }

            $('#row-'+f.k).toggleClass('changed', changed);
            if(changed) $('#flag-'+f.k).show(); else $('#flag-'+f.k).hide();

            if(changed){
                var fromDisplay = selectedEmp[f.k] || '';
                var toDisplay = v;

                // 1. Resolve names for general selects (department, designation, shifts, etc.)
                if(f.data && DATA[f.data]){
                    var fromMatch = DATA[f.data].find(function(item){ return String(item.id) === String(fromDisplay); });
                    if(fromMatch) fromDisplay = fromMatch.name;
                    var toMatch = DATA[f.data].find(function(item){ return String(item.id) === String(v); });
                    if(toMatch) toDisplay = toMatch.name;
                }

                // 2. Exact company name matching:
                if (f.k === 'company_id') {
                    fromDisplay = selectedEmp.company_name || fromDisplay;
                    var toMatchCompany = DATA.companies.find(function(item){ return item.key === v; });
                    if (toMatchCompany) {
                        toDisplay = toMatchCompany.name;
                    }
                }

                out.push({k: f.k, label: f.label, from: selectedEmp[f.k], fromDisplay: fromDisplay, to: v, toDisplay: toDisplay});
            }
        });
        return out;
    }

    function updateSummary(){
        var isOld = $('#isOldTransfer').is(':checked');
        var changes = getChanges();
        // var eff = $('#effDate').val(), act = $('#actDate').val();
        var eff = $('#effDate').val(), act = $('#actDate').val();
        var effM = eff ? moment(eff, 'DD-MMM-YYYY') : null;
        var actM = act ? moment(act, 'DD-MMM-YYYY') : null;
        var has = function(k){ return changes.some(function(c){return c.k===k;}); };

        var problem = '';
        // if(selectedEmp && changes.length){
        //     if(has('company_id') && !has('emp_code')) problem = 'Company changes — please enter the new employee code.';
        //     else if(!eff) problem = 'Set the transfer effective date.';
        //     else if(!act) problem = 'Set the date the portal should apply the transfer.';
        // }
        if (selectedEmp && changes.length) {
            if (has('company_id') && !has('emp_code')) {
                problem = 'Company changes — please enter the new employee code.';
            } else if (!eff) {
                problem = 'Set the transfer effective date.';
            } else if (!act) {
                problem = 'Set the date the portal should apply the transfer.';
            } else if (actM && actM.isBefore(moment(), 'day')) {
                problem = 'Portal apply date cannot be earlier than today.'; // <-- Add this check
            } else if (!isOld && distState() === 'required') {
                problem = 'Salary or company changes — configure the salary distribution.';
            } else if (!isOld && distState() === 'stale') {
                problem = 'Salary or company changed — review the salary distribution again.';
            }
        }
        renderDistCard();
        // var immediate = act && act <= today();
        var immediate = actM && actM.isSameOrBefore(moment(), 'day');

        $('#changeCount').text(changes.length === 1 ? '1 change' : changes.length + ' changes');
        if(changes.length) $('#emptyMsg').hide(); else $('#emptyMsg').show();

        var cHtml = '';
        changes.forEach(function(c){
            // cHtml += '<div class="change-chip"><div class="ck">'+c.label+'</div><div class="cf">'+c.fromDisplay+'</div><div class="ct">'+c.toDisplay+'</div></div>';
            cHtml += '<div class="change-chip"><div class="ck">'+c.label+'</div>' +
                (isOld ? '' : '<div class="cf">'+c.fromDisplay+'</div>') +
                '<div class="ct">'+c.toDisplay+'</div></div>';
        });
        $('#changesList').html(cHtml);

        // $('#effLabel').text(fmtDate(eff));
        // $('#actLabel').text(fmtDate(act));
        $('#effLabel').text(effM && effM.isValid() ? effM.format('DD MMM YYYY') : 'Not set');
        $('#actLabel').text(actM && actM.isValid() ? actM.format('DD MMM YYYY') : 'Not set');
        $('#actHint').text(!act ? 'Reporting lines, attendance and payroll switch on this date.'
            : immediate ? 'The transfer applies as soon as you save.'
            : 'The transfer stays scheduled until '+fmtDate(act)+'. You can edit or cancel it before then.');

        if(problem){ $('#problemMsg').text(problem).show(); } else { $('#problemMsg').hide(); }

        var saveBtnText = immediate ? 'Save and apply now' : (isEditMode ? 'Update transfer' : 'Schedule transfer');
        $('#saveBtn').text(saveBtnText);
        $('#saveBtn').prop('disabled', !selectedEmp || !changes.length || !!problem || isSaved);

        if(isSaved){
            $('#savedMsg').html('<b>Transfer saved</b><br>' + (immediate ? selectedEmp.full_name + ' has been transferred.' : selectedEmp.full_name + ' will be transferred on '+fmtDate(act)+'.')).show();
        } else {
            $('#savedMsg').hide();
        }
    }

    $('#effDate, #actDate').on('input change', function(){ isSaved = false; updateSummary(); });
    // $('#actSame').click(function(){ $('#actDate').val($('#effDate').val()); isSaved = false; updateSummary(); });

    // When checkbox is checked/unchecked:
    $('#sameAsEffDate').on('change', function(){
        if ($(this).is(':checked')) {
            var effVal = $('#effDate').val();
            if (effVal && moment(effVal, 'DD-MMM-YYYY').isBefore(moment(), 'day')) {
                iziToast.warning({
                    message: 'Portal apply date cannot be in the past. Setting to today.',
                    position: 'topRight'
                });
                $('#actDate').val(moment().format('DD-MMM-YYYY'));
            } else {
                $('#actDate').val(effVal);
            }
        }
        isSaved = false;
        updateSummary();
    });
    // When Effective Date changes, auto-update Apply Date if checkbox is checked:
    $('#effDate').on('input change', function(){
        if ($('#sameAsEffDate').is(':checked')) {
            var effVal = $(this).val();
            if (effVal && moment(effVal, 'DD-MMM-YYYY').isBefore(moment(), 'day')) {
                iziToast.warning({
                    message: 'Portal apply date cannot be in the past. Setting to today.',
                    position: 'topRight'
                });
                $('#actDate').val(moment().format('DD-MMM-YYYY'));
            } else {
                $('#actDate').val(effVal);
            }
        }
        isSaved = false;
        updateSummary();
    });
    // When Apply Date changes manually, uncheck the box if it doesn't match:
    $('#actDate').on('input change', function(){
        if ($(this).val() !== $('#effDate').val()) {
            $('#sameAsEffDate').prop('checked', false);
        }
        isSaved = false;
        updateSummary();
    });

    $('#resetBtn').click(function(){
        if (isEditMode && transferData) {
            if (transferData.transfer_type == 2) {
                $('#isOldTransfer').prop('checked', true);
                applyOldTransferUI();
            }
            $('#effDate').val(transferData.effective_date).trigger('change');
            $('#actDate').val(transferData.action_date).trigger('change');
            if (transferData.effective_date && transferData.effective_date === transferData.action_date) {
                $('#sameAsEffDate').prop('checked', true);
            } else {
                $('#sameAsEffDate').prop('checked', false);
            }
            isSaved = false;
            renderDetailRows();
            if (transferData.details) {
                Object.keys(transferData.details).forEach(function(key){
                    var el = $('#to-' + key);
                    if (el.length) el.val(transferData.details[key]).trigger('change');
                });
            }
            initDistFromTransfer();
            updateSummary();
        } else {
            $('#effDate').val(''); 
            $('#actDate').val(''); 
            $('#sameAsEffDate').prop('checked', false);
            isSaved = false;
            resetDist();
            if(selectedEmp) renderDetailRows();
            updateSummary();
        }
    });

    // ===== SALARY DISTRIBUTION =====
    // A salary or company change needs a salary distribution (new company policy wise),
    // confirmed by HR in #distModal. Applied later as salary_ms entry_type 'Special Review Transfer'.
    var PAYROLL_ITEMS = @json($payrollItems);
    var BANKS = ['BANK ASIA', 'SCB', 'HSBC'];
    var POLICY_URL = '{{ route("transfer.company-policy") }}';
    var CTX_URL = '{{ url("transfer/salary-context") }}/';
    var policyCache = {};
    var DIST = { rows: [], basis: null, basisCompany: null };  // confirmed distribution
    var draft = [];                                             // working copy while modal is open
    var activeUid = null;
    var uidSeq = 0;

    function num(v){ var n = parseFloat(String(v == null ? '' : v).replace(/,/g, '')); return isNaN(n) ? 0 : n; }
    function round2(n){ return Math.round(n * 100) / 100; }
    function money(n){ return (Number(n) || 0).toLocaleString('en-US', {maximumFractionDigits: 2}); }
    function esc(s){ return $('<div>').text(s == null ? '' : String(s)).html(); }
    function findCompany(key){ return DATA.companies.find(function(c){ return c.key === key; }); }
    function companyName(key){ var c = findCompany(key); return c ? c.name : (key || '—'); }
    function cloneRows(rows){ return JSON.parse(JSON.stringify(rows)); }

    // What the distribution must cover right now; null when salary and company are unchanged.
    function distTarget(){
        if (!selectedEmp) return null;
        var changes = getChanges();
        var g = changes.find(function(c){ return c.k === 'gross_salary'; });
        var co = changes.find(function(c){ return c.k === 'company_id'; });
        if (!g && !co) return null;
        var oldKey = selectedEmp.company_type + '_' + selectedEmp.company_id;
        return {
            gross: g ? num(g.to) : num(selectedEmp.gross_salary),
            companyKey: co ? co.to : oldKey,
            oldKey: oldKey
        };
    }
    function basisKey(t){ return t ? (t.gross + '|' + t.companyKey) : ''; }
    // 'none' = not needed, 'required' = not configured, 'stale' = salary/company changed after confirm, 'ok'
    function distState(){
        var t = distTarget();
        if (!t) return 'none';
        if (!DIST.rows.length) return 'required';
        return DIST.basis === basisKey(t) ? 'ok' : 'stale';
    }

    function loadPolicy(key){
        if (policyCache[key]) return policyCache[key];
        var c = findCompany(key);
        if (!c) return $.Deferred().reject().promise();
        var p = $.get(POLICY_URL, {company_type: c.type, company_id: c.id});
        p.fail(function(){ delete policyCache[key]; });
        policyCache[key] = p;
        return p;
    }

    function itemsFromPolicy(policy){
        return policy.map(function(p){
            return {
                payroll_item_id: +p.payroll_item_id, item_name: p.item_name, type: +p.type,
                amount_type: p.amount_type, value: num(p.value),
                applied_on: p.applied_on ? +p.applied_on : null,
                editable: +p.editable_item === 1, policy: true, manual: false, amount: 0
            };
        });
    }
    // Saved items (edit mode) + policy meta; saved allowance/deduction amounts are kept as-is.
    function mergeSaved(saved, policy){
        var pol = itemsFromPolicy(policy);
        return saved.map(function(s){
            var p = pol.find(function(x){ return x.payroll_item_id === +s.payroll_item_id; });
            var it = p ? $.extend({}, p) : {
                payroll_item_id: +s.payroll_item_id, item_name: s.item_name, type: +s.type,
                amount_type: 'Flat', value: num(s.amount), applied_on: null, editable: true, policy: false
            };
            it.amount = num(s.amount);
            it.manual = it.type !== 1;
            return it;
        });
    }

    // Same maths as the PIM salary breakdown: salary items from the company amount,
    // allowance/deduction from their applied-on salary item (else the company amount).
    function recalc(r){
        var base = num(r.amount), byItem = {};
        var sal = r.items.filter(function(i){ return i.type === 1; });
        sal.forEach(function(it){
            it.amount = it.amount_type === 'Percentage' ? round2(it.value / 100 * base) : round2(it.value);
        });
        // Percentages adding to 100: push the rounding cent onto the largest item so the total is exact.
        var pct = sal.reduce(function(a, i){ return a + (i.amount_type === 'Percentage' ? i.value : 0); }, 0);
        if (sal.length && sal.every(function(i){ return i.amount_type === 'Percentage'; }) && Math.abs(pct - 100) < 0.001) {
            var sum = sal.reduce(function(a, i){ return a + i.amount; }, 0);
            var big = sal.reduce(function(a, i){ return i.amount > a.amount ? i : a; });
            big.amount = round2(big.amount + base - sum);
        }
        sal.forEach(function(it){ byItem[it.payroll_item_id] = it.amount; });
        r.items.forEach(function(it){
            if (it.type === 1 || it.manual) return;
            var b = (it.applied_on && byItem[it.applied_on] != null) ? byItem[it.applied_on] : base;
            it.amount = it.amount_type === 'Percentage' ? Math.round(it.value / 100 * b) : Math.round(it.value);
        });
    }

    function newRow(key, amount, pay){
        return {
            uid: ++uidSeq, key: key || '', amount: amount || 0,
            payment_type: (pay && pay.payment_type) || '', bank_name: (pay && pay.bank_name) || '',
            account_no: (pay && pay.account_no) || '', items: [], loading: false, policyMissing: false
        };
    }

    // Fetch the company's policy into the row; ignores late answers for a company the user already changed.
    function attachPolicy(r, saved){
        var key = r.key;
        r.items = []; r.policyMissing = false;
        if (!key) { r.loading = false; return $.Deferred().resolve().promise(); }
        r.loading = true;
        return loadPolicy(key).then(function(policy){
            if (r.key !== key) return;
            r.loading = false;
            r.policyMissing = !policy.some(function(p){ return +p.type === 1; });
            r.items = saved ? mergeSaved(saved, policy) : itemsFromPolicy(policy);
            recalc(r);
        }, function(){
            if (r.key !== key) return;
            r.loading = false; r.policyMissing = true;
        });
    }

    // Default rows: previous companies + payment info, the employee's old company swapped for the
    // target company, which takes whatever is left of the gross after the other companies.
    function buildDefaultRows(t, src, matchKey){
        if (!src.length) return [newRow(t.companyKey, t.gross)];
        src = src.map(function(s){ return $.extend({}, s); });
        var idx = src.findIndex(function(s){ return s.key === matchKey; });
        src[idx < 0 ? 0 : idx].key = t.companyKey;
        var merged = [];
        src.forEach(function(s){
            var m = merged.find(function(x){ return x.key === s.key; });
            if (m) m.amount += s.amount; else merged.push(s);
        });
        var main = merged.find(function(x){ return x.key === t.companyKey; });
        var others = merged.reduce(function(a, x){ return x === main ? a : a + x.amount; }, 0);
        main.amount = Math.max(0, round2(t.gross - others));
        return merged.map(function(s){ return newRow(s.key, s.amount, s); });
    }
    function rowsToSrc(rows){
        return rows.map(function(r){
            return {key: r.key, payment_type: r.payment_type, bank_name: r.bank_name, account_no: r.account_no, amount: num(r.amount)};
        });
    }
    function ctxToSrc(ctx){
        return (ctx.companies || []).map(function(c){
            return {key: c.company_type + '_' + c.company_id, payment_type: c.payment_type || '', bank_name: c.bank_name || '',
                account_no: c.account_no || '', amount: num(c.company_amount)};
        });
    }

    function salarySum(r){ return r.items.reduce(function(a, i){ return a + (i.type === 1 ? num(i.amount) : 0); }, 0); }
    function rowError(r){
        if (!r.key) return 'Select a company for every row.';
        if (r.loading) return 'Loading payroll policy…';
        if (r.policyMissing) return 'No active payroll policy for ' + companyName(r.key) + '.';
        if (num(r.amount) <= 0) return 'Enter an amount for ' + companyName(r.key) + '.';
        if (Math.abs(salarySum(r) - num(r.amount)) > 1) {
            return 'Salary items of ' + companyName(r.key) + ' (' + money(salarySum(r)) + ') do not match its amount (' + money(r.amount) + ').';
        }
        return '';
    }
    function draftError(t){
        var keys = {};
        for (var i = 0; i < draft.length; i++) {
            var e = rowError(draft[i]);
            if (e) return e;
            if (keys[draft[i].key]) return companyName(draft[i].key) + ' is added more than once.';
            keys[draft[i].key] = true;
        }
        if (!draft.length) return 'Add at least one company.';
        var alloc = draft.reduce(function(a, r){ return a + num(r.amount); }, 0);
        if (Math.abs(alloc - t.gross) > 1) {
            return 'Allocated ' + money(alloc) + ' of ' + money(t.gross) + ' BDT — difference ' + money(round2(t.gross - alloc)) + '.';
        }
        return '';
    }

    // ----- modal rendering -----
    function optionList(values, selected, emptyLabel){
        var o = '<option value="">' + emptyLabel + '</option>';
        values.forEach(function(v){ o += '<option value="' + esc(v) + '"' + (v === selected ? ' selected' : '') + '>' + esc(v) + '</option>'; });
        return o;
    }
    function companyOptions(selected){
        var o = '<option value="">Select company</option>';
        [['BU', 'Business Unit'], ['SBU', 'Strategic Business Unit'], ['BO', 'Brand / Office']].forEach(function(g){
            o += '<optgroup label="' + g[1] + '">';
            DATA.companies.forEach(function(c){
                if (c.type === g[0]) o += '<option value="' + c.key + '"' + (c.key === selected ? ' selected' : '') + '>' + esc(c.name) + '</option>';
            });
            o += '</optgroup>';
        });
        return o;
    }
    function statusHtml(r){
        if (!r.key) return '<span class="td-empty">—</span>';
        if (r.loading) return '<span class="td-empty"><i class="fa fa-spinner fa-spin"></i></span>';
        if (r.policyMissing) return '<span class="td-bad">No policy</span>';
        var e = rowError(r);
        return e ? '<span class="td-bad" title="' + esc(e) + '">Check</span>' : '<span class="td-ok">✓ ' + r.items.length + ' items</span>';
    }
    function rowHtml(r){
        var banks = BANKS.slice();
        if (r.bank_name && banks.indexOf(r.bank_name) < 0) banks.push(r.bank_name);
        return '<tr data-uid="' + r.uid + '" class="' + (r.uid === activeUid ? 'active' : '') + '">' +
            '<td class="td-c"><select class="td-in dm-company" aria-label="Company">' + companyOptions(r.key) + '</select></td>' +
            '<td class="td-c"><select class="td-in dm-pay" aria-label="Payment type">' + optionList(['Bank', 'Cash', 'Cheque'], r.payment_type, '—') + '</select></td>' +
            '<td class="td-c"><select class="td-in dm-bank" aria-label="Bank">' + optionList(banks, r.bank_name, '—') + '</select></td>' +
            '<td class="td-c"><input class="td-in dm-acc" aria-label="Account no" placeholder="Account no" value="' + esc(r.account_no) + '"></td>' +
            '<td class="td-c"><input class="td-in td-num dm-amt" aria-label="Amount" inputmode="decimal" value="' + money(r.amount) + '"></td>' +
            '<td class="dm-st">' + statusHtml(r) + '</td>' +
            '<td class="td-c"><button type="button" class="td-x dm-del" title="Remove company" aria-label="Remove company"' + (draft.length < 2 ? ' disabled' : '') + '>&times;</button></td>' +
        '</tr>';
    }
    function renderCompanies(){
        $('#dmCompanies tbody').html(draft.map(rowHtml).join(''));
    }
    function activeRow(){ return draft.find(function(r){ return r.uid === activeUid; }); }

    function fillAddSelect(sel, type, r){
        var have = r ? r.items.map(function(i){ return i.payroll_item_id; }) : [];
        var o = '<option value="">+ Add ' + (type === 2 ? 'allowance' : 'deduction') + '</option>';
        PAYROLL_ITEMS.forEach(function(p){
            if (+p.type === type && have.indexOf(+p.id) < 0) o += '<option value="' + p.id + '">' + esc(p.item_name) + '</option>';
        });
        $(sel).html(o).prop('disabled', !r || !r.key || r.loading || r.policyMissing);
    }

    function renderItems(){
        var r = activeRow();
        var empty = function(msg, cols){ return '<tr><td class="td-empty" colspan="' + cols + '">' + msg + '</td></tr>'; };
        $('#dmItemsTitle').text(r && r.key ? 'Breakdown — ' + companyName(r.key) : 'Breakdown');
        if (!r || !r.key || r.loading || r.policyMissing) {
            var msg = !r || !r.key ? 'Select a company' : r.loading ? 'Loading policy…' : 'No active payroll policy for this company';
            $('#dmSalary').html(empty(msg, 2)); $('#dmAllow, #dmDeduct').html(empty(msg, 3));
            $('#dmSalaryTotal, #dmAllowTotal, #dmDeductTotal').text('');
            fillAddSelect('#dmAddAllow', 2, r); fillAddSelect('#dmAddDeduct', 3, r);
            return;
        }
        var sal = '', al = '', de = '';
        r.items.forEach(function(it, idx){
            var label = esc(it.item_name) + (it.policy && it.amount_type === 'Percentage' ? '<span class="td-pct">' + num(it.value) + '%</span>' : '');
            if (it.type === 1) {
                sal += '<tr><td>' + label + '</td><td class="td-num td-amt">' + money(it.amount) + '</td></tr>';
                return;
            }
            var amt = it.editable
                ? '<td class="td-c td-amt"><input class="td-in td-num dm-item-amt" data-idx="' + idx + '" inputmode="decimal" aria-label="' + esc(it.item_name) + ' amount" value="' + money(it.amount) + '"></td>'
                : '<td class="td-num td-amt">' + money(it.amount) + '</td>';
            var row = '<tr><td>' + label + '</td>' + amt +
                '<td class="td-c td-xc"><button type="button" class="td-x dm-item-del" data-idx="' + idx + '" title="Remove" aria-label="Remove ' + esc(it.item_name) + '">&times;</button></td></tr>';
            if (it.type === 2) al += row; else de += row;
        });
        $('#dmSalary').html(sal || empty('No salary items', 2));
        $('#dmAllow').html(al || empty('No allowances', 3));
        $('#dmDeduct').html(de || empty('No deductions', 3));
        fillAddSelect('#dmAddAllow', 2, r); fillAddSelect('#dmAddDeduct', 3, r);
        renderItemTotals();
    }
    function renderItemTotals(){
        var r = activeRow();
        if (!r) return;
        var tot = {1: 0, 2: 0, 3: 0};
        r.items.forEach(function(i){ tot[i.type] += num(i.amount); });
        $('#dmSalaryTotal').text(money(tot[1]));
        $('#dmAllowTotal').text(money(tot[2]));
        $('#dmDeductTotal').text(money(tot[3]));
    }
    function renderTotals(){
        var t = distTarget();
        if (!t) return;
        var alloc = draft.reduce(function(a, r){ return a + num(r.amount); }, 0);
        $('#dmAllocated').text(money(alloc));
        $('#dmGross').text(money(t.gross));
        $('#dmBar').css('width', (t.gross ? Math.min(100, alloc / t.gross * 100) : 0) + '%')
            .toggleClass('done', Math.abs(alloc - t.gross) <= 1)
            .toggleClass('over', alloc > t.gross + 1);
        draft.forEach(function(r){ $('#dmCompanies tr[data-uid="' + r.uid + '"] .dm-st').html(statusHtml(r)); });
        var err = draftError(t);
        $('#dmError').text(err);
        $('#dmConfirm').prop('disabled', !!err);
    }
    function renderModal(){ renderCompanies(); renderItems(); renderTotals(); }
    function refreshRow(r){ if (r.uid === activeUid) renderItems(); renderTotals(); }

    function openDistModal(){
        var t = distTarget();
        if (!t) return;
        $('#dmEmp').text(selectedEmp.full_name);
        $('#dmEff').text($('#effDate').val() || 'not set');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('distModal')).show();

        if (DIST.rows.length && DIST.basis === basisKey(t)) {
            draft = cloneRows(DIST.rows);
            activeUid = draft[0].uid;
            renderModal();
            return;
        }

        // First time, or salary/company changed since the last confirm: rebuild from the previous rows.
        var wasConfirmed = DIST.rows.length > 0;
        draft = []; activeUid = null;
        renderItems(); renderTotals();
        $('#dmCompanies tbody').html('<tr><td class="td-empty" colspan="7"><i class="fa fa-spinner fa-spin"></i> Loading current salary…</td></tr>');

        var srcP = wasConfirmed
            ? $.Deferred().resolve({src: rowsToSrc(DIST.rows), match: DIST.basisCompany}).promise()
            : $.get(CTX_URL + selectedEmp.id).then(function(ctx){ return {src: ctxToSrc(ctx), match: t.oldKey}; });

        srcP.then(function(s){ return s; }, function(){
            iziToast.warning({message: 'Could not load the current salary distribution. Starting with the new company only.', position: 'topRight'});
            return $.Deferred().resolve({src: [], match: null}).promise();
        }).then(function(s){
            draft = buildDefaultRows(t, s.src, s.match);
            activeUid = draft[0].uid;
            renderModal();
            if (wasConfirmed) {
                iziToast.info({message: 'Salary or company changed — the distribution was recalculated. Please review it.', position: 'topRight'});
            }
            draft.forEach(function(r){ attachPolicy(r).always(function(){ refreshRow(r); }); });
        });
    }

    // ----- modal events -----
    function rowOf(el){ var uid = +$(el).closest('tr').data('uid'); return draft.find(function(r){ return r.uid === uid; }); }

    $('#distModal').on('click', '#dmCompanies tbody tr[data-uid]', function(){
        var r = rowOf(this);
        if (!r || r.uid === activeUid) return;
        activeUid = r.uid;
        $('#dmCompanies tbody tr').removeClass('active');
        $(this).addClass('active');
        renderItems();
    });
    $('#distModal').on('change', '.dm-company', function(){
        var r = rowOf(this);
        r.key = $(this).val();
        attachPolicy(r).always(function(){ refreshRow(r); });
        refreshRow(r);
    });
    $('#distModal').on('change', '.dm-pay', function(){ rowOf(this).payment_type = $(this).val(); });
    $('#distModal').on('change', '.dm-bank', function(){ rowOf(this).bank_name = $(this).val(); });
    $('#distModal').on('input', '.dm-acc', function(){ rowOf(this).account_no = $(this).val().trim(); });
    $('#distModal').on('input', '.dm-amt', function(){
        var r = rowOf(this);
        r.amount = num($(this).val());
        recalc(r);
        refreshRow(r);
    });
    $('#distModal').on('blur', '.dm-amt', function(){ $(this).val(money(rowOf(this).amount)); });
    $('#distModal').on('click', '.dm-del', function(e){
        e.stopPropagation();
        var r = rowOf(this);
        draft = draft.filter(function(x){ return x !== r; });
        if (activeUid === r.uid) activeUid = draft.length ? draft[0].uid : null;
        renderModal();
    });
    $('#dmAddCompany').on('click', function(){
        var t = distTarget();
        var alloc = draft.reduce(function(a, r){ return a + num(r.amount); }, 0);
        var r = newRow('', Math.max(0, round2((t ? t.gross : 0) - alloc)));
        draft.push(r);
        activeUid = r.uid;
        renderModal();
        $('#dmCompanies tr[data-uid="' + r.uid + '"] .dm-company').trigger('focus');
    });
    $('#distModal').on('input', '.dm-item-amt', function(){
        var r = activeRow(), it = r.items[+$(this).data('idx')];
        it.amount = num($(this).val());
        it.manual = true;
        renderItemTotals();
    });
    $('#distModal').on('blur', '.dm-item-amt', function(){
        var r = activeRow(), it = r && r.items[+$(this).data('idx')];
        if (it) $(this).val(money(it.amount));
    });
    $('#distModal').on('click', '.dm-item-del', function(){
        var r = activeRow();
        r.items.splice(+$(this).data('idx'), 1);
        renderItems(); renderTotals();
    });
    $('#dmAddAllow, #dmAddDeduct').on('change', function(){
        var id = +$(this).val(), r = activeRow();
        if (!id || !r) return;
        var p = PAYROLL_ITEMS.find(function(x){ return +x.id === id; });
        r.items.push({payroll_item_id: id, item_name: p.item_name, type: +p.type, amount_type: 'Flat', value: 0,
            applied_on: null, editable: true, policy: false, manual: true, amount: 0});
        renderItems(); renderTotals();
        $('#' + (+p.type === 2 ? 'dmAllow' : 'dmDeduct') + ' .dm-item-amt').last().trigger('focus').trigger('select');
    });
    $('#dmConfirm').on('click', function(){
        var t = distTarget();
        if (!t || draftError(t)) return;
        DIST.rows = cloneRows(draft);
        DIST.basis = basisKey(t);
        DIST.basisCompany = t.companyKey;
        isSaved = false;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('distModal')).hide();
        updateSummary();
    });
    $('#openDistBtn').on('click', openDistModal);

    // ----- card on the page -----
    function renderDistCard(){
        var st = distState();
        if (st === 'none') { $('#salaryDistCard').hide(); return; }
        $('#salaryDistCard').show();
        var sub = $('#distCardSub').removeClass('warn');
        if (st === 'required') {
            sub.text('Salary or company is changing. Confirm the new company-policy salary distribution before saving.').addClass('warn');
            $('#openDistBtn').text('Configure');
            $('#distCardBody').html('');
            return;
        }
        if (st === 'stale') {
            sub.text('Salary or company changed after you confirmed. Review the distribution again.').addClass('warn');
            $('#openDistBtn').text('Review');
        } else {
            sub.text('Confirmed. Saved as a new active salary (Special Review Transfer) when the transfer applies; the current salary becomes inactive.');
            $('#openDistBtn').text('Edit');
        }
        var html = '<div class="table-responsive"><table class="td-tbl"><thead><tr><th>Company</th><th>Payment</th><th>Bank / Account</th><th class="text-end">Amount</th></tr></thead><tbody>';
        DIST.rows.forEach(function(r){
            html += '<tr><td>' + esc(companyName(r.key)) + '</td><td>' + esc(r.payment_type || '—') + '</td>' +
                '<td>' + esc([r.bank_name, r.account_no].filter(Boolean).join(' · ') || '—') + '</td>' +
                '<td class="td-num">' + money(r.amount) + '</td></tr>';
        });
        html += '</tbody></table></div>';
        $('#distCardBody').html(html);
    }

    function distPayload(){
        return DIST.rows.map(function(r){
            var c = findCompany(r.key);
            return {
                company_type: c.type, company_id: +c.id,
                payment_type: r.payment_type || null, bank_name: r.bank_name || null, account_no: r.account_no || null,
                company_amount: num(r.amount),
                items: r.items.map(function(i){ return {type: i.type, payroll_item_id: i.payroll_item_id, amount: num(i.amount)}; })
            };
        });
    }

    function resetDist(){ DIST = { rows: [], basis: null, basisCompany: null }; }

    // Edit mode: load the transfer's saved distribution as already confirmed.
    function initDistFromTransfer(){
        resetDist();
        if (!transferData || !transferData.distribution || !transferData.distribution.length) return;
        var t = distTarget();
        DIST.rows = transferData.distribution.map(function(d){
            var r = newRow(d.company_type + '_' + d.company_id, num(d.company_amount), d);
            r.items = d.items.map(function(i){
                return {payroll_item_id: +i.payroll_item_id, item_name: i.item_name, type: +i.type, amount_type: 'Flat',
                    value: num(i.amount), applied_on: null, editable: true, policy: false, manual: i.type !== 1, amount: num(i.amount)};
            });
            return r;
        });
        DIST.basis = basisKey(t);
        DIST.basisCompany = t ? t.companyKey : null;
        DIST.rows.forEach(function(r){
            var saved = r.items;
            loadPolicy(r.key).then(function(policy){
                r.policyMissing = !policy.some(function(p){ return +p.type === 1; });
                r.items = mergeSaved(saved, policy);
                recalc(r);
            });
        });
    }

    // ===== SAVE =====
    $('#saveBtn').click(function(){
        var isOldTransfer = $('#isOldTransfer').is(':checked');
        var transferType = isOldTransfer ? 2 : 1;
        var changes = getChanges();
        // Transform company key into both company_id and company_type
        var changesPayload = [];
        // changes.forEach(function(c){
        //     if (c.k === 'company_id') {
        //         var comp = DATA.companies.find(function(item){ return item.key === c.to; });
        //         if (comp) {
        //             changesPayload.push({field_name: 'company_id', from_value: String(selectedEmp.company_id), to_value: String(comp.id)});
        //             changesPayload.push({field_name: 'company_type', from_value: String(selectedEmp.company_type), to_value: comp.type});
        //         }
        //     } else {
        //         changesPayload.push({field_name: c.k, from_value: String(c.from || ''), to_value: c.to});
        //     }
        // });
        changes.forEach(function(c){
            if (c.k === 'company_id') {
                var comp = DATA.companies.find(function(item){ return item.key === c.to; });
                if (comp) {
                    changesPayload.push({
                        field_name: 'company_id', 
                        from_value: isOldTransfer ? null : String(selectedEmp.company_id), 
                        to_value: String(comp.id)
                    });
                    changesPayload.push({
                        field_name: 'company_type', 
                        from_value: isOldTransfer ? null : String(selectedEmp.company_type), 
                        to_value: comp.type
                    });
                }
            } else {
                changesPayload.push({
                    field_name: c.k, 
                    from_value: isOldTransfer ? null : String(c.from || ''), 
                    to_value: c.to
                });
            }
        });
        // var payload = {
        //     _token: CSRF,
        //     emp_id: selectedEmp.id,
        //     // effective_date: $('#effDate').val(),
        //     // action_date: $('#actDate').val(),
        //     effective_date: $('#effDate').val() ? moment($('#effDate').val(), 'DD-MMM-YYYY').format('YYYY-MM-DD') : '',
        //     action_date: $('#actDate').val() ? moment($('#actDate').val(), 'DD-MMM-YYYY').format('YYYY-MM-DD') : '',
        //     changes: changesPayload
        // };
         var payload = {
            _token: CSRF,
            emp_id: selectedEmp.id,
            transfer_type: transferType, // <-- Added
            effective_date: $('#effDate').val() ? moment($('#effDate').val(), 'DD-MMM-YYYY').format('YYYY-MM-DD') : '',
            action_date: $('#actDate').val() ? moment($('#actDate').val(), 'DD-MMM-YYYY').format('YYYY-MM-DD') : '',
            changes: changesPayload
        };
        if (distState() === 'ok') payload.distribution = distPayload();

        var saveUrl = isEditMode && transferData ? ('/transfer/' + transferData.id + '/update') : '{{ route("transfer.store") }}';

        $('#saveBtn').prop('disabled', true).text('Saving...');

        $.ajax({
            url: saveUrl,
            type: 'POST',
            data: JSON.stringify(payload),
            contentType: 'application/json',
            headers: {'X-CSRF-TOKEN': CSRF},
            success: function(res){
                if(res.types === 's'){
                    isSaved = true;
                    updateSummary();
                    iziToast.success({message: res.messege, position: 'topRight'});
                    setTimeout(function(){
                        window.location.href = '{{ route("transfer.index") }}';
                    }, 1200);
                } else {
                    $('#saveBtn').prop('disabled', false);
                    updateSummary();
                    iziToast.error({message: res.messege, position: 'topRight'});
                }
            },
            error: function(xhr){
                $('#saveBtn').prop('disabled', false);
                updateSummary();
                var msg = 'Failed to save transfer.';
                if(xhr.responseJSON && xhr.responseJSON.errors){
                    var firstKey = Object.keys(xhr.responseJSON.errors)[0];
                    if(firstKey) msg = xhr.responseJSON.errors[firstKey][0];
                } else if(xhr.responseJSON && xhr.responseJSON.messege) {
                    msg = xhr.responseJSON.messege;
                }
                iziToast.error({message: msg, position: 'topRight'});
            }
        });
    });

    // Effective Date (can be any date, past or future)
    $('#effDate').daterangepicker({
        singleDatePicker: true,
        showDropdowns: true,
        autoUpdateInput: false,
        autoApply: true,
        locale: {
            format: "DD-MMM-YYYY",
            cancelLabel: 'Clear'
        }
    });
    // Apply Date (disables all dates earlier than today)
    $('#actDate').daterangepicker({
        singleDatePicker: true,
        showDropdowns: true,
        autoUpdateInput: false,
        autoApply: true,
        minDate: moment(), // <-- THIS BLOCKS PAST DATES IN THE CALENDAR
        locale: {
            format: "DD-MMM-YYYY",
            cancelLabel: 'Clear'
        }
    });

    // Update input value when a date is selected
    $('#effDate, #actDate').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('DD-MMM-YYYY')).trigger('change');
    });
    // Clear input value if canceled
    $('#effDate, #actDate').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('').trigger('change');
    });

    // Auto-generate employee code when Company is changed
    // $(document).on('change', '#to-company_id', function() {
    //     var selectedKey = $(this).val(); 
    //     var curCompanyKey = selectedEmp ? (selectedEmp.company_type + '_' + selectedEmp.company_id) : '';

    //     // If company is unselected or set back to original, clear the new code
    //     if (!selectedKey || selectedKey === curCompanyKey) {
    //         $('#to-emp_code').val('').trigger('input');
    //         return;
    //     }

    //     var company = DATA.companies.find(function(c) { return c.key === selectedKey; });
    //     if (company) {
    //         $.ajax({
    //             url: '{{ route("transfer.get-next-emp-code") }}',
    //             type: 'GET',
    //             data: {
    //                 company_type: company.type,
    //                 company_id: company.id,
    //                 code: company.code
    //             },
    //             success: function(res) {
    //                 if (res && res.code) {
    //                     $('#to-emp_code').val(res.code).trigger('input');
    //                 }
    //             }
    //         });
    //     }
    // });

    // ===== INITIALIZE EDIT MODE IF APPLICABLE =====
    if (isEditMode && transferData && transferData.employee) {
        if (transferData.transfer_type == 2) {
            $('#isOldTransfer').prop('checked', true);
            applyOldTransferUI();
        }
        selectedEmp = transferData.employee;
        showSelectedEmployee();

        // Populate dates
        if (transferData.effective_date) {
            $('#effDate').val(transferData.effective_date).trigger('change');
        }
        if (transferData.action_date) {
            $('#actDate').val(transferData.action_date).trigger('change');
        }
        if (transferData.effective_date && transferData.effective_date === transferData.action_date) {
            $('#sameAsEffDate').prop('checked', true);
        }

        // Populate existing transfer details
        if (transferData.details) {
            Object.keys(transferData.details).forEach(function(key){
                var el = $('#to-' + key);
                if (el.length) {
                    el.val(transferData.details[key]).trigger('change');
                }
            });
        }
        initDistFromTransfer();
        updateSummary();
    }
});

</script>
@endsection
