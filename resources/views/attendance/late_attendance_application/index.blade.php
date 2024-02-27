@extends('../layout/' . $layout)

@section('subhead')
    <title>Late Application List</title>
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
        <h2 class="fs-lg fw-medium me-auto mb-3 mr-5">Late Approval List</h2>
    </div>



    <div class="box p-5">
        <div class="card mb-2">
            <div class="card-body">
                <div class="row">
                    <form id="late-search">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2 " id="employee_id"
                                        name="employee_id" form="late-search">
                                        <option value="ALL">ALL</option>
                                        @foreach ($my_empes as $emp)
                                            <option value="{{ $emp->id }}">
                                                {{ Str::ucfirst($emp->full_name) }}</option>
                                        @endforeach
                                    </select>
                                    <label for="status">Employee</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2 " id="leave_status"
                                        name="leave_status" form="late-search">
                                        <option value="ALL">ALL</option>
                                        <option selected value="Late Applied">Late Applied</option>
                                        <option value="Late Approved">Late Approved</option>
                                        <option value="Reject">Reject</option>

                                    </select>
                                    <label for="status">Status</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y-">
                    <th>SL#</th>
                    <th>Applicant Name</th>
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

    <form id="my_late_approve_form">
        @csrf
        <div id="late_apply_approval_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false"
            tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header w3-indigo">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">Late Application Approved</h2>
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
                                            class="intime py-1 px-2 rounded-pill fs-xs w3-red text-white cursor-pointer fw-medium"></span>
                                        <br> <br>
                                        <b style="color: #b60707;">Late Time:</b> <span style="font-size: 14px;"
                                            class="late_time"></span>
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
                                                        <textarea type="text" form="my_late_approve_form" class="form-control" id="reasons" placeholder="Reason"
                                                            readonly cols="1" rows="1"></textarea>
                                                        <label for="reason">Reason</label>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="my_late_approve_form" class="form-control" name="approval_note" id="approval_note"
                                                            placeholder="Reason" cols="1" rows="1"></textarea>
                                                        <label for="reason">Approval Note</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">

                                                        <select class="form-control" name="status"
                                                            form="my_late_approve_form" id="status">
                                                            <option value="Late Approved">Late Approved</option>
                                                            <option value="Reject">Reject</option>
                                                        </select>
                                                        <label for="line_manager">Status</label>

                                                    </div>

                                                </div>
                                            </div>

                                            <input type="hidden" form="my_late_approve_form" name="attendance_id"
                                                value="" id="app_id_2">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">

                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>

                        <button type="button" onclick="LateApproveFromCheck();" form="my_late_approve_form"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Save</button>
                    </div>
                    <!-- END: Modal Footer -->
                </div>
            </div>
        </div>
    </form>


    <!--end log modal-->
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.select2').select2();

        });
        var firstValue = $("#my_late_approve_form").serialize();
        //data table
        var aTable = $('#EntryTable').DataTable({
            processing: false,
            responsive: true,
            serverSide: false,
            pageLength: 30,
            ordering: false,
            language: {
                search: '',
                searchPlaceholder: "Search by anything"
            },
            initComplete: function(settings, json) {
                aTable.columns(7).search('Late Applied').draw();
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
                    targets: 7
                }
            ],
            ajax: "{{ route('attendance.get-late-application-list') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'full_name',
                    name: 'full_name',

                    render: function(data, type, row) {
                        var html = "";
                        html += row.full_name;
                        html += '<br>';
                        html += '<span class="w3-text-blue">';
                        html += row.emp_desig + '</span>';

                        return html;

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
                    // data: 'intime',
                    // name: 'intime'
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
                            // return moment(row.outtime, "HH:mm:ss").format("LT");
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
                            return moment(row.working_hour, "HH:mm:ss").format("HH.mm") + 'h';
                        } else {
                            return "00:00";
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
                        const late_time_cal = "'" + row.late_time_cal + "'";
                        var html = '';
                        html += '<div class="row align-items-center">';
                        if (row.status == 'Late') {

                            html +=
                                '<button data-toggle="tooltip" title="Late Apply" type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="late_apply_modal(' +
                                idd + ',' + late_date + ',' + intimer + ');">';
                            html += '<i class="fa fa-list-check" ></i></button>';
                        } else if (row.status == 'Late Applied') {


                            html +=
                                '<button data-toggle="tooltip" title="Late Application Approve" type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="late_apply_approval_modal(' +
                                idd + ',' + late_date + ',' + intimer + ',' + late_reason + ',' +
                                late_time_cal + ');">';
                            html += '<i class="fa fa-list-check" ></i></button>';
                        } else if (row.status == 'Reject') {
                            html +=
                                '<button data-toggle="tooltip" title="Late Application Approve" type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="late_apply_approval_modal(' +
                                idd + ',' + late_date + ',' + intimer + ',' + late_reason + ',' +
                                late_time_cal + ');">';
                            html += '<i class="fa fa-list-check" ></i></button>';
                            html +=
                                '<button type="button" data-toggle="tooltip" title="Late Apply Log" class="btn btn-sm btn-info hvr-grow m-1" style="width: 30px" onclick="late_apply_log(' +
                                idd + ',' + full_name + ',' + emp_desig + ',' + emp_dept + ',' +
                                late_reason + ',' + intimer + ');">';
                            html += '<i class="fa fa-map text-white"></i></button>';
                        } else if (row.status == 'Late Approved') {
                            html +=
                                '<button data-toggle="tooltip" title="Late Application Approve" type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="late_apply_approval_modal(' +
                                idd + ',' + late_date + ',' + intimer + ',' + late_reason + ',' +
                                late_time_cal + ');">';
                            html += '<i class="fa fa-list-check" ></i></button>';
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

        $('#employee_id').on('change', function() {

            var text = this.options[this.selectedIndex].text;
            if (text == 'ALL') {
                aTable.columns(1).search('').draw();
            } else {
                aTable.columns(1).search(text).draw();
            }

        });


        $('#leave_status').on('change', function() {

            var text = this.options[this.selectedIndex].text;
            if (text == 'ALL') {
                aTable.columns(7).search('').draw();
            } else {
                aTable.columns(7).search(text).draw();
            }

        });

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

            var url = window.location.origin = route('list.lateApplicationBylateId', [id]);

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


        //late application
        function late_apply_modal(id, late_date, in_time) {
            $('#late_application_modal').modal('show');
            const date_time = moment(late_date).format("DD-MMM-YYYY");
            const late_day = moment(late_date).format("ddd");
            const intime = moment(in_time, "h:mm:ss A").format("HH:mm");
            $('.late_date').html(date_time);
            $('.late_day').html(late_day);
            $('.intime').html(intime);
            $('#app_id').val(id);

        }

        function late_apply_approval_modal(id, late_date, in_time, reason, late_time_cal) {
            $('#late_apply_approval_modal').modal('show');
            const date_time = moment(late_date).format("DD-MMM-YYYY");
            const late_day = moment(late_date).format("ddd");
            const intime = moment(in_time, "h:mm:ss A").format("HH:mm");
            $('.late_date').html(date_time);
            $('.late_day').html(late_day);
            $('.late_time').html(late_time_cal);
            $('.intime').html(intime);
            $('#app_id_2').val(id);
            $('#reasons').val(reason);
        }



        function LateApproveFromCheck() {

            const approval_note = $("#approval_note").val();

            if (approval_note == '') {
                message('Note Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("approval_note").focus();
                return false;
            }
            lateApplicationApproveSave();
            return true;
        }

        function lateApplicationApproveSave() {
            var allInputs = $("#my_late_approve_form").serialize();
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
                    url: "{{ route('store.lateAttendanceApprovedApplication') }}", // Route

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
                            // $("#approval_note").val();

                            $('#late_apply_approval_modal').modal('hide');

                            document.getElementById('my_late_approve_form').reset();

                            $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                                // $.switcher();
                            });
                        }
                    }

                });
            }
        }
    </script>
@endsection
