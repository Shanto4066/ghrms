@extends('../layout/' . $layout)

@section('subhead')
    <title>Salary Edit</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Salary Edit</h2>

    </div>

    <div class="box p-5">
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column mb-3 mt-5">
                            <div class="form-group mt-3">
                                <div class="form-label-group in-border">
                                    <input type="text" form="form_general" id="salary_date" class="form-control"
                                        placeholder="Process Date" name="salary_date" autocomplete="off">
                                    <label for="salary_date">Date</label>
                                </div>
                            </div>
                            <div class="form-label-group in-border mt-3">
                                <select form="form_general" class="custom-select w-100 form-control select2"
                                    id="company_type" name="company_type" onchange="getCompany(this.value)">
                                    <option value="">=Select Company Type=</option>
                                    <option value="BU">BU</option>
                                    <option value="SBU">SBU</option>
                                    <option value="BO">BO</option>
                                </select>
                                <label for="company_type">Company Type</label>
                            </div>
                            <div class="form-label-group in-border mt-3">
                                <select form="form_general" class="custom-select w-100 form-control select2"
                                    onchange="getAllCompanyEmployee(this.value)" id="company_id" name="company_id">
                                    <option selected value="">=Select Company=</option>
                                </select>
                                <label for="company_id">Company Name</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2();

            // Load companies based on type selection
            $('#company_type').on('change', function() {
                getCompany($(this).val());
            });
        });
        $('#salary_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('#salary_date').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        function getCompany(type) {


            if (type == 'Choose...') {
                $("#company_id").empty();
                var option = "<option value=''>Choose...</option>";
                $("#company_id").append(option).trigger('change');
            }

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                },
                error: function(res) {
                    $("#llogo").removeClass("spinner");

                    var errorMessage = res.status + ': ' + res.statusText
                    message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                },
                type: 'GET',
                url: "{{ route('pimgetCompany') }}", // Route
                data: {
                    'pType': type
                },
                success: function(res) {

                    // $("#machine_id").val(res[0][0]['maid']);
                    var len = 0;
                    if (res.data != null) {
                        len = res.data.length;

                        $("#company_id").empty();
                    }

                    if (len > 0) {
                        for (var i = 0; i < len; i++) {
                            var id = res.data[i].id;
                            var name = res.data[i].name;
                            var cod = res.data[i].cod;
                            if (i == 0) {

                                var option = "<option value='' seleted>=Select Company=</option>";
                            } else {
                                var option = "";
                            }
                            option += "<option value='" + id + "' data-value='" + cod + "'>" + name +
                                " | " + cod.replace('-', '') + "</option>";

                            $("#company_id").append(option).trigger('change');
                        }
                    }

                }
            });
        }

        function getAllCompanyEmployee(com_id) {
            console.log(com_id);

        }
    </script>
@endsection
