@extends('../layout/' . $layout)

@section('subhead')
    <title>Phone & Ext Report</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        .item {
            margin-left: 27px;
            padding-top: 27px;
        }

        .timeline-item {
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        @media only screen and (max-width: 600px) {
            .card-element-item {
                margin: 0px 79px auto;
                float: none;
            }
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Phone & Ext Report</h2>
    </div>
    <div class="intro-y box mb-2">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('phoneAssign.pdfReport') }}" method="get">
                    <div class="row">
                        <div class="col-md-3">
                            <label for=""><b>Company Type</b></label>
                            <select name="company_type" class="form-control form-control-sm select2 mt-1" id="company_type">
                                <option value="">Select one</option>
                                <option value="BU">BU</option>
                                <option value="SBU">SBU</option>
                                <option value="BO">BO</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for=""><b>Company</b></label>
                            <select name="company_id" class="form-control form-control-sm select2 mt-1" id="company_id">
                                <option value="">Select company type</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for=""><b>Type</b></label>
                            <select name="type" class="form-control form-control-sm select2 mt-1" id="type">
                                <option value="">Select one</option>
                                <option value="Landline Phone Number">Landline Phone Number</option>
                                <option value="Mobile Number">Mobile Number</option>
                                <option value="IP Telephone Number">IP Phone Number</option>
                                <option value="Extension Number"> Extension Number</option>
                            </select>
                        </div>
                        <div class="col-md-3 py-5">
                            <button type="submit" class="btn btn-primary" id="pdf"><i class="fa fa-file-pdf"></i>
                                &nbsp;
                                PDF</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="box p-5">
        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>

            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
@endsection

@section('script')
    <script>
        const BUs = @json($BU);
        const SBUs = @json($SBU);
        const BRANDs = @json($BRAND);

        // change company type
        $('#company_type').on('change', function() {
            var company_type = $(this).val();
            if (company_type == 'BU') {
                $('#company_id').empty();
                $('#company_id').select2({
                    placeholder: "=Select BU=",
                    data: prefixCompanyIds(BUs, 'BU'),
                    allowClear: true,
                });
                $('#company_id').val('').trigger('change');
            } else if (company_type == 'SBU') {
                $('#company_id').empty();
                $('#company_id').select2({
                    placeholder: "=Select SBU=",
                    data: prefixCompanyIds(SBUs, 'SBU'),
                    allowClear: true,
                });
                $('#company_id').val('').trigger('change');
            } else if (company_type == 'BO') {
                $('#company_id').empty();
                $('#company_id').select2({
                    placeholder: "=Select BO=",
                    data: prefixCompanyIds(BRANDs, 'BO'),
                    allowClear: true,
                });
                $('#company_id').val('').trigger('change');
            }
        });

        function prefixCompanyIds(data, prefix) {
            return data.map(function(item) {
                return {
                    // id: prefix + '-' + item.id,
                    id: item.id,
                    text: item.text
                };
            });
        }

        $(document).ready(function() {
            $('.select2').select2();

            var aTable = $('#EntryTable').DataTable({
                processing: false,
                serverSide: false,
                ordering: false,
                responsive: true,
                paging: true,
                bDestroy: true,
                pageLength: 10,
                dom: 'Bfrtip',
                buttons: [{
                    extend: ['excel'],

                    messageTop: function() {
                        var company_name = $('#company_id option:selected').text();
                        if (company_name == 'Select One') {
                            return '';
                        } else {
                            return company_name;
                        }
                    },

                    className: 'btn btn-sm btn-outline-primary',
                    exportOptions: {
                        columns: ':visible'
                    },

                    filename: function() {
                        var company_name = $('#company_id option:selected').text();
                        if (company_name == 'Select One') {
                            return 'phone_and_extention_details';
                        } else {
                            return 'phone_and_extention_details_of_' + company_name;
                        }
                    }
                }],
                initComplete: function(row, data) {
                    var api = this.api();
                    var sk = api.column(0).data().unique().count();
                    var info = api.page.info();
                    var rowstot = info.recordsTotal;

                    // Select2 status defult value set and search
                    api.column(6).data().unique().sort().each(function(d, j) {
                        $("#company_id").append(new Option(d, d));
                    });
                    api.column(4).data().unique().sort().each(function(d, j) {
                        $("#type").append(new Option(d, d));
                    });

                    var info = aTable.page.info();
                },

                ajax: "{{ route('phoneAssign.datareport') }}",
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                columns: [{
                        title: 'SL#',
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        title: 'User Name',
                        render: function(data, type, row) {
                            if (row.assign_type == 1) {
                                var html = '';

                                html += '<span class="text-capitalize">' + row.emp.full_name +
                                    '</span>';
                                return html;
                            } else {
                                var html = '';
                                html += '<span class="text-capitalize">' + row.name + '</span>';

                                return html;
                            }
                        }
                    },
                    {
                        title: 'Department',
                        render: function(data, type, row) {
                            if (row.assign_type == 1) {
                                var html = '';

                                html += '<span class="text-capitalize">' + row.emp.depart_name +
                                    '</span>';
                                html += '<br>';

                                return html;
                            } else {
                                var html = '';
                                html += '-'
                                return html;
                            }
                        }
                    },
                    {
                        title: 'Number',
                        render: function(data, type, row) {

                            var number = row.phone_ext.number ? row.phone_ext.number : 'N/A';

                            var branch = row.phone_ext.branch ? row.phone_ext.branch.branch_name :
                                'N/A';
                            var html = '';
                            html += '<span class="text-capitalize">' + number + '</span>';

                            return html;
                        }
                    },
                    {
                        title: 'Type',
                        data: 'type'
                    },

                    // {
                    //     title: ' Assign By & Date',
                    //     render: function(data, type, row) {
                    //         var assign_date = moment(row.assign_date).format('DD-MMM-YYYY');
                    //         var html = '';
                    //         html += '<span class="text-capitalize">' + row.assignby.f_name +
                    //             '</span>';
                    //         html += '<br>';
                    //         html += '<span class="w3-text-blue">' + assign_date + '</span>';
                    //         return html;
                    //     }
                    // },

                    {
                        title: 'Location',
                        render: function(data, type, row) {
                            var location = row.branch ? row.branch.branch_name : '-';
                            var site_details = row.site_details ? row.site_details : '';
                            var html = '';
                            html += '<span class="text-capitalize">' + location + '</span>';
                            return html;
                        }
                    },
                    {
                        title: 'Company',
                        data: 'company',
                        visible: false
                    }
                ]

            });

            // $('#company_id').on('change', function() {
            //     if (this.value == '') {
            //         aTable.columns(6).search('', true, false, false).draw(false);
            //     } else {
            //         regExSearch = '^' + this.value + '$';
            //         aTable.columns(6).search(regExSearch, true, false).draw();
            //     }
            // });

            // $('#type').on('change', function() {
            //     if (this.value == '') {
            //         aTable.columns(4).search('', true, false, false).draw(false);
            //     } else {
            //         regExSearch = '^' + this.value + '$';
            //         aTable.columns(4).search(regExSearch, true, false).draw();
            //     }
            // });

            $("#pdf").click(function() {
                var company_type = $('#company_type').val();
                var company_id = $('#company_id').val();
                var type = $('#type').val();

                // ajax call
                $.ajax({
                    // url: "{{ route('phoneAssign.pdfReport') }}",
                    url: "{{ route('phoneAssign.pdfReport') }}",
                    type: "get",
                    data: {
                        company_type: company_type,
                        company_id: company_id,
                        type: type,
                    },
                    success: function(data) {

                    }
                })
            });
        });
    </script>
@endsection
