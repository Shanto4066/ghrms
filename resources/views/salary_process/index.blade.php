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

            #selected-company-list {
                display: grid;
                grid-template-columns: 1fr;
                gap: 1px;
                background: #f8fafc;
                border-radius: 8px;
                box-shadow: 0 2px 12px 0 rgba(0, 0, 0, 0.04);
                min-height: 40px;
                transition: box-shadow 0.3s;
            }

            @media (min-width: 768px) {
                #selected-company-list.two-cols {
                    grid-template-columns: 1fr 1fr 1fr;
                }
            }

            .selected-company-row {
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 1px 4px 0 rgba(0, 0, 0, 0.03);
                padding: 4px 8px 4px 8px;
                display: flex;
                align-items: center;
                gap: 1px;
                font-size: 15px;
                font-weight: 500;
            }

            .remove-company-btn {
                color: #ff5a5f !important;
                background: none;
                border: none;
                font-size: 18px !important;
                line-height: 1;
                border-radius: 50%;
                transition: background 0.2s, color 0.2s;
            }

            .remove-company-btn:hover {
                background: #ffeaea;
                color: #d90429 !important;
            }

            .h3title {
                font-family: 'BevanItalic';
                margin-left: 10px;
                font-size: 12px;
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

    <div class="row">
        <div class="col-md-4">
            <div class="box p-5">
                <div class="col-md 12">
                    <div class="my-5"><i class="fa-solid fa-arrow-down-1-9 border rounded-circle p-2 w3-pale-blue"></i><span
                            class="h3title "> Select Parameters</span>
                    </div>
                </div>
                <div class="d-flex flex-column mb-3">
                    <div class="form-group mt-3">
                        <div class="form-label-group in-border">
                            <input type="text" form="form_general" id="process_date" class="form-control"
                                placeholder="Process Date" name="process_date" autocomplete="off">
                            <label for="process_date">Date</label>
                        </div>
                    </div>
                    <div class="form-label-group in-border mt-3">
                        <select form="form_general" class="custom-select w-100 form-control" id="company_type"
                            name="company_type">
                            <option value="">=Select Company Type=</option>
                            <option value="BU">BU</option>
                            <option value="SBU">SBU</option>
                            <option value="BO">BO</option>
                        </select>
                        <label for="company_type">Company Type</label>
                    </div>
                    <div class="form-label-group in-border mt-3">
                        <select form="form_general" class="custom-select w-100 form-control select2" id="company_id"
                            name="company_id">
                            <option selected value="">=Select Company=</option>
                        </select>
                        <label for="company_id">Company Name</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="box p-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="my-5"><i class="fa-solid fa-gear border rounded-circle p-2 w3-pale-green"></i><span
                                id="companyCount" class="h3title "> Company List</span>
                        </div>
                    </div>
                </div>
                <div id="selected-company-list" class="mt-3"></div>
                <button hidden id="process_button" onclick="processSalary()" class="btn btn-primary mt-3">Process</button>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        //date picker
        $('#process_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });

        $('#process_date').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        const BUs = @json($BU);
        const SBUs = @json($SBU);
        const BRANDs = @json($BRAND);

        // bu,sbu,Brand Select

        $(document).ready(function() {
            $('#company_id').select2({
                placeholder: "=No Type Selected="
            });


            $('#company_type').select2({
                placeholder: "=Select Company Type=",
                // width: '100%'
            }).on('change', function() {

                // $("#company_id").empty();
                const company_type = $(this).val();

                //clear company_id

                $('#company_id').val(null).trigger('change');

                if (company_type == 'BU') {
                    $('#company_id').select2({
                        placeholder: "=Select BU=",
                        data: BUs
                    });
                } else if (company_type == 'SBU') {

                    $('#company_id').select2({
                        placeholder: "=Select SBU=",
                        data: SBUs
                    });
                } else if (company_type == 'BO') {
                    $('#company_id').select2({
                        placeholder: "=Select Brand=",
                        data: BRANDs
                    });
                }

            });

            // Handle two-column layout if more than 3 companies
            function updateCompanyListColumns() {
                var $list = $('#selected-company-list');
                var count = $list.children('.selected-company-row').length;
                $('#companyCount').text('Selected Company List' + (count > 0 ? ' (' + count + ')' : ''));
                if (count == 1) {
                    $('#process_button').text('Click For Process (' + count + ') Company');
                } else {
                    $('#process_button').text('Click For Process (' + count + ') Companies');
                }
                if (count > 3) {
                    $list.addClass('two-cols');
                } else {
                    $list.removeClass('two-cols');
                }
                if (count == 0) {
                    // remove attrivute hidden
                    $('#process_button').attr('hidden', 'hidden');
                } else {
                    $('#process_button').removeAttr('hidden');
                }
            }
            // Handle company selection and add to list
            $('#company_id').on('select2:select', function(e) {
                var data = e.params.data;
                if (data.id && data.id !== "") {
                    // Prevent duplicate
                    if ($('#selected-company-list .selected-company-row[data-id="' + data.id + '"]')
                        .length === 0) {
                        var html =
                            '<div class="selected-company-row d-flex align-items-center mb-1 border px-1" data-id="' +
                            data.id + '" style="gap:4px; font-size:14px;">' +
                            '<input type="hidden" name="selected_company_ids[]" value="' + data.id + '">' +
                            '<div style="flex:1 1 0; min-width:0;">' + data.text + '</div>' +
                            '<button type="button" class="remove-company-btn btn btn-link p-0 m-0" style="font-size:14px; color:#dc3545;">&times;</button>' +
                            '</div>';
                        $('#selected-company-list').append(html);
                        updateCompanyListColumns();
                    }
                    // Optionally clear selection after add
                    $('#company_id').val('').trigger('change');
                }
            });
            // Remove company from list
            $(document).on('click', '.remove-company-btn', function() {
                $(this).closest('.selected-company-row').remove();
                updateCompanyListColumns();
            });
        });


        //function if process_date is null then disable company type
        $('#process_date').on('change', function() {
            if ($(this).val() == '') {
                $('#company_type').prop('disabled', true);
            } else {
                $('#company_type').prop('disabled', false);
            }
        });


        function processSalary() {
            // Get process_date
            var process_date = $('#process_date').val();
            var process_date = moment(process_date, 'DD-MMM-YYYY').format('YYYY-MM-DD');

            // Get company_type
            var company_type = $('#company_type').val();

            // Get selected companies (id and text)
            var companies = [];
            $('#selected-company-list .selected-company-row').each(function() {
                var id = $(this).data('id');
                var text = $(this).find('div').first().text().trim();
                companies.push({
                    id: id,
                    text: text
                });
            });

            // Send AJAX POST request
            $.ajax({
                url: "{{ route('SalaryProcess') }}",
                type: "POST",
                data: {
                    process_date: process_date,
                    company_type: company_type,
                    companies: companies,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    // Handle success (show message, redirect, etc.)
                    alert('Salary process started!');
                },
                error: function(xhr) {
                    // Handle error
                    alert('Error processing salary.');
                }
            });
        }
    </script>
@endsection
