@extends('../layout/' . $layout)

@section('subhead')
    <title>My Attendance</title>
    <style>
        .green_badge {
            background-color: #4caf4f55;
            color: #4CAF50;
            text-align: center;
            border-radius: 4px;
            font-weight: 500;
            font-size: .8rem;
            width: 80px;
            overflow: hidden;
        }
        .golden_badge {
            background-color: #c7cc4497;
            color: #487149;
            text-align: center;
            border-radius: 4px;
            font-weight: 500;
            font-size: .8rem;
            width: 80px;
            overflow: hidden;
        }

        .red_badge {
            background-color: #ff416d59;
            color: #FF416C;
            text-align: center;
            border-radius: 4px;
            font-size: .8rem;
            width: 80px;
            font-weight: 500;
            overflow: hidden;
        }

        .purple_badge {
            background-color: #87358a60;
            color: #87358A;
            text-align: center;
            border-radius: 4px;
            font-size: .8rem;
            width: 80px;
            font-weight: 500;
            overflow: hidden;
        }

        .pink_badge {
            background-color: #e454905d;
            color: #E45490;
            text-align: center;
            border-radius: 4px;
            font-size: .8rem;
            width: 80px;
            font-weight: 500;
            overflow: hidden;
        }

        .blue_badge {
            background-color: #408eca61;
            color: #408FCA;
            text-align: center;
            border-radius: 4px;
            font-size: .7rem;
            width: 80px;
            font-weight: 800;
            overflow: hidden;
        }

        .yell_badge {
            background-color: #ffe10079;
            color: #928106;
            text-align: center;
            border-radius: 4px;
            font-size: .8rem;
            width: 80px;
            font-weight: 500;
            overflow: hidden;
        }

        .fe_badge {
            background-color: #26787163;
            color: #267871;
            text-align: center;
            border-radius: 4px;
            font-size: .8rem;
            width: 80px;
            font-weight: 500;
            overflow: hidden;
        }

        .bb_badge {
            background-color: #00c8ff6a;
            color: #067d9e;
            text-align: center;
            border-radius: 4px;
            font-size: .8rem;
            width: 80px;
            font-weight: 500;
            overflow: hidden;
        }

        .annual_leave_badge {
            background-color: #7955484d;
            color: #795548;
            text-align: center;
            border-radius: 4px;
            font-size: .8rem;
            width: 80px;
            font-weight: 500;
            overflow: hidden;
        }

        .casual_leave_badge {
            background-color: #ff98005c;
            color: #FF9800;
            text-align: center;
            border-radius: 4px;
            font-size: .8rem;
            width: 80px;
            font-weight: 500;
            overflow: hidden;
        }

        .sick_leave_badge {
            background-color: #00968863;
            color: #009688;
            text-align: center;
            border-radius: 4px;
            font-size: .8rem;
            width: 80px;
            font-weight: 500;
            overflow: hidden;
        }

        .maternity_leave_badge {
            background-color: #e91e635e;
            color: #E91E63;
            text-align: center;
            border-radius: 4px;
            font-size: .8rem;
            width: 80px;
            font-weight: 500;
            overflow: hidden;
        }

        .paternity_leave_badge {
            background-color: #3f51b55e;
            color: #3F51B5;
            text-align: center;
            border-radius: 4px;
            font-size: .8rem;
            width: 80px;
            font-weight: 500;
            overflow: hidden;
        }

        .form-control:focus {
            border-color: #34328F;
            box-shadow: 0 0 0 0rem rgba(40, 167, 69, 0.25);
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">My Attendance</h2>
    </div>

    <div class="box p-5">
        <div class="card mb-2">
            <div class="card-body m-1 p-0">

                <div class="row m-1 p-0">
                    <div class="col-md-4 m-0 p-0">
                        <div class="card-body" style="min-height: 200px;">
                            <form id="attendance-search">
                                <div>

                                    <div class="masterdiv">
                                        <i class="fa fa-calendar lefticon text-primary"></i>
                                        <input class="input-field" name="date" form="attendance-search" value=""
                                            type="text" id="date_form1">
                                        <i class="fa fa-caret-down righticon"></i>
                                    </div>

                                </div>
                                <div>
                                    <div class="form-label-group in-border mt-3">
                                        <select class="form-control select2 att_status" style="height: 36px;" id="status"
                                            name="status" form="attendance-search">
                                            <option value="">Choose...</option>
                                            <option value="Present">Present</option>
                                            <option value="Absent">Absent</option>
                                            <option value="Late">Late</option>
                                            <option value="Late Absent">Late Absent</option>
                                            <option value="Late Approved">Late Approved</option>
                                            <option value="Leave">Leave</option>
                                            <option value="Weekend">Weekend</option>
                                            <option value="Holiday">Holiday</option>
                                        </select>
                                        <label for="status">Status</label>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-8 m-0 p-0">
                        <div class="card">
                            <span class="title-of-represent card-header text-center"> </span>
                            <div class="card-body">

                                <div class="row justify-content-center align-items-center">

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="totalctns">
                                        <div class="counter others">
                                            <span class="total-ctns counter-value">0</span>
                                            <h3>Total</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="pres">
                                        <div class="counter green">
                                            <span class="total-present counter-value">0</span>
                                            <h3>Present</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="abse">
                                        <div class="counter red">
                                            <span class="total-absent counter-value">0</span>
                                            <h3>Absent</h3>
                                        </div>
                                    </div>


                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="lates">
                                        <div class="counter purple">
                                            <span class="total-late counter-value">0</span>
                                            <h3>Late</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="late_app">
                                        <div class="counter gray">
                                            <span class="total-late-applied counter-value">0</span>
                                            <h3>Late Applied</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow">
                                        <div class="counter blue" id="late_appr">
                                            <span class="total-late-approved counter-value">0</span>
                                            <h3>Late Approved</h3>
                                        </div>
                                    </div>


                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="LR">
                                        <div class="counter pink">
                                            <span class="total-late-reject counter-value">0</span>
                                            <h3>Late Rejected</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="leav">
                                        <div class="counter yellow">
                                            <span class="total-leave counter-value">0</span>
                                            <h3>Leave</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="in_lieu">
                                        <div class="counter inl">
                                            <span class="total-in-lieu counter-value">0</span>
                                            <h3>In Lieu</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="duty_travel">
                                        <div class="counter dt">
                                            <span class="total-dt counter-value">0</span>
                                            <h3>Duty Travel</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="tRoster">
                                        <div class="counter rs">
                                            <span class="total-rs counter-value">0</span>
                                            <h3>Roster</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="offdays">
                                        <div class="counter ba">
                                            <span class="total-late-absent counter-value">0</span>
                                            <h3>off Days</h3>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        @isset($myLineManager)
            <table class="table table-responsive border table-bordered table-striped table-hover" id="EntryTable"
                width="100%">
                <thead>
                    <tr class="intro-y-">
                        <th>SL#</th>
                        <th>Date</th>
                        <th>Day Name</th>
                        <th>In Time</th>
                        <th>Out Time</th>
                        <th>Working Hours</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        @endisset
    </div>



    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="leave_application_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false"
            tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">Leave Application</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body ">

                        <div class="row mb-5" id="spinShowHide" style="display: none">
                            <div class="container position-relative text-center">
                                <div class="row hvr-icon-spin">
                                    <div class="logo">
                                        <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}"
                                            alt="profile Pic" height="35" width="35" id="nslogo"
                                            class="hvr-icon spinner" />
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
                                                    <button type="button" form="myform" name="single_day"
                                                        class="btn btn-outline-primary w-24 d-inline-block single-day btn-primary text-white"
                                                        onclick="switch_to_primary(this)">Single Day</button>
                                                    <button type="button" form="myform" name="multi_day"
                                                        class="btn btn-outline-primary w-24 d-inline-block multi-day"
                                                        onclick="switch_to_dark(this)">Multi Day</button>
                                                    <button type="button" form="myform" name="half_day"
                                                        class="btn btn-outline-primary w-24 d-inline-block half-day"
                                                        onclick="switch_to_success(this)">Half Day</button>
                                                </div>
                                            </div>


                                            <div class="col-md-12 mb-3 ">
                                                <div class="form-label-group in-border mt-3">
                                                    <select class="custom-select w-100 form-control select2"
                                                        id="leave_type" onchange="leaveType()" name="leave_type"
                                                        form="myform">
                                                        <option value="" selected>Choose...</option>
                                                        @foreach ($all_leave_types_name as $type)
                                                            <option
                                                                data-max-days="{{ @$type->leave_type->max_days_apply }}"
                                                                data-responsible-person="{{ @$type->leave_type->responsible_person }}"
                                                                value="{{ @$type->leave_type->id }}">
                                                                {{ @$type->leave_type->leave_name }}
                                                            </option>
                                                        @endforeach

                                                    </select>
                                                    <label for="leave_type">Leave Type</label>
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12 col-lg-12 single-date">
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
                                            <div class="col-md-6 col-sm-6 col-lg-6 multi-date" style="display: none;">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control  daterangea-picker" name="from_date_multi"
                                                            id="from_date_multi" disabled>
                                                        <label for="from_date_multi">From Date</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6 multi-date" style="display: none;">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control  daterangea-picker" name="to_date_multi"
                                                            id="to_date_multi" disabled>
                                                        <label for="to_date_multi">To Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- ./ end version 1 --}}

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="myform" form="myform" class="form-control" name="reason" id="reason"
                                                            placeholder="Reason" cols="1" rows="1"></textarea>
                                                        <label for="reason">Reason</label>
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
                                                id="type" value="1">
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

    <!-- BEGIN: New Order Modal -->
    <form id="my_late_form">
        @csrf
        <div id="late_application_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false"
            tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">Late Application</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body ">

                        <div class="row mb-5" id="spinShowHide" style="display: none">
                            <div class="container position-relative text-center">
                                <div class="row hvr-icon-spin">
                                    <div class="logo">
                                        <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}"
                                            alt="profile Pic" height="35" width="35" id="nslogo"
                                            class="hvr-icon spinner" />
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
                                <div class="card">
                                    <div class="card-header text-center">
                                        Details
                                    </div>
                                    <div class="card-body text-center">
                                        <b>Date:</b> <span style="font-size: 14px;" class="late_date"></span>
                                        <br>
                                        <b>Day:</b> <span style="font-size: 14px;" class="late_day"></span>
                                        <br>
                                        <b>In Time:</b> <span style="font-size: 14px;"
                                            class="intime badge w3-small w3-red text-white"></span>
                                        <br> <br>
                                        <b style="color: #b60707;">Late Time:</b> <span style="font-size: 14px;"
                                            class="late_time_cal">15 minitues</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header text-center">
                                        Apply
                                    </div>
                                    <div class="card-body">
                                        <div class="row">

                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="my_late_form"
                                                            onpaste="message('Paste Not Allowed !', '#DC5F00', 'white', 'warning', 'Warning'); return false"
                                                            onkeydown="checkLength(this)" oncontextmenu="return false;" maxlength = "50" class="form-control"
                                                            name="reason" id="late_reason" placeholder="Reason"></textarea>
                                                        <label for="reason">Short Late Reason</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">

                                                        <select class="form-control" name="approver_id"
                                                            form="my_late_form" id="approver_id">
                                                            {{-- <option value="">Choose...</option> --}}
                                                            @isset($myLineManager)
                                                                @foreach ($myLineManager as $lm)
                                                                    <option selected value="{{ $lm->id }}">
                                                                        {{ $lm->full_name }}
                                                                    </option>
                                                                @endforeach
                                                            @else
                                                                <option>Line Manager Not Found. Contact with HR </option>
                                                            @endisset
                                                        </select>
                                                        <label for="line_manager">Line Manager</label>

                                                    </div>

                                                </div>
                                            </div>

                                            <input type="hidden" form="my_late_form" name="attendance_id"
                                                value="" id="app_id">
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
                            onclick="document.getElementById('my_late_form').reset();"
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>


                        <button type="button" onclick="LateFromCheck();" form="my_late_form"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Save</button>
                    </div>
                    <!-- END: Modal Footer -->
                </div>
            </div>
        </div>
    </form>
    <!-- END: New Order Modal hvr-grow-->

    <!--log modal-->
    <div id="late_apply_log_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header w3-indigo">
                    <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                    <h2 class="fw-medium fs-base me-auto">Late Application Log</h2>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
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
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4" style="border-right: 1px solid #b4bef5;">

                                            <div class="text-center mt-2">
                                                <b style="font-size: 15px;" class="full_name"></b> <br>
                                                <span class="emp_desig"></span> <br>
                                                <span class="emp_dept"></span> <br>
                                                <b>Intime:</b> <span class="intime"></span> <br>
                                                <b>Reason:</b> <span class="late_reason"></span>
                                            </div>

                                        </div>
                                        <div class="col-md-8">
                                            <div class="d-flex flex-column">
                                                {{-- <div class="timeline-item">
                                                    <span class="new_application_leave_type"></span> <i
                                                        class="fa fa-diamond w3-text-amber"></i>
                                                    <span class="new_appication_total_days"></span> Day(s)
                                                    <p>
                                                        <span
                                                            class="mb-1 badge w3-small bg-info text-white">Applied</span>
                                                        <br><span class="new_appication_created_date"></span>
                                                    </p>
                                                </div> --}}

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
                <!-- BEGIN: Modal Footer -->
                <div class="modal-footer text-end mt-10">

                    <button type="button" data-bs-dismiss="modal" {{-- onclick="document.getElementById('my_late_form').reset();" --}}
                        class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                        Cancel</button>
                </div>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>

    <!--end log modal-->
@endsection

@section('script')
    <script>
        //select2
        var sd = '';
        var ed = '';
        $(document).ready(function() {
            $('.select2').select2();
            $('#status').select2();
            // $('#date_form1').val("");

            $("#from_date_multi").val('');
            $("#to_date_multi").val('');
            $("#from_date_single").val('');

            var status = '';

            sd = moment().subtract(29, 'days').format("DD-MMM-YY");
            ed = moment().format("DD-MMM-YY");
            // $('#date_form1').val(sd + ' - ' + ed);

            attendance_flter(sd, ed, status);
        });


        $('#date_form1').daterangepicker({

                autoApply: true,
                showDropdowns: true,
                startDate: moment().subtract(29, 'days').format("DD-MMM-YY"),
                endDate: moment().format("DD-MMM-YY"),
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 15 Days': [moment().subtract(15, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(30, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf(
                        'month')]
                },
                locale: {
                    "format": "DD-MMM-YYYY",
                }
            },
            function(start, end, label) {

                const from_date = start.format('YYYY-MM-DD');
                const to_date = end.format('YYYY-MM-DD');
                const status = $("#status").val();

                sd = from_date;
                ed = to_date;
                attendance_flter(from_date, to_date, status);

            }
        );

        $('.att_status').on('change', function(e) {
            status = $(this).val();
            var from_d = moment(sd).format('YYYY-MM-DD');
            var to_d = moment(ed).format('YYYY-MM-DD');
            // this function will call after get every value
            attendance_flter(from_d, to_d, status);

        });

        //date range
        function attendance_flter(from_date, to_date, status) {

            //data table
            aTable = $('#EntryTable').DataTable({
                processing: false,
                serverSide: false,
                pageLength: 30,
                responsive: true,
                dom: "<'row'<'col-sm-4'l><'col-sm-4'<'toolbar'>><'col-sm-4'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-5'i><'col-sm-7'p>>",
                columnDefs: [{
                        defaultContent: "0",
                        targets: "_all",
                    },
                    {
                        responsivePriority: 1,
                        targets: 1
                    },
                    {
                        responsivePriority: 2,
                        targets: 6
                    }
                ],
                lengthMenu: [10, 20, 30, 50, 100, 200, 500],
                bDestroy: true,
                language: {
                    search: '',
                    searchPlaceholder: "Search by anything"
                },
                initComplete: function(settings, json) {
                    // moment(testDate).format('MM/DD/YYYY');
                    $('div.toolbar').html('Some actions might take 15 minutes or more to process.');
                    $('div.toolbar').addClass('text-center text-capitalize fs-2 fw-bolder');
                    $('.title-of-represent').html('<b>Attendance from ' + moment(from_date).format(
                        'DD-MMM-YYYY') + ' To ' + moment(to_date).format('DD-MMM-YYYY') + '</b>');

                    var table = $('#EntryTable').DataTable();

                    var ttlrow = table.data().count();

                    var cPresent = table.rows(function(idx, data, node) {
                        return data.status == 'Present';
                    }).count();
                    var cAbsent = table.rows(function(idx, data, node) {
                        return data.status == 'Absent';
                    }).count();

                    var cLate = table.rows(function(idx, data, node) {
                        return data.status == 'Late';
                    }).count();

                    var cweekend = table.rows(function(idx, data, node) {
                        return data.status == 'Weekend';
                    }).count();
                    var cLateApplied = table.rows(function(idx, data, node) {
                        return data.status == 'Late Applied';
                    }).count();
                    var cLateApproved = table.rows(function(idx, data, node) {
                        return data.status == 'Late Approved';
                    }).count();

                    var cHoliday = table.rows(function(idx, data, node) {
                        return data.status == 'Holiday';
                    }).count();

                    var cReject = table.rows(function(idx, data, node) {
                        return data.status == 'Reject';
                    }).count();

                    var cLeave = table.rows(function(idx, data, node) {
                        return data.status == 'Leave';
                    }).count();

                    var inliue = table.rows(function(idx, data, node) {
                        return data.status == 'In Lieu';
                    }).count();

                    var dutytravel = table.rows(function(idx, data, node) {
                        return data.status == 'Duty Travel';
                    }).count();

                    var rst = table.rows(function(idx, data, node) {
                        return data.status == 'Roster';
                    }).count();

                    var total_offday = cweekend + cHoliday;

                    $('.total-present').html(cPresent);
                    $('.total-absent').html(cAbsent);
                    $('.total-late').html(cLate);
                    $('.total-late-applied').html(cLateApplied);
                    $('.total-late-approved').html(cLateApproved);
                    $('.total-late-absent').html(total_offday);
                    $('.total-late-reject').html(cReject);
                    $('.total-leave').html(cLeave);
                    $('.total-in-lieu').html(inliue);
                    $('.total-dt').html(dutytravel);
                    $('.total-rs').html(rst);
                    $('.total-ctns').html(ttlrow);

                    $('.counter-value').each(function() {
                        $(this).prop('Counter', 0).animate({
                            Counter: $(this).text()
                        }, {
                            duration: 1000,
                            easing: 'swing',
                            step: function(now) {
                                $(this).text(Math.ceil(now));
                            }
                        });
                    });
                },
                ordering: false,
                // paging: false,
                ajax: {
                    url: "{{ route('attendance.get-my-own-attendance') }}",
                    beforeSend: function() {
                        $('#llogo').addClass('spinner');

                    },
                    error: function(res) {
                        $('#llogo').removeClass('spinner');
                    },
                    complete: function() {
                        $('#llogo').removeClass('spinner');
                    },
                    data: {
                        from_date: from_date,
                        to_date: to_date,
                        status: status,
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        render: function(data, type, row) {

                            return moment(row.att_date).format("DD-MMM-YYYY");

                        }
                    },
                    {
                        render: function(data, type, row) {

                            var dayName = moment(row.att_date).format("ddd");
                            var rIntime = row.intime;
                            var rStatus = row.status;
                            console.log(rIntime);

                            if (dayName == 'Fri' || dayName == 'Sat') {
                                if (rIntime != null) {
                                    var html = '';
                                    html += '<div class="d-block">';
                                    html += '<div class="titles" >' + dayName +
                                        ' <i class="fa-solid fa-crown" style="color:#0066ff"></i></div>';
                                    html += '</div>';
                                    return html;
                                }else{
                                    var html = '';
                                    html += '<div class="d-block">';
                                    html += '<div class="titles" >' + dayName + '</div>';
                                    html += '</div>';
                                    return html;
                                }
                            } else {
                                var html = '';
                                html += '<div class="d-block">';
                                html += '<div class="titles" >' + dayName + '</div>';
                                html += '</div>';
                                return html;
                            }

                        }
                    },
                    {

                        render: function(data, type, row) {

                            var intime = row.intime;
                            if (intime) {
                                // return moment(row.intime, "HH:mm:ss").format("LT");
                                return moment(row.intime, "h:mm:ss A").format("HH:mm");
                            } else {
                                return "00:00";
                            }

                        }
                    },
                    {
                        render: function(data, type, row) {
                            var outtime = row.outtime;
                            if (outtime) {
                                return moment(row.outtime, "h:mm:ss A").format("HH:mm");

                            } else {
                                return "00:00";
                            }
                        }

                    },
                    {
                        render: function(data, type, row) {
                            var working_hour = row.working_hour;
                            if (working_hour) {
                                return moment(row.working_hour, "HH:mm:ss").format("HH") + 'h ' +
                                    moment(row
                                        .working_hour, "HH:mm:ss").format("mm") + 'm';
                            } else {
                                return "0h 0m";
                            }
                        }
                    },
                    {
                        className: 'text-center',
                        render: function(data, type, row) {
                            var status = row.status;
                            var dayName = moment(row.att_date).format("ddd");

                            var html = '';
                            if (status == 'Present') {
                                if (dayName == 'Fri' || dayName == 'Sat') {
                                    html +=
                                        '<span class="badge golden_badge "> ';
                                    html += row.status;
                                    html += ' </span>';
                                }else{

                                    html +=
                                        '<span class="badge green_badge "> ';
                                    html += row.status;
                                    html += ' </span>';
                                }
                            } else if (status == 'Absent') {

                                html +=
                                    '<span class="badge red_badge"> ';
                                html += row.status;
                                html += ' </span>';
                            } else if (status == "Late") {
                                html +=
                                    '<span class="badge purple_badge">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == "Late Absent") {
                                html +=
                                    '<span class="badge red_badge">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == "Late Applied") {
                                html +=
                                    '<span class="badge pink_badge">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == "Late Approved") {
                                html +=
                                    '<span class="badge blue_badge">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == "Annual Leave") {
                                html += '<span class="badge annual_leave_badge">';
                                html += row.status;
                                html += ' </span>';
                            } else if (status == "Casual Leave") {
                                html += '<span class="badge casual_leave_badge">';
                                html += row.status;
                                html += ' </span>';
                            } else if (status == "Sick Leave") {
                                html += '<span class="badge sick_leave_badge">';
                                html += row.status;
                                html += ' </span>';
                            } else if (status == "Maternity Leave") {
                                html += '<span class="badge maternity_leave_badge">';
                                html += row.status;
                                html += ' </span>';
                            } else if (status == "Paternity Leave") {
                                html += '<span class="badge paternity_leave_badge">';
                                html += row.status;
                                html += ' </span>';
                            } else if (status == "Leave") {
                                html += '<span class="badge yell_badge">';
                                html += row.status;
                                html += ' </span>';

                            } else if (status == 'Weekend') {
                                html +=
                                    '<span class="badge fe_badge">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == 'Holiday') {
                                html +=
                                    '<span class="badge bb_badge">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == 'Reject') {
                                html +=
                                    '<span class="badge red_badge">';
                                html += row.status;

                                html += ' </span>';

                            } else {
                                html +=
                                    '<span class="badge red_badge">';
                                html += row.status;

                                html += ' </span>';

                            }
                            return html
                        }
                    },
                    {
                        render: function(data, type, row) {
                            var idd = "'" + row.id + "'";
                            const late_date = "'" + row.att_date + "'";
                            const intimer = "'" + row.intime + "'";
                            const full_name = "'" + row.full_name + "'";
                            const emp_desig = "'" + row.emp_desig + "'";
                            const emp_dept = "'" + row.emp_dept + "'";
                            const late_reason = "'" + row.late_reason + "'";
                            const late_time_cal = "'" + row.late_time_cal + "'";
                            var html = '';
                            html += '<div class="row align-items-center">';
                            if (row.status == 'Late') {

                                html +=
                                    '<button data-toggle="tooltip" title="Late Apply" type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="late_apply_modal(' +
                                    idd + ',' + late_date + ',' + intimer + ',' + late_time_cal + ');">';
                                html += '<i class="fa fa-list-check" ></i></button>';
                            }
                            // else if (row.status == 'Absent') {
                            //     html +=
                            //         '<button type="button" data-toggle="tooltip" title="Leave Apply" class="btn btn-sm btn-info hvr-grow m-1" style="width: 30px" onclick="new_button(' +
                            //         idd + ');">';
                            //     html += '<i class="fa fa-list-check" ></i></button>';
                            // }
                            else if (row.status == 'Late Applied') {
                                html +=
                                    '<button type="button" data-toggle="tooltip" title="Late Apply Log" class="btn btn-sm btn-info hvr-grow m-1" style="width: 30px" onclick="late_apply_log(' +
                                    idd + ',' + full_name + ',' + emp_desig + ',' + emp_dept + ',' +
                                    late_reason + ',' + intimer + ');">';
                                html += '<i class="fa fa-map text-white"></i></button>';
                            } else if ((row.status == 'Late Approved') || (row.status == 'Reject')) {
                                html +=
                                    '<button type="button" data-toggle="tooltip" title="Late Apply Log" class="btn btn-sm btn-info hvr-grow m-1" style="width: 30px" onclick="late_apply_log(' +
                                    idd + ',' + full_name + ',' + emp_desig + ',' + emp_dept + ',' +
                                    late_reason + ',' + intimer + ');">';
                                html += '<i class="fa fa-map text-white"></i></button>';
                            }
                            html += '</div>';
                            return html;
                        }
                    },
                ]
            });
        }

        // leave application from
        function new_button(id) {
            $('#leave_application_modal').modal('show');
        }

        // late application log
        $(function() {
            $("#late_apply_log_modal").on("hidden.bs.modal", function(e) {
                $("#timeline-item").html("");
            });
        });

        function late_apply_log(id, full_name, emp_desig, emp_dept, late_reason, intimer) {
            $('#late_apply_log_modal').modal('show');
            $('.full_name').html(full_name);
            $('.emp_desig').html(emp_desig);
            $('.emp_dept').html(emp_dept);
            $('.intime').html(intimer);
            $('.late_reason').html(late_reason);
            var url = window.location.origin + `/get-data-from-late-attendance-log/${id}/late`;

            $.getJSON(url, function(data) {

                data.forEach(element => {
                    var elements = "";

                    if (element.status == 'Late Applied') {
                        var elements =
                            "<span class='mb-1 badge w3-small w3-deep-orange text-white'>";
                        elements += "Late Applied";
                    }
                    if (element.status == 'Late Approved') {
                        var elements =
                            "<span class='mb-1 badge w3-small bg-success text-white'>";
                        elements += "Late Approved";
                    }
                    if (element.status == 'Reject') {
                        var elements =
                            "<span class='mb-1 badge w3-small bg-danger text-white'>";
                        elements += "Rejected";
                    }

                    elements += "</span>";

                    var approverNot = "";

                    if (element.approver_note != null) {

                        approverNot += "<p class='mt-1'><b>Note:</b>";
                        approverNot += element.approver_note;
                        approverNot += "</p>";
                    } else {
                        approverNot += "";

                    }
                    var action_date = moment(element.created_at).format("DD-MMM-YYYY h:mm:ss")
                    $('#timeline-item').append(`
                    <div class="timeline-item">

                        ${elements}

                        <h3 class="mt-1">By ${element.full_name}</h3>

                        <p class="mt-1">
                            ${action_date}
                        </p>
                        ${approverNot}

                    </div>`);
                });
            });
        }


        //late application
        function late_apply_modal(id, late_date, in_time, late_time_cal) {
            $('#late_application_modal').modal('show');
            const date_time = moment(late_date).format("DD-MMM-YYYY");
            const late_day = moment(late_date).format("ddd");
            const intime = moment(in_time, "h:mm:ss A").format("HH:mm");
            $('.late_date').html(date_time);
            $('.late_day').html(late_day);
            $('.intime').html(intime);
            $('#app_id').val(id);
            $('.late_time_cal').html(late_time_cal);

        }

        //late form submit

        var firstValue = $("#my_late_form").serialize();

        function LateFromCheck() {
            const reason = $("#late_reason").val();

            if (reason == '') {
                message('Reason Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("reason").focus();
                return false;
            }

            lateApplicationSave();
            return true;
        }

        function lateApplicationSave() {
            var allInputs = $("#my_late_form").serialize();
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
                    url: "{{ route('store.lateAttendanceApplication') }}", // Route

                    cache: false,
                    processData: false,
                    data: allInputs,

                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {
                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                            $('#leave_type option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            $('#late_application_modal').modal('hide');

                            document.getElementById('my_late_form').reset();

                            $('#EntryTable').DataTable().ajax.reload();
                        }
                    }

                });
            }
        }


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
        function switch_to_primary(el) {

            $('.type_value').val(1);
            $(".single-day").removeClass("btn-outline-primary");
            $(".single-day").addClass("btn-primary");
            $(".approver-field").removeClass("col-md-6 col-sm-6 col-lg-6");
            $(".approver-field").addClass("col-md-12 col-sm-12 col-lg-12");
            $(".leave-hour").val('');
            // $(".show-leave-type").show();

            $("#from_date_multi").val('');
            $("#to_date_multi").val('');

            $(".multi-day").removeClass("btn-primary");
            $(".multi-day").addClass("btn-outline-primary");

            $(".half-day").removeClass("btn-primary");
            $(".half-day").addClass("btn-outline-primary");

            $(".single-date").show();

            $(".multi-date").css('display', 'none');
            $(".half-day-first").css('display', 'none');

            $("#total-number-of-days").text("00");
            $(".total-number-of-days").val("1");

        }

        function switch_to_dark(el) {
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

                } else if (from_date == to_date) {
                    if ((from_date != "Invalid date") && (to_date != "Invalid date")) {

                        $("#to_date_multi").val('');

                        message('Single Day not applicable.', '#FF0000', 'white', 'error', 'Error');
                    }

                } else {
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

        $('#pres').on('click', function() {
            aTable.columns(6).search('Present', true, false).draw();
        });

        $('#abse').on('click', function() {
            aTable.columns(6).search('Absent', true, false).draw();
        });

        $('#lates').on('click', function() {
            var searchTerm = '^' + 'Late' + ' $';
            aTable.columns(6).search(searchTerm, true, false).draw();
        });

        $('#late_app').on('click', function() {
            aTable.columns(6).search('Late Applied', true, false).draw();
        });

        $('#late_appr').on('click', function() {
            aTable.columns(6).search('Late Approved', true, false).draw();
        });

        $('#LR').on('click', function() {
            aTable.columns(6).search('Reject', true, false).draw();
        });

        $('#leav').on('click', function() {
            aTable.columns(6).search('Leave', true, false).draw();
        });

        $('#in_lieu').on('click', function() {
            aTable.columns(6).search('In Lieu', true, false).draw();
        });

        $('#duty_travel').on('click', function() {
            aTable.columns(6).search('Duty Travel', true, false).draw();
        });

        $('#tRoster').on('click', function() {
            aTable.columns(6).search('Roster', true, false).draw();
        });

        $('#totalctns').on('click', function() {
            aTable.search('');
            aTable.columns().search('').draw();
        });

        $('#offdays').on('click', function() {
            aTable.columns(6).search("Weekend|Holiday", true, false).draw();
        });

        function checkLength(elem) {
            if (elem.value.length == 50) {
                message('Its short Note (Max Length 50)', '#DC5F00', 'white', 'warning', 'Warning !!');
            }
        }

        $('#late_reason').keypress(function(e) {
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
