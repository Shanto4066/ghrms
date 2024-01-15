@extends('../layout/' . $layout)

@section('subhead')
    <title>Attendance Details</title>
    <style>
        .card-dashboard {
            font-weight: 500;
            font-size: 16px;
            color: #ffffff;
            text-transform: capitalize;
        }

        .card-count {
            font-weight: 700;
            font-size: 30px;
        }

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
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8 mb-3">
        <h2 class="fs-lg fw-medium me-auto">Attendance Details
            {{-- Of <span class="py-1 px-2 rounded-pill fs-xs w3-teal text-white cursor-pointer fw-medium">{{ $emp_name->full_name }}</span> --}}
        </h2>
        <h2 class="fs-lg fw-medium me-auto">Attendance Details Of <span
                class="py-1 px-2 rounded-pill fs-xs w3-teal text-white cursor-pointer fw-medium">{{ $emp_name->full_name }}</span>
        </h2>
    </div>

    <div class="box p-5">
        <div class="card mb-2">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-body" style="min-height: 200px;">
                                <form id="attendance-search">
                                    <input type="hidden" name="emp_mid" id="emp_mid_val" value="{{ $emp_mid }}">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-label-group in-border mt-3">
                                                <input form="attendance-search" value="" type="text"
                                                    id="date_form1" class="form-control daterangea-picker-multi-date"
                                                    placeholder="Date" name="date" autocomplete="off">
                                                <label for="date">Date</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-label-group in-border mt-3">
                                                <select class="custom-select w-100 form-control select2 att_status"
                                                    id="status" name="status" form="attendance-search">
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
                                        <div class="col-md-12">
                                            <div class="form-label-group in-border mt-3">
                                                <select class="custom-select w-100 form-control select2 employee_list"
                                                    id="new_employee_id" name="new_employee_id" form="attendance-search">
                                                    <option value="">Choose...</option>
                                                    @foreach ($emps as $emp)
                                                        <option value="{{ $emp->id }}"
                                                            {{ $emp->id == $emp_mid ? 'selected' : '' }}>
                                                            {{ Str::ucfirst($emp->full_name) }}</option>
                                                    @endforeach
                                                </select>
                                                <label for="status">Employee</label>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="card w3-green ">
                                                    <div class="card-header text-center">
                                                        <h3 class="card-dashboard">
                                                            <b>Present</b>
                                                        </h3>
                                                    </div>
                                                    <div class="card-body text-center">
                                                        <h1 class="card-count"> <span
                                                                class="total-present counter-value">00</span></h1>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="card w3-blue-gray ">
                                                    <div class="card-header text-center ">
                                                        <h3 class="card-dashboard"><b>Absent</b></h3>
                                                    </div>
                                                    <div class="card-body text-center ">
                                                        <h1 class="card-count"><span
                                                                class="total-absent counter-value">00</span></h1>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="card w3-teal ">
                                                    <div class="card-header text-center ">
                                                        <h3 class="card-dashboard"><b>Late</b></h3>
                                                    </div>
                                                    <div class="card-body text-center ">
                                                        <h1 class="card-count"><span
                                                                class="total-late counter-value">00</span></h1>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="card w3-deep-purple ">
                                                    <div class="card-header text-center w3-text-white">
                                                        <h5 class="card-dashboard"><b>Late Applied</b></h5>
                                                    </div>
                                                    <div class="card-body text-center w3-text-white">
                                                        <h1 class="card-count"><span
                                                                class="total-late-applied counter-value">00</span>
                                                        </h1>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="card  w3-indigo">
                                                    <div class="card-header text-center w3-text-white">
                                                        <h5 class="card-dashboard"><b>Late Approved</b></h5>
                                                    </div>
                                                    <div class="card-body text-center w3-text-white">
                                                        <h1 class="card-count"><span
                                                                class="total-late-approved counter-value">00</span>
                                                        </h1>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-md-3">
                                                <div class="card w3-red ">
                                                    <div class="card-header text-center">
                                                        <h5 class="card-dashboard"><b>Late Rejected</b></h5>
                                                    </div>
                                                    <div class="card-body text-center">
                                                        <h1 class="card-count"><span
                                                                class="total-late-reject counter-value">00</span>
                                                        </h1>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="card w3-cyan ">
                                                    <div class="card-header text-center w3-text-white">
                                                        <h5 class="card-dashboard"><b>Leave</b></h5>
                                                    </div>
                                                    <div class="card-body text-center w3-text-white">
                                                        <h1 class="card-count counter-value"><span
                                                                class="total-leave">00</span></h1>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="card  w3-purple">
                                                    <div class="card-header text-center">
                                                        <h5 class="card-dashboard"><b>Weekend & Holiday</b></h5>
                                                    </div>
                                                    <div class="card-body text-center">
                                                        <h1 class="card-count "><span
                                                                class="total-late-absent counter-value">00</span>
                                                        </h1>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y-">
                    <th>SL#</th>
                    <th>Employee Name</th>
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
    </div>


    <!--log modal-->
    <div id="late_apply_log_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header w3-indigo">
                    <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                    <h2 class="fw-medium fs-base me-auto">Late Application Log</h2>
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
                                                            class="mb-1 py-1 px-2 rounded-pill fs-xs bg-info text-white cursor-pointer fw-medium">Applied</span>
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
        // from_date_controller
        // to_date_controller
        var date1 = "<?php echo $from_date_controller; ?>";
        var date2 = "<?php echo $to_date_controller; ?>";
        var emps_id = '';
        var sd = date1;
        var ed = date2;
        $(document).ready(function() {
            $('.select2').select2();
            $('#status').select2();
            $('#date_form1').val("");
            var status = '';
            var emps_id = $("#new_employee_id").val();
            var mnt = moment().format('MMM');
            var yar = moment().format('YYYY');

            var cMonth = moment().add(-1, 'months').format('MMM');

            // sd = 25 + '-' + cMonth + '-' + yar;
            // ed = 26 + '-' + mnt + '-' + yar;
            $('#date_form1').val(sd + ' - ' + ed);

            attendance_flter(sd, ed, status, emps_id);

        });


        $('#date_form1').daterangepicker({

                autoApply: true,
                showDropdowns: true,
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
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
                const employee_id = $("#employee_id").val();
                const status = $("#status").val();
                sd = from_date;
                ed = to_date;
                attendance_flter(from_date, to_date, status, emps_id);

            }
        );



        $('.att_status').on('change', function(e) {
            status = $(this).val();
            var from_d = moment(sd).format('YYYY-MM-DD');
            var to_d = moment(ed).format('YYYY-MM-DD');

            // this function will call after get every value
            attendance_flter(from_d, to_d, status, emps_id);

        });

        $('#new_employee_id').on('change', function(e) {
            new_employee_id = $(this).val();

            var from_d = moment(sd).format('YYYY-MM-DD');
            var to_d = moment(ed).format('YYYY-MM-DD');

            // this function will call after get every value
            attendance_flter(from_d, to_d, status, new_employee_id);

        });

        //date range

        function attendance_flter(from_date, to_date, status, new_employee_id) {

            //data table
            aTable = $('#EntryTable').DataTable({
                processing: false,
                serverSide: false,
                responsive: true,
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                pageLength: 31,
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                lengthMenu: [10, 20, 31, 50, 100, 200, 500],
                bDestroy: true,
                initComplete: function(settings, json) {


                    var table = $('#EntryTable').DataTable();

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

                    var total_offday = cweekend + cHoliday;

                    $('.total-present').html(cPresent);
                    $('.total-absent').html(cAbsent);
                    $('.total-late').html(cLate);
                    $('.total-late-applied').html(cLateApplied);
                    $('.total-late-approved').html(cLateApproved);
                    $('.total-late-absent').html(cweekend);
                    $('.total-late-reject').html(cReject);
                    $('.total-leave').html(cLeave);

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
                    url: "/devcosmic/team-employee-attendance-list-ajax/" + new_employee_id + "/path",
                    data: {
                        from_date: from_date,
                        to_date: to_date,
                        status: status,
                        new_employee_id: new_employee_id,
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        render: function(data, type, row) {

                            return row.full_name;

                        }
                    },
                    {
                        render: function(data, type, row) {

                            return moment(row.att_date).format("DD-MMM-YYYY");

                        }
                    },
                    {

                        render: function(data, type, row) {

                            return moment(row.att_date).format("ddd");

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
                                return moment(row.working_hour, "HH:mm:ss").format("HH") + 'h ' + moment(row
                                    .working_hour, "HH:mm:ss").format("mm") + 'm';
                            } else {
                                return "0h 0m";
                            }
                        }
                    },
                    {
                        render: function(data, type, row) {
                            var status = row.status;
                            var html = '';
                            if (status == 'Present') {

                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-green text-white cursor-pointer fw-medium"> ';
                                html += row.status;
                                html += ' </span>';
                            } else if (status == 'Absent') {

                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-red text-white cursor-pointer fw-medium"> ';
                                html += row.status;
                                html += ' </span>';
                            } else if (status == "Late") {
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-orange text-white cursor-pointer fw-medium">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == "Late Absent") {
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-yellow text-white cursor-pointer fw-medium">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == "Late Applied") {
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-gray text-white cursor-pointer fw-medium">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == "Late Approved") {
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-teal text-white cursor-pointer fw-medium">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == "Leave") {
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-lime text-white cursor-pointer fw-medium">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == 'Weekend') {
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-blue text-white cursor-pointer fw-medium">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == 'Holiday') {
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-cyan text-white cursor-pointer fw-medium">';
                                html += row.status;

                                html += ' </span>';

                            } else if (status == 'Reject') {
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs btn-danger text-white cursor-pointer fw-medium">';
                                html += row.status;

                                html += ' </span>';

                            } else {
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-indigo text-white cursor-pointer fw-medium">';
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
                            var html = '';
                            html += '<div class="row align-items-center">';

                            if ((row.status == 'Late Approved') || (row.status == 'Reject')) {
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
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs w3-deep-orange text-white cursor-pointer fw-medium'>";
                        elements += "Late Applied";
                    }
                    if (element.status == 'Late Approved') {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs bg-success text-white cursor-pointer fw-medium'>";
                        elements += "Late Approved";
                    }
                    if (element.status == 'Reject') {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium'>";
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




        //late form submit

        // var firstValue = $("#my_late_form").serialize();

        // function LateFromCheck() {
        //     const reason = $("#late_reason").val();

        //     if (reason == '') {
        //         message('Reason Field is Empty!', '#FF0000', 'white', 'error', 'Error');
        //         document.getElementById("reason").focus();
        //         return false;
        //     }

        //     lateApplicationSave();
        //     return true;
        // }

        // function lateApplicationSave() {
        //     var allInputs = $("#my_late_form").serialize();
        //     if (firstValue == allInputs) {
        //         message('Nothing changed !', '#FECC43', '#1A389F', 'info', 'Info');
        //     } else {
        //         $.ajax({
        //             beforeSend: function() {
        //                 $('#spinShowHide').show();
        //             },
        //             error: function(res) {
        //                 $('#spinShowHide').hide();
        //             },
        //             complete: function() {
        //                 $('#spinShowHide').hide();
        //             },
        //             type: 'POST',
        //             url: "{{ route('store.lateAttendanceApplication') }}", // Route

        //             cache: false,
        //             processData: false,
        //             data: allInputs,

        //             success: function(res) {
        //                 if (res.types == 'e') {
        //                     message(res.messege, '#FF0000', 'white', 'error', 'error');
        //                 } else {

        //                     message(res.messege, '#29912b', 'white', 'error', 'Success');
        //                     $('#leave_type option:first').prop('selected', true).trigger(
        //                         "change"); // reset dropdown value


        //                     document.getElementById('my_late_form').reset();

        //                     $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
        //                         // $.switcher();
        //                     });
        //                 }
        //             }

        //         });
        //     }
        // }

        // $('.from_date').daterangepicker({
        //     autoApply: true,
        //     singleDatePicker: true,
        //     locale: {
        //         format: "DD-MMM-YYYY",
        //     },

        // });


        // $('.daterangea').daterangepicker({
        //     autoApply: true,
        //     showDropdowns: true,
        //     autoUpdateInput: false,
        //     "locale": {
        //         "format": "DD-MMM-YYYY",
        //     }
        // });
    </script>
@endsection
