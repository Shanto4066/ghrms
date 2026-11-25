@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee Primary Contact Email</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Employee Primary Contact Email</h2>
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

                    <div class="col-md-2">
                        <label for="email_status"><b>Email Status</b></label>
                        <select name="email_status" class="form-control form-control-sm select2 mt-1" id="email_status">
                            <option value="">All</option>
                            <option value="assigned">Assigned</option>
                            <option value="not_assigned">Not Assigned</option>
                        </select>
                    </div>

                    <div class="col-md-auto d-flex align-items-end mt-2 mt-md-0">
                        <button type="button" class="btn btn-primary text-nowrap" id="search"><i class="fa fa-search"></i>
                            &nbsp; Search</button>
                        <button type="button" class="btn btn-outline-danger text-nowrap ms-2" id="pdf" disabled
                            title="Search first to download the report"><i class="fa fa-file-pdf"></i> &nbsp; PDF</button>
                        <button type="button" class="btn btn-outline-success text-nowrap ms-2" id="excel" disabled
                            title="Search first to download the report"><i class="fa fa-file-excel"></i> &nbsp; Excel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="box p-5">
        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead></thead>
            <tbody></tbody>
        </table>
    </div>
@endsection

@section('script')
    <script>
        const companies = {
            BU: @json($BU),
            SBU: @json($SBU),
            BO: @json($BRAND),
        };

        var lastSearch = null;

        function esc(v) {
            return $('<div>').text(v == null ? '' : v).html();
        }

        $(document).ready(function() {
            $('.select2').select2();

            $('#company_type').on('change', function() {
                var type = $(this).val();
                $('#company_id').empty();
                if (!companies[type]) {
                    $('#company_id').append('<option value="">Select company type</option>').trigger('change');
                    return;
                }
                $('#company_id').select2({
                    placeholder: '=Select ' + type + '=',
                    data: companies[type].map(function(item) {
                        return {
                            id: item.id,
                            text: item.text
                        };
                    }),
                    allowClear: true,
                });
                $('#company_id').val('').trigger('change');
            });

            // Server-generated PDF for the last searched company (+ table search text)
            $('#pdf').on('click', function() {
                if (!lastSearch || !$.fn.DataTable.isDataTable('#EntryTable')) return;
                var table = $('#EntryTable').DataTable();
                if (!table.rows({ search: 'applied' }).count()) {
                    message('No data to export', '#FF0000', 'white', 'error', 'Error');
                    return;
                }
                window.location.href = "{{ route('emailAssign.primaryEmailReportPdf') }}?" + $.param({
                    company_type: lastSearch.company_type,
                    company_id: lastSearch.company_id,
                    email_status: lastSearch.email_status,
                    search: table.search()
                });
            });

            $('#excel').on('click', function() {
                if (!$.fn.DataTable.isDataTable('#EntryTable')) return;
                var table = $('#EntryTable').DataTable();
                if (!table.rows({ search: 'applied' }).count()) {
                    message('No data to export', '#FF0000', 'white', 'error', 'Error');
                    return;
                }
                table.button('.buttons-excel').trigger();
            });

            $('#search').on('click', function() {
                var company_type = $('#company_type').val();
                var company_id = $('#company_id').val();
                var email_status = $('#email_status').val();
                var statusLabel = email_status ? $('#email_status option:selected').text() : '';

                if (!company_type) {
                    message('Please select company type', '#FF0000', 'white', 'error', 'Error');
                    return false;
                }
                if (!company_id) {
                    message('Please select company', '#FF0000', 'white', 'error', 'Error');
                    return false;
                }

                var companyName = $('#company_id option:selected').text();
                $('#excel, #pdf').prop('disabled', true).attr('title', 'Search first to download the report');

                var table = $('#EntryTable').DataTable({
                    initComplete: function() {
                        // hidden DataTables Excel button, triggered by #excel
                        new $.fn.dataTable.Buttons(table, {
                            buttons: [{
                                extend: 'excelHtml5',
                                title: 'Employee Primary Contact Email',
                                messageTop: company_type + ': ' + companyName +
                                    (statusLabel ? '  |  Email Status: ' + statusLabel : ''),
                                filename: function() {
                                    return 'primary_contact_email_' +
                                        companyName.trim().replace(/[^A-Za-z0-9]+/g, '_').replace(/^_+|_+$/g, '') + '_' +
                                        moment().format('DD-MM-YYYY');
                                },
                                exportOptions: {
                                    orthogonal: 'export'
                                },
                            }]
                        });
                        $('#excel').prop('disabled', false).attr('title', 'Download report as Excel');
                        $('#pdf').prop('disabled', false).attr('title', 'Download report as PDF');
                        lastSearch = {
                            company_type: company_type,
                            company_id: company_id,
                            email_status: email_status
                        };
                    },
                    processing: true,
                    serverSide: false,
                    ordering: false,
                    responsive: true,
                    paging: true,
                    bDestroy: true,
                    pageLength: 25,
                    ajax: {
                        url: "{{ route('emailAssign.getPrimaryEmailReport') }}",
                        type: 'get',
                        data: {
                            company_type: company_type,
                            company_id: company_id,
                            email_status: email_status,
                        },
                    },
                    columnDefs: [{
                        defaultContent: '-',
                        targets: '_all',
                    }],
                    columns: [{
                            title: 'SL#',
                            data: 'DT_RowIndex',
                        },
                        {
                            title: 'Employee',
                            data: 'full_name',
                            render: function(data, type, row) {
                                if (type === 'export') {
                                    return (row.full_name || '') + (row.emp_code ? ' (' + row.emp_code + ')' : '');
                                }
                                var html = '<span class="text-capitalize">' + esc(row.full_name) + '</span>';
                                if (row.emp_code) {
                                    html += '<br><small class="text-muted">' + esc(row.emp_code) + '</small>';
                                }
                                return html;
                            }
                        },
                        {
                            title: 'Company',
                            data: 'company',
                            render: function(data) {
                                return esc(data);
                            }
                        },
                        {
                            title: 'Primary Email',
                            data: 'office_email',
                            render: function(data, type) {
                                if (!data || !String(data).trim()) {
                                    return type === 'export' ? 'Not assigned' :
                                        '<span class="text-danger"><small>Not assigned</small></span>';
                                }
                                return esc(data);
                            }
                        },
                        {
                            title: 'Department',
                            data: 'depart_name',
                            render: function(data) {
                                return esc(data);
                            }
                        },
                        {
                            title: 'Designation',
                            data: 'desig_name',
                            render: function(data) {
                                return esc(data);
                            }
                        },
                    ]
                });
            });
        });
    </script>
@endsection
