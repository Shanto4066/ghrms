@extends('../layout/' . $layout)

@section('subhead')
    <title>Team Attendance</title>
    <style>
        table tr {
            white-space: nowrap;
        }

        .th90 {
            word-wrap: break-word;
            writing-mode: vertical-lr !important;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Team Attendance</h2>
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
                                            <select class="w-100 form-control select2 employee_list" id="employee_id"
                                                name="employee_id" form="attendance-search" style="height: 36px;">
                                                <option value="">Choose...</option>
                                                @foreach ($empsws as $emp)
                                                    {{-- <option value="{{ $emp->id }}">
                                                            {{ Str::ucfirst($emp->full_name) }}</option> --}}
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

        <div class="table-responsive">

            <table class="table border table-bordered table-striped table-hover" id="EntryTable" width="100%">
                <thead>
                    <tr>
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
        var employee_id = '';

        var com_id = '';
        var deprt_id = '';
        $(document).ready(function() {
            $('.select2').select2();
            $('#status').select2();
            $('#employee_id').select2();

            sd = moment().subtract(29, 'days').format("DD-MMM-YY");
            ed = moment().format("DD-MMM-YY");

            attendance_flter(sd, ed, employee_id, com_id, deprt_id);

        });

        $('#date_form1').daterangepicker({
                startDate: moment().subtract(29, 'days').format("DD-MMM-YY"),
                endDate: moment().format("DD-MMM-YY"),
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
                // deprt_id = $("#deprt_id").val();
                sd = from_date;
                ed = to_date;
                attendance_flter(from_date, to_date, employee_id, com_id, deprt_id);

            }
        );

        // function getCompany(type) {

        //     if (type == 'Choose...') {
        //         $("#company_ids").empty();
        //         var option = "<option value=''>Choose...</option>";
        //         $("#company_ids").append(option).trigger('change');
        //     }

        //     $.ajax({
        //         beforeSend: function() {
        //             $("#llogo").addClass("spinner");
        //         },
        //         error: function(res) {
        //             $("#llogo").removeClass("spinner");

        //             var errorMessage = res.status + ': ' + res.statusText
        //             message(errorMessage, '#FF0000', 'white', 'error', 'Error');
        //         },
        //         complete: function() {
        //             $("#llogo").removeClass("spinner");
        //         },
        //         type: 'GET',
        //         url: "{{ route('pimgetCompany') }}", // Route
        //         data: {
        //             'pType': type
        //         },
        //         success: function(res) {

        //             var len = 0;
        //             if (res.data != null) {
        //                 len = res.data.length;

        //                 $("#company_ids").empty();
        //             }

        //             if (len > 0) {
        //                 for (var i = 0; i < len; i++) {
        //                     var id = res.data[i].id;
        //                     var name = res.data[i].name;
        //                     var cod = res.data[i].cod;

        //                     var option = "<option value='" + id + "' data-value='" + cod + "'>" + name +
        //                         " | " +
        //                         cod.replace('-', '') + "</option>";

        //                     $("#company_ids").append(option).trigger('change');
        //                 }
        //             }

        //         }
        //     });
        // }

        $('.employee_list').on('change', function(e) {
            employee_id = $("#employee_id").val();
            com_id = $("#company_ids").val();
            deprt_id = $("#deprt_id").val();

            var from_d = moment(sd).format('YYYY-MM-DD');
            var to_d = moment(ed).format('YYYY-MM-DD');

            attendance_flter(from_d, to_d, employee_id, com_id, deprt_id);

        });

        $('.com_list').on('change', function(e) {
            com_id = $("#company_ids").val();
            employee_id = $("#employee_id").val();

            var from_d = moment(sd).format('YYYY-MM-DD');
            var to_d = moment(ed).format('YYYY-MM-DD');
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

        function attendance_flter(from_date, to_date, employee_id, com_id, deprt_id) {
            var com_types = $('#company_type').val();
            //data table
            aTable = $('#EntryTable').DataTable({
                processing: false,
                serverSide: false,
                // responsive: true,
                columnDefs: [{
                    "defaultContent": "0",
                    "targets": "_all",
                }],
                pageLength: 25,
                ordering: false,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],
                bDestroy: true,
                language: {
                    search: '',
                    searchPlaceholder: "Search by anything"
                },
                initComplete: function(settings, json) {
                    $('.attendance-date').html('<b>Attendance From ' + moment(from_date).format('DD-MMM-YYYY') +
                        ' To ' + moment(to_date).format('DD-MMM-YYYY') + '</b>');
                },
                ajax: {
                    url: "{{ route('team-Attendance.get-my-team-attendance') }}",
                    data: {
                        from_date: from_date,
                        to_date: to_date,
                        employee_id: employee_id,
                        com_id: com_id,
                        com_types: com_types,
                        deprt_id: deprt_id,
                    }
                },
                columns: [{
                        render: function(data, type, row) {

                            var fullname = row.full_name;
                            var desig_names = row.emp_desg;
                            var emp_comp = row.emp_company_name;

                            var html = '';
                            html += '<div class="d-block">';
                            html += '<div><b>' + fullname + '</b></div>';
                            html += '<div>' + desig_names + '</div>';
                            html += '<div>' + emp_comp + '</div>';
                            html += '</div>';

                            return html;
                        }
                    }, {
                        data: 'Present',
                        name: 'Late_Applied'
                    }, {
                        data: 'absent',
                        name: 'Late_Applied'
                    }, {
                        data: 'Late',
                        name: 'Late_Applied'
                    }, {
                        data: 'Late_Applied',
                        name: 'Late_Applied'
                    }, {
                        data: 'Late_Approved',
                        name: 'Late_Approved'
                    }, {
                        data: 'LR',
                        name: 'LR'
                    }, {
                        title: 'Leaves',
                        date: 'Leaveses'
                    }, {
                        date: 'In_Lieu',
                        name: 'In_Lieu'
                    }, {
                        date: 'Duty_Travel',
                        name: 'Duty_Travel'
                    }, {
                        date: 'roster',
                        name: 'roster'
                    }, {
                        date: 'Weekend',
                        name: 'Late_Applied'
                    },
                    {
                        data: 'Holiday',
                        name: 'Late_Applied'
                    },
                    {
                        render: function(data, type, row) {

                            var emp_mid = row.emp_mid;
                            var vSD = "'" + from_date + "'";
                            var vED = "'" + to_date + "'";

                            var html = '';
                            html += '<div class="row align-items-center">';
                            html += '<button onclick="Calldetails(' + emp_mid + ',' + vSD + ',' + vED +
                                ')" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 30px;">';
                            html += '<i class="fa fa-list-check"></i></button>'

                            html += '</div>';
                            return html;
                        }
                    },
                ]
            });
        };

        function Calldetails(emp_mid, from_date, to_date) {
            window.location.href = route('team-Attendance.getTeamEmpAttendanceList', [emp_mid, from_date, to_date]);
            // window.location.href =route('desiglist');
        }
    </script>
@endsection
