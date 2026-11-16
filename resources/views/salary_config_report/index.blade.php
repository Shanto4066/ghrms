@extends('../layout/' . $layout)

@section('subhead')
    <title>Company wise Configuration Report</title>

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
            min-width: 160px;
        }

        #ReportTable td.col-company {
            min-width: 140px;
        }

        .stmt-breakdown td {
            white-space: nowrap;
            font-size: 12px;
            background: transparent !important;
        }

        .stmt-breakdown td + td {
            padding-left: 12px !important;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Company wise Configuration Report</h2>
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
                    <th class="text-center">Employee Name</th>
                    <th class="text-center">Company</th>
                    <th class="text-center">Salary Company</th>
                    <th class="text-center">Salary</th>
                    <th class="text-center">Breakdown</th>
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
                    url: "{{ route('salaryConfig.report.data') }}",
                    type: 'GET',
                    data: {
                        company_type: company_type,
                        company_id: company_id,
                    },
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
                                { data: 'employee_name', className: 'col-name' },
                                { data: 'company', className: 'text-center col-company' },
                                { data: 'salary_company', className: 'text-center col-company' },
                                {
                                    data: 'salary',
                                    className: 'text-center',
                                    render: function(val, type, row) {
                                        var html = val === null ? '-' : Number(val).toLocaleString('en-IN');
                                        if (row.gross_salary !== null) {
                                            html += '<br><small class="text-muted">(G: ' +
                                                Number(row.gross_salary).toLocaleString('en-IN') + ')</small>';
                                        }
                                        return html;
                                    }
                                },
                                {
                                    data: 'breakdown',
                                    orderable: false,
                                    searchable: false,
                                    render: function(b) {
                                        if (!b) return '<div class="text-center">-</div>';
                                        var fmt = function(n) {
                                            return Number(n).toLocaleString('en-IN', {
                                                minimumFractionDigits: 2,
                                                maximumFractionDigits: 2
                                            });
                                        };
                                        var line = function(label, val) {
                                            return '<tr><td class="fw-bold border-0 ps-0 py-1">' + label + '</td>' +
                                                '<td class="fw-bold text-end border-0 pe-0 py-1">' + val + '</td></tr>';
                                        };
                                        return '<table class="w-100 mb-0 stmt-breakdown">' +
                                            line('Total Salary', fmt(b.salary)) +
                                            line('Total Allowance', fmt(b.allowance)) +
                                            line('Total Deduction', '(' + fmt(b.deduction) + ')') +
                                            '</table>';
                                    }
                                },
                                {
                                    data: 'status',
                                    className: 'text-center',
                                    render: function(val) {
                                        var cls = val === 'Configured' ? 'text-success' : 'text-danger';
                                        return '<span class="fw-medium ' + cls + '">' + val + '</span>';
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
                            companyType: company_type,
                            companyName: $('#company_id option:selected').text(),
                        };
                        $('#print').prop('disabled', false).attr('title', 'Print report');
                    },
                    error: function() {
                        message('Failed to load report', '#FF0000', 'white', 'error', 'Error');
                    }
                });
            });

            $('#print').on('click', printReport);
        });

        var reportCtx = null;

        function esc(s) {
            return String(s === null || s === undefined ? '' : s)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function money(n) {
            return Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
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
                return '<tr>' +
                    '<td class="center">' + (i + 1) + '</td>' +
                    '<td><b>' + esc(r.employee_name) + '</b></td>' +
                    '<td>' + esc(r.company) + '</td>' +
                    '<td class="num">' + (r.gross_salary === null ? '-' : money(r.gross_salary)) + '</td>' +
                    '<td class="num">' + (b ? money(b.salary) : '-') + '</td>' +
                    '<td class="num">' + (b ? money(b.allowance) : '-') + '</td>' +
                    '<td class="num ded">' + (b ? '(' + money(b.deduction) + ')' : '-') + '</td>' +
                    '<td class="num net">' + (b ? money(net) : '-') + '</td>' +
                    '<td class="center"><span class="badge ' + (ok ? 'ok' : 'no') + '">' + esc(r.status) + '</span></td>' +
                    '</tr>';
            }).join('');

            var notConfigured = rows.length - configured;
            var search = reportCtx.table.search();
            var printed = new Date().toLocaleString('en-GB', {
                day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true
            });

            var html =
                '<div class="doc-head">' +
                    '<div>' +
                        '<div class="org">' + esc(reportCtx.companyName) + '</div>' +
                        '<div class="title">COMPANY WISE SALARY CONFIGURATION REPORT</div>' +
                    '</div>' +
                    '<div class="doc-ref">' +
                        '<div>Company Type: <b>' + esc(reportCtx.companyType) + '</b></div>' +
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
                        '<th style="width:20%">Employee Name</th>' +
                        '<th style="width:20%">Company</th>' +
                        '<th class="num">Gross Salary</th>' +
                        '<th class="num">Salary</th>' +
                        '<th class="num">Allowance</th>' +
                        '<th class="num">Deduction</th>' +
                        '<th class="num">Net Payable</th>' +
                        '<th class="center" style="width:10%">Status</th>' +
                    '</tr></thead>' +
                    '<tbody>' + body + '</tbody>' +
                    '<tfoot><tr>' +
                        '<td colspan="3" class="num">Grand Total</td>' +
                        '<td class="num">' + money(tot.gross) + '</td>' +
                        '<td class="num">' + money(tot.salary) + '</td>' +
                        '<td class="num">' + money(tot.allowance) + '</td>' +
                        '<td class="num ded">(' + money(tot.deduction) + ')</td>' +
                        '<td class="num net">' + money(tot.net) + '</td>' +
                        '<td></td>' +
                    '</tr></tfoot>' +
                '</table>' +

                '<div class="note">Salary, Allowance and Deduction are the amounts paid by <b>' +
                    esc(reportCtx.companyName) + '</b>. Net Payable = Salary + Allowance &minus; Deduction. ' +
                    'Amounts are in Bangladeshi Taka (BDT).</div>' +

                '<div class="signs">' +
                    '<div><span>Prepared By</span></div>' +
                    '<div><span>Checked By</span></div>' +
                    '<div><span>HR Department</span></div>' +
                    '<div><span>Approved By</span></div>' +
                '</div>' +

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
                .ded { color: #b91c1c; }
                .net { font-weight: 700; }
                .badge { display: inline-block; padding: 1px 6px; border-radius: 3px; font-size: 9px; font-weight: 600; }
                .badge.ok { background: #dcfce7; color: #15803d; }
                .badge.no { background: #fee2e2; color: #b91c1c; }
                .note { margin-top: 8px; font-size: 9.5px; color: #555; }
                .signs { display: flex; justify-content: space-between; gap: 40px; margin-top: 55px; page-break-inside: avoid; }
                .signs div { flex: 1; text-align: center; }
                .signs span { display: block; border-top: 1px solid #111; padding-top: 4px; font-weight: 600; }
                .doc-foot { margin-top: 16px; text-align: center; font-size: 9px; color: #666;
                    border-top: 1px solid #ddd; padding-top: 6px; }
            `;

            var frame = document.createElement('iframe');
            frame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;';
            document.body.appendChild(frame);
            var doc = frame.contentWindow.document;
            doc.open();
            doc.write('<!doctype html><html><head><meta charset="utf-8"><title>Salary Configuration Report - ' +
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
