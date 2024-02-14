@extends('../layout/' . $layout)

@section('subhead')
    <title>In Lieu Leaves</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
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
        <h2 class="fs-lg fw-medium me-auto">In Lieu Leaves</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> Apply</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="leave_application_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto"><span class="l_type">In Lieu Application</span></h2>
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

                            <div class="col-md-8 offset-2">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control daterange" name="leave_date"
                                                            id="from_date_multi">
                                                        <label for="from_date_multi">Requested Day Off</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control daterange" name="for_date"
                                                            id="to_date_multi">
                                                        <label for="to_date_multi">In Lieu of Date</label>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- ./ end version 1 --}}

                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="myform" form="myform" class="form-control" name="reason" id="reason"
                                                            placeholder="Reason" cols="1" rows="1"></textarea>
                                                        <label for="reason">Reason</label>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="myform" class="form-control" name="leave_address" id="leave_address"
                                                            placeholder="Leave Address" cols="1" rows="1"></textarea>
                                                        <label for="leave_address">Leave Address</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6 " id="space-increase-for-remarks">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="myform" class="form-control" name="remarks" id="remarks" placeholder="Remarks"
                                                            cols="1" rows="1"></textarea>
                                                        <label for="remarks">Remarks</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <input type="hidden" class="type_value" form="myform" name="type"
                                                id="type" value="1">
                                            <input type="hidden" class="leave_id" form="myform" name="leave_id"
                                                id="leave_id" value="0">
                                            <div class="approver-field">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control approver select2" name="approver"
                                                            form="myform" id="approver">
                                                            <option value="" selected>Select One</option>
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

                        <button type="button" onclick="modalClose()" data-bs-dismiss="modal" onclick=""
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>


                        <button type="button" onclick="FromsCheck();" form="myform"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Save</button>
                    </div>
                    <!-- END: Modal Footer -->
                </div>
            </div>
        </div>
    </form>
    <!-- END: New Order Modal hvr-grow-->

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
                                                        <i class="fa fa-lightbulb mt-10" style="color: red;"></i> Working Day Was  <br><b><span class="last_leave_total_days"></span> (<span class="dayname"></span>)</b>
                                                    </span>
                                                    <br>
                                                    <i class="fa fa-lightbulb mt-10" style="color: #07b658;"></i>

                                                    <span class="new_application_leave_type"></span> Requested Leave For: <b><span
                                                            class="leave_available_balance"></span>
                                                    </b>
                                                </div>

                                            </div>

                                            <div class="col-md-8">
                                                <div class="d-flex flex-column">
                                                    <div class="timeline-item">
                                                        In Lieu Leave <i
                                                            class="fa fa-diamond"></i>
                                                        1 Day
                                                        <p>
                                                            <span
                                                                class="mb-1 py-1 px-2 rounded-pill fs-xs bg-info text-white cursor-pointer fw-medium">Applied</span>
                                                            <br><span class=" new_appication_created_date"></span>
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

                        <button type="button"  data-bs-dismiss="modal"
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Close </button>
                    </div>

                </form>
            </div>
        </div>
    </div>



    <div class="box p-5">
        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y-">
                    <th>SL#</th>
                    <th>Requested Day Off</th>
                    <th>In Lieu of Date</th>
                    <th>Status</th>
                    <th>Approver</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Knob/1.2.13/jquery.knob.min.js"
        integrity="sha512-NhRZzPdzMOMf005Xmd4JonwPftz4Pe99mRVcFeRDcdCtfjv46zPIi/7ZKScbpHD/V0HB1Eb+ZWigMqw94VUVaw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2();
            $("#approver").select2({
                dropdownParent: $("#leave_application_modal")
            });
        });



        $('#from_date_multi').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            // showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
            },

        });

        $('#to_date_multi').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
            },

        });

        $('input[name="leave_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $('input[name="for_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        //Call New Form
        function new_button() {
            $('#leave_application_modal').modal('show');
        }

        // table capsule open
        function switch_to_dark(el) {
            $('.type_value').val(1);
            $("#from_date_multi").val('');

            $(".multi-day").removeClass("btn-outline-primary");
            $(".multi-day").addClass("btn-primary");

            $(".half-day").removeClass("btn-primary");
            $(".half-day").addClass("btn-outline-primary");



            $(".multi-date").css('display', '');
            $(".half-day-first").css('display', 'none');
            $("#total-number-of-days").text("00");
            $(".total-number-of-days").val("1");
            $(".l_type").html('In Leiu Application');

        }

        function modalClose() {
            $('#approver option:first').prop('selected', true).trigger(
                "change"); // reset dropdown value
        }

        // function switch_to_success(el) {
        //     $('.type_value').val(2);
        //     $("#to_date_multi").val('');
        //     $("#from_date_multi").val('');

        //     // $(".show-leave-type").hide();
        //     $("#leave_type").val();


        //     $(".multi-day").removeClass("text-white");




        //     $(".multi-day").removeClass("btn-primary");
        //     $(".multi-day").addClass("btn-outline-primary");

        //     $(".half-day").removeClass("btn-outline-primary");
        //     $(".half-day").addClass("btn-primary");


        //     $(".multi-date").css('display', 'none');

        //     $(".half-day-first").css('display', '');
        //     $("#total-number-of-days").text("00");
        //     $(".total-number-of-days").val("1");
        //     $(".l_type").html('Duty Travel Application');
        // }


        function FromsCheck() {

            var from_date_multi = $("#from_date_multi").val();
            var to_date_multi = $("#to_date_multi").val();
            var reason = $("#reason").val();
            var leave_address = $("#leave_address").val();
            var approver = $("#approver").val();

            if (from_date_multi == '') {
                message('Requested For Date Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("from_date_multi").focus();
                return false;
            }

            if (to_date_multi == '') {
                message('In Lieu Of Date Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("to_date_multi").focus();
                return false;
            }
            if (reason == '') {
                message('Reason Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("reason").focus();
                return false;
            }
            if (approver == '') {
                message('Approver Can Not Be Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("approver").focus();
                return false;
            }


            save();
            return true;

        }
        var firstValue = $("#myform").serialize();

        function save() {

            var allInputs = $("#myform").serialize();
            var formData = new FormData(myform);

            const value_type = $(".type_value").val();

            formData.append('leave_date', moment($('#from_date_multi').val()).format("YYYY-MM-DD"));
            formData.append('for_date', moment($('#to_date_multi').val()).format("YYYY-MM-DD"));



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
                    url: "{{ route('otherLeave.store') }}", // Route
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    // data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {

                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                            $('#approver option:first').prop('selected', true).trigger(
                                "change"); // reset dropdown value

                            $('#leave_application_modal').modal('hide');

                            document.getElementById('myform').reset();

                            $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                                $.switcher();
                            });
                        }
                    }
                });
            }

        }

        $(document).ready(function() {

            aTable = $('#EntryTable').DataTable({
                responsive: true,
                processing: false,
                serverSide: false,

                ajax: "{{ route('otherleave.get-in-lieu-leave-application-data') }}",
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },


                    {
                        data: 'leave_date',
                        name: 'leave_date',

                    },
                    {
                        data: 'for_date',
                        name: 'for_date',

                    },

                    {
                        data: 'status',
                        render: function(data, row) {
                            if (data == 1) {
                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-deep-orange text-white cursor-pointer fw-medium">';
                                html += ' Applied </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;

                            } else if (data == 2) {
                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-theme-13 text-white cursor-pointer fw-medium">';
                                html += 'Request For Revised </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;
                            } else if (data == 3) {

                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-info text-white cursor-pointer fw-medium">';
                                html += ' Recommended </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;
                            } else if (data == 4) {

                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-success text-white cursor-pointer fw-medium">';
                                html += ' Approved </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;
                            } else if (data == 5) {

                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium">';
                                html += ' Rejected </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");

                                return html;

                            } else if (data == 6) {

                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium">';
                                html += 'Cancel </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;

                            } else if (data == 7) {

                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-info text-white cursor-pointer fw-medium">';
                                html += 'Acknowledgment </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;

                            } else if (data == 8) {

                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-purple text-white cursor-pointer fw-medium">';
                                html += 'Revised </span>';
                                html += '<br> <br>';
                                html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                                return html;

                            }

                            return data;
                        }
                    },

                    {
                        data: 'approver_name',
                        name: 'approver_name',
                    },

                    {
                        render: function(data, type, row) {
                            var idd = "'" + row.id + "'";
                            var leave_date = "'" + row.leave_date + "'";
                            var for_date = "'" + row.for_date + "'";
                            var reason = "'" + row.reason + "'";
                            var approver = "'" + row.approver + "'";
                            var address = "'" + row.leave_address + "'";
                            var remark = "'" + row.remarks + "'";

                            var fullname = "'" + row.full_name + "'";
                            var emp_desig = "'" + row.emp_desig + "'";
                            var emp_dept = "'" + row.emp_dept + "'";
                            var created_at = "'" + row.created_at + "'";

                            var html = '';
                            html += '<div class="row align-items-center">';

                            if ((row.status == 1) || (row.status == 2)) {
                                html +=
                                    '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1 w3-text-white" style="width: 30px" onclick="edit(' +
                                    idd + ',' + leave_date + ',' + for_date + ',' + reason +
                                    ',' + address + ',' + remark + ',' + approver +
                                    ');">';
                                html += '<i class="fa fa-edit"></i> </button>';

                            }

                            if ((row.status == 1)) {
                                html +=
                                    '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 30px" onclick="cancel(' +
                                    idd + ');">';
                                html += '<i class="fa fa-times"></i> </button>';

                            }

                            html +=
                                '<button type="button" class="btn btn-sm btn-info w3-text-white hvr-grow m-1" style="width: 30px" onclick="application_leave_log_model(' +
                                idd + ',' + fullname + ',' + emp_desig + ',' + emp_dept + ',' +
                                leave_date + ',' + for_date + ',' + created_at + ');">';
                            html += '<i class="fa fa-map"></i> </button>';

                            html += '</div>';
                            return html;



                        }
                    },

                ],
            });
        });

        function edit(idd, leave_date, for_date, reason, address, remark, approver) {
            $('#leave_application_modal').modal('show');
            // from_date

            $('#reason').val(reason);
            $('#leave_id').val(idd);
            $('#leave_address').val(address);

            if (remark != 'null') {

                // document.getElementById("remark").value = remark;
                $('#remarks').val(remark);
            } else {
                // document.getElementById("remark").value = '';
                $('#remarks').val('');

            }

            $('.approver').val(approver).change();
            $('#from_date_multi').val(leave_date);
            $('#to_date_multi').val(for_date);

        }

        function cancel(del_id) {
            var numItems = $('#leave_application_modal .ui-switcher').length;
            if (numItems > 1) {
                $('#leave_application_modal .ui-switcher').last().remove();
            }

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                    $("#loading-overlay").show();
                },
                error: function(res) {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                    var errorMessage = res.status + ': ' + res.statusText
                    message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                },
                type: 'GET',
                url: "{{ route('other.destroy-leave') }}", // Route
                data: {
                    'del_id': del_id
                },
                success: function(res) {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                    } else {
                        message(res.messege, '#29912b', 'white', 'error', 'Success');

                        $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                            $.switcher();
                        });
                    }
                }
            });
        }

        $(function() {
            $("#application_leave_log_modal").on("hidden.bs.modal", function(e) {
                $("#timeline-item").html("");
            });
        });

        function application_leave_log_model(idd, full_name, emp_desig, emp_dept, leave_date, for_date, created_at) {

            $('#application_leave_log_modal').modal('show');

            $(".full_name").html(full_name);
            $(".emp_desig").html(emp_desig);
            $(".emp_dept").html(emp_dept);
            //done
            var day_name = moment(for_date).format('ddd');

            $(".last_leave_total_days").html(for_date);
            $(".dayname").html(day_name);
            $(".leave_available_balance").html(leave_date);
            $(".new_appication_created_date").html(created_at);

            if (idd) {

                var url = window.location.origin + `/get-data-inleiu-/${idd}/leave`;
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
                        $('#timeline-item').append(`<div class="timeline-item">${elements}<h3 class="mt-1">By ${element.full_name}</h3>
                <p class="mt-1">${action_date} </p> <p class="mt-1"><b>Note:</b> ${element.note}</p></div>`);
                    });
                });
            }


        }
    </script>
@endsection
