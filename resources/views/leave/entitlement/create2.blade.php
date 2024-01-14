@extends('../layout/' . $layout)

@section('subhead')
    <title>New Leave Entitlement</title>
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
        <h2 class="fs-lg fw-medium me-auto">New Leave Entitlement</h2>
    </div>


    <div class="box p-5 mt-2" style=" min-height: 550px;">
        <div class="row">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-12 mb-3 text-center">

                                <div class="btn-group" role="group" aria-label="Basic example">
                                    <button type="button" name="company" onclick="switch_to_primary(this)"
                                        class="btn btn-outline-primary w-24 d-inline-block company">Company</button>
                                    <button type="button" name="Stuff" onclick="switch_to_dark(this)"
                                        class="btn btn-outline-primary w-24 d-inline-block stuff">Staff</button>
                                </div>
                            </div>

                            <div class="company-section" style="display: none;">
                                <form id="myform">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6 col-sm-6 col-lg-6 margin-top-after-radio">
                                                    <div class="form-label-group in-border mt-3">
                                                        <select form="myform"
                                                            class="custom-select w-100 form-control select2 company_type"
                                                            onchange="getCompany(this.value)" id="company_type"
                                                            name="company_type">
                                                            <option value="">Choose...</option>
                                                            <option value="BU">BU</option>
                                                            <option value="SBU">SBU</option>
                                                            <option value="BO">BO</option>
                                                        </select>
                                                        <label for="company_type">Company Type</label>
                                                    </div>
                                                </div>
                                                {{-- check request type --}}
                                                <input type="hidden" name="type" value="company">

                                                <div class="col-md-6 col-sm-6 col-lg-6">
                                                    <div class="form-label-group in-border mt-3">
                                                        <select form="myform" class="custom-select w-100 form-control"
                                                            id="company_id" name="company_id"
                                                            onchange="getAllCompanyEmployee(this.value)">
                                                            <option selected value="">Choose...</option>
                                                        </select>
                                                        <label for="company_id">Company Name</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">

                                                    <div class="form-label-group in-border mt-3">

                                                        <select name="leave_period" form="myform" id="leave_period"
                                                            class="form-control select2">
                                                            <option value="">Choose...</option>
                                                            @foreach ($leavePeriods as $lp)
                                                                <option value="{{ $lp->id }}">From -
                                                                    {{ date_format(date_create($lp->from_date), 'd/M/Y') }}
                                                                    -
                                                                    To -
                                                                    {{ date_format(date_create($lp->to_date), 'd/M/Y') }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="from_date">Leave Periods</label>
                                                    </div>
                                                </div>


                                                <div class="col-md-12 col-sm-12 col-lg-12">
                                                    <div class="mt-3">
                                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">
                                                            {{-- <label for=""><b>Policy:</b> &nbsp; &nbsp;</label> --}}
                                                            {{-- <div class="form-check me-2">
                                                                <input id="leave_policy" class="form-check-input"
                                                                    type="radio" form="myform" name="leave_policy"
                                                                    value="policy_based"
                                                                    onchange="getAllCompanyEmployee($('#company_id').val())">
                                                                <label class="form-check-label" for="leave_policy"><b>Policy
                                                                        Based</b></label>
                                                            </div> --}}
                                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                                <input id="non_policy_based" form="myform"
                                                                    class="form-check-input" type="radio" checked
                                                                    name="leave_policy"
                                                                    onchange="getAllCompanyEmployee($('#company_id').val())"
                                                                    value="non_policy_base">
                                                                <label class="form-check-label"
                                                                    for="non_policy_based"><b>Policy
                                                                        Based</b></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 col-sm-12 col-lg-12  field-remove-company mt-3">
                                                    <div class="form-label-group in-border mt-3">
                                                        <select form="myform" class="custom-select w-100 form-control"
                                                            id="leave_type"
                                                            onchange="getAllCompanyEmployee($('#company_id').val())"
                                                            name="leave_type" readonly>
                                                            <option selected value="All" carry-forward-status="All">All
                                                            </option>
                                                            @foreach ($leave_types as $lt)
                                                                <option value="{{ $lt->id }}"
                                                                    carry-forward-status="{{ $lt->carry_forward }}">
                                                                    {{ $lt->leave_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="leave_type">Leave Type</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 col-sm-12 col-lg-12">
                                                    <div class="mt-3">

                                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">
                                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                                <input id="radio-switch-5" class="form-check-input"
                                                                    type="radio" form="myform" checked
                                                                    name="employee_status"
                                                                    onchange="getAllCompanyEmployee($('#company_id').val())"
                                                                    value="non_prorata">
                                                                <label class="form-check-label"
                                                                    for="radio-switch-5"><b>Non Pro rata</b></label>
                                                            </div>
                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                                            <div class="form-check me-2">
                                                                <input id="prorata" form="myform"
                                                                    class="form-check-input" type="radio"
                                                                    name="employee_status"
                                                                    onchange="getAllCompanyEmployee($('#company_id').val())"
                                                                    value="prodata">
                                                                <label class="form-check-label" for="prodata"><b>Pro
                                                                        rata</b></label>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 col-sm-6 col-lg-6 carry_forward">
                                                    <div>

                                                        <div class="form-check mt-3">
                                                            <input id="checkbox-switch-1" class="form-check-input"
                                                                type="checkbox" form="myform" value="carry_forward"
                                                                disabled>
                                                            <label class="form-check-label"
                                                                for="checkbox-switch-1"><b>Carry
                                                                    Forward</b></label>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="card-footer d-flex">
                                            <button type="button"
                                                class="btn btn-sm btn-danger w-24 me-1 mb-2 mx-auto">Cancel</button>
                                            <button type="button" onclick="FromsCheckCompany();" form="myform"
                                                class="btn btn-sm btn-primary w-24 me-1 mb-2 ">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="stuff-section" style="display: none;">
                                <form id="myform2">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">

                                                <div class="col-md-12 mb-3">
                                                    <div class="form-label-group in-border mt-3">
                                                        <select form="myform2" class="form-control select2"
                                                            name="emp_mid" onchange="employeeDetails(this.value)"
                                                            id="emp_mid" required>
                                                            <option value="">Choose..</option>
                                                            @foreach ($employees as $emp)
                                                                <option value="{{ $emp->id }}">{{ $emp->full_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="emp_mid">Employee</label>
                                                    </div>
                                                </div>
                                                {{-- check request type --}}
                                                <input type="hidden" id="fAction" name="type" value="staff">

                                                <div class="col-md-12">

                                                    <div class="form-label-group in-border mt-3">

                                                        <select name="leave_period" required form="myform2"
                                                            id="leave_period1" class="form-control select2">
                                                            <option value="">Choose...</option>
                                                            @foreach ($leavePeriods as $lp)
                                                                <option value="{{ $lp->id }}">From -
                                                                    {{ date_format(date_create($lp->from_date), 'd/M/Y') }}
                                                                    -
                                                                    To -
                                                                    {{ date_format(date_create($lp->to_date), 'd/M/Y') }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="from_date">Leave Periods</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 col-sm-12 col-lg-12">
                                                    <div class="mt-3">
                                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                                            {{-- <div class="form-check me-2">
                                                                <input id="policy_base" class="form-check-input"
                                                                    type="radio"
                                                                    onchange="employeeDetails($('#emp_mid').val())"
                                                                    form="myform2" name="policy_type"
                                                                    value="policy_base">
                                                                <label class="form-check-label"
                                                                    for="policy_base"><b>Policy Based</b></label>
                                                            </div> --}}
                                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                                <input id="manual" form="myform2"
                                                                    class="form-check-input" type="radio"
                                                                    onchange="employeeDetails($('#emp_mid').val())" checked
                                                                    name="policy_type" value="non_policy_base">
                                                                <label class="form-check-label" for="manual"><b>Non
                                                                        Policy Based</b></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 col-sm-12 col-lg-12  field-remove-company mt-3">
                                                    <div class="form-label-group in-border mt-3">
                                                        <select form="myform2"
                                                            onchange="employeeDetails($('#emp_mid').val())"
                                                            class="custom-select w-100 form-control" id="leave_type1"
                                                            name="leave_type" readonly>
                                                            <option selected value="All" carry-forward-status-1="All">
                                                                All</option>
                                                            @foreach ($leave_types as $lt)
                                                                <option value="{{ $lt->short_code }}"
                                                                    carry-forward-status-1="{{ $lt->carry_forward }}">
                                                                    {{ $lt->leave_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="leave_type">Leave Type</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 col-sm-12 col-lg-12">
                                                    <div class="mt-3">

                                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">
                                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                                <input id="radio-switch-5" class="form-check-input"
                                                                    type="radio" form="myform2" name="prodata_type"
                                                                    value="non_prorata" onchange="pRo_Change(this.value)">
                                                                <label class="form-check-label"
                                                                    for="radio-switch-5"><b>Non Pro Data</b></label>
                                                            </div>
                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                                                            <div class="form-check me-2">
                                                                <input id="prodata" class="form-check-input"
                                                                    type="radio" form="myform2" name="prodata_type"
                                                                    value="prorata" onchange="pRo_Change(this.value)">
                                                                <label class="form-check-label" for="prodata"><b>Pro
                                                                        Data</b></label>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 col-sm-6 col-lg-6 carry_forward1">
                                                    <div>

                                                        <div class="form-check mt-3">
                                                            <input id="checkbox-switch-1" class="form-check-input"
                                                                type="checkbox" form="myform2" value="carry forward"
                                                                disabled>
                                                            <label class="form-check-label"
                                                                for="checkbox-switch-1"><b>Carry Forward</b></label>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer d-flex">
                                            <button type="button"
                                                class="btn btn-sm btn-danger w-24 me-1 mb-2 mx-auto">Cancel</button>
                                            <button type="button" onclick="FromsCheck();" form="myform2"
                                                class="btn btn-sm btn-primary w-24 me-1 mb-2 ">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-7 stuff-section" style="display: none;">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Available Leave List</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive ajax-employee-data-container pt-3">
                            @include('leave.entitlement.ajax.tableBody2')
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-7 company-section" style="display: none;">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Available Leave List</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive ajax-employee-data-container pt-3">
                            @include('leave.entitlement.ajax.companyEmployeeTableBody2')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.select2').select2();
        });

        var aType = '';
        var aEMP_ID = '';
        var aPriod_id = '';
        var aLeaveType = '';
        var aProNonPro = '';

        function pRo_Change(val) {
            aType = $('#fAction').val();
            aEMP_ID = $('#emp_mid').val();
            aPriod_id = $('#leave_period1').val();
            aLeaveType = $('#leave_type1').val();
            aProNonPro = val;

            var allInputs = $("#myform2").serialize();

            $.ajax({
                beforeSend: function() {
                    $('#spinShowHide').show();
                },
                error: function(res) {
                    $('#spinShowHide').hide();
                },
                complete: function() {
                    $('#spinShowHide').hide();
                },
                type: 'POST',
                url: "{{ route('store.leave-entitlement') }}", // Route
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: allInputs,
                success: function(res) {
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                    } else {

                    }
                }
            });

        }

        function switch_to_primary(el) {
            $(".company").removeClass("btn-outline-primary");
            $(".company").addClass("btn-primary");
            $(".company-section").css("display", "");
            $(".company-section").addClass("w3-animate-left");
            $(".stuff-section").css("display", "none");
            $(".stuff").removeClass("btn-primary");
            $(".stuff").addClass("btn-outline-primary");
            $("#clear-data tr").remove();
            $("p").html("");

            $('#company_type').val('').trigger('change');
            $('#leave_period').val('').trigger('change');
            $("#llogo").removeClass("spinner");

        }

        function switch_to_dark(el) {

            $(".company").removeClass("btn-primary");
            $(".company").addClass("btn-outline-primary");

            $(".company-section").css("display", "none");
            $(".stuff-section").css("display", "");

            $(".stuff-section").addClass("w3-animate-right");

            $(".stuff").removeClass("btn-outline-primary");
            $(".stuff").addClass("btn-primary");
            $("#clear-data tr").remove();
            $("p").html("");

            $('#emp_mid').val('').trigger('change');
            $('#leave_period1').val('').trigger('change');
        }


        function getAllCompanyEmployee(com_id) {
            var company_type = $("#company_type").val();
            if (com_id == '') {
                message('Choose Company type or Company first.', '#FF0000', 'white', 'error', 'error');
            }

            var leave_type = $('#leave_type').val();

            var carry_forward_status = $('option:selected', '#leave_type').attr('carry-forward-status');

            if ((carry_forward_status == 1) || (carry_forward_status == 'All')) {
                $('.carry_forward').show();
            } else {
                $('.carry_forward').hide();

            }
            var policy_type = $("input[name='leave_policy']:checked").val();
            var prodata_type = $("input[name='employee_status']:checked").val();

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
                url: window.location.origin +
                    `/company-employee-entitlement-details/${company_type}/${com_id}/${leave_type}/${policy_type}/${prodata_type}`,
                type: 'GET',
                cache: false,
                dataType: 'json',
                success: function(response) {
                    $(".ajax-employee-data-container").empty().append(response.page);

                    if (response.messege != '') {
                        message(response.messege, '#FF0000', 'white', 'error', 'error');
                    }
                },
                error: function() {}
            });

        }

        function getCompany(type) {


            var company_list = $("#company_id");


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

                    // console.log(res.data);

                    $('option', company_list).remove();
                    $('#company_id').append('<option value="">--Select Company--</option>');
                    if (res.data != null) {

                        for (var i = 0; i < res.data.length; i++) {
                            $('<option/>', {
                                'value': res.data[i].id,
                                'text': res.data[i].name
                            }).appendTo('#company_id');
                        }
                    }

                }
            });
        }

        // form data pull

        var firstValue = $("#myform2").serialize();
        var ListRowID = "";

        //Check Required Field if pass then call Save Function
        function FromsCheck() {

            var leave_type = document.getElementById('leave_type1').value;
            var employee_id = document.getElementById('emp_mid').value;

            if (leave_type == '') {
                message('Leave Type Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("leave_type1").focus();
                return false;
            }

            if (employee_id == '') {

                message('Employee Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("emp_mid").focus();
                return false;
            }

            save();
            return true;

        }

        //check required field if pass then call save function of company
        var firstValue = $("#myform").serialize();
        var ListRowID = "";

        function FromsCheckCompany() {
            var leave_type = document.getElementById('leave_type').value;

            if (leave_type == '') {
                message('Leave Type Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("leave_type").focus();
                return false;
            }

            companyEntitlementSave();
            return true;
        }

        function companyEntitlementSave() {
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
                    },
                    complete: function() {
                        $('#spinShowHide').hide();
                    },
                    type: 'POST',
                    url: "{{ route('store.companay-leave-entitlement') }}", // Route
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: allInputs,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {

                            message(res.messege, '#29912b', 'white', 'error', 'Success');


                            $('#company_type option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            $('#leave_period option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            document.getElementById('myform').reset();
                            $('.ajax-employee-data-container').empty();
                            $("#llogo").removeClass("spinner");
                        }
                    }
                });
            }

        }

        function save() {

            var allInputs = $("#myform2").serialize();


            if (firstValue == allInputs) {
                message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
            } else {
                $.ajax({
                    beforeSend: function() {
                        $('#spinShowHide').show();
                    },
                    error: function(res) {
                        $('#spinShowHide').hide();
                    },
                    complete: function() {
                        $('#spinShowHide').hide();
                    },
                    type: 'POST',
                    url: "{{ route('store.leave-entitlement') }}", // Route
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: allInputs,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                            $('#emp_mid option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            $('#leave_period1 option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            $('#leave_type1 option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            document.getElementById('myform2').reset();
                            $('.ajax-employee-data-container').empty();
                        }
                    }
                });
            }

        }


        function employeeDetails(id) {

            var leave_type = $('#leave_type1').val();

            var carry_forward_status = $('option:selected', '#leave_type1').attr('carry-forward-status-1');

            if ((carry_forward_status == 1) || (carry_forward_status == 'All')) {
                $('.carry_forward1').show();
            } else {
                $('.carry_forward1').hide();

            }

            var emp_id = id;
            var leave_type = $('#leave_type1').val();

            var policy_type = $("input[name='policy_type']:checked").val();
            var prodata_type = $("input[name='prodata_type']:checked").val();

            var leave_period = $('#leave_period1').val();
            // alert(leave_period);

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
                url: window.location.origin +
                    `/employee-entitlement-details/${emp_id}/${leave_type}/${policy_type}/${prodata_type}/${leave_period}`,
                type: 'GET',
                cache: false,
                dataType: 'json',
                success: function(response) {
                    $(".ajax-employee-data-container").empty().append(response.page);

                    if (response.messege != '') {
                        message(response.messege, '#FF0000', 'white', 'error', 'error');
                    }
                },
                error: function() {}
            });
        }
    </script>
@endsection
