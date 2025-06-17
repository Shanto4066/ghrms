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

    <div class="box p-5">
        <div class="row">
            <div class="col-md-4 col-sm-4 col-lg-4">
                <div class="form-label-group in-border mt-3">
                    <select class="custom-select w-100 form-control select2 company_type" id="company_type"
                        name="company_type">
                    </select>
                    <label for="company_type">Company Type</label>
                </div>
            </div>
            <div class="col-md-4 col-sm-4 col-lg-4">
                <div class="form-label-group in-border mt-3">
                    <select class="custom-select w-100 form-control" id="company_id" name="company_id">
                        <option selected value="">Choose...</option>
                    </select>
                    <label for="company_id">Company Name</label>
                </div>
            </div>

        </div>
        <form action="" id="form_contact">

            <fieldset class="field-set-office-contact">
                <legend>Salary Master</legend>
                <div class="container">
                    <div class="row">


                    </div>
                </div>
            </fieldset>

            <fieldset class="field-set-personal-contact mt-3">
                <legend>Details</legend>
                <div class="container">
                    <div class="row">



                    </div>
                </div>
            </fieldset>
        </form>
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

            if(selectedCompanyTypeId == 'BU'){
                filteredSbus = bus.map(function(item) {
                    return {id: item.id, text: item.bu_name};
                });

            }else if(selectedCompanyTypeId == 'SBU'){
                filteredSbus = sbus.map(function(item) {
                    return {id: item.id, text: item.sbu_name};
                });

            }else if(selectedCompanyTypeId == 'BO'){
                filteredSbus = brands.map(function(item) {
                    return {id: item.id, text: item.brand_name};
                });

            }

            $('#company_id').empty().select2({
                width: '100%',
                placeholder: 'Select Company Name',
                data: filteredSbus
            });

        });
    </script>
@endsection
