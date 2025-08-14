@extends('../layout/' . $layout)

@section('subhead')
    <title>Phone & Ext Report</title>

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
        <h2 class="fs-lg fw-medium me-auto">Phone & Ext Report</h2>
    </div>
    <div class="intro-y box mb-2">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label for=""><b>Company Type</b></label>
                        <select name="company_type" class="form-control form-control-sm select2 mt-1" id="company_type">
                            <option value="">Select One</option>
                            <option value="BU">BU</option>
                            <option value="SBU">SBU</option>
                            <option value="BO">BO</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for=""><b>Company Type</b></label>
                        <select name="company_id" class="form-control form-control-sm select2 mt-1" id="company_id">
                            <option value="">Select One</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>


        <div class="box p-5">

        </div>
    @endsection

    @section('script')
        <script>
            $(document).ready(function() {
                $('.select2').select2();
            });
            const BUs = @json($BU);
            const SBUs = @json($SBU);
            const BRANDs = @json($BRAND);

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
            // on change employee
            $('#company_type').change(function() {

                var company_type = $(this).val();
                if (company_type == 'BU') {
                    $('#company_id').empty();
                    $('#company_id').select2({
                        placeholder: "=Select BU=",
                        data: prefixCompanyIds(BUs, 'BU'),
                        allowClear: true,
                    });
                    $('#company_id').val('').trigger('change');
                } else if (company_type == 'SBU') {
                    $('#company_id').empty();
                    $('#company_id').select2({
                        placeholder: "=Select SBU=",
                        data: prefixCompanyIds(SBUs, 'SBU'),
                        allowClear: true,
                    });
                    $('#company_id').val('').trigger('change');
                } else if (company_type == 'BO') {
                    $('#company_id').empty();
                    $('#company_id').select2({
                        placeholder: "=Select Brand=",
                        data: prefixCompanyIds(BRANDs, 'BRAND'),
                        allowClear: true,
                    });
                    $('#company_id').val('').trigger('change');
                }
            })
        </script>
    @endsection
