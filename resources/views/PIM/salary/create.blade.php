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

        .salary-header {
            background: #07553B !important;
            color: #CED46A !important;
        }

        .allowance-header {
            background: #2BAE66 !important;
            color: #FCF6F5 !important;
        }

        .deduction-header {
            background: #A4193D !important;
            color: #FFDFB9 !important;
        }

        .salaryheader {
            color: #07553B;
            font-size: .8rem;
            padding: 3px;
            border-radius: 5px;
            text-transform: uppercase;
            font-family: 'Montserrat';
        }

        .allowanceheader {
            color: #2BAE66;
            font-size: .8rem;
            padding: 3px;
            border-radius: 5px;
            text-transform: uppercase;
            font-family: 'Montserrat';
        }

        .deductionheader {
            color: #a4193d75;
            font-size: .8rem;
            padding: 3px;
            border-radius: 5px;
            text-transform: uppercase;
            font-family: 'Montserrat';
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium mb-3 me-auto">New Incremented Salary</h2>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="box p-5">
                <div class="row">
                    <input type="hidden" name="emp_mid" value="{{ $emp->id ?? '' }}">
                    <input type="hidden" name="status" value="1">
                    <input type="hidden" name="created_by" value="{{ Auth::user()->id ?? '' }}">
                    <input type="hidden" name="updated_by" value="">
                    <div class="row">
                        <div class="col-md-6">

                            <div class="form-group mt-3">
                                <div class="form-label-group in-border">
                                    <input type="text" id="full_name" class="form-control" placeholder="Enter Full Name"
                                        value="{{ $emp->full_name ?? '' }}" name="full_name" autocomplete="off" readonly>
                                    <label for="full_name">Full Name</label>
                                </div>

                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <div class="form-label-group in-border">
                                    <input type="text" class="form-control" id="effective_from" name="effective_from"
                                        required readonly>
                                    <label for="effective_from">Effective From</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <div class="form-label-group in-border">
                                    <input type="text" class="form-control" id="gross_salary" name="gross_salary"
                                        required>
                                    <label for="gross_salary">Gross Salary</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <div class="form-label-group in-border">
                                    <select class="form-control" id="entry_type" name="entry_type" required disabled>
                                        <option value="">Choose...</option>
                                        <option value="Increment">Increment</option>
                                        <option value="Special Review">Special Review</option>
                                    </select>
                                    <label for="entry_type">Entry Type</label>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="box p-5">
                @if(isset($empSalaryIncrements) && count($empSalaryIncrements) > 0)
                <div class="row">
                    <div class="col-12">
                        <p class="text-center salaryheader">Salary History</p>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Entry Type</th>
                                    <th>Salary</th>
                                    <th>Effective From</th>
                                    <th>Increments</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($empSalaryIncrements as $row)
                                    <tr>
                                        <td>{{ $row->entry_type }}</td>
                                        <td>{{ number_format($row->gross_salary) }}</td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($row->effective_from)->format('d-M-Y') }}
                                            @if(!$loop->first && isset($row->diff_months))
                                                @php
                                                    $months = $row->diff_months;
                                                    $years = intdiv($months, 12);
                                                    $remMonths = $months % 12;
                                                    $parts = [];
                                                    if ($years > 0) $parts[] = $years . 'Y';
                                                    if ($remMonths > 0) $parts[] = $remMonths . 'M';
                                                    $gapText = $months > 0 ? 'After ' . implode(' ', $parts) : '';
                                                @endphp
                                                @if($gapText)
                                                    ({{ $gapText }})
                                                @endif
                                            @endif
                                        </td>
                                        <td>{{ number_format($row->changed_salary) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="box p-5 mt-5">
        <div class="row">
            <div class="col-md-12">

                <div class="row">
                    <div class="col-md-4">
                        <p class="text-center salaryheader">Salary</p>
                        <div id="salary-list-table-wrapper">
                            <table class="table table-bordered align-middle mb-0" id="salary-list-table"
                                style="display:none;">
                                <thead>
                                    <tr>
                                        <th class="salary-header">Item Name</th>
                                        <th class="salary-header">Amount (Tk)</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <p class="text-center allowanceheader">Allowance</p>
                        <div id="allowance-list-table-wrapper">
                            <table class="table table-bordered align-middle mb-0" id="allowance-list-table"
                                style="display:none;">
                                <thead>
                                    <tr>
                                        <th class="allowance-header">Item Name</th>
                                        <th class="allowance-header">
                                            Amount (Tk)
                                            <button type="button" class="btn btn-sm btn-light ms-2" id="addAllowanceBtn" title="Add Allowance">
                                                <i class="fa fa-plus"></i><span class="ms-2">Add More</span>
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <p class="text-center deductionheader">Deduction</p>
                        <div id="deduction-list-table-wrapper">
                            <table class="table table-bordered align-middle mb-0" id="deduction-list-table"
                                style="display:none;">
                                <thead>
                                    <tr>
                                        <th class="deduction-header">Item Name</th>
                                        <th class="deduction-header">
                                            Amount (Tk)
                                            <button type="button" class="btn btn-sm btn-light ms-2" id="addDeductionBtn" title="Add Deduction">
                                                <i class="fa fa-plus"></i><span class="ms-2">Add More</span>
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>



                <div class="row mt-4">
                    <div class="col-12 text-end">
                        <button type="button" class="btn btn-primary" id="saveSalaryBtn">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Allowance Modal -->
    <div class="modal fade" id="allowanceModal" tabindex="-1" aria-labelledby="allowanceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="allowanceModalLabel">Add Allowance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered" id="allAllowanceTable">
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>Amount (Tk)</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- JS will populate -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        const Salarys = @json($Salary);
        const Allowances = @json($Allowance);
        const Deductions = @json($Deduction);
        const salaryDs = @json($salaryDs);

        console.log(Allowances, Deductions);

        let basicSalary = 0;


        //effective_from datepicker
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

        // Disable entry_type by default
        $('#entry_type').prop('disabled', true);

        function toggleEntryType() {
            const grossSalary = parseFloat($('#gross_salary').val().replace(/,/g, '')) || 0;
            if (grossSalary > 0) {
                $('#entry_type').prop('disabled', false);
            } else {
                $('#entry_type').prop('disabled', true);
                $('#entry_type').val('');
            }
        }

        $('#gross_salary').on('input', toggleEntryType);

        function getSalaryIcon(itemName) {
            // Returns [iconClass, color]
            switch (itemName) {
                case 'Basic':
                    return ['fa-money-bill-wave', '#28a745'];
                case 'House Rent':
                    return ['fa-home', '#007bff'];
                case 'Conveyance':
                    return ['fa-bus', '#fd7e14'];
                case 'Medical':
                    return ['fa-briefcase-medical', '#dc3545'];
                case 'AIT':
                    return ['fa-file-invoice-dollar', '#6f42c1'];
                case 'PF':
                    return ['fa-piggy-bank', '#ffc107'];
                case 'Fuel':
                    return ['fa-gas-pump', '#20c997'];
                case 'Mobile':
                    return ['fa-mobile-alt', '#6610f2'];
                default:
                    return ['fa-coins', '#343a40'];
            }
        }

        function formatNumberWithCommas(x) {
            if (x === null || x === undefined || x === '') return '';
            let num = Number(x);
            if (isNaN(num)) return x;
            // If integer, no decimals
            if (Number.isInteger(num)) {
                return num.toLocaleString('en-US');
            } else {
                // Show up to 2 decimals, but remove trailing zeros
                return num.toLocaleString('en-US', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 2
                });
            }
        }

        function renderSalaryList() {
            const $table = $('#salary-list-table');
            const $tbody = $table.find('tbody');
            $tbody.empty();
            const grossSalary = parseFloat($('#gross_salary').val().replace(/,/g, '')) || 0;
            Salarys.forEach(function(item) {
                let amount = '';

                if (item.amount_type === 'Percentage') {
                    amount = (grossSalary * parseFloat(item.percent) / 100).toFixed(0);
                } else {
                    amount = item.flat ?? '';
                }

                if (item.item_name === 'Basic' && amount > 0) {
                    basicSalary = amount;
                }

                amount = formatNumberWithCommas(amount);
                const [iconClass, color] = getSalaryIcon(item.item_name);
                const icon = `<i class=\"fa ${iconClass}\" style=\"color:${color};font-size:1.5em;\"></i>`;
                const row = `<tr style=\"display:none;\">
                    <td>${icon} <span class=\"ms-2\">${item.item_name}</span></td>
                    <td>${amount}</td>
                </tr>`;
                $tbody.append(row);
            });
            if (Salarys.length > 0) {
                $table.show();
                // Animate rows
                $tbody.find('tr').each(function(i) {
                    $(this).delay(100 * i).fadeIn(400);
                });
            } else {
                $table.hide();
            }
        }

        function renderAllowanceList() {
            const $table = $('#allowance-list-table');
            const $tbody = $table.find('tbody');
            $tbody.empty();
            const grossSalary = parseFloat($('#gross_salary').val().replace(/,/g, '')) || 0;
            Allowances.forEach(function(item) {
                let amount = '';
                // Check if item_name exists in salaryDs
                const dsMatch = salaryDs.find(ds => ds.item === item.item_name);
                if (dsMatch) {
                    amount = dsMatch.amount;
                } else if (item.amount_type === 'Percentage') {
                    amount = (grossSalary * parseFloat(item.percent) / 100).toFixed(0);
                } else {
                    amount = item.flat ?? '';
                }
                amount = formatNumberWithCommas(amount);
                const [iconClass, color] = getSalaryIcon(item.item_name);
                const icon = `<i class=\"fa ${iconClass}\" style=\"color:${color};font-size:1.5em;\"></i>`;
                let amountCell = '';
                if (item.editable_item == 1) {
                    amountCell =
                        `<input type=\"text\" class=\"form-control editable-amount\" data-item=\"${item.item_name}\" value=\"${amount}\" style=\"max-width:100px;display:inline-block;\">`;
                } else {
                    amountCell = amount;
                }
                const row = `<tr style=\"display:none;\">
                    <td>${icon} <span class=\"ms-2\">${item.item_name}</span></td>
                    <td>${amountCell}</td>
                </tr>`;
                $tbody.append(row);
            });
            if (Allowances.length > 0) {
                $table.show();
                // Animate rows
                $tbody.find('tr').each(function(i) {
                    $(this).delay(100 * i).fadeIn(400);
                });
            } else {
                $table.hide();
            }
        }

        function renderDeductionList() {
            const $table = $('#deduction-list-table');
            const $tbody = $table.find('tbody');
            $tbody.empty();
            const grossSalary = parseFloat($('#gross_salary').val().replace(/,/g, '')) || 0;
            Deductions.forEach(function(item) {
                let amount = '';
                // Special case for PF/provident fund/pf
                if (["PF", "provident fund", "pf"].includes(item.item_name.trim().toLowerCase())) {
                    amount = (basicSalary * parseFloat(item.percent) / 100).toFixed(0);
                } else {
                    // Check if item_name exists in salaryDs
                    const dsMatch = salaryDs.find(ds => ds.item === item.item_name);
                    if (dsMatch) {
                        amount = dsMatch.amount;
                    } else if (item.amount_type === 'Percentage') {
                        amount = (grossSalary * parseFloat(item.percent) / 100).toFixed(0);
                    } else {
                        amount = item.flat ?? '';
                    }
                }
                amount = formatNumberWithCommas(amount);
                const [iconClass, color] = getSalaryIcon(item.item_name);
                const icon = `<i class=\"fa ${iconClass}\" style=\"color:${color};font-size:1.5em;\"></i>`;
                let amountCell = '';
                if (item.editable_item == 1) {
                    amountCell =
                        `<input type=\"text\" class=\"form-control editable-amount\" data-item=\"${item.item_name}\" value=\"${amount}\" style=\"max-width:100px;display:inline-block;\">`;
                } else {
                    amountCell = amount;
                }
                const row = `<tr style=\"display:none;\">
                    <td>${icon} <span class=\"ms-2\">${item.item_name}</span></td>
                    <td>${amountCell}</td>
                </tr>`;
                $tbody.append(row);
            });
            if (Deductions.length > 0) {
                $table.show();
                // Animate rows
                $tbody.find('tr').each(function(i) {
                    $(this).delay(100 * i).fadeIn(400);
                });
            } else {
                $table.hide();
            }
        }

        $('#entry_type').on('change input', function() {
            renderSalaryList();
            renderAllowanceList();
            renderDeductionList();
        });

        $('#gross_salary').on('blur', function() {
            renderSalaryList();
            renderAllowanceList();
            renderDeductionList();
        });

        // Add event delegation to update salaryDs when an editable input changes
        $(document).on('input', '.editable-amount', function() {
            const itemName = $(this).data('item');
            const newValue = $(this).val().replace(/,/g, '');
            const dsMatch = salaryDs.find(ds => ds.item === itemName);
            if (dsMatch) {
                dsMatch.amount = newValue;
            } else {
                salaryDs.push({
                    item: itemName,
                    amount: newValue
                });
            }
            // Format the value with commas as user types
            const formatted = formatNumberWithCommas(newValue);
            $(this).val(formatted);
        });

        // Add this after other event handlers:
        $('#gross_salary').on('input', function() {
            let value = $(this).val().replace(/,/g, '');
            value = value.replace(/[^0-9.]/g, '');
            const formatted = formatNumberWithCommas(value);
            $(this).val(formatted);
        });

        // --- Save Salary Functionality ---
        $('#saveSalaryBtn').on('click', function() {
            // Collect master data
            const emp_mid = $('input[name="emp_mid"]').val();
            const full_name = $('input[name="full_name"]').val();
            const gross_salary = $('#gross_salary').val().replace(/,/g, '');
            const effective_from = $('#effective_from').val();
            const entry_type = $('#entry_type').val();
            const status = $('input[name="status"]').val();
            const created_by = $('input[name="created_by"]').val();
            const updated_by = $('input[name="updated_by"]').val();

            if (entry_type == '') {
                message('Please select entry type', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            // Prepare master object
            const master = {
                emp_mid,
                full_name,
                gross_salary,
                effective_from,
                entry_type,
                status,
                created_by,
                updated_by
            };

            // Prepare details (salary_ds) array
            const details = [];
            // Salary
            $('#salary-list-table tbody tr').each(function() {
                const item = $(this).find('span.ms-2').text();
                const amount = $(this).find('td:last').text().replace(/,/g, '');
                if (item && amount) {
                    details.push({
                        category: 'Salary',
                        item,
                        amount,
                        effective_from,
                        status,
                        created_by,
                        updated_by,
                        emp_mid
                    });
                }
            });
            // Allowance
            $('#allowance-list-table tbody tr').each(function() {
                const item = $(this).find('span.ms-2').text();
                let amount = '';
                const input = $(this).find('input.editable-amount');
                if (input.length) {
                    amount = input.val().replace(/,/g, '');
                } else {
                    amount = $(this).find('td:last').text().replace(/,/g, '');
                }
                if (item && amount) {
                    details.push({
                        category: 'Allowance',
                        item,
                        amount,
                        effective_from,
                        status,
                        created_by,
                        updated_by,
                        emp_mid
                    });
                }
            });
            // Deduction
            $('#deduction-list-table tbody tr').each(function() {
                const item = $(this).find('span.ms-2').text();
                let amount = '';
                const input = $(this).find('input.editable-amount');
                if (input.length) {
                    amount = input.val().replace(/,/g, '');
                } else {
                    amount = $(this).find('td:last').text().replace(/,/g, '');
                }
                if (item && amount) {
                    details.push({
                        category: 'Deduction',
                        item,
                        amount,
                        effective_from,
                        status,
                        created_by,
                        updated_by,
                        emp_mid
                    });
                }
            });

            // AJAX POST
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
                url: '/pim-salary-store',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    master,
                    details
                },
                success: function(response) {
                    message(response.message, '#29912b', 'white', 'error', 'Success');
                }
            });
        });

        $('#addAllowanceBtn').on('click', function() {
            // 1. Get current allowance items in the table
            const currentItems = [];
            $('#allowance-list-table tbody tr').each(function() {
                const item = $(this).find('span.ms-2').text();
                if (item) currentItems.push(item);
            });

            // 2. Filter Allowances to only those not already in the table
            const availableAllowances = Allowances.filter(a => !currentItems.includes(a.item_name));

            // 3. Build table rows
            const $tbody = $('#allAllowanceTable tbody');
            $tbody.empty();
            availableAllowances.forEach(item => {
                let amountInput = '';
                if (item.editable_item == 1) {
                    amountInput = `<input type="text" class="form-control allowance-modal-amount" data-item="${item.item_name}" value="${item.flat ?? ''}" style="max-width:100px;display:inline-block;">`;
                } else {
                    amountInput = item.flat ?? '';
                }
                $tbody.append(`
                    <tr>
                        <td>${item.item_name}</td>
                        <td>${amountInput}</td>
                        <td>
                            <button type="button" class="btn btn-success btn-sm add-allowance-row" data-item='${JSON.stringify(item)}'>Add</button>
                        </td>
                    </tr>
                `);
            });

            // 4. Show modal
            $('#allowanceModal').modal('show');
        });

        $(document).on('click', '.add-allowance-row', function() {
            const item = JSON.parse($(this).attr('data-item'));
            let amount = '';
            if (item.editable_item == 1) {
                amount = $(this).closest('tr').find('.allowance-modal-amount').val();
            } else {
                amount = item.flat ?? '';
            }

            // Add to salaryDs (if you want to keep it in sync)
            salaryDs.push({
                item: item.item_name,
                amount: amount
            });

            // Optionally, update Allowance table immediately:
            renderAllowanceList();

            // Remove the row from modal table (or close modal if you want)
            $(this).closest('tr').remove();

            // Optionally, close modal if no more items left
            if ($('#allAllowanceTable tbody tr').length === 0) {
                $('#allowanceModal').modal('hide');
            }
        });

        $('#addDeductionBtn').on('click', function() {
            // Your logic to add a new deduction row or open a modal
        });
    </script>
@endsection
