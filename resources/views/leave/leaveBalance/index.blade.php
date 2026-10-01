@extends('../layout/' . $layout)

@section('subhead')
    <title>Leave Balance Report</title>
    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        #EntryTable th.lb-type-annual {
            color: #2563eb !important;
        }

        #EntryTable th.lb-type-casual {
            color: #d97706 !important;
        }

        #EntryTable th.lb-type-sick {
            color: #c026d3 !important;
        }

        #EntryTable th.lb-type-maternity {
            color: #db2777 !important;
        }

        #EntryTable th.lb-type-paternity {
            color: #0d9488 !important;
        }

        #EntryTable th.lb-type-default {
            color: #64748b !important;
        }

        .lb-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
            margin-right: 5px;
        }

        .lb-emp-dept {
            color: #94a3b8;
            font-size: 11px;
        }

        .lb-low-balance {
            background-color: #fde2e8 !important;
            color: #d6003c !important;
            font-weight: 600;
        }

        #EntryTable th,
        #EntryTable td {
            text-align: center;
            vertical-align: middle;
        }

        #EntryTable td.lb-emp-col {
            text-align: left;
        }

        #EntryTable_processing {
            top: 60% !important;
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 14px 20px;
            font-weight: 600;
            letter-spacing: .3px;
            box-shadow: 0 6px 16px rgba(37, 99, 235, .35);
        }

        #EntryTable_processing i {
            margin-right: 8px;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Leave Balance Report</h2>
    </div>

    <div class="intro-y box mb-2 mt-5">
        <div class="card">
            <div class="card-body">
                {{-- <div class="d-flex flex-column flex-sm-row align-items-sm-center mb-3">
                    <h3 class="fs-base fw-medium me-auto">Filter &amp; Report Parameters</h3>
                    <span class="text-gray-500">Current Fiscal Period: <b>{{ $currentYear }}</b></span>
                </div> --}}
                <form id="filterForm">
                    <div class="row g-2">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="fs-sm fw-medium">Employee Code</label>
                            <select name="emp_code" class="form-control form-control-sm select2 mt-1" id="emp_code_filter">
                                <option value="">All</option>
                                @foreach ($empCodes as $ec)
                                    <option value="{{ $ec->emp_code }}">{{ $ec->full_name }} [{{ $ec->emp_code }}]</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="fs-sm fw-medium">Company Type</label>
                            <select name="company_type" class="form-control form-control-sm select2 mt-1" id="company_type">
                                <option value="">All</option>
                                <option value="BU">BU</option>
                                <option value="SBU">SBU</option>
                                <option value="BO">BO</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="fs-sm fw-medium">Company</label>
                            <select name="company_id" class="form-control form-control-sm select2 mt-1" id="company_id">
                                <option value="">All Companies</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="fs-sm fw-medium">Department</label>
                            <select name="department_id" class="form-control form-control-sm select2 mt-1" id="department_id">
                                <option value="">All Departments</option>
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->depart_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="fs-sm fw-medium">Leave Type</label>
                            <select name="leave_type_id" class="form-control form-control-sm select2 mt-1" id="leave_type_id">
                                <option value="">All Types</option>
                                @foreach ($leaveTypes as $lt)
                                    <option value="{{ $lt->id }}">{{ $lt->leave_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="fs-sm fw-medium">Year</label>
                            <select name="year" class="form-control form-control-sm select2 mt-1" id="year">
                                @foreach ($years as $yr)
                                    <option value="{{ $yr }}" {{ $yr == $currentYear ? 'selected' : '' }}>{{ $yr }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-lg-2 mt-3">
                            <button type="button" class="btn btn-primary btn-sm my-4" id="search">
                                <i class="fa fa-search"></i> Search
                            </button>
                        </div>
                    </div>

                    <div class="row g-2 mt-1">
                        <div class="col-12 d-flex flex-wrap justify-content-end gap-1">
                            <button type="button" class="btn btn-danger" id="btnPdf">
                                <i class="fa fa-file-pdf"></i> &nbsp PDF
                            </button>
                            <button type="button" class="btn btn-success" id="btnExcel">
                                <i class="fa fa-file-excel"></i> &nbsp Excel
                            </button>
                            {{-- <button type="button" class="btn btn-secondary" id="btnPrint">
                                <i class="fa fa-print"></i> &nbsp Print
                            </button> --}}
                        </div>
                    </div>
                </form>
                <div class="fs-sm text-gray-500 mt-2">
                    <i class="fa fa-info-circle"></i> Data synchronized with biometric and daily attendance logs.
                </div>
            </div>
        </div>
    </div>

    <div class="box p-5">
        <div class="table-responsive">
            <table class="table table-hover table-striped" id="EntryTable" width="100%">
                <thead>
                    <tr>
                        <th rowspan="2">SL#</th>
                        <th rowspan="2">EMP CODE</th>
                        <th rowspan="2" class="lb-emp-col-header">EMPLOYEE NAME &amp; DEPT</th>
                        <th rowspan="2" class="d-none always-export">Employee Name</th>
                        <th rowspan="2" class="d-none always-export">Department</th>
                        <th rowspan="2" class="d-none always-export">Designation</th>
                        @foreach ($leaveTypes as $index => $lt)
                            @php
                                $typeColors = ['lb-type-annual', 'lb-type-casual', 'lb-type-sick', 'lb-type-maternity', 'lb-type-paternity'];
                                $colorClass = $typeColors[$index] ?? 'lb-type-default';
                            @endphp
                            <th colspan="3" class="lt-group-{{ $lt->id }} {{ $colorClass }}">
                                <span class="lb-dot" style="background: currentColor;"></span>{{ strtoupper($lt->leave_name) }}
                            </th>
                        @endforeach
                    </tr>
                    <tr>
                        @foreach ($leaveTypes as $lt)
                            <th class="lt-group-{{ $lt->id }}">ALLOC</th>
                            <th class="lt-group-{{ $lt->id }}">USED</th>
                            <th class="lt-group-{{ $lt->id }}">REM</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const BUs = @json($BU);
        const SBUs = @json($SBU);
        const BRANDs = @json($BRAND);
        const leaveTypeIds = @json($leaveTypes->pluck('id'));
        const leaveTypeNames = @json($leaveTypes->pluck('leave_name', 'id'));

        let aTable = null;
        let hasSearched = false;

        function prefixCompanyIds(data) {
            return data.map(function(item) {
                return {
                    id: item.id,
                    text: item.text
                };
            });
        }

        $('#company_type').on('change', function() {
            var company_type = $(this).val();
            $('#company_id').empty().val('').trigger('change');

            if (company_type == 'BU') {
                $('#company_id').select2({
                    placeholder: "=Select BU=",
                    data: prefixCompanyIds(BUs),
                    allowClear: true,
                });
            } else if (company_type == 'SBU') {
                $('#company_id').select2({
                    placeholder: "=Select SBU=",
                    data: prefixCompanyIds(SBUs),
                    allowClear: true,
                });
            } else if (company_type == 'BO') {
                $('#company_id').select2({
                    placeholder: "=Select BO=",
                    data: prefixCompanyIds(BRANDs),
                    allowClear: true,
                });
            } else {
                $('#company_id').select2({
                    placeholder: "All Companies",
                    data: [],
                    allowClear: true,
                });
            }
        });

        function renderCell(data) {
            var num = parseFloat(data);
            if (isNaN(num)) {
                return '0';
            }
            return (num % 1 === 0) ? num.toFixed(0) : num;
        }

        function buildColumns() {
            var columns = [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'emp_code',
                    name: 'emp_code',
                    defaultContent: '-'
                },
                {
                    data: null,
                    className: 'lb-emp-col',
                    render: function(data, type, row) {
                        var html = '<span class="lb-dot"></span><b>' + (row.full_name ?? '') + '</b>';
                        html += '<br><span class="lb-emp-dept">' + (row.depart_name ?? '') + '</span>';
                        return html;
                    }
                },
                {
                    data: 'full_name',
                    name: 'full_name',
                    visible: false
                },
                {
                    data: 'depart_name',
                    name: 'depart_name',
                    visible: false
                },
                {
                    data: 'desig_name',
                    name: 'desig_name',
                    visible: false
                },
            ];

            leaveTypeIds.forEach(function(id) {
                columns.push({
                    data: 'lt_' + id + '_alloc',
                    name: 'lt_' + id + '_alloc',
                    className: 'lt-group-' + id,
                    render: function(data) {
                        return renderCell(data);
                    }
                });
                columns.push({
                    data: 'lt_' + id + '_used',
                    name: 'lt_' + id + '_used',
                    className: 'lt-group-' + id,
                    render: function(data) {
                        return renderCell(data);
                    }
                });
                columns.push({
                    data: 'lt_' + id + '_rem',
                    name: 'lt_' + id + '_rem',
                    className: 'lt-group-' + id,
                    render: function(data) {
                        var val = data === null || data === undefined ? 0 : parseFloat(data);
                        var display = renderCell(data);
                        if (val <= 2 && val >= 0) {
                            return '<span class="lb-low-balance px-2 py-1 rounded">' + display + '</span>';
                        }
                        return display;
                    }
                });
            });

            return columns;
        }

        var exportColumnSelector = ':visible:not(.lb-emp-col-header), .always-export';

        function exportHeaderFormatter(data, columnIdx, node) {
            var match = /lt-group-(\d+)/.exec($(node).attr('class') || '');
            if (match && leaveTypeNames[match[1]]) {
                return leaveTypeNames[match[1]] + ' - ' + data;
            }
            return data;
        }

        function applyLeaveTypeVisibility() {
            var selected = $('#leave_type_id').val();

            leaveTypeIds.forEach(function(id) {
                var visible = !selected || selected == id;
                $('#EntryTable .lt-group-' + id).toggle(visible);
            });
        }

        $(document).ready(function() {
            $('.select2').select2();

            aTable = $('#EntryTable').DataTable({
                responsive: false,
                processing: true,
                serverSide: false,
                pageLength: 10,
                dom: 'lfrtip',
                language: {
                    emptyTable: 'Click "Search" to load leave balance data.',
                    processing: '<i class="fa fa-spinner fa-spin"></i> Searching...'
                },
                buttons: [
                    {
                        extend: 'excelHtml5',
                        title: 'Leave Balance Report',
                        exportOptions: {
                            columns: exportColumnSelector,
                            format: {
                                header: exportHeaderFormatter
                            }
                        }
                    },
                    {
                        extend: 'print',
                        title: 'Leave Balance Report',
                        exportOptions: {
                            columns: exportColumnSelector,
                            format: {
                                header: exportHeaderFormatter
                            }
                        }
                    }
                ],
                ajax: function(data, callback, settings) {
                    if (!hasSearched) {
                        callback({
                            data: []
                        });
                        return;
                    }
                    $.ajax({
                        url: "{{ route('leave_balance_report.get-data') }}",
                        type: 'get',
                        data: {
                            emp_code: $('#emp_code_filter').val(),
                            company_type: $('#company_type').val(),
                            company_id: $('#company_id').val(),
                            department_id: $('#department_id').val(),
                            year: $('#year').val(),
                        },
                        success: callback
                    });
                },
                columnDefs: [{
                    defaultContent: '-',
                    targets: '_all'
                }],
                columns: buildColumns(),
                initComplete: function() {
                    aTable = this.api();
                    applyLeaveTypeVisibility();
                },
                drawCallback: function() {
                    applyLeaveTypeVisibility();
                }
            });

            $('#search').on('click', function() {
                hasSearched = true;
                aTable.ajax.reload();
            });

            $('#leave_type_id').on('change', function() {
                applyLeaveTypeVisibility();
            });

            $('#btnExcel').on('click', function() {
                aTable.button('.buttons-excel').trigger();
            });

            $('#btnPrint').on('click', function() {
                aTable.button('.buttons-print').trigger();
            });

            $('#btnPdf').on('click', function() {
                var params = $.param({
                    emp_code: $('#emp_code_filter').val(),
                    company_type: $('#company_type').val(),
                    company_id: $('#company_id').val(),
                    department_id: $('#department_id').val(),
                    year: $('#year').val(),
                });
                window.location.href = "{{ route('leave_balance_report.pdf') }}?" + params;
            });
        });
    </script>
@endsection
