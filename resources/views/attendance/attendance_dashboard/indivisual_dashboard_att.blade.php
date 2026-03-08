@extends('../layout/' . $layout)

@section('subhead')
    <title>Attendance Details</title>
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
        <h2 class="fs-lg fw-medium me-auto">Attendance Details Of <span id="emptitle"
                class="py-1 px-2 rounded-pill fs-xs w3-teal text-white cursor-pointer fw-medium">{{ $emp_name->full_name }}</span>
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
                                            <select class="custom-select w-100 form-control select2 employee_list"
                                                id="new_employee_id" name="new_employee_id" form="attendance-search">
                                                <option value="">Choose...</option>
                                                @foreach ($empsws as $emp)
                                                    <option value="{{ $emp->id }}"
                                                        {{ $emp->id == $emp_mid ? 'selected' : '' }}>
                                                        {{ Str::ucfirst($emp->full_name) }}
                                                        [{{ $emp->designation->desig_name ?? '' }},
                                                        @if ($emp->company_type == 'SBU')
                                                            {{ $emp->sbuCompany->sbu_name ?? '' }}
                                                        @elseif ($emp->company_type == 'BU')
                                                            {{ $emp->buCompany->bu_name ?? '' }}
                                                        @elseif ($emp->company_type == 'BO')
                                                            {{ $emp->brandCompany->brand_name ?? '' }}
                                                        @endif
                                                        ,{{ $emp->emp_code ?? '' }},{{ $emp->machine_id ?? '' }}]
                                                    </option>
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
        var date1 = "<?php echo $from_date_controller; ?>";
        var date2 = "<?php echo $to_date_controller; ?>";

        var d1 = moment(date1).format('DD-MMM-YYYY');
        var d2 = moment(date2).format('DD-MMM-YYYY');

        var emps_id = $("#new_employee_id").val();
        var sd = d1;
        var ed = d2;

        var eName = '';
        var e = document.getElementById("new_employee_id");
        eName = e.options[e.selectedIndex].text;

        $(document).ready(function() {
            $('.select2').select2();
            $('#status').select2();
            $('#date_form1').val("");

            var status = '';
            // var emps_id = $("#new_employee_id").val();
            var mnt = moment().format('MMM');
            var yar = moment().format('YYYY');

            var cMonth = moment().add(-1, 'months').format('MMM');

            // sd = 25 + '-' + cMonth + '-' + yar;
            // ed = 26 + '-' + mnt + '-' + yar;
            $('#date_form1').val(sd + ' - ' + ed);

            attendance_flter(sd, ed, status, emps_id);

        });


        $('#new_employee_id').on('change', function(e) {
            new_employee_id = $(this).val();

            var from_d = moment(sd).format('YYYY-MM-DD');
            var to_d = moment(ed).format('YYYY-MM-DD');

            var e = document.getElementById("new_employee_id");
            var value = e.value;
            var text = e.options[e.selectedIndex].text;
            eName = text;

            $('#emptitle').html(text);
            // this function will call after get every value
            attendance_flter(from_d, to_d, status, new_employee_id);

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


        function attendance_flter(from_date, to_date, status, emp_id) {
            // var emp_id = $("#emp_mid_val").val();

            //data table
            aTable = $('#EntryTable').DataTable({
                processing: false,
                serverSide: false,
                responsive: true,
                pageLength: 31,
                lengthMenu: [10, 20, 30, 50, 100, 200, 500],
                bDestroy: true,
                ordering: false,
                language: {
                    search: '',
                    searchPlaceholder: "Search by anything"
                },
                dom: "<'row'<'col-sm-4'l><'col-sm-4'B><'col-sm-4'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-5'i><'col-sm-7'p>>",
                buttons: [{
                        extend: 'print',
                        text: '<i class="fa fa-print"></i> Print',
                        title: eName + ' Attendance Report',
                        className: 'btn btn-warning btn-sm text-secondary',
                        exportOptions: {
                            columns: [1, 2, 3, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15],
                            orientation: 'landscape'
                        }
                    },
                    {
                        extend: 'excelHtml5',
                        className: 'btn btn-info btn-sm text-white',
                        text: '<i class="fa fa-file-excel"></i> Excel',
                        title: eName + ' Attendance Report',
                        messageTop: function() {
                            var dts = $('#date_form1').val();
                            var con = $('#pCompany').val();
                            return dts;
                        },
                        exportOptions: {
                            columns: [0, 1, 2, 3,4, 5, 6],
                        },
                        customize: function(xlsx) {
                            var sheet = xlsx.xl.worksheets['sheet1.xml'];
                            $('row[r=3] c', sheet).attr('s', '32');
                            // $('c[r=A3] t', sheet).text('Custom text');
                        },
                    }
                ],
                // paging: false,
                ajax: {
                    url: "{{ route('attendance.getTeamEmpAttendanceListAjax') }}",
                    data: {
                        from_date: from_date,
                        to_date: to_date,
                        status: status,
                        emp_id: emp_id,
                    }
                },
                initComplete: function(settings, json) {
                    // moment(testDate).format('MM/DD/YYYY');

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

                            // if (rStatus=='Weekend' && rIntime!=null || rStatus=='Holiday' && rIntime!=null) {
                            //     var html = '';
                            //     html += '<div class="d-block">';
                            //     html += '<div class="titles" >' + dayName + ' <i class="fa-solid fa-crown" style="color:#0066ff"></i></div>';
                            //     html += '</div>';
                            //     return html;
                            if (dayName == 'Fri' || dayName == 'Sat') {
                                if (rIntime != null) {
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
                            var idd = "'" + row.ids + "'";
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

        function addExtraColumn(pdf) {
            pdf.content[1].table.body.forEach(function(row, idx) {
                let newCell = structuredClone(row[0]);
                newCell.text = idx === 0 ? "New Heading" : "";
                row.push(newCell);
                console.log(row);
            })
        };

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


                            document.getElementById('my_late_form').reset();

                            $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                                // $.switcher();
                            });
                        }
                    }

                });
            }
        }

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
