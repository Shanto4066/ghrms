@extends('../layout/' . $layout)

@section('subhead')
    <title>Salary Process</title>
@endsection


@section('subcontent')
    @push('css')
        <style>
            .select2 {
                width: 100% !important;
                padding: 0;
            }

            .select2-container--default .select2-selection--single {
                background-color: #fff;
                border: 1px solid #aaa;
                border-radius: 4px;
                height: 37px;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 34px;
                position: absolute;
                top: 1px;
                right: 1px;
                width: 20px;
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                color: #444;
                line-height: 36px;
            }

            @media only screen and (max-width: 600px) {
                .margin-top-after-radio {
                    margin-top: 15px;
                }
            }
        </style>
        @if ($dark_mode == 1)
            <style>
                .select2-container--default .select2-selection--single {
                    background-color: #232a3b;
                }

                .select2-search {
                    background-color: #313a55;
                }

                .select2-search input {
                    background-color: #313a55;
                }

                .select2-results {
                    background-color: #313a55;
                }

                .select2-selection {
                    border-color: green;
                    /* example */
                }

                .select2-container--default .select2-selection--single .select2-selection__rendered {
                    color: #f6f7f8 !important;
                    line-height: 28px;
                    outline: none;
                }

                .form-label-group.in-border select~label {
                    left: calc(var(--input-padding-x)/10);
                    top: var(--top-position-in-border);
                    height: auto;
                    color: #dad6d6;
                }

                .form-label-group.in-border input~label {
                    left: calc(var(--input-padding-x)/10);
                    top: var(--top-position-in-border);
                    height: auto;
                    color: #dad6d6;
                }

                .form-label-group.in-border label::after {
                    display: block;
                    position: absolute;
                    height: 4px;
                    top: 50%;
                    left: .7em;
                    right: 100rem;
                    z-index: -1;
                    visibility: hidden;
                }

                .select2-container--default .select2-selection--single {
                    border: 0px solid #aaa !important;
                    border-radius: 4px;
                }
            </style>
        @endif
    @endpush
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Salary Process</h2>
    </div>

    <div class="box p-5">
        <div class="row">
            <div class="col-md-3 col-sm-3 col-lg-3">
                <div class="form-group mt-3">
                    <div class="form-label-group in-border">
                        <input type="text" form="form_general" id="date" class="form-control" placeholder="Date"
                            name="date" autocomplete="off">
                        <label for="date">Date</label>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-3 col-lg-3">
                <div class="form-label-group in-border mt-3">
                    <select form="form_general" class="custom-select w-100 form-control select2"
                        onchange="getCompany(this.value)" id="company_type" name="company_type">
                        <option value="">Choose...</option>

                        <option
                            @isset($emp){{ $emp->company_type == 'BU' ? 'selected' : '' }}                                                @endisset
                            value="BU">BU</option>
                        <option
                            @isset($emp){{ $emp->company_type == 'SBU' ? 'selected' : '' }}                                                @endisset
                            value="SBU">SBU</option>
                        <option
                            @isset($emp){{ $emp->company_type == 'BO' ? 'selected' : '' }}                                                @endisset
                            value="BO">BO</option>
                    </select>
                    <label for="company_type">Company Type</label>
                </div>
            </div>
            <div class="col-md-3 col-sm-3 col-lg-3">
                <div class="form-label-group in-border mt-3">
                    <select form="form_general" class="custom-select w-100 form-control select2"
                        onchange="getMaxEmp(this.options[this.selectedIndex].getAttribute('data-value'))" id="company_id"
                        name="company_id">
                        <option selected value="">Choose...</option>
                    </select>
                    <label for="company_id">Company Name</label>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">

        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Select an option",
                allowClear: true,
                // width: '100%'
            });
        });

        //date picker
        $('#date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,
            // maxDate: new Date(),

            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('input[name="date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        // bu,sbu
        function getCompany(type) {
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

                            var option = "<option value='" + id + "' data-value='" + cod + "'>" + name +
                                " | " +
                                cod.replace('-', '') + "</option>";

                            $("#company_id").append(option).trigger('change');
                        }
                    }

                }
            });
        }

        function getMaxEmp(event) {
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
                url: "{{ route('pimgetMaxEmpCode') }}", // Route
                data: {
                    'dashcode': event
                },
                success: function(res) {
                    //
                }
            });

        }
    </script>
@endsection
