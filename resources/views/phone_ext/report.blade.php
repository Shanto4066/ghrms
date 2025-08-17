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
                <div class="row">

                    <div class="col-md-6">
                        <label for=""><b>Company Type</b></label>
                        <select name="company_id" class="form-control form-control-sm select2 mt-1" id="company_id">
                            <option value="">Select One</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for=""><b>Type</b></label>
                        <select name="type" class="form-control form-control-sm select2 mt-1" id="type">
                            <option value="">Select One</option>
                        </select>
                    </div>
                </div>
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
                    buttons: [
                        {
                            extend: 'csv',
                            className: 'btn btn-sm btn-outline-primary ',
                            exportOptions: {
                                columns: ':visible'
                            },
                            filename: 'phone_and_extention_details'
                        },
                        {
                            extend: 'excel',
                            className: 'btn btn-sm btn-outline-primary',
                            exportOptions: {
                                columns: ':visible'
                            },
                            filename: 'phone_and_extention_details'
                        }
                    ],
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
                                // console.log(row.branch);

                                var branch = row.phone_ext.branch ? row.phone_ext.branch.branch_name :
                                    'N/A';
                                var html = '';
                                html += '<span class="text-capitalize">' + number + '</span>';

                                return html;
                            }
                        },
                        {
                            title: 'Type',
                            data: 'type',
                            // render: function(data, type, row) {
                            //     var type = row.type;
                            //     var html = '';
                            //     html += '<span class="text-capitalize">' + type + '</span>';
                            //     return html;
                            // }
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

                $('#company_id').on('change', function() {
                    if (this.value == '') {
                        aTable.columns(6).search('', true, false, false).draw(false);
                    } else {
                        regExSearch = '^' + this.value + '$';
                        aTable.columns(6).search(regExSearch, true, false).draw();
                    }
                });
                $('#type').on('change', function() {
                    if (this.value == '') {
                        aTable.columns(4).search('', true, false, false).draw(false);
                    } else {
                        regExSearch = '^' + this.value + '$';
                        aTable.columns(4).search(regExSearch, true, false).draw();
                    }
                });
            });
        </script>
    @endsection
