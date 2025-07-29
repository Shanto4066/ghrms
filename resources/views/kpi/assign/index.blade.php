@extends('../layout/' . $layout)

@section('subhead')
    <title>Team KPIs</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .select2-container--default .select2-selection--single {
            height: 38px !important;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px !important;
            padding-left: 12px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
        }

        .select2-container {
            width: 100% !important;
        }

        .select2-container .select2-selection--single {
            display: flex;
            align-items: center;
        }

        .chart-container {
            position: relative;
            height: 100px;
            width: 100%;
        }

        .kpi-badge {
            min-width: 48px;
            display: inline-block;
            text-align: center;
            font-size: 0.95em;
            font-family: 'Roboto Mono', 'Consolas', monospace;
            padding: 2px 0;
            border-radius: 12px;
        }

        .kpi-progress {
            position: relative;
            height: 10px;
            background: #e9ecef;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 6px;
        }

        .kpi-progress-bar {
            height: 100%;
            border-radius: 6px;
            transition: width 0.4s;
        }

        .kpi-progress-label {
            position: absolute;
            right: 8px;
            top: -18px;
            font-size: 0.85em;
            color: #333;
            font-family: 'Roboto Mono', 'Consolas', monospace;
        }

        .badge.bg-success,
        .badge.bg-warning,
        .badge.bg-danger {
            border-radius: 12px;
            font-weight: 500;
            opacity: 0.9;
        }

        .kpi-status-badge {
            display: inline-flex;
            align-items: center;
            min-width: 90px;
            padding: 4px 14px 4px 10px;
            font-size: 1em;
            font-weight: 500;
            text-align: center;
            border-radius: 8px;
            opacity: 1;
            background: #f4f6fa;
            border: none;
            box-shadow: none;
        }

        .kpi-status-ontrack {
            color: #22b573;
            background: #d4f5e9 !important;
        }

        .kpi-status-behind {
            color: #e6a700;
            background: #fff6d6 !important;
        }

        .kpi-status-risk {
            color: #e74c3c;
            background: #ffd6d6 !important;
        }

        .kpi-status-na {
            color: #50586C;
            background: #DCE2F0 !important;
        }

        .kpi-status-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
            display: inline-block;
            vertical-align: middle;
        }

        .kpi-status-dot.ontrack {
            background: #22b573;
        }

        .kpi-status-dot.behind {
            background: #e6a700;
        }

        .kpi-status-dot.risk {
            background: #e74c3c;
        }

        .kpi-status-dot.na {
            background: #21e503;
        }

        .clickable-value {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #f8f9fa;
            border: 1px solid #e9ecef;
        }

        .clickable-value:hover {
            background: #e9ecef;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .value-badge {
            font-weight: 600;
            font-size: 1.1em;
            color: #2c3e50;
        }

        .clickable-value i {
            font-size: 0.8em;
            opacity: 0.7;
            transition: all 0.2s ease;
        }

        .clickable-value:hover i {
            opacity: 1;
            transform: translateX(2px);
        }

        .progress-bg-success {
            background-color: #d4f5e9 !important;
        }

        .progress-bg-warning {
            background-color: #fff6d6 !important;
        }

        .progress-bg-danger {
            background-color: #ffd6d6 !important;
        }

        .progress-bg-na {
            background-color: #888 !important;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Team KPIs</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button type="button" id="newKpiAssign" class="btn btn-primary" data-bs-toggle="modal"
                data-bs-target="#kpiassign-modal">
                <i class="fas fa-plus-circle me-2"></i>KPI Assign
            </button>
        </div>
    </div>

    <div class="box p-5">
        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y">
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>

    <!-- KPI Modal -->
    <div class="modal fade" id="kpiassign-modal" tabindex="-1" aria-labelledby="kpiassignModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="kpiassignModalLabel">
                        <i class="fas fa-tasks me-2"></i>Assign KPI
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Left side - Form -->
                        <div class="col-md-8">
                            <form id="kpiAssignForm" class="needs-validation" novalidate>
                                @csrf
                                <div class="row g-3">
                                    <!-- Period Selection -->
                                    <div class="col-md-6">
                                        <label class="form-label">
                                            <i class="fas fa-calendar-alt me-1"></i>Period
                                        </label>
                                        <select class="form-select select2" id="period" name="period_id" required>
                                            <option value="">Select Period</option>
                                            @foreach ($periods as $period)
                                                <option value="{{ $period->id }}">{{ $period->period }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">Please select a period.</div>
                                    </div>

                                    <!-- KPI Selection -->
                                    <div class="col-md-6 mb-5">
                                        <label class="form-label">
                                            <i class="fas fa-list-check me-1"></i>KPI
                                        </label>
                                        <select class="form-select select2" id="kpi" name="kpi_id" required disabled>
                                            <option value="">Select KPI</option>
                                            @foreach ($kpis as $kpi)
                                                <option value="{{ $kpi->id }}" data-kra="{{ $kpi->kra->kra_name }}"
                                                    data-department="{{ $kpi->kra->department->depart_name }}">
                                                    {{ $kpi->name }} - {{ $kpi->kra->kra_name }}
                                                    -{{ $kpi->kra->department->depart_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">Please select a KPI.</div>
                                    </div>

                                    <!-- Employee Selection -->
                                    <div class="col-md-12 mt-5">
                                        <label class="form-label">
                                            <i class="fas fa-users me-1"></i>Select Employees
                                        </label>
                                        <select class="form-select select2-multiple" id="employees" name="employees[]"
                                            multiple disabled>
                                            @foreach ($emps as $emp)
                                                <option value="{{ $emp->id }}">{{ $emp->full_name }} -
                                                    [{{ $emp->emp_code }} | {{ $emp->desig_name }} |
                                                    {{ $emp->depart_name }}] </option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">Please select at least one employee.</div>
                                    </div>

                                    <!-- Frequency Selection -->
                                    <div class="col-md-4">
                                        <label class="form-label">
                                            <i class="fas fa-clock me-1"></i>Frequency
                                        </label>
                                        <select class="form-select" id="frequency" name="frequency" required disabled>
                                            <option value="">Select Frequency</option>
                                            <option value="Yearly">Yearly</option>
                                            <option value="Quarterly">Quarterly</option>
                                            <option value="Monthly">Monthly</option>
                                            <option value="Weekly">Weekly</option>
                                        </select>
                                        <div class="invalid-feedback">Please select frequency.</div>
                                    </div>

                                    <!-- Weight Input -->
                                    <div class="col-md-4">
                                        <label class="form-label">
                                            <i class="fas fa-weight-hanging me-1"></i>Weight
                                        </label>
                                        <input type="text" class="form-control" id="weight" name="weight" required
                                            disabled oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
                                        <div class="invalid-feedback">Please enter a valid weight (0-100).</div>
                                    </div>

                                    <!-- Measure By Selection -->
                                    <div class="col-md-4">
                                        <label class="form-label">
                                            <i class="fas fa-ruler me-1"></i>Measure By
                                        </label>
                                        <select class="form-select" id="measure_by" name="measure_by" required disabled>
                                            <option value="">Select Measure</option>
                                            <option value="Number">Number</option>
                                            <option value="Percent">Percent</option>
                                            <option value="Currency Generate">Currency Generate</option>
                                            <option value="Hours Log">Hours Log</option>
                                            <option value="Days">Days</option>
                                            <option value="Weeks">Weeks</option>
                                            <option value="Months">Months</option>
                                            <option value="Binary">Binary</option>
                                            <option value="Rating">Rating</option>
                                            <option value="Score">Score</option>
                                            <option value="Time to Resolve">Time to Resolve</option>
                                            <option value="Deadline">Deadline</option>
                                            <option value="Frequency">Frequency</option>
                                            <option value="Milestone">Milestone</option>
                                        </select>
                                        <div class="invalid-feedback">Please select measure type.</div>
                                        <span class="text-black show-measure-info"
                                            style="font-size: 11px; margin-top: 10px;"></span>
                                    </div>

                                    <!-- Target Input -->
                                    <div class="col-md-12">
                                        <label class="form-label">
                                            <i class="fas fa-bullseye me-1"></i>Target
                                        </label>
                                        <input type="number" class="form-control" id="target" name="target"
                                            required disabled>
                                        <div class="invalid-feedback">Please enter a valid target number.</div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Right side - User Target List -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">
                                        <i class="fas fa-users me-2"></i>Selected Users & Targets
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div id="userTargetList" class="list-group">
                                        <!-- User target items will be added here dynamically -->
                                    </div>
                                    <div id="targetWarning" class="alert alert-warning mt-3 d-none">
                                        <!-- Warning message will be shown here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Close
                    </button>
                    <button type="button" class="btn btn-primary" id="saveKpiAssign" onclick="storeKpiAssign()">
                        <i class="fas fa-save me-1"></i>Save Assignment
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI List Modal -->
    <div class="modal fade" id="kpiListModal" tabindex="-1" aria-labelledby="kpiListModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="kpiListModalLabel">
                        <i class="fas fa-list-check me-2"></i>KPI Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="employee-info mb-4">
                        <h6 class="mb-3"><i class="fas fa-user me-2"></i>Employee Information</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="info-item">
                                    <small class="text-muted">Name</small>
                                    <p class="mb-0 fw-bold" id="empName"></p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-item">
                                    <small class="text-muted">Designation</small>
                                    <p class="mb-0 fw-bold" id="empDesignation"></p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-item">
                                    <small class="text-muted">Department</small>
                                    <p class="mb-0 fw-bold" id="empDepartment"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="kpi-list">
                        <h6 class="mb-3"><i class="fas fa-tasks me-2"></i>KPI List</h6>
                        <div id="kpiListContent"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- kpis delete modal --}}
    <div class="modal fade" id="allAssignkpi" tabindex="-1" aria-labelledby="allAssignkpiLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="allAssignkpiLabel">
                        <i class="fas fa-list-check me-2"></i>All Assign KPI
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped" id="allAssignKpiList">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>KPI Name</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="allAssignKpiBody">
                                <!-- Dynamic content will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        // Global variable to store user targets
        let userTargets = {};

        // Function to update user target list
        function updateUserTargetList() {
            const selectedUsers = $('#employees').val() || [];
            const targetValue = parseFloat($('#weight').val()) || 0;
            let listHtml = '';
            let hasExceeded = false;

            // Clear existing content first
            $('#userTargetList').empty();

            selectedUsers.forEach(userId => {
                const userName = $('#employees option[value="' + userId + '"]').text();
                const currentTarget = Math.round(userTargets[userId] || 0);
                const newTotal = Math.round(currentTarget + targetValue);
                const isExceeded = newTotal > 100;

                if (isExceeded) hasExceeded = true;

                const listItem = $('<div>')
                    .addClass('list-group-item')
                    .addClass(isExceeded ? 'list-group-item-danger' : '')
                    .html(`
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-user me-2"></i>${userName}
                            </div>
                            <div>
                                <span class="badge ${isExceeded ? 'bg-danger' : 'bg-primary'}">
                                    ${currentTarget} + ${targetValue} = ${newTotal}
                                </span>
                            </div>
                        </div>
                    `);

                $('#userTargetList').append(listItem);
            });

            // Update warning message
            if (hasExceeded) {
                if ($('#targetWarning').length === 0) {
                    const warning = $('<div>')
                        .attr('id', 'targetWarning')
                        .addClass('alert alert-warning mt-3')
                        .html(`
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Warning: Total target exceeds 100.
                        `);
                    $('#userTargetList').after(warning);
                }
                $('#saveKpiAssign').prop('disabled', true);
            } else {
                $('#targetWarning').remove();
                $('#saveKpiAssign').prop('disabled', false);
            }
        }

        // Function to validate target input
        function validateTargetInput(value) {
            // Remove any non-numeric characters except decimal point
            value = value.replace(/[^0-9.]/g, '');

            // Ensure only one decimal point
            const parts = value.split('.');
            if (parts.length > 2) {
                value = parts[0] + '.' + parts.slice(1).join('');
            }

            // Update input value
            // $('#target').val(value);

            // Update user target list
            updateUserTargetList();
        }

        $(document).ready(function() {
            // Initialize Select2 for multiple select
            $('#employees').select2({
                dropdownParent: $('#kpiassign-modal'),
                width: '100%',
                placeholder: 'Select employees',
            });

            // Initialize Select2 for single select
            $('#period').select2({
                dropdownParent: $('#kpiassign-modal'),
                width: '100%',
                placeholder: 'Select period',
            });

            $('#kpi').select2({
                dropdownParent: $('#kpiassign-modal'),
                width: '100%',
                placeholder: 'Select KPI',
            });

            // Handle employee selection
            $('#employees').on('change', function() {
                const selectedUsers = $(this).val();
                const periodId = $('#period').val();
                const kpiId = $('#kpi').val();

                // Disable save button during AJAX calls
                $('#saveKpiAssign').prop('disabled', true);

                if (selectedUsers && periodId) {
                    // Clear previous targets
                    userTargets = {};


                    // Get target sum for each selected user
                    selectedUsers.forEach(userId => {
                        $.ajax({
                            url: "{{ route('kpi.assign.getUserTarget') }}",
                            type: "GET",
                            data: {
                                user_id: userId,
                                period_id: periodId,
                                kpi_id: kpiId
                            },
                            success: function(response) {
                                console.log(response);

                                if (response.has_kpi) {
                                    // Remove only the current user from select2
                                    const currentValues = $('#employees').val() || [];
                                    const updatedValues = currentValues.filter(id =>
                                        id !== userId);
                                    $('#employees').val(updatedValues).trigger(
                                        'change');
                                    message('KPI already assigned to this employee',
                                        '#ff0000', 'white', 'info', 'Info');
                                } else {
                                    userTargets[userId] = Math.round(response
                                        .total_weight || 0);
                                    updateUserTargetList();
                                }
                            },
                            complete: function() {
                                // Re-enable save button after all AJAX calls are complete
                                if (Object.keys(userTargets).length === selectedUsers
                                    .length) {
                                    const targetValue = parseFloat($('#weight')
                                        .val()) || 0;
                                    const hasExceeded = Object.values(userTargets).some(
                                        currentTarget =>
                                        Math.round(currentTarget + targetValue) >
                                        100
                                    );
                                    $('#saveKpiAssign').prop('disabled', hasExceeded);
                                }
                            }
                        });
                    });
                } else {
                    updateUserTargetList();
                }
            });

            // Handle target input
            $('#weight').on('input', function() {
                validateTargetInput(this.value);
            });

            // Handle period selection
            $('#period').on('change', function() {
                const isPeriodSelected = $(this).val() !== '';

                // Enable/disable all other fields based on period selection
                $('#kpi').prop('disabled', !isPeriodSelected);
                $('#employees').prop('disabled', !isPeriodSelected);
                $('#frequency').prop('disabled', !isPeriodSelected);
                $('#weight').prop('disabled', !isPeriodSelected);
                $('#measure_by').prop('disabled', !isPeriodSelected);
                $('#target').prop('disabled', !isPeriodSelected);

                // If period is cleared, reset all other fields
                if (!isPeriodSelected) {
                    clearKpiAssignForm();
                    userTargets = {}; // Clear user targets
                }

                // Update Select2 instances
                $('#kpi').select2('destroy').select2({
                    dropdownParent: $('#kpiassign-modal'),
                    width: '100%',
                    placeholder: 'Select KPI',
                    disabled: !isPeriodSelected
                });

                $('#employees').select2('destroy').select2({
                    dropdownParent: $('#kpiassign-modal'),
                    width: '100%',
                    placeholder: 'Select employees',
                    disabled: !isPeriodSelected
                });
            });

            // Form validation
            const form = document.getElementById('kpiAssignForm');
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            });

            // Numeric input validation
            const numericInputs = document.querySelectorAll('input[type="number"]');
            numericInputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value < 0) this.value = 0;
                    if (this.id === 'weight' && this.value > 100) this.value = 100;
                });
            });

            // Reset form and Select2 when modal is closed
            $('#kpiassign-modal').on('hidden.bs.modal', function() {
                clearKpiAssignForm();
            });

            // Reinitialize Select2 when modal is shown
            $('#kpiassign-modal').on('shown.bs.modal', function() {
                $('#employees').select2({
                    dropdownParent: $('#kpiassign-modal'),
                    width: '100%',
                    placeholder: 'Select employees',
                });

                $('#period').select2({
                    dropdownParent: $('#kpiassign-modal'),
                    width: '100%',
                    placeholder: 'Select period',
                });

                $('#kpi').select2({
                    dropdownParent: $('#kpiassign-modal'),
                    width: '100%',
                    placeholder: 'Select KPI',
                });
            });
        });

        // Clear form function
        function clearKpiAssignForm() {
            // Reset the form
            $('#kpiAssignForm')[0].reset();

            // Manually clear Select2 values without triggering change events
            $('#employees').val(null).select2('destroy');
            $('#period').val(null).select2('destroy');
            $('#kpi').val(null).select2('destroy');

            // Reset frequency and measure_by selects
            $('#frequency').val('');
            $('#measure_by').val('');
            $('#weight').val('');
            $('#target').val('');

            // Remove validation classes
            $('#kpiAssignForm').removeClass('was-validated');

            // Clear any error messages
            $('.invalid-feedback').hide();

            // Clear target warning
            $('#targetWarning').remove();

            // Enable save button
            $('#saveKpiAssign').prop('disabled', false);

            // Clear user targets
            userTargets = {};

            // Reinitialize Select2 after a short delay
            setTimeout(function() {
                $('#employees').select2({
                    dropdownParent: $('#kpiassign-modal'),
                    width: '100%',
                    placeholder: 'Select employees'
                });

                $('#period').select2({
                    dropdownParent: $('#kpiassign-modal'),
                    width: '100%',
                    placeholder: 'Select period'
                });

                $('#kpi').select2({
                    dropdownParent: $('#kpiassign-modal'),
                    width: '100%',
                    placeholder: 'Select KPI'
                });
            }, 100);
        }

        // KPI Form Submit
        function storeKpiAssign() {
            // Disable save button during submission
            $('#saveKpiAssign').prop('disabled', true);

            var frequency = $('#frequency').val();
            var measureBy = $('#measure_by').val();
            var weight = $('#weight').val();
            var target = $('#target').val();
            if (frequency == '') {
                message('Please select frequency.', '#A4193D', '#FFDFB9', 'info', 'Warning');
                return false;
            }
            if (weight == '') {
                message('Please enter weight.', '#A4193D', '#FFDFB9', 'info', 'Warning');
                return false;
            }
            if (measureBy == '') {
                message('Please select measure type.', '#A4193D', '#FFDFB9', 'info', 'Warning');
                return false;
            }

            if (target == '') {
                message('Please enter target.', '#A4193D', '#FFDFB9', 'info', 'Warning');
                return false;
            }
            // Get the form data
            var formData = $('#kpiAssignForm').serialize();

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                    $("#loading-overlay").show();
                },
                error: function() {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                    // Re-enable save button on error
                    $('#saveKpiAssign').prop('disabled', false);
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                },
                type: "POST",
                url: "{{ route('store.kpi.assign') }}", // Route
                data: formData,
                success: function(res) {
                    // Close modal first
                    $('#kpiassign-modal').modal('hide');

                    // Reset form without triggering events
                    $('#kpiAssignForm')[0].reset();

                    // Manually clear Select2 values without triggering change events
                    $('#employees').val(null).select2('destroy');
                    $('#period').val(null).select2('destroy');
                    $('#kpi').val(null).select2('destroy');

                    // Reset other form elements
                    $('#frequency').val('');
                    $('#measure_by').val('');
                    $('#weight').val('');
                    $('#target').val('');

                    // Remove validation classes
                    $('#kpiAssignForm').removeClass('was-validated');
                    $('.invalid-feedback').hide();
                    $('#targetWarning').remove();

                    // Clear user targets
                    userTargets = {};

                    // Reload the table
                    aTable.ajax.reload();

                    // Show success message
                    message(res.mes, '#29912b', 'white', 'error', 'Success');

                    // Reinitialize Select2 after a short delay
                    setTimeout(function() {
                        $('#employees').select2({
                            dropdownParent: $('#kpiassign-modal'),
                            width: '100%',
                            placeholder: 'Select employees'
                        });

                        $('#period').select2({
                            dropdownParent: $('#kpiassign-modal'),
                            width: '100%',
                            placeholder: 'Select period'
                        });

                        $('#kpi').select2({
                            dropdownParent: $('#kpiassign-modal'),
                            width: '100%',
                            placeholder: 'Select KPI'
                        });
                    }, 100);
                }
            });
        }

        //DataTable
        aTable = $('#EntryTable').DataTable({
            processing: false,
            serverSide: false,
            ordering: false,
            paging: true,
            pageLength: 5,
            lengthMenu: [
                [5, 10, 50, 100, -1],
                [5, 10, 50, 100, "All"]
            ],
            bDestroy: true,
            language: {
                search: '',
                searchPlaceholder: "Search by anything",
                zeroRecords: 'No records found',
                emptyTable: 'No data available in table',
            },
            ajax: "{{ route('kpi.assign.getList') }}",
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }],
            columns: [{
                    title: '<i class="fas fa-hashtag me-2"></i>SL#',
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    width: '5%'
                },
                {
                    title: '<i class="fas fa-users me-2 text-primary"></i>Employee',
                    render: function(data, type, row) {
                        return '<div class="d-flex flex-column">' +
                            '<span class="fw-bold"><i class="fas fa-user me-2 text-primary"></i>' + (row
                                .full_name || '') + '</span>' +
                            '<small class="text-muted"><i class="fas fa-id-badge me-2 text-info"></i>' + (
                                row.desig_name || '') + '</small>' +
                            '<small class="text-muted"><i class="fas fa-sitemap me-2 text-success"></i>' + (
                                row.depart_name || '') + '</small>' +
                            '</div>';
                    },
                    width: '20%'
                },
                {
                    title: 'Report Line',
                    render: function(data, type, row) {
                        html = '';
                        html += '<span class="fw-bold">LM: </span>' + row.lm_name || '-';
                        html += '<br><span class="fw-bold">HoBu: </span>' + row.hobu_name || '-';
                        if (row.cof_name) {
                            html += '<br><span class="fw-bold">CoF: </span>' + row.cof_name || '-';

                        }
                        return html;
                    }
                },
                {
                    title: '<i class="fas fa-weight-hanging me-2 text-primary"></i>Total Weight/Total KPI',
                    render: function(data, type, row) {
                        const weight = parseFloat(row.total_weight) || 0;
                        const badgeColor = weight === 100 ? 'success' : 'warning';
                        const totalKpi = row.total_kpi || 0;
                        return `
                            <div class="d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-1" style="min-width:120px;">
                                    <span>
                                        <i class="fas fa-weight-hanging text-${badgeColor}" style="font-size:1.2em;"></i>
                                        <span class="ms-1" style="font-size:1.1em;">Total Weight</span>
                                    </span>
                                    <span class="clickable-value clickable-weight"
                                          data-emp-id="${row.emp_id}"
                                          data-type="weight">
                                        <span class="value-badge">${weight}</span>
                                        <i class="fas fa-external-link-alt ms-1 text-primary"></i>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center" style="min-width:120px;">
                                    <span>
                                        <i class="fas fa-list-ol text-info" style="font-size:1.1em;"></i>
                                        <span class="ms-1" style="font-size:1.05em;">Total KPI</span>
                                    </span>
                                    <span class="clickable-value clickable-kpi"
                                          data-emp-id="${row.emp_id}"
                                          data-type="kpi">
                                        <span class="value-badge">${totalKpi}</span>
                                        <i class="fas fa-external-link-alt ms-1 text-primary"></i>
                                    </span>
                                </div>
                            </div>
                        `;
                    },
                    width: '15%'
                },
                {
                    title: '<i class="fas fa-chart-line me-2 text-primary"></i>Progress',
                    render: function(data, type, row) {
                        function progressBar(val, color, label) {
                            val = parseInt(val);
                            return `
                                <div style="margin-bottom: 8px;">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <small class="text-muted">${label}</small>
                                        <small class="text-muted">${val}%</small>
                                    </div>
                                    <div class="progress progress-bg-${color}" style="height: 12px;">
                                        <div class="progress-bar bg-${color} progress-bar-striped progress-bar-animated"
                                            role="progressbar"
                                            style="width: 0%; transition: width 1.5s ease-in-out;"
                                            data-width="${val > 100 ? 100 : val}"
                                            aria-valuenow="${val}"
                                            aria-valuemin="0"
                                            aria-valuemax="100"></div>
                                    </div>
                                </div>
                            `;
                        }

                        // Determine if target is 0 for NA/gray progress
                        const target = parseInt(row.total_kpi_percent) || 0;
                        let colorTarget = '';
                        let colorWeight = '';
                        if (target === 0) {
                            colorTarget = 'na';
                            colorWeight = 'na';
                        } else {
                            colorTarget = row.target_achive_percent >= 80 ? 'success' : (row
                                .target_achive_percent >= 60 ? 'warning' : 'danger');
                            colorWeight = row.weight_achive_percent >= 80 ? 'success' : (row
                                .weight_achive_percent >= 60 ? 'warning' : 'danger');
                        }

                        return `
                            ${progressBar(row.target_achive_percent, colorTarget, 'Target Achievement')}
                            ${progressBar(row.weight_achive_percent, colorWeight, 'Weight Achievement')}
                        `;
                    },
                    width: '20%'
                },
                {
                    title: '<i class="fas fa-traffic-light me-2 text-primary"></i>Status',
                    className: 'text-center',
                    render: function(data, type, row) {
                        const own = parseInt(row.own_assessment) || 0;
                        const target = parseInt(row.total_kpi_percent) || 0;
                        let status = '';
                        let badgeClass = '';
                        let dotClass = '';
                        if (target === 0) {
                            status = 'Assigned';
                            badgeClass = 'kpi-status-badge kpi-status-na';
                            dotClass = 'kpi-status-dot na';
                        } else {
                            const percent = row.target_achive_percent;
                            if (percent >= 80) {
                                status = 'On Track';
                                badgeClass = 'kpi-status-badge kpi-status-ontrack';
                                dotClass = 'kpi-status-dot ontrack';
                            } else if (percent >= 60) {
                                status = 'Behind';
                                badgeClass = 'kpi-status-badge kpi-status-behind';
                                dotClass = 'kpi-status-dot behind';
                            } else {
                                status = 'Risk';
                                badgeClass = 'kpi-status-badge kpi-status-risk';
                                dotClass = 'kpi-status-dot risk';
                            }
                        }
                        return `<span class="${badgeClass} d-inline-flex align-items-center justify-content-center">
                            <span class="${dotClass}" style="margin-right:8px;"></span>
                            ${status}
                        </span>`;
                    },
                    width: '15%'
                },
                {
                    title: '<i class="fas fa-tools me-2 text-primary"></i>Actions',
                    render: function(data, type, row) {
                        var target = parseInt(row.total_kpi_percent) || 0;
                        return '<div class="d-flex gap-2">' +
                            '<button type="button" class="btn btn-sm btn-info" onclick="deleteKpis(' +
                            row.emp_id + ')">' +
                            '<i class="fas fa-eye me-1"></i>View</button>' +
                            '</div>';
                        // return '<div class="d-flex gap-2">' +
                        //     '<button type="button" class="btn btn-sm btn-danger" onclick="deleteKpiAssign(' +
                        //     row.id + ',' + target + ')">' +
                        //     '<i class="fas fa-trash me-1"></i>Delete</button>' +
                        //     '</div>';
                    },
                    width: '13%'
                }
            ]
        });

        function deleteKpis(emp_id) {
            // console.log(id);
            // open modal allAssignkpi
            $('#allAssignkpi').modal('show');
            $.ajax({
                url: "{{ route('kpi.all.assign.list', ['id' => ':id']) }}".replace(':id', emp_id),
                type: "GET",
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
                },
                success: function(response) {
                    // console.log(response);
                    $('#allAssignKpiBody').empty();
                    $.each(response, function(index, item) {
                        // console.log(item);

                        $('#allAssignKpiBody').append(
                            `<tr>
                                <td class="text-center">${index + 1}</td>
                                <td>${item.kpi.name}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteKpiAssign(${item.id}, ${item.target})">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </td>
                            </tr>`
                        );
                    });

                }
            });
        }

        function deleteKpiAssign(id, target) {
            // if (target > 0) {
            //     message('KPI already Evaluated, Can\'t Delete.', '#A4193D', '#FFDFB9', 'info', 'Warning');
            //     return;
            // }
            $.ajax({
                url: "{{ route('kpi.assign.delete', ['id' => ':id']) }}".replace(':id', id),
                type: "GET",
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
                },
                success: function(response) {
                    if (response.success) {
                        message(response.message, '#29912b', 'white', 'success', 'Success');
                        aTable.ajax.reload();
                        $('#allAssignkpi').modal('hide');
                    } else {
                        message(response.message, '#A4193D', '#FFDFB9', 'info', 'Warning');
                    }
                }
            });
        }

        // Edit KPI Function
        function editKpi(row) {
            // Fill the form with the row data
            $('#rowId').val(row.id);
            $('#name').val(row.name);
            $('#kra_id').val(row.kra_id).trigger('change');

            // Show the modal
            $('#kpi-modal').modal('show');
        }


        // Clear form when modal is closed
        $('#kpi-modal').on('hidden.bs.modal', function() {
            $('#kpi-form')[0].reset();
            $('#rowId').val('0');
            $('#kra_id').val('').trigger('change');
        });

        // Handle clicks on weight and KPI numbers
        $(document).on('click', '.clickable-weight, .clickable-kpi', function() {
            const empId = $(this).data('emp-id');
            const type = $(this).data('type');
            const row = aTable.row($(this).closest('tr')).data();

            // Set employee info
            $('#empName').text(row.full_name || '');
            $('#empDesignation').text(row.desig_name || '');
            $('#empDepartment').text(row.depart_name || '');

            // Show loading state
            $('#kpiListContent').html(
                '<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');

            // Show modal
            $('#kpiListModal').modal('show');

            // Fetch KPI details
            $.ajax({
                url: "{{ route('kpi.assign.getEmployeeKpis') }}",
                type: "GET",
                data: {
                    emp_id: empId,
                    type: type
                },
                success: function(response) {
                    let html = '';
                    if (response.kpis && response.kpis.length > 0) {
                        html = '<div class="list-group">';
                        response.kpis.forEach(kpi => {


                            html += `
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1 fw-bold">${kpi.kpi_name} <span class="text-muted" style="font-size: 10px;">| ${kpi.frequency}</span></h6>
                                            <small class="text-muted">
                                                <i class="fas fa-sitemap me-1"></i>${kpi.department}
                                            </small>
                                        </div>

                                        <div class="text-end">
                                            <span class="badge bg-primary">${kpi.weight}</span>
                                            <div class="mt-1">
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar me-1"></i>${kpi.period}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                            <span style='font-size:13px;' class="badge bg-success">Weight Achieved: ${kpi.achive_weight}/${kpi.weight}</span>

                                             <span style='font-size:13px;' class="badge bg-info">Target ${kpi.target} Achieved: ${kpi.kpi_percent}%</span>
                                        </div>
                                </div>
                            `;
                        });
                        html += '</div>';
                    } else {
                        html = '<div class="alert alert-info">No KPIs found for this employee.</div>';
                    }
                    $('#kpiListContent').html(html);
                },
                error: function() {
                    $('#kpiListContent').html(
                        '<div class="alert alert-danger">Error loading KPI details.</div>');
                }
            });
        });

        // Animate progress bars after table draw
        aTable.on('draw.dt', function() {
            setTimeout(function() {
                $('.progress-bar').each(function() {
                    const width = $(this).data('width');
                    $(this).css('width', width + '%');
                });
            }, 100);
        });

        // value of #measure_by
        $('#measure_by').on('change', function() {
            // Clear previous info
            $('.show-measure-info').text('');
            var measureByTexts = $(this).val();

            if (measureByTexts == 'Number') {
                $('.show-measure-info').text('ex: Number -Complete 12 projects, Handle 100 customer tickets');

            } else if (measureByTexts == 'Percent') {
                $('.show-measure-info').text('ex: Percentage (%)- Achieve 95% customer satisfaction');
            } else if (measureByTexts == 'Currency Generate') {
                $('.show-measure-info').text('ex: Currency Generate- BDT. 50,000 in sales');
            } else if (measureByTexts == 'Hours Log') {
                $('.show-measure-info').text('ex: Hours Log- 160 work hours per month');
            } else if (measureByTexts == 'Days') {
                $('.show-measure-info').text('ex: Days- Complete task within 5 days');
            } else if (measureByTexts == 'Weeks') {
                $('.show-measure-info').text('ex: Weeks- Deliver module in 3 weeks');
            } else if (measureByTexts == 'Months') {
                $('.show-measure-info').text('ex: Months- Achieve monthly target for 3 consecutive months');
            } else if (measureByTexts == 'Binary') {
                $('.show-measure-info').text('ex: Binary- (Yes/No) Submit report (Yes/No)');
            } else if (measureByTexts == 'Rating') {
                $('.show-measure-info').text('ex: Rating- Scale Get minimum 4/5 in performance rating');
            } else if (measureByTexts == 'Score') {
                $('.show-measure-info').text(
                    'ex: Score- (Numeric) Achieve at least 80 out of 100 in training assessment');
            } else if (measureByTexts == 'Time to Resolve') {
                $('.show-measure-info').text('ex: Time to Resolve- Resolve issues within 2 hours');
            } else if (measureByTexts == 'Deadline-Based') {
                $('.show-measure-info').text('ex: Deadline-Based Finish task by 25th of the month');
            } else if (measureByTexts == 'Frequency') {
                $('.show-measure-info').text('ex: Frequency- Conduct 2 team meetings per week');
            } else if (measureByTexts == 'Milestone') {
                $('.show-measure-info').text('ex: Milestone-Launch phase 1 by Q2');
            }

        });
    </script>
@endsection
