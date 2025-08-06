@extends('../layout/' . $layout)

@section('subhead')
    <title>Phone & Ext Inventory</title>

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
        <h2 class="fs-lg fw-medium me-auto">Phone & Ext Inventory</h2>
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
                    <h5 class="modal-title"> <i class="fa fa-phone-alt"></i> New Phone & Ext</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="closeModal()"
                        aria-label="Close"></button>
                </div>
                <form id="myform">
                    <div class="modal-body">
                        <div class="card shadow ">
                            <div class="card-body">
                                <input type="hidden" name="id" id="id">
                                <div class="row">
                                    <div class="col-md-12 col-sm-12 col-lg-12">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <select name="emp_id" form="myform" id="emp_id"
                                                    class="form-control select2">
                                                    <option value="">Select Employee</option>
                                                    @foreach ($employees as $employee)
                                                        <option value="{{ $employee->id }}">
                                                            {{ $employee->full_name }}
                                                            [{{ $employee->emp_code }}-{{ $employee->desig_name }}-{{ $employee->depart_name }}-{{ $employee->company }}]
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="name" class="form-label">Name</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <select name="number" form="myform" id="number"
                                                    class="form-control select2">
                                                    <option value="">Select Number</option>
                                                    @foreach ($phoneNExts as $number)
                                                        <option value="{{ $number->id }}">
                                                            {{ $number->number }}
                                                            [{{ $number->branch->branch_name ?? 'N/A' }}]
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="number" class="form-label">Number</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" form="myform"
                                                    class="form-control form-control-sm daterange assign_date"
                                                    name="assign_date" id="assign_date">
                                                <label for="assign_date">Subscribed Date</label>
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

                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // document ready
        $(document).ready(function() {
            $('.select2').select2();

            $("#emp_id, #number").select2({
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
                columns: [{
                        title: 'SL#',
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        title: 'Number',
                        render: function(data, type, row) {
                            return row.number;
                        }
                    },
                    {
                        title: 'Type',
                        render: function(data, type, row) {
                            var under_pabx = row.under_pabx == 1 ? 'Under PABX' : 'Direct';
                            var type = row.type;
                            var html = '';
                            html += '<span class="text-capitalize">' + type + '</span>';
                            html += '<br>';
                            html += '<span class="w3-text-blue">' + under_pabx + '</span>';
                            return html;
                        }
                    },

                    {
                        title: "Subscription By",
                        render: function(data, type, row) {
                            var number_type = row.number_type == 1 ? 'Individual' : 'Company';
                            var subscription_company = row.subscription_company;

                            if (row.number_type == 1) {
                                html = '';
                                html += '<span class="text-capitalize">' + row
                                    .individual_person_name +
                                    '</span>';
                                html += '<br>';
                                html += '<span class="w3-text-blue">' + number_type + '</span>';
                                return html;
                                // return number_type + ' (' + row.individual_person_name + ')';

                            } else {
                                html = '';
                                if (row.company_type == 'BO') {
                                    html += '<span class="text-capitalize">' + row.bo
                                        .brand_name +
                                        '</span>';
                                    html += '<br>';
                                    html += '<span class="w3-text-blue">' + number_type +
                                        '</span>';
                                    return html;

                                } else if (row.company_type == 'SBU') {


                                    html += '<span class="text-capitalize">' + row.sbu
                                        .sbu_name +
                                        '</span>';
                                    html += '<br>';
                                    html += '<span class="w3-text-blue">' + number_type +
                                        '</span>';
                                    return html;
                                } else if (row.company_type == 'BU') {


                                    html += '<span class="text-capitalize">' + row.bu
                                        .bu_name +
                                        '</span>';
                                    html += '<br>';
                                    html += '<span class="w3-text-blue">' + number_type +
                                        '</span>';
                                    return html;
                                }
                            }


                        }
                    },
                    {
                        title: 'Allocated Company & Date',
                        render: function(data, type, row) {

                            var allocation_company_type = row.allocation_company_type;
                            var subscription_date = row.subscription_date != '0000-00-00' ? moment(
                                row
                                .subscription_date).format("DD-MMM-YYYY") : '-';
                            if (allocation_company_type == 'BO') {
                                html = '';
                                html += '<span class="text-capitalize">' + row.al_bo
                                    .brand_name +
                                    '</span>';
                                html += '<br>';
                                html += '<span class="w3-text-blue">' + subscription_date +
                                    '</span>';
                                return html;

                            } else if (allocation_company_type == 'SBU') {
                                html = '';
                                html += '<span class="text-capitalize">' + row.al_sbu
                                    .sbu_name +
                                    '</span>';
                                html += '<br>';
                                html += '<span class="w3-text-blue">' + subscription_date +
                                    '</span>';
                                return html;
                            } else if (allocation_company_type == 'BU') {
                                html = '';
                                html += '<span class="text-capitalize">' + row.al_bu
                                    .bu_name +
                                    '</span>';
                                html += '<br>';
                                html += '<span class="w3-text-blue">' + subscription_date +
                                    '</span>';
                                return html;
                            }

                        }
                    },
                    {
                        title: 'Location',
                        render: function(data, type, row) {
                            var location = row.branch ? row.branch.branch_name : 'Empty';
                            var under_pabx_details = row.under_pabx_details ??
                                '-'; // under_pabx_details

                            var html = '';
                            html += '<span class="text-capitalize">' + location + '</span>';
                            html += '<br>';
                            html += '<span class="w3-text-blue">' + under_pabx_details +
                                '</span>';
                            return html;
                        }
                    },
                    {
                        title: 'Status',
                        render: function(data, type, row) {
                            var status = row.status;
                            var html = '';
                            if (status == 'Active') {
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
        }

        function closeModal() {
            $('#newPhoneExtModal').modal('hide');
            $('#emp_id').val('').trigger('change');
            $('#number').val('').trigger('change');
            $('#id').val('');
            $('#assign_date').val('');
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
    </script>
@endsection
