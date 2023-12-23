@extends('../layout/' . $layout)

@section('subhead')
    <title>Assigned Permissions</title>
@endsection


@section('subcontent')
    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }
    </style>
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Assigned Permissions</h2>
        <div class="w-sm-auto d-flex mb-3">
            <a href="{{ route('create-new-assign-permission') }}" class="btn btn-sm btn-info"><i class="fa fa-plus"></i> &nbsp; New</a>
        </div>
    </div>

    <div class="box p-5">

        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y">
                    <th>SL#</th>
                    <th>Name</th>
                    <th>Total Permission</th>
                    <th>Created By</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $('.select2').select2();

        $("#module_id").select2({
            dropdownParent: $("#dept_modal")
        });

        $("#section_id").select2({
            dropdownParent: $("#dept_modal")
        });

        var firstValue = $("#myform").serialize();
        var ListRowID = "";

        //Call New Form
        function new_button() {
            $('#dept_modal').modal('show');
        }

        //DataTable
        aTable = $('#EntryTable').DataTable({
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

                                    url: "{{ route('update-perms-status') }}", // Route

                                    data: {
                                        'rowId': ListRowID,
                                        'Status_value': 1,
                                    },
                                    success: function(res) {
                                        message(res.messege, '#29912b', 'white', 'error','Success');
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
                                    url: "{{ route('update-perms-status') }}", // Route
                                    data: {
                                        'rowId': ListRowID,
                                        'Status_value': 0
                                    },
                                    success: function(res) {
                                        message(res.messege, '#29912b', 'white', 'error',
                                            'Success');
                                    }
                                })
                            }
                        });
                    }
                }

            },
            ajax: "{{ route('get-assign-permission-data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                },
                {
                    data: 'role_name',
                    name: 'role_name',
                },

                {
                    data: 'total_perm',
                    name: 'total_perm',
                },
                {
                    data: 'createdBy',
                    name: 'createdBy',
                },
                {
                    render: function(data, type, row) {
                        return moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                    }
                },
                {
                    render: function(data, type, row) {
                        var idd = "'" + row.id + "'";
                        var role_id = "'" + row.role_id + "'";

                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                            html += '<a href="/edit-assign-permission/'+row.role_id +'" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px">';
                            html +='<i class="ri-arrow-up-line"></i> | EDIT</a>'
                        html +=
                            '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 80px" onclick="del(' +
                            idd + ');">';
                        html += '<i class="ri-arrow-up-line"></i> | DEL</button>';
                        html += '</div>';
                        return html;
                    }
                },
            ]
        });

        //Edit Model
        function edit_model(idd, name,module_id,section_id) {
            document.getElementById("name_en").value = name;
            document.getElementById("id").value = idd;
            $('#dept_modal').modal('show');
            firstValue = $("#myform").serialize();
            $('#module_id').val(module_id).change();
            $('#section_id').val(section_id).change();
        }

        // Get Row ID for Edit
        function aChange(rowID) {
            ListRowID = rowID;
        }

        //Delete Row Data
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
                url: "{{ route('destroy-permission') }}", // Route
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
