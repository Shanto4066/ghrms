@extends('../layout/' . $layout)

@section('subhead')
    <title>Name Wise Attend Report</title>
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
        <h2 class="fs-lg fw-medium me-auto">Name Wise Attend Report
        </h2>

    </div>

    <div class="box p-5">
        <div class="card mb-2">
            <div class="card-body m-1 p-0">
                <div class="row m-1 p-0">

                    <div class="col-md-4 m-0 p-0">
                        <div class="card-body" style="min-height: 110px;">
                            <form id="attendance-search">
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

                                            </select>
                                            <label for="status">Employee</label>
                                        </div>
                                    </div>
                                </div>
                            </form>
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



    </script>
@endsection
