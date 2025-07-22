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

            .modern-radio-group {
                display: flex;
                gap: 18px;
            }

            .modern-radio {
                position: relative;
                display: flex;
                align-items: center;
                background: #e0ede1;
                color: #97BC62;
                border: 2px solid #465c27;
                border-radius: 8px;
                padding: 5px 22px 5px 16px;
                font-size: 1.1rem;
                cursor: pointer;
                transition: border-color 0.2s, box-shadow 0.2s;
                min-width: 80px;
                min-width: 146px;
                font-weight: 500;
            }

            .modern-radio .icon {
                margin-right: 10px;
                font-size: 1.3rem;
            }

            .modern-radio input[type="radio"] {
                position: absolute;
                opacity: 0;
                cursor: pointer;
            }

            .modern-radio .checkmark {
                display: none;
                margin-left: 10px;
                color: #97BC62;
                font-size: 1.2rem;
            }

            .modern-radio input[type="radio"]:checked~.checkmark {
                display: inline-block;
            }


            .modern-radio input[type="radio"]:checked~.icon,
            .modern-radio input[type="radio"]:checked~.checkmark {
                color: #164790;
            }

            .modern-radio:has(input[type="radio"]:checked) {
                color: #164790;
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
                    <div class="my-5"><i
                            class="fa-solid fa-arrow-down-1-9 border rounded-circle p-2 w3-pale-blue"></i><span
                            class="h3title "> Select Parameters</span>
                    </div>
                </div>
                <div class="col-md-12 mb-3">
                    <div class="form-group mt-3">
                        <label class="mb-2">Select Type</label>
                        <div class="modern-radio-group d-flex gap-3">
                            <label class="modern-radio">
                                <input type="radio" name="process_type" value="Salary" checked>
                                <span class="icon"><i class="fa-solid fa-money-bill-wave"></i></span>
                                Salary
                                <span class="checkmark"><i class="fa-solid fa-check-double"></i></span>
                            </label>
                            <label class="modern-radio">
                                <input type="radio" name="process_type" value="Bonus">
                                <span class="icon"><i class="fa-solid fa-gift"></i></span>
                                Bonus
                                <span class="checkmark"><i class="fa-solid fa-check-double"></i></span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-3 mb-5" id="bonus-type-group" style="display: none;">
                    <label for="bonus_type" class="mb-2">Bonus Type</label>
                    <select class="form-control" id="bonus_type" name="bonus_type">
                        <option value="">=Select Bonus Type=</option>
                        <option value="Eid al-Fitr">Eid al-Fitr</option>
                        <option value="Eid al-Adha">Eid al-Adha</option>
                        <option value="Special">Special</option>
                        <option value="Incentive">Incentive</option>
                    </select>
                </div>

                <div class="d-flex flex-column mb-3 mt-5">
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

        // console.log(SBUs);


        // Helper to prefix company IDs by type
        function prefixCompanyIds(data, prefix) {
            return data.map(function(item) {
                return {
                    id: prefix + '-' + item.id,
                    // id: item.id,
                    text: item.text,
                    empCount: item.total_emp_per_company
                };
            });
        }

        // bu,sbu,Brand Select

        $(document).ready(function() {
            $('#company_id').select2({
                placeholder: "=No Type Selected="
            });

            // Bind initial event handler
            $('#company_id').on('select2:select', handleCompanySelection);

            $('#company_type').select2({
                placeholder: "=Select Company Type=",
            }).on('change', function() {
                const company_type = $(this).val();

                // Destroy select2 and clear options
                $('#company_id').val(null).trigger('change');
                $('#company_id').select2('destroy');
                $('#company_id').empty();

                if (company_type == 'BU') {
                    $('#company_id').empty();
                    $('#company_id').select2({
                        placeholder: "=Select BU=",
                        data: prefixCompanyIds(BUs, 'BU'),
                        allowClear: true
                    });
                    $('#company_id').val('').trigger('change');
                } else if (company_type == 'SBU') {
                    $('#company_id').empty();
                    $('#company_id').select2({
                        placeholder: "=Select SBU=",
                        data: prefixCompanyIds(SBUs, 'SBU'),
                        allowClear: true
                    });
                    $('#company_id').val('').trigger('change');
                } else if (company_type == 'BO') {
                    $('#company_id').empty();
                    $('#company_id').select2({
                        placeholder: "=Select Brand=",
                        data: prefixCompanyIds(BRANDs, 'BRAND'),
                        allowClear: true
                    });
                    $('#company_id').val('').trigger('change');
                } else {
                    $('#company_id').empty();
                    $('#company_id').select2({
                        placeholder: "=Select Company=",
                        data: [],
                        allowClear: true
                    });
                    $('#company_id').val('').trigger('change');
                }

                // Rebind the select2:select event handler
                $('#company_id').off('select2:select').on('select2:select', handleCompanySelection);
                // Removed backup change event handler to avoid duplicate triggers
            });


            // Function to handle company selection and add to list
            function handleCompanySelection(e) {
                var data = e.params.data;
                var idToAdd = String(data.id);
                var empCount = data.empCount;


                var exists = $('#selected-company-list .selected-company-row').filter(function() {
                    return String($(this).data('id')) === idToAdd;
                }).length > 0;

                if (data.id && data.id !== "") {
                    if (!exists) {
                        var company_type = $('#company_type').val();
                        var html =
                            '<div class="selected-company-row d-flex align-items-center mb-1 border px-1" data-id="' +
                            data.id + '" style="gap:4px; font-size:14px;">' +
                            '<input type="hidden" name="selected_company_ids[]" value="' + data.id + '">' +
                            '<input type="hidden" class="selected-company-type" value="' + company_type + '">' +
                            '<div style="flex:1 1 0; min-width:0;">' + data.text + ' <span class="text-muted">( Total Employee : ' + empCount + ')</span></div>' +
                            '<button type="button" class="remove-company-btn btn btn-link p-0 m-0" style="font-size:14px; color:#dc3545;">&times;</button>' +
                            '</div>';
                        $('#selected-company-list').append(html);
                        updateCompanyListColumns();
                        console.log('Company added to list:', data.text);
                    } else {
                        console.log('Company already exists in list:', data.text);
                    }
                    // Optionally clear selection after add
                    $('#company_id').val('').trigger('change');
                }
            }
            // Remove company from list
            $(document).on('click', '.remove-company-btn', function() {
                $(this).closest('.selected-company-row').remove();
                updateCompanyListColumns();
            });

            $('input[name="process_type"]').on('change', function() {
                if ($(this).val() === 'Bonus') {
                    $('#bonus-type-group').show();
                } else {
                    $('#bonus-type-group').hide();
                    $('#bonus_type').val('');
                }
            });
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
            var process_type = $('input[name="process_type"]:checked').val();

            // Get company_type
            var company_type = $('#company_type').val();

            // Get selected companies (id, raw_id, and text)
            var companies = [];
            $('#selected-company-list .selected-company-row').each(function() {
                var id = $(this).data('id');
                var text = $(this).find('div').first().text().trim();
                var raw_id = id.replace(/^[A-Z\-]+/, '');
                var company_type = $(this).find('.selected-company-type').val();
                companies.push({
                    id: raw_id,
                    text: text,
                    company_type: company_type
                });
            });

            // Get bonus_type if it's a bonus process
            var bonus_type = $('#bonus_type').val();
            var process_type = $('input[name="process_type"]:checked').val();
            // Send AJAX POST request
            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                },
                error: function(res) {
                    $("#llogo").removeClass("spinner");

                    const ErrowArray = res.responseJSON['message'];
                    const EE = res.responseJSON['exception'];
                    const msgs = ErrowArray.split(':');
                    if (EE == 'ErrorException') {
                        message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                    } else {
                        message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                    }
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                    updateCompanyListColumns();
                    // reset company type
                    $('#company_type').val('').trigger('change');
                    $('#bonus_type').val('').trigger('change');
                    $('#selected-company-list').empty();
                    $('#companyCount').text('Selected Company List (0)');
                },
                url: "{{ route('SalaryProcess') }}",
                type: "POST",
                data: {
                    process_type: process_type,
                    bonus_type: bonus_type, // Include bonus_type in the data
                    process_date: process_date,
                    company_type: company_type,
                    companies: companies,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    // Handle success (show message, redirect, etc.)
                    if (response.status) {
                        message(response.message, '#29912b', 'white', 'Success', 'Success');
                        // Reset all items if successful
                        $('#selected-company-list').empty();

                    }
                }
            });
        }
    </script>
@endsection
