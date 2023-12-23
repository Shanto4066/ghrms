@extends('../layout/' . $layout)

@section('subhead')
    <title>All Branches</title>
    <style>
        fieldset,
        legend {
            all: revert;
        }

        legend {
            color: #000;
            font-weight: bold;
        }

        .field-set-office-contact {
            border-color: #a74eff73;
            border-style: solid;
        }

        .field-set-personal-contact {
            border-color: #2d3fe975;
            border-style: solid;
        }

        .field-set-branch-address-info{
            border-color: #2de9c381;
            border-style: solid;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">All Branches</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> New</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="dept_modal" class="modal fade" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">New Branch</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body">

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
                        <input type="text" hidden form="myform" onkeyup="this.value = initCap(this.value);"
                                class="form-control flex-1 text-center" name="id" id="id" placeholder="id"
                                value="{{ old('id') }}">
                        <fieldset class="field-set-office-contact">
                            <legend>Branch Information</legend>
                            <div class="container">
                                <div class="row">

                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" id="branch_name" class="form-control" placeholder="Enter Name" name="branch_name" autocomplete="off">
                                                <label for="branch_name">Name</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="branch_email" class="form-control" form="myform" placeholder="Enter Email" name="branch_email" autocomplete="off">
                                                <label for="branch_email">Email</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" id="branch_phone" class="form-control" placeholder="Enter Phone" name="branch_phone" autocomplete="off">
                                                <label for="branch_phone">Phone</label>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="field-set-personal-contact mt-3">
                            <legend>Branch Contact Information</legend>
                            <div class="container">
                                <div class="row">

                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" id="branch_contact_name" class="form-control" placeholder="Enter Name" name="branch_contact_name" autocomplete="off">
                                                <label for="branch_contact_name">Name</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" id="branch_contact_designation" class="form-control" placeholder="Enter Designation" name="branch_contact_designation" autocomplete="off">
                                                <label for="branch_contact_designation">Designation</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="branch_contact_phone" class="form-control" form="myform" placeholder="Enter Address" name="branch_contact_phone" autocomplete="off">
                                                <label for="branch_contact_phone">Phone</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" id="branch_contact_email" class="form-control" form="myform" placeholder="Enter Email" name="branch_contact_email" autocomplete="off">
                                                <label for="branch_contact_email">Email</label>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </fieldset>

                        <fieldset class="field-set-branch-address-info mt-3">
                            <legend>Branch Addres Information</legend>
                            <div class="container">
                                <div class="row">

                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" id="branch_address" class="form-control" placeholder="Enter Address" name="branch_address" autocomplete="off">
                                                <label for="branch_address">Address</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" id="division" class="form-control" placeholder="Enter Address" name="division" autocomplete="off">
                                                <label for="division">Division</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" id="branch_district" class="form-control" placeholder="Enter Address" name="branch_district" autocomplete="off">
                                                <label for="branch_district">District / State</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" id="branch_post_code" class="form-control" placeholder="Enter Address" name="branch_post_code" autocomplete="off">
                                                <label for="branch_post_code">Post Code</label>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-3">
                                            <div class="form-label-group in-border">
                                                {{-- <input type="text" form="myform" id="branch_post_country" class="form-control" placeholder="Enter Address" name="branch_post_country" autocomplete="off"> --}}
                                                <select form="myform" name="branch_post_country" id="branch_post_country" class="form-control">
                                                    <option value="">Choose...</option>
                                                    {!! Country('BD') !!}
                                                </select>
                                                <label for="branch_post_country">Country</label>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </fieldset>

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
        var firstValue = $("#myform").serialize();

        var ListRowID = "";

        //Call New Form
        function new_button() {
            $('#dept_modal').modal('show');
        }

        //Check Required Field if pass then call Save Function
        function FromsCheck() {

            var vname_en = document.getElementById('branch_name').value;
            if (vname_en == '') {
                message('Branch name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("branch_name").focus();
                return false;
            }
            // var branch_phone = document.getElementById('branch_phone').value;
            // if (branch_phone == '') {
            //     message('Branch Phone Field is Empty!', '#FF0000', 'white', 'error', 'Error');
            //     document.getElementById("branch_phone").focus();
            //     return false;
            // }
            save();
            return true;

        }

        // Save data to database using ajax
        function save() {

            var allInputs = $("#myform").serialize();
            console.log(allInputs);
            // console.log(" Save Click :" + allInputs);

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
                    url: "{{ route('store.branch') }}", // Route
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
                                    url: "{{ route('update-branch-status') }}", // Route
                                    data: {
                                        'rowId': ListRowID,
                                        'Status_value': 1
                                    },
                                    success: function(res) {
                                        message(res.mes, '#29912b', 'white', 'error',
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
                                    url: "{{ route('update-branch-status') }}", // Route
                                    data: {
                                        'rowId': ListRowID,
                                        'Status_value': 0
                                    },
                                    success: function(res) {
                                        message(res.mes, '#29912b', 'white', 'error',
                                            'Success');
                                    }
                                })
                            }
                        });
                    }
                }

            },
            ajax: "{{ route('get-branch-data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'branch_name',
                    name: 'branch_name'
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
                        var vname_en = "'" + row.branch_name + "'";
                        var phone = "'" + row.branch_phone + "'";

                        var branch_email = "'" + row.branch_email + "'";
                        var branch_contact_name = "'" + row.branch_contact_name + "'";
                        var branch_contact_designation = "'" + row.branch_contact_designation + "'";
                        var branch_contact_phone = "'" + row.branch_contact_phone + "'";
                        var branch_contact_email = "'" + row.branch_contact_email + "'";
                        var branch_address = "'" + row.branch_address + "'";
                        var branch_district = "'" + row.branch_district + "'";
                        var division = "'" + row.division + "'";
                        var branch_post_code = "'" + row.branch_post_code + "'";
                        var branch_post_country = "'" + row.branch_post_country + "'";

                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        html +=
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="edit_model(' +
                            idd + ',' + vname_en + ','+phone+','+branch_email+','+branch_contact_name+','+branch_contact_designation+','+branch_contact_phone+','+branch_contact_email+','+branch_address+','+branch_district+','+division+','+branch_post_code+','+branch_post_country+');">';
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
        function edit_model(idd, name, phone, branch_email, branch_contact_name,branch_contact_designation,branch_contact_phone,branch_contact_email,branch_address,branch_district,division,branch_post_code,branch_post_country) {
            document.getElementById("branch_name").value = name;
            document.getElementById("branch_phone").value = phone;

            document.getElementById("branch_email").value = branch_email;
            document.getElementById("branch_contact_name").value = branch_contact_name;
            document.getElementById("branch_contact_designation").value = branch_contact_designation;
            document.getElementById("branch_contact_phone").value = branch_contact_phone;
            document.getElementById("branch_contact_email").value = branch_contact_email;
            document.getElementById("branch_address").value = branch_address;
            document.getElementById("branch_district").value = branch_district;
            document.getElementById("branch_post_code").value = branch_post_code;
            document.getElementById("branch_post_country").value = branch_post_country;
            document.getElementById("division").value = division;

            document.getElementById("id").value = idd;
            $('#dept_modal').modal('show');
            firstValue = $("#myform").serialize();
            console.log("Edit Click :" + firstValue);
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
                url: "{{ route('destroy-branch') }}", // Route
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
