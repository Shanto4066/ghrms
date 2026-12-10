@extends('../layout/' . $layout)

@section('subhead')
    <title>Salary Process</title>
@endsection


@section('subcontent')
    @push('css')
        <!-- Existing Select2 styles — kept as-is -->
        <style>
            .select2 {
                width: 100% !important;
                padding: 0;
            }

            .select2-container--default .select2-selection--single {
                background-color: #fff;
                border: 1px solid #aaa;
                border-radius: 4px;
                height: 37px;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 34px;
                position: absolute;
                top: 1px;
                right: 1px;
                width: 20px;
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                color: #444;
                line-height: 36px;
            }

            @if ($dark_mode == 1)
                <style>
                    .select2-container--default .select2-selection--single {
                        background-color: #232a3b;
                    }

                    .select2-search {
                        background-color: #313a55;
                    }

                    .select2-search input {
                        background-color: #313a55;
                    }

                    .select2-results {
                        background-color: #313a55;
                    }

                    .select2-selection {
                        border-color: green;
                    }

                    .select2-container--default .select2-selection--single .select2-selection__rendered {
                        color: #f6f7f8 !important;
                        line-height: 28px;
                        outline: none;
                    }

                    .form-label-group.in-border select~label {
                        left: calc(var(--input-padding-x)/10);
                        top: var(--top-position-in-border);
                        height: auto;
                        color: #dad6d6;
                    }

                    .form-label-group.in-border input~label {
                        left: calc(var(--input-padding-x)/10);
                        top: var(--top-position-in-border);
                        height: auto;
                        color: #dad6d6;
                    }

                    .form-label-group.in-border label::after {
                        display: block;
                        position: absolute;
                        height: 4px;
                        top: 50%;
                        left: .7em;
                        right: 100rem;
                        z-index: -1;
                        visibility: hidden;
                    }

                    .select2-container--default .select2-selection--single {
                        border: 0px solid #aaa !important;
                        border-radius: 4px;
                    }
                </style>
            @endif
        </style>

        <!-- Payroll Process design CSS (adapted from demo) -->
        <style>
            :root {
                --brand: #34318f;
                --brand-2: #1f3aa3;
                --link: #2b2f9e;
                --muted: #5a5f7d;
                --line: #e1e4ef;
                --ink: #1b1f3b;
                --ok: #1f7a45;
                --bad: #a12a2a;
            }

            .pcols {
                display: flex;
                flex-wrap: wrap;
                gap: 20px;
                align-items: flex-start;
            }

            .pmain {
                flex: 999 1 560px;
                min-width: 0;
                display: flex;
                flex-direction: column;
                gap: 20px;
            }

            .card.pstep,
            .card.psum {
                border: 0;
                border-radius: 14px;
                padding: 22px 24px;
                gap: 16px;
                background: #fff;
                border: 1px solid var(--line);
            }

            .psum {
                flex: 1 1 320px;
                max-width: 400px;
                position: sticky;
                top: 20px;
            }

            .steph {
                display: flex;
                align-items: center;
                gap: 12px;
                font-size: 17px;
                font-weight: 700;
                margin: 0;
            }

            .stepn {
                width: 28px;
                height: 28px;
                border-radius: 50%;
                background: var(--brand);
                color: #fff;
                font-size: 14px;
                font-weight: 700;
                display: grid;
                place-items: center;
                flex: none;
            }

            .steprow {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                flex-wrap: wrap;
            }

            .ptypes {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                gap: 12px;
            }

            .ptype {
                position: relative;
                display: flex;
                gap: 14px;
                align-items: flex-start;
                padding: 16px;
                border: 1.5px solid #d3d7e6;
                border-radius: 12px;
                cursor: pointer;
                background: #fff;
            }

            .ptype:hover {
                border-color: #9ea3d6;
            }

            .ptype input {
                position: absolute;
                opacity: 0;
                pointer-events: none;
            }

            .ptype:has(input:checked) {
                border-color: var(--brand);
                background: #f3f3fd;
                box-shadow: inset 0 0 0 1px var(--brand);
            }

            .ptype:has(input:focus-visible) {
                outline: 2px solid var(--link);
                outline-offset: 2px;
            }

            .ptype:has(input:disabled) {
                cursor: not-allowed;
                opacity: .7;
            }

            .pticon {
                width: 44px;
                height: 44px;
                border-radius: 10px;
                background: #e6e6f7;
                color: var(--brand);
                display: grid;
                place-items: center;
                flex: none;
            }

            .ptype:has(input:checked) .pticon {
                background: var(--brand);
                color: #fff;
            }

            .ptname {
                display: block;
                font-size: 16px;
                font-weight: 700;
            }

            .ptdesc {
                display: block;
                font-size: 13px;
                color: var(--muted);
                margin-top: 2px;
            }

            .pfields,
            .ptools {
                display: flex;
                flex-wrap: wrap;
                gap: 14px;
            }

            .pfields .field,
            .ptools .field {
                flex: 1 1 200px;
                max-width: 320px;
                display: flex;
                flex-direction: column;
                gap: 6px;
                font-size: 12px;
                font-weight: 500;
                color: var(--muted);
            }

            .pfields .field select,
            .pfields .field input,
            .ptools .field select,
            .ptools .field input,
            .ptools .field input[type=search] {
                height: 42px;
                border: 1px solid #c9cde0;
                border-radius: 8px;
                padding: 0 10px;
                background: #fff;
                color: var(--ink);
                font-weight: 400;
                font-size: 14px;
                min-width: 0;
            }

            .ptools .field {
                max-width: none;
            }

            .ptools .field .select2-container--default .select2-selection--single {
                height: 42px;
                border: 1px solid #c9cde0;
                border-radius: 8px;
                background: #fff;
                box-sizing: border-box;
            }

            .ptools .field .select2-container--default
            .select2-selection--single .select2-selection__rendered {
                color: var(--ink);
                font-size: 14px;
                line-height: 40px;
                padding-left: 10px;
                padding-right: 30px;
            }

            .ptools .field .select2-container--default
            .select2-selection--single .select2-selection__arrow {
                height: 40px;
                right: 8px;
            }

            .plist {
                border: 1px solid var(--line);
                border-radius: 10px;
                overflow: hidden;
            }

            .prow {
                display: grid;
                grid-template-columns: 22px minmax(0, 1fr) 90px minmax(170px, 220px);
                gap: 14px;
                align-items: center;
                padding: 12px 16px;
                border-top: 1px solid #eceef5;
                font-size: 14px;
                cursor: pointer;
            }

            .prow input {
                width: 18px;
                height: 18px;
                accent-color: var(--brand);
            }

            .prow.phead {
                background: #f7f8fc;
                color: #4a4f6d;
                font-size: 13px;
                font-weight: 500;
                border-top: 0;
                cursor: default;
            }

            #pRows .prow:hover {
                background: #f7f8fc;
            }

            .prow.on {
                background: #f3f3fd;
            }

            .prow.locked {
                cursor: default;
                color: #6a6f8c;
            }

            .pname {
                font-weight: 500;
                min-width: 0;
            }

            .pst {
                display: inline-block;
                font-size: 12px;
                font-weight: 500;
                padding: 3px 9px;
                border-radius: 999px;
                color: #fff;
            }

            .pst.none {
                background: #eef0f7;
                color: #4a4f6d;
            }

            .pst.processed {
                background: #fff1db;
                color: #8a4300;
            }

            .pst.returned {
                background: #fde8e8;
                color: #9b1c1c;
            }

            .pst.rejected {
                background: #fde8e8;
                color: #9b1c1c;
            }

            .pst.loading,
            .pst.unavailable,
            .pst.choose_month,
            .pst.choose_bonus {
                background: #eef0f7;
                color: #4a4f6d;
            }

            .pst.approved {
                background: #e3f4ea;
                color: #17633a;
            }

            .pnote {
                display: block;
                font-size: 12px;
                color: #6a6f8c;
                margin-top: 3px;
            }

            .pill {
                display: inline-block;
                font-size: 11px;
                font-weight: 500;
                padding: 2px 8px;
                border-radius: 999px;
                background: #eef0f7;
                color: #4a4f6d;
                margin-left: 6px;
            }

            #pSummary {
                display: flex;
                flex-direction: column;
                gap: 14px;
            }

            .psub {
                margin: 0;
                color: var(--muted);
                font-size: 14px;
            }

            .pempty {
                border: 1.5px dashed #c9cde0;
                border-radius: 10px;
                padding: 22px 18px;
                color: var(--muted);
                font-size: 14px;
                text-align: center;
            }

            .psel {
                list-style: none;
                margin: 0;
                padding: 0;
                display: flex;
                flex-direction: column;
                gap: 6px;
                max-height: 280px;
                overflow: auto;
            }

            .psel li {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 8px;
                padding: 8px 10px;
                background: #f7f8fc;
                border-radius: 8px;
                font-size: 14px;
            }

            .px {
                width: 32px;
                height: 32px;
                border: 0;
                border-radius: 6px;
                background: transparent;
                color: #9b1c1c;
                cursor: pointer;
                display: grid;
                place-items: center;
                flex: none;
            }

            .px:hover {
                background: #fde8e8;
            }

            .pwarn {
                background: #fff6e5;
                border-radius: 10px;
                padding: 12px 14px;
                font-size: 13px;
                color: #6b4a00;
                display: flex;
                flex-direction: column;
                gap: 8px;
            }

            .pwarn p {
                margin: 0;
            }

            .pgo {
                height: 46px;
                font-size: 15px;
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
            }

            a.btn-primary.pgo {
                color: #fff;
            }

            .ptotal {
                font-size: 20px;
                font-weight: 700;
            }

            .ptotal .num {
                font-size: 20px;
            }

            .ptotsub {
                display: block;
                font-size: 13px;
                font-weight: 400;
                color: var(--muted);
                margin-top: 2px;
            }

            @media (max-width: 640px) {
                .psum {
                    position: static;
                    max-width: none;
                }

                .prow {
                    grid-template-columns: 22px minmax(0, 1fr) 60px;
                }

                .prow > span:last-child {
                    grid-column: 2 / -1;
                }
            }
        </style>
    @endpush

    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Payroll Process</h2>
    </div>

    <div class="pcols">
        <!-- Left column: Steps 1 & 2 -->
        <div class="pmain">

            <!-- Step 1: What to process -->
            <section class="card pstep">
                <h2 class="steph"><span class="stepn" aria-hidden="true">1</span>What to process</h2>
                <div class="ptypes" role="radiogroup" aria-label="Payroll type">
                    <label class="ptype">
                        <input type="radio" name="process_type" value="Salary" checked>
                        <span class="pticon" aria-hidden="true"><i class="fa-solid fa-money-bill-wave"></i></span>
                        <span><span class="ptname">Salary</span><span class="ptdesc">Monthly pay from the salary structure, allowances and deductions</span></span>
                    </label>
                    <label class="ptype">
                        <input type="radio" name="process_type" value="Bonus">
                        <span class="pticon" aria-hidden="true"><i class="fa-solid fa-gift"></i></span>
                        <span><span class="ptname">Bonus</span><span class="ptdesc">Festival or special bonus, paid separately from salary</span></span>
                    </label>
                </div>
                <div class="pfields">
                    <div class="field">
                       <label for="pMonth">Payroll Month</label>
                       <select class="form-control select2" id="pMonth" name="pMonth">
                            <option value="">=Select Month=</option>
                        </select>
                    </div>

                    <div class="field" hidden id="bonus-type-group">
                        <label for="bonus_type">Bonus Type</label>
                        <select class="form-control select2" id="bonus_type" name="bonus_type">
                            <option value="">=Select Bonus Type=</option>
                            <option value="Eid al-Fitr">Eid al-Fitr</option>
                            <option value="Eid al-Adha">Eid al-Adha</option>
                            <option value="Special">Special</option>
                            <option value="Incentive">Incentive</option>
                        </select>
                    </div>
                    
                </div>
            </section>

            <!-- Step 2: Choose companies -->
            <section class="card pstep">
                <div class="steprow">
                    <h2 class="steph"><span class="stepn" aria-hidden="true">2</span>Choose companies</h2>
                    <div class="crumb" id="pCountShown">0 companies</div>
                </div>
                <div class="ptools">
                    <div class="field">
                        <label for="pType">Company Type</label>
                        <select class="form-control select2" id="pType" name="pType">
                            <option value="">=Select Company Type=</option>
                            <option value="BU">BU</option>
                            <option value="SBU">SBU</option>
                            <option value="BO">BO</option>
                        </select>
                    </div>
                    <!-- <label class="field">
                        Company Type
                        <select class="form-control select2" id="pType" name="pType">
                            <option value="">=Select Company Type=</option>
                            <option value="BU">BU</option>
                            <option value="SBU">SBU</option>
                            <option value="BO">BO</option>
                        </select>
                    </label> -->
                    <label class="field" style="flex:2 1 240px">
                        Find company
                        <input type="search" id="pSearch" placeholder="Company name">
                    </label>
                </div>
                <div class="plist" role="group" aria-label="Companies">
                    <label class="prow phead">
                        <input type="checkbox" id="pAll">
                        <span>Select all ready companies shown</span>
                        <span class="r">Employees</span>
                        <span class="r" id="pStatusHeader">Status</span>
                    </label>
                    <div id="pRows"></div>
                    <div class="empty" id="pEmpty" hidden>No company matches. Clear the search or choose another company type.</div>
                </div>
            </section>

        </div>

        <!-- Right column: Step 3 -->
        <aside class="card psum">
            <h2 class="steph"><span class="stepn" aria-hidden="true">3</span>Review and process</h2>
            <div id="pSummary"></div>
        </aside>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        // Generate payroll month options (last 12 months)
        function generateMonthOptions() {
            const months = [];
            const now = moment();
            for (let i = 0; i < 12; i++) {
                const m = moment(now).subtract(i, 'months');
                months.push({
                    value: m.format('YYYY-MM-01'),
                    label: m.format('MMM YYYY')
                });
            }
            return months;
        }

        const BUs = @json($BU);
        const SBUs = @json($SBU);
        const BRANDs = @json($BRAND);

        // Database status cache keyed by payroll run.
        // Values map prefixed company IDs (for example, BU-1) to DB status values.
        // A value may temporarily be 'loading' or null while a request is in flight or failed.
        const PSTATUS = {};

        const P_LABEL = {
            none: 'Not processed',
            processed: 'Processed',
            rejected: 'Rejected',
            approved: 'Approved',
            loading: 'Loading…',
            unavailable: 'Unavailable',
            choose_month: 'Select month',
            choose_bonus: 'Select bonus type'
        };

        const P_STATE = {
            type: 'Salary',
            month: '',
            bonus: '',
            ctype: '',
            q: '',
            sel: new Set(),
            confirm: false
        };

        function pKey() {
            return `${P_STATE.type}|${P_STATE.month}|${P_STATE.type === 'Bonus' ? P_STATE.bonus : ''}`;
        }

        function pStatusOf(companyId) {
            if (!P_STATE.month) return 'choose_month';
            if (P_STATE.type === 'Bonus' && !P_STATE.bonus) return 'choose_bonus';

            const statuses = PSTATUS[pKey()];
            if (statuses === 'loading') return 'loading';
            if (statuses === null) return 'unavailable';

            const databaseStatus = (statuses || {})[companyId];
            if (!databaseStatus) return 'none';

            return {
                Proccesed: 'processed',
                Approved: 'approved',
                Rejected: 'rejected'
            }[databaseStatus] || 'unavailable';
        }

        function payrollStatusesReady() {
            if (!P_STATE.month || (P_STATE.type === 'Bonus' && !P_STATE.bonus)) return false;
            const statuses = PSTATUS[pKey()];
            return typeof statuses === 'object' && statuses !== null;
        }

        function monthLabel(k) {
            return k ? moment(k).format('MMM YYYY') : k;
        }

        function runLabel() {
            return (P_STATE.type === 'Bonus' ? P_STATE.bonus : 'Salary') + ' for ' + monthLabel(P_STATE.month);
        }

        function updatePayrollStatusHeader() {
            $('#pStatusHeader').text(P_STATE.month ? 'Status (' + monthLabel(P_STATE.month) + ')' : 'Status');
        }

        function loadPayrollStatuses() {
            updatePayrollStatusHeader();

            const requestKey = pKey();
            if (!P_STATE.month || (P_STATE.type === 'Bonus' && !P_STATE.bonus)) {
                PSTATUS[requestKey] = {};
                renderCompanyList();
                return;
            }

            PSTATUS[requestKey] = 'loading';
            renderCompanyList();

            $.ajax({
                url: "{{ route('payroll.salary.process.status') }}",
                type: 'GET',
                data: {
                    process_date: P_STATE.month,
                    process_type: P_STATE.type,
                    bonus_type: P_STATE.type === 'Bonus' ? P_STATE.bonus : ''
                },
                success: function(response) {
                    PSTATUS[requestKey] = response.statuses || {};
                    if (requestKey === pKey()) renderCompanyList();
                },
                error: function(response) {
                    PSTATUS[requestKey] = null;
                    if (requestKey === pKey()) {
                        renderCompanyList();
                        const errorMessage = response.responseJSON && response.responseJSON.message;
                        message(errorMessage || 'Could not load payroll statuses.', '#FF0000', 'white', 'error', 'Error');
                    }
                }
            });
        }

        // Helper to prefix company IDs by type
        function prefixCompanyIds(data, prefix) {
            return data.map(function(item) {
                return {
                    id: prefix + '-' + item.id,
                    text: item.text,
                    empCount: item.total_emp_per_company
                };
            });
        }

        // Initialize month dropdown
        function initMonthDropdown() {
            const $month = $('#pMonth');
            $month.empty();
            $month.append('<option value="">=Select Month=</option>');
            generateMonthOptions().forEach(function(m) {
                $month.append('<option value="' + m.value + '">' + m.label + '</option>');
            });
        }

        // Render company list based on type + search
        function renderCompanyList() {
            const companyType = $('#pType').val();
            const search = $('#pSearch').val().trim().toLowerCase();
            const $rows = $('#pRows');
            const $empty = $('#pEmpty');
            const $count = $('#pCountShown');

            let companies = [];
            if (companyType === 'BU') {
                companies = prefixCompanyIds(BUs, 'BU');
            } else if (companyType === 'SBU') {
                companies = prefixCompanyIds(SBUs, 'SBU');
            } else if (companyType === 'BO') {
                companies = prefixCompanyIds(BRANDs, 'BRAND');
            }

            // Filter by search
            const shown = companies.filter(c =>
                !search || c.text.toLowerCase().includes(search)
            );

            // Only allow selection after the database statuses for this run load.
            const statusesReady = payrollStatusesReady();
            const ready = statusesReady ? shown.filter(c => pStatusOf(c.id) === 'none') : [];

            $empty.toggle(shown.length === 0);
            $count.text(shown.length + ' company' + (shown.length !== 1 ? 'ies' : ''));

            // Select all state
            const $pAll = $('#pAll');
            if (ready.length > 0) {
                $pAll.prop('disabled', false);
                $pAll.prop('checked', ready.every(c => P_STATE.sel.has(c.id)));
                $pAll.prop('indeterminate', ready.some(c => P_STATE.sel.has(c.id)) && !$pAll.prop('checked'));
            } else {
                $pAll.prop('disabled', true);
                $pAll.prop('checked', false);
                $pAll.prop('indeterminate', false);
            }

            // Remove selections that became approved
            if (statusesReady) {
                P_STATE.sel.forEach(id => {
                    if (pStatusOf(id) !== 'none') {
                        P_STATE.sel.delete(id);
                    }
                });
            }

            $rows.empty();
            shown.forEach(function(c) {
                const st = pStatusOf(c.id);
                const locked = st !== 'none';
                const on = P_STATE.sel.has(c.id);
                const empCount = c.empCount != null ? c.empCount : '—';

                var html =
                    '<label class="prow' + (on ? ' on' : '') + (locked ? ' locked' : '') + '">' +
                    '<input type="checkbox" data-pco="' + c.id + '" ' +
                    (on ? 'checked' : '') + ' ' +
                    (locked || !statusesReady ? 'disabled' : '') + '>' +
                    '<span class="pname">' + c.text +
                    (c.id.indexOf('-') > 0 ? ' <span class="pill">' + c.id.split('-')[0] + '</span>' : '') + '</span>' +
                    '<span class="r num">' + empCount + '</span>' +
                    '<span><span class="pst ' + st + '">' + P_LABEL[st] + '</span>' +
                    '</span>' +
                    '</label>';

                $rows.append(html);
            });

            renderProcessSummary();
        }

        // Render Step 3 summary
        function renderProcessSummary() {
            const $summary = $('#pSummary');
            const sel = [];
            P_STATE.sel.forEach(function(id) {
                // Resolve each selection by its own prefix, regardless of the
                // company type currently shown in Step 2.
                let allCompanies = [];
                if (id.startsWith('BU-')) allCompanies = prefixCompanyIds(BUs, 'BU');
                else if (id.startsWith('SBU-')) allCompanies = prefixCompanyIds(SBUs, 'SBU');
                else if (id.startsWith('BRAND-')) allCompanies = prefixCompanyIds(BRANDs, 'BRAND');
                const found = allCompanies.find(c => c.id === id);
                if (found) sel.push(found);
            });

            if (!sel.length) {
                $summary.html(
                    '<p class="psub">' + runLabel() + '</p>' +
                    '<div class="pempty">Pick one or more companies in step 2. You can process them all in one go.</div>'
                );
                $('#process_button').attr('hidden', 'hidden');
                return;
            }

            const known = sel.filter(c => c.empCount != null);
            const totalEmps = known.reduce(function(a, c) { return a + parseInt(c.empCount || 0); }, 0);
            const reprocess = sel.filter(c => pStatusOf(c.id) !== 'none');

            var summaryHtml =
                '<p class="psub">' + runLabel() + '</p>' +
                '<div class="ptotal"><span class="num">' + sel.length + '</span> compan' + (sel.length > 1 ? 'ies' : 'y') +
                '<span class="ptotsub">' +
                (known.length ? totalEmps + (totalEmps === 1 ? ' employee' : ' employees') : '') +
                (known.length < sel.length ? (known.length ? ', ' : '') + (sel.length - known.length) + ' with no employee count yet' : '') +
                '</span></div>' +
                '<ul class="psel">' +
                sel.map(function(c) {
                    var reprocessBadge = pStatusOf(c.id) !== 'none' ? ' <span class="pst processed" style="margin-left:6px">Reprocess</span>' : '';
                    return '<li><span>' + c.text + reprocessBadge + '</span>' +
                        '<button type="button" class="px" data-punsel="' + c.id + '" aria-label="Remove ' + c.text + '">&times;</button></li>';
                }).join('') +
                '</ul>';

            if (reprocess.length) {
                summaryHtml +=
                    '<div class="pwarn">' +
                    '<p>' + (reprocess.length === 1 ? reprocess[0].text + ' has' : reprocess.length + ' companies have') +
                    ' already been processed for this run. Processing again replaces those figures.</p>' +
                    '<label class="radio"><input type="checkbox" id="pConfirm" ' + (P_STATE.confirm ? 'checked' : '') +
                    '> Replace the processed figures</label>' +
                    '</div>';
            }

            summaryHtml +=
                '<button type="button" class="btn btn-primary pgo" id="pGo" ' +
                (reprocess.length && !P_STATE.confirm ? 'disabled' : '') +
                '>Process ' + sel.length + ' compan' + (sel.length > 1 ? 'ies' : 'y') + '</button>' +
                '<button type="button" class="link-btn" id="pClear">Clear selection</button>';

            $summary.html(summaryHtml);
        }

        // bu,sbu,Brand Select
        $(document).ready(function() {
            initMonthDropdown();

            $('#pMonth').select2({
                placeholder: "=Select Month="
            });
            $('#bonus_type').select2({
                placeholder: "=Select Bonus Type="
            });
            $('#pType').select2({
                placeholder: "=Select Company Type="
            }).on('change', function() {
                P_STATE.ctype = $(this).val();
                // P_STATE.sel.clear();
                P_STATE.confirm = false;
                renderCompanyList();
            });

            $('#pSearch').on('input', function() {
                P_STATE.q = $(this).val();
                renderCompanyList();
            });

            // Process type radio change
            $('input[name="process_type"]').on('change', function() {
                P_STATE.type = $(this).val();
                P_STATE.confirm = false;
                P_STATE.sel.clear();
                if ($(this).val() === 'Bonus') {
                    $('#bonus-type-group').prop('hidden', false);
                } else {
                    $('#bonus-type-group').prop('hidden', true);
                    P_STATE.bonus = '';
                    $('#bonus_type').val('').trigger('change.select2');
                }
                loadPayrollStatuses();
            });

            // Bonus type change
            $('#bonus_type').on('change', function() {
                P_STATE.bonus = $(this).val();
                P_STATE.confirm = false;
                P_STATE.sel.clear();
                loadPayrollStatuses();
            });

            // Month change
            $('#pMonth').on('change', function() {
                P_STATE.month = $(this).val();
                P_STATE.sel.clear();
                P_STATE.confirm = false;
                loadPayrollStatuses();
            });

            // Select all / deselect all
            $(document).on('change', '#pAll', function() {
                const companyType = $('#pType').val();
                const search = $('#pSearch').val().trim().toLowerCase();
                let companies = [];
                if (companyType === 'BU') companies = prefixCompanyIds(BUs, 'BU');
                else if (companyType === 'SBU') companies = prefixCompanyIds(SBUs, 'SBU');
                else if (companyType === 'BO') companies = prefixCompanyIds(BRANDs, 'BRAND');

                const ready = companies.filter(c =>
                    (!search || c.text.toLowerCase().includes(search)) &&
                    pStatusOf(c.id) === 'none'
                );

                if ($(this).prop('checked')) {
                    ready.forEach(c => P_STATE.sel.add(c.id));
                } else {
                    ready.forEach(c => P_STATE.sel.delete(c.id));
                }
                renderCompanyList();
            });

            // Individual company checkbox
            $(document).on('change', 'input[data-pco]', function() {
                const id = $(this).data('pco');
                if ($(this).prop('checked')) {
                    P_STATE.sel.add(id);
                } else {
                    P_STATE.sel.delete(id);
                }
                renderCompanyList();
            });

            // Remove from summary
            $(document).on('click', '[data-punsel]', function() {
                const id = $(this).data('punsel');
                P_STATE.sel.delete(id);
                renderCompanyList();
            });

            // Clear selection
            $(document).on('click', '#pClear', function() {
                P_STATE.sel.clear();
                P_STATE.confirm = false;
                renderCompanyList();
            });

            // Confirm reprocess
            $(document).on('change', '#pConfirm', function() {
                P_STATE.confirm = $(this).prop('checked');
                renderProcessSummary();
            });

            // Process button (from summary card)
            $(document).on('click', '#pGo', function() {
                processSalary();
            });

            loadPayrollStatuses();
        });

        function processSalary() {
            // Get process_type
            var process_type = $('input[name="process_type"]:checked').val();

            // Get bonus_type if Bonus
            var bonus_type = $('#bonus_type').val();

            // Get process_date from month selection
            var process_date = $('#pMonth').val();

            // Get company_type
            var company_type = $('#pType').val();

            // Validate
            if (!process_date) {
                message('Please select a payroll month', '#FF0000', 'white', 'error', 'Error');
                return;
            }
            if (!company_type) {
                message('Please select a company type', '#FF0000', 'white', 'error', 'Error');
                return;
            }
            if (process_type === 'Bonus' && !bonus_type) {
                message('Please select a bonus type', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            // Get selected companies
            var companies = [];
            P_STATE.sel.forEach(function(id) {
                var raw_id = id.replace(/^[A-Z\-]+/, '');
                var ctype = id.split('-')[0];
                var cname = '';
                // Find company name
                var allCompanies = [];
                if (ctype === 'BU') allCompanies = prefixCompanyIds(BUs, 'BU');
                else if (ctype === 'SBU') allCompanies = prefixCompanyIds(SBUs, 'SBU');
                else if (ctype === 'BO') allCompanies = prefixCompanyIds(BRANDs, 'BRAND');
                var found = allCompanies.find(c => c.id === id);
                if (found) cname = found.text;

                companies.push({
                    id: raw_id,
                    text: cname,
                    company_type: ctype === 'BRAND' ? 'BO' : ctype
                });
            });

            if (companies.length === 0) {
                message('Please select at least one company', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            // Send AJAX POST request
            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                },
                error: function(res) {
                    $("#llogo").removeClass("spinner");

                    const ErrowArray = res.responseJSON['message'];
                    const EE = res.responseJSON['exception'];
                    const msgs = ErrowArray.split(':');
                    if (EE == 'ErrorException') {
                        message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                    } else {
                        message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                    }
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                },
                url: "{{ route('SalaryProcess') }}",
                type: "POST",
                data: {
                    process_type: process_type,
                    bonus_type: bonus_type,
                    process_date: process_date,
                    company_type: company_type,
                    companies: companies,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.status) {
                        message(response.message, '#29912b', 'white', 'Success', 'Success');
                        P_STATE.sel.clear();
                        P_STATE.confirm = false;
                        loadPayrollStatuses();
                    } else {
                        message(response.message || 'Salary processing failed.', '#FF0000', 'white', 'error', 'Error');
                    }
                }
            });
        }
    </script>
@endsection
