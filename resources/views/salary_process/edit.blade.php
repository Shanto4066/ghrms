@extends('../layout/' . $layout)

@section('subhead')
    <title>Salary Edit</title>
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
        <h2 class="fs-lg fw-medium me-auto">Salary Edit</h2>
    </div>

    <form action="" id="form_salary_data">
        <div class="row">
            <div class="col-md-4">
                <div class="row">

                    <div class="col-md-12">
                        <div class="box p-5">
                            <div class="col-md 12">
                                <div class="my-5"><i
                                        class="fa-solid fa-arrow-down-1-9 border rounded-circle p-2 w3-pale-blue"></i><span
                                        class="h3title "> Select Parameters</span>
                                </div>
                            </div>


                            <div class="d-flex flex-column mb-3 mt-5">
                                <div class="form-group mt-3">
                                    <div class="form-label-group in-border">
                                        <input type="text" id="process_date" form="form_salary_data" class="form-control"
                                            placeholder="Process Date" name="process_date" autocomplete="off">
                                        <label for="process_date">Date</label>
                                    </div>
                                </div>
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control" id="company_type" name="company_type">
                                        <option value="">=Select Company Type=</option>
                                        <option value="BU">BU</option>
                                        <option value="SBU">SBU</option>
                                        <option value="BO">BO</option>
                                    </select>
                                    <label for="company_type">Company Type</label>
                                </div>
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2"
                                        onchange="getAllEmployee(this.value)" id="company_id" name="company_id">
                                        <option selected value="">=Select Company=</option>
                                    </select>
                                    <label for="company_id">Company Name</label>
                                </div>

                                <div class="form-label-group in-border mt-3">
                                    <select onchange="getAllEmployeeData(this.value)"
                                        class="custom-select w-100 form-control select2" id="employee_id" name="employee_id"
                                        form="form_salary_data">
                                        <option selected value="">=Select Employee=</option>
                                    </select>
                                    <label for="emp_id">Select Employee</label>
                                </div>


                                <div class="form-check form-switch w-full  mt-3 mt-sm-0 ps-0 d-none" id="hold-toggle">
                                    <label class="form-check-label ms-0 ms-sm-2 w3-text-red" for="show-example-2">[ Hold
                                        Full Salary for this Employee ]</label>
                                    <input id="salary_status" onchange="holdFullSalary()" form="form_salary_data"
                                        class="show-code form-check-input me-0 ms-3" name="salary_status" type="checkbox">
                                </div>



                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2">
                        <div class="box p-5">
                            <div class="col-md 12">
                                <div class="my-5"><i
                                        class="fa-solid fa-user border rounded-circle p-2 w3-pale-blue"></i><span
                                        class="h3title "> Employee Details</span>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover table-sm">
                                    <tbody>
                                        <tr>
                                            <td>Employee Name</td>
                                            <td class="employee_name">-</td>
                                        </tr>
                                        <tr>
                                            <td>Employee Designation</td>
                                            <td class="designation">-</td>
                                        </tr>
                                        <tr>
                                            <td>Department</td>
                                            <td class="department">-</td>
                                        </tr>
                                        <tr>
                                            <td>Employee Type</td>
                                            <td class="employee_type">-</td>
                                        </tr>
                                        <tr>
                                            <td>Company</td>
                                            <td class="company">-</td>
                                        </tr>
                                        <tr>
                                            <td>Joining Date</td>
                                            <td class="doj">-</td>
                                        </tr>
                                        <tr>
                                            <td>Confirmation Date</td>
                                            <td class="cod">-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="row">
                    <div class="col-md-12 salary-section d-none">

                        <div class="box p-5">
                            <h4 class="py-2 px-2 w3-deep-purple"><b>Salary</b></h4>
                            <table class="table table-hover table-sm mt-2" id="salary-table">
                                <tbody id="salary-table">
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2 allowance-section d-none">

                        <div class="box p-5">
                            <h4 class="py-2 px-2 w3-blue"><b>Allowance</b></h4>
                            <table class="table table-hover table-sm mt-2" id="allowance-salary-table">
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2 deduction-section d-none">

                        <div class="box p-5">
                            <h4 class="py-2 px-2 w3-red"><b>Deduction</b></h4>
                            <table class="table table-hover table-sm mt-2" id="deduction-salary-table">
                                <tbody id="deduction-salary-table">
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2 deduction-section d-none">

                        <div class="box p-5">
                            <h4 class="py-2 px-2 w3-yellow"><b>Penalty</b></h4>
                            <table class="table table-hover table-sm mt-2">
                                <tbody id="penalty-table">
                                    <tr>
                                        <td>Charge</td>
                                        <td class="penalty">
                                            <input type="text" form="form_salary_data"
                                                class="form-control form-control-sm" name="charge" value="0.00"
                                                id="charge">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Reason</td>
                                        <td class="reason">
                                            <textarea type="text" form="form_salary_data" class="form-control form-control-sm" name="reason" id="reason"
                                                cols="3" rows="4"></textarea>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="row">
                    <div class="col-md-12 payment-section details d-none">

                        <div class="box p-5">
                            <h4 class="py-2 px-2 w3-teal"><b>Payment Details</b></h4>
                            <table class="table table-hover table-sm mt-2 payment-details-process">
                                <thead>
                                    <tr>
                                        <th>Payment Mode</th>
                                        <th>Account No.</th>
                                        <th>Bank Name</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>

                            </table>
                        </div>
                    </div>

                    <div class="col-md-12 mt-2 payment-section d-none">
                        <div class="box p-5">
                            <div class="col-md 12">
                                <div class="my-5"><i
                                        class="fa-solid fa-dollar border rounded-circle p-2 w3-pale-blue"></i><span
                                        class="h3title"> Salary Summary</span>
                                </div>
                            </div>

                            <table class="table table-hover table-sm">
                                <tbody>
                                    <tr>
                                        <td>Gross Salary</td>
                                        <td class="gross_salary">-</td>
                                    </tr>
                                    <tr>
                                        <td>Allowance</td>
                                        <td class="allowance">-</td>
                                    </tr>
                                    <tr>
                                        <td>Deductions</td>
                                        <td class="deductions">-</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td class="text-start"><strong>Net Salary</strong></td>
                                        <td class="net_salary"><strong>-</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="d-grid gap-2 col-md-6 payment-section d-none mt-4">
                        <button class="btn btn-block btn-danger w-100" type="submit" id="clear">
                            <i class="fa fa-times"></i> &nbsp; Clear
                        </button>
                    </div>
                    <input type="hidden" form="form_salary_data" name="salary_process_id" id="salary_process_id">
                    <div class="d-grid gap-2 col-md-6 payment-section d-none mt-4">
                        <button class="btn btn-block btn-primary w-100 save"

                        type="button" id="save">
                            <i class="fa fa-save"></i> &nbsp; Save
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </form>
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
            $('#employee_id').val(null).trigger('change');
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        const BUs = @json($BU);
        const SBUs = @json($SBU);
        const BRANDs = @json($BRAND);

        // Helper to prefix company IDs by type
        function prefixCompanyIds(data, prefix) {
            return data.map(function(item) {
                return {
                    // id: prefix + '-' + item.id,
                    id: item.id,
                    text: item.text
                };
            });
        }

        // bu,sbu,Brand select
        $(document).ready(function() {
            $('#company_id').select2({
                placeholder: "=No Type Selected="
            });
            $('#employee_id').select2({
                placeholder: "=No Emp Selected="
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
                // employee_id
                $('#employee_id').val(null).trigger('change');
                $('#employee_id').empty();

                if (company_type == 'BU') {
                    $('#company_id').empty();
                    $('#employee_id').empty();

                    $('#company_id').select2({
                        placeholder: "=Select BU=",
                        data: prefixCompanyIds(BUs, 'BU'),
                        allowClear: true
                    });
                    $('#company_id').val('').trigger('change');
                } else if (company_type == 'SBU') {
                    $('#company_id').empty();
                    $('#employee_id').empty();
                    $('#company_id').select2({
                        placeholder: "=Select SBU=",
                        data: prefixCompanyIds(SBUs, 'SBU'),
                        allowClear: true
                    });
                    $('#company_id').val('').trigger('change');
                } else if (company_type == 'BO') {
                    $('#company_id').empty();
                    $('#employee_id').empty();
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
            // Function to handle company selection and add to list
            function handleCompanySelection(e) {
                var data = e.params.data;
                var idToAdd = String(data.id);
                var exists = $('#selected-company-list .selected-company-row').filter(function() {
                    return String($(this).data('id')) === idToAdd;
                }).length > 0;

                if (data.id && data.id !== "") {
                    if (!exists) {
                        var html =
                            '<div class="selected-company-row d-flex align-items-center mb-1 border px-1" data-id="' +
                            data.id + '" style="gap:4px; font-size:14px;">' +
                            '<input type="hidden" name="selected_company_ids[]" value="' + data.id + '">' +
                            '<div style="flex:1 1 0; min-width:0;">' + data.text + '</div>' +
                            '<button type="button" class="remove-company-btn btn btn-link p-0 m-0" style="font-size:14px; color:#dc3545;">&times;</button>' +
                            '</div>';
                        $('#selected-company-list').append(html);
                        updateCompanyListColumns();

                    } else {

                    }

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


        //function if process_date is null then disable company type
        $('#process_date').on('change', function() {
            if ($(this).val() == '') {
                $('#company_type').prop('disabled', true);
            } else {
                $('#company_type').prop('disabled', false);
            }
        });

        function getAllEmployee(companyId) {
            var c_type = $('#company_type').val();
            var processDate = moment($('#process_date').val(), 'DD-MMM-YYYY').format('YYYY-MM-DD');

            if (companyId) {

                $.ajax({
                    url: '/get-employees/' + c_type + '/' + companyId + '/' + processDate,
                    type: 'GET',
                    success: function(data) {
                        $('#employee_id').empty();
                        $('#employee_id').append(new Option('=Select Employee=', '', true, true));
                        $.each(data, function(index, employee) {
                            $('#employee_id').append(new Option(employee.f_name + ' (' + employee
                                .emp_code + ')', employee.id));
                        });

                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching employees:', error);
                        $('#employee_id').empty();
                        $('#employee_id').select2({
                            placeholder: "=No Employees Found=",
                            data: [],
                            allowClear: true
                        }); // Clear the select2 options
                        $('#employee_id').val('').trigger('change');
                    }
                });
            } else {
                console.warn('No company selected');
            }
        }

        function getAllEmployeeData(employeeId) {

            prosess_date = moment($('#process_date').val(), 'DD-MMM-YYYY').format('YYYY-MM-DD');
            if (employeeId) {

                $.ajax({
                    url: '/get-employee-salary/' + employeeId + '/' + prosess_date,
                    type: 'GET',
                    success: function(data) {

                        // employe details

                        $('.employee_name').text(data.employee.full_name + ' (' + data.emp_code + ')');
                        $('.designation').text(data.employee.desig_name);
                        $('.department').text(data.employee.depart_name);
                        $('.employee_type').text(data.employee.status);
                        $('.company').text(data.employee.company);
                        $('.doj').text(data.employee.doj);
                        $('.cod').text(data.employee.cod);

                        // salary

                        let gross_salary = 0;
                        let allowance = 0;
                        let deductions = 0;
                        let net_salary = 0;
                        $('#salary-table tbody').empty();
                        $('#allowance-salary-table tbody').empty();
                        $('#deduction-salary-table tbody').empty();

                        if (data.salary.length == 0) {
                            $('.salary-section').addClass('d-none');
                            $('.allowance-section').addClass('d-none');
                            $('.deduction-section').addClass('d-none');
                        }
                        $.each(data.salary, function(key, value) {
                            if (value.status == 'Hold') {
                                $('#salary_status').prop('checked', true);
                                $('#remark').removeClass('d-none');
                                // $('#remark_val').val(value.remark);
                            } else {
                                // $('#remark_val').val();
                            }

                            if (value.type == 1) {
                                gross_salary += parseFloat(value.amount);
                            } else if (value.type == 2) {
                                allowance += parseFloat(value.amount);
                            } else if (value.type == 3) {
                                deductions += parseFloat(value.amount);
                            }

                            net_salary = parseFloat(gross_salary) + parseFloat(allowance) - parseFloat(
                                deductions);

                            $('#salary_process_id').val(value.salary_process_m_id);
                            if (value.type == 1) {
                                var rowHtml = '<tr class="m-0 p-0">' +
                                    '<td  class="m-0 p-0">' + value.item_name + '</td>' +
                                    '<td  class="m-0 p-0"> <input type="text" disabled class="form-control form-control-sm" form="form_salary_data" name="payroll_id[' +
                                    value.payroll_item_id + ']" value="' +
                                    parseFloat(
                                        value.amount).toLocaleString('en-US') + '">'
                                '</td>' +
                                '</tr>';
                                $('.salary-section').removeClass('d-none');
                                $('#salary-table tbody').append(rowHtml);
                            } else if (value.type == 2) {

                                var rowHtml = '<tr class="m-0 p-0">' +
                                    '<td class="m-0 p-0">' + value.item_name + '</td>' +
                                    '<td class="m-0 p-0"> <input type="text" class="form-control form-control-sm" form="form_salary_data" name="payroll_id[' +
                                    value.payroll_item_id + ']" value="' +
                                    parseFloat(
                                        value.amount).toLocaleString('en-US') + '">'
                                '</td>' +
                                '</tr>';
                                $('.allowance-section').removeClass('d-none');
                                $('#allowance-salary-table tbody').append(rowHtml);
                            } else if (value.type == 3) {

                                var rowHtml = '<tr class="m-0 p-0">' +
                                    '<td class="m-0 p-0">' + value.item_name + '</td>' +
                                    '<td class="m-0 p-0"> <input type="text" class="form-control form-control-sm" form="form_salary_data" name="payroll_id[' +
                                    value.payroll_item_id + ']" value="' +
                                    parseFloat(
                                        value.amount).toLocaleString('en-US') + '">'
                                '</td>' +
                                '</tr>';
                                $('.deduction-section').removeClass('d-none');
                                $('#deduction-salary-table tbody').append(rowHtml);
                            }


                        });

                        $('.gross_salary').text(gross_salary ? gross_salary + ' BDT' : '-');
                        $('.allowance').text(allowance ? allowance + ' BDT' : '-');
                        $('.deductions').text(deductions ? deductions + ' BDT' : '-');
                        $('.net_salary').html('<strong>' + (net_salary ? net_salary + ' BDT' : '-') +
                            '</strong>');


                        // payment details

                        $('.payment-details-process').empty();

                        $.each(data.empPayD, function(index, payment) {
                            var rowHtml = '<tr>' +
                                '<td> <input class="form-control form-control-sm" disabled type="text" value="' +
                                payment.payment_type + '"></td>' +
                                '<td> <input class="form-control form-control-sm" disabled type="text" value="' +
                                (payment.bank_name ? payment.bank_name : '-') + '"></td>' +
                                '<td> <input class="form-control form-control-sm" disabled type="text" value="' +
                                (payment.account_no ? payment.account_no : '-') + '"></td>' +
                                '</tr>';
                            $('.payment-section').removeClass('d-none');
                            $('.payment-details-process').append(rowHtml);
                        });
                        if (data.length == 0) {
                            $('.payment-section').addClass('d-none');
                        }

                        $('#hold-toggle').removeClass('d-none');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching employee salary:', error);
                    }
                });
            } else {
                console.log('No employee selected');
            }
        }

        function holdFullSalary() {
            var toggleStatus = $('#salary_status').prop('checked');

            if (toggleStatus == true) {


                iziToast.info({
                    timeout: 20000,
                    overlay: true,
                    displayMode: 'once',
                    id: 'inputs',
                    zindex: 999,
                    title: 'Are you sure you want to hold the full salary?',
                    message: '',
                    position: 'center',
                    drag: false,
                    inputs: [

                        ['<input type="text" placeholder="Remark" form="form_salary_data" class="form-control" id="remark_val" name="remark">',
                            'keyup',
                            function(instance, toast, input, e) {
                                // console.info(input.value);
                            },
                            true
                        ]

                    ],
                    buttons: [
                        ['<button class="save">Yes</button>', function(instance, toast, button, e, inputs) {

                            save();
                            instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                        }, true],
                        ['<button>No</button>', function(instance, toast, button, e, inputs) {
                            instance.hide({
                                transitionOut: 'fadeOut'
                            }, toast, 'button');
                        }]
                    ],

                });
            } else {
            }
        }

        function save() {
            var allInputs = $("#form_salary_data").serialize();
            var formData = new FormData(form_salary_data);

            $.ajax({
                beforeSend: function() {
                    $('#llogo').show();
                },
                error: function(res) {
                    $('#llogo').hide();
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
                    $('#llogo').hide();
                },
                type: 'POST',
                url: "{{ route('payroll.salary.process.editPost') }}",
                cache: false,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                success: function(res) {

                    if (res.types == 'e') {
                        message(res.message, '#FF0000', 'white', 'error', 'error');

                    } else {

                        message(res.message, '#29912b', 'white', 'error', 'Success');

                        $('.salary-section').addClass('d-none');
                        $('.allowance-section').addClass('d-none');
                        $('.deduction-section').addClass('d-none');
                        $('.payment-section').addClass('d-none');

                        $('#salary-table tbody').empty();
                        $('#allowance-salary-table tbody').empty();
                        $('#deduction-salary-table tbody').empty();
                        $('.payment-details-process').empty();
                        $('.gross_salary').text('-');
                        $('.allowance').text('-');
                        $('.deductions').text('-');
                        $('.net_salary').html('<strong>-</strong>');

                        $('.employee_name').text('-');
                        $('.designation').text('-');
                        $('.department').text('-');
                        $('.employee_type').text('-');
                        $('.company').text('-');
                        $('.doj').text('-');
                        $('.cod').text('-');

                        $('#process_date').val('');
                        $('#employee_id').val(null).trigger('change');
                        $('#company_type').val(null).trigger('change');
                        $('#company_id').val(null).trigger('change');

                        // #hold-toggle
                        $('#hold-toggle').addClass('d-none');
                    }
                }
            });
        }

        $(document).ready(function() {
            $('#clear').click(function() {
                $('.salary-section').addClass('d-none');
                $('.allowance-section').addClass('d-none');
                $('.deduction-section').addClass('d-none');
                $('.payment-section').addClass('d-none');

                $('#salary-table tbody').empty();
                $('#allowance-salary-table tbody').empty();
                $('#deduction-salary-table tbody').empty();
                $('.payment-details-process').empty();
                $('.gross_salary').text('-');
                $('.allowance').text('-');
                $('.deductions').text('-');
                $('.net_salary').html('<strong>-</strong>');

                $('.employee_name').text('-');
                $('.designation').text('-');
                $('.department').text('-');
                $('.employee_type').text('-');
                $('.company').text('-');
                $('.doj').text('-');
                $('.cod').text('-');

                $('#process_date').val('');
                $('#employee_id').val(null).trigger('change');
                $('#company_type').val(null).trigger('change');
                $('#company_id').val(null).trigger('change');
            });

            $('#save').click(function() {
                save();
            });
        })
    </script>
@endsection
