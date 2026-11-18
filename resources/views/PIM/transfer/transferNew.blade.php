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
            color: #1e293b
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
                    <div class="row align-items-center py-2 px-3 border-bottom text-uppercase" style="font-size: 12px; font-weight: 600; color: #718096;">
                        <div class="col-md-2 col-12">Field</div>
                        <div class="col-md-4 col-12">From (current)</div>
                        <div class="col-md-4 col-10" style="color: #667eea;">To (leave as-is to keep)</div>
                        <div class="col-md-2 col-2 text-center"></div>
                    </div>
                    <div id="detailRows"></div>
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
        $('#empInfoCard, #datesCard, #detailsCard').hide();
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

            // html += '<div class="detail-row" id="row-'+f.k+'"><label>'+f.label+'</label>' +
            //     '<span class="cur">'+curDisplay+'</span>'+ctl+
            //     '<span><span class="badge-status badge-scheduled" id="flag-'+f.k+'" style="display:none">Changed</span></span></div>';

            html += '<div class="row align-items-center detail-row py-2 px-3" id="row-'+f.k+'">' +
                '<div class="col-md-2 col-12 mb-1 mb-md-0"><label class="mb-0 fw-medium text-dark" style="font-size:14px;">'+f.label+'</label></div>' +
                '<div class="col-md-4 col-12 mb-2 mb-md-0 text-truncate"><span class="cur text-muted" style="font-size:14px;">'+curDisplay+'</span></div>' +
                '<div class="col-md-4 col-10" style="min-width:0;">' + ctl + '</div>' +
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

    // ===== SUMMARY & VALIDATION =====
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
            }
        }
        // var immediate = act && act <= today();
        var immediate = actM && actM.isSameOrBefore(moment(), 'day');

        $('#changeCount').text(changes.length === 1 ? '1 change' : changes.length + ' changes');
        if(changes.length) $('#emptyMsg').hide(); else $('#emptyMsg').show();

        var cHtml = '';
        changes.forEach(function(c){
            cHtml += '<div class="change-chip"><div class="ck">'+c.label+'</div><div class="cf">'+c.fromDisplay+'</div><div class="ct">'+c.toDisplay+'</div></div>';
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
            updateSummary();
        } else {
            $('#effDate').val(''); 
            $('#actDate').val(''); 
            $('#sameAsEffDate').prop('checked', false);
            isSaved = false;
            if(selectedEmp) renderDetailRows();
            updateSummary();
        }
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
            // effective_date: $('#effDate').val(),
            // action_date: $('#actDate').val(),
            effective_date: $('#effDate').val() ? moment($('#effDate').val(), 'DD-MMM-YYYY').format('YYYY-MM-DD') : '',
            action_date: $('#actDate').val() ? moment($('#actDate').val(), 'DD-MMM-YYYY').format('YYYY-MM-DD') : '',
            changes: changesPayload
        };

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
                if(xhr.responseJSON && xhr.responseJSON.messege) msg = xhr.responseJSON.messege;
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
        updateSummary();
    }
});

</script>
@endsection
