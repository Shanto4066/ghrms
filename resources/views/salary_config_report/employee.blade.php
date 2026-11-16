@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee wise Configuration Report</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        /* let long names / companies wrap so the table fits narrower screens */
        #ReportTable td {
            white-space: normal;
            vertical-align: middle;
        }

        #ReportTable td.col-name {
            min-width: 180px;
        }

        #ReportTable td.col-company {
            min-width: 140px;
        }

        #ReportTable td.col-pay {
            min-width: 560px;
            padding: 6px 8px;
        }

        .emp-meta {
            font-size: 12px;
            color: #6b7280;
        }

        .co-count {
            display: inline-block;
            min-width: 28px;
            padding: 2px 8px;
            border-radius: 12px;
            background: rgba(52, 50, 143, .1);
            color: #34328f;
            font-weight: 700;
        }

        /* company wise breakdown inside a row */
        .co-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .co-table th,
        .co-table td {
            padding: 4px 8px !important;
            border: 1px solid rgba(0, 0, 0, .1) !important;
            background: #fff !important;
            vertical-align: middle;
        }

        .co-table th {
            background: rgba(52, 50, 143, .08) !important;
            color: #34328f;
            font-weight: 600;
            white-space: nowrap;
        }

        .co-table .num {
            text-align: right;
            white-space: nowrap;
        }

        .co-table .ded {
            color: #b91c1c;
        }

        .co-table .net {
            font-weight: 700;
        }

        .co-table .co-name {
            white-space: normal;
            min-width: 170px;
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

        .st-badge.warn {
            background: #fef3c7;
            color: #b45309;
        }

        .st-badge.no {
            background: #fee2e2;
            color: #b91c1c;
        }

        .diff-note {
            font-size: 11px;
            color: #b45309;
            margin-top: 3px;
            white-space: nowrap;
        }

        .co-table tr.co-total td {
            background: rgba(52, 50, 143, .08) !important;
            font-weight: 700;
            color: #34328f;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Employee wise Report</h2>
    </div>

    <div class="intro-y box mb-2">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2">
                        <label for="company_type"><b>Company Type</b></label>
                        <select name="company_type" class="form-control form-control-sm select2 mt-1" id="company_type">
                            <option value="">All</option>
                            <option value="BU">BU</option>
                            <option value="SBU">SBU</option>
                            <option value="BO">BO</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="company_id"><b>Company</b></label>
                        <select name="company_id" class="form-control form-control-sm select2 mt-1" id="company_id">
                            <option value="">All</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="emp_id"><b>Employee</b></label>
                        <select name="emp_id" class="form-control form-control-sm select2 mt-1" id="emp_id">
                            <option value="">All</option>
                            @foreach ($employees as $e)
                                <option value="{{ $e->id }}">{{ $e->text }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-auto d-flex align-items-end mt-2 mt-md-0">
                        <button type="button" class="btn btn-primary text-nowrap" id="search"><i class="fa fa-search"></i>
                            &nbsp; Search</button>
                        <button type="button" class="btn btn-outline-primary text-nowrap ms-2" id="print" disabled
                            title="Search first to print the report"><i class="fa fa-print"></i> &nbsp; Print</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="box p-5" style="min-height: 450px;">
        <table class="table table-bordered table-hover table-striped" id="ReportTable" width="100%">
            <thead>
                <tr>
                    <th class="text-center">SL</th>
                    <th class="text-center">Employee</th>
                    <th class="text-center">Company</th>
                    <th class="text-center">Gross Salary</th>
                    <th class="text-center">Company wise Salary Breakdown</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        const companies = {
            BU: @json($BU),
            SBU: @json($SBU),
            BO: @json($BRAND),
        };
        var reportCtx = null;

        // Matched = company wise salary total equals gross salary
        function statusClass(status) {
            return status === 'Matched' ? 'ok' : (status === 'Not Fully Configured' ? 'warn' : 'no');
        }

        // how far the company wise salary total is from the gross salary
        function diffNote(r) {
            if (r.status !== 'Not Fully Configured' || r.difference === null) return '';
            var label = r.difference > 0 ? 'Short' : 'Excess';
            return '<div class="diff-note">' + label + ': ' + money(Math.abs(r.difference)) + '</div>';
        }

        function esc(s) {
            return String(s === null || s === undefined ? '' : s)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function money(n) {
            return Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        $(document).ready(function() {
            $('.select2').select2();

            // fill Company dropdown based on Company Type
            $('#company_type').on('change', function() {
                var company_type = $(this).val();
                $('#company_id').empty().append('<option value="">All</option>');
                $('#company_id').select2({
                    data: companies[company_type] || [],
                });
                $('#company_id').val('').trigger('change');
            });

            $('#search').on('click', loadReport);
            $('#print').on('click', printReport);
        });

        function loadReport() {
            var filters = {
                company_type: $('#company_type').val(),
                company_id: $('#company_type').val() ? $('#company_id').val() : '',
                emp_id: $('#emp_id').val(),
            };

            $.ajax({
                url: "{{ route('salaryConfig.employeeReport.data') }}",
                type: 'GET',
                data: filters,
                success: function(res) {
                    if ($.fn.DataTable.isDataTable('#ReportTable')) {
                        $('#ReportTable').DataTable().destroy();
                    }
                    var table = $('#ReportTable').DataTable({
                        data: res.data,
                        pageLength: 50,
                        scrollX: true,
                        order: [[1, 'asc']],
                        columns: [
                            { data: null, orderable: false, searchable: false, className: 'text-center', defaultContent: '' },
                            {
                                data: 'employee_name',
                                className: 'col-name',
                                render: function(val, type, row) {
                                    if (type !== 'display') return val + ' ' + (row.emp_code || '');
                                    return '<div class="fw-medium">' + esc(val) + '</div>' +
                                        '<div class="emp-meta">' + esc(row.emp_code || '-') +
                                        (row.designation ? ' · ' + esc(row.designation) : '') + '</div>' +
                                        (row.department ? '<div class="emp-meta">' + esc(row.department) + '</div>' : '');
                                }
                            },
                            { data: 'company', className: 'text-center col-company' },
                            {
                                data: 'gross_salary',
                                className: 'text-center',
                                render: function(val, type, row) {
                                    if (type !== 'display') return val === null ? -1 : val;
                                    if (val === null) return '-';
                                    return money(val) + (row.effective_from ?
                                        '<br><small class="text-muted">From ' + esc(row.effective_from) + '</small>' : '');
                                }
                            },
                            {
                                // one line per paying company with its own breakdown, plus a total line
                                data: 'companies',
                                className: 'col-pay',
                                orderable: false,
                                render: function(list, type, row) {
                                    if (type !== 'display') return list.map(function(c) { return c.name; }).join(' ');
                                    if (!list.length) return '<div class="text-center text-muted">Salary not configured</div>';

                                    var line = function(sl, name, o, cls) {
                                        return '<tr class="' + (cls || '') + '">' +
                                            '<td class="text-center">' + sl + '</td>' +
                                            '<td class="co-name">' + name + '</td>' +
                                            '<td class="num">' + money(o.salary) + '</td>' +
                                            '<td class="num">' + money(o.allowance) + '</td>' +
                                            '<td class="num ded">(' + money(o.deduction) + ')</td>' +
                                            '<td class="num net">' + money(o.net) + '</td></tr>';
                                    };

                                    var body = list.map(function(c, k) {
                                        return line(k + 1, esc(c.name) + ' <span class="text-muted">(' + esc(c.type) +
                                            (c.payment_type ? ' · ' + esc(c.payment_type) : '') + ')</span>', c);
                                    }).join('');
                                    if (list.length > 1) body += line('', 'Total', row, 'co-total');

                                    return '<table class="co-table"><thead><tr>' +
                                        '<th class="text-center" style="width:36px">SL</th>' +
                                        '<th>Company</th><th class="num">Salary</th><th class="num">Allowance</th>' +
                                        '<th class="num">Deduction</th><th class="num">Net Payable</th>' +
                                        '</tr></thead><tbody>' + body + '</tbody></table>';
                                }
                            },
                            {
                                data: 'status',
                                className: 'text-center',
                                render: function(val, type, row) {
                                    if (type !== 'display') return val;
                                    return '<span class="st-badge ' + statusClass(val) + '">' + esc(val) + '</span>' +
                                        diffNote(row);
                                }
                            },
                        ],
                    });

                    // serial number follows the current sort/search order
                    table.on('order.dt search.dt', function() {
                        table.column(0, { search: 'applied', order: 'applied' }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }).draw();

                    // remember what was searched, for the print header
                    reportCtx = {
                        table: table,
                        companyType: filters.company_type,
                        companyName: filters.company_id ? $('#company_id option:selected').text() : '',
                        employee: filters.emp_id ? $('#emp_id option:selected').text() : '',
                    };
                    $('#print').prop('disabled', false).attr('title', 'Print report');
                },
                error: function() {
                    message('Failed to load report', '#FF0000', 'white', 'error', 'Error');
                }
            });
        }

        // Print the report (rows in the current sort / search order) as an A4 landscape document.
        // One line per paying company; an employee paid by several companies gets a total line.
        function printReport() {
            if (!reportCtx) return;

            var rows = reportCtx.table.rows({ search: 'applied', order: 'applied' }).data().toArray();
            if (!rows.length) {
                message('No data to print', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            var tot = { gross: 0, salary: 0, allowance: 0, deduction: 0, net: 0 };
            var count = { 'Matched': 0, 'Not Fully Configured': 0, 'Not Configured': 0 };

            var body = rows.map(function(r, i) {
                var list = r.companies || [];
                var span = list.length > 1 ? list.length + 1 : 1;
                var stripe = i % 2 ? ' class="alt"' : '';
                count[r.status] = (count[r.status] || 0) + 1;

                if (r.gross_salary !== null) tot.gross += r.gross_salary;

                var empCells =
                    '<td class="center" rowspan="' + span + '">' + (i + 1) + '</td>' +
                    '<td rowspan="' + span + '"><b>' + esc(r.employee_name) + '</b>' +
                        '<div class="sub">' + esc(r.emp_code || '-') +
                        (r.designation ? ' · ' + esc(r.designation) : '') + '</div>' +
                        (list.length ? '<div class="sub">Paid by <b>' + list.length + '</b> compan' +
                            (list.length > 1 ? 'ies' : 'y') + '</div>' : '') + '</td>' +
                    '<td rowspan="' + span + '">' + esc(r.company) + '</td>' +
                    '<td class="num" rowspan="' + span + '">' + (r.gross_salary === null ? '-' : money(r.gross_salary)) +
                        (r.effective_from ? '<div class="sub">From ' + esc(r.effective_from) + '</div>' : '') + '</td>';
                var statusCell = '<td class="center" rowspan="' + span + '"><span class="badge ' +
                    statusClass(r.status) + '">' + esc(r.status) + '</span>' + diffNote(r) + '</td>';

                if (!list.length) {
                    return '<tbody class="emp"><tr' + stripe + '>' + empCells +
                        '<td class="center muted" colspan="5">Salary not configured</td>' + statusCell + '</tr></tbody>';
                }

                tot.salary += r.salary;
                tot.allowance += r.allowance;
                tot.deduction += r.deduction;
                tot.net += r.net;

                var money5 = function(name, o) {
                    return '<td>' + name + '</td>' +
                        '<td class="num">' + money(o.salary) + '</td>' +
                        '<td class="num">' + money(o.allowance) + '</td>' +
                        '<td class="num ded">(' + money(o.deduction) + ')</td>' +
                        '<td class="num net">' + money(o.net) + '</td>';
                };

                var html = list.map(function(c, k) {
                    var name = (k + 1) + '. ' + esc(c.name) + ' <span class="sub-inline">(' + esc(c.type) +
                        (c.payment_type ? ' · ' + esc(c.payment_type) : '') + ')</span>';
                    return '<tr' + stripe + '>' + (k === 0 ? empCells : '') + money5(name, c) +
                        (k === 0 ? statusCell : '') + '</tr>';
                }).join('');

                if (list.length > 1) {
                    html += '<tr class="emp-total">' + money5('Employee Total', r) + '</tr>';
                }
                return '<tbody class="emp">' + html + '</tbody>';
            }).join('');

            var search = reportCtx.table.search();
            var printed = new Date().toLocaleString('en-GB', {
                day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true
            });

            var scope = reportCtx.employee ? reportCtx.employee :
                (reportCtx.companyName ? reportCtx.companyName :
                    (reportCtx.companyType ? 'All ' + reportCtx.companyType + ' Companies' : 'All Companies'));

            var html =
                '<div class="doc-head">' +
                    '<div>' +
                        '<div class="org">' + esc(scope) + '</div>' +
                        '<div class="title">EMPLOYEE WISE SALARY CONFIGURATION REPORT</div>' +
                    '</div>' +
                    '<div class="doc-ref">' +
                        (reportCtx.companyType ? '<div>Company Type: <b>' + esc(reportCtx.companyType) + '</b></div>' : '') +
                        (search ? '<div>Filter: <b>' + esc(search) + '</b></div>' : '') +
                        '<div>Printed: ' + esc(printed) + '</div>' +
                    '</div>' +
                '</div>' +

                '<div class="cards">' +
                    '<div><span>Employees</span><b>' + rows.length + '</b></div>' +
                    '<div><span>Matched</span><b class="c-ok">' + count['Matched'] + '</b></div>' +
                    '<div><span>Not Fully Configured</span><b class="c-warn">' + count['Not Fully Configured'] + '</b></div>' +
                    '<div><span>Not Configured</span><b class="c-no">' + count['Not Configured'] + '</b></div>' +
                    '<div><span>Total Salary</span><b>' + money(tot.salary) + '</b></div>' +
                    '<div><span>Total Allowance</span><b>' + money(tot.allowance) + '</b></div>' +
                    '<div><span>Total Deduction</span><b class="c-no">(' + money(tot.deduction) + ')</b></div>' +
                    '<div class="hl"><span>Net Payable</span><b>' + money(tot.net) + '</b></div>' +
                '</div>' +

                '<table class="grid">' +
                    '<thead><tr>' +
                        '<th class="center" style="width:3.5%">SL</th>' +
                        '<th style="width:16%">Employee</th>' +
                        '<th style="width:13%">Company</th>' +
                        '<th class="num">Gross Salary</th>' +
                        '<th style="width:18%">Salary Company</th>' +
                        '<th class="num">Salary</th>' +
                        '<th class="num">Allowance</th>' +
                        '<th class="num">Deduction</th>' +
                        '<th class="num">Net Payable</th>' +
                        '<th class="center" style="width:9%">Status</th>' +
                    '</tr></thead>' +
                    body +
                    '<tfoot><tr>' +
                        '<td colspan="3" class="num">Grand Total</td>' +
                        '<td class="num">' + money(tot.gross) + '</td>' +
                        '<td></td>' +
                        '<td class="num">' + money(tot.salary) + '</td>' +
                        '<td class="num">' + money(tot.allowance) + '</td>' +
                        '<td class="num ded">(' + money(tot.deduction) + ')</td>' +
                        '<td class="num net">' + money(tot.net) + '</td>' +
                        '<td></td>' +
                    '</tr></tfoot>' +
                '</table>' +

                '<div class="note">Net Payable = Salary + Allowance &minus; Deduction. ' +
                    'Amounts are in Bangladeshi Taka (BDT), from each employee\'s latest active salary.</div>' +

                '<div class="doc-foot">This is a system generated report.</div>';

            var css = `
                @page { size: A4 landscape; margin: 12mm 10mm; }
                * { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                body { font-family: "Segoe UI", Roboto, Arial, sans-serif; font-size: 10px; color: #111; margin: 0; }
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
                .grid th, .grid td { padding: 4px 6px; border: 1px solid #c9c9d6; text-align: left; vertical-align: middle; }
                .grid thead { display: table-header-group; }
                .grid thead th { background: #34328f; color: #fff; font-weight: 600; border-color: #34328f; }
                .grid tbody.emp { page-break-inside: avoid; }
                .grid tr { page-break-inside: avoid; }
                .grid tr.alt td { background: #f7f7fb; }
                .grid tr.emp-total td { background: #eeeef6; font-weight: 700; }
                .grid tfoot { display: table-row-group; }
                .grid tfoot td { font-weight: 700; background: #e8e8f3; border-top: 2px solid #34328f; color: #34328f; }
                .sub { font-size: 9px; color: #555; margin-top: 1px; font-weight: 400; }
                .sub-inline { font-size: 9px; color: #555; }
                .muted { color: #777; font-style: italic; }
                .num { text-align: right !important; white-space: nowrap; }
                .center { text-align: center !important; }
                .ded { color: #b91c1c; }
                .net { font-weight: 700; }
                .badge { display: inline-block; padding: 1px 6px; border-radius: 3px; font-size: 9px; font-weight: 600; }
                .badge.ok { background: #dcfce7; color: #15803d; }
                .badge.no { background: #fee2e2; color: #b91c1c; }
                .badge.warn { background: #fef3c7; color: #b45309; }
                .c-warn { color: #b45309; }
                .diff-note { font-size: 9px; color: #b45309; margin-top: 2px; white-space: nowrap; }
                .note { margin-top: 8px; font-size: 9.5px; color: #555; }
                .doc-foot { margin-top: 16px; text-align: center; font-size: 9px; color: #666;
                    border-top: 1px solid #ddd; padding-top: 6px; }
            `;

            var frame = document.createElement('iframe');
            frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
            document.body.appendChild(frame);
            var doc = frame.contentWindow.document;
            doc.open();
            doc.write('<!doctype html><html><head><meta charset="utf-8"><title>Employee wise Salary Configuration Report</title>' +
                '<style>' + css + '</style></head><body>' + html + '</body></html>');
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
