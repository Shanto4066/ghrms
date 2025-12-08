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
                <div class="modal-body">
                    <div class="card shadow ">
                        <div class="card-body">
                            <form id="myform">
                                <input type="hidden" name="id" id="id">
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
                                    <div class="col-md-6">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" class="form-control form-control-sm"
                                                    id="number" name="number" required>
                                                <label for="number">Number</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-sm-6 col-lg-6 number_type">

                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                <input id="radio-switch-5" class="form-check-input" type="radio"
                                                    id="company" form="myform" checked name="number_type" value="2">
                                                <label class="form-check-label" for="radio-switch-5">Company</label>
                                            </div>

                                            <div class="form-check me-2">
                                                <input id="radio-switch-4" class="form-check-input" type="radio"
                                                    form="myform" id="individual" name="number_type" value="1">
                                                <label class="form-check-label" for="radio-switch-4">Indivual</label>
                                            </div>
                                            <div class="form-check me-2 personal-part d-none">
                                                <input id="radio-switch-4" class="form-check-input" type="radio"
                                                    form="myform" id="individual" name="number_type" value="3">
                                                <label class="form-check-label" for="radio-switch-4">Personal</label>
                                            </div>


                                        </div>
                                    </div>

                                    <div class="col-md-9 subscription-section-individual d-none">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <input type="text" class="form-control form-control-sm"
                                                    name="subscribe_by" id="subscribe_by">
                                                <label for="subscribe_by">Subscribe By</label>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 my-3 subscription-section-company">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select name="company_type" form="myform"
                                                            class="form-control form-control-sm select2"
                                                            id="company_type">
                                                            <option value="" selected>Select One</option>
                                                            <option value="BU">BU</option>
                                                            <option value="SBU">SBU</option>
                                                            <option value="BO">BO</option>
                                                        </select>
                                                        <label for="company_type">Company Type</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group mt-2">
                                                    <div class="form-label-group in-border">
                                                        <select name="subscription_company" form="myform"
                                                            class="form-control form-control-sm select2"
                                                            id="subscription_company">
                                                            <option value="" selected>Select One</option>
                                                        </select>
                                                        <label for="subscription_company">Subscription Company</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 my-3">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <select name="allocate_company_type" form="myform"
                                                    class="form-control form-control-sm select2"
                                                    id="allocate_company_type">
                                                    <option value="" selected>Select One</option>
                                                    <option value="BU">BU</option>
                                                    <option value="SBU">SBU</option>
                                                    <option value="BO">BO</option>
                                                </select>
                                                <label for="allocate_company_type">Allocate Company Type</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 my-3">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <select name="allocated_company" form="myform" id="allocated_company"
                                                    class="form-control form-control-sm select2">
                                                    <option value="">Select One</option>
                                                </select>
                                                <label for="allocated_company">Allocated Company</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">
                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                <input id="radio-switch-5" class="form-check-input" type="radio"
                                                    form="myform" name="pabx_sts" checked value="No">
                                                <label class="form-check-label" for="radio-switch-5">Under PABX</label>
                                            </div>

                                            <div class="form-check me-2">
                                                <input id="radio-switch-4" class="form-check-input" type="radio"
                                                    form="myform" name="pabx_sts" value="Yes">
                                                <label class="form-check-label" for="radio-switch-4">Direct</label>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <input type="text" form="myform" form="myform"
                                                    class="form-control daterange subsc_date" name="subsc_date"
                                                    id="subsc_date">
                                                <label for="subscribed_date">Subscribed Date</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">

                                    <div class="col-md-6 ">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <select name="under_pabx_details" form="myform" id="under_pabx_details"
                                                    class="form-control form-control-sm pabx-details select2">
                                                    <option value="" selected>Select One</option>
                                                    <option value="Gulshan HQ Panasonic-KXTDA600-136Ext">
                                                        Gulshan HQ Panasonic-KXTDA600-136Ext
                                                    </option>
                                                    {{-- <option value="Banani Pansonic-TDA100D-72Ext">
                                                        Banani Pansonic-TDA100D-72Ext
                                                    </option> --}}
                                                    <option value="Airport Cargo Panasonic-TA616-24Ext">
                                                        Airport Cargo Panasonic-TA616-24Ext
                                                    </option>

                                                    {{-- <option value="Pan Pacific Sonargaon Panasonic-TDA100D-72Ext">
                                                        Pan Pacific Sonargaon Panasonic-TDA100D-72Ext
                                                    </option> --}}

                                                    <option value="Sylhet Panasonic-TA616-24Ext">
                                                        Sylhet Panasonic-TA616-24Ext
                                                    </option>
                                                    <option value="Chattogram Panasonic-TDA100D-72Ext">
                                                        Chattogram Panasonic-TDA100D-72Ext
                                                    </option>
                                                    <option value="Gulshan HQ SYNWAY-UC500-100Ext">
                                                        Gulshan HQ SYNWAY-UC500-1000Ext
                                                    </option>

                                                    <option value="Gulshan SV SYNWAY-UC500-100Ext">
                                                        Gulshan SV SYNWAY-UC500-1000Ext
                                                    </option>
                                                </select>
                                                {{-- <input type="text" class="form-control form-control-sm pabx-details"
                                                    id="under_pabx_details" form="myform" name="under_pabx_details"
                                                    required> --}}
                                                <label for="under_pabx_details">PABX Details</label>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <select class="form-control form-control-sm select2" name="location"
                                                    form="myform" id="location">
                                                    <option value="" selected>Select One</option>
                                                    @foreach ($branches as $loc)
                                                        <option value="{{ $loc->id }}">{{ $loc->branch_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="location">Location</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <div class="form-label-group in-border">
                                                <textarea name="note" form="myform" class="form-control form-control-sm" id="note" cols="3"
                                                    rows="3"></textarea>
                                                <label for="note">Note</label>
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
                            </form>
                        </div>
                    </div>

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

            $("#type, #location, #company_type, #allocate_company_type, #under_pabx_details").select2({
                dropdownParent: $("#newPhoneExtModal")
            });

            $("#type").change(function() {
                var type = $(this).val();
                if (type == 'Mobile Number') {
                    $('.personal-part').removeClass('d-none');
                }else{
                    $('.personal-part').addClass('d-none');

                }

            });

            $('#subscription_company').select2({
                placeholder: "=No Type Selected=",
                dropdownParent: $("#newPhoneExtModal")
            });

            var aTable = $('#EntryTable').DataTable({
                processing: false,
                serverSide: false,
                ordering: false,
                responsive: true,
                paging: true,
                bDestroy: true,
                pageLength: 10,

                ajax: "{{ route('phone.get-phone-&-extension-data') }}",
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
                        title: 'Number',
                        render: function(data, type, row) {
                            return row.number;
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
                                    var bo = row.bo.brand_name ?? '-';
                                    html += '<span class="text-capitalize">' + bo +
                                        '</span>';
                                    html += '<br>';
                                    html += '<span class="w3-text-blue">' + number_type +
                                        '</span>';
                                    return html;

                                } else if (row.company_type == 'SBU') {

                                    var sbu = row.sbu.sbu_name ?? '-';
                                    html += '<span class="text-capitalize">' + sbu +
                                        '</span>';
                                    html += '<br>';
                                    html += '<span class="w3-text-blue">' + number_type +
                                        '</span>';
                                    return html;
                                } else if (row.company_type == 'BU') {

                                    var bu = row.bu.bu_name ?? '-';
                                    html += '<span class="text-capitalize">' + bu +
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
        }

        function closeModal() {
            $('#newPhoneExtModal').modal('hide');
            // id id null
            $('#id').val('');
            $('#number').val('');
            $('.subscription-section-individual').addClass('d-none');
            $('.subscription-section-company').removeClass('d-none');
            $('.pabx-details').removeAttr('disabled');

            $('.pabx-details').val('');
            $('#subscription_company').empty();
            $('#allocated_company').empty();
            $('#subscription_company').select2({
                placeholder: "=No Type Selected=",
                dropdownParent: $("#newPhoneExtModal")
            });
            $('#allocated_company').select2({
                placeholder: "=No Type Selected=",
                dropdownParent: $("#newPhoneExtModal")
            });
            $('#company_type').val('').trigger('change');
            $('#allocate_company_type').val('').trigger('change');
            $('#type').val('').trigger('change');
            $('#location').val('').trigger('change');
            $('#subsc_date').val('');
            $('#subscribe_by').val('');
            $('#under_pabx_details').val('').trigger('change');
            $('#number').val('');
            $('#note').val('');
            $('input[type=radio][name=pabx_sts][value=No]').prop('checked', true);
            $('input[type=radio][name=number_type][value=2]').prop('checked', true);
            $('input[type=radio][name=number_type][value=1]').prop('checked', false);
            $('input[type=radio][name=pabx_sts][value=Yes]').prop('checked', false);

        }

        $('#subsc_date').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            showDropdowns: true,
            autoUpdateInput: false,
            locale: {
                format: "DD-MMM-YYYY",
            },

        });
        $('input[name="subsc_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        // on change of radio button
        $('input[type=radio][name=pabx_sts]').change(function() {
            if (this.value == 'Yes') {
                // $('.pabx-details').addClass('d-none');
                $('.pabx-details').val('');
                $('.pabx-details').attr('disabled', true);
            } else if (this.value == 'No') {
                $('.pabx-details').attr('disabled', false);
            }
        });

        $('input[type=radio][name=number_type]').change(function() {

            if (this.value == 1) {
                $('.subscription-section-individual').removeClass('d-none');
                $('.subscription-section-company').addClass('d-none');

            } else if (this.value == 2) {

                $('.subscription-section-company').removeClass('d-none');
                $('.subscription-section-individual').addClass('d-none');

            }
        });

        const BUs = @json($BU);
        const SBUs = @json($SBU);
        const BRANDs = @json($BRAND);

        $('#company_type').change(function() {
            var company_type = $(this).val();

            if (company_type == 'BU') {
                $('#subscription_company').empty();
                $('#subscription_company').select2({
                    placeholder: "=Select BU=",
                    data: prefixCompanyIds(BUs, 'BU'),
                    allowClear: true,
                    dropdownParent: $("#newPhoneExtModal")

                });
                $('#subscription_company').val('').trigger('change');
            } else if (company_type == 'SBU') {
                $('#subscription_company').empty();
                $('#subscription_company').select2({
                    placeholder: "=Select SBU=",
                    data: prefixCompanyIds(SBUs, 'SBU'),
                    allowClear: true,
                    dropdownParent: $("#newPhoneExtModal")
                });
                $('#subscription_company').val('').trigger('change');
            } else if (company_type == 'BO') {
                $('#subscription_company').empty();
                $('#subscription_company').select2({
                    placeholder: "=Select Brand=",
                    data: prefixCompanyIds(BRANDs, 'BRAND'),
                    allowClear: true,
                    dropdownParent: $("#newPhoneExtModal")
                });
                $('#subscription_company').val('').trigger('change');
            }

        });

        //allocate_company_type
        $('#allocate_company_type').change(function() {
            var allocate_company_type = $(this).val();

            if (allocate_company_type == 'BU') {
                $('#allocated_company').empty();
                $('#allocated_company').select2({
                    placeholder: "=Select BU=",
                    data: prefixCompanyIds(BUs, 'BU'),
                    allowClear: true,
                    dropdownParent: $("#newPhoneExtModal")

                });
                $('#allocated_company').val('').trigger('change');
            } else if (allocate_company_type == 'SBU') {
                $('#allocated_company').empty();
                $('#allocated_company').select2({
                    placeholder: "=Select SBU=",
                    data: prefixCompanyIds(SBUs, 'SBU'),
                    allowClear: true,
                    dropdownParent: $("#newPhoneExtModal")
                });
                $('#allocated_company').val('').trigger('change');
            } else if (allocate_company_type == 'BO') {
                $('#allocated_company').empty();
                $('#allocated_company').select2({
                    placeholder: "=Select Brand=",
                    data: prefixCompanyIds(BRANDs, 'BRAND'),
                    allowClear: true,
                    dropdownParent: $("#newPhoneExtModal")
                });
                $('#allocated_company').val('').trigger('change');
            }

        });

        function prefixCompanyIds(data, prefix) {
            console.log(data);

            return data.map(function(item) {
                return {
                    // id: prefix + '-' + item.id,
                    id: item.id,
                    text: item.text
                };
            });
        }

        function savePhoneExt() {
            var form = $('#myform');
            var formData = form.serialize();

            var num_type = $('input[type=radio][name=number_type]:checked').val();

            if (num_type == 2) {
                const requiredFields = ['type', 'number', 'company_type', 'subscription_company', 'allocate_company_type',
                    'allocated_company'
                ];
                const errors = [];

                requiredFields.forEach(field => {
                    const value = $(`#${field}`).val();
                    if (!value) {
                        errors.push({
                            field,
                            messages: 'Please fill ' + field + ' fields.'
                        });
                    }
                });

                if (errors.length) {
                    const {
                        field,
                        messages
                    } = errors[0];
                    message(messages, '#FF0000', 'white', 'error', 'Error');
                    $(`#${field}`).focus();
                    return;
                }
            } else if (num_type == 1) {

                // Validate form
                const requiredFields = ['type', 'number', 'subscribe_by', 'allocate_company_type', 'allocated_company'];
                const errors = [];

                requiredFields.forEach(field => {


                    const value = $(`#${field}`).val();
                    if (!value) {
                        errors.push({
                            field,
                            messages: 'Please fill ' + field + ' fields.'
                        });
                    }
                });

                if (errors.length) {
                    const {
                        field,
                        messages
                    } = errors[0];
                    message(messages, '#FF0000', 'white', 'error', 'Error');
                    $(`#${field}`).focus();
                    return;
                }
            }else{
                const requiredFields = ['type', 'number', 'allocate_company_type', 'allocated_company'];
                const errors = [];

                requiredFields.forEach(field => {


                    const value = $(`#${field}`).val();
                    if (!value) {
                        errors.push({
                            field,
                            messages: 'Please fill ' + field + ' fields.'
                        });
                    }
                });

                if (errors.length) {
                    const {
                        field,
                        messages
                    } = errors[0];
                    message(messages, '#FF0000', 'white', 'error', 'Error');
                    $(`#${field}`).focus();
                    return;
                }
            }


            $.ajax({
                type: 'POST',
                url: "{{ route('phone.store') }}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                success: function(response) {
                    if (response.status == 'success') {
                        message(response.message, '#29912b', 'white', 'success', 'Success');
                        $('#newPhoneExtModal').modal('hide');
                        closeModal();
                        // Reload DataTable
                        $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                            // $.switcher();
                        });
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr) {
                    message(xhr.responseJSON.message, '#FF0000', 'white', 'error', 'Error');
                }
            });
        }

        function edit(data) {
            $('#newPhoneExtModal').modal('show');
            $('#type').val(data.type).trigger('change');
            $('#number').val(data.number);

            $('#subsc_date').val(data.subscription_date != '0000-00-00' ? moment(data.subscription_date).format(
                "DD-MMM-YYYY") : '');

            if (data.number_type == 1) {
                $('input[type=radio][name=number_type][value=1]').prop('checked', true);
                $('.subscription-section-individual').removeClass('d-none');
                $('.subscription-section-company').addClass('d-none');
                $('#subscribe_by').val(data.individual_person_name || '');
            } else if (data.number_type == 2){

                $('input[type=radio][name=number_type][value=2]').prop('checked', true);
                $('.subscription-section-individual').addClass('d-none');

            }else{

                $('input[type=radio][name=number_type][value=3]').prop('checked', true);
                $('.personal-part').removeClass('d-none');

            }


            $('#note').val(data.note || '');
            $('#id').val(data.id);
            $('#company_type').val(data.company_type).trigger('change');
            $('#subscription_company').val(data.subscription_company).trigger('change');

            $('#allocate_company_type').val(data.allocation_company_type).trigger('change');
            $('#allocated_company').val(data.allocation_company).trigger('change');

            $('#location').val(data.location).trigger('change');

            if (data.under_pabx == 1) {
                $('input[type=radio][name=pabx_sts][value=No]').prop('checked', true);
                $('.pabx-details').attr('disabled', false);
                $('#under_pabx_details').val(data.under_pabx_details).trigger('change');

                // $('#under_pabx_details').val(data.under_pabx_details || '');
            } else {
                $('input[type=radio][name=pabx_sts][value=Yes]').prop('checked', true);
                $('#under_pabx_details').attr('disabled', true);
            }

        }

        function del(del_id) {
            iziToast.info({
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
                        deleted(del_id);
                        instance.hide({
                            transitionOut: 'fadeOut'
                        }, toast, 'button');

                    }, true],
                    ['<button>NO</button>', function(instance, toast) {

                        instance.hide({
                            transitionOut: 'fadeOut'
                        }, toast, 'button');

                    }],
                ],


            });


        }

        function deleted(del_id) {
            $.ajax({
                type: 'GET',
                url: "{{ route('phone.destroy') }}", // Route
                data: {
                    'del_id': del_id
                },
                success: function(res) {
                    if (res.types == 'e') {
                        message(res.message, '#FF0000', 'white', 'error', 'error');
                    } else {
                        message(res.message, '#29912b', 'white', 'error', 'Success');
                        $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                            // $.switcher();
                        });
                    }
                }
            });
        }
    </script>
@endsection
