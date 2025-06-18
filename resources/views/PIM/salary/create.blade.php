@extends('../layout/' . $layout)

@section('subhead')
    <title>Salary Details</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        fieldset,
        legend {
            all: revert;
        }

        legend {
            color: #000;
            font-weight: bold;
        }

        .field-set-office-contact {
            border-color: #a74eff73;
            border-style: solid;
        }

        .field-set-personal-contact {
            border-color: #3bfb5d75;
            border-style: solid;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">New Salary</h2>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="box p-5">
                <div class="row">

                    <form action="" id="form_contact">

                        <fieldset class="field-set-office-contact">
                            <legend>Salary Master</legend>
                            <div class="container">
                                <div class="row">
                                    <input type="hidden" name="emp_mid" value="{{ $emp->id ?? '' }}">
                                    <input type="hidden" name="status" value="1">
                                    <input type="hidden" name="created_by" value="{{ Auth::user()->id ?? '' }}">
                                    <input type="hidden" name="updated_by" value="">
                                    <div class="row">
                                        <div class="col-md-6">

                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" id="full_name" class="form-control"
                                                        placeholder="Enter Full Name" value="{{ $emp->full_name ?? '' }}"
                                                        name="full_name" autocomplete="off" readonly>
                                                    <label for="full_name">Full Name</label>
                                                </div>

                                            </div>

                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="number" class="form-control" id="gross_salary"
                                                        name="gross_salary" required>
                                                    <label for="gross_salary">Gross Salary</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <input type="text" class="form-control" id="effective_from"
                                                        name="effective_from" required readonly>
                                                    <label for="effective_from">Effective From</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mt-3">
                                                <div class="form-label-group in-border">
                                                    <select class="form-control" id="entry_type" name="entry_type" required>
                                                        <option value="">Choose...</option>
                                                        <option value="Increment">Increment</option>
                                                        <option value="Special Review">Special Review</option>
                                                    </select>
                                                    <label for="entry_type">Entry Type</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 text-end mt-4">
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </div>
                                    </div>

                                </div>



                            </div>
                        </fieldset>

                        <div class="row my-5">
                            <div class="col-md-6">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2 company_type" id="company_type"
                                        name="company_type" disabled>
                                    </select>
                                    <label for="company_type">Company Type</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control" id="company_id" name="company_id">
                                        <option selected value="">Choose...</option>
                                    </select>
                                    <label for="company_id">Company Name</label>
                                </div>
                            </div>
                        </div>

                        <fieldset class="field-set-personal-contact mt-3">
                            <legend>Details</legend>
                            <div class="container">
                                <div class="row">



                                </div>
                            </div>
                        </fieldset>
                    </form>

                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="box p-5">

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const bus = @json($bus ?? []);
        const sbus = @json($sbus ?? []);
        const brands = @json($brands ?? []);

        const buData = [{
            id: '',
            text: 'Select Company Type'
        }, {
            id: 'BU',
            text: 'BU'
        }, {
            id: 'SBU',
            text: 'SBU'
        }, {
            id: 'BO',
            text: 'BO'
        }];

        $('#company_type').empty().select2({
            width: '100%',
            placeholder: 'Select Company Type',
            data: buData,
        }).on('change', function() {
            const selectedCompanyTypeId = $(this).val();

            let filteredSbus = [];

            if (selectedCompanyTypeId == 'BU') {
                filteredSbus = bus.map(function(item) {
                    return {
                        id: item.id,
                        text: item.bu_name
                    };
                });

            } else if (selectedCompanyTypeId == 'SBU') {
                filteredSbus = sbus.map(function(item) {
                    return {
                        id: item.id,
                        text: item.sbu_name
                    };
                });

            } else if (selectedCompanyTypeId == 'BO') {
                filteredSbus = brands.map(function(item) {
                    return {
                        id: item.id,
                        text: item.brand_name
                    };
                });

            }

            $('#company_id').empty().select2({
                width: '100%',
                placeholder: 'Select Company Name',
                data: filteredSbus
            });

        });

        $('#effective_from').daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            autoApply: true,
            locale: {
                format: 'DD-MMM-YYYY'
            },
            minYear: parseInt(moment().format('YYYY'), 10),
            maxYear: parseInt(moment().add(1, 'year').format('YYYY'), 10)
        });

        // Disable company_type by default
        $('#company_type').prop('disabled', true);

        function toggleCompanyType() {
            const grossSalary = $('#gross_salary').val();
            const entryType = $('#entry_type').val();
            if (grossSalary && entryType) {
                $('#company_type').prop('disabled', false);
            } else {
                $('#company_type').prop('disabled', true);
                $('#company_type').val('').trigger('change');
                $('#company_id').empty().select2({
                    width: '100%',
                    placeholder: 'Select Company Name',
                    data: []
                });
            }
        }

        $('#gross_salary, #entry_type').on('input change', toggleCompanyType);
    </script>
@endsection
