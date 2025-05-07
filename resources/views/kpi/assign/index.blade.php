@extends('../layout/' . $layout)

@section('subhead')
    <title>KPI</title>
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
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Employee KPI</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button type="button" id="newKpiAssign" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kpiassign-modal">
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
    <div class="modal fade" id="kpiassign-modal" tabindex="-1" aria-labelledby="kpiassignModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="kpiassignModalLabel">
                        <i class="fas fa-tasks me-2"></i>Assign KPI
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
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
                                            @foreach($periods as $period)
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
                                            @foreach($kpis as $kpi)
                                                <option value="{{ $kpi->id }}"
                                                        data-kra="{{ $kpi->kra->kra_name }}"
                                                        data-department="{{ $kpi->kra->department->depart_name }}">
                                                    {{ $kpi->kra->kra_name }} - {{ $kpi->kra->department->depart_name }}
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
                                        <select class="form-select select2-multiple" id="employees" name="employees[]" multiple disabled>
                                            @foreach($emps as $emp)
                                                <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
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
                                        <input type="text" class="form-control" id="weight" name="weight" required disabled
                                               oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
                                        <div class="invalid-feedback">Please enter a valid weight (0-100).</div>
                                    </div>

                                    <!-- Measure By Selection -->
                                    <div class="col-md-4">
                                        <label class="form-label">
                                            <i class="fas fa-ruler me-1"></i>Measure By
                                        </label>
                                        <select class="form-select" id="measure_by" name="measure_by" required disabled>
                                            <option value="">Select Measure</option>
                                            <option value="Percent">Percent</option>
                                            <option value="Number">Number</option>
                                            <option value="Time">Time</option>
                                        </select>
                                        <div class="invalid-feedback">Please select measure type.</div>
                                    </div>

                                    <!-- Target Input -->
                                    <div class="col-md-12">
                                        <label class="form-label">
                                            <i class="fas fa-bullseye me-1"></i>Target
                                        </label>
                                        <input type="text" class="form-control" id="target" name="target" required disabled>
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


@endsection

@section('script')
    <script type="text/javascript">
        // Global variable to store user targets
        let userTargets = {};

        // Function to update user target list
        function updateUserTargetList() {
            const selectedUsers = $('#employees').val() || [];
            const targetValue = parseFloat($('#target').val()) || 0;
            let listHtml = '';
            let hasExceeded = false;

            selectedUsers.forEach(userId => {
                const userName = $('#employees option[value="' + userId + '"]').text();
                const currentTarget = Math.round(userTargets[userId] || 0);
                const newTotal = Math.round(currentTarget + targetValue);
                const isExceeded = newTotal > 100;

                if (isExceeded) hasExceeded = true;

                listHtml += `
                    <div class="list-group-item ${isExceeded ? 'list-group-item-danger' : ''}">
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
                    </div>
                `;
            });

            $('#userTargetList').html(listHtml);

            // Update warning message
            if (hasExceeded) {
                $('#targetWarning').removeClass('d-none').html(`
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Warning: Total target exceeds 100.
                `);
                $('#saveKpiAssign').prop('disabled', true);
            } else {
                $('#targetWarning').addClass('d-none');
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
            $('#target').val(value);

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
                                period_id: periodId
                            },
                            success: function(response) {
                                userTargets[userId] = Math.round(response.total_target || 0);
                                updateUserTargetList();
                            },
                            complete: function() {
                                // Re-enable save button after all AJAX calls are complete
                                if (Object.keys(userTargets).length === selectedUsers.length) {
                                    const targetValue = parseFloat($('#target').val()) || 0;
                                    const hasExceeded = Object.values(userTargets).some(currentTarget =>
                                        Math.round(currentTarget + targetValue) > 100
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
            $('#target').on('input', function() {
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
            $('#kpiassign-modal').on('hidden.bs.modal', function () {
                clearKpiAssignForm();
            });

            // Reinitialize Select2 when modal is shown
            $('#kpiassign-modal').on('shown.bs.modal', function () {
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

            // Reset Select2 fields
            $('#employees').val(null).trigger('change');
            $('#period').val(null).trigger('change');
            $('#kpi').val(null).trigger('change');

            // Reset frequency and measure_by selects
            $('#frequency').val('');
            $('#measure_by').val('');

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
        }

        // KPI Form Submit
        function storeKpiAssign() {
            // Disable save button during submission
            $('#saveKpiAssign').prop('disabled', true);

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
                    $('#kpiassign-modal').modal('hide');
                    clearKpiAssignForm(); // Clear form after successful submission
                    aTable.ajax.reload();
                    message(res.mes, '#29912b', 'white', 'error', 'Success');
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
            columns: [
                {
                    title: '<i class="fas fa-hashtag me-2"></i>SL#',
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    width: '5%'
                },
                {
                    title: '<i class="fas fa-users me-2 text-primary"></i>Employee',
                    render: function(data, type, row) {
                        return '<div class="d-flex flex-column">' +
                            '<span class="fw-bold"><i class="fas fa-user me-2 text-primary"></i>' + (row.emp.full_name || '') + '</span>' +
                            '<small class="text-muted"><i class="fas fa-id-badge me-2 text-info"></i>' + (row.emp.desig_name || '') + '</small>' +
                            '<small class="text-muted"><i class="fas fa-sitemap me-2 text-success"></i>' + (row.emp.depart_name || '') + '</small>' +
                            '</div>';
                    },
                    width: '20%'
                },
                {
                    title: '<i class="fas fa-calendar-alt me-2 text-primary"></i>Period',
                    render: function(data, type, row) {
                        const startDate = row.kpi_period.start_date ? moment(row.kpi_period.start_date).format('DD-MMM-YY') : '';
                        const endDate = row.kpi_period.end_date ? moment(row.kpi_period.end_date).format('DD-MMM-YY') : '';
                        return '<div class="d-flex flex-column">' +
                            '<span><i class="fas fa-calendar me-2 text-primary"></i>' + (row.kpi_period.period || '') + '</span>' +
                            '<small class="text-muted"><i class="fas fa-clock me-2 text-info"></i>' + startDate + ' to ' + endDate + '</small>' +
                            '</div>';
                    },
                    width: '15%'
                },
                {
                    title: '<i class="fas fa-chart-line me-2 text-primary"></i>KPI Details',
                    render: function(data, type, row) {
                        return '<div class="d-flex flex-column">' +
                            '<span class="fw-bold"><i class="fas fa-list-check me-2 text-success"></i>' + (row.kpi.name || '') + '</span>' +
                            '<small class="text-muted"><i class="fas fa-sitemap me-2 text-info"></i>' + (row.kpi.kra.kra_name || '') + '</small>' +
                            '</div>';
                    },
                    width: '20%'
                },
                {
                    title: '<i class="fas fa-cogs me-2 text-primary"></i>Settings',
                    render: function(data, type, row) {
                        return '<div class="d-flex flex-column">' +
                            '<span><i class="fas fa-clock me-2 text-info"></i>Frequency: ' + (row.frequency || '') + '</span>' +
                            '<span><i class="fas fa-weight-hanging me-2 text-warning"></i>Weight: ' + (row.weight || '') + '%</span>' +
                            '<span><i class="fas fa-ruler me-2 text-success"></i>Measure: ' + (row.measure_by || '') + '</span>' +
                            '</div>';
                    },
                    width: '20%'
                },
                {
                    title: '<i class="fas fa-bullseye me-2 text-primary"></i>Target',
                    render: function(data, type, row) {
                        return '<div class="d-flex align-items-center">' +
                            '<i class="fas fa-bullseye me-2 text-danger"></i>' + (row.target || '') +
                            '</div>';
                    },
                    width: '10%'
                },
                {
                    title: '<i class="fas fa-tools me-2 text-primary"></i>Actions',
                    render: function(data, type, row) {
                        return '<div class="d-flex gap-2">' +
                            '<button type="button" class="btn btn-sm btn-primary" onclick="editKpiAssign(' + row.id + ')">' +
                            '<i class="fas fa-edit me-1"></i>Edit</button>' +
                            '<button type="button" class="btn btn-sm btn-danger" onclick="deleteKpiAssign(' + row.id + ')">' +
                            '<i class="fas fa-trash me-1"></i>Delete</button>' +
                            '</div>';
                    },
                    width: '20%'
                }
            ]
        });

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
    </script>
@endsection
