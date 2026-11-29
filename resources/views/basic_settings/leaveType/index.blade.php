@extends('../layout/' . $layout)

@section('subhead')
    <title>All Leave Type</title>
    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">All Leave Type</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> New</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="dept_modal" class="modal fade" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">New Leave Type</h2>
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

                        <div class="g-col-12 mt-10">
                            <div class="form-group mt-3">
                                <div class="form-label-group in-border">
                                    <input type="text" form="myform" id="leave_name" class="form-control"
                                        onkeyup="this.value = initCap(this.value);" placeholder="Enter Leave Type Name"
                                        name="leave_name" data-translit-to="#leave_name_bn" autocomplete="off">
                                    <label for="leave_name">Leave Type Name</label>
                                </div>

                                <div class="form-label-group in-border mt-3">
                                    <input type="text" form="myform" id="leave_name_bn" class="form-control"
                                        placeholder="ছুটির ধরন লিখুন (বাংলা)" name="leave_name_bn"
                                        data-translit-suggest autocomplete="off">
                                    <label for="leave_name_bn">ছুটির ধরন (বাংলা)</label>
                                </div>

                                <div class="form-label-group in-border mt-3">
                                    <input type="text" form="myform" id="short_code" class="form-control"
                                        placeholder="Enter Leave Short Code" name="short_code" autocomplete="off">
                                    <label for="short_code">Short Code</label>
                                </div>

                                <div class="form-label-group in-border">

                                    <select name="gender_specification" form="myform" id="gender_specification"
                                        class="form-control select2">
                                        <option value="all" selected>All</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <label for="gender_specification">Gender Specification</label>
                                </div>

                                <div class="form-label-group in-border">
                                    <input type="text" form="myform" id="number_of_days" class="form-control"
                                        placeholder="Enter Number Of Days" name="number_of_days" autocomplete="off">
                                    <label for="number_of_days">Number Of Days</label>
                                </div>

                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="form-label-group in-border mt-3">
                                        <select class="custom-select w-100 form-control select2" form="myform"
                                            id="emp_type_id" name="emp_type_ids[]" multiple>

                                            @foreach ($emp_types as $emp_type)
                                                <option value="{{ $emp_type->id }}">
                                                    {{ ucfirst($emp_type->name) }}
                                                </option>
                                            @endforeach

                                        </select>
                                        <label for="employee_type">Employee Type Who Are Not Eligible</label>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <div class="form-label-group in-border mt-3">
                                        <select form="myform" class="form-control select2" name="responsible_person"
                                            id="responsible_person">
                                            <option value="No">No</option>
                                            <option value="Yes">Yes</option>
                                        </select>
                                        <label><b>Allow Responsible Person On Leave</b></label>
                                    </div>

                                </div>

                                <div class="mt-3">
                                    <div class="form-label-group in-border mt-3">
                                        <select form="myform" class="form-control select2" id="max_days_apply">
                                            <option value="1">No</option>
                                            <option value="2">Yes</option>
                                        </select>
                                        <label><b>Maximum Days Apply</b></label>
                                    </div>

                                </div>

                                <div class="max-days-apply-entry" style="display: none;">
                                    <div class="form-label-group in-border mt-4">
                                        <input type="text" form="myform" name="max_days_apply" id="max_days_apply_value"
                                            class="form-control" placeholder="Enter How Many Months" autocomplete="off">
                                        <label for="max_days_apply">Enter How Many Days</label>
                                    </div>
                                </div>

                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="form-label-group in-border mt-3">
                                        <select class="custom-select w-100 form-control select2" form="myform"
                                            id="exclude_leave_day" name="exclude_leave_days[]" multiple>

                                            <option value="1">Weekend</option>
                                            <option value="2">Holiday</option>

                                        </select>
                                        <label for="employee_type">Allow Exclude Leave Days Count</label>
                                    </div>
                                </div>

                                <div class="col-md-12 col-sm-12 col-lg-12">
                                    <div class="form-label-group in-border mt-3">
                                        <select class="custom-select w-100 form-control select2" form="myform"
                                            id="deny_leave_in_between" name="deny_leave_in_betweens[]" multiple>

                                            <option value="1">Weekend</option>
                                            <option value="2">Holiday</option>

                                        </select>
                                        <label for="employee_type">Deny Leave In Between</label>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <div class="form-label-group in-border mt-3">
                                        <select form="myform" class="form-control select2" name="leave_apply_without_balance" id="leave_apply_without_balance">
                                            <option value="1">Yes</option>
                                            <option value="2">No</option>
                                        </select>
                                        <label><b>Allow Leave Apply Without Balance</b></label>
                                    </div>

                                </div>

                                <div class="mt-3">
                                    <label><b>Carry Forward</b></label>
                                    <div class="d-flex flex-column flex-sm-row mt-2">
                                        <div class="form-check me-2">
                                            <input id="carry_forward" class="" type="checkbox" data-on="Yes"
                                                data-off="No">
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" form="myform" id="carry_forward_value" name="carry_forward"
                                    value="0">

                                <div class="carry-forward-entry" style="display: none;">
                                    <div class="form-label-group in-border mt-4">
                                        <input type="text" form="myform" id="how_many_months" class="form-control"
                                            placeholder="Enter How Many Months" name="how_many_months"
                                            autocomplete="off">
                                        <label for="how_many_months">Enter How Many Months</label>
                                    </div>

                                    <div class="form-label-group in-border mt-2">
                                        <input type="text" form="myform" id="maximum_days_for_carry_fwd"
                                            class="form-control" placeholder="Enter Maximum Days For Carry Forward"
                                            name="maximum_days_for_carry_fwd" autocomplete="off">
                                        <label for="maximum_days_for_carry_fwd">Enter Maximum Days For Carry
                                            Forward</label>
                                    </div>
                                </div>




                            </div>
                            <input type="text" hidden form="myform" class="form-control flex-1 text-center"
                                name="id" id="id" placeholder="id" value="{{ old('id') }}">
                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">
                        <button type="button" data-bs-dismiss="modal"
                            onclick="document.getElementById('myform').reset();"
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>
                        <button type="button" onclick="FromsCheck();" form="myform"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Save</button>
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
                    <th>Number Of Days</th>
                    <th>Carry Forward</th>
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
    <script src="{{ asset('/resources/js/avro-v1.1.4.min.js') }}"></script>
    <script src="{{ asset('/resources/js/bangla-transliteration.js') }}"></script>
    <script type="text/javascript">
        $("#carry_forward").change(function() {

            var isChecked = $(this).is(':checked');
            var selectedData;
            var $switchLabel = $('.switch-label');

            if (isChecked) {
                selectedData = $switchLabel.attr('data-on');
                $("#carry_forward_value").prop("value", 1);
                $('.carry-forward-entry').css('display', '');
            } else {
                selectedData = $switchLabel.attr('data-off');
                $("#carry_forward_value").prop("value", 0);
                $("#how_many_months").prop("value", 0);
                $("#maximum_days_for_carry_fwd").prop("value", 0);
                $('.carry-forward-entry').css('display', 'none');

            }
        });

        var firstValue = $("#myform").serialize();
        var ListRowID = "";

        //Call New Form
        function new_button() {
            $('#dept_modal').modal('show');
            var numItems = $('#dept_modal .ui-switcher').length;
            if (numItems > 1) {
                $('#dept_modal .ui-switcher').last().remove();
            }

        }

        $("#dept_modal").on("hidden.bs.modal", function(e) {
            // clear();
        });


        $(document).ready(function() {
            $("#gender_specification").select2({
                dropdownParent: $("#dept_modal")
            });
            $("#emp_type_id").select2({
                dropdownParent: $("#dept_modal")
            });
            $("#responsible_person").select2({
                dropdownParent: $("#dept_modal")
            });
            $("#max_days_apply").select2({
                dropdownParent: $("#dept_modal")
            });
            $("#exclude_leave_day").select2({
                dropdownParent: $("#dept_modal")
            });
            $("#deny_leave_in_between").select2({
                dropdownParent: $("#dept_modal")
            });
            $("#leave_apply_without_balance").select2({
                dropdownParent: $("#dept_modal")
            });

            // Bangla transliteration for leave_name
            if (typeof bindAutoTransliteration === 'function') {
                bindAutoTransliteration('#leave_name', '#leave_name_bn');
            }
            if (typeof attachBanglaInputSuggestions === 'function') {
                attachBanglaInputSuggestions('#leave_name_bn');
            }

            $("#max_days_apply").change(function() {
                const choose_data = $(this).val();
                if (choose_data == '2') {
                    $('.max-days-apply-entry').css('display', '');
                    // $("#max_days_apply_value").val(0);

                } else {
                    $('.max-days-apply-entry').css('display', 'none');
                    $("#max_days_apply_value").val(0);
                }
            })

        });

        //Check Required Field if pass then call Save Function
        function FromsCheck() {

            var vname_en = document.getElementById('leave_name').value;
            var short_code = document.getElementById('short_code').value;
            var gender_specification = document.getElementById('gender_specification').value;
            var number_of_days = document.getElementById('number_of_days').value;

            if (vname_en == '') {
                message('Leave Name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("leave_name").focus();
                return false;
            }

            if (short_code == '') {
                message('Short Code Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("short_code").focus();
                return false;
            }

            if (gender_specification == '') {
                message('Gender Specification Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("gender_specification").focus();
                return false;
            }

            if (number_of_days == '') {
                message('Number Of Days Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("number_of_days").focus();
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
                    url: "{{ route('store.leaveType') }}", // Route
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
                                    url: "{{ route('update-leaveType-status') }}", // Route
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
                                    url: "{{ route('update-leaveType-status') }}", // Route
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
            ajax: "{{ route('get-leaveType-data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'leave_name',
                    name: 'leave_name',
                    render: function(data, type, row) {
                        var html = '<div class="fw-medium">' + (data || '') + '</div>';
                        if (row.leave_name_bn) {
                            html += '<div class="text-muted" style="font-size:0.85em;">' + row.leave_name_bn + '</div>';
                        }
                        return html;
                    }
                },
                {
                    data: 'number_of_days',
                    name: 'number_of_days'
                },
                {
                    data: 'carry_forward',
                    name: 'carry_forward',
                    render: function(data) {
                        if (data == 1) {

                            var html = 'Yes';
                            return html;
                        } else {

                            var html = 'No';
                            return html;
                        }
                        return data;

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
                        var vname_en = "'" + (row.leave_name ? row.leave_name.replace(/'/g, "\\'" ) : '') + "'";
                        var vname_bn = "'" + (row.leave_name_bn ? row.leave_name_bn.replace(/'/g, "\\'" ) : '') + "'";
                        var number_of_days = "'" + row.number_of_days + "'";
                        var short_code = "'" + row.short_code + "'";
                        var gender_specification = "'" + row.gender_specification + "'";
                        var maximum_days_for_carry_fwd = "'" + row.maximum_days_for_carry_fwd + "'";
                        var how_many_months = "'" + row.how_many_months + "'";
                        var carry_forward = "'" + row.carry_forward + "'";
                        var emp_type_id = "'" + row.emp_type + "'";
                        var exclude_leave_days = "'" + row.exclude_leave_days + "'";
                        var deny_leave_in_betweens = "'" + row.deny_leave_in_betweens + "'";
                        var leave_apply_without_balance = "'" + row.leave_apply_without_balance + "'";
                        var max_days_apply = "'" + row.max_days_apply + "'";
                        var responsible_person = "'" + row.responsible_person + "'";

                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        html +=
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="edit_model(' +
                            idd + ',' + vname_en + ',' + vname_bn + ',' + number_of_days + ',' + short_code + ',' +
                            gender_specification + ',' + maximum_days_for_carry_fwd + ',' +
                            how_many_months + ',' + carry_forward + ',' + emp_type_id +','+ max_days_apply +','+ responsible_person +','+exclude_leave_days+','+leave_apply_without_balance+','+deny_leave_in_betweens+ ');">';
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
        function edit_model(idd, name, name_bn, number_of_days, short_code, gender_specification, maximum_days_for_carry_fwd,
            how_many_months, carry_forward, emp_type_id, max_days_apply,responsible_person,exclude_leave_days,leave_apply_without_balance,deny_leave_in_betweens) {

            if(max_days_apply > 0 ){
                $('.max-days-apply-entry').css('display','');
                $('#max_days_apply_value').val(max_days_apply);
                $('#max_days_apply').val(2).trigger('change');

            }else{
                $('.max-days-apply-entry').css('display','none');
                $('#max_days_apply_value').val(max_days_apply);
                $('#max_days_apply').val(1).trigger('change');
            }
            $('#responsible_person').val(responsible_person).trigger('change');

            var numItems = $('#dept_modal .ui-switcher').length;
            if (numItems > 1) {
                $('#dept_modal .ui-switcher').last().remove();
            }

            document.getElementById("leave_name").value = name;
            document.getElementById("leave_name_bn").value = name_bn || '';
            document.getElementById("number_of_days").value = number_of_days;
            document.getElementById("id").value = idd;
            document.getElementById("short_code").value = short_code;
            document.getElementById("maximum_days_for_carry_fwd").value = maximum_days_for_carry_fwd;
            document.getElementById("how_many_months").value = how_many_months;
            $('#gender_specification').val(gender_specification).change();

            const split_string = emp_type_id.split(",");

            var emp_type_ids = split_string;
            var arr = $.map(emp_type_ids, function(el) {
                return el;
            });
            //pass array object value to select2
            $('#emp_type_id').val(arr).trigger('change');

            const split_days = exclude_leave_days.split(",");
            var datas_of_leaves = split_days;
            var arr_data = $.map(datas_of_leaves, function(element){
                return element;
            });
            $('#exclude_leave_day').val(arr_data).trigger('change');

            const den_split_days = deny_leave_in_betweens.split(",");
            var den_datas_of_leaves = den_split_days;
            var arr_datas = $.map(den_datas_of_leaves, function(elemen){
                return elemen;
            });
            $('#deny_leave_in_between').val(arr_datas).trigger('change');
            $('#leave_apply_without_balance').val(leave_apply_without_balance).change();

            // alert(carry_forward);
            var selectedData;
            var $switchLabel = $('.switch-label');
            if (carry_forward == 1) {
                selectedData = $switchLabel.attr('data-on');
                $("#carry_forward_value").prop("value", 1);

                $('.carry-forward-entry').css('display', '');
                $('.ui-switcher').attr('aria-checked', 'true');
            } else if (carry_forward == 0) {
                selectedData = $switchLabel.attr('data-off');
                $("#carry_forward_value").prop("value", 0);
                $("#how_many_months").prop("value", 0);
                $("#maximum_days_for_carry_fwd").prop("value", 0);
                $('.carry-forward-entry').css('display', 'none');
                $('.ui-switcher').attr('aria-checked', 'false');

            }



            $('#dept_modal').modal('show');
            firstValue = $("#myform").serialize();
        }

        // Get Row ID for Edit
        function aChange(rowID) {
            ListRowID = rowID;
        }

        //Delete Row Data
        function del(del_id) {

            var numItems = $('#dept_modal .ui-switcher').length;
            if (numItems > 1) {
                $('#dept_modal .ui-switcher').last().remove();
            }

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
