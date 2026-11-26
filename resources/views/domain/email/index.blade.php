@extends('../layout/' . $layout)

@section('subhead')
    <title>Email Inventory</title>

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
        <h2 class="fs-lg fw-medium me-auto">Email Inventory</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> Email</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="domain_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto"><span class="l_type">New Email</span></h2>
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
                                                    <div class="form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control" name="email" id="email"
                                                            placeholder="Email">
                                                        <label for="eamil">Username</label>
                                                    </div>

                                                </div>
                                            </div>
                                            {{-- ./ end version 1 --}}

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control domain select2" name="doamin"
                                                            form="myform" id="domain">
                                                            <option value="" selected>Select One</option>
                                                            @foreach ($domains as $domain)
                                                                <option value="{{ $domain->id }}"
                                                                    data-owner="{{ $domain->domain_owner }}">
                                                                    {{ $domain->domain_name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <label for="domain">Domain</label>
                                                    </div>
                                                    <div id="domain_owner_info" class="fs-xs w3-text-blue"
                                                        style="display: none; margin: 6px 0 14px 4px;">
                                                        <i class="fa fa-info-circle me-1"></i>
                                                        This domain owner is <b id="domain_owner_name"></b>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" class="type_value" form="myform" name="type"
                                                id="type" value="1">
                                            <input type="hidden" class="email_id" form="myform" name="email_id"
                                                id="email_id" value="0">

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control daterange email_create_date"
                                                            name="email_create_date" id="email_create_date">
                                                        <label for="email_create_date">Creation Date</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control email_created_by select2"
                                                            name="email_created_by" form="myform" id="email_created_by">
                                                            <option value="" selected>Select One</option>
                                                            @foreach ($emps as $emp)
                                                                <option value="{{ $emp->id }}">{{ $emp->full_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="email_created_by">Created By</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control status select2" name="status"
                                                            form="myform" id="status">
                                                            {{-- <option value="">Select One</option> --}}
                                                            <option value="Active" selected>Active</option>

                                                            <option value="Suspend">Suspend</option>
                                                            <option value="Deleted">Deleted</option>
                                                        </select>
                                                        <label for="Status">Status</label>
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



    <div class="box p-5">
        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y-">
                    <th>SL#</th>
                    <th>Email</th>
                    <th>Email Creator & Creation Date</th>
                    {{-- <th>Email Creator</th> --}}
                    <th>Created By</th>
                    <th>Status</th>
                    {{-- <th>Assigned</th> --}}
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
            $("#status").select2({
                dropdownParent: $("#domain_modal")
            });
            $("#domain").select2({
                dropdownParent: $("#domain_modal")
            });
            $("#email_created_by").select2({
                dropdownParent: $("#domain_modal")
            });

            // Show domain owner (Galaxy / Principal) under the Domain dropdown
            $('#domain').on('change', function() {
                var owner = $(this).find('option:selected').data('owner');
                if (owner) {
                    $('#domain_owner_name').text(owner);
                    $('#domain_owner_info').show();
                } else {
                    $('#domain_owner_info').hide();
                }
            });
        });



        $('#email_create_date').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            showDropdowns: true,
            autoUpdateInput: false,

        });


        $('input[name="email_create_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });



        //Call New Form
        // Clear every field of the email form (text, date, hidden id, dropdowns)
        function resetEmailForm() {
            document.getElementById('myform').reset();
            $('#email').val('');
            $('#email_create_date').val('');
            $('#email_id').val(0);
            $('#status option:first').prop('selected', true).trigger("change"); // reset dropdown value
            $('#domain option:first').prop('selected', true).trigger("change"); // reset dropdown value
            $('#email_created_by option:first').prop('selected', true).trigger("change"); // reset dropdown value
            $('.l_type').text('New Email');
        }

        function new_button() {
            resetEmailForm();
            $('#domain_modal').modal('show');
        }

        function modalClose() {
            resetEmailForm();
        }

        function FromsCheck() {


            var email = $("#email").val();
            var domain = $("#domain").val();

            var status = $("#status").val();
            if (email == '') {
                message('Email Name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("email").focus();
                return false;
            }

            if (domain == '') {
                message('Domain Name Field is Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("domain").focus();
                return false;
            }

            if (status == '') {
                message('Status Can Not Be Empty!', '#FF0000', 'white', 'error', 'Error');
                document.getElementById("status").focus();
                return false;
            }


            save();
            return true;

        }
        var firstValue = $("#myform").serialize();

        function save() {

            var allInputs = $("#myform").serialize();
            var formData = new FormData(myform);

            formData.append('email_create_date', moment($('#email_create_date').val()).format("YYYY-MM-DD"));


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
                    url: "{{ route('d-email.store') }}", // Route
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

                            $('#domain_modal').modal('hide');
                            resetEmailForm();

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

                ajax: "{{ route('email.get-emails') }}",
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'email',
                        render: function(data, type, row) {
                            var html = '';
                            html += row.email;
                            if (row.domain_owner) {
                                var ownerClass = row.domain_owner == 'Principal' ? 'w3-text-purple' : 'w3-text-blue';
                                html += '<br> <br>';
                                html += '<span class="' + ownerClass + '">Owner: <b>' +
                                    row.domain_owner + '</b></span>';
                            }
                            // html += '<br>';
                            // html += '<span class="w3-text-blue">' + row.domain_name + '</span>';

                            return html;
                        }

                    },
                    {
                        data: 'email_create_date',
                        render: function(data, type, row) {
                            var html = '';

                            html += row.name_email_created_by;
                            html += '<br> <br>';
                            html += '<span class="w3-text-blue">' + moment(row.email_create_date)
                                .format("DD-MMM-YYYY") + '</span>';

                            // return html;
                            return html;
                        }

                    },


                    {
                        data: 'createdBy',
                        data: 'createdBy',
                        render: function(data, type, row) {

                            var html = '';
                            html += row.createdBy;
                            html += '<br> <br>';
                            html += "<span class='w3-text-blue'>";
                            html += moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");
                            html += "</span>";
                            return html;
                        }

                    },
                    {
                        data: 'status',
                        render: function(data, type, row) {

                            var st = row.assigned_status;

                            var html = '';

                            if (data == 'Suspend') {
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs w3-deep-orange text-white cursor-pointer fw-medium">';
                                html += ' Suspend - ';
                                html += st;
                                html += '</span>';
                            } else if (data == 'Active') {
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-success text-white cursor-pointer fw-medium">';
                                html += 'Active - ';
                                html += st;
                                html += '</span>';
                            } else if (data == 'Deleted') {
                                html +=
                                    '<span class="py-1 px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium">';
                                html += 'Deleted - ';
                                html += st;
                                html += '</span>';
                            }

                            return html;
                        }
                    },
                    // {
                    //     data: 'assigned',
                    //     render: function(data, type, row) {
                    //         var html = '';
                    //         if (row.assigned == 1) {
                    //             html +=
                    //                 '<span class="py-1 px-2 rounded-pill fs-xs bg-success text-white cursor-pointer fw-medium">';
                    //             html += 'Assigned </span>';
                    //         } else {
                    //             html +=
                    //                 '<span class="py-1 px-2 rounded-pill fs-xs bg-danger text-white cursor-pointer fw-medium">';
                    //             html += 'Not Assigned </span>';
                    //         }
                    //         return html;
                    //     }
                    // },



                    {
                        render: function(data, type, row) {

                            var idd = "'" + row.id + "'";
                            var domain = "'" + row.doamin + "'";
                            var email = "'" + row.username + "'";
                            var status = "'" + row.status + "'";

                            var created_at = "'" + row.created_at + "'";
                            var email_create_date = "'" + row.email_create_date + "'";
                            var email_created_by = "'" + row.email_created_by + "'";

                            var html = '';
                            html += '<div class="row align-items-center">';

                            if ((row.status == 'Active') || (row.status == 'Suspend') || (row
                                    .status == 'Deleted')) {
                                html +=
                                    '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1 w3-text-white" style="width: 30px" onclick="edit(' +
                                    idd + ',' + domain + ',' + email + ',' + status +
                                    ',' + created_at + ',' + email_create_date + ',' +
                                    email_created_by +
                                    ');">';
                                html += '<i class="fa fa-edit"></i> </button>';

                            }

                            html +=
                                '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1 w3-text-white" style="width: 30px" onclick="cancel(' +
                                idd + ',' + status + ');">';
                            html += '<i class="fa fa-trash"></i> </button>';

                            html += '</div>';
                            return html;



                        }
                    },

                ],
            });
        });

        function edit(idd, domain, email, status, created_at, email_create_date, email_created_by) {



            resetEmailForm();
            $('.l_type').text('Edit Email');
            $('#domain_modal').modal('show');

            $('#email').val(email);
            $('#email_id').val(idd);
            $('#email_create_date').val(moment(email_create_date).format("DD-MMM-YYYY"));

            $('.status').val(status).change();
            $('#domain').val(domain).change();
            $('.email_created_by').val(email_created_by).change();


        }

        function cancel(del_id, status) {
            var numItems = $('#domain_modal .ui-switcher').length;
            if (numItems > 1) {
                $('#domain_modal .ui-switcher').last().remove();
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
                url: "{{ route('email.delete-emails-item') }}", // Route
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
