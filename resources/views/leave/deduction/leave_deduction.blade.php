@extends('../layout/' . $layout)

@section('subhead')
    <title>Leave Deduction</title>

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
        <h2 class="fs-lg fw-medium me-auto">Leave Deduction</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> Apply</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform">
        <div id="leave_deduction_modal" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto"><span class="l_type">Leave Deduction</span></h2>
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
                                            <div class="employee-field">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select class="form-control employee select2" name="employee"
                                                            form="myform" id="employee">
                                                            <option value="" selected>Select One</option>
                                                            @foreach ($empss as $emp)
                                                                <option value="{{ $emp->id }}">
                                                                    {{ ucfirst($emp->full_name) }} [{{ $emp->emp_code }} |
                                                                    {{-- {{ $emp->desig_name ?? '' }} | --}} {{ $emp->depart_name ?? '' }} |
                                                                    {{ $emp->company ?? '' }}]
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="employee">Employee</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-sm-6 col-lg-6 multi-date">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control  daterangea" name="from_date"
                                                            id="from_date_multi" autocomplete="off">
                                                        <label for="from_date_multi">From Date</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6 multi-date">
                                                <div class="form-group mt-2">
                                                    <div class="input-group form-label-group in-border">
                                                        <input type="text" form="myform" form="myform"
                                                            class="form-control  daterangea" name="to_date"
                                                            id="to_date_multi" disabled>
                                                        <label for="to_date_multi">To Date</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-12 mb-3 ">
                                                <div class="form-label-group in-border mt-3">
                                                    <select class="custom-select w-100 form-control select2"
                                                        id="leave_entitlement_id"
                                                        name="leave_entitlement_id" form="myform">
                                                        <option value="" selected>Choose...</option>
                                                    </select>
                                                    <label for="leave_entitlement_id">Leave Type</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6 " id="space-increase-for-note">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <input type="text" name="quantity" form="myform" id="quantity"
                                                            class="form-control" placeholder="Quantity">
                                                        <label for="note">Quantity</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-6 col-sm-6 col-lg-6" id="space-increase-for-note">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <textarea type="text" form="myform" class="form-control" name="note" id="note" placeholder="note"
                                                            cols="1" rows="1"></textarea>
                                                        <label for="note">Note</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <input type="hidden" class="type_value" form="myform" name="type"
                                                id="type" value="1">
                                            <input type="hidden" class="leave_ded_id" form="myform"
                                                name="leave_ded_id" id="leave_ded_id" value="0">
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

        </table>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('.select2').select2();
            $("#employee").select2({
                dropdownParent: $("#leave_deduction_modal")
            });
            $("#leave_entitlement_id").select2({
                dropdownParent: $("#leave_deduction_modal")
            });
        });


        //Call New Form
        function new_button() {
            $('#leave_deduction_modal').modal('show');
        }

        $('.daterangea').daterangepicker({
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            "locale": {
                "format": "DD-MMM-YYYY",
            }
        });

        $('.daterangea').on('apply.daterangepicker', function(ev, picker) {
            var from = $("#from_date_multi").val(picker.startDate.format('DD-MMM-YYYY'));
            var to = $("#to_date_multi").val(picker.endDate.format('DD-MMM-YYYY'));

            leaveType(picker.startDate.format('DD-MMM-YYYY'), picker.endDate.format('DD-MMM-YYYY'));
        });

        // reload leave types when employee changes after dates were picked
        $('#employee').on('change', function() {
            var f = $('#from_date_multi').val();
            var t = $('#to_date_multi').val();
            if (f && t) {
                leaveType(f, t);
            } else {
                $("#leave_entitlement_id").empty().append("<option value=''>Select One</option>");
            }
        });

        function leaveType(from, to) {
            var from = moment(from, 'DD-MMM-YYYY').format('YYYY-MM-DD');
            var to = moment(to, 'DD-MMM-YYYY').format('YYYY-MM-DD');
            var employee_id = $("#employee").val();
            if (!employee_id) {
                $("#leave_entitlement_id").empty().append("<option value=''>Select One</option>");
                return;
            }
            $.ajax({
                url: "{{ route('get.leaveType') }}",
                type: 'GET',
                data: {
                    from: from,
                    to: to,
                    employee_id: employee_id
                },
                success: function(response) {
                    var len = response.messege.length;

                    if (response.types == 's') {
                        var len = response.messege.length;

                        $("#leave_entitlement_id").empty();
                        $("#leave_entitlement_id").append("<option value=''>Select One</option>");
                        for (var i = 0; i < len; i++) {
                            var id = response.messege[i].ent_id; // entitlement id
                            var name = response.messege[i].leave_name;
                            $("#leave_entitlement_id").append("<option value='" + id + "'>" + name +
                                "</option>");
                        }
                    } else {
                        $("#leave_entitlement_id").empty();
                    }
                }
            });

        }

        function FromsCheck() {
            var allInputs = $("#myform").serialize();
            var formData = new FormData(myform);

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
                url: "{{ route('store.storeLeaveDeducation') }}", // Route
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
                        $('#employee option:first').prop('selected', true).trigger(
                            "change");

                        $('#leave_entitlement_id option:first').prop('selected', true).trigger(
                            "change"); // reset dropdown value

                        $('#leave_deduction_modal').modal('hide');

                        document.getElementById('myform').reset();
                        $("#leave_ded_id").val('');

                        $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                            $.switcher();
                        });
                    }
                }
            });

        }

        function modalClose() {
            document.getElementById('myform').reset();
            $("#leave_ded_id").val('');
            $('#employee option:first').prop('selected', true).trigger("change");
            $('#leave_entitlement_id option:first').prop('selected', true).trigger("change"); // reset dropdown value
        }

        $(document).ready(function() {

            aTable = $('#EntryTable').DataTable({
                processing: false,
                serverSide: false,
                ordering: false,
                paging: true,
                pageLength: 10,
                lengthMenu: [
                    [5, 10, 50, 100, -1],
                    [5, 10, 50, 100, "All"]
                ],
                bDestroy: true,
                language: {
                    search: '',
                    searchPlaceholder: "Search by anything",
                    zeroRecords: 'No records found',
                    emptyTable: 'No data available in table',
                },
                ajax: "{{ route('get.all-deducted-leave') }}",
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                columns: [{
                        title: '<i class="fas fa-hashtag me-2"></i>SL#',
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        title: '<i class="fas fa-user-tie me-2"></i>Employee',
                        render: function(data, type, row) {
                            var full_name = row.full_name || '';

                            var empcode = row.emp_code || '';

                            var company = row.company || '';
                            return '<i class="fas fa-check-circle text-success me-2"></i>' + full_name +
                                '<br><small class="w3-text-blue"><i class="fas fa-list me-2"></i>' +
                                empcode + ' | <small class="w3-text-blue">' + company + '</small>' +
                                '</small>';
                        }
                    },
                    {
                        title: '<i class="fas fa-font-awesome me-2"></i> Leave Type',
                        render: function(data, type, row) {
                            var created_by = row.leave_name;
                            return '<small class="w3-text-blue">' +
                                created_by + '</small>';

                        }
                    },
                    {
                        title: '<i class="fas fa-list-ol me-2"></i> Quantity',
                        render: function(data, type, row) {
                            var created_by = row.quantity;
                            return '<small class="w3-text-blue">' +
                                created_by + '</small>';

                        }
                    },
                    {
                        title: '<i class="fas fa-note-sticky me-2"></i> Note',
                        render: function(data, type, row) {
                            var created_by = row.note;
                            return '<small class="w3-text-blue">' +
                                created_by + '</small>';

                        }
                    },
                    {
                        title: '<i class="fas fa-square-plus me-2"></i> Created By',
                        render: function(data, type, row) {
                            var created_by = row.createdBy;
                            return '<small class="w3-text-blue"><i class="fas fa-user me-2"></i>' +
                                created_by + '</small>';

                        }
                    },

                    {
                        title: '<i class="fas fa-cogs me-2"></i>Actions',
                        render: function(data, type, row) {
                            var html = '';
                            html += '<div class="row justify-content-start align-items-center">';

                            html +=
                                '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 60px" onclick="deleteData(' +
                                row.id + ')">';
                            html += '<i class="fas fa-trash"></i> | DEL';
                            html += '</button>';
                            html += '</div>';
                            return html;
                        }
                    }
                ]
            });
        });

        function deleteData(id) {
            var r = confirm("Are you sure");
            if (r == true) {
                $.ajax({
                    type: 'DELETE',
                    url: 'leave-deduction/' + id,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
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
        }
    </script>
@endsection
