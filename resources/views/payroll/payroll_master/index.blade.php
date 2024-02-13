@extends('../layout/' . $layout)

@section('subhead')
    <title>Payroll Policy</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        table tr {
            white-space: nowrap;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Payroll Policy</h2>
        <div class="w-sm-auto d-flex mb-3">
            <a href="{{ route('payroll.createNewPayrollPolicy') }}" class="btn btn-sm btn-info"><i class="fa fa-plus"></i>
                &nbsp; New
                Payroll Policy</a>
        </div>
    </div>

    <div class="box p-5">
        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y-">
                    <th>SL#</th>
                    <th>Company Type</th>
                    <th>Company Name</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Create Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
@endsection

@section('script')
    <script>
        // data table
        $(document).ready(function() {

            aTable = $('#EntryTable').DataTable({
                responsive: true,
                processing: false,
                serverSide: false,

                initComplete: function(settings, json) {
                    $.switcher();

                    const element1 = document.querySelectorAll('#isactive');
                    if (element1.length !== 0) {
                        for (var i = 0; i < element1.length; i++) {
                            element1[i].addEventListener('change', function() {
                                if ($(this).prop("checked") == true) {

                                    $.ajax({
                                        beforeSend: function() {
                                            $("#llogo").addClass("spinner");
                                        },
                                        error: function() {
                                            $("#llogo").removeClass("spinner");
                                        },
                                        complete: function() {
                                            $("#llogo").removeClass("spinner");
                                        },
                                        type: "GET",
                                        url: "{{ route('update-payroll-policy-master-status') }}", // Route
                                        data: {
                                            'rowId': ListRowID,
                                            'Status_value': 1
                                        },
                                        success: function(res) {
                                            message(res.mes, '#29912b', 'white',
                                                'error', 'Success');
                                        }
                                    })

                                } else {

                                    $.ajax({
                                        beforeSend: function() {
                                            $("#llogo").addClass("spinner");
                                        },
                                        error: function() {
                                            $("#llogo").removeClass("spinner");
                                        },
                                        complete: function() {
                                            $("#llogo").removeClass("spinner");
                                        },
                                        type: "GET",
                                        url: "{{ route('update-payroll-policy-master-status') }}", // Route
                                        data: {
                                            'rowId': ListRowID,
                                            'Status_value': 0
                                        },
                                        success: function(res) {
                                            message(res.mes, '#29912b', 'white',
                                                'error', 'Success');
                                        }
                                    })
                                }
                            });
                        }
                    }

                },

                ajax: "{{ route('payroll.get-payroll-policy-lists') }}",
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {

                        data: 'company_type',
                        name: 'company_type',
                    },
                    {
                        data: 'company',
                        name: 'company',
                    },
                    {
                        data: 'effective_date',
                        render: function(data, type, row) {
                            return moment(row.effective_date).format("DD-MMM-YYYY");
                        }
                    },

                    {
                        data: 'status',
                        render: function(data, type, row) {
                            if (data == 1) {
                                var idd = "'" + row.id + "'";
                                var html =
                                    '<input type="checkbox" checked id="isactive"  onchange="aChange(' +
                                    idd + ')"/>';
                                return html;
                            } else {
                                var idd = "'" + row.id + "'";
                                var html =
                                    '<input type="checkbox" id="isactive"  onchange="aChange(' +
                                    idd + ')"/>';
                                return html;
                            }
                            return data;
                        }
                    },
                    {
                        render: function(data, type, row) {
                            return moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                        }
                    },

                    {
                        render: function(data, type, row) {
                            var idd = "'" + row.id + "'";
                            var code = "'" + row.code + "'";
                            var item_name = "'" + row.item_name + "'";
                            var type = "'" + row.type + "'";

                            var html = '';
                            html += '<div class="row align-items-center">';

                            html +=
                                '<a href="/payroll-policy-details/' + row.id +
                            '" class="btn btn-sm btn-info hvr-grow m-1 w3-text-white" style="width: 30px">';
                            html += '<i class="fa fa-eye"></i> </a>';

                            html +=
                                '<button type="button" onclick="editPayroll(' + row.id + ')" class="btn btn-sm btn-primary hvr-grow m-1 w3-text-white" style="width: 30px" onclick="edit(' +
                                idd + ',' + code + ',' + item_name + ',' + type + ');">';
                            html += '<i class="fa fa-edit"></i> </button>';

                            html +=
                                '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1 w3-text-white" style="width: 30px" onclick="del(' +
                                idd + ');">';
                            html += '<i class="fa fa-trash"></i> </button>';

                            html += '</div>';
                            return html;

                        }
                    },
                ],
            });
        });

        function aChange(rowID) {
            ListRowID = rowID;
        }

        function editPayroll(id) {
            window.location.href = route('payroll.edit', [id]);

        }

        function del(del_id) {
            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                    $("#loading-overlay").show();
                },
                error: function(res) {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                    var errorMessage = res.status + ': ' + res.statusText
                    message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                },
                type: 'GET',
                url: "{{ route('destroy-payroll-policy') }}", // Route
                data: {
                    'del_id': del_id
                },
                success: function(res) {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                    } else {
                        message(res.messege, '#29912b', 'white', 'error', 'Success');

                        $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                            $.switcher();
                        });
                    }
                }
            });

        }
    </script>
@endsection
