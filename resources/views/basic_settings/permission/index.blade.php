@extends('../layout/' . $layout)

@section('subhead')
    <title>Permission</title>
@endsection


@section('subcontent')
    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }
    </style>
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Permission</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> New</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="dept_modal" class="modal fade" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">New Permission</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">

                        <div class="row" id="spinShowHide" style="display: none">
                            <div class="container position-relative text-center">
                                <div class="row hvr-icon-spin">
                                    <div class="logo">
                                        <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                            height="35" width="35" id="nslogo" class="hvr-icon spinner" />
                                    </div>
                                    <div class="position-absolute top-0 start-0"><img
                                            src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="35"
                                            width="35">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="g-col-12 mt-10">
                            <div class="form-group mt-3">
                                <div class="form-label-group in-border">
                                    <input type="text" form="myform" id="name_en" class="form-control"
                                         placeholder="Enter Permission Name"
                                        name="name_en" autocomplete="off">
                                    <label for="name_en">Enter Permission Name</label>
                                </div>
                            </div>

                            <div class="form-label-group in-border mt-3">
                                <select class="custom-select w-100 form-control select2" id="module_id" form="myform"
                                    name="module_id">
                                    <option>Select Module</option>
                                    <option value="1">Settings</option>
                                    <option value="2">PIM</option>
                                    <option value="2">Leave</option>
                                </select>
                                <label for="module_id">Module</label>
                            </div>

                            <div class="form-label-group in-border mt-3">
                                <select class="custom-select w-100 form-control select2" id="section_id" form="myform"
                                    name="section_id">
                                    <option>Select Permission</option>
                                    <option value="1">Create</option>
                                    <option value="2">Update</option>
                                    <option value="3">View</option>
                                    <option value="4">Print</option>
                                    <option value="5">Delete</option>
                                </select>
                                <label for="section_id">Permission</label>
                            </div>

                            <input type="text" hidden form="myform" class="form-control flex-1 text-center"
                                name="id" id="id" placeholder="id" value="{{ old('id') }}">
                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">
                        <button type="button" data-bs-dismiss="modal" onclick="document.getElementById('myform').reset();"
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>
                        <button type="button" onclick="FromsCheck();" form="myform"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i> Save</button>
                    </div>
                    <!-- END: Modal Footer -->
                </div>
            </div>
        </div>
    </form>
    <!-- END: New Order Modal hvr-grow-->

    <div class="box p-5">

        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y">
                    <th>SL#</th>
                    <th>Name</th>
                    <th>Module</th>
                    <th>Permission</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Created at</th>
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

        //Check Required Field if pass then call Save Function
        function FromsCheck() {

            var vname_en = document.getElementById('name_en').value;
            if (vname_en == '') {
                message('Role name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("name_en").focus();
                return false;
            }
            save();
            return true;

        }

        // Save data to database using ajax
        function save() {

            var allInputs = $("#myform").serialize();
            console.log(" Save Click :" + allInputs);

            if (firstValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#spinShowHide').show();
                    },
                    error: function(res) {
                        $('#spinShowHide').hide();

                        const ErrowArray = res.responseJSON['message'];
                        const EE = res.responseJSON['exception'];
                        const msgs = ErrowArray.split(':');
                        if (EE == 'ErrorException') {
                            message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                        } else {
                            message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                        }
                    },
                    complete: function() {
                        $('#spinShowHide').hide();
                    },
                    type: 'POST',
                    url: "{{ route('store.permission') }}", // Route
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: allInputs,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {
                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                            // table.ajax.reload();
                            $('#dept_modal').modal('hide');
                            document.getElementById('myform').reset();
                            $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                                $.switcher();
                            });
                        }
                    }
                });
            }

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
                                        'Status_value': 1
                                    },
                                    success: function(res) {

                                        message(res.messege, '#29912b', 'white', 'error',
                                            'Success');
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
            ajax: "{{ route('get-permission-data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'name_en',
                    name: 'name_en'
                },
                {
                    data: 'module_id',
                    render: function(data) {
                        if (data == 1) {
                            var html = 'Settings';
                            return html;
                        }else if(data == 2){
                            var html = 'PIM';
                            return html;
                        }else if(data == 3){
                            var html = 'Leave';
                            return html;
                        }
                    }
                },
                {
                    data: 'section_id',

                    render: function(data) {
                        if (data == 1) {
                            var html = 'Create';
                            return html;
                        }else if(data == 2){
                            var html = 'Update';
                            return html;
                        }else if(data == 3){
                            var html = 'View';
                            return html;
                        }else if(data == 4){
                            var html = 'Print';
                            return html;
                        }else if(data == 5){
                            var html = 'Delete';
                            return html;
                        }
                    }
                },
                {
                    data: "status",
                    render: function(data, type, row) {
                        if (data == 1) {
                            var idd = "'" + row.id + "'";
                            var html = '<input type="checkbox" checked id="isactive"  onchange="aChange(' +
                                idd + ')"/>';
                            return html;
                        } else {
                            var idd = "'" + row.id + "'";
                            var html = '<input type="checkbox" id="isactive"  onchange="aChange(' + idd +
                                ')"/>';
                            return html;
                        }
                        return data;
                    }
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
                        var vname_en = "'" + row.name_en + "'";
                        var module_id = "'" + row.module_id + "'";
                        var section_id = "'" + row.section_id + "'";

                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        html +=
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="edit_model(' +
                            idd + ',' + vname_en + ','+ module_id + ','+ section_id +');">';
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
