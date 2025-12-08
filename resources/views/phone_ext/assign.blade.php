@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee Phone & Ext</title>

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
        <h2 class="fs-lg fw-medium me-auto">Employee Phone & Ext</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> New</button>
        </div>
    </div>



    <div class="box p-5">
        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>

            </thead>
            <tbody>

            </tbody>
        </table>
    </div>

    <div class="modal fade" id="newPhoneExtModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"> <i class="fa fa-phone-alt"></i> Assign Phone & Ext</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="closeModal()"
                        aria-label="Close"></button>
                </div>
                <form id="myform">
                    <div class="modal-body">
                        <div class="card shadow ">
                            <div class="card-body">
                                <input type="hidden" name="id" id="id">
                                <div class="row">
                                    <div class="col-md-3 col-sm-3 col-lg-3">

                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                <input id="radio-switch-5" class="form-check-input" type="radio"
                                                    form="myform" checked="" name="assign_type" value="1">
                                                <label class="form-check-label" for="radio-switch-5">Employee</label>
                                            </div>

                                            <div class="form-check me-2">
                                                <input id="radio-switch-4" class="form-check-input" type="radio"
                                                    form="myform" name="assign_type" value="2">
                                                <label class="form-check-label" for="radio-switch-4">Others</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3 employee_list">
                                    <div class="col-md-12 col-sm-12 col-lg-12">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <select name="emp_id" form="myform" id="emp_id"
                                                    class="form-control select2">
                                                    <option value="">Select Employee</option>
                                                    @foreach ($employees as $employee)
                                                        <option value="{{ $employee->id }}">
                                                            {{ $employee->full_name }}
                                                            [{{ $employee->emp_code }} | {{ $employee->desig_name }} |
                                                            {{ $employee->depart_name }} | {{ $employee->company }}]
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="name" class="form-label">Name</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-3 others" style="display: none;">
                                    <div class="col-md-12">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" class="form-control form-control-sm"
                                                    name="others_name" id="others_name" placeholder="Enter Name">
                                                <label for="others_name">Name</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <select class="form-control form-control-sm select2" name="type"
                                                    form="myform" id="type">
                                                    <option value="" selected>Select One</option>
                                                    @if (Auth::user()->role_id == 7 || Auth::user()->role_id == 6)
                                                        <option value="Mobile Number">Mobile Number</option>
                                                    @else
                                                        <option value="Landline Phone Number">Landline Phone Number</option>
                                                        <option value="Mobile Number">Mobile Number</option>
                                                        <option value="IP Telephone Number">IP Phone Number</option>
                                                        <option value="Extension Number"> Extension Number</option>
                                                    @endif

                                                </select>
                                                <label for="type">Type</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <select name="number" form="myform" id="number"
                                                    class="form-control select2">
                                                    <option value="">Select Type</option>

                                                </select>
                                                <label for="number" class="form-label">Number</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" form="myform"
                                                    class="form-control form-control-sm daterange assign_date"
                                                    name="assign_date" id="assign_date">
                                                <label for="assign_date">Assign Date</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <select name="assign_by" class="form-control select2" form="myform"
                                                    id="assign_by">
                                                    <option value="">Select Assign By</option>
                                                    @foreach ($assignBy as $employee)
                                                        <option value="{{ $employee->id }}">
                                                            {{ $employee->f_name }} [{{ $employee->emp_code }}]
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="assign_date">Assign By</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <select name="location" class="form-control select2" form="myform"
                                                    id="location">
                                                    <option value="">Select Location</option>
                                                    @foreach ($branches as $branch)
                                                        <option value="{{ $branch->id }}">
                                                            {{ $branch->branch_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="location">Location</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" class="form-control form-control-sm"
                                                    name="site_details" id="site_details" placeholder="Enter Details">
                                                <label for="site_details">Site Details</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row employee_list">
                                    <div class="col-md-6 col-sm-6 col-lg-6 mt-2" style="padding-left: 8px;">
                                        <p class="text-bold" style="padding-left: 8px;"><b>Use as Office Number</b>
                                        </p>
                                        <div class="row" style="padding-left: 8px;">
                                            <div class="col-md-12">
                                                <input id="use_as_office_number" form="myform" class="form-check-input1"
                                                    type="checkbox" name="use_as_office_number" checked="">
                                                <label class="form-check-label" for="use_as_office_number">Yes</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" onclick="closeModal()"
                                data-bs-dismiss="modal">
                                Close</button>
                            <button type="button" onclick="savePhoneExt()" form="myform"
                                class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
@endsection

@section('script')
    <script>
        // document ready
        $(document).ready(function() {
            $('.select2').select2();

            $("#emp_id,#number,#type,#assign_by,#location").select2({
                dropdownParent: $("#newPhoneExtModal")
            });

            $('#assign_date').daterangepicker({
                autoApply: true,
                singleDatePicker: true,
                showDropdowns: true,
                autoUpdateInput: false,
                locale: {
                    format: "DD-MMM-YYYY",
                },

            });
            $('input[name="assign_date"]').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD-MMM-Y'));
            });

            $('input[name="assign_type"]').on('change', function() {
                var assignType = $(this).val();
                if (assignType == '1') {
                    $('.employee_list').show();
                    $('.others').hide();
                    $('#use_as_office_number').prop('checked', true);
                } else {
                    $('.employee_list').hide();
                    $('.others').show();
                    $('#use_as_office_number').prop('checked', false);
                }
            });

            // data table
            var aTable = $('#EntryTable').DataTable({
                processing: false,
                serverSide: false,
                ordering: false,
                responsive: true,
                paging: true,
                bDestroy: true,
                pageLength: 10,

                ajax: "{{ route('phoneAssign.get-phone-assign-data') }}",
                columnDefs: [{
                    "defaultContent": "-",
                    "targets": "_all",
                }],
                columns: [
                    // {
                    //     title: 'SL#',
                    //     data: 'DT_RowIndex',
                    //     name: 'DT_RowIndex'
                    // },

                    {
                        title: 'Employee Details',
                        render: function(data, type, row) {
                            if (row.assign_type == 1) {
                                var html = '';

                                html += '<span class="text-capitalize">' + row.emp.full_name +
                                    '</span>';
                                html += '<br>';
                                //  + row.emp.emp_code + ' | '
                                html += '<span class="w3-text-black">' + row.emp.desig_name +
                                    ' | ' + row.emp.depart_name + '</span>';
                                html += '<br>';
                                html += '<span class="w3-text-blue">' + row.emp.company + '</span>';
                                return html;
                            } else {
                                var html = '';
                                html += '<span class="text-capitalize">' + row.name + '</span>';
                                // html += '<br>';
                                // html += '<span class="w3-text-blue">' + row.type + '</span>';
                                return html;
                            }
                        }
                    },
                    {
                        title: 'Type',
                        render: function(data, type, row) {
                            var type = row.type;
                            var html = '';
                            html += '<span class="text-capitalize">' + type + '</span>';
                            return html;
                        }
                    },
                    {
                        title: 'Number',
                        render: function(data, type, row) {

                            var number = row.phone_ext ? row.phone_ext.number : 'N/A';

                            if(row.phone_ext){

                                var branch = row.phone_ext.branch ? row.phone_ext.branch.branch_name :
                                'N/A';
                            }else{
                                var branch = 'N/A';
                            }
                            var html = '';
                            html += '<span class="text-capitalize">' + number + '</span>';
                            // html += '<br>';
                            // html += '<span class="w3-text-blue">' + branch + '</span>';

                            return html;
                        }
                    },

                    {
                        title: 'Location',
                        render: function(data, type, row) {
                            var location = row.branch ? row.branch.branch_name : '-';
                            var site_details = row.site_details ? row.site_details : '';
                            var html = '';
                            html += '<span class="text-capitalize">' + location + '</span>';
                            html += '<br>';
                            html += '<span class="w3-text-blue">' + site_details + '</span>';
                            return html;
                        }
                    },

                    {
                        title: ' Assign By & Date',
                        render: function(data, type, row) {
                            var assign_date = moment(row.assign_date).format('DD-MMM-YYYY');
                            var html = '';
                            html += '<span class="text-capitalize">' + row.assignby.f_name +
                                '</span>';
                            html += '<br>';
                            html += '<span class="w3-text-blue">' + assign_date + '</span>';
                            return html;
                        }
                    },
                    {
                        title: 'Status',
                        render: function(data, type, row) {
                            var status = row.status;
                            var html = '';
                            if (status == 'Assigned') {
                                color = 'bg-success';
                            } else if (status == 'Surrender') {
                                color = 'bg-warning';
                            } else if (status == 'Deactive') {
                                color = 'bg-danger';
                            } else {
                                color = 'bg-secondary';
                            }
                            html += '<span class="badge ' + color + '">' + status + '</span>';

                            return html;
                        }
                    },
                    {
                        title: 'Actions',
                        render: function(data, type, row) {
                            var idd = "'" + row.id + "'";
                            var type = row.type;
                            var number = row.number;


                            var html = '';
                            html += '<div class="row justify-content-center align-items-center">';
                            html +=
                                '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="edit(' +
                                JSON.stringify(row).replace(/"/g, '&quot;') + ');">';
                            html += '<i class="ri-arrow-up-line"></i> | EDIT</button>';

                            html +=
                                '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 80px" onclick="del(' +
                                idd + ');">';
                            html += '<i class="ri-arrow-up-line"></i> | DEL</button>';
                            html += '</div>';
                            return html;
                        }
                    },
                ]
            });
        });


        function new_button() {
            $('#newPhoneExtModal').modal('show');
            $('#emp_id').val('').trigger('change');
            $('#number').val('').trigger('change');
            $('#id').val('');
            $('#assign_date').val('');
            $('#type').val('').trigger('change');
            $('#assign_by').val('').trigger('change');
            $('#location').val('').trigger('change');
            $('#site_details').val('');

        }

        function closeModal() {
            $('#newPhoneExtModal').modal('hide');
            $('#emp_id').val('').trigger('change');
            $('#number').val('').trigger('change');
            $('#id').val('');
            $('#assign_date').val('');
            $('#type').val('').trigger('change');
            $('#assign_by').val('').trigger('change');
            $('#location').val('').trigger('change');
            // site_details
            $('#site_details').val('');

        }

        function savePhoneExt() {
            var formData = $('#myform').serialize();
            $.ajax({
                type: 'POST',
                url: "{{ route('phoneAssign.store') }}",
                data: formData,
                // csrf token
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status == 'success') {
                        message(response.message, '#29912b', 'white', 'success', 'Success');
                        $('#EntryTable').DataTable().ajax.reload();
                        closeModal();
                    } else {

                    }
                },
                error: function(xhr) {

                }
            });
        }

        function del(id) {
            iziToast.question({
                timeout: 20000,
                overlay: true,
                displayMode: 'once',
                id: 'inputs',
                zindex: 999,
                title: 'Are you sure want to delete this?',
                message: '',
                position: 'center',
                drag: false,
                buttons: [
                    ['<button><b>YES</b></button>', function(instance, toast) {
                        deleted(id);
                        instance.hide({
                            transitionOut: 'fadeOut'
                        }, toast, 'button');

                    }, true],
                    ['<button>NO</button>', function(instance, toast) {

                        instance.hide({
                            transitionOut: 'fadeOut'
                        }, toast, 'button');

                    }],
                ]
            });
        }

        function deleted(id) {
            $.ajax({
                type: 'POST',
                url: "{{ route('phoneAssign.delete') }}",
                data: {
                    id: id
                },
                // csrf token
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status == 'success') {
                        message(response.message, '#29912b', 'white', 'success', 'Success');
                        $('#EntryTable').DataTable().ajax.reload();
                    } else {

                    }
                },
            });
        }

        function edit(data) {

            $('#newPhoneExtModal').modal('show');

            if (data.assign_type == 1) {
                $('input[type=radio][name=assign_type][value=1]').prop('checked', true);
                $('.employee_list').show();
                $('.others').hide();
                if (data.use_as_office_number == 1) {
                    $('#use_as_office_number').prop('checked', true);

                } else {
                    $('#use_as_office_number').prop('checked', false);
                }
            } else {
                $('input[type=radio][name=assign_type][value=2]').prop('checked', true);
                $('.employee_list').hide();
                $('.others').show();
                $('#others_name').val(data.name);
                $('#use_as_office_number').prop('checked', false);
            }
            // $('#assign_type').val(data.assign_type).trigger('change');
            $('#emp_id').val(data.emp_id).trigger('change');

            $('#id').val(data.id);
            $('#assign_date').val(moment(data.assign_date).format("DD-MMM-YYYY"));
            $('#type').val(data.type).trigger('change');
            $('#assign_by').val(data.phone_assigned_by).trigger('change');
            $('#location').val(data.location).trigger('change');
            $('#site_details').val(data.site_details);
            $('#number').val(data.phone_exts_id).trigger('change');

        }

        const phoneNExts = @json($phoneNExts);

        $('#type').change(function() {
            var type = $(this).val();
            var options = '<option value="">Select Number</option>';
            if (type) {
                phoneNExts.forEach(function(phone) {
                    if (phone.type === type) {
                        options +=
                            `<option value="${phone.id}">${phone.number} [${phone.branch.branch_name ?? 'N/A'}]</option>`;
                    }
                });
            }
            $('#number').html(options);
        });
    </script>
@endsection
