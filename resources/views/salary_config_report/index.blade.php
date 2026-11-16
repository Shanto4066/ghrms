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
                                        // salary split across companies: show the whole salary too
                                        if (row.company_count > 1) {
                                            html += '<br><small class="text-muted">(Total: ' +
                                                Number(row.total_salary).toLocaleString('en-IN') + ' from ' +
                                                row.company_count + ' companies)</small>';
                                        }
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
                    },
                    error: function() {
                        message('Failed to load report', '#FF0000', 'white', 'error', 'Error');
                    }
                });
            });
        });
    </script>
@endsection
