@extends('../layout/' . $layout)

@section('subhead')
    <title>Leave Entitlements</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Leave Entitlements</h2>
        <div class="w-sm-auto d-flex mb-3">
            <a href="{{ route('create.entitlement') }}" class="btn btn-sm btn-info"><i class="fa fa-plus"></i> &nbsp; New
                Entitlement</a>
        </div>
    </div>


    <div class="box p-5">

        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y">
                    <th>SL#</th>
                    <th>Name</th>
                    <th>Leave Type</th>
                    <th>Allocation</th>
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
    <script>
        //Call New Form
        function new_button() {
            $('#leave_entitlement_modal').modal('show');
        }

        $(document).ready(function() {
            $('.select2').select2();
        });

        $(document).ready(function() {
            $("#company_type").select2({
                dropdownParent: $("#leave_entitlement_modal")
            });
            $("#leave_type1").select2({
                dropdownParent: $("#leave_entitlement_modal")
            });
        });

        $(document).ready(function() {
            $("#company_id").select2({
                dropdownParent: $("#leave_entitlement_modal")
            });

        });
        $(document).ready(function() {
            $("#employee_id").select2({
                dropdownParent: $("#leave_entitlement_modal")
            });

        });
        $(document).ready(function() {
            $("#leave_type").select2({
                dropdownParent: $("#leave_entitlement_modal")
            });
        });

        function getCompany(type) {

            if (type == 'Choose...') {
                $("#company_id").empty();
                var option = "<option value=''>Choose...</option>";
                $("#company_id").append(option).trigger('change');
            }

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                },
                error: function(res) {
                    $("#llogo").removeClass("spinner");

                    var errorMessage = res.status + ': ' + res.statusText
                    message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                },
                type: 'GET',
                url: "{{ route('pimgetCompany') }}", // Route
                data: {
                    'pType': type
                },
                success: function(res) {

                    // $("#machine_id").val(res[0][0]['maid']);
                    var len = 0;
                    if (res.data != null) {
                        len = res.data.length;
                        $("#company_id").empty();
                    }

                    if (len > 0) {
                        for (var i = 0; i < len; i++) {
                            var id = res.data[i].id;
                            var name = res.data[i].name;
                            var cod = res.data[i].cod;

                            var option = "<option value='" + id + "' data-value='" + cod + "'>" + name + " | " +
                                cod.replace('-', '') + "</option>";

                            $("#company_id").append(option).trigger('change');
                        }
                    }

                }
            });
        }
    </script>
    <script>
        var firstValue = $("#myform").serialize();
        var ListRowID = "";


        //Check Required Field if pass then call Save Function
        function FromsCheck() {

            var leave_type = document.getElementById('leave_type').value;

            if (leave_type == '') {
                message('Leave Type Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("leave_type").focus();
                return false;
            }
            save();
            return true;

        }

        //DataTable
        aTable = $('#EntryTable').DataTable({
            processing: false,
            serverSide: false,
            responsive: true,
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
                // "orderable": false,
            }],
            ajax: "{{ route('get-leave-entitlement-data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    // data: 'full_name',
                    // name: 'full_name'
                    render: function(data, type, row) {
                        var idd = "'" + row.id + "'";

                        var html = '';
                        html += row.full_name;
                        html += '<br>';
                        html += '<span class="badge w3-blue">' + row.emp_code + '</span>';
                        return html;
                    }

                },
                {
                    data: 'leave_name',
                    name: 'leave_name'
                },
                {
                    data: 'allocation',
                    name: 'allocation'
                },
                {
                    data: 'createdBy',
                    name: 'createdBy'
                },
                {
                    render: function(data, type, row) {
                        return moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                    }
                },
                {
                    render: function(data, type, row) {
                        var idd = "'" + row.id + "'";

                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        html +=
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="edit_model(' +
                            idd + ');">';
                        html += '<i class="ri-arrow-up-line"></i> | EDIT</button>';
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
        function edit_model(idd) {

            document.getElementById("id").value = idd;
            $('#leave_entitlement_modal').modal('show');
            firstValue = $("#myform").serialize();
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
                url: "{{ route('destroy-leaveType') }}", // Route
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
