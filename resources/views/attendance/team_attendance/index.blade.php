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
                    <div class="col-md-3">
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

                                        <div class="col-md-12">
                                            <div class="form-label-group in-border mt-3">
                                                <select class="custom-select w-100 form-control select2 employee_list"
                                                    id="employee_id" name="employee_id" form="attendance-search">
                                                    <option value="">Choose...</option>
                                                    @foreach ($emps as $emp)
                                                        <option value="{{ $emp->id }}">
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
                                                                class="total-leaves">00</span></h1>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="card  w3-purple">
                                                    <div class="card-header text-center">
                                                        <h5 class="card-dashboard"><b>Weekend</b></h5>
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
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.select2').select2();
            $('#status').select2();
            $('#employee_id').select2();

            $('#date_form1').val("");
            var employee_id = '';

            sd = moment().format("DD-MMM-YYYY");
            ed = moment().format("DD-MMM-YYYY");
            $('#date_form1').val(sd + ' - ' + ed);
        });

        $('.daterangea-picker-multi-date').daterangepicker({

            autoApply: true,
            showDropdowns: true,
            locale: {
                "format": "DD-MMM-YYYY",
            }
        });

        $('.daterangea-picker-multi-date').on('apply.daterangepicker', function(ev, picker) {
            from_date = picker.startDate.format('YYYY-MM-DD');

            to_date = picker.endDate.format('YYYY-MM-DD');
            sd = from_date;
            ed = to_date;
            const employee_id = $("#employee_id").val();

            attendance_flter(from_date, to_date, employee_id);
        });

        $('.employee_list').on('change', function(e) {
            employee_id = $("#employee_id").val();
            var from_d = moment(sd).format('YYYY-MM-DD');
            var to_d = moment(ed).format('YYYY-MM-DD');

            attendance_flter(from_d, to_d, employee_id);

        });

        function attendance_flter(from_date, to_date, employee_id) {

            //data table
            aTable = $('#EntryTable').DataTable({
                    processing: false,
                    serverSide: false,
                    pageLength: 31,
                    lengthMenu: [10, 20, 31, 50, 100, 200, 500],
                    bDestroy: true,
                    language: {
                        searchPlaceholder: "Search by anything"
                    },
                    rowCallback: function(row, data, index) {

                        if (data.full_name == '') {
                            $(row).remove();
                        }

                    },
                    drawCallback: function() {
                        var api = this.api();

                        let intVal = function(i) {
                                return typeof i === 'string' ?
                                    i.replace(/[\$,]/g, '') * 1 :
                                    typeof i === 'number' ?
                                    i :
                                    0;
                                };
                                total = api
                                    .column(2)
                                    .data()
                                    .reduce((a, b) => a + b, 0);
                                console.log(total);
                            },
                            initComplete: function(settings, json) {

                                emp_sl = $("#employee_id").val();

                                var table = $('#EntryTable').DataTable();

                                if (emp_sl) {
                                    var cPresent = table.rows(function(idx, data, node) {
                                        $('.total-present').html(data.Present);
                                    });
                                    var cAbsent = table.rows(function(idx, data, node) {

                                        $('.total-absent').html(data.Absent);
                                    });

                                    var cLate = table.rows(function(idx, data, node) {

                                        $('.total-late').html(data.Late);

                                    });

                                    var cweekend = table.rows(function(idx, data, node) {

                                        $('.total-late-absent').html(data.Weekend);

                                    });

                                    var cLateApplied = table.rows(function(idx, data, node) {
                                        $('.total-late-applied').html(data.Late_Applied);

                                    });

                                    var cLateApproved = table.rows(function(idx, data, node) {

                                        $('.total-late-approved').html(data.Late_Approved);

                                    });

                                    // var cHoliday = table.rows(function(idx, data, node) {
                                    //     return data.Holiday;
                                    //     $('.total-late-absent').html(data.Holiday);

<<<<<<< HEAD
                                    // });
=======
                        var cLeave = table.rows(function(idx, data, node) {

                            $('.total-leaves').html(data.Leaveses);
                        });
>>>>>>> d2dfd4205a62ba63517d6b7ce07a54ffc78f2feb

                                    var cLeave = table.rows(function(idx, data, node) {
                                        console.log(data);
                                        $('.total-leaves').html(data.Leaveses);
                                    });

<<<<<<< HEAD
                                } else {

                                    var cPresent = table.rows(function(idx, data, node) {
                                        return data.Present;
                                    }).count();

                                    var cAbsent = table.rows(function(idx, data, node) {
                                        return data.Absent;
                                    }).count();

                                    var cLate = table.rows(function(idx, data, node) {
                                        return data.Late;
                                    }).count();

                                    var cweekend = table.rows(function(idx, data, node) {
                                        return data.Weekend;
                                    }).count();

                                    var cLateApplied = table.rows(function(idx, data, node) {
                                        return data.Late_Applied;
                                    }).count();

                                    var cLateApproved = table.rows(function(idx, data, node) {
                                        return data.Late_Approved;
                                    }).count();

                                    var cHoliday = table.rows(function(idx, data, node) {
                                        return data.Holiday;
                                    }).count();
=======
                        var cPresent = table.rows(function(idx, data, node) {
                            return data.Present;
                        }).sum();

                        var cAbsent = table.rows(function(idx, data, node) {
                            return data.Absent;
                        }).sum();

                        var cLate = table.rows(function(idx, data, node) {
                            return data.Late;
                        }).sum();

                        var cweekend = table.rows(function(idx, data, node) {
                            return data.Weekend;
                        }).sum();

                        var cLateApplied = table.rows(function(idx, data, node) {
                            return data.Late_Applied;
                        }).sum();

                        var cLateApproved = table.rows(function(idx, data, node) {
                            return data.Late_Approved;
                        }).sum();

                        var cHoliday = table.rows(function(idx, data, node) {
                            return data.Holiday;
                        }).sum();

                        var cLeave = table.rows(function(idx, data, node) {
                            return data.Leaveses;
                        }).sum();
>>>>>>> d2dfd4205a62ba63517d6b7ce07a54ffc78f2feb

                                    var cLeave = table.rows(function(idx, data, node) {
                                        return data.Leaveses;
                                    }).count();

                                    var total_offday = cweekend + cHoliday;

                                    $('.total-present').html(cPresent);
                                    $('.total-absent').html(cAbsent);
                                    $('.total-late').html(cLate);
                                    $('.total-late-applied').html(cLateApplied);
                                    $('.total-late-approved').html(cLateApproved);
                                    $('.total-late-absent').html(cweekend);
                                    $('.total-leaves').html(cLeave);
                                }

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
                                url: "{{ route('team-Attendance.get-my-team-attendance') }}",
                                data: {
                                    from_date: from_date,
                                    to_date: to_date,
                                    employee_id: employee_id,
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


                                        html += '<a href="/team-employee-attendance-list/' + emp_mid +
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
<<<<<<< HEAD
            }
=======
                },
                ordering: false,
                // paging: false,
                ajax: {
                    url: "{{ route('team-Attendance.get-my-team-attendance') }}",
                    data: {
                        from_date: from_date,
                        to_date: to_date,
                        employee_id: employee_id,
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

                            if(row.Leaveses!=''){

                                return row.Leaveses;
                            }else{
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
                            var html = '';
                            html += '<div class="row align-items-center">';


                            html += '<a href="/team-employee-attendance-list/' + emp_mid +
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
        }
>>>>>>> d2dfd4205a62ba63517d6b7ce07a54ffc78f2feb
    </script>
@endsection
