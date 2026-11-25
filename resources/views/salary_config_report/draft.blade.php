@extends('../layout/' . $layout)

@section('subhead')
    <title>{{ $title }}</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        /* report header, same look as the printed report */
        .rpt-head {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 10px;
            border-bottom: 3px solid #34328f;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .rpt-org {
            font-size: 20px;
            font-weight: 700;
            color: #34328f;
        }

        .rpt-title {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-top: 2px;
        }

        .rpt-ref {
            text-align: right;
            font-size: 12px;
            color: #555;
        }

        .rpt-cards {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 16px;
        }

        .rpt-cards > div {
            border: 1px solid #d4d4e2;
            border-radius: 6px;
            padding: 8px 10px;
            text-align: center;
        }

        .rpt-cards span {
            display: block;
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .rpt-cards b {
            display: block;
            font-size: 17px;
            margin-top: 2px;
        }

        .rpt-cards .hl {
            background: #34328f;
            border-color: #34328f;
        }

        .rpt-cards .hl span,
        .rpt-cards .hl b {
            color: #fff;
        }

        .c-ok {
            color: #15803d;
        }

        .c-no {
            color: #b91c1c;
        }

        @media (max-width: 1200px) {
            .rpt-cards {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .rpt-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* report table */
        #ReportTable,
        .dataTables_scrollHead table,
        .dataTables_scrollFoot table {
            font-size: 13px;
        }

        #ReportTable td {
            white-space: normal;
            vertical-align: middle;
            padding: 7px 10px;
        }

        .dataTables_scrollHead thead th,
        #ReportTable thead th {
            background: #34328f !important;
            color: #fff !important;
            font-weight: 600;
            border-color: #4b49a8 !important;
            white-space: nowrap;
            vertical-align: middle;
        }

        /* Salary / Allowance / Deduction group header */
        .dataTables_scrollHead thead th.grp,
        #ReportTable thead th.grp {
            text-align: center;
            background: #2a2878 !important;
        }

        #ReportTable tbody tr:nth-child(even) td {
            background: #f7f7fb;
        }

        #ReportTable td.col-name {
            min-width: 170px;
            font-weight: 600;
        }

        #ReportTable td.col-company {
            min-width: 170px;
        }

        .num {
            text-align: right !important;
            white-space: nowrap !important;
        }

        .ded {
            color: #b91c1c;
        }

        .net {
            font-weight: 700;
        }

        /* group total columns */
        #ReportTable tbody td.gtot {
            background: #eeeef7 !important;
            font-weight: 600;
        }

        /* one line per paying company inside a cell */
        #ReportTable td.stk {
            padding: 0 !important;
        }

        #ReportTable .ln {
            height: 28px;
            line-height: 28px;
            padding: 0 10px;
            white-space: nowrap;
        }

        #ReportTable .ln + .ln {
            border-top: 1px dashed #c9c9d6;
        }

        /* lines of the other paying companies */
        #ReportTable .ln.other {
            color: #8a8aa0;
            font-style: italic;
        }

        #ReportTable .ln.co {
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .dataTables_scrollFoot tfoot td,
        #ReportTable tfoot td {
            font-weight: 700;
            background: #e8e8f3 !important;
            border-top: 2px solid #34328f !important;
            color: #34328f;
            white-space: nowrap;
        }

        .rpt-note {
            font-size: 12px;
            color: #666;
            margin-top: 8px;
        }

        #ReportTable td.col-desig {
            min-width: 150px;
        }

        /* serial number under each amount column header */
        .col-no {
            display: block;
            font-size: 11px;
            font-weight: 400;
            opacity: .8;
            margin-top: 1px;
        }

        /* payroll item code legend above the sheet */
        .code-legend {
            border: 1px solid #d4d4e2;
            border-left: 4px solid #34328f;
            border-radius: 6px;
            background: #fafafd;
            padding: 10px 14px;
            margin-bottom: 14px;
        }

        .code-legend .lg-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #34328f;
            margin-bottom: 6px;
        }

        .code-legend .lg-row {
            display: flex;
            align-items: baseline;
            gap: 10px;
            padding: 3px 0;
        }

        .code-legend .lg-row + .lg-row {
            border-top: 1px dashed #e0e0ec;
        }

        .code-legend .lg-type {
            flex: 0 0 80px;
            font-size: 12px;
            font-weight: 600;
            color: #555;
        }

        .code-legend .lg-items {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 18px;
            font-size: 12px;
        }

        .code-legend .lg-code {
            display: inline-block;
            min-width: 34px;
            padding: 0 6px;
            margin-right: 5px;
            border-radius: 3px;
            background: #34328f;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            text-align: center;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">{{ $title }}</h2>
    </div>

    <div class="intro-y box mb-2">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label for="company_type"><b>Company Type</b></label>
                        <select name="company_type" class="form-control form-control-sm select2 mt-1" id="company_type">
                            <option value="">Select one</option>
                            <option value="BU">BU</option>
                            <option value="SBU">SBU</option>
                            <option value="BO">BO</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="company_id"><b>Company</b></label>
                        <select name="company_id" class="form-control form-control-sm select2 mt-1" id="company_id">
                            <option value="">Select company type</option>
                        </select>
                    </div>

                    <div class="col-md-auto d-flex align-items-end mt-2 mt-md-0">
                        <button type="button" class="btn btn-primary text-nowrap" id="search"><i class="fa fa-search"></i>
                            &nbsp; Search</button>
                        <button type="button" class="btn btn-outline-primary text-nowrap ms-2" id="print" disabled
                            title="Search first to print the report"><i class="fa fa-print"></i> &nbsp; Print</button>
                        <button type="button" class="btn btn-outline-success text-nowrap ms-2" id="excel" disabled
                            title="Search first to download the report"><i class="fa fa-file-excel"></i> &nbsp; Excel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="box p-5" style="min-height: 450px;">
        {{-- header + summary, filled after a search --}}
        <div id="rpt-summary" style="display: none;">
            <div class="rpt-head">
                <div>
                    <div class="rpt-org" id="rpt-org"></div>
                    <div class="rpt-title">{{ strtoupper($title) }}</div>
                </div>
                <div class="rpt-ref">Company Type: <b id="rpt-type"></b></div>
            </div>

            <div class="rpt-cards">
                <div><span>Employees</span><b id="sum-emp">0</b></div>
                <div><span>Total Salary</span><b id="sum-salary">0.00</b></div>
                <div><span>Total Allowance</span><b id="sum-allowance">0.00</b></div>
                <div><span>Total Deduction</span><b class="c-no" id="sum-deduction">(0.00)</b></div>
                <div class="hl"><span>Net Payable</span><b id="sum-net">0.00</b></div>
            </div>
        </div>

        {{-- header / footer are built after a search: one column per payroll item --}}
        {{-- payroll item code => full name, filled after a search (Company wise Draft Payroll) --}}
        <div class="code-legend" id="code-legend" style="display: none;"></div>

        <table class="table table-bordered table-hover" id="ReportTable" width="100%"></table>

        <div class="rpt-note" id="rpt-note" style="display: none;">
            Only employees with a configured salary are shown.
            @if ($perEmployee)
                One line per paying company: when the salary is split, the other companies' lines are shown in
                <i style="color:#8a8aa0">grey italic</i> under the selected company's line.
                Summary cards and Grand Total are for the selected company only.
            @else
                Amounts are the part of the salary paid by the selected company.
            @endif
            Net Payable = Salary + Allowance &minus; Deduction. Amounts are in BDT. Hover an amount to see its policy
            (percentage / flat).
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        const companies = {
            BU: @json($BU),
            SBU: @json($SBU),
            BO: @json($BRAND),
        };

        var GROUPS = [
            { type: 1, name: 'Salary', key: 'salary' },
            { type: 2, name: 'Allowance', key: 'allowance' },
            { type: 3, name: 'Deduction', key: 'deduction' },
        ];

        // Per Employee report: every paying company of an employee gets a line (with Gross / Paying Company columns);
        // otherwise only the selected company's part of the salary is shown
        const PER_EMPLOYEE = @json((bool) $perEmployee);
        const TITLE = @json($title);

        // fixed columns before the amount columns: SL, Emp Code, Name, Company,
        // then Gross + Paying Company (Per Employee) or Designation
        var FIXED = 6;

        $(document).ready(function() {
            $('.select2').select2();

            // fill Company dropdown based on Company Type
            $('#company_type').on('change', function() {
                var company_type = $(this).val();
                $('#company_id').empty();
                $('#company_id').select2({
                    placeholder: company_type ? '=Select ' + company_type + '=' : 'Select company type',
                    data: companies[company_type] || [],
                    allowClear: true,
                });
                $('#company_id').val('').trigger('change');
            });

            $('#search').on('click', function() {
                var company_type = $('#company_type').val();
                var company_id = $('#company_id').val();

                if (!company_type) {
                    message('Please select company type', '#FF0000', 'white', 'error', 'Error');
                    $('#company_type').focus();
                    return false;
                }
                if (!company_id) {
                    message('Please select company', '#FF0000', 'white', 'error', 'Error');
                    $('#company_id').focus();
                    return false;
                }

                $.ajax({
                    url: "{{ route('salaryConfig.draftReport.data') }}",
                    type: 'GET',
                    data: {
                        company_type: company_type,
                        company_id: company_id,
                        only_selected: PER_EMPLOYEE ? 0 : 1,
                    },
                    success: function(res) {
                        if ($.fn.DataTable.isDataTable('#ReportTable')) {
                            $('#ReportTable').DataTable().destroy();
                        }

                        var groups = makeGroups(res.columns || []);
                        var lineCols = makeLineCols(groups);
                        $('#ReportTable').empty().html(tableHead(groups) + '<tbody></tbody>' + tableFoot(lineCols));
                        var legend = PER_EMPLOYEE ? '' : legendHtml(groups);
                        $('#code-legend').html(legend).toggle(!!legend);

                        // employee level money cell: number for sorting, formatted text for display
                        var amountCol = function(get) {
                            return {
                                data: null,
                                className: 'num',
                                searchable: false,
                                render: function(val, type, row) {
                                    var v = get(row);
                                    if (type !== 'display') return v === null ? -1 : v;
                                    return v === null ? '-' : money(v);
                                }
                            };
                        };

                        // one line per paying company; sorts by the selected company's amount
                        var stackCol = function(lc) {
                            return {
                                data: null,
                                className: 'stk num' + (lc.gtot ? ' gtot' : '') + (lc.net ? ' net' : ''),
                                searchable: false,
                                render: function(val, type, row) {
                                    if (type !== 'display') {
                                        var s = selectedCo(row);
                                        var v = s ? lc.get(s) : null;
                                        return v === null || v === undefined ? -1 : v;
                                    }
                                    return linesHtml(row, function(c) {
                                        var v = lc.get(c);
                                        var pol = lc.policy ? lc.policy(c) : '';
                                        return {
                                            html: fmtAmt(v, lc.ded),
                                            cls: lc.ded && v ? 'ded' : '',
                                            title: pol,
                                        };
                                    });
                                }
                            };
                        };

                        var columns = [
                            { data: null, orderable: false, searchable: false, className: 'text-center', defaultContent: '' },
                            { data: 'emp_code', className: 'text-nowrap', defaultContent: '-' },
                            { data: 'employee_name', className: 'col-name' },
                            { data: 'company', className: 'col-company' },
                        ].concat(!PER_EMPLOYEE ? [
                            { data: 'designation', className: 'col-desig', defaultContent: '-' },
                            {
                                data: null,
                                className: 'text-center text-nowrap',
                                render: function(val, type, row) { return payMode(row); }
                            },
                        ] : [
                            amountCol(function(r) { return r.gross_salary; }),
                            {
                                data: null,
                                className: 'stk',
                                render: function(val, type, row) {
                                    if (type !== 'display') {
                                        return (row.companies || []).map(function(c) { return c.name; }).join(' ');
                                    }
                                    return linesHtml(row, function(c) {
                                        return { html: esc(c.name), cls: 'co', title: c.name + ' (' + c.type + ')' };
                                    });
                                }
                            },
                        ]).concat(lineCols.map(stackCol));

                        var table = $('#ReportTable').DataTable({
                            data: res.data,
                            columns: columns,
                            pageLength: 50,
                            scrollX: true,
                            order: [[2, 'asc']],
                            // summary cards + grand total (selected company) follow the search box filter
                            footerCallback: function() {
                                var api = this.api();
                                var rows = api.rows({ search: 'applied' }).data().toArray();
                                var t = summarize(rows);
                                if (PER_EMPLOYEE) $(api.column(4).footer()).html(money(t.gross));
                                lineCols.forEach(function(lc, i) {
                                    $(api.column(FIXED + i).footer()).html(fmtAmt(sumSelected(rows, lc), lc.ded));
                                });

                                $('#sum-emp').text(t.count);
                                $('#sum-salary').text(money(t.salary));
                                $('#sum-allowance').text(money(t.allowance));
                                $('#sum-deduction').text('(' + money(t.deduction) + ')');
                                $('#sum-net').text(money(t.net));
                            },
                        });

                        $('#rpt-org').text($('#company_id option:selected').text());
                        $('#rpt-type').text(company_type);
                        $('#rpt-summary, #rpt-note').show();

                        // serial number follows the current sort/search order
                        table.on('order.dt search.dt', function() {
                            table.column(0, { search: 'applied', order: 'applied' }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        }).draw();

                        // remember what was searched, for the print / Excel
                        reportCtx = {
                            table: table,
                            groups: groups,
                            lineCols: lineCols,
                            companyType: company_type,
                            companyName: $('#company_id option:selected').text(),
                        };
                        $('#print').prop('disabled', false).attr('title', 'Print report');

                        // hidden DataTables Excel button, triggered by #excel
                        new $.fn.dataTable.Buttons(table, {
                            buttons: [{
                                extend: 'excelHtml5',
                                footer: true,
                                title: TITLE,
                                filename: function() { return excelFileName(); },
                                messageTop: function() { return excelMessageTop(); },
                                customizeData: excelCustomizeData,
                            }]
                        });
                        $('#excel').prop('disabled', false).attr('title', 'Download report as Excel');
                    },
                    error: function() {
                        message('Failed to load report', '#FF0000', 'white', 'error', 'Error');
                    }
                });
            });

            $('#print').on('click', printReport);

            $('#excel').on('click', function() {
                if (!reportCtx) return;
                if (!reportCtx.table.rows({ search: 'applied' }).count()) {
                    message('No data to export', '#FF0000', 'white', 'error', 'Error');
                    return;
                }
                reportCtx.table.button('.buttons-excel').trigger();
            });
        });

        var reportCtx = null;

        // item columns per payroll type, in the server order
        function makeGroups(columns) {
            return GROUPS.map(function(g) {
                return {
                    type: g.type,
                    name: g.name,
                    key: g.key,
                    items: columns.filter(function(c) { return c.type === g.type; }),
                };
            });
        }

        // amount columns after the fixed ones: items + group total per type, then Net Payable
        function makeLineCols(groups) {
            var cols = [];
            groups.forEach(function(g) {
                var ded = g.type === 3;
                g.items.forEach(function(it) {
                    cols.push({
                        title: it.name,
                        ded: ded,
                        get: function(c) { return c.amounts[it.key] ? c.amounts[it.key].amount : null; },
                        policy: function(c) { return c.amounts[it.key] ? c.amounts[it.key].policy : ''; },
                    });
                });
                cols.push({
                    title: 'Total ' + g.name,
                    ded: ded,
                    gtot: true,
                    get: function(c) { return c[g.key]; },
                });
            });
            cols.push({ title: 'Net Payable', net: true, get: function(c) { return c.net; } });
            return cols;
        }

        function tableHead(groups) {
            var fixed = ['<th class="text-center">SL</th>', '<th>Emp Code</th>', '<th>Employee Name</th>', '<th>Company</th>']
                .concat(PER_EMPLOYEE ? ['<th class="num">Gross Salary</th>', '<th>Paying Company</th>']
                    : ['<th>Designation</th>', '<th class="text-center">Pay Mode</th>']);
            // Payroll info: amount columns numbered 1, 2, 3 ... (Net Payable not numbered)
            var no = 0;
            var colNo = function() { return PER_EMPLOYEE ? '' : '<span class="col-no">' + (++no) + '</span>'; };
            var top = fixed.map(function(th) { return th.replace('<th', '<th rowspan="2"'); }).join('');
            var sub = '';
            groups.forEach(function(g) {
                top += '<th class="grp" colspan="' + (g.items.length + 1) + '">' + esc(g.name) + '</th>';
                g.items.forEach(function(it) {
                    sub += '<th class="num" title="' + esc(it.full_name || it.name) + '">' + esc(it.name) + colNo() + '</th>';
                });
                sub += '<th class="num">Total ' + esc(g.name) + colNo() + '</th>';
            });
            top += '<th rowspan="2" class="num">Net Payable</th>';
            return '<thead><tr>' + top + '</tr><tr>' + sub + '</tr></thead>';
        }

        function tableFoot(lineCols) {
            var tds = '<td></td><td></td><td>Grand Total</td><td></td>' +
                (PER_EMPLOYEE ? '<td class="num"></td><td></td>' : '<td></td><td></td>');
            lineCols.forEach(function(lc) { tds += '<td class="num' + (lc.ded ? ' ded' : '') + '"></td>'; });
            return '<tfoot><tr>' + tds + '</tr></tfoot>';
        }

        // code => full name of every item column, one line per payroll type (screen and print)
        function legendHtml(groups) {
            var rows = groups.map(function(g) {
                var items = g.items.filter(function(it) { return it.full_name && it.full_name !== it.name; });
                if (!items.length) return '';
                return '<div class="lg-row"><div class="lg-type">' + esc(g.name) + '</div><div class="lg-items">' +
                    items.map(function(it) {
                        return '<span><span class="lg-code">' + esc(it.name) + '</span>' + esc(it.full_name) + '</span>';
                    }).join('') + '</div></div>';
            }).join('');
            return rows ? '<div class="lg-title">Payroll Item Codes</div>' + rows : '';
        }

        function selectedCo(r) {
            return (r.companies || []).filter(function(c) { return c.selected; })[0] || null;
        }

        // pay mode of the selected company's part (Cash / Bank / Cheque)
        function payMode(r) {
            var s = selectedCo(r);
            return s && s.pay_mode ? s.pay_mode : '-';
        }

        // cell content: one line per paying company (selected company first)
        function linesHtml(r, cell) {
            if (!r.companies || !r.companies.length) return '<div class="ln">-</div>';
            return r.companies.map(function(c) {
                var x = cell(c);
                var cls = 'ln' + (c.selected ? '' : ' other') + (x.cls ? ' ' + x.cls : '');
                return '<div class="' + cls + '"' + (x.title ? ' title="' + esc(x.title) + '"' : '') + '>' + x.html + '</div>';
            }).join('');
        }

        function fmtAmt(v, ded) {
            if (v === null || v === undefined) return '-';
            return ded ? '(' + money(v) + ')' : money(v);
        }

        function sumSelected(rows, lc) {
            return rows.reduce(function(sum, r) {
                var s = selectedCo(r);
                return sum + (s ? Number(lc.get(s) || 0) : 0);
            }, 0);
        }

        function esc(s) {
            return String(s === null || s === undefined ? '' : s)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function money(n) {
            return Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        // net paid by the selected company, null when not configured
        function rowNet(r) {
            var b = r.breakdown;
            return b ? b.salary + b.allowance - b.deduction : null;
        }

        // totals of the selected company
        function summarize(rows) {
            var t = { count: rows.length, configured: 0, gross: 0, salary: 0, allowance: 0, deduction: 0, net: 0 };
            rows.forEach(function(r) {
                if (r.gross_salary !== null) t.gross += r.gross_salary;
                if (!r.breakdown) return;
                t.configured++;
                t.salary += r.breakdown.salary;
                t.allowance += r.breakdown.allowance;
                t.deduction += r.breakdown.deduction;
                t.net += rowNet(r);
            });
            return t;
        }

        // ---------- Excel export (rows in the current sort / search order) ----------
        // amounts as "1,234.00" so the Excel export writes real numbers with a #,##0.00 format
        function xlNum(n) {
            return n === null || n === undefined ? '-' :
                Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function excelFileName() {
            var d = new Date();
            var stamp = d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
            var name = String(reportCtx.companyName || '').replace(/[\\\/:*?"<>|]+/g, '').trim();
            return (PER_EMPLOYEE ? 'Draft_Payroll_Per_Employee_' : 'Payroll_Info_') + (name ? name.replace(/\s+/g, '_') + '_' : '') + stamp;
        }

        function excelMessageTop() {
            var parts = ['Company: ' + reportCtx.companyName, 'Company Type: ' + reportCtx.companyType];
            var search = reportCtx.table.search();
            if (search) parts.push('Filter: ' + search);
            return parts.join('   |   ');
        }

        // one Excel row per paying company; employee details on the first row only
        function excelCustomizeData(data) {
            var rows = reportCtx.table.rows({ search: 'applied', order: 'applied' }).data().toArray();
            var lineCols = reportCtx.lineCols;
            data.header = ['SL', 'Emp Code', 'Employee Name', 'Company']
                .concat(PER_EMPLOYEE ? ['Gross Salary', 'Paying Company'] : ['Designation', 'Pay Mode'])
                .concat(lineCols.map(function(lc) { return lc.title; }));
            data.body = [];
            rows.forEach(function(r, i) {
                var cos = r.companies && r.companies.length ? r.companies : [null];
                cos.forEach(function(c, n) {
                    var first = n === 0;
                    data.body.push([
                        first ? String(i + 1) : '',
                        first ? (r.emp_code || '-') : '',
                        first ? (r.employee_name || '') : '',
                        first ? (r.company || '') : '',
                    ].concat(PER_EMPLOYEE
                        ? [first ? xlNum(r.gross_salary) : '', c ? c.name : '-']
                        : [first ? (r.designation || '-') : '', first ? payMode(r) : ''])
                        .concat(lineCols.map(function(lc) {
                            return c ? xlNum(lc.get(c)) : '-';
                        })));
                });
            });
            var t = summarize(rows);
            data.footer = ['', '', 'Grand Total (' + reportCtx.companyName + ')', '']
                .concat(PER_EMPLOYEE ? [xlNum(t.gross), ''] : ['', ''])
                .concat(lineCols.map(function(lc) { return xlNum(sumSelected(rows, lc)); }));
        }

        // Print the report (rows in the current sort / search order) as an A4 landscape document
        function printReport() {
            if (!reportCtx) return;

            var rows = reportCtx.table.rows({ search: 'applied', order: 'applied' }).data().toArray();
            if (!rows.length) {
                message('No data to print', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            var lineCols = reportCtx.lineCols;
            var t = summarize(rows);

            // one table row per paying company, employee cells span them
            var body = rows.map(function(r, i) {
                var cos = r.companies && r.companies.length ? r.companies : [null];
                var span = cos.length > 1 ? ' rowspan="' + cos.length + '"' : '';
                var cls = i % 2 ? ' class="alt"' : '';
                return cos.map(function(c, n) {
                    var other = c && !c.selected ? ' other' : '';
                    var lines = (PER_EMPLOYEE ? '<td class="co' + other + '">' + (c ? esc(c.name) : '-') + '</td>' : '') +
                        lineCols.map(function(lc) {
                            var v = c ? lc.get(c) : null;
                            return '<td class="num' + other + (lc.ded && v ? ' ded' : '') + (lc.gtot ? ' gtot' : '') +
                                (lc.net ? ' net' : '') + '">' + fmtAmt(v, lc.ded) + '</td>';
                        }).join('');
                    if (n > 0) return '<tr' + cls + '>' + lines + '</tr>';
                    return '<tr' + cls + '>' +
                        '<td class="center"' + span + '>' + (i + 1) + '</td>' +
                        '<td class="nowrap"' + span + '>' + esc(r.emp_code || '-') + '</td>' +
                        '<td' + span + '><b>' + esc(r.employee_name) + '</b></td>' +
                        '<td' + span + '>' + esc(r.company) + '</td>' +
                        (PER_EMPLOYEE ? '<td class="num"' + span + '>' +
                            (r.gross_salary === null ? '-' : money(r.gross_salary)) + '</td>'
                            : '<td' + span + '>' + esc(r.designation || '-') + '</td>' +
                              '<td class="center nowrap"' + span + '>' + esc(payMode(r)) + '</td>') +
                        lines +
                        '</tr>';
                }).join('');
            }).join('');

            var head = tableHead(reportCtx.groups);
            var foot = '<tfoot><tr><td colspan="' + FIXED + '" class="num">Grand Total</td>' +
                lineCols.map(function(lc) {
                    return '<td class="num' + (lc.ded ? ' ded' : '') + '">' + fmtAmt(sumSelected(rows, lc), lc.ded) + '</td>';
                }).join('') + '</tr></tfoot>';

            var search = reportCtx.table.search();
            var printed = new Date().toLocaleString('en-GB', {
                day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true
            });

            var html =
                '<div class="doc-head">' +
                    '<div>' +
                        '<div class="org">' + esc(reportCtx.companyName) + '</div>' +
                        '<div class="title">' + esc(TITLE.toUpperCase()) + '</div>' +
                    '</div>' +
                    '<div class="doc-ref">' +
                        '<div>Company Type: <b>' + esc(reportCtx.companyType) + '</b></div>' +
                        (search ? '<div>Filter: <b>' + esc(search) + '</b></div>' : '') +
                        '<div>Printed: ' + esc(printed) + '</div>' +
                    '</div>' +
                '</div>' +

                '<div class="cards">' +
                    '<div><span>Employees</span><b>' + t.count + '</b></div>' +
                    '<div><span>Total Salary</span><b>' + money(t.salary) + '</b></div>' +
                    '<div><span>Total Allowance</span><b>' + money(t.allowance) + '</b></div>' +
                    '<div><span>Total Deduction</span><b class="c-no">(' + money(t.deduction) + ')</b></div>' +
                    '<div class="hl"><span>Net Payable</span><b>' + money(t.net) + '</b></div>' +
                '</div>' +

                (PER_EMPLOYEE ? '' : '<div class="code-legend">' + legendHtml(reportCtx.groups) + '</div>') +

                '<table class="grid">' + head + '<tbody>' + body + '</tbody>' + foot + '</table>' +

                '<div class="note">' + (PER_EMPLOYEE
                    ? 'One row per paying company; other companies paying part of the salary are shown in ' +
                        '<i>grey italic</i>. Summary and Grand Total are for <b>' + esc(reportCtx.companyName) + '</b> only. '
                    : 'Amounts are the part of the salary paid by <b>' + esc(reportCtx.companyName) + '</b>. ') +
                    'Net Payable = Salary + Allowance &minus; Deduction. Amounts are in Bangladeshi Taka (BDT).</div>' +

                '<div class="doc-foot">This is a system generated report.</div>';

            var css = `
                @page { size: A4 landscape; margin: 10mm 8mm; }
                * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                body { font-family: "Segoe UI", Roboto, Arial, sans-serif; font-size: 8.5px; color: #111; margin: 0; }
                .doc-head { display: flex; justify-content: space-between; align-items: flex-end;
                    border-bottom: 3px solid #34328f; padding-bottom: 8px; margin-bottom: 10px; }
                .org { font-size: 18px; font-weight: 700; color: #34328f; }
                .title { font-size: 12px; font-weight: 700; letter-spacing: 2px; margin-top: 3px; }
                .doc-ref { text-align: right; font-size: 10px; color: #444; line-height: 1.5; }
                .cards { display: flex; gap: 6px; margin-bottom: 10px; }
                .cards div { flex: 1; border: 1px solid #c9c9d6; border-radius: 4px; padding: 6px 8px; text-align: center; }
                .cards span { display: block; font-size: 9px; color: #555; text-transform: uppercase; letter-spacing: .5px; }
                .cards b { display: block; font-size: 13px; margin-top: 2px; }
                .cards .hl { background: #34328f; border-color: #34328f; }
                .cards .hl span, .cards .hl b { color: #fff; }
                .c-ok { color: #15803d; }
                .c-no { color: #b91c1c; }
                table { width: 100%; border-collapse: collapse; }
                .grid th, .grid td { padding: 3px 4px; border: 1px solid #c9c9d6; text-align: left; vertical-align: middle; }
                .grid thead { display: table-header-group; }
                .grid thead th { background: #34328f; color: #fff; font-weight: 600; border-color: #4b49a8; }
                .grid thead th.grp { background: #2a2878; text-align: center; }
                .grid tbody tr.alt td { background: #f7f7fb; }
                .grid tbody td.gtot { background: #eeeef7; font-weight: 600; }
                .grid tr { page-break-inside: avoid; }
                .grid tfoot { display: table-row-group; }
                .grid tfoot td { font-weight: 700; background: #e8e8f3; border-top: 2px solid #34328f; color: #34328f; }
                .num { text-align: right !important; white-space: nowrap; }
                .center { text-align: center !important; }
                .nowrap { white-space: nowrap; }
                .other { color: #8a8aa0 !important; font-style: italic; }
                .ded { color: #b91c1c; }
                .net { font-weight: 700; }
                .note { margin-top: 8px; font-size: 9px; color: #555; }
                .code-legend { border: 1px solid #c9c9d6; border-left: 3px solid #34328f; border-radius: 4px;
                    padding: 5px 8px; margin-bottom: 8px; font-size: 8.5px; }
                .code-legend:empty { display: none; }
                .lg-title { font-size: 8px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
                    color: #34328f; margin-bottom: 3px; }
                .lg-row { display: flex; gap: 8px; padding: 1px 0; }
                .lg-type { flex: 0 0 55px; font-weight: 600; color: #555; }
                .lg-items { display: flex; flex-wrap: wrap; gap: 2px 12px; }
                .col-no { display: block; font-weight: 400; opacity: .85; }
                .lg-code { display: inline-block; padding: 0 4px; margin-right: 3px; border-radius: 2px;
                    background: #34328f; color: #fff; font-weight: 700; }
                .doc-foot { margin-top: 16px; text-align: center; font-size: 9px; color: #666;
                    border-top: 1px solid #ddd; padding-top: 6px; }
            `;

            var frame = document.createElement('iframe');
            frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
            document.body.appendChild(frame);
            var doc = frame.contentWindow.document;
            doc.open();
            doc.write('<!doctype html><html><head><meta charset="utf-8"><title>' + esc(TITLE) + ' - ' +
                esc(reportCtx.companyName) + '</title><style>' + css + '</style></head><body>' + html +
                '</body></html>');
            doc.close();
            setTimeout(function() {
                frame.contentWindow.focus();
                frame.contentWindow.print();
                setTimeout(function() {
                    document.body.removeChild(frame);
                }, 1000);
            }, 250);
        }
    </script>
@endsection
