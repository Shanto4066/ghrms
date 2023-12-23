@extends('../layout/' . $layout)

@section('subhead')
    <title>All Weekend</title>
    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">All Weekend</h2>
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
                        <h2 class="fw-medium fs-base me-auto">New Weekend</h2>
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

                        <div class="row">

                            <div class="col-md-12 col-sm-12 col-lg-12 margin-top-after-radio">
                                <div class="form-label-group in-border mt-3">
                                    <select form="myform" class="custom-select w-100 form-control select2"
                                        onchange="getCompany(this.value)" id="company_type" name="company_type">
                                        <option selected>Choose...</option>
                                        <option value="BU">BU</option>
                                        <option value="SBU">SBU</option>
                                        <option value="BO">BO</option>
                                    </select>
                                    <label for="company_type">Company Type</label>
                                </div>
                            </div>

                            <div class="col-md-12 col-sm-12 col-lg-12">
                                <div class="form-label-group in-border mt-3">
                                    <select form="myform" class="custom-select w-100 form-control select2"

                                        id="company_id" name="company_id">
                                        <option selected value="">Choose...</option>
                                    </select>
                                    <label for="company_id">Company Name</label>
                                </div>
                            </div>
                            <div class="col-md-12 col-sm-12 col-lg-12">
                                <div class="form-label-group in-border mt-3">
                                    <select form="myform" name="weekend_name[]" class="custom-select w-100 form-control select2" id="weekend_name" multiple>
                                        <option value="Sunday">Sunday</option>
                                        <option value="Monday">Monday</option>
                                        <option value="Tuesday">Tuesday</option>
                                        <option value="Wednesday">Wednesday</option>
                                        <option value="Thursday">Thursday</option>
                                        <option value="Friday">Friday</option>
                                        <option value="Saturday">Saturday</option>
                                    </select>
                                    <label for="weekend_name">Weekend Days</label>
                                </div>
                            </div>


                            <input type="text" hidden form="myform" onkeyup="this.value = initCap(this.value);"
                                class="form-control flex-1 text-center" name="id" id="id" placeholder="id"
                                value="{{ old('id') }}">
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
                    <th>Company Name</th>
                    <th>Weekend</th>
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

            var company_type = document.getElementById('company_type').value;
            var company_id = document.getElementById('company_id').value;

            if (company_type == '') {
                message('Company Type Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("company_type").focus();
                return false;
            }

            if (company_id == '') {
                message('Company Name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("company_id").focus();
                return false;
            }
            save();
            return true;

        }

        // Save data to database using ajax
        function save() {

            var allInputs = $("#myform").serialize();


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
                    url: "{{ route('store.weekend') }}", // Route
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
                                    url: "{{ route('update-weekend-status') }}", // Route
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
                                    url: "{{ route('update-weekend-status') }}", // Route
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
            ajax: "{{ route('get-weekend-data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'company',
                    name: 'company'
                },
                {
                    data: 'weekend_name',
                    name: 'weekend_name'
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
                        var weekend_name = "'" + row.weekend_name + "'";
                        var company_type = "'" + row.company_type + "'";
                        var company_id = "'" + row.company_id + "'";

                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        html +=
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="edit_model(' +
                            idd + ',' + weekend_name + ',' + company_type + ','+company_id+');">';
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
        function edit_model(idd, weekend_name, company_type,company_id) {

            $('#company_type').val(company_type).change();
            $('#weekend_name').val(weekend_name).change();


            document.getElementById("id").value = idd;
            $('#dept_modal').modal('show');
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
                url: "{{ route('destroy-weekend') }}", // Route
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

        $(document).ready(function() {
            $('.select2').select2();
        });

        $(document).ready(function() {


            $("#company_id").select2({
                dropdownParent: $("#dept_modal")
            });
            $("#company_type").select2({
                dropdownParent: $("#dept_modal")
            });


            $("#weekend_name").select2({
                dropdownParent: $("#dept_modal")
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

        function getMaxEmp(event) {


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
                url: "{{ route('pimgetMaxEmpCode') }}", // Route
                data: {
                    'dashcode': event
                },
                success: function(res) {
                    $("#emp_code").val(res[0][0]['mcode']);

                }
            });

        }
    </script>
@endsection
