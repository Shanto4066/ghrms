@extends('../layout/' . $layout)

@section('subhead')
    <title>Attendance Dashboard</title>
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

            .first {
                order: 2;
            }

            .second {
                order: 1;
            }
        }

        .th90 {
            word-wrap: break-word;
            writing-mode: vertical-lr !important;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Attendance Dashboard </h2>
    </div>

    <div class="box p-5">
        <div class="card mb-2">

            <div class="card-body m-1 p-0">

                <div class="row m-1 p-0">
                    <div class="col-md-4 m-0 p-0">
                        <div class="card-body" style="min-height: 200px;">
                            <form id="attendance-search">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-label-group in-border mt-3">
                                            <input form="attendance-search" value="" type="text" id="date_form1"
                                                class="form-control daterangea-picker-multi-date" placeholder="Date"
                                                name="date" autocomplete="off">
                                            <label for="date">Date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-label-group in-border mt-3">
                                            <select class="form-select select2" id="pCompany">
                                                <option value="">All Company</option>
                                            </select>
                                            <label for="company_type">Company Type</label>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-label-group in-border mt-3">
                                            <select class="custom-select w-100 form-control  employee_list" id="employee_id"
                                                name="employee_id" form="attendance-search">
                                                <option value="">Choose...</option>
                                                @foreach ($empes as $emp)
                                                    <option value="{{ $emp->id }}">
                                                        {{ Str::ucfirst($emp->full_name) }}
                                                        [{{ $emp->designation->desig_name ?? '' }},
                                                        @if ($emp->company_type == 'SBU')
                                                            {{ $emp->sbuCompany->sbu_name ?? '' }}
                                                        @elseif ($emp->company_type == 'BU')
                                                            {{ $emp->buCompany->bu_name ?? '' }}
                                                        @elseif ($emp->company_type == 'BO')
                                                            {{ $emp->brandCompany->brand_name ?? '' }}
                                                        @endif
                                                        ]
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="status">Employee</label>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-label-group in-border mt-3">
                                            <select class="custom-select w-100 form-control select2 department_list"
                                                id="deprt_id" name="deprt_id" form="attendance-search">
                                                <option value="">Choose...</option>
                                                @foreach ($departments as $dprt)
                                                    <option value="{{ $dprt->id }}">{{ $dprt->depart_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <label for="deprt">Department</label>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-8 m-0 p-0">
                        <div class="card">
                            <span class="card-header text-center"> <b>Today's ({{ date('d-M-y , l') }}) Attendance
                                    Person</b></span>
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
                                            <span class="counter-value">{{ $today_att_sum[0]->Present ?? '0' }}</span>
                                            <h3>Present</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="abse">
                                        <div class="counter red">
                                            <span class="counter-value">{{ $today_att_sum[0]->absnt ?? '0' }}</span>
                                            <h3>Absent</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="lates">
                                        <div class="counter purple">
                                            <span class="counter-value">{{ $today_att_sum[0]->Late ?? '0' }}</span>
                                            <h3>Late</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="late_app">
                                        <div class="counter pink">
                                            <span class="counter-value">{{ $today_att_sum[0]->Late_Applied ?? '0' }}</span>
                                            <h3>Late Applied</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow">
                                        <div class="counter blue" id="late_appr">
                                            <span
                                                class="counter-value">{{ $today_att_sum[0]->Late_Approved ?? '0' }}</span>
                                            <h3>Late Approved</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow">
                                        <div class="counter gray">
                                            <span class="counter-value">{{ $today_att_sum[0]->LR ?? '0' }}</span>
                                            <h3>Late Rejected</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="leav">
                                        <div class="counter yellow">
                                            <span class="counter-value">
                                                {{ $today_att_sum[0]->leaves ?? '0' }}
                                            </span>
                                            <h3>Leave</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="in_lieu">
                                        <div class="counter inl">
                                            <span class="total-in-lieu counter-value">
                                                {{ $today_att_sum[0]->In_Lieu ?? '0' }}
                                            </span>
                                            <h3>In Lieu</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="duty_travel">
                                        <div class="counter dt">
                                            <span class="total-dt counter-value">
                                                {{ $today_att_sum[0]->Duty_Travel ?? '0' }}
                                            </span>
                                            <h3>Duty Travel</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="tRoster">
                                        <div class="counter rs">
                                            <span class="total-rs counter-value">
                                                {{ $today_att_sum[0]->Roster ?? '0' }}
                                            </span>
                                            <h3>Roster</h3>
                                        </div>
                                    </div>

                                    <div class="col-lg-2 col-md-6 col-6 m-0 mb-2 p-0 hvr-grow" id="offdays">
                                        <div class="counter ba">
                                            <span class="counter-value">
                                                {{ $today_att_sum[0]->Weekend + $today_att_sum[0]->Holiday }}
                                            </span>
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

        <div class="table-responsive mt-4">
            <table class="table table-sm  border table-bordered table-striped table-hover" id="EntryTable" width="100%">
                <thead>
                    <tr>
                        <th class="none">cn</th>
                        <th class="none">Name</th>
                        <th class="none">Designation</th>
                        <th class="none">EMP Code</th>
                        <th class="">Info</th>
                        <th class="th90">Present</th>
                        <th class="th90">Absent</th>
                        <th class="th90">Late</th>
                        <th class="th90">Late Applied</th>
                        <th class="th90">Late Approved</th>
                        <th class="th90">Late Reject</th>
                        <th class="th90">Leave</th>
                        <th class="th90">In Lieu</th>
                        <th class="th90">Duty Travel</th>
                        <th class="th90">Roster</th>
                        <th class="th90">Weekend</th>
                        <th class="th90">Holidays</th>
                        <th class="th90">Details</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')
    <script>
        var sd = '';
        var ed = '';
        var ReportDate = $('#date_form1').val();
        console.log(ReportDate);
        $(document).ready(function() {
            $('.select2').select2();
            $('#status').select2();
            $('#employee_id').select2();

            var employee_id = '';
            var com_id = '';
            var deprt_id = '';

            sd = moment().subtract(29, 'days').format("DD-MMM-YY");
            ed = moment().format("DD-MMM-YY");
            attendance_flter(sd, ed, employee_id, com_id, deprt_id);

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

                com_id = $("#company_ids").val();
                const employee_id = $("#employee_id").val();
                deprt_id = $("#deprt_id").val();
                const status = $("#status").val();

                const from_date = start.format('YYYY-MM-DD');
                const to_date = end.format('YYYY-MM-DD');
                sd = from_date;
                ed = to_date;
                ReportDate = from_date;
                attendance_flter(from_date, to_date, employee_id, com_id, deprt_id);
            }
        );

        $('.employee_list').on('change', function(e) {

            employee_id = $("#employee_id").val();
            var from_d = moment(sd).format('YYYY-MM-DD');
            var to_d = moment(ed).format('YYYY-MM-DD');
            com_id = $("#company_ids").val();
            deprt_id = $("#deprt_id").val();

            attendance_flter(from_d, to_d, employee_id, com_id, deprt_id);

        });

        $('.department_list').on('change', function(e) {
            com_id = $("#company_ids").val();
            employee_id = $("#employee_id").val();
            deprt_id = $("#deprt_id").val();

            var from_d = moment(sd).format('YYYY-MM-DD');
            var to_d = moment(ed).format('YYYY-MM-DD');

            attendance_flter(from_d, to_d, employee_id, com_id, deprt_id);

        });


        function getEmployeeNameList($type) {
            if (type == 'Choose...') {

                var option = "<option value=''>Choose...</option>";
                $("#employee_id").append(option).trigger('change');
            }
        }

        function attendance_flter(from_date, to_date, employee_id, com_id, deprt_id) {
            var com_types = $('#company_type').val();

            //data table
            aTable = $('#EntryTable').DataTable({

                // responsive: true,
                processing: false,
                serverSide: false,
                ordering: false,
                // paging: false,
                dom: "<'row'<'col-sm-4'l><'col-sm-4'B><'col-sm-4'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-5'i><'col-sm-7'p>>",
                buttons: [{
                        extend: 'print',
                        text: '<i class="fa fa-print"></i> Print',
                        title: 'Attendance Summery Report',
                        className: 'btn btn-warning btn-sm text-secondary',
                        exportOptions: {
                            columns: [1, 2, 3, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15],
                            orientation: 'landscape'
                        }
                    },
                    {
                        extend: 'excelHtml5',
                        text: '<i class="fa fa-file-excel"></i> Excel',
                        title: 'Attendance Summery Report',
                        messageTop: function() {
                            var dts = $('#date_form1').val();
                            var con = $('#pCompany').val();
                            return dts;
                        },
                        className: 'btn btn-info btn-sm text-white',
                        exportOptions: {
                            columns: [1, 2, 3, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15]
                        }
                    }
                ],
                pageLength: 25,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],
                bDestroy: true,
                language: {
                    search: '',
                    searchPlaceholder: "Search by anything"
                },
                initComplete: function(row, data) {
                    var api = this.api();

                    // Generating select2 value and lavel from data
                    api.column(0).data().unique().sort().each(function(d, j) {
                        $("#pCompany").append(new Option(d, d));
                    });

                },
                ajax: {
                    url: "{{ route('attendance.get-dashboard-attendance') }}",
                    data: {
                        from_date: from_date,
                        to_date: to_date,
                        employee_id: employee_id,
                        com_id: com_id,
                        com_types: com_types,
                        deprt_id: deprt_id,
                    }
                },
                columnDefs: [{
                    "defaultContent": "0",
                    "targets": "_all",
                }],
                columns: [{
                        visible: false,
                        data: 'emp_company_name',
                    },
                    {
                        visible: false,
                        data: 'full_name',
                    },
                    {
                        visible: false,
                        data: 'emp_desg',
                    },
                    {
                        visible: false,
                        data: 'emp_code',
                    },
                    {
                        render: function(data, type, row) {

                            var fullname = row.full_name;
                            var desig_names = row.emp_desg;
                            var emp_comp = row.emp_company_name;
                            var html = '';
                            html += '<div class="d-block">';
                            html += '<div>' + fullname + '</div>';
                            html += '<div>' + desig_names + '</div>';
                            html += '<div><b>' + emp_comp + '</b></div>';
                            html += '</div>';

                            return html;
                        }
                    },
                    {
                        data: 'Present',
                    },
                    {
                        data: 'absnt',
                    },
                    {
                        data: 'Late',
                    },
                    {
                        data: 'Late_Applied',
                        name: 'Late_Applied'
                    },
                    {
                        data: 'Late_Approved',
                        name: 'Late_Approved'
                    },
                    {
                        data: 'LR',
                        name: 'LR'
                    },
                    {
                        render: function(data, type, row) {

                            var xxLevs = row.leav;
                            var html = '';
                            html += '<div>' + xxLevs + '</div>';
                            return html;
                        }
                    },
                    {
                        data: 'In_Lieu',
                        name: 'In_Lieu'
                    },
                    {
                        data: 'Duty_Travel',
                        name: 'Duty_Travel'
                    },
                    {
                        data: 'roster',
                        name: 'roster'
                    },
                    {
                        render: function(data, type, row) {
                            var Weekend = row.Weekend;
                            var html = '';
                            html += '<div>' + Weekend + '</div>';
                            return html;
                        }
                    },
                    {
                        data: 'Holiday'
                    },
                    {
                        render: function(data, type, row) {

                            var emp_mid = row.emp_mid;
                            var vSD = "'" + from_date + "'";
                            var vED = "'" + to_date + "'";
                            // console.log(emp_mid);
                            var html = '';
                            html += '<div class="row align-items-center">';
                                html += '<button onclick="Calldetails(' + emp_mid + ',' + vSD + ',' + vED +
                                ')" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 30px;">';
                            html += '<i class="fa fa-list-check"></i></a>'
                            html += '</div>';
                            return html;
                        }
                    },
                ]
            });
        };

        $('#pCompany').on('change', function() {
            if (this.value == '') {
                aTable.columns(0).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(0).search(regExSearch, true, false).draw();
            }
            aTable.state.clear();
        });

        function Calldetails(emp_mid, from_date, to_date) {
            // window.location.href = route('team-Attendance.getTeamEmpAttendanceList', [emp_mid, from_date, to_date]);
            window.location.href = route('attendance.getTeamEmpAttendanceList', [emp_mid, from_date, to_date]);
            // window.location.href =route('desiglist');
        }
    </script>
@endsection
