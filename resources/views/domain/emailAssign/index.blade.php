@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee Email</title>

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
        <h2 class="fs-lg fw-medium me-auto">Employee Email</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> Assign</button>
        </div>
    </div>

    <!-- BEGIN: Modal -->
    <form id="myform">
        <div id="email_assign_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto"><span class="l_type">New Email</span></h2>
                        <span id="employee_email_assign_status" style="font-size: 20px;"></span>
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

                                            {{-- ./ end version 1 --}}
                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control employee_id select2 " name="employee_id"
                                                            form="myform" id="employee_id">
                                                            <option value="">Select One</option>
                                                            @foreach ($emps as $emp)
                                                                <option value="{{ $emp->id }}">{{ $emp->full_name }}
                                                                    [{{ $emp->emp_code }} |
                                                                    {{ $emp->designation->desig_name ?? '' }} |
                                                                    {{ $emp->department->depart_name ?? '' }}]</option>
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="employee_id">Employee</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control email select2" name="email"
                                                            form="myform" id="email">
                                                            <option value="" selected>Select One</option>
                                                            @foreach ($emails as $email)
                                                                <option value="{{ $email->id }}"
                                                                    data-owner="{{ optional($email->domain)->domain_owner }}">
                                                                    {{ $email->email }}</option>
                                                            @endforeach
                                                        </select>
                                                        <label for="email">Email</label>
                                                    </div>
                                                    <div id="domain_owner_info" class="fs-xs w3-text-blue"
                                                        style="display: none; margin: 6px 0 14px 4px;">
                                                        <i class="fa fa-info-circle me-1"></i>
                                                        This domain email owner is <b id="domain_owner_name"></b>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" class="type_value" form="myform" name="type"
                                                id="type" value="1">
                                            <input type="hidden" class="assign_id" form="myform" name="assign_id"
                                                id="assign_id" value="0">


                                            {{-- display_name --}}
                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control" name="display_name" id="display_name"
                                                            placeholder="display_name">
                                                        <label for="eamil">Display Name</label>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control email_assigned_by select2"
                                                            name="email_assigned_by" form="myform" id="email_assigned_by">
                                                            <option value="" selected>Select One</option>
                                                            @foreach ($assignedEmp as $emp)
                                                                <option value="{{ $emp->id }}">{{ $emp->full_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="email_assigned_by">Assigned By</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control daterange assign_date" name="assign_date"
                                                            id="assign_date">
                                                        <label for="assign_date">Assigned Date</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-12 p-2">
                                                <p class="text-bold" style="padding-left: 8px;"><b>Access & Configure</b>
                                                </p>
                                                <div class="row" style="padding-left: 8px;">
                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <input name="work_status" form="myform" id="work_status"
                                                            class="form-check-input1" type="checkbox" value="1">
                                                        <label class="form-check-label" for="work_status">Work
                                                            Station</label>
                                                    </div>

                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <input name="mobile" form="myform" id="mobile"
                                                            class="form-check-input1" type="checkbox" value="1">
                                                        <label class="form-check-label" for="mobile">Mobile</label>


                                                    </div>

                                                    <div class="col-md-4 col-sm-4 col-lg-4">
                                                        <input name="web" form="myform" id="web"
                                                            class="form-check-input1" type="checkbox" value="1">
                                                        <label class="form-check-label" for="web">Web</label>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12 col-lg-12 mt-2" style="padding-left: 8px;">
                                                <p class="text-bold" style="padding-left: 8px;"><b>Subscription</b></p>
                                                <div class="row" style="padding-left: 8px;">
                                                    <div class="col-md-12">
                                                        <input id="subscribe_all" form="myform"
                                                            class="form-check-input1" type="checkbox"
                                                            name="subscribe_all" value="1">
                                                        <label class="form-check-label"
                                                            for="subscribe_all">all@galaxybd.com</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12 col-sm-12 col-lg-12 mt-2" style="padding-left: 8px;">
                                                <p class="text-bold" style="padding-left: 8px;"><b>Use as Primary Email</b>
                                                </p>
                                                <div class="row" style="padding-left: 8px;">
                                                    <div class="col-md-12">
                                                        <input id="use_as_office_email" form="myform"
                                                            class="form-check-input1" type="checkbox"
                                                            name="use_as_office_email">
                                                        <label class="form-check-label"
                                                            for="use_as_office_email">Yes</label>
                                                        <div id="primary_email_msg" class="mt-1"
                                                            style="color: #dc2626; font-size: 12px; display: none;"></div>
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

    <form id="myformChange">
        <div id="email_assign_change_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false"
            tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto"><span class="l_type">Change Email Status</span></h2>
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

                            <div class="col-md-8 offset-2">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">

                                            {{-- ./ end version 1 --}}
                                            <div class="col-md-12 col-sm-12 col-lg-12">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control estatus select2" name="status"
                                                            form="myformChange" id="estatus">
                                                            <option value="">Select One</option>
                                                            <option value="Assigned" selected>Assigned</option>
                                                            <option value="Revoked">Revoked</option>
                                                            <option value="Open">Open</option>
                                                        </select>
                                                        <label for="Status">Status</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <input type="hidden" class="assign_email_id" form="myformChange"
                                                name="assign_email_id" id="assign_email_id" value="0">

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


                        <button type="button" onclick="FromsUpdateCheck();" form="myform"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Update</button>
                    </div>
                    <!-- END: Modal Footer -->
                </div>
            </div>
        </div>
    </form>
    <!-- END: Modal hvr-grow-->

    <div class="box p-5">
        <div class="table-responsive">

            <table class="table table-hover table-striped" id="EntryTable" width="100%">
                <thead>
                    <tr class="intro-y-">
                        <th>SL#</th>
                        <th>Employee Details</th>
                        <th>Display Name</th>
                        <th>Email</th>
                        <th>Access & Configure</th>
                        <th>Assigned By</th>
                        <th>Status</th>
                        {{-- <th>Created By</th> --}}
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Knob/1.2.13/jquery.knob.min.js"
        integrity="sha512-NhRZzPdzMOMf005Xmd4JonwPftz4Pe99mRVcFeRDcdCtfjv46zPIi/7ZKScbpHD/V0HB1Eb+ZWigMqw94VUVaw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2();

            $("#email").select2({
                dropdownParent: $("#email_assign_modal")
            });
            $("#employee_id").select2({
                dropdownParent: $("#email_assign_modal")
            });
            $("#email_assigned_by").select2({
                dropdownParent: $("#email_assign_modal")
            });

            $(".estatus").select2({
                dropdownParent: $("#email_assign_change_modal")
            });

            // Show domain owner (Galaxy / Principal) under the Email dropdown
            $('#email').on('change', function() {
                var owner = $(this).find('option:selected').data('owner');
                if (owner) {
                    $('#domain_owner_name').text(owner);
                    $('#domain_owner_info').show();
                } else {
                    $('#domain_owner_info').hide();
                }
            });
        });

        $('#assign_date').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            showDropdowns: true,
            autoUpdateInput: false,

        });

        $('input[name="assign_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        //Call New Form
        function new_button() {
            $('#email_assign_modal').modal('show');

            $('#email_assigned_by option:first').prop('selected', true).trigger("change"); // reset dropdown value
            $('#employee_id').val(null).trigger('change');

            $('#email option:first').prop('selected', true).trigger("change"); // reset dropdown value
            $('#email').val(null).trigger('change');
            $('#display_name').val('');
            $('#assign_date').val();

            $('#use_as_office_email').prop('checked', false);
            $('#assign_id').val(0);
            $('#primary_email_msg').hide().text('');

            $('.employee_id').addClass('findUserAssignOrNor');
        }

        function modalClose() {
            // $('#employee_id option:first').prop('selected', true).trigger("change"); // reset dropdown value
            $('#email_assigned_by option:first').prop('selected', true).trigger("change"); // reset dropdown value
            $('#employee_id').val(null).trigger('change');

        }

        function FromsCheck() {


            var email = $("#email").val();
            var email_assigned_by = $("#email_assigned_by").val();
            var display_name = $("#display_name").val();

            var employee_id = $("#employee_id").val();
            if (email == '') {
                message('Email Name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("email").focus();
                return false;
            }
            if (email_assigned_by == '') {
                message('Assined By Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("email").focus();
                return false;
            }
            if (display_name == '') {
                message('Display Name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("display_name").focus();
                return false;
            }



            if (employee_id == '') {
                message('Employee Can Not Be Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("employee_id").focus();
                return false;
            }


            save();
            return true;

        }

        function FromsUpdateCheck() {

            var allInputs = $("#myformChange").serialize();
            var formData = new FormData(myformChange);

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
                url: "{{ route('emailAssign.statusChange') }}", // Route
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
                        $('#estatus option:first').prop('selected', true).trigger(
                            "change"); // reset dropdown value

                        $('#email_assign_change_modal').modal('hide');

                        document.getElementById('myformChange').reset();

                        $('.select2').val(null).trigger('change');
                        $('#EntryTable').DataTable().ajax.reload(function(settings, json) {

                        });



                    }
                }
            });

        }

        var firstValue = $("#myform").serialize();

        function save() {

            var allInputs = $("#myform").serialize();
            var formData = new FormData(myform);

            formData.append('assign_date', moment($('#assign_date').val()).format("YYYY-MM-DD"));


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
                    url: "{{ route('emailAssign.store') }}", // Route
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

                            $('#email_assign_modal').modal('hide');

                            document.getElementById('myform').reset();
                            $('#assign_id').val(0);
                            $('#use_as_office_email').prop('checked', false);
                            $('#primary_email_msg').hide().text('');

                            $('.select2').val(null).trigger('change');

                            // Reload rows so edit buttons carry fresh data (keep current page)
                            $('#EntryTable').DataTable().ajax.reload(null, false);
                        }
                    }
                });
            }

        }

        $(document).ready(function() {

            aTable = $('#EntryTable').DataTable({
                responsive: false,
                processing: false,
                serverSide: false,
                stateSave: true,
                // pageLength: 1,
                ajax: "{{ route('emailAssign.get-email-assign') }}",
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        width: '5%',
                    },

                    {
                        width: '25%',
                        data: 'full_name',
                        render: function(data, type, row) {
                            var html = '';
                            html += row.full_name;
                            html += '<br>';
                            html += '<small class="w3-text-black">' + row.desig_name + '</small>';
                            html += ' | ';
                            html += '<small class="w3-text-black">' + row.depart_name + '</small>';
                            html += '<br>';
                            html += '<small class="w3-text-blue">' + row.company_name + '</small>';
                            html += '<br>';
                            html += '<small class="w3-text-black">' + row.office_location +
                                '</small>';
                            return html;
                        }
                    },
                    {
                        width: '25%',

                        data: 'display_name',
                        // name: 'display_name',
                        render: function(data, type, row) {
                            var html = '';
                            html += '<span class="" style="white-space: normal;">' + row
                                .display_name + '</span>';

                            return html;
                        }
                    },
                    {
                        width: '10%',
                        data: 'email',
                        render: function(data, type, row) {
                            var html = '';
                            html += row.email_name;
                            if (row.domain_owner) {
                                var ownerClass = row.domain_owner == 'Principal' ? 'w3-text-purple' : 'w3-text-blue';
                                html += '<br>';
                                html += '<small class="' + ownerClass + '">Owner: <b>' + row.domain_owner +
                                    '</b></small>';
                            }
                            var officeEmail = (row.office_contact_email || '').trim().toLowerCase();
                            var thisEmail = (row.email_name || '').trim().toLowerCase();
                            if (officeEmail !== '' && officeEmail === thisEmail) {
                                html += '<br><span class="badge bg-primary mt-1" title="Office contact email in PIM">' +
                                    '<i class="fa fa-star"></i> Primary</span>';
                            }
                            return html;
                        }

                    },

                    {
                        width: '10%',
                        data: 'web',
                        render: function(data, type, row) {
                            var html = '';
                            if (row.work_status == 1) {
                                html +=
                                    '<small><i class="fa fa-circle-check w3-text-green"></i> Work Station</small>'
                                html += '<br>';
                            }
                            if (row.web == 1) {
                                html +=
                                    '<small><i class="fa fa-globe w3-text-green"></i> Web</small>'
                                html += '<br>';
                            }
                            if (row.mobile == 1) {
                                html +=
                                    '<small><i class="fa fa-mobile w3-text-green"></i> Mobile</small>'
                                html += '<br>';
                            }
                            if (row.subscribe_all == 1) {
                                html +=
                                    '<small><i class="fa fa-envelope w3-text-green"></i> all@galaxybd.com</small>'
                                html += '<br>';
                            }
                            return html;
                        }
                    },
                    {
                        width: '10%',
                        data: 'assign_date',
                        render: function(data, type, row) {
                            var html = '';
                            html += row.assignedBy;
                            html += '<br>'
                            html += '<small class="w3-text-blue">' + moment(row.assign_date).format(
                                "DD-MMM-YYYY") + '</small>';

                            return html;
                        }
                    },
                    {
                        width: '5%',
                        data: 'status',
                        render: function(data, row) {

                            // console.log(data);


                            if (data == 'Revoked') {
                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-deep-orange text-white cursor-pointer fw-medium">';
                                html += ' Revoked </span>';

                                return html;

                            } else if (data == 'Assigned') {
                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-success text-white cursor-pointer fw-medium">';
                                html += 'Assigned </span>';

                                return html;
                            } else if (data == 'Open') {
                                var html = '';
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-blue text-white cursor-pointer fw-medium">';
                                html += 'Open </span>';

                                return html;
                            }

                            return data;
                        }
                    },
                    // {
                    //     data: 'createdBy',
                    //     render: function(data, type, row) {

                    //         var html = '';
                    //         html += row.createdBy;

                    //         return html;
                    //     }

                    // },


                    {
                        width: '10%',
                        render: function(data, type, row) {

                            var idd = "'" + row.id + "'";
                            var domain = "'" + row.doamin + "'";
                            var email = "'" + row.email + "'";
                            var status = "'" + row.status + "'";

                            var created_at = "'" + row.created_at + "'";
                            var assign_date = "'" + row.assign_date + "'";
                            // var email_created_by = "'" + row.email_created_by + "'";
                            var employee_id = "'" + row.emp_mid + "'";
                            var display_name = "'" + row.display_name + "'";
                            var email_assigned_by = "'" + row.email_assigned_by + "'";
                            var work_status = "'" + row.work_status + "'";
                            var web = "'" + row.web + "'";
                            var mobile = "'" + row.mobile + "'";
                            var subscribe_all = "'" + row.subscribe_all + "'";
                            // Primary = matches the employee's PIM office contact email (not the legacy flag)
                            var isPrimary = (row.office_contact_email || '').trim().toLowerCase() !== '' &&
                                (row.office_contact_email || '').trim().toLowerCase() === (row.email_name || '').trim().toLowerCase();
                            var use_as_office_email = "'" + (isPrimary ? 1 : 0) + "'";
                            var html = '';
                            html += '<div class="row align-items-center">';

                            html +=
                                '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1 w3-text-white" style="width: 30px" onclick="edit(' +
                                idd + ',' + domain + ',' + email + ',' + status +
                                ',' + created_at + ',' + assign_date + ',' + email_assigned_by +
                                ',' + employee_id + ',' + display_name + ',' + work_status + ',' +
                                web + ',' + mobile + ',' + subscribe_all + ',' +
                                use_as_office_email + ');">';
                            html += '<i class="fa fa-edit"></i> </button>';
                            if (row.status == 'Assigned') {

                                html +=
                                    '<button type="button" class="btn btn-sm w3-deep-orange hvr-grow m-1 w3-text-white" style="width: 30px" onclick="statusChange(' +
                                    idd + ',' + status + ');">';
                                html += '<i class="fa fa-arrows-rotate"></i> </button>';
                            } else if (row.status == 'Open') {

                                html +=
                                    '<button type="button" class="btn btn-sm w3-blue hvr-grow m-1 w3-text-white" style="width: 30px" onclick="statusChange(' +
                                    idd + ',' + status + ');">';
                                html += '<i class="fa fa-arrows-rotate"></i> </button>';
                            } else {
                                html +=
                                    '<button type="button" class="btn btn-sm btn-success hvr-grow m-1 w3-text-white" style="width: 30px" onclick="statusChange(' +
                                    idd + ',' + status + ');">';
                                html += '<i class="fa fa-arrows-rotate"></i> </button>';
                            }

                            html +=
                                '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1 w3-text-white" style="width: 30px" onclick="DeleteAssignEmail(' +
                                idd + ',' + status + ');">';
                            html += '<i class="fa fa-trash"></i> </button>';

                            html += '</div>';
                            return html;



                        }
                    },

                ],
            });
        });

        function edit(idd, domain, email, status, created_at, assign_date, email_assigned_by, employee_id, display_name,
            work_status, web, mobile, subscribe_all, use_as_office_email) {

            $('.employee_id').removeClass('findUserAssignOrNor');


            if (status == 'Assigned') {
                status = 'Assigned';
                $('#employee_email_assign_status').html('<span class="badge bg-success">' + status + '</span>');

            } else if (status == 'Revoked') {
                status = 'Revoked';
                $('#employee_email_assign_status').html('<span class="badge w3-red">' + status + '</span>');

            } else if (status == 'Open') {
                status = 'Open';
                $('#employee_email_assign_status').html('<span class="badge w3-blue">' + status + '</span>');
            }

            $('#email_assign_modal').modal('show');

            $('#email').val(email).change();

            $('#display_name').val(display_name);
            $('#assign_id').val(idd);
            $('#assign_date').val(moment(assign_date).format("DD-MMM-YYYY"));

            if (work_status == 1) {
                $('#work_status').prop('checked', true);
            } else {
                $('#work_status').prop('checked', false);
            }

            $('.employee_id').val(employee_id).change();
            $('.employee_id').addClass('findUserAssignOrNor');


            $('.email_assigned_by').val(email_assigned_by).change();

            // $('.email_created_by').val(email_created_by).change();


            if (web == '1') {
                $('#web').prop('checked', true);
            } else {
                $('#web').prop('checked', false);
            }

            if (mobile == 1) {
                $('#mobile').prop('checked', true);
            } else {
                $('#mobile').prop('checked', false);
            }

            if (subscribe_all == 1) {
                $('#subscribe_all').prop('checked', true);
            } else {
                $('#subscribe_all').prop('checked', false);
            }
            if (use_as_office_email == 1) {
                $('#use_as_office_email').prop('checked', true);
            } else {
                $('#use_as_office_email').prop('checked', false);
            }

            checkPrimaryEmail(employee_id, idd);


        }


        function statusChange(idd, status) {
            $('#email_assign_change_modal').modal('show');
            $('#assign_email_id').val(idd);
            $('#estatus').val(status).change();
        }

        function DeleteAssignEmail(idd, status) {
            // console.log(idd, status);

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
                url: "{{ route('emailAssign.destroy-assign-email') }}", // Route
                data: {
                    'del_id': idd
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


        // Show a red hint under "Use as Primary Email" depending on whether
        // the employee already has a primary email (excluding the row being edited).
        function checkPrimaryEmail(eid, excludeId) {
            var $msg = $('#primary_email_msg');
            if (!eid) {
                $msg.hide().text('');
                return;
            }
            $.ajax({
                type: 'GET',
                url: "{{ route('emailAssign.findUserAssignOrNor') }}",
                data: {
                    'eid': eid,
                    'exclude_id': excludeId || ''
                },
                success: function(res) {
                    if (res.count > 0) {
                        var current = $('<span>').text(res.primary_email || '').html();
                        $msg.html('<i class="fa fa-circle-info me-1"></i>' +
                            '<b>' + current + '</b> is currently the primary email. ' +
                            'To replace it with this one, click on Yes.');
                    } else {
                        $msg.html('<i class="fa fa-circle-info me-1"></i>Assign this mail for primary contact, click Yes.');
                    }
                    $msg.show();
                }
            });
        }

        $(document).on('change', '.findUserAssignOrNor', function() {
            checkPrimaryEmail($(this).val(), $('#assign_id').val());
        });
    </script>
@endsection
