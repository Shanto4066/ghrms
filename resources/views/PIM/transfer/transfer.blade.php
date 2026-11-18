@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee Transfer</title>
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

        .tab-btns { display: flex; gap: 4px; background: rgba(255,255,255,.15); padding: 4px; border-radius: 10px; }
        .tab-btns button {
            min-height: 36px; padding: 0 16px; border: 0; border-radius: 8px;
            background: transparent; color: rgba(255,255,255,.7);
            font: inherit; font-size: 14px; font-weight: 500; cursor: pointer;
        }
        .tab-btns button.active { background: #fff; color: #667eea; font-weight: 600; }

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

        .cols-layout { display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-start; }
        .col-left { flex: 999 1 600px; min-width: 0; }
        .col-right { flex: 1 1 300px; min-width: 280px; }

        .detail-grid { overflow-x: auto; }
        /* .detail-row {
            display: grid; grid-template-columns: 150px 1fr 1.15fr 84px;
            gap: 12px; align-items: center; padding: 10px 16px;
            border-top: 1px solid #edf2f7;
        } */
        .detail-row {
            display: grid;
            /* Use minmax(0, ...) so content length CANNOT expand columns */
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
        .detail-row.changed { background: #fff7ed; }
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
        }
        .btn-transfer.primary {
            border: 0; background: #15803d; color: #fff;
            min-height: 44px; border-radius: 10px; font-size: 15px; width: 100%;
        }
        .btn-transfer.primary:disabled { opacity: .5; cursor: not-allowed; }
        .btn-transfer.plain { color: #718096; font-weight: 500; width: 100%; border-radius: 10px; }
        .btn-transfer.danger { color: #b42318; }

        /* Wrap changes column */
        #transferTable td.changes-col {
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
            min-width: 220px;
            max-width: 380px;
        }

        #transferTable td {
            vertical-align: middle;
        }

        /* PIM List matching DataTable border & row styles */
        #transferTable.table {
            border-collapse: collapse !important;
            border: 1px solid #e2e8f0 !important;
        }

        #transferTable.table-bordered th,
        #transferTable.table-bordered td {
            border: 1px solid #e2e8f0 !important;
            vertical-align: middle;
            padding: 10px 14px;
        }

        /* Header style */
        #transferTable thead th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 13px;
            border-bottom: 2px solid #cbd5e1 !important;
        }

        /* Alternating zebra row colors */
        #transferTable.table-striped tbody tr:nth-of-type(odd) {
            background-color: #f8fafc;
        }

        #transferTable.table-striped tbody tr:nth-of-type(even) {
            background-color: #ffffff;
        }

        /* Row hover effect */
        #transferTable.table-hover tbody tr:hover {
            background-color: #f1f5f9 !important;
        }

        /* What changes column wrap */
        #transferTable td.changes-col {
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
            min-width: 220px;
            max-width: 380px;
        }

        /* Select2 Custom Styling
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
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #1e293b;
            padding-left: 12px;
            line-height: normal;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
            right: 8px;
        }
        .select2-dropdown {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            font-size: 14px;
        } */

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
            position: relative; /* required for absolute positioning */
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #1e293b;
            padding-left: 12px;
            padding-right: 55px; /* Leave space so long text doesn't overlap cross and arrow */
            line-height: normal;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            width: 100%;
        }

        /* 1. Move Cross Icon to the right */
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
            color: #ef4444; /* turns red on hover */
        }

        /* 2. Add the "|" separator between cross and dropdown arrow */
        .select2-container--default .select2-selection--single .select2-selection__clear::after {
            content: "|";
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 300;
            cursor: default;
            pointer-events: none;
            margin-left: 4px;
        }

        /* Dropdown arrow on far right */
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

        /* .detail-row {
            transition: background-color 0.15s ease;
        }
        .detail-row.changed { 
            background: #fff7ed !important; 
        } */
    </style>
@endsection

@section('subcontent')
<div class="transfer-container">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <div style="font-size:13px;color:rgba(255,255,255,.7);margin-bottom:4px">PIM / Transfer</div>
            <h2>Employee Transfer</h2>
        </div>
        <!-- <div class="tab-btns">
            <button class="active" id="tabNew">New transfer</button>
            <button id="tabList">Scheduled &amp; history</button>
        </div> -->
    </div>

    {{-- ===== NEW TRANSFER VIEW ===== --}}
    <!-- <div id="viewNew">
        <div class="cols-layout">
            <div class="col-left">

                {{-- Employee search --}}
                <div class="card-box" id="empPickCard">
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
                        <div style="flex:1 1 190px">
                            <label class="form-label" for="effDate" style="font-size:13px;font-weight:500;color:#718096">Transfer effective date</label>
                            <input class="form-control" id="effDate" type="date">
                        </div>
                        <div style="flex:2 1 300px">
                            <label class="form-label" for="actDate" style="font-size:13px;font-weight:500;color:#718096">Apply in portal on</label>
                            <div style="display:flex;flex-wrap:wrap;gap:8px">
                                <input class="form-control" id="actDate" type="date" style="flex:1 1 150px;width:auto">
                                <button type="button" class="btn-transfer" id="actToday">Today</button>
                                <button type="button" class="btn-transfer" id="actSame">Same as effective date</button>
                            </div>
                            <div id="actHint" style="font-size:12px;color:#a0aec0;margin-top:4px"></div>
                        </div>
                    </div>
                </div>

                {{-- Transfer details grid --}}
                <div class="card-box" id="detailsCard" style="display:none">
                    <div class="detail-grid">
                        <div class="detail-row hd">
                            <span>Field</span>
                            <span>From (current)</span>
                            <span style="color:#667eea">To (leave as-is to keep)</span>
                            <span></span>
                        </div>
                        <div id="detailRows"></div>
                    </div>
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
    </div> -->

    {{-- ===== SCHEDULED & HISTORY VIEW ===== --}}
    <div id="viewList">
        <!-- <div class="card-box" style="margin-bottom:15px;display:flex;flex-wrap:wrap;gap:12px;align-items:center">
            <select class="form-control" id="filterStatus" style="flex:1 1 150px;width:auto">
                <option value="">All statuses</option>
                <option>Scheduled</option>
                <option>Applied</option>
                <option>Cancelled</option>
            </select>
            <input class="form-control" id="filterSearch" type="text" placeholder="Search name or code" style="flex:2 1 220px;width:auto">
            <button type="button" class="btn-transfer primary" id="listNewBtn" style="width:auto;min-height:40px;border-radius:8px;font-size:14px;padding:0 18px">+ New transfer</button>
        </div> -->
        <!-- <div class="card-box" style="overflow-x:auto">
            <table class="table table-bordered" id="transferTable" style="width:100%">
                <thead>
                    <tr>
                        <th class="all">Employee</th>
                        <th>What changes</th>
                        <th>Effective</th>
                        <th>Applied in portal</th>
                        <th>Status</th>
                        <th class="all" style="width: 90px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div> -->
        <div class="card-box" style="margin-bottom:15px;">
            <div class="row align-items-center">
                <div class="col-md-4 col-12">
                    <select class="form-control" id="filterStatus">
                        <option value="">All statuses</option>
                        <option>Scheduled</option>
                        <option>Applied</option>
                        <option>Cancelled</option>
                    </select>
                </div>
                {{-- Button aligned to the right --}}
                <div class="col-md-8 col-12 text-end mt-2 mt-md-0">
                    <button type="button" class="btn-transfer primary" id="listNewBtn" style="width:auto;min-height:40px;border-radius:8px;font-size:14px;padding:0 18px">+ New transfer</button>
                </div>
            </div>
        </div>
        <div class="card-box p-5">
            <div class="table-responsive">
                <table id="transferTable" width="100%" class="table table-responsive border table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th class="all">Employee</th>
                            <th>What changes</th>
                            <th>Effective</th>
                            <th>Applied in portal</th>
                            <th>Status</th>
                            <th class="all" style="width: 90px; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- BEGIN: New Transfer Modal -->
    <div class="modal fade" id="newTransferModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: 1100px; width: 95%;">
            <div class="modal-content" style="border-radius: 14px; overflow: hidden; border: none;">
                <div class="modal-header" style="background: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 16px 24px;">
                    <div>
                        <h5 class="modal-title" style="font-weight: 600; font-size: 18px; margin: 0; color: #1e293b;">New Employee Transfer</h5>
                        <div style="font-size: 13px; color: #64748b;">Initiate or schedule an employee transfer</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="background: #f8fafc; padding: 20px;">
                    <div id="viewNew">
                        <div class="cols-layout">
                            <div class="col-left">

                                {{-- Employee search --}}
                                <div class="card-box" id="empPickCard">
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
                                        <div style="flex:1 1 190px">
                                            <label class="form-label" for="effDate" style="font-size:13px;font-weight:500;color:#718096">Transfer effective date</label>
                                            <input class="form-control" id="effDate" type="date">
                                        </div>
                                        <div style="flex:2 1 300px">
                                            <label class="form-label" for="actDate" style="font-size:13px;font-weight:500;color:#718096">Apply in portal on</label>
                                            <div style="display:flex;flex-wrap:wrap;gap:8px">
                                                <input class="form-control" id="actDate" type="date" style="flex:1 1 150px;width:auto">
                                                <!-- <button type="button" class="btn-transfer" id="actToday">Today</button> -->
                                                <button type="button" class="btn-transfer" id="actSame">Same as effective date</button>
                                            </div>
                                            <div id="actHint" style="font-size:12px;color:#a0aec0;margin-top:4px"></div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Transfer details grid --}}
                                <div class="card-box" id="detailsCard" style="display:none">
                                    <div class="detail-grid">
                                        <div class="detail-row hd">
                                            <span>Field</span>
                                            <span>From (current)</span>
                                            <span style="color:#667eea">To (leave as-is to keep)</span>
                                            <span></span>
                                        </div>
                                        <div id="detailRows"></div>
                                    </div>
                                </div>
                                <!-- <div class="card-box" id="detailsCard" style="display:none">
                                    <div class="detail-grid">
                                        <div class="row align-items-center py-2 px-3 border-bottom" style="font-size: 12px; font-weight: 600; text-transform: uppercase; color: #718096;">
                                            <div class="col-4">Field</div>
                                            <div class="col-4">From (current)</div>
                                            <div class="col-4" style="color:#667eea">To (leave as-is to keep)</div>
                                            <div class="d-none d-md-block text-center"></div>
                                        </div>
                                        <div id="detailRows"></div>
                                    </div>
                                </div> -->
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
                </div>
            </div>
        </div>
    </div>
    <!-- END: New Transfer Modal -->
</div>
@endsection


@section('script')
<script>
$(document).ready(function(){
    var CSRF = '{{ csrf_token() }}';
    var selectedEmp = null;
    var isSaved = false;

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
        employees: @json($allEmployees->map(fn($e) => ['id' => $e->id, 'name' => $e->full_name . ' (' . $e->emp_code . ')']))
    };

    function today(){ var d=new Date(); return d.getFullYear()+'-'+('0'+(d.getMonth()+1)).slice(-2)+'-'+('0'+d.getDate()).slice(-2); }
    function fmtDate(v){
        if(!v) return 'Not set';
        var m=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'], p=v.split('-');
        return p[2]+' '+m[parseInt(p[1],10)-1]+' '+p[0];
    }
    // function initials(n){ return n.split(' ').map(function(p){return p[0];}).slice(0,2).join(''); }
    function initials(n){
        if (!n) return '';
        return n.trim().split(/\s+/).map(function(p){ return p[0]; }).slice(0, 2).join('').toUpperCase();
    }

    $('#txnDate').text(fmtDate(today()) + ' (auto)');

    // ===== TABS =====
    // $('#tabNew').click(function(){ $('#viewNew').show(); $('#viewList').hide(); $(this).addClass('active'); $('#tabList').removeClass('active'); });
    // $('#tabList').click(function(){ $('#viewList').show(); $('#viewNew').hide(); $(this).addClass('active'); $('#tabNew').removeClass('active'); loadHistory(); });
    // $('#listNewBtn').click(function(){ $('#tabNew').click(); });

    // 1. Load history table immediately on page load
    loadHistory();
    // 2. Open modal when "+ New transfer" button is clicked
    $('#listNewBtn').click(function(){
        $('#newTransferModal').modal('show');
    });
    // 3. Re-render Feather icons whenever the modal opens
    $('#newTransferModal').on('shown.bs.modal', function(){
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    });

    // ===== EMPLOYEE SEARCH =====
    var searchTimer;
    var empSearchResults = {};
    $('#empSearch').on('input', function(){
        // console.log('searching for', $(this).val());
        var q = $(this).val().trim();
        clearTimeout(searchTimer);
        if(q.length < 1){ $('#empResults').html(''); return; }
        searchTimer = setTimeout(function(){
            $.get('{{ route("transfer.search-employee") }}', {q: q}, function(data){
                var html = '';
                empSearchResults = {};
                console.log('search results', data);
                data.forEach(function(e){
                    empSearchResults[e.id] = e;
                    html += '<div class="emp-result" data-id="' + e.id + '">' +
                        '<div class="emp-avatar">' + initials(e.full_name) + '</div>' +
                        '<div><div style="font-weight:600">' + e.full_name + '</div>' +
                        '<div style="font-size:13px;color:#a0aec0">' + e.emp_code + ' | ' + e.designation + ' - ' + e.company_name + '</div></div></div>';
                    // html += '<div class="emp-result" data-emp=\''+JSON.stringify(e)+'\'>' +
                    //     '<div class="emp-avatar">'+initials(e.full_name)+'</div>' +
                    //     '<div><div style="font-weight:600">'+e.full_name+'</div>' +
                    //     '<div style="font-size:13px;color:#a0aec0">'+e.emp_code+' | '+e.designation+' - '+e.company_name+'</div></div></div>';
                });
                $('#empResults').html(html);
            });
        }, 300);
    });

    $(document).on('click', '.emp-result', function(){
        // selectedEmp = JSON.parse($(this).attr('data-emp'));
        // isSaved = false;
        // showSelectedEmployee();
        var empId = $(this).data('id');
        selectedEmp = empSearchResults[empId];
        isSaved = false;
        showSelectedEmployee();
    });

    function showSelectedEmployee(){
        if(!selectedEmp) return;
        $('#empPickCard').hide();
        $('#empInfoCard, #datesCard, #detailsCard').show();
        $('#empInfo').html(
            '<div class="emp-avatar" style="width:50px;height:50px;font-size:18px">'+initials(selectedEmp.full_name)+'</div>' +
            '<div style="flex:1"><div style="font-size:18px;font-weight:600">'+selectedEmp.full_name+'</div>' +
            '<div style="color:#667eea;font-size:14px">'+selectedEmp.emp_code+' | '+selectedEmp.company_name+'</div>' +
            '<div style="color:#718096;font-size:14px">'+selectedEmp.designation+' - '+selectedEmp.department+'</div></div>' +
            '<button type="button" class="btn-transfer" id="changeEmpBtn">Change employee</button>'
        );
        renderDetailRows();
        updateSummary();
    }

    $(document).on('click', '#changeEmpBtn', function(){
        selectedEmp = null; isSaved = false;
        $('#empInfoCard, #datesCard, #detailsCard').hide();
        $('#empPickCard').show();
        $('#empSearch').val(''); $('#empResults').html('');
        updateSummary();
    });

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
            if(f.type === 'select' && f.data){
                ctl = '<select class="form-control to-field select2-transfer" id="to-'+f.k+'" data-field="'+f.k+'">' +
                    '<option value="">No change</option>';
                DATA[f.data].forEach(function(opt){
                    var optVal = (f.k === 'company_id' && opt.key) ? opt.key : opt.id;
                    ctl += '<option value="'+optVal+'">'+opt.name+'</option>';
                });
                ctl += '</select>';
            } else {
                ctl = '<input class="form-control to-field" id="to-'+f.k+'" data-field="'+f.k+'" type="'+(f.type||'text')+'" placeholder="No change"'+(f.type==='number'?' min="0"':'')+'>';
            }

            html += '<div class="detail-row" id="row-'+f.k+'"><label>'+f.label+'</label>' +
                '<span class="cur">'+curDisplay+'</span>'+ctl+
                '<span><span class="badge-status badge-scheduled" id="flag-'+f.k+'" style="display:none">Changed</span></span></div>';
            // html += '<div class="row align-items-center detail-row py-2 px-3 border-top" id="row-'+f.k+'">' +
            //     '<div class="col-md-2 col-12"><label class="mb-0 fw-medium" style="font-size:14px;">'+f.label+'</label></div>' +
            //     '<div class="col-md-4 col-12 text-truncate"><span class="cur" style="font-size:14px; color:#718096;">'+curDisplay+'</span></div>' +
            //     '<div class="col-md-5 col-10" style="min-width:0;">' + ctl + '</div>' +
            //     '<div class="col-md-1 col-2 text-center"><span class="badge-status badge-scheduled" id="flag-'+f.k+'" style="display:none">Changed</span></div>' +
            // '</div>';
        });
        $('#detailRows').html(html);

        $('.select2-transfer').select2({
            dropdownParent: $('#newTransferModal'),
            width: '100%',
            placeholder: 'No change',
            allowClear: true
        });

        // Bind change events
        // $('.to-field').on('input change', function(){ isSaved = false; updateSummary(); });
        $('.to-field').on('input change', function(){ 
            isSaved = false; 
            updateSummary(); 
        });
    }

    // ===== SUMMARY & VALIDATION =====
    // function getChanges(){
    //     if(!selectedEmp) return [];
    //     var out = [];
    //     FIELDS.forEach(function(f){
    //         var el = $('#to-'+f.k);
    //         var v = el.val() ? el.val().trim() : '';
    //         var changed = v !== '' && v !== String(selectedEmp[f.k] || '');

    //         $('#row-'+f.k).toggleClass('changed', changed);
    //         if(changed) $('#flag-'+f.k).show(); else $('#flag-'+f.k).hide();

    //         // if(changed){
    //         //     var fromDisplay = selectedEmp[f.k] || '';
    //         //     var toDisplay = v;
    //         //     // Resolve names for selects
    //         //     if(f.data && DATA[f.data]){
    //         //         var fromMatch = DATA[f.data].find(function(item){ return String(item.id) === String(fromDisplay); });
    //         //         if(fromMatch) fromDisplay = fromMatch.name;
    //         //         var toMatch = DATA[f.data].find(function(item){ return String(item.id) === String(v); });
    //         //         if(toMatch) toDisplay = toMatch.name;
    //         //     }
    //         //     out.push({k: f.k, label: f.label, from: selectedEmp[f.k], fromDisplay: fromDisplay, to: v, toDisplay: toDisplay});
    //         // }

    //         if(changed){
    //             var fromDisplay = selectedEmp[f.k] || '';
    //             var toDisplay = v;

    //             // 1. Resolve names for general selects (department, designation, shifts, etc.)
    //             if(f.data && DATA[f.data]){
    //                 var fromMatch = DATA[f.data].find(function(item){ return String(item.id) === String(fromDisplay); });
    //                 if(fromMatch) fromDisplay = fromMatch.name;
    //                 var toMatch = DATA[f.data].find(function(item){ return String(item.id) === String(v); });
    //                 if(toMatch) toDisplay = toMatch.name;
    //             }

    //             // 2. Put the company override here:
    //             if (f.k === 'company_id') {
    //                 fromDisplay = selectedEmp.company_name || fromDisplay;
    //                 var toMatch = DATA.companies.find(function(item){ 
    //                     return item.key === v || String(item.id) === String(v); 
    //                 });
    //                 if (toMatch) toDisplay = toMatch.name;
    //             }

    //             out.push({k: f.k, label: f.label, from: selectedEmp[f.k], fromDisplay: fromDisplay, to: v, toDisplay: toDisplay});
    //         }
    //     });
    //     return out;
    // }
    function getChanges(){
        if(!selectedEmp) return [];
        var out = [];
        FIELDS.forEach(function(f){
            var el = $('#to-'+f.k);
            var v = el.val() ? el.val().trim() : '';
            var changed = false;

            // Accurate change detection for company using key (e.g. SBU_1):
            if (f.k === 'company_id') {
                var curCompanyKey = selectedEmp.company_type + '_' + selectedEmp.company_id;
                changed = v !== '' && v !== curCompanyKey;
            } else {
                changed = v !== '' && v !== String(selectedEmp[f.k] || '');
            }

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
        var changes = getChanges();
        var eff = $('#effDate').val(), act = $('#actDate').val();
        var has = function(k){ return changes.some(function(c){return c.k===k;}); };

        var problem = '';
        if(selectedEmp && changes.length){
            if(has('company_id') && !has('emp_code')) problem = 'Company changes — please enter the new employee code.';
            else if(!eff) problem = 'Set the transfer effective date.';
            else if(!act) problem = 'Set the date the portal should apply the transfer.';
        }
        var immediate = act && act <= today();

        $('#changeCount').text(changes.length === 1 ? '1 change' : changes.length + ' changes');
        if(changes.length) $('#emptyMsg').hide(); else $('#emptyMsg').show();

        var cHtml = '';
        changes.forEach(function(c){
            cHtml += '<div class="change-chip"><div class="ck">'+c.label+'</div><div class="cf">'+c.fromDisplay+'</div><div class="ct">'+c.toDisplay+'</div></div>';
        });
        $('#changesList').html(cHtml);

        $('#effLabel').text(fmtDate(eff));
        $('#actLabel').text(fmtDate(act));
        $('#actHint').text(!act ? 'Reporting lines, attendance and payroll switch on this date.'
            : immediate ? 'The transfer applies as soon as you save.'
            : 'The transfer stays scheduled until '+fmtDate(act)+'. You can edit or cancel it before then.');

        if(problem){ $('#problemMsg').text(problem).show(); } else { $('#problemMsg').hide(); }

        $('#saveBtn').text(immediate ? 'Save and apply now' : 'Schedule transfer');
        $('#saveBtn').prop('disabled', !selectedEmp || !changes.length || !!problem || isSaved);

        if(isSaved){
            $('#savedMsg').html('<b>Transfer saved</b><br>' + (immediate ? selectedEmp.full_name + ' has been transferred.' : selectedEmp.full_name + ' will be transferred on '+fmtDate(act)+'.')).show();
        } else {
            $('#savedMsg').hide();
        }
    }

    $('#effDate, #actDate').on('input change', function(){ isSaved = false; updateSummary(); });
    $('#actToday').click(function(){ $('#actDate').val(today()); isSaved = false; updateSummary(); });
    $('#actSame').click(function(){ $('#actDate').val($('#effDate').val()); isSaved = false; updateSummary(); });

    $('#resetBtn').click(function(){
        $('#effDate').val(''); $('#actDate').val(''); isSaved = false;
        if(selectedEmp) renderDetailRows();
        updateSummary();
    });

    // ===== SAVE =====
    $('#saveBtn').click(function(){
        var changes = getChanges();
        // Transform company key into both company_id and company_type
        var changesPayload = [];
        changes.forEach(function(c){
            if (c.k === 'company_id') {
                var comp = DATA.companies.find(function(item){ return item.key === c.to; });
                if (comp) {
                    changesPayload.push({field_name: 'company_id', from_value: String(selectedEmp.company_id), to_value: String(comp.id)});
                    changesPayload.push({field_name: 'company_type', from_value: String(selectedEmp.company_type), to_value: comp.type});
                }
            } else {
                changesPayload.push({field_name: c.k, from_value: String(c.from || ''), to_value: c.to});
            }
        });
        var payload = {
            _token: CSRF,
            emp_id: selectedEmp.id,
            effective_date: $('#effDate').val(),
            action_date: $('#actDate').val(),
            // changes: changes.map(function(c){ return {field_name: c.k, from_value: String(c.from || ''), to_value: c.to}; })
            changes: changesPayload
        };

        $.ajax({
            url: '{{ route("transfer.store") }}',
            type: 'POST',
            data: JSON.stringify(payload),
            contentType: 'application/json',
            headers: {'X-CSRF-TOKEN': CSRF},
            success: function(res){
                // if(res.types === 's'){
                //     isSaved = true;
                //     updateSummary();
                //     iziToast.success({message: res.messege, position: 'topRight'});
                // } else {
                //     iziToast.error({message: res.messege, position: 'topRight'});
                // }

                if(res.types === 's'){
                    isSaved = true;
                    updateSummary();
                    iziToast.success({message: res.messege, position: 'topRight'});
                    // Reload the history table
                    if (historyTable) {
                        historyTable.ajax.reload();
                    }
                    // Close modal and reset form after 1.2s
                    setTimeout(function(){
                        $('#newTransferModal').modal('hide');
                        $('#resetBtn').click();
                        $('#changeEmpBtn').click();
                    }, 1200);
                } else {
                    iziToast.error({message: res.messege, position: 'topRight'});
                }
            },
            error: function(xhr){
                var msg = 'Failed to save transfer.';
                if(xhr.responseJSON && xhr.responseJSON.messege) msg = xhr.responseJSON.messege;
                iziToast.error({message: msg, position: 'topRight'});
            }
        });
    });

    // ===== HISTORY TABLE =====
    var historyTable;
    function loadHistory(){
        if(historyTable){ historyTable.ajax.reload(); return; }
        historyTable = $('#transferTable').DataTable({
            ajax: {url: '{{ route("transfer.data") }}', dataSrc: 'data'},
            columns: [
                {
                    data: null, 
                    className: 'all',
                    responsivePriority: 2,
                    render: function(d){ 
                        // console.log('rendering employee column for', d);
                        var codeAndCompany = d.emp_code ? d.emp_code : '';
                        if (d.company_name) {
                            codeAndCompany += ' | ' + d.company_name;
                        }
                        return '<div style="font-weight:600; font-size:14px;">' + (d.emp_name || '—') + '</div>' +
                               '<div style="font-size:12px; color:#667eea; margin-top:2px;">' + codeAndCompany + '</div>'; 
                    }
                },
                {
                    data: 'changes',
                    className: 'changes-col',
                    render: function(data){
                        if (!data) return '<span style="color:#a0aec0">—</span>';
                        // Split comma-separated changes and show each on its own line:
                        var items = data.split(', ');
                        return items.map(function(item){
                            return '<div style="font-size:13px; line-height:1.45; margin-bottom:4px;">• ' + item + '</div>';
                        }).join('');
                }
                },
                {data: 'effective_date'},
                {data: 'action_date'},
                {
                    data: null, 
                    render: function(d){
                        var cls = d.status==='Scheduled'?'badge-scheduled':d.status==='Applied'?'badge-applied':'badge-cancelled';
                        return '<span class="badge-status '+cls+'">'+d.status+'</span>';
                    }
                },
                {
                    data: null, 
                    className: 'all text-center',
                    responsivePriority: 1, // Highest priority: never hidden
                    orderable: false,
                    render: function(d){
                        if(d.status==='Scheduled') {
                            return '<button class="btn-transfer danger cancel-btn" data-id="'+d.id+'">Cancel</button>';
                        }
                        // if(d.status === 'Scheduled') {
                        //     return '<button type="button" class="btn-hover-sm color-11 hvr-grow cancel-btn" data-id="' + d.id + '" style="font-size:12px; padding:4px 10px;">' +
                        //                '<i class="fa fa-times me-1"></i>' +
                        //            '</button>';
                        // }
                        return '<span style="color:#a0aec0">—</span>';
                    }
                }
            ],
            order: [[2, 'desc']],
            responsive: true
        });
    }

    // Cancel handler
    $(document).on('click', '.cancel-btn', function(){
        var id = $(this).data('id');
        if(!confirm('Are you sure you want to cancel this transfer?')) return;
        $.ajax({
            url: '/transfer/cancel/'+id,
            type: 'POST',
            headers: {'X-CSRF-TOKEN': CSRF},
            success: function(res){
                if(res.types === 's'){
                    iziToast.success({message: res.messege, position: 'topRight'});
                    historyTable.ajax.reload();
                } else {
                    iziToast.error({message: res.messege, position: 'topRight'});
                }
            }
        });
    });

    
    // Make Status Filter searchable
    $('#filterStatus').select2({
        placeholder: "All statuses",
        allowClear: true,
        width: '100%'
    });
    // Make sure change event triggers DataTables filter
    $('#filterStatus').on('change', function(){
        if(historyTable) {
            historyTable.column(4).search($(this).val()).draw();
        }
    });
    // $('#filterStatus').change(function(){
    //     if(historyTable) historyTable.column(4).search($(this).val()).draw();
    // });
    $('#filterSearch').on('input', function(){
        if(historyTable) historyTable.search($(this).val()).draw();
    });

    // Auto-generate employee code when Company is changed
    $(document).on('change', '#to-company_id', function() {
        var selectedKey = $(this).val(); 
        var curCompanyKey = selectedEmp ? (selectedEmp.company_type + '_' + selectedEmp.company_id) : '';

        // If company is unselected or set back to original, clear the new code
        if (!selectedKey || selectedKey === curCompanyKey) {
            $('#to-emp_code').val('').trigger('input');
            return;
        }

        var company = DATA.companies.find(function(c) { return c.key === selectedKey; });
        // console.log('Selected company:', company);
        if (company) {
            $.ajax({
                url: '{{ route("transfer.get-next-emp-code") }}',
                type: 'GET',
                data: {
                    company_type: company.type,
                    company_id: company.id,
                    code: company.code
                },
                success: function(res) {
                    if (res && res.code) {
                        // Populate employee code and trigger input to update summary
                        $('#to-emp_code').val(res.code).trigger('input');
                    }
                }
            });
        }
    });
});
</script>
@endsection