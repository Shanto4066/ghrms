@extends('../layout/' . $layout)

@section('subhead')
    <title>Leave Details</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        .knob1 {

            padding: 0px !important;
            appearance: none !important;
            width: 44px !important;
            height: 26px !important;
            vertical-align: middle;
            margin-top: -54px !important;
            margin-left: 18px !important;
            font: bold 16px Arial;
            text-align: center !important;
            color: #000 !important;
        }

        .circle {
            background: #228eedb8;
            border-radius: 50%;
            width: 100px;
            height: 100px;
            margin-left: 52px;
            margin-top: 15px;
        }

        .item {
            /* margin-left: 32px; */
            padding-top: 30px;
        }

        .timeline-item {
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table tr {
            white-space: nowrap;
        }

        @media only screen and (max-width: 600px) {
            .circle {
                background: #228eedb8;
                border-radius: 50%;
                width: 100px;
                height: 100px;
                margin: 0px 0 0 105px;
            }
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Leave Details</h2>
        {{-- <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> Apply</button>
        </div> --}}
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="leave_application_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">Leave Application</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body ">

                        <div class="row mb-5" id="spinShowHide" style="display: none">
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
                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card text-center" style="min-height: 180px;">
                                            <div class="card-body">
                                                <h4 class="card-title"><b>Total Day(s)</b></h4>
                                                <div class="circle">
                                                    <div class="item">
                                                        <h4 style="font-size: 30px; color:#fff;">
                                                            <span id="total-number-of-days">00</span>
                                                        </h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-4 wait-for-selection" style="display: none;">
                                        <div class="card" style="min-height: 180px; background:#34328f; color: #fff;">
                                            <div class="card-body">
                                                <h4 class="card-title">
                                                    <i class="fa fa-lightbulb" style="color: #07b658;"></i>
                                                    <span class="leave_of_application_type"></span> Balance: <b><span
                                                            class="number_of_days_available"></span> Days</b>
                                                    <br>
                                                    <hr>
                                                    <div class="mt-2">
                                                        <i class="fa fa-shield fa-beat-fade" style="color: #b60707;"></i>

                                                        <b><small class="leave_of_application_type"></small>
                                                            <small>Policy</small></b>
                                                    </div>

                                                    <div class="mt-2">
                                                        Maximum Days For Apply : <b><small class="policy_max_days_apply">
                                                            </small> Days</b>
                                                    </div>
                                                    <div class="mt-2">
                                                        Deny leave in betweens : <b><small
                                                                class="deny_leave_in_betweens"></small></b>
                                                    </div>
                                                    <div class="mt-2">
                                                        Allow Exclude Leave Days Count
                                                        : <b><small class="exclude_leave_days"></small></b>
                                                    </div>
                                                    <div class="mt-2">
                                                        <span id="responsible_person_div" style="display: none;">
                                                            Responsible Person: <b><small
                                                                    class="responsible_person"></small></b>
                                                        </span>
                                                    </div>


                                                </h4>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-8 col-sm-12 mb-3 offset-md-2 ">

                                                <div class="btn-group" role="group" aria-label="Basic example">
                                                    {{-- <button type="button" form="myform" name="single_day"
                                                        class="btn btn-outline-primary w-24 d-inline-block single-day btn-primary- text-white"
                                                        onclick="switch_to_primary(this)">Single Day</button> --}}
                                                    <button type="button" form="myform" name="multi_day"
                                                        class=" btn btn-outline-primary w-24 d-inline-block multi-day btn-primary text-white"
                                                        onclick="switch_to_dark(this)">Full Day</button>
                                                    {{-- <button type="button" form="myform" name="half_day"
                                                        class="btn btn-outline-primary w-24 d-inline-block half-day"
                                                        onclick="switch_to_success(this)">Half Day</button> --}}
                                                </div>

                                            </div>


                                            <div class="col-md-12 mb-3 ">
                                                <div class="form-label-group in-border mt-3">
                                                    <select class="custom-select w-100 form-control select2" id="leave_type"
                                                        onchange="leaveType()" name="leave_type" form="myform">
                                                        <option value="" selected>Choose...</option>
                                                        @foreach ($all_leave_types_name as $type)
                                                            <option data-max-days="{{ @$type->leave_type->max_days_apply }}"
                                                                data-responsible-person="{{ @$type->leave_type->responsible_person }}"
                                                                value="{{ @$type->leave_type->id }}">
                                                                {{ @$type->leave_type->leave_name }}
                                                            </option>
                                                        @endforeach

                                                    </select>
                                                    <label for="leave_type">Leave Type</label>
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12 col-lg-12 single-date" style="display: none;">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <input type="text" form="myform"
                                                            class="from_date form-control flex-1 text-center mt-1"
                                                            name="from_date_single" id="from_date_single"
                                                            placeholder="From date" value="{{ old('from_date_single') }}"
                                                            onblur="todaysDates(this.value,$('.type_value').val(),$('#leave_type').val())">
                                                        <label for="from_date_single">Date</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-3 col-sm-3 col-lg-3 half-day-first" style="display: none;">
                                                <div class="form-check me-2">
                                                    <input id="radio-switch-4" class="leave-hour form-check-input"
                                                        type="radio" name="leave_hour" id="leave_hour1"
                                                        value="First Half" form="myform">
                                                    <label class="form-check-label" for="radio-switch-4"><b>First
                                                            Half</b></label>
                                                </div>
                                            </div>

                                            <div class="col-md-3 col-sm-3 col-lg-3 half-day-first" style="display: none;">
                                                <div class="form-check me-2">
                                                    <input id="radio-switch-4" class="leave-hour form-check-input"
                                                        type="radio" name="leave_hour" id="leave_hour2"
                                                        value="Last Half" form="myform">
                                                    <label class="form-check-label" for="radio-switch-4"><b>Last
                                                            Half</b></label>
                                                </div>
                                            </div>


                                            {{-- version 1 --}}
                                            <div class="col-md-6 col-sm-6 col-lg-6 multi-date">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control  daterangea" name="from_date_multi"
                                                            id="from_date_multi" disabled>
                                                        <label for="from_date_multi">From Date</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6 multi-date">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control  daterangea" name="to_date_multi"
                                                            id="to_date_multi" disabled>
                                                        <label for="to_date_multi">To Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- ./ end version 1 --}}

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="myform" form="myform"
                                                            onpaste="message('Paste Not Allowed !', '#DC5F00', 'white', 'warning', 'Warning'); return false"
                                                            onkeydown="checkLength(this)" oncontextmenu="return false;" class="form-control" name="reason" id="reason"
                                                            placeholder="Reason" maxlength = "50"></textarea>
                                                        <label for="reason">Short Reason</label>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="myform" class="form-control" name="leave_address" id="leave_address"
                                                            placeholder="Leave Address" cols="1" rows="1"></textarea>
                                                        <label for="leave_address">Leave Address</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6 " id="space-increase-for-remarks">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="myform" class="form-control" name="remarks" id="remarks" placeholder="Remarks"
                                                            cols="1" rows="1"></textarea>
                                                        <label for="remarks">Remarks</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6 show-responsible-person">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control select2" form="myform"
                                                            name="backup_person" id="responsible">
                                                            <option value="" selected>Choose...</option>
                                                            @foreach ($emps as $emp)
                                                                <option value="{{ $emp->id }}">
                                                                    {{ ucfirst($emp->full_name) }} -
                                                                    {{ $emp->emp_designation }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="backup_person">Responsible</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" class="total-number-of-days" form="myform"
                                                name="total_number_of_days">

                                            <input type="hidden" class="type_value" form="myform" name="type"
                                                id="type" value="2">
                                            <input type="hidden" class="leave_id" form="myform" name="leave_id"
                                                id="leave_id" value="0">
                                            <div class="approver-field">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control approver select2" name="approver"
                                                            form="myform" id="approver">
                                                            <option value="" selected>Select One</option>
                                                            @foreach ($empss as $emp)
                                                                <option value="{{ $emp->id }}">
                                                                    {{ ucfirst($emp->full_name) }} -
                                                                    {{ $emp->designation->desig_name ?? '' }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="approver">Approver</label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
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

    @isset($my_emp_id)
        <div class="row mb-3">
            @foreach ($all_leave_types as $leaves)
                <div class="col-lg-4 mt-2 col-sm-12">
                    <div class="box p-2 zoom-in">
                        <div class="d-flex align-items-center">
                            <div class="w-2/4 flex-none mx-auto ">
                                {{-- <div class="fs-lg fw-medium truncate">{{ @$leaves->leave_type->leave_name }}</div> --}}
                                <div class="fs-lg fw-medium truncate">{{ @$leaves->leave_name }}</div>

                            </div>
                            <div class="flex-none mx-auto position-relative">
                                <div class="chartjs-size-monitor">
                                    <div class="chartjs-size-monitor-expand">
                                        <div class=""></div>
                                    </div>
                                    <div class="chartjs-size-monitor-shrink">
                                        <div class=""></div>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <input type="text" class="knob" data-thickness="0.2" data-anglearc="250"
                                        data-angleoffset="-125" data-min="0" data-max="{{ @$leaves->allocation }}"
                                        value="{{ @$leaves->used }}" data-width="80" data-height="80"
                                        data-fgcolor="#ff0000" data-linecap="round" data-readonly="readonly"
                                        readonly="readonly"
                                        style="color: rgb(255, 255, 255) ; display:none; padding: 0px; appearance: none;">

                                    <input type="text" class="knob1" style="font-size:13px;"
                                        value="{{ @$leaves->used }}/{{ @$leaves->allocation }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endisset



    <div class="box p-5">



        <div class="table-responsive">
            <div class="row pt-0 mt-1 mb-1">
                <div class="col-md-4">
                    <div class="form-label-group in-border mt-3">
                        <select class="custom-select w-100 form-control select2 department_list" id="comp_name"
                            name="comp_name" form="attendance-search">
                            <option value="">All Company</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-label-group in-border mt-3">
                        <select class="custom-select w-100 form-control select2 department_list" id="emps_name"
                            name="emps_name" form="attendance-search">
                            <option value="">All Employee</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-label-group in-border mt-3">
                        <select class="custom-select w-100 form-control select2 department_list" id="app_status"
                            name="app_status" form="attendance-search">
                            <option value="" selected>All Status</option>
                            <option value="1">Applied</option>
                            <option value="2">Request For Revised</option>
                            <option value="3">Recommended</option>
                            <option value="4">Approved</option>
                            <option value="5">Rejected</option>
                            <option value="6">Cancel</option>
                            <option value="7">Acknowledgment</option>
                            <option value="8">Revised</option>
                        </select>
                    </div>
                </div>
            </div>
            <table class="table table-hover table-striped border table-bordered table-hover" id="EntryTable"
                width="100%">
                <thead>
                    <tr class="intro-y-">
                        {{-- <th>SL#</th> --}}
                        <th>Employee Name</th>
                        <th>Leave Type</th>
                        <th>Dates</th>
                        <th>LM/HoBu</th>
                        {{-- <th>No. Of Days</th> --}}
                        {{-- <th>Reason</th> --}}
                        {{-- <th>Apply Date Time</th> --}}
                        <th>Status</th>
                        <th>Approver</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>

    <div id="application_leave_log_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false"
        tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="myform2">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header w3-indigo">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">Response Log</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4" style="border-right: 1px solid #b4bef5;">

                                                <div class="text-center mt-2">
                                                    <b style="font-size: 15px;" class="full_name"></b> <br>
                                                    {{-- <span class="eid"></span> <br> --}}
                                                    <span class="emp_desig"></span> <br>
                                                    <span class="emp_dept"></span> <br>
                                                    {{-- Application Date: <b><span class="created_at"></span></b> <br>
                                                    Last Total Leave Days: <b><span
                                                            class="last_leave_total_days"></span></b> <br>
                                                    Last Leave Type: <b><span class="last_leave_name"></span></b> --}}
                                                    <span class="recent-availd-vaccation">
                                                        <i class="fa fa-lightbulb mt-10" style="color: red;"></i> Recently
                                                        availd <b><span class="last_leave_total_days"></span></b> days
                                                        <b><span class="last_leave_name"></span></b> on <b><span
                                                                class="last_leave_from_date"></span></b> to <b><span
                                                                class="last_leave_to_date"></b>
                                                    </span>
                                                    <br>
                                                    <i class="fa fa-lightbulb mt-10" style="color: #07b658;"></i>

                                                    <span class="new_application_leave_type"></span> Balance: <b><span
                                                            class="leave_available_balance"></span> Days
                                                    </b>
                                                </div>

                                            </div>

                                            <div class="col-md-8">
                                                <div class="d-flex flex-column">
                                                    <div class="timeline-item">
                                                        <span class="new_application_leave_type"></span> <i
                                                            class="fa fa-diamond"></i>
                                                        <span class="new_appication_total_days"></span> Day(s)
                                                        <p>
                                                            <span
                                                                class="mb-1 py-1 px-2 rounded-pill fs-xs bg-info text-white cursor-pointer fw-medium">Applied</span>
                                                            <br><span class="new_appication_created_date"></span>
                                                        </p>
                                                    </div>

                                                    <span id="timeline-item"></span>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <div class="modal-footer text-end mt-10">

                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i>
                            Close</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Knob/1.2.13/jquery.knob.min.js"
        integrity="sha512-NhRZzPdzMOMf005Xmd4JonwPftz4Pe99mRVcFeRDcdCtfjv46zPIi/7ZKScbpHD/V0HB1Eb+ZWigMqw94VUVaw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            $('#emps_name').select2({
                theme: "classic"
            });
            $('#comp_name').select2({
                theme: "classic"
            });
            $('#app_status').select2({
                theme: "classic"
            });

        });

        $('.from_date').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            locale: {
                format: "DD-MMM-YYYY",
            },

        });


        $('.daterangea').daterangepicker({
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            "locale": {
                "format": "DD-MMM-YYYY",
            }
        });


        $('.daterangea').on('apply.daterangepicker', function(ev, picker) {

            $("#from_date_multi").val(picker.startDate.format('DD-MMM-YYYY'));
            $("#to_date_multi").val(picker.endDate.format('DD-MMM-YYYY'));
            daysCalculations();
        });



        $(window).load(function() {
            // executes when complete page is fully loaded, including all frames, objects and images
            $("#from_date_multi").val('');
            $("#to_date_multi").val('');
            $("#from_date_single").val('');
        });

        $(function() {
            $(".knob").knob();
        });

        $('input[type="checkbox"]').on('change', function() {
            $('input[type="checkbox"]').not(this).prop('checked', false);
        });
    </script>

    <script type="text/javascript">
        var firstValue = $("#myform").serialize();
        var ListRowID = "";

        //Check Required Field if pass then call Save Function
        function FromsCheck() {
            var element = $('#leave_type').find('option:selected');
            var responsible_person_status = element.attr("data-responsible-person");
            // alert(responsible_person_status);
            const type_value = $('.type_value').val();

            if (responsible_person_status == 'Yes') { // 1= ANNUAL LEAVE
                var responsible = $("#responsible").val();
                var to_date_multi = $("#to_date_multi").val();
                if (responsible == '') {
                    message('Responsible Person Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                    document.getElementById("responsible").focus();

                    return false;
                }
                if (type_value == 2) { // multiplae leave day check

                    if (to_date_multi == '') {
                        message('To Date Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                        document.getElementById("to_date_multi").focus();
                        return false;
                    }
                }
            } else {


            }

            const value_type = $(".type_value").val();
            if (value_type != 3) {
                var leave_type = document.getElementById('leave_type').value;
                if (leave_type == '') {
                    message('Leave Type Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                    document.getElementById("leave_type").focus();
                    return false;
                }
            }

            save();
            return true;

        }

        function save() {

            var allInputs = $("#myform").serialize();
            var formData = new FormData(myform);

            const value_type = $(".type_value").val();
            if (value_type == 1) {
                formData.append('from_date', moment($('#from_date_single').val()).format("YYYY-MM-DD"));
            } else if (value_type == 2) {
                formData.append('from_date', moment($('#from_date_multi').val()).format("YYYY-MM-DD"));
                formData.append('to_date', moment($('#to_date_multi').val()).format("YYYY-MM-DD"));
            } else if (value_type == 3) {
                formData.append('from_date', moment($('#from_date_single').val()).format("YYYY-MM-DD"));
            }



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
                    url: "{{ route('store.leavesApplication') }}", // Route
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    // data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                            $('#leave_type option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            $('#leave_application_modal').modal('hide');

                            document.getElementById('myform').reset();
                            $("#leave_id").val('');

                            $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                                $.switcher();
                            });
                        }
                    }
                });
            }

        }

        //Call New Form
        function new_button() {
            $('#leave_application_modal').modal('show');
        }

        $(document).ready(function() {
            $('.select2').select2();
        });

        $(document).ready(function() {
            $("#leave_type").select2({
                dropdownParent: $("#leave_application_modal")
            });
            $("#responsible").select2({
                dropdownParent: $("#leave_application_modal")
            });
            $("#approver").select2({
                dropdownParent: $("#leave_application_modal")
            });
        });

        function leaveType() {
            var element = $('#leave_type').find('option:selected');
            var responsible_person_status = element.attr("data-responsible-person");

            $("#from_date_multi").removeAttr('disabled');
            // $("#to_date_multi").removeAttr('disabled');


            if (responsible_person_status == 'Yes') { // 1= ANNUAL LEAVE
                $(".show-responsible-person").show();
                $('#responsible').attr('required', 'true');
            } else {
                $(".show-responsible-person").hide();
                $('#responsible').removeAttr('required');
                $("#responsible").val('');

            }

            const leave_type_id = $('#leave_type').val();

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

                type: 'get',
                url: "{{ route('check-leave-type-and-balance') }}",

                data: {
                    leave_type: leave_type_id
                },
                success: function(res) {
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                    } else {

                        $(".wait-for-selection").css('display', '');

                        $(".leave_of_application_type").html(res.leave_name);
                        $(".number_of_days_available").html(res.balance);
                        if (res.max_days_apply > 0) {

                            $(".policy_max_days_apply").html(res.max_days_apply);
                        } else {
                            $(".policy_max_days_apply").html('N/A');

                        }
                        if (res.deny_leave_in_betweens) {

                            $(".deny_leave_in_betweens").html('Holidays & Weekend');
                        } else {
                            $(".deny_leave_in_betweens").html('N/A');

                        }
                        if (res.exclude_leave_days == "1,2") {
                            $(".exclude_leave_days").html('Holidays & Weekend');

                        } else if (res.exclude_leave_days == "1") {
                            $(".exclude_leave_days").html("Weekend");

                        } else if (res.exclude_leave_days == '2') {
                            $(".exclude_leave_days").html("Holidays");

                        } else {
                            $(".exclude_leave_days").html("N/A");
                        }

                        if (res.responsible_person == 'Yes') {
                            $('#responsible_person_div').css('display', '');
                            $('#space-increase-for-remarks').removeClass('col-md-12 col-sm-12 col-lg-12');

                            $('#space-increase-for-remarks').addClass('col-md-6 col-sm-6 col-lg-6');

                            $(".responsible_person").html('Yes');

                        } else if (res.responsible_person == 'No') {
                            $('#responsible_person_div').css('display', 'none');
                            $('#space-increase-for-remarks').removeClass('col-md-6 col-sm-6 col-lg-6');

                            $('#space-increase-for-remarks').addClass('col-md-12 col-sm-12 col-lg-12');
                            $(".responsible_person").html('');
                        }

                    }
                }
            });
        }

        // button color change onclick
        // function switch_to_primary(el) {

        //     $('.type_value').val(1);
        //     $(".single-day").removeClass("btn-outline-primary");
        //     $(".single-day").addClass("btn-primary");
        //     $(".approver-field").removeClass("col-md-6 col-sm-6 col-lg-6");
        //     $(".approver-field").addClass("col-md-12 col-sm-12 col-lg-12");
        //     $(".leave-hour").val('');
        //     // $(".show-leave-type").show();

        //     $("#from_date_multi").val('');
        //     $("#to_date_multi").val('');

        //     $(".multi-day").removeClass("btn-primary");
        //     $(".multi-day").addClass("btn-outline-primary");

        //     $(".half-day").removeClass("btn-primary");
        //     $(".half-day").addClass("btn-outline-primary");

        //     $(".single-date").show();

        //     $(".multi-date").css('display', 'none');
        //     $(".half-day-first").css('display', 'none');

        //     $("#total-number-of-days").text("00");
        //     $(".total-number-of-days").val("1");

        // }

        function switch_to_dark(el) {
            $('.type_value').val(2);
            $("#from_date_multi").val('');
            $("#from_date_single").val('');
            $("#from_date_single").val('');
            $(".leave-hour").val('');
            $(".single-date").hide();

            // $(".show-leave-type").show();

            $(".single-day").removeClass("btn-primary");
            $(".single-day").removeClass("text-white");

            $(".single-day").addClass("btn-outline-primary");

            $(".multi-day").removeClass("btn-outline-primary");
            $(".multi-day").addClass("btn-primary");

            $(".half-day").removeClass("btn-primary");
            $(".half-day").addClass("btn-outline-primary");

            $(".single-date").hide();

            $(".multi-date").css('display', '');
            $(".half-day-first").css('display', 'none');
            $("#total-number-of-days").text("00");
            $(".total-number-of-days").val("1");

            $(".approver-field").removeClass("col-md-6 col-sm-6 col-lg-6");
            $(".approver-field").addClass("col-md-12 col-sm-12 col-lg-12");

        }

        function switch_to_success(el) {
            $('.type_value').val(3);
            $("#to_date_multi").val('');
            $("#from_date_multi").val('');

            // $(".show-leave-type").hide();
            $("#leave_type").val();

            $(".single-day").removeClass("text-white");
            $(".multi-day").removeClass("text-white");

            $(".single-day").removeClass("btn-primary");
            $(".single-day").addClass("btn-outline-primary");

            $(".multi-day").removeClass("btn-primary");
            $(".multi-day").addClass("btn-outline-primary");

            $(".half-day").removeClass("btn-outline-primary");
            $(".half-day").addClass("btn-primary");

            $(".single-date").show();
            $(".multi-date").css('display', 'none');

            $(".half-day-first").css('display', '');
            $("#total-number-of-days").text("00");
            $(".total-number-of-days").val("1");


            $(".approver-field").removeClass("col-md-12 col-sm-12 col-lg-12");
            $(".approver-field").addClass("col-md-6 col-sm-6 col-lg-6");
        }

        function todaysDates(date, type, leave_type) {

            $("#total-number-of-days").text("00");
            $(".total-number-of-days").val("1");


            if (leave_type) {

                if (type == 1) {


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

                        type: 'get',
                        url: "{{ route('get-data-valid-application-with-type') }}",

                        data: {
                            from_date: date,
                            leave_type: leave_type
                        },
                        success: function(res) {
                            if (res.types == 'e') {
                                message(res.messege, '#FF0000', 'white', 'error', 'error');
                                $('#from_date_single').val('');
                            } else {

                                $("#total-number-of-days").text("01");
                                $(".total-number-of-days").val("1");

                            }
                        }
                    });
                } else if (type == 3) {
                    $("#total-number-of-days").text("0.5");
                    $(".total-number-of-days").val("0.5");
                }
            } else {
                message('Please Select Leave Type.', '#FF0000', 'white', 'error', 'Error');
            }
        }

        function daysCalculations() {
            var element = $('#leave_type').find('option:selected');
            var max_days_can_apply = element.attr("data-max-days");

            $("#total-number-of-days").text("00");
            $(".total-number-of-days").val("00");
            const leave_type = $("#leave_type").val();
            var formData = new FormData(myform);

            const from_date = moment($('#from_date_multi').val()).format("MM/D/YYYY");
            const to_date = moment($('#to_date_multi').val()).format("MM/D/YYYY");

            if (leave_type) {

                const date1 = new Date(from_date);
                const date2 = new Date(to_date);

                if (date1 > date2) {

                    $("#to_date_multi").val('');

                    message('Invalid Date Input', '#FF0000', 'white', 'error', 'Error');

                }
                // else if (from_date == to_date) {
                //     if ((from_date != "Invalid date") && (to_date != "Invalid date")) {

                //         $("#to_date_multi").val('');

                //         message('Single Day not applicable.', '#FF0000', 'white', 'error', 'Error');
                //     }

                // }
                else {
                    const diffTime = Math.abs(date2 - date1);
                    const totalDays = (Math.ceil(diffTime / (1000 * 60 * 60 * 24))) + 1;
                    if (from_date != 'Invalid date' && to_date != 'Invalid date') {

                        if (max_days_can_apply > 0) {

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

                                type: 'get',
                                url: "{{ route('total-available-days') }}",

                                data: {
                                    from_date: from_date,
                                    to_date: to_date,
                                    leave_type: leave_type
                                },
                                success: function(res) {
                                    if (res.types == 'e') {
                                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                                        $('#to_date_multi').val('');
                                    } else {

                                        if (res <= 9) {
                                            $("#total-number-of-days").text('0' + res);
                                            $(".total-number-of-days").val(res);
                                        } else {
                                            $("#total-number-of-days").text(res);
                                            $(".total-number-of-days").val(res);

                                        }

                                    }
                                }
                            });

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

                                type: 'get',
                                url: "{{ route('total-available-days') }}",

                                data: {
                                    from_date: from_date,
                                    to_date: to_date,
                                    leave_type: leave_type
                                },
                                success: function(res) {
                                    if (res.types == 'e') {
                                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                                    } else {

                                        if (res <= 9) {

                                            $("#total-number-of-days").text('0' + res);
                                            $(".total-number-of-days").val(res);

                                        } else {
                                            $("#total-number-of-days").text(res);
                                            $(".total-number-of-days").val(res);

                                        }

                                    }
                                }
                            });
                        }

                    }
                }



            } else {
                message('Please Select Leave Type', '#FF0000', 'white', 'error', 'Error');
            }
        }

        $(function() {
            $("#application_leave_log_modal").on("hidden.bs.modal", function(e) {
                $("#timeline-item").html("");
            });

            $("#leave_application_modal").on("hidden.bs.modal", function(e) {
                $("#approver").val("");
                $("#total-number-of-days").html("00");
                $(".total-number-of-days").val('00');

                $('#approver').val('').trigger('change');
                $('#leave_type').val('').trigger('change');
                $('#responsible').val('').trigger('change');
                $("#leave_id").val('');
                // switch_to_primary();
                switch_to_dark();
            });

        });

        //DataTable
        $(document).ready(function() {

            aTable = $('#EntryTable').DataTable({
                // responsive: false,

                processing: false,
                serverSide: false,
                ordering: false,
                scrollX: true,
                language: {
                    search: '',
                    searchPlaceholder: "Search by anything"
                },
                ajax: "{{ route('get-all-leave-application-data') }}",
                initComplete: function(row, data) {

                    var api = this.api();

                    // Generating select2 value and lavel from data

                    api.column(7).data().unique().sort().each(function(d, j) {
                        $("#emps_name").append(new Option(d, d));
                    });
                    api.column(8).data().unique().sort().each(function(d, j) {
                        $("#comp_name").append(new Option(d, d));
                    });

                },
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                columns: [{
                        render: function(data, type, row) {

                            var html = '';

                            html += row.full_name;
                            html += '<br>';
                            html += row.emp_desig + ' [' + row.emp_codes + ']';
                            html += '<br>';
                            html += row.emp_dept;
                            html += '<br>';
                            html += row.emp_company_name;
                            return html;
                        }

                    },
                    {
                        data: 'leave_name',

                        render: function(data, type, row) {
                            if (row.type == 3) {
                                var html = '';
                                html += row.leave_name;
                                html += '<br>';

                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-theme-16 text-white">';
                                html += row.quarter_declaration + '</span>';
                                return html;
                            } else {
                                var html = '';
                                html += row.leave_name;
                                html +=
                                    '<br> <span class="py-1 px-2 rounded-pill fs-xs bg-theme-20 text-white">';
                                html += row.days_count;
                                html += ' Day(s) </span>';
                                return html;
                            }
                        }

                    },
                    {
                        render: function(data, type, row) {

                            var html = '';

                            html += row.from_date;
                            html += '<br>';
                            html += row.to_date;
                            return html;
                        }

                    },
                    {
                        render: function(data, type, row) {

                            var html = '';
                            html += 'LM: ' + row.lm;
                            html += '<br>';
                            html += 'HoBu: ' + row.hobu;
                            return html;
                        }

                    },

                    {
                        data: 'status',
                        render: function(data,type, row) {
                            if (data == 1) {
                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-deep-orange text-white cursor-pointer fw-medium">';
                                html += ' Applied </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;

                            } else if (data == 2) {
                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-theme-13 text-white cursor-pointer fw-medium">';
                                html += 'Request For Revised </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;
                            } else if (data == 3) {

                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-info text-white cursor-pointer fw-medium">';
                                html += ' Recommended </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;
                            } else if (data == 4) {

                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-success text-white cursor-pointer fw-medium">';
                                html += ' Approved </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;
                            } else if (data == 5) {

                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium">';
                                html += ' Rejected </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");

                                return html;

                            } else if (data == 6) {

                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium">';
                                html += 'Cancel </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;

                            } else if (data == 7) {

                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-info text-white cursor-pointer fw-medium">';
                                html += 'Acknowledgment </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;

                            } else if (data == 8) {

                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-purple text-white cursor-pointer fw-medium">';
                                html += 'Revised </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;

                            }

                            return data;
                        }
                    },
                    {
                        data: 'approver_name',
                        name: 'approver_name',
                    },

                    {
                        render: function(data, type, row) {
                            var idd = "'" + row.id + "'";
                            var from_date = "'" + row.from_date + "'";
                            var leave_type = "'" + row.type + "'";
                            var days_count = "'" + row.days_count + "'";
                            var to_date = "'" + row.to_date + "'";
                            var quarter_declaration = "'" + row.quarter_declaration + "'";
                            var reason = "'" + row.reason + "'";
                            var address = "'" + row.leave_address + "'";
                            var remark = "'" + row.remarks + "'";
                            var full_name = "'" + row.full_name + "'";
                            var emp_desig = "'" + row.emp_desig + "'";
                            var emp_dept = "'" + row.emp_dept + "'";
                            var eid = "'" + row.eid + "'";
                            var leave_name = "'" + row.leave_name + "'";
                            var application_date = "'" + row.created_at + "'";
                            var img_link = "'" + row.img_link + "'";
                            var last_leave_name = "'" + row.last_leave_name + "'";
                            var last_leave_total_days = "'" + row.last_leave_total_days + "'";
                            var last_leave_from_date = "'" + row.last_leave_from_date + "'";
                            var last_leave_to_date = "'" + row.last_leave_to_date + "'";
                            var app_created_at = "'" + row.created_at + "'";
                            var leave_available_balance = "'" + row.leave_available_balance + "'";
                            var approver = "'" + row.approver + "'";
                            var leave_type_id = "'" + row.leave_type_id + "'";
                            var responsible = "'" + row.backup_person + "'";
                            var html = '';
                            html += '<div class="row align-items-center">';
                            // alert(eid);
                            if ((row.status == 1) || (row.status == 2)) {
                                html +=
                                    '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1 w3-text-white" style="width: 30px" onclick="edit(' +
                                    idd + ',' + from_date + ',' + to_date + ',' + leave_type_id +
                                    ',' + reason +
                                    ',' + address + ',' + remark + ',' + approver + ',' +
                                    leave_type + ',' +
                                    days_count + ',' + quarter_declaration + ',' + responsible +
                                    ');">';
                                html += '<i class="fa fa-edit"></i> </button>';

                            }
                            html +=
                                '<button type="button" class="btn btn-sm btn-info w3-text-white hvr-grow m-1" style="width: 30px" onclick="application_leave_log_model(' +
                                idd + ',' + days_count + ',' +
                                full_name + ',' + emp_desig + ',' + emp_dept + ',' + eid + ',' +
                                leave_name +
                                ',' + application_date + ',' + last_leave_name + ',' +
                                last_leave_total_days +
                                ',' + last_leave_from_date + ',' + last_leave_to_date + ',' +
                                app_created_at +
                                ',' + leave_type_id +
                                ');">';


                            html += '<i class="fa fa-map"></i> </button>';

                            if ((row.status == 1)) {
                                html +=
                                    '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 30px" onclick="cancel(' +
                                    idd + ');">';
                                html += '<i class="fa fa-times"></i> </button>';

                            }


                            html += '</div>';
                            return html;



                        }
                    },

                    {
                        visible: false,
                        data: 'full_name'
                    },
                    {
                        visible: false,
                        data: 'emp_company_name'
                    },
                ],
            });

            $('#emps_name').on('change', function() {
                if (this.value == '') {
                    aTable.columns(7).search('', true, false, false).draw(false);
                } else {
                    regExSearch = '^' + this.value + '$';
                    aTable.columns(7).search(regExSearch, true, false).draw();
                }
                aTable.state.clear();
            });

            $('#comp_name').on('change', function() {
                if (this.value == '') {
                    aTable.columns(8).search('', true, false, false).draw(false);
                } else {
                    regExSearch = '^' + this.value + '$';
                    aTable.columns(8).search(regExSearch, true, false).draw();
                }
                aTable.state.clear();
            });

            $('#app_status').on('change', function() {

                var text = this.options[this.selectedIndex].text;
                if (text == 'All Status') {
                    aTable.columns(4).search('').draw();
                } else {
                    aTable.columns(4).search(text).draw();
                }

            });
        });

        function edit(idd, from_date, to_date, leave_type_id, reason, address, remark, approver, type, days_count,
            quarter_declaration, responsible) {
            $('#leave_application_modal').modal('show');
            // from_date
            $('#leave_type').val(leave_type_id).change();
            $('#reason').val(reason);
            $('#leave_id').val(idd);
            $('#leave_address').val(address);

            if (remark != 'null') {

                // document.getElementById("remark").value = remark;
                $('#remarks').val(remark);
            } else {
                // document.getElementById("remark").value = '';
                $('#remarks').val('');

            }

            // if (type == 1) {
            //     $('.type_value').val(1);
            //     $(".single-day").removeClass("btn-outline-primary");
            //     $(".single-day").addClass("btn-primary");
            //     $(".leave-hour").val('');
            //     // $(".show-leave-type").show();

            //     $("#from_date_multi").val('');
            //     $("#to_date_multi").val('');

            //     $(".multi-day").removeClass("btn-primary");
            //     $(".multi-day").addClass("btn-outline-primary");

            //     $(".half-day").removeClass("btn-primary");
            //     $(".half-day").addClass("btn-outline-primary");

            //     $(".single-date").show();

            //     $(".multi-date").css('display', 'none');
            //     $(".half-day-first").css('display', 'none');

            //     if (days_count <= 9) {

            //         $("#total-number-of-days").text('0' + days_count);
            //     } else {
            //         $("#total-number-of-days").text(days_count);

            //     }

            //     $('#from_date_single').val(from_date);

            //     $('.approver').val(approver).change();
            //     $('#responsible').val(responsible).change();

            // } else
            if ((type == 2) || (type == 1)) {
                $('.type_value').val(2);
                $("#from_date_multi").val('');
                $("#from_date_single").val('');
                $("#from_date_single").val('');
                $(".leave-hour").val('');

                // $(".show-leave-type").show();

                $(".single-day").removeClass("btn-primary");
                $(".single-day").removeClass("text-white");

                $(".single-day").addClass("btn-outline-primary");

                $(".multi-day").removeClass("btn-outline-primary");
                $(".multi-day").addClass("btn-primary");

                $(".half-day").removeClass("btn-primary");
                $(".half-day").addClass("btn-outline-primary");

                $(".single-date").hide();

                $(".multi-date").css('display', '');
                $(".half-day-first").css('display', 'none');
                if (days_count <= 9) {

                    $("#total-number-of-days").text('0' + days_count);
                } else {
                    $("#total-number-of-days").text(days_count);

                }
                $('#responsible').val(responsible).change();

                $('#from_date_multi').val(from_date);
                $('#to_date_multi').val(to_date);
                $('.approver').val(approver).change();


            } else if (type == 3) {
                $('.type_value').val(3);
                $("#to_date_multi").val('');
                $("#from_date_multi").val('');

                $("#leave_type").val();

                $(".single-day").removeClass("text-white");
                $(".multi-day").removeClass("text-white");

                $(".single-day").removeClass("btn-primary");
                $(".single-day").addClass("btn-outline-primary");

                $(".multi-day").removeClass("btn-primary");
                $(".multi-day").addClass("btn-outline-primary");

                $(".half-day").removeClass("btn-outline-primary");
                $(".half-day").addClass("btn-primary");

                $(".single-date").show();
                $(".multi-date").css('display', 'none');

                $(".half-day-first").css('display', '');
                $("#total-number-of-days").text(days_count);
                $('.approver').val(approver).change();
                $('#from_date_single').val(from_date);
                $('#responsible').val(responsible).change();

                if (quarter_declaration == 'First Half') {
                    $("input:radio[value='First Half']").prop('checked', true);
                } else {
                    $("input:radio[value='Last Half']").prop('checked', true);
                }
            }

        }

        function application_leave_log_model(idd, days_count, full_name, emp_desig, emp_dept, eid, leave_name,
            application_date,
            last_leave_name, last_leave_total_days, last_leave_from_date, last_leave_to_date, app_created_at,
            leave_type_id) {

            $('#application_leave_log_modal').modal('show');

            $(".full_name").html(full_name);
            $(".emp_desig").html(emp_desig);
            $(".emp_dept").html(emp_dept);
            $(".eid").html(eid);
            $(".leave_name").val(leave_name);
            $(".created_at").html(application_date);
            $(".new_application_leave_type").html(leave_name);
            $(".new_appication_total_days").html(days_count);
            $(".new_appication_created_date").html(app_created_at);

            // new data

            var urls = window.location.origin + `/get-data-from-leave-leave_balance/${eid}/leave_type_id/${leave_type_id}`;

            $.getJSON(urls, function(data) {
                data.forEach(element => {
                    $(".leave_available_balance").html(element.balance);
                });

            });



            if (last_leave_name == 'null') {

                $('.recent-availd-vaccation').hide();
                $(".last_leave_name").html('');
                $(".last_leave_total_days").html('');
                $(".last_leave_from_date").html('');
                $(".last_leave_to_date").html('');

            } else {
                const last_date_of_leave_from = moment(last_leave_from_date).format("DD-MMM-YYYY");
                const last_date_of_leave_to = moment(last_leave_to_date).format("DD-MMM-YYYY");
                $('.recent-availd-vaccation').show();
                $(".last_leave_name").html(last_leave_name);
                $(".last_leave_total_days").html(last_leave_total_days);
                $(".last_leave_from_date").html(last_date_of_leave_from);
                $(".last_leave_to_date").html(last_date_of_leave_to);
            }



            var url = window.location.origin + `/get-data-from-leave-approval/${idd}/leave`;

            $.getJSON(url, function(data) {
                data.forEach(element => {
                    var elements = "";

                    if (element.status == 1) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs w3-deep-orange text-white cursor-pointer fw-medium'>";
                        elements += "Applied";
                    }
                    if (element.status == 2) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs bg-info text-white cursor-pointer fw-medium'>";
                        elements += "Request For Revised";
                    }
                    if (element.status == 3) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs w3-deep-orange text-white cursor-pointer fw-medium'>";
                        elements += "Recommended";
                    }
                    if (element.status == 4) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs bg-success text-white cursor-pointer fw-medium'>";
                        elements += "Approved";
                    }
                    if (element.status == 5) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium'>";
                        elements += "Rejected";
                    }
                    if (element.status == 6) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium'>";
                        elements += "Cancel";
                    }
                    if (element.status == 7) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs w3-teal text-white cursor-pointer fw-medium'>";
                        elements += "Acknowledged";
                    }
                    if (element.status == 8) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs w3-purple text-white cursor-pointer fw-medium'>";
                        elements += "Revised";
                    }

                    elements += "</span>";
                    var action_date = moment(element.created_at).format("DD-MMM-YYYY h:mm:ss")
                    $('#timeline-item').append(`
                    <div class="timeline-item">

                        ${elements}

                        <h3 class="mt-1">By ${element.full_name}</h3>

                        <p class="mt-1">
                            ${action_date}
                        </p>
                        <p class="mt-1"><b>Note:</b> ${element.note}</p>

                    </div>`);
                });
            });

        }

        function cancel(del_id) {
            var numItems = $('#leave_application_modal .ui-switcher').length;
            if (numItems > 1) {
                $('#leave_application_modal .ui-switcher').last().remove();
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
                url: "{{ route('destroy-leave') }}", // Route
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

        function checkLength(elem) {
            if (elem.value.length == 50) {
                message('Its short Note (Max Length 50)', '#DC5F00', 'white', 'warning', 'Warning !!');
            }
        }

        $('#reason').keypress(function(e) {
            if (e.which == 13) {
                message('Enter Not works Here !', '#DC5F00', 'white', 'warning', 'Warning');
                return false;
            } else if (e.which == 39) {
                message('Single quote Not Allowed !', '#DC5F00', 'white', 'warning', 'Warning');
                return false;
            } else if (e.which == 34) {
                message('Double quote Not Allowed !', '#DC5F00', 'white', 'warning', 'Warning');
                return false;
            }
            return true;
        });
    </script>
@endsection
