@extends('../layout/' . $layout)

@section('subhead')
    <title>Leave Approval</title>
    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        .select2-container--default .select2-selection--single {
            background-color: #fff;
            border: 1px solid #aaa;
            border-radius: 4px;
            height: 37px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 34px;
            position: absolute;
            top: 1px;
            right: 1px;
            width: 20px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #444;
            line-height: 36px;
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
            background: #3f51b5;
            border-radius: 50%;
            width: 100px;
            height: 100px;
            border: 5px solid #a2aad2;
            margin-left: 20px;
            margin-bottom: 10px;
            margin-top: 8px;
            /* box-shadow: 1px 3px 20px 3px #00f6ff; */
        }

        .item {
            margin-left: 27px;
            padding-top: 27px;
        }

        .timeline-item {
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        @media only screen and (max-width: 600px) {
            .card-element-item {
                margin: 0px 79px auto;
                float: none;
            }
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Leave Approval</h2>

    </div>


    <div class="box p-5">
        <div class="card mb-2">
            <div class="card-body">
                <div class="row">
                    <form id="leave-search">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2 " id="employee_id"
                                        name="employee_id" form="leave-search">
                                        <option value="">ALL</option>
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
                                        name="leave_status" form="leave-search">
                                        <option value="">ALL</option>
                                        <option selected value="1">Applied</option>
                                        <option value="2">Request For Revised</option>
                                        <option value="3">Recommended</option>
                                        <option value="4">Approved</option>
                                        <option value="5">Rejected</option>
                                        <option value="6">Cancel</option>
                                        <option value="7">Acknowledgment</option>
                                        <option value="8">Revised</option>

                                    </select>
                                    <label for="status">Status</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-striped" id="EntryTable" width="100%">
                <thead>
                    <tr class="intro-y">
                        <th>SL#</th>
                        <th>Applicant Name</th>
                        <th width="100">Leave Type</th>
                        <th>From</th>
                        <th>To</th>
                        {{-- <th>Reason</th> --}}
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>


    <div id="leave_application_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="myform">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header w3-indigo">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">Leave Application Approval</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body">
                        <div class="row" id="spinShowHide" style="display: none">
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

                            <div class="col-md-3 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row card-element-item">
                                            <div class="col-md-12">
                                                <img style="border: 3px solid #3f51b5; padding:1px;"
                                                    class="w3-round text-center" id="image_link" height="150"
                                                    width="150" src="https://placehold.jp/130x130.png" alt="">
                                                <div class="d-flex float-left">
                                                    <div class="text-center mt-2">
                                                        <b style="font-size: 15px;" id="full_name"></b> <br>
                                                        {{-- <span id="eid"></span> <br> --}}
                                                        <span id="emp_desig"></span> <br>
                                                        <span id="emp_dept"></span> <br>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-3">

                                                <span style="margin-top: 15px; margin-left:15px;"
                                                    class="py-1 px-2 rounded-pill fs-xs bg-theme-16 text-white cursor-pointer fw-medium">
                                                    No. Of Days Applied
                                                </span>
                                                <div class="circle">
                                                    <div class="item">
                                                        <h4 style="font-size: 30px; color:#fff;">
                                                            <span id="total-number-of-days">00</span>
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="half-date" style="margin-left: 40px;">
                                                    <span
                                                        class="py-1 px-2 rounded-pill fs-xs bg-theme-20 text-white cursor-pointer fw-medium show-data">

                                                    </span>
                                                </div>
                                                <table width="100%" class="table table-bordered " id="">
                                                    {{-- <thead>
                                                        <th class="text-center" width="20%">Leave</th>
                                                        <th class="text-center" width="20%">Balance</th>

                                                    </thead> --}}
                                                    <thead>

                                                        <tr class="leave_data_all"></tr>
                                                    </thead>

                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="card">
                                    <div class="card-body" style="min-height: 483px;">
                                        <div class="row">
                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <input type="text" form="myform"
                                                            class="form-control flex-1 text-center mt-1" id="leave_name"
                                                            placeholder="From date" value="{{ old('leave_name') }}"
                                                            readonly>
                                                        <label for="leave_name">Application Type</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <input type="text" class="form-control flex-1 text-center mt-1"
                                                            id="created_at" placeholder="From date"
                                                            value="{{ old('created_at') }}" readonly>
                                                        <label for="created_at">Application Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" name="id" id="leave_id" form="myform">

                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <input type="text" class="form-control flex-1 text-center mt-1"
                                                            name="from_date" id="from_date" placeholder="From date"
                                                            value="{{ old('from_date') }}" readonly>
                                                        <label for="from_date"><span
                                                                class="single-date"></span>Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="multi-date">

                                                <div class="col-md-12 col-sm-12 col-lg-12">
                                                    <div class="form-group mt-2">
                                                        <div class="form-label-group in-border">
                                                            <input type="text"
                                                                class="form-control flex-1 text-center mt-1"
                                                                name="to_date" id="to_date" placeholder="From date"
                                                                readonly value="{{ old('to_date') }}"
                                                                onblur="todaysDates(this.value,$('.type_value').val(),$('#leave_type').val())">
                                                            <label for="to_date">To Date</label>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea class="form-control" id="reason" cols="3" readonly rows="2"></textarea>
                                                        <label for="Reason">Reason</label>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea class="form-control" id="address" cols="3" readonly rows="2"></textarea>
                                                        <label for="Address">Address</label>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea class="form-control" id="remark" cols="3" readonly rows="4"></textarea>
                                                        <label for="Remark">Remark</label>

                                                    </div>
                                                </div>
                                            </div>


                                            <div class="col-md-6 col-sm-6 col-lg-6 mt-5">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control select2" name="status"
                                                            form="myform" id="status">
                                                            <option value="">Select One</option>

                                                            {!! leave_status(0, 0, 2, 6) !!}

                                                        </select>
                                                        <label for="status">Status</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mt-5">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea class="form-control " name="note" form="myform" id="note" cols="3" rows="1"></textarea>
                                                        <label for="Note">Note</label>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12 col-lg-12 approver">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control select2 custom-select w-100 "
                                                            name="approver" form="myform" id="approver">
                                                            <option value="">Select One</option>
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

                        <button type="button" data-bs-dismiss="modal" onclick="closeModal()"
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>


                        <button type="button" onclick="FromsCheck();" form="myform"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Save</button>
                    </div>
                    <!-- END: Modal Footer -->
                </form>
            </div>
        </div>
    </div>

    <div id="application_leave_log_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false"
        tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="myform2">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header w3-indigo">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">Response Log</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body">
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

                                                    <span class="recent-availd-vaccation">
                                                        <i class="fa fa-lightbulb mt-10" style="color: red;"></i> Recently
                                                        availd <b><span class="last_leave_total_days"></span></b> days
                                                        <b><span class="last_leave_name"></span></b> on <b><span
                                                                class="last_leave_from_date"></span></b> to <b><span
                                                                class="last_leave_to_date"></b>
                                                    </span>
                                                    <br>
                                                    <i class="fa fa-lightbulb mt-10" style="color: #07b658;"></i>

                                                    <span class="new_application_leave_type"></span> Balance: <b><span
                                                            class="leave_available_balance"></span> Days
                                                    </b>
                                                </div>

                                            </div>

                                            <div class="col-md-8">
                                                <div class="d-flex flex-column">
                                                    <div class="timeline-item">
                                                        <span class="new_application_leave_type"></span> <i
                                                            class="fa fa-diamond"></i>
                                                        <span class="new_appication_total_days"></span> Day(s)
                                                        <p>
                                                            <span
                                                                class="mb-1 py-1 px-2 rounded-pill fs-xs bg-info text-white cursor-pointer fw-medium">Applied</span>
                                                            <br><span class="new_appication_created_date"></span>
                                                        </p>
                                                    </div>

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
                    <div class="modal-footer text-end mt-10">

                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i>
                            Close </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $('.from_date').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            locale: {
                format: 'DD-MMM-Y'
            }

        });

        $(window).load(function() {
            // executes when complete page is fully loaded, including all frames, objects and images
            $("#from_date_multi").val('');
            $("#to_date_multi").val('');
            $('.approver').hide();

        });

        $('input[type="checkbox"]').on('change', function() {
            $('input[type="checkbox"]').not(this).prop('checked', false);
        });

        $("#status").change(function() {
            const status_value = $(this).val();
            if (status_value == 3) {
                $('.approver').show();
            } else {
                $('#approver').attr('value', '');
                $('.approver').hide();
            }
        });
    </script>

    <script type="text/javascript">
        var firstValue = $("#myform").serialize();
        var ListRowID = "";

        //Check Required Field if pass then call Save Function
        function FromsCheck() {

            const value_type = $("#status").val();
            if (value_type != 3) {
                var status = document.getElementById('status').value;
                var note = document.getElementById('note').value;
                if (status == '') {
                    message('Status Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                    document.getElementById("status").focus();
                    return false;
                }
                if (note == '') {
                    message('Note is Empty!', '#FF0000', 'white', 'error', 'Error');
                    document.getElementById("status").focus();
                    return false;
                }
            }

            save();
            return true;

        }

        function closeModal() {

            $('#leave_type option:first').prop('selected', true).trigger(
                "change"); // reset dropdown value

            $('#status option:first').prop('selected', true).trigger(
                "change"); // reset dropdown value
        }

        function save() {

            var allInputs = $("#myform").serialize();
            var formData = new FormData(myform);

            var leave_id=$('#leave_id').val();
           var state = $('#status').find(":selected").text();

            $('.cur-'+leave_id).html(state);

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
                    url: "{{ route('store.leavesApplicationApproval') }}", // Route
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },

                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,

                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                            $('#leave_type option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            $('#status option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            $('#leave_application_modal').modal('hide');

                            document.getElementById('myform').reset();

                            // $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                            //     // $.switcher();
                            // });
                        }
                    }

                });
            }

        }

        // $(document).ready(function() {
        // });

        $(document).ready(function() {
            $('.select2').select2();

            $("#approver").select2({
                dropdownParent: $("#leave_application_modal")
            });

            $("#status").select2({
                dropdownParent: $("#leave_application_modal")
            });

        });

        function leaveType(id) {
            if (id == 1) { // 1= ANNUAL LEAVE
                $(".show-responsible-person").show();
            } else {
                $(".show-responsible-person").hide();
                $("#responsible").val('');
            }
        }

        setInterval(function() {

            // $('#EntryTable').DataTable().ajax.reload();

        }, 10000);

        //DataTable
        var aTable = $('#EntryTable').DataTable({
            responsive: true,
            processing: false,
            serverSide: false,
            order: false,
            stateSave: true,

            ajax: "{{ route('get-leave-approval-data') }}",
            initComplete: function() {
                // aTable.search('Applied').draw();
            },
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }],
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'full_name',
                    // name: 'full_name',
                    render: function(data, type, row) {

                        var html = '';
                        html += row.full_name;
                        html += '<br>';

                        html += '<span class="w3-text-blue">';
                        html += row.emp_designation + '</span>';
                        return html;

                    }
                },

                {
                    data: 'leave_name',

                    render: function(data, type, row) {
                        if (row.type == 3) {
                            var html = '';
                            html += row.leave_name;
                            html += '<br>';

                            html += '<span class="py-1 px-2 rounded-pill fs-xs bg-theme-16 text-white">';
                            html += row.quarter_declaration + '</span>';
                            return html;
                        } else {
                            var html = '';
                            html += row.leave_name;
                            html +=
                                '<br> <span class="py-1 px-2 rounded-pill fs-xs bg-theme-20 text-white">';
                            html += row.days_count;
                            html += ' Day(s) </span>';

                            return html;
                        }
                    }

                },
                {
                    data: 'from_date',
                    name: 'from_date',

                },
                {
                    data: 'to_date',
                    name: 'to_date',

                },
                {
                    data: 'status',
                    render: function(data, type,row) {
                        var ids=row.id;
                        if (data == 1) {
                            var html = '';
                            html +=
                                '<span class="py-1 cur-'+ids+' px-2 rounded-pill fs-xs w3-deep-orange text-white cursor-pointer fw-medium">';
                            html += ' Applied </span>';
                            html += '<br> <br>';
                            html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                            return html;

                        } else if (data == 2) {
                            var html = '';
                            html +=
                                '<span class="py-1 cur-'+ids+' px-2 rounded-pill fs-xs bg-theme-13 text-white cursor-pointer fw-medium">';
                            html += 'Request For Revised </span>';
                            html += '<br> <br>';
                            html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                            return html;
                        } else if (data == 3) {

                            var html = '';
                            html +=
                                '<span class="py-1 cur-'+ids+' px-2 rounded-pill fs-xs bg-info text-white cursor-pointer fw-medium">';
                            html += ' Recommended </span>';
                            html += '<br> <br>';
                            html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                            return html;
                        } else if (data == 4) {

                            var html = '';
                            html +=
                                '<span class="py-1 cur-'+ids+' px-2 rounded-pill fs-xs bg-success text-white cursor-pointer fw-medium">';
                            html += ' Approved </span>';
                            html += '<br> <br>';
                            html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                            return html;
                        } else if (data == 5) {

                            var html = '';
                            html +=
                                '<span class="py-1 cur-'+ids+' px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium">';
                            html += ' Rejected </span>';
                            html += '<br> <br>';
                            html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");

                            return html;

                        } else if (data == 6) {

                            var html = '';
                            html +=
                                '<span class="py-1 cur-'+ids+' px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium">';
                            html += 'Cancel </span>';
                            html += '<br> <br>';
                            html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                            return html;

                        } else if (data == 7) {

                            var html = '';
                            html +=
                                '<span class="py-1 cur-'+ids+' px-2 rounded-pill fs-xs bg-info text-white cursor-pointer fw-medium">';
                            html += 'Acknowledgment </span>';
                            html += '<br> <br>';
                            html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                            return html;

                        } else if (data == 8) {

                            var html = '';
                            html +=
                                '<span class="py-1 cur-'+ids+' px-2 rounded-pill fs-xs w3-purple text-white cursor-pointer fw-medium">';
                            html += 'Revised </span>';
                            html += '<br> <br>';
                            html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                            return html;

                        }

                        return data;
                    }
                },
                // {
                //     data: 'approver_name',
                //     name: 'approver_name',
                // },

                {

                    render: function(data, type, row) {
                        var idd = "'" + row.id + "'";
                        var from_date = "'" + row.from_date + "'";
                        var leave_type = "'" + row.type + "'";
                        var days_count = "'" + row.days_count + "'";
                        var to_date = "'" + row.to_date + "'";
                        var quarter_declaration = "'" + row.quarter_declaration + "'";
                        var reason = "'" + row.reason + "'";
                        var address = "'" + row.leave_address + "'";
                        var remark = "'" + row.remarks + "'";
                        var full_name = "'" + row.full_name + "'";
                        var emp_desig = "'" + row.emp_desig + "'";
                        var emp_dept = "'" + row.emp_dept + "'";
                        var eid = "'" + row.eid + "'";
                        var leave_name = "'" + row.leave_name + "'";
                        var application_date = "'" + row.created_at + "'";
                        var img_link = "'" + row.img_link + "'";
                        var last_leave_name = "'" + row.last_leave_name + "'";
                        var last_leave_total_days = "'" + row.last_leave_total_days + "'";
                        var last_leave_from_date = "'" + row.last_leave_from_date + "'";
                        var last_leave_to_date = "'" + row.last_leave_to_date + "'";
                        var app_created_at = "'" + row.created_at + "'";
                        var leave_available_balance = "'" + row.leave_available_balance + "'";
                        var gnd = "'" + row.gnd + "'";
                        var employe_id = "'" + row.employe_id + "'";
                        // alert(eid);

                        var html = '';
                        html += '<div class="row align-items-center">';
                        if ((row.status != 4) && (row.role_id != 1)) {

                            if (row.status != 5) {
                                if (row.status != 6) {
                                    if (row.approver == row.current_user_id) {

                                        html +=
                                            '<button type="button" class=" btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="application_details_model(' +
                                            idd + ',' + from_date + ',' + leave_type + ',' + days_count +
                                            ',' +
                                            to_date +
                                            ',' + quarter_declaration + ',' + reason + ',' + address + ',' +
                                            remark +
                                            ',' +
                                            full_name + ',' + emp_desig + ',' + emp_dept + ',' + eid + ',' +
                                            leave_name +
                                            ',' + application_date + ',' + img_link + ',' + gnd + ',' +
                                            employe_id + ');">';


                                        html += '<i class="fa fa-list-check" ></i> </button>';
                                    }
                                }
                            }
                        }
                        html +=
                                            '<button type="button" class=" btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="application_details_model(' +
                                            idd + ',' + from_date + ',' + leave_type + ',' + days_count +
                                            ',' +
                                            to_date +
                                            ',' + quarter_declaration + ',' + reason + ',' + address + ',' +
                                            remark +
                                            ',' +
                                            full_name + ',' + emp_desig + ',' + emp_dept + ',' + eid + ',' +
                                            leave_name +
                                            ',' + application_date + ',' + img_link + ',' + gnd + ',' +
                                            employe_id + ');">';


                                        html += '<i class="fa fa-list-check" ></i> </button>';
                        if (row.role_id == 1) {
                            html +=
                                '<button type="button" class=" btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="application_details_model(' +
                                idd + ',' + from_date + ',' + leave_type + ',' + days_count + ',' +
                                to_date +
                                ',' + quarter_declaration + ',' + reason + ',' + address + ',' + remark +
                                ',' +
                                full_name + ',' + emp_desig + ',' + emp_dept + ',' + eid + ',' +
                                leave_name +
                                ',' + application_date + ',' + img_link + ',' + gnd + ',' + employe_id +
                                ');">';


                            html += '<i class="fa fa-list-check" ></i> </button>';
                        }

                        html +=
                            '<button type="button" class="btn btn-sm btn-info w3-text-white hvr-grow m-1" style="width: 30px" onclick="application_leave_log_model(' +
                            idd + ',' + days_count + ',' +
                            full_name + ',' + emp_desig + ',' + emp_dept + ',' + eid + ',' + leave_name +
                            ',' + application_date + ',' + last_leave_name + ',' + last_leave_total_days +
                            ',' + last_leave_from_date + ',' + last_leave_to_date + ',' + app_created_at +
                            ',' + leave_available_balance +
                            ');">';


                        html += '<i class="fa fa-map"></i> </button>';

                        // html +=
                        //     '<a href="/pimindexNew/' + row.emp_mid +
                        //     '" class="btn btn-sm btn-warning w3-text-white hvr-grow m-1" style="width: 30px">';


                        // html += '<i class="fa fa-user"></i> </a>';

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
                aTable.columns(6).search('').draw();
            } else {
                aTable.columns(6).search(text).draw();
            }

        });
        // $('#status').on('change', function() {

        //     var text = this.options[this.selectedIndex].text;
        //     console.log(text);

        // });

        function application_details_model(idd, from_date, leave_type, days_count, to_date, quarter_declaration, reason,
            address, remark, full_name, emp_desig, emp_dept, eid, leave_name, application_date, img_link, gnd, employe_id) {
            $('#leave_application_modal').modal('show');

            var formData = new FormData();

            formData.append('id', employe_id);
            $.ajax({
                // beforeSend: function() {
                //     $('#spin_plane').removeClass('d-none');
                // },
                // error: function(res) {
                //     $('#spin_plane').addClass('d-none');
                // },
                // complete: function() {
                //     $('#spin_plane').addClass('d-none');
                // },
                type: 'POST',

                url: "{{ route('getAvailableLeaveBalanceList') }}", // Route
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                contentType: false,
                processData: false,
                data: formData,
                success: function(res) {
                    $('.leave_data_all').empty();
                    var obj = jQuery.parseJSON(res);
                    $.each(obj, function(key, value) {

                        var balance = Math.round(value.balance).toLocaleString();
                        if (key%2==0) {
                            var cl = 'border-bottom';
                        }else{
                            var cl='border-bottom'
                        }
                        html = '<tr><td class="text-left ' + cl + '" width="20%"><b>' + value.leave_name + '</b></td> <td class="text-left ' + cl + '"  width="20%"> <b>' + balance + '</b> </td>  </tr>';

                        $('.leave_data_all').append(html)
                    });
                }
            });

            if ((days_count <= 9) && (days_count != 0.50)) {
                $("#total-number-of-days").text('0' + days_count);
            } else if (days_count == 0.50) {
                $("#total-number-of-days").text(days_count);

            } else {
                $("#total-number-of-days").text(days_count);
            }
            if (leave_type == 1) {
                $(".multi-date").hide();
                $(".single-date").html('');

                $(".half-date").hide();

            } else if (leave_type == 2) {
                $(".single-date").html('From ');
                $(".multi-date").show();
                $(".half-date").hide();

            } else if (leave_type == 3) {
                $(".multi-date").hide();
                $(".single-date").html('');
                $(".half-date").show();
                $(".show-data").html(quarter_declaration);
            }



            var imageLink = 'public/' + img_link;


            $("#full_name").html(full_name);
            $("#emp_desig").html(emp_desig);
            $("#emp_dept").html(emp_dept);
            $("#eid").html(eid);
            $("#leave_name").val(leave_name);
            $("#image_link").attr('src', imageLink);

            document.getElementById("from_date").value = from_date;
            document.getElementById("created_at").value = application_date;
            document.getElementById("to_date").value = to_date;
            document.getElementById("reason").value = reason;
            document.getElementById("address").value = address;
            // alert(remark);
            if (remark != 'null') {

                document.getElementById("remark").value = remark;
            } else {
                document.getElementById("remark").value = '';

            }
            document.getElementById("leave_id").value = idd;

            firstValue = $("#myform").serialize();
        }

        $(function() {
            $("#application_leave_log_modal").on("hidden.bs.modal", function(e) {
                $("#timeline-item").html("");
            });
        });

        function application_leave_log_model(idd, days_count, full_name, emp_desig, emp_dept, eid, leave_name,
            application_date,
            last_leave_name, last_leave_total_days, last_leave_from_date, last_leave_to_date, app_created_at,
            leave_available_balance) {

            $('#application_leave_log_modal').modal('show');

            $(".full_name").html(full_name);
            $(".emp_desig").html(emp_desig);
            $(".emp_dept").html(emp_dept);
            $(".eid").html(eid);
            $(".leave_name").val(leave_name);
            $(".created_at").html(application_date);
            $(".new_application_leave_type").html(leave_name);
            $(".new_appication_total_days").html(days_count);
            $(".new_appication_created_date").html(app_created_at);
            $(".leave_available_balance").html(leave_available_balance);
            //done

            if (last_leave_name == 'null') {

                $('.recent-availd-vaccation').hide();
                $(".last_leave_name").html('');
                $(".last_leave_total_days").html('');
                $(".last_leave_from_date").html('');
                $(".last_leave_to_date").html('');
            } else {
                const last_date_of_leave_from = moment(last_leave_from_date).format("DD-MMM-YYYY");
                const last_date_of_leave_to = moment(last_leave_to_date).format("DD-MMM-YYYY");
                $('.recent-availd-vaccation').show();
                $(".last_leave_name").html(last_leave_name);
                $(".last_leave_total_days").html(last_leave_total_days);
                $(".last_leave_from_date").html(last_date_of_leave_from);
                $(".last_leave_to_date").html(last_date_of_leave_to);
            }



            var url = window.location.origin + `/get-data-from-leave-approval/${idd}/leave`;

            $.getJSON(url, function(data) {
                data.forEach(element => {
                    var elements = "";

                    if (element.status == 1) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs bg-theme-12 text-white cursor-pointer fw-medium'>";
                        elements += "Applied";
                    }
                    if (element.status == 2) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs w3-purple text-white cursor-pointer fw-medium'>";
                        elements += "Request For Revised";
                    }
                    if (element.status == 3) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs bg-theme-12 text-white cursor-pointer fw-medium'>";
                        elements += "Recommended";
                    }
                    if (element.status == 4) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs bg-success text-white cursor-pointer fw-medium'>";
                        elements += "Approved";
                    }
                    if (element.status == 5) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium'>";
                        elements += "Rejected";
                    }
                    if (element.status == 6) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium'>";
                        elements += "Cancel";
                    }
                    if (element.status == 7) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs w3-teal text-white cursor-pointer fw-medium'>";
                        elements += "Acknowledged";
                    }
                    if (element.status == 8) {
                        var elements =
                            "<span class='mb-1 py-1 px-2 rounded-pill fs-xs w3-teal text-white cursor-pointer fw-medium'>";
                        elements += "Revised";
                    }
                    elements += "</span>";
                    var action_date = moment(element.created_at).format("DD-MMM-YYYY h:mm:ss")
                    $('#timeline-item').append(`
                    <div class="timeline-item">

                        ${elements}

                        <h3 class="mt-1">By ${element.full_name}</h3>

                        <p class="mt-1">
                            ${action_date}
                        </p>
                        <p class="mt-1"><b>Note:</b> ${element.note}</p>

                    </div>`);
                });
            });

        }
    </script>
@endsection
