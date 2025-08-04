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
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="card shadow ">
                        <div class="card-body">
                            <form id="myform">

                                <div class="row">
                                    <div class="col-md-6 col-sm-6 col-lg-6">
                                        <div class="form-group mt-2">
                                            <div class="form-label-group in-border">
                                                <select class="form-control form-control-sm select2" name="type"
                                                    form="myform" id="type">
                                                    <option value="" selected>Select One</option>
                                                    <option value="Landline Phone Number">Landline Phone Number</option>
                                                    <option value="Mobile Number">Mobile Number</option>
                                                    <option value="IP Telephone Number">IP Phone Number</option>
                                                    <option value="Extension Number"> Extension Number</option>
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
                                    <div class="col-md-3 col-sm-3 col-lg-3 number_type">

                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                <input id="radio-switch-5" class="form-check-input" type="radio"
                                                    form="myform" checked name="number_type" value="2">
                                                <label class="form-check-label" for="radio-switch-5">Company</label>
                                            </div>

                                            <div class="form-check me-2">
                                                <input id="radio-switch-4" class="form-check-input" type="radio"
                                                    form="myform" name="number_type" value="1">
                                                <label class="form-check-label" for="radio-switch-4">Indivual</label>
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
                                                            class="form-control form-control-sm select2" id="company_type">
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
                                                <input type="text" class="form-control form-control-sm pabx-details"
                                                    id="under_pabx_details" form="myform" name="under_pabx_details"
                                                    required>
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
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-Knob/1.2.13/jquery.knob.min.js"
        integrity="sha512-NhRZzPdzMOMf005Xmd4JonwPftz4Pe99mRVcFeRDcdCtfjv46zPIi/7ZKScbpHD/V0HB1Eb+ZWigMqw94VUVaw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            $('.select2').select2();

            $("#type, #location, #company_type, #allocate_company_type").select2({
                dropdownParent: $("#newPhoneExtModal")
            });

            $('#subscription_company').select2({
                placeholder: "=No Type Selected=",
                dropdownParent: $("#newPhoneExtModal")
            });

        });


        function new_button() {
            $('#newPhoneExtModal').modal('show');
            // $('#newPhoneExtForm')[0].reset();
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
            } else {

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
            // Validate form
            const requiredFields = ['type', 'number','subsc_date'];
            const errors = [];

            requiredFields.forEach(field => {
                console.log(field);

                const value = $(`#${field}`).val();
                if (!value) {
                    errors.push({ field, messages: 'Please fill '+field+' fields.' });
                }
            });

            if (errors.length) {
                const { field, messages } = errors[0];
                message(messages, '#FF0000', 'white', 'error','Error');
                $(`#${field}`).focus();
                return;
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
                        message(response.message, '#29912b', 'white', 'success','Success');
                        $('#newPhoneExtModal').modal('hide');
                        form[0].reset();
                        // Reload DataTable
                        // aTable.ajax.reload();
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: function(xhr) {
                    message('An error occurred while saving the phone extension.', '#FF0000', 'white', 'error','Error');
                }
            });
        }

        DataTable
        aTable = $('#EntryTable').DataTable({
            processing: false,
                serverSide: false,
                ordering: false,
                responsive: true,
                paging: true,
                bDestroy: true,
                pageLength: 10,
            initComplete: function(settings, json) {
                $.switcher();

                const element1 = document.querySelectorAll('#isactive');
                if (element1.length !== 0) {
                    for (var i = 0; i < element1.length; i++) {
                        element1[i].addEventListener('change', function() {

                        });
                    }
                }

            },
            ajax: "{{ route('phone.get-phone-&-extension-data') }}",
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
                    title: 'Type',
                    render: function(data, type, row) {
                        return row.type;
                    }
                },
                {
                    title: 'Number',
                    render: function(data, type, row) {
                        return row.number;
                    }
                },
                {
                    title: "Number Type",
                    render: function(data, type, row) {
                        var number_type = row.number_type == 1 ? 'Individual' : 'Company';
                        var subscription_company = row.subscription_company;

                        if (row.number_type == 1) {
                            return number_type + '(' + row.individual_person_name + ')';

                        } else {

                            if(row.company_type == 'BO'){
                               return subscription_company = number_type+' ('+ row.bo.brand_name+')';
                            }
                            else if(row.company_type == 'SBU'){
                               return subscription_company = number_type+' ('+ row.sbu.sbu_name+')';
                            }else if(row.company_type == 'BU'){
                               return subscription_company = number_type+' ('+ row.bu.bu_name+')';
                            }
                            // return number_type + ' (' + subscription_company + ')';
                        }
                        // return number_type;

                    }
                },
                {
                    title: 'Created By',
                    render: function(data, type, row) {

                        var created_by = row.created_by.name || 'Empty';

                        var time = moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");

                        var html = '';
                        html += '<div class="d-flex flex-column">';
                        html += '<span class="text-black">' + created_by + '</span>';
                        html += '<span class="w3-text-blue">' + time + '</span>';
                        html += '</div>';
                        return html;

                    }
                },
                {
                    title: 'Actions',
                    render: function(data, type, row) {
                        var idd = "'" + row.id + "'";
                        // var kra_name = "'" + row.kra_name + "'";
                        // var department_id = "'" + row.department_id + "'";

                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        // html +=
                        //     '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="edit(' +
                        //     idd + ',' + kra_name + ',' + department_id + ',' + row.status + ');">';
                        // html += '<i class="ri-arrow-up-line"></i> | EDIT</button>';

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

    </script>
@endsection
