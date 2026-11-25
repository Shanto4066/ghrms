@extends('../layout/' . $layout)

@section('subhead')
    <title>Company wise Draft Payroll</title>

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
            grid-template-columns: repeat(7, minmax(0, 1fr));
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
                grid-template-columns: repeat(4, minmax(0, 1fr));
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
            border-color: #34328f !important;
            white-space: nowrap;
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

        .dataTables_scrollFoot tfoot td,
        #ReportTable tfoot td {
            font-weight: 700;
            background: #e8e8f3 !important;
            border-top: 2px solid #34328f !important;
            color: #34328f;
            white-space: nowrap;
        }

        .st-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .st-badge.ok {
            background: #dcfce7;
            color: #15803d;
        }

        .st-badge.no {
            background: #fee2e2;
            color: #b91c1c;
        }

        .st-filter {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
        }

        .st-filter .btn {
            font-size: 12px;
            padding: 4px 12px;
        }

        .st-filter .btn.active {
            background: #34328f;
            border-color: #34328f;
            color: #fff;
        }

        .rpt-note {
            font-size: 12px;
            color: #666;
            margin-top: 8px;
        }

        /* expand / collapse the salary breakdown of a row */
        #ReportTable td.col-toggle {
            width: 28px;
            text-align: center;
            cursor: pointer;
            color: #34328f;
        }

        #ReportTable tr.shown td.col-toggle i {
            transform: rotate(90deg);
        }

        #ReportTable td.col-toggle i {
            transition: transform .15s;
        }

        /* salary breakdown (child row), same layout as the salary statement */
        #ReportTable tr.brk-row > td {
            background: #fff !important;
            padding: 8px 12px 14px 40px;
        }

        .brk-items {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }

        .brk-items th,
        .brk-items td {
            padding: 7px 10px;
            border-bottom: 1px solid #e5e5ee;
            text-align: left;
            vertical-align: middle;
            background: #fff !important;
        }

        .brk-items thead th {
            font-weight: 700;
            border-bottom: 2px solid #d4d4e2;
        }

        .brk-items td.type-cell {
            border-right: 1px solid #e5e5ee;
        }

        .brk-items .num {
            text-align: right !important;
        }

        .brk-items tfoot td {
            font-weight: 700;
        }

        .brk-items tfoot tr.net-row td {
            color: #34328f;
            border-top: 2px solid #34328f;
        }

        .brk-empty {
            font-size: 12px;
            color: #b91c1c;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Company wise Draft Payroll</h2>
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
                    <div class="rpt-title">COMPANY WISE DRAFT PAYROLL</div>
                </div>
                <div class="rpt-ref">Company Type: <b id="rpt-type"></b></div>
            </div>

            <div class="rpt-cards">
                <div><span>Employees</span><b id="sum-emp">0</b></div>
                <div><span>Configured</span><b class="c-ok" id="sum-ok">0</b></div>
                <div><span>Not Configured</span><b class="c-no" id="sum-no">0</b></div>
                <div><span>Total Salary</span><b id="sum-salary">0.00</b></div>
                <div><span>Total Allowance</span><b id="sum-allowance">0.00</b></div>
                <div><span>Total Deduction</span><b class="c-no" id="sum-deduction">(0.00)</b></div>
                <div class="hl"><span>Net Payable</span><b id="sum-net">0.00</b></div>
            </div>

            <div class="st-filter">
                <span class="fw-medium me-1"><i class="fa fa-filter"></i> Status:</span>
                <button type="button" class="btn btn-outline-secondary active" data-status="">All</button>
                <button type="button" class="btn btn-outline-secondary" data-status="Configured">Configured</button>
                <button type="button" class="btn btn-outline-secondary" data-status="Not Configured">Not Configured</button>
                <button type="button" class="btn btn-outline-primary ms-auto" id="toggle-all" data-open="0">
                    <i class="fa fa-plus-square"></i> &nbsp;Expand All</button>
            </div>
        </div>

        <table class="table table-bordered table-hover" id="ReportTable" width="100%">
            <thead>
                <tr>
                    <th></th>
                    <th class="text-center">SL</th>
                    <th>Emp Code</th>
                    <th>Employee Name</th>
                    <th>Company</th>
                    <th class="num">Gross Salary</th>
                    <th class="num">Salary</th>
                    <th class="num">Allowance</th>
                    <th class="num">Deduction</th>
                    <th class="num">Net Payable</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody></tbody>
            <tfoot>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>Grand Total</td>
                    <td></td>
                    <td class="num"></td>
                    <td class="num"></td>
                    <td class="num"></td>
                    <td class="num ded"></td>
                    <td class="num"></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <div class="rpt-note" id="rpt-note" style="display: none;">
            Click <i class="fa fa-chevron-right"></i> on a row to see the item wise salary breakdown.
            Salary, Allowance and Deduction are the amounts paid by the selected company.
            Net Payable = Salary + Allowance &minus; Deduction. Amounts are in BDT. Totals follow the search box filter.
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
                    },
                    success: function(res) {
                        if ($.fn.DataTable.isDataTable('#ReportTable')) {
                            $('#ReportTable').DataTable().destroy();
                        }
                        // money cell: number for sorting, formatted text for display, '-' when empty
                        var amountCol = function(get, cls, wrap) {
                            return {
                                data: null,
                                className: 'num ' + (cls || ''),
                                searchable: false,
                                render: function(val, type, row) {
                                    var v = get(row);
                                    if (type !== 'display') return v === null ? -1 : v;
                                    if (v === null) return '-';
                                    return wrap ? wrap(money(v)) : money(v);
                                }
                            };
                        };
                        var part = function(key) {
                            return function(row) { return row.breakdown ? row.breakdown[key] : null; };
                        };

                        var table = $('#ReportTable').DataTable({
                            data: res.data,
                            pageLength: 50,
                            scrollX: true,
                            order: [[3, 'asc']],
                            columns: [
                                {
                                    data: null,
                                    orderable: false,
                                    searchable: false,
                                    className: 'col-toggle',
                                    defaultContent: '<i class="fa fa-chevron-right"></i>',
                                },
                                { data: null, orderable: false, searchable: false, className: 'text-center', defaultContent: '' },
                                { data: 'emp_code', className: 'text-nowrap', defaultContent: '-' },
                                { data: 'employee_name', className: 'col-name' },
                                { data: 'company', className: 'col-company' },
                                amountCol(function(r) { return r.gross_salary; }),
                                amountCol(part('salary')),
                                amountCol(part('allowance')),
                                amountCol(part('deduction'), 'ded', function(s) { return '(' + s + ')'; }),
                                amountCol(rowNet, 'net'),
                                {
                                    data: 'status',
                                    className: 'text-center',
                                    render: function(val, type) {
                                        if (type !== 'display') return val;
                                        var cls = val === 'Configured' ? 'ok' : 'no';
                                        return '<span class="st-badge ' + cls + '">' + val + '</span>';
                                    }
                                },
                            ],
                            // summary cards + grand total follow the search box filter
                            footerCallback: function() {
                                var api = this.api();
                                var t = summarize(api.rows({ search: 'applied' }).data().toArray());
                                $(api.column(5).footer()).html(money(t.gross));
                                $(api.column(6).footer()).html(money(t.salary));
                                $(api.column(7).footer()).html(money(t.allowance));
                                $(api.column(8).footer()).html('(' + money(t.deduction) + ')');
                                $(api.column(9).footer()).html(money(t.net));

                                $('#sum-emp').text(t.count);
                                $('#sum-ok').text(t.configured);
                                $('#sum-no').text(t.count - t.configured);
                                $('#sum-salary').text(money(t.salary));
                                $('#sum-allowance').text(money(t.allowance));
                                $('#sum-deduction').text('(' + money(t.deduction) + ')');
                                $('#sum-net').text(money(t.net));
                            },
                        });

                        // new data starts with the status filter on "All"
                        $('.st-filter .btn[data-status]').removeClass('active').filter('[data-status=""]').addClass('active');
                        setToggleAll(false);
                        // Expand All works per page: reset the button when the page changes
                        table.on('page.dt length.dt', function() { setToggleAll(false); });

                        $('#rpt-org').text($('#company_id option:selected').text());
                        $('#rpt-type').text(company_type);
                        $('#rpt-summary, #rpt-note').show();

                        // serial number follows the current sort/search order
                        table.on('order.dt search.dt', function() {
                            table.column(1, { search: 'applied', order: 'applied' }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        }).draw();

                        // remember what was searched, for the print header
                        reportCtx = {
                            table: table,
                            companyType: company_type,
                            companyName: $('#company_id option:selected').text(),
                        };
                        $('#print').prop('disabled', false).attr('title', 'Print report');

                        // hidden DataTables Excel button, triggered by #excel
                        new $.fn.dataTable.Buttons(table, {
                            buttons: [{
                                extend: 'excelHtml5',
                                footer: true,
                                title: 'Company Wise Draft Payroll',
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

            // Status filter: exact match on the Status column (cards, totals and print follow it)
            $('.st-filter').on('click', '.btn[data-status]', function() {
                if (!reportCtx) return;
                var status = $(this).data('status');
                $('.st-filter .btn[data-status]').removeClass('active');
                $(this).addClass('active');
                reportCtx.table.column(10)
                    .search(status ? '^' + $.fn.dataTable.util.escapeRegex(status) + '$' : '', true, false)
                    .draw();
            });

            // open / close the salary breakdown of one employee
            $('#ReportTable tbody').on('click', 'td.col-toggle', function() {
                if (!reportCtx) return;
                var tr = $(this).closest('tr');
                var row = reportCtx.table.row(tr);
                if (!row.data()) return;
                showBreakdown(row, tr, !row.child.isShown());
            });

            // open / close the breakdown of every row on the current page
            $('#toggle-all').on('click', function() {
                if (!reportCtx) return;
                var open = $(this).data('open') != 1;
                reportCtx.table.rows({ page: 'current' }).every(function() {
                    showBreakdown(this, $(this.node()), open);
                });
                setToggleAll(open);
            });
        });

        var reportCtx = null;

        function showBreakdown(row, tr, open) {
            if (open) {
                row.child(itemsTable(row.data()), 'brk-row').show();
                tr.addClass('shown');
            } else {
                row.child.hide();
                tr.removeClass('shown');
            }
        }

        function setToggleAll(open) {
            $('#toggle-all').data('open', open ? 1 : 0)
                .html(open ? '<i class="fa fa-minus-square"></i> &nbsp;Collapse All' :
                    '<i class="fa fa-plus-square"></i> &nbsp;Expand All');
        }

        // item wise breakdown table of one employee (screen and print)
        function itemsTable(r) {
            if (!r.items || !r.items.length) {
                return '<div class="brk-empty">Salary is not configured for this company.</div>';
            }

            // group by payroll type (Salary, Allowance, Deduction) keeping the server order
            var groups = [];
            r.items.forEach(function(it) {
                var g = groups.length ? groups[groups.length - 1] : null;
                if (!g || g.type !== it.type) {
                    g = { type: it.type, name: it.type_name, items: [] };
                    groups.push(g);
                }
                g.items.push(it);
            });

            var body = groups.map(function(g) {
                return g.items.map(function(it, k) {
                    return '<tr>' +
                        (k === 0 ? '<td rowspan="' + g.items.length + '" class="type-cell">' + esc(g.name) + '</td>' : '') +
                        '<td>' + esc(it.item_name) + '</td>' +
                        '<td>' + esc(it.amount_type || '-') + '</td>' +
                        '<td>' + esc(it.policy) + '</td>' +
                        '<td class="num">' + money(it.amount) + '</td>' +
                        '</tr>';
                }).join('');
            }).join('');

            var b = r.breakdown || { salary: 0, allowance: 0, deduction: 0 };
            var foot = function(label, val, cls) {
                return '<tr' + (cls ? ' class="' + cls + '"' : '') + '><td colspan="4" class="num">' + label +
                    '</td><td class="num">' + val + '</td></tr>';
            };

            return '<table class="brk-items">' +
                '<thead><tr>' +
                    '<th style="width:16%">Payroll Type</th>' +
                    '<th>Payroll Item</th>' +
                    '<th style="width:16%">Amount Type</th>' +
                    '<th style="width:16%">Percentage / Flat</th>' +
                    '<th class="num" style="width:16%">Amount (BDT)</th>' +
                '</tr></thead>' +
                '<tbody>' + body + '</tbody>' +
                '<tfoot>' +
                    foot('Total Salary', money(b.salary)) +
                    foot('Total Allowance', money(b.allowance)) +
                    foot('Total Deduction', '(' + money(b.deduction) + ')') +
                    foot('Net Payable', money(rowNet(r)), 'net-row') +
                '</tfoot>' +
            '</table>';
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

        // ---------- Excel export (rows in the current sort / search / status filter order) ----------
        // amounts as "1,234.00" so the Excel export writes real numbers with a #,##0.00 format
        function xlNum(n) {
            return n === null || n === undefined ? '-' :
                Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        function excelFileName() {
            var d = new Date();
            var stamp = d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
            var name = String(reportCtx.companyName || '').replace(/[\\\/:*?"<>|]+/g, '').trim();
            return 'Draft_Payroll_' + (name ? name.replace(/\s+/g, '_') + '_' : '') + stamp;
        }

        function excelMessageTop() {
            var parts = ['Company: ' + reportCtx.companyName, 'Company Type: ' + reportCtx.companyType];
            var statusFilter = $('.st-filter .btn.active').data('status');
            var search = reportCtx.table.search();
            if (statusFilter) parts.push('Status: ' + statusFilter);
            if (search) parts.push('Filter: ' + search);
            return parts.join('   |   ');
        }

        // one line per payroll item, then the employee's totals; plain numbers instead of rendered HTML
        function excelCustomizeData(data) {
            var rows = reportCtx.table.rows({ search: 'applied', order: 'applied' }).data().toArray();
            data.header = ['SL', 'Emp Code', 'Employee Name', 'Company', 'Payroll Type', 'Payroll Item',
                'Amount Type', 'Percentage / Flat', 'Amount (BDT)', 'Status'];
            data.body = [];
            rows.forEach(function(r, i) {
                var who = [String(i + 1), r.emp_code || '-', r.employee_name || '', r.company || ''];
                if (!r.items || !r.items.length) {
                    data.body.push(who.concat(['-', '-', '-', '-', '-', r.status]));
                    return;
                }
                r.items.forEach(function(it) {
                    data.body.push(who.concat([it.type_name, it.item_name, it.amount_type || '-', it.policy,
                        xlNum(it.amount), r.status]));
                });
                var b = r.breakdown;
                data.body.push(who.concat(['', 'Total Salary', '', '', xlNum(b.salary), '']));
                data.body.push(who.concat(['', 'Total Allowance', '', '', xlNum(b.allowance), '']));
                data.body.push(who.concat(['', 'Total Deduction', '', '', xlNum(b.deduction), '']));
                data.body.push(who.concat(['', 'Net Payable', '', '', xlNum(rowNet(r)), '']));
            });
            var t = summarize(rows);
            data.footer = ['', '', 'Grand Total', '', '', 'Net Payable', '', '', xlNum(t.net), ''];
        }

        // Print the report (rows in the current sort / search order) as an A4 landscape document
        function printReport() {
            if (!reportCtx) return;

            var rows = reportCtx.table.rows({ search: 'applied', order: 'applied' }).data().toArray();
            if (!rows.length) {
                message('No data to print', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            var tot = { salary: 0, allowance: 0, deduction: 0, net: 0, gross: 0 };
            var configured = 0;
            var body = rows.map(function(r, i) {
                var b = r.breakdown;
                var net = b ? b.salary + b.allowance - b.deduction : null;
                if (b) {
                    configured++;
                    tot.salary += b.salary;
                    tot.allowance += b.allowance;
                    tot.deduction += b.deduction;
                    tot.net += net;
                }
                if (r.gross_salary !== null) tot.gross += r.gross_salary;

                var ok = r.status === 'Configured';
                // employee summary line, then the item wise breakdown under it
                return '<div class="emp-block">' +
                    '<table class="grid"><tbody><tr>' +
                    '<td class="center" style="width:4%">' + (i + 1) + '</td>' +
                    '<td class="nowrap" style="width:8%">' + esc(r.emp_code || '-') + '</td>' +
                    '<td style="width:18%"><b>' + esc(r.employee_name) + '</b></td>' +
                    '<td style="width:18%">' + esc(r.company) + '</td>' +
                    '<td class="num">' + (r.gross_salary === null ? '-' : money(r.gross_salary)) + '</td>' +
                    '<td class="num">' + (b ? money(b.salary) : '-') + '</td>' +
                    '<td class="num">' + (b ? money(b.allowance) : '-') + '</td>' +
                    '<td class="num ded">' + (b ? '(' + money(b.deduction) + ')' : '-') + '</td>' +
                    '<td class="num net">' + (b ? money(net) : '-') + '</td>' +
                    '<td class="center" style="width:10%"><span class="badge ' + (ok ? 'ok' : 'no') + '">' + esc(r.status) + '</span></td>' +
                    '</tr></tbody></table>' +
                    '<div class="brk">' + itemsTable(r) + '</div>' +
                    '</div>';
            }).join('');

            var notConfigured = rows.length - configured;
            var search = reportCtx.table.search();
            var statusFilter = $('.st-filter .btn.active').data('status');
            var printed = new Date().toLocaleString('en-GB', {
                day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true
            });

            var html =
                '<div class="doc-head">' +
                    '<div>' +
                        '<div class="org">' + esc(reportCtx.companyName) + '</div>' +
                        '<div class="title">COMPANY WISE DRAFT PAYROLL</div>' +
                    '</div>' +
                    '<div class="doc-ref">' +
                        '<div>Company Type: <b>' + esc(reportCtx.companyType) + '</b></div>' +
                        (statusFilter ? '<div>Status: <b>' + esc(statusFilter) + '</b></div>' : '') +
                        (search ? '<div>Filter: <b>' + esc(search) + '</b></div>' : '') +
                        '<div>Printed: ' + esc(printed) + '</div>' +
                    '</div>' +
                '</div>' +

                '<div class="cards">' +
                    '<div><span>Employees</span><b>' + rows.length + '</b></div>' +
                    '<div><span>Configured</span><b class="c-ok">' + configured + '</b></div>' +
                    '<div><span>Not Configured</span><b class="c-no">' + notConfigured + '</b></div>' +
                    '<div><span>Total Salary</span><b>' + money(tot.salary) + '</b></div>' +
                    '<div><span>Total Allowance</span><b>' + money(tot.allowance) + '</b></div>' +
                    '<div><span>Total Deduction</span><b class="c-no">(' + money(tot.deduction) + ')</b></div>' +
                    '<div class="hl"><span>Net Payable</span><b>' + money(tot.net) + '</b></div>' +
                '</div>' +

                '<table class="grid">' +
                    '<thead><tr>' +
                        '<th class="center" style="width:4%">SL</th>' +
                        '<th style="width:8%">Emp Code</th>' +
                        '<th style="width:18%">Employee Name</th>' +
                        '<th style="width:18%">Company</th>' +
                        '<th class="num">Gross Salary</th>' +
                        '<th class="num">Salary</th>' +
                        '<th class="num">Allowance</th>' +
                        '<th class="num">Deduction</th>' +
                        '<th class="num">Net Payable</th>' +
                        '<th class="center" style="width:10%">Status</th>' +
                    '</tr></thead>' +
                '</table>' +
                body +
                '<table class="grid">' +
                    '<tfoot><tr>' +
                        '<td colspan="4" class="num" style="width:48%">Grand Total</td>' +
                        '<td class="num">' + money(tot.gross) + '</td>' +
                        '<td class="num">' + money(tot.salary) + '</td>' +
                        '<td class="num">' + money(tot.allowance) + '</td>' +
                        '<td class="num ded">(' + money(tot.deduction) + ')</td>' +
                        '<td class="num net">' + money(tot.net) + '</td>' +
                        '<td style="width:10%"></td>' +
                    '</tr></tfoot>' +
                '</table>' +

                '<div class="note">Salary, Allowance and Deduction are the amounts paid by <b>' +
                    esc(reportCtx.companyName) + '</b>. Net Payable = Salary + Allowance &minus; Deduction. ' +
                    'Amounts are in Bangladeshi Taka (BDT).</div>' +

                '<div class="doc-foot">This is a system generated report.</div>';

            var css = `
                @page { size: A4 landscape; margin: 12mm 10mm; }
                * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                body { font-family: "Segoe UI", Roboto, Arial, sans-serif; font-size: 10.5px; color: #111; margin: 0; }
                .doc-head { display: flex; justify-content: space-between; align-items: flex-end;
                    border-bottom: 3px solid #34328f; padding-bottom: 8px; margin-bottom: 12px; }
                .org { font-size: 18px; font-weight: 700; color: #34328f; }
                .title { font-size: 12px; font-weight: 700; letter-spacing: 2px; margin-top: 3px; }
                .doc-ref { text-align: right; font-size: 10px; color: #444; line-height: 1.5; }
                .cards { display: flex; gap: 6px; margin-bottom: 12px; }
                .cards div { flex: 1; border: 1px solid #c9c9d6; border-radius: 4px; padding: 6px 8px; text-align: center; }
                .cards span { display: block; font-size: 9px; color: #555; text-transform: uppercase; letter-spacing: .5px; }
                .cards b { display: block; font-size: 13px; margin-top: 2px; }
                .cards .hl { background: #34328f; border-color: #34328f; }
                .cards .hl span, .cards .hl b { color: #fff; }
                .c-ok { color: #15803d; }
                .c-no { color: #b91c1c; }
                table { width: 100%; border-collapse: collapse; }
                .grid th, .grid td { padding: 5px 7px; border: 1px solid #c9c9d6; text-align: left; vertical-align: middle; }
                .grid thead { display: table-header-group; }
                .grid thead th { background: #34328f; color: #fff; font-weight: 600; border-color: #34328f; }
                .grid tbody tr:nth-child(even) td { background: #f7f7fb; }
                .grid tr { page-break-inside: avoid; }
                .grid tfoot { display: table-row-group; }
                .grid tfoot td { font-weight: 700; background: #e8e8f3; border-top: 2px solid #34328f; color: #34328f; }
                .num { text-align: right !important; white-space: nowrap; }
                .center { text-align: center !important; }
                .nowrap { white-space: nowrap; }
                .ded { color: #b91c1c; }
                .net { font-weight: 700; }
                .badge { display: inline-block; padding: 1px 6px; border-radius: 3px; font-size: 9px; font-weight: 600; }
                .badge.ok { background: #dcfce7; color: #15803d; }
                .badge.no { background: #fee2e2; color: #b91c1c; }
                .note { margin-top: 8px; font-size: 9.5px; color: #555; }
                .grid { table-layout: fixed; }
                .emp-block { page-break-inside: avoid; margin-top: -1px; }
                .emp-block .grid td { background: #f0f0f8; }
                .brk { padding: 4px 8px 10px 40px; border: 1px solid #c9c9d6; border-top: 0; }
                .brk-items { width: 100%; border-collapse: collapse; font-size: 9.5px; }
                .brk-items th, .brk-items td { padding: 3px 6px; border-bottom: 1px solid #e5e5ee; text-align: left; }
                .brk-items thead th { font-weight: 700; border-bottom: 1.5px solid #c9c9d6; }
                .brk-items td.type-cell { border-right: 1px solid #e5e5ee; }
                .brk-items tfoot td { font-weight: 700; }
                .brk-items tfoot tr.net-row td { color: #34328f; border-top: 1.5px solid #34328f; }
                .brk-empty { font-size: 9.5px; color: #b91c1c; }
                .doc-foot { margin-top: 16px; text-align: center; font-size: 9px; color: #666;
                    border-top: 1px solid #ddd; padding-top: 6px; }
            `;

            var frame = document.createElement('iframe');
            frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
            document.body.appendChild(frame);
            var doc = frame.contentWindow.document;
            doc.open();
            doc.write('<!doctype html><html><head><meta charset="utf-8"><title>Draft Payroll - ' +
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
