@extends('../layout/' . $layout)

@section('subhead')
    <title>Team Attendance</title>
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
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Team Attendance</h2>
    </div>

    <div class="box p-5">
        <div class="card mb-2">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5 first">
                        <div class="card">
                            <div class="card-body" style="min-height: 200px;">
                                <form id="attendance-search">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-label-group in-border mt-3">
                                                <input form="attendance-search" value="" type="text"
                                                    id="date_form1" class="form-control daterangea-picker-multi-date"
                                                    placeholder="Date" name="date" autocomplete="off">
                                                <label for="date">Date</label>
                                            </div>
                                        </div>

                                        {{-- <div class="col-md-12">
                                            <div class="form-label-group in-border mt-3">
                                                <select form="form_general" class="custom-select w-100 form-control select2"
                                                    onchange="getCompany(this.value)" id="company_type" name="company_type">
                                                    <option value="Choose...">Choose...</option>

                                                    <option
                                                        @isset($emp){{ $emp->company_type == 'BU' ? 'selected' : '' }}                                                @endisset
                                                        value="BU">BU</option>
                                                    <option
                                                        @isset($emp){{ $emp->company_type == 'SBU' ? 'selected' : '' }}                                                @endisset
                                                        value="SBU">SBU</option>
                                                    <option
                                                        @isset($emp){{ $emp->company_type == 'BO' ? 'selected' : '' }}                                                @endisset
                                                        value="BO">BO</option>
                                                </select>
                                                <label for="company_type">Company Type</label>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-label-group in-border mt-3">
                                                <select form="form_general"
                                                    class="custom-select w-100 form-control select2 com_list"
                                                    id="company_ids" name="company_ids">
                                                    <option selected value="">Choose...</option>
                                                </select>
                                                <label for="company_ids">Company Name</label>
                                            </div>
                                        </div> --}}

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
                    </div>

                    <div class="col-md-7 second">
                        <div class="card">
                            <span class="title-of-represent p-5 pb-0"> <b>Today's Attendance</b></span>
                            <div class="card-body">
                                {{-- <div class="row">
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
                                                                class="total-present counter-value">{{ $today_att_sum[0]->Present }}</span>
                                                        </h1>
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
                                                                class="total-absent counter-value">{{ $today_att_sum[0]->Absent }}</span>
                                                        </h1>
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
                                                                class="total-late counter-value">{{ $today_att_sum[0]->Late }}</span>
                                                        </h1>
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
                                                                class="total-late-applied counter-value">{{ $today_att_sum[0]->Late_Applied }}</span>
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
                                                                class="total-late-approved counter-value">{{ $today_att_sum[0]->Late_Approved }}</span>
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
                                                                class="total-late-reject counter-value">0</span>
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
                                                                class="total-leaves">{{ $today_att_sum[0]->leaves }}</span>
                                                        </h1>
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
                                                                class="total-late-absent counter-value">{{ $today_att_sum[0]->Weekend + $today_att_sum[0]->Holiday }}</span>
                                                        </h1>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div> --}}

                                <div class="row m-1">

                                    <div class="col-md-3 hvr-grow" id="pres">
                                        <div class="counter green">
                                            <span class="counter-value">{{ $today_att_sum[0]->Present ?? '0' }}</span>
                                            <h3>Present</h3>
                                        </div>
                                    </div>

                                    <div class="col-md-3 hvr-grow" id="abse">
                                        <div class="counter red">
                                            <span class="counter-value">{{ $today_att_sum[0]->Absent ?? '0' }}</span>
                                            <h3>Absent</h3>
                                        </div>
                                    </div>


                                    <div class="col-md-3 hvr-grow" id="lates">
                                        <div class="counter purple">
                                            <span class="counter-value">{{ $today_att_sum[0]->Late ?? '0' }}</span>
                                            <h3>Late</h3>
                                        </div>
                                    </div>

                                    <div class="col-md-3 hvr-grow" id="late_app">
                                        <div class="counter pink">
                                            <span class="counter-value">{{ $today_att_sum[0]->Late_Applied ?? '0' }}</span>
                                            <h3>Late Applied</h3>
                                        </div>
                                    </div>

                                </div>

                                <div class="row m-1">
                                    <div class="col-md-3 mt-3 hvr-grow">

                                        <div class="counter blue" id="late_appr">
                                            <span class="counter-value">{{ $today_att_sum[0]->Late_Approved ?? 0 }}</span>
                                            <h3>Late Approved</h3>
                                        </div>

                                    </div>


                                    <div class="col-md-3 mt-3 hvr-grow">

                                        <div class="counter gray">
                                            <span class="counter-value">0</span>
                                            <h3>Late Rejected</h3>
                                        </div>

                                    </div>

                                    <div class="col-md-3 mt-3 hvr-grow" id="leav">

                                        <div class="counter yellow">
                                            <span class="counter-value">{{ $today_att_sum[0]->leaves ?? 0 }}</span>
                                            <h3>Leave</h3>
                                        </div>

                                    </div>

                                    <div class="col-md-3 mt-3 hvr-grow" id="offdays">

                                        <div class="counter ba">
                                            <span
                                                class="counter-value">{{ $today_att_sum[0]->Weekend + $today_att_sum[0]->Holiday ?? 0 }}</span>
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

        <div class="card">
            <div class="card-header text-center">
                <span class="attendance-date"></span>
            </div>
            <div class="card-body">
                <table class="table table-responsive border table-bordered table-striped table-hover" id="EntryTable" width="100%">
                    <thead>
                        <tr class="intro-y-">
                            {{-- <th>SL#</th> --}}
                            <th>Employee Name</th>
                            <th> Present </th>
                            <th>Absent</th>
                            <th>Late</th>
                            <th>Late Applied</th>
                            <th>Late Approved</th>
                            <th>Leave</th>
                            <th>Weekend</th>
                            <th>Holiday</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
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

            var mnt = moment().format('MMM');
            var cuyar = moment().format('YYYY');

            var cMonth = moment().add(-1, 'months').format('MMM');

            var cMonthp = moment().add(1, 'months').format('MMM');
            var lastdate = moment(moment().format('YYYY') + '-' + moment().format('MMM') + '-' + '26',
                'DD-MM-YYYY');


            // if (moment() > lastdate) {
            //     sd = 26 + '-' + mnt + '-' + cuyar;
            //     ed = 25 + '-' + cMonthp + '-' + cuyar;
            //     $('#date_form1').val(sd + ' - ' + ed);
            // } else {
            //     sd = 26 + '-' + cMonth + '-' + cuyar;
            //     ed = 25 + '-' + mnt + '-' + cuyar;


            //     $('#date_form1').val(sd + ' - ' + ed);
            // }

            if (moment() > lastdate) {
                //last 30 days
                sd = moment().subtract(30, 'days').format("DD-MMM-YY");
                ed = moment().format("DD-MMM-YY");
                $('#date_form1').val(sd + ' - ' + ed);
            } else {
                // last 30 days
                sd = moment().subtract(30, 'days').format("DD-MMM-YY");
                ed = moment().format("DD-MMM-YY");

                $('#date_form1').val(sd + ' - ' + ed);
            }

            attendance_flter(sd, ed, employee_id, com_id, deprt_id);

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
                // deprt_id = $("#deprt_id").val();
                sd = from_date;
                ed = to_date;
                attendance_flter(from_date, to_date, employee_id, com_id, deprt_id);

            }
        );

        function getCompany(type) {

            if (type == 'Choose...') {
                $("#company_ids").empty();
                var option = "<option value=''>Choose...</option>";
                $("#company_ids").append(option).trigger('change');
            }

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

                    var len = 0;
                    if (res.data != null) {
                        len = res.data.length;

                        $("#company_ids").empty();
                    }

                    if (len > 0) {
                        for (var i = 0; i < len; i++) {
                            var id = res.data[i].id;
                            var name = res.data[i].name;
                            var cod = res.data[i].cod;

                            var option = "<option value='" + id + "' data-value='" + cod + "'>" + name +
                                " | " +
                                cod.replace('-', '') + "</option>";

                            $("#company_ids").append(option).trigger('change');
                        }
                    }

                }
            });
        }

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
                responsive: true,
                columnDefs: [{
                    "defaultContent": "-",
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
                columns: [
                    // {
                    //     data: 'DT_RowIndex',
                    //     name: 'DT_RowIndex'
                    // },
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

                        render: function(data, type, row) {

                            return row.Present;

                        }
                    },
                    {

                        render: function(data, type, row) {
                            return row.Absent;


                        }
                    },
                    {
                        render: function(data, type, row) {
                            return row.Late;

                        }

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
                        render: function(data, type, row) {

                            if (row.Leaveses != '') {

                                return row.Leaveses;
                            } else {
                                return '-';
                            }

                        }
                    },
                    {
                        render: function(data, type, row) {
                            return row.Weekend;

                        }
                    },
                    {
                        render: function(data, type, row) {
                            return row.Holiday;

                        }
                    },
                    {
                        render: function(data, type, row) {

                            var emp_mid = row.emp_mid;
                            // console.log(emp_mid);
                            var html = '';
                            html += '<div class="row align-items-center">';



                            html += '<a href="/team-employee-attendance-list/' + emp_mid + '/' + from_date +
                                '/' + to_date +
                                '" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 30px;">';
                            html += '<i class="fa fa-list-check"></i></a>'

                            // html +=
                            //     '<button data-toggle="tooltip" title="Late Apply" type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="employee_attendance_list(' +
                            //     idd + ',' + emp_mid + ');">';
                            // html += '<i class="fa fa-list-check"></i></button>';

                            html += '</div>';
                            return html;
                        }
                    },
                ]
            });
        };
    </script>
@endsection
