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

        .form-control:focus {
            border-color: #34328F;
            box-shadow: 0 0 0 0rem rgba(40, 167, 69, 0.25);
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8 mb-3">
        <h2 class="fs-lg fw-medium me-auto">Attendance Details
            Of <span id="emptitle" class="badge w3-teal text-white w3-small"> {{ $emp_name->full_name }}</span>
        </h2>

    </div>

    <div class="box p-5">
        <div class="card mb-2">
            <div class="card-body m-1 p-0">
                <div class="row m-1 p-0">

                    <div class="col-md-4 m-0 p-0">
                        <div class="card-body" style="min-height: 200px;">
                            <form id="attendance-search">
                                <input type="hidden" name="emp_mid" id="emp_mid_val" value="{{ $emp_mid }}">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="masterdiv">
                                            <i class="fa fa-calendar lefticon text-primary"></i>
                                            <input class="input-field" name="date" form="attendance-search"
                                                value="" type="text" id="date_form1">
                                            <i class="fa fa-caret-down righticon"></i>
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
                                                @foreach ($empsws as $emp)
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

                    <div class="col-md-8 m-0 p-0">
                        <div class="card">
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
        <table class="table table-responsive border table-bordered table-striped table-hover" id="EntryTable"
            width="100%">
            <thead>
                <tr class="intro-y-">
                    <th>SL#</th>
                    {{-- <th>Employee Name</th> --}}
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
            var status = '';

            sd = moment("{{ Request::route('from_date') }}").format('DD-MMM-YYYY');
            ed = moment("{{ Request::route('to_date') }}").format('DD-MMM-YYYY');

            attendance_flter(sd, ed, status, {{ Request::route('emp_mid') }});

        });


        $('#date_form1').daterangepicker({
                startDate: moment("{{ Request::route('from_date') }}").format('DD-MMM-YYYY'),
                endDate: moment("{{ Request::route('to_date') }}").format('DD-MMM-YYYY'),
                autoApply: true,
                showDropdowns: true,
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
                const employee_id = $("#new_employee_id").val();
                const status = $("#status").val();
                sd = from_date;
                ed = to_date;
                attendance_flter(from_date, to_date, status, employee_id);
            }
        );



        $('.att_status').on('change', function(e) {
            status = $(this).val();
            var from_d = moment(sd).format('YYYY-MM-DD');
            var to_d = moment(ed).format('YYYY-MM-DD');
            var emps_id = $("#new_employee_id").val();

            // this function will call after get every value
            attendance_flter(from_d, to_d, status, emps_id);

        });

        $('#new_employee_id').on('change', function(e) {
            new_employee_id = $(this).val();

            var from_d = moment(sd).format('YYYY-MM-DD');
            var to_d = moment(ed).format('YYYY-MM-DD');

            var e = document.getElementById("new_employee_id");
            var value = e.value;
            var text = e.options[e.selectedIndex].text;

            $('#emptitle').html(text);
            // this function will call after get every value
            console.log(from_d, to_d, status, new_employee_id);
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
                    "defaultContent": "0",
                    "targets": "_all",
                }],
                pageLength: 30,
                lengthMenu: [10, 20, 30, 50, 100, 200, 500],
                bDestroy: true,
                language: {
                    search: '',
                    searchPlaceholder: "Search by anything"
                },
                initComplete: function(settings, json) {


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
                    url: "{{ route('team-Attendance.getTeamEmpAttendanceListAjax') }}",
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

                            return moment(row.att_date).format("DD-MMM-YYYY");

                        }
                    },
                    {
                        render: function(data, type, row) {

                            var dayName = moment(row.att_date).format("ddd");
                            var rIntime = row.intime;
                            var rStatus = row.status;

                            if (rStatus == 'Weekend' && rIntime != null || rStatus == 'Holiday' &&
                                rIntime != null) {
                                var html = '';
                                html += '<div class="d-block">';
                                html += '<div class="titles" >' + dayName +
                                    ' <i class="fa-solid fa-crown" style="color:#0066ff"></i></div>';
                                html += '</div>';
                                return html;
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
                                return moment(row.working_hour, "HH:mm:ss").format("HH") + 'h ' + moment(row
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
                            var html = '';
                            if (status == 'Present') {

                                html +=
                                    '<span class="badge green_badge "> ';
                                html += row.status;
                                html += ' </span>';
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

                            } else if (status == "Leave") {
                                html +=
                                    '<span class="badge yell_badge">';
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
                            var idd = "'" + row.idds + "'";
                            const late_date = "'" + row.att_date + "'";
                            const intimer = "'" + row.intime + "'";
                            const full_name = "'" + row.full_name + "'";
                            const emp_desig = "'" + row.desig_name + "'";
                            const emp_dept = "'" + row.depart_name + "'";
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
            // alert(id);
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
                            "<span class='mb-1 badge w3-deep-orange text-white w3-small'>";
                        elements += "Late Applied";
                    }
                    if (element.status == 'Late Approved') {
                        var elements =
                            "<span class='mb-1 badge bg-success text-white w3-small'>";
                        elements += "Late Approved";
                    }
                    if (element.status == 'Reject') {
                        var elements =
                            "<span class='mb-1 badge bg-danger text-white w3-small'>";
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
    </script>
@endsection
