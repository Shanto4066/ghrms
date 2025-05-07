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
        <h2 class="fs-lg fw-medium me-auto">Employee KPI Assign</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button type="button" id="newKpiAssign" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kpiassign-modal">
                <i class="fas fa-plus-circle me-2"></i>New KPI Assign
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
    <div class="modal fade" id="kpiassign-modal" tabindex="-1" aria-labelledby="kpiassignModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="kpiassignModalLabel">
                        <i class="fas fa-tasks me-2"></i>Assign KPI
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="kpiAssignForm" class="needs-validation" novalidate>
                        @csrf
                        <div class="row g-3">
                            <!-- Employee Selection -->
                            <div class="col-md-12">
                                <label class="form-label">
                                    <i class="fas fa-users me-1"></i>Select Employees
                                </label>
                                <select class="form-select select2-multiple" id="employees" name="employees[]" multiple >
                                    @foreach($emps as $emp)
                                        <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select at least one employee.</div>
                            </div>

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
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-list-check me-1"></i>KPI
                                </label>
                                <select class="form-select select2" id="kpi" name="kpi_id" required>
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

                            <!-- Frequency Selection -->
                            <div class="col-md-4">
                                <label class="form-label">
                                    <i class="fas fa-clock me-1"></i>Frequency
                                </label>
                                <select class="form-select" id="frequency" name="frequency" required>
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
                                    <i class="fas fa-weight-hanging me-1"></i>Weight (%)
                                </label>
                                <input type="text" class="form-control" id="weight" name="weight" required
                                       oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
                                <div class="invalid-feedback">Please enter a valid weight (0-100).</div>
                            </div>

                            <!-- Measure By Selection -->
                            <div class="col-md-4">
                                <label class="form-label">
                                    <i class="fas fa-ruler me-1"></i>Measure By
                                </label>
                                <select class="form-select" id="measure_by" name="measure_by" required>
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
                                <input type="text" class="form-control" id="target" name="target" required
                                       oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
                                <div class="invalid-feedback">Please enter a valid target number.</div>
                            </div>
                        </div>
                    </form>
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

        // KPI Form Submit
        function storeKpiAssign() {
            // Get the form data
            var formData = $('#kpiAssignForm').serialize();

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                    $("#loading-overlay").show();
                },
                error: function() {
                    $("#llogo").removeClass("spinner");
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
            ajax: "{{ route('kpi.get-kpi-data') }}",
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }],
            columns: [{
                    title: '<i class="fas fa-hashtag me-2"></i>SL#',
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    title: '<i class="fas fa-chart-line me-2"></i>KPI & Kra',
                    render: function(data, type, row) {
                        var kpi = row.name || '';
                        var kra = row.kra.kra_name || '';
                        return '<i class="fas fa-check-circle text-success me-2"></i>' + kpi +
                            '<br><small class="w3-text-blue"><i class="fas fa-list me-2"></i>' + kra +
                            '</small>';
                    }
                },
                {
                    title: '<i class="fas fa-building me-2"></i>Department & Created By',
                    render: function(data, type, row) {
                        var dept = row.kra.department.depart_name || '';
                        var created_by = row.created_by.full_name || '';
                        return '<i class="fas fa-sitemap me-2"></i>' + dept +
                            '<br><small class="w3-text-blue"><i class="fas fa-user me-2"></i>' +
                            created_by + '</small>';
                    }
                },
                {
                    title: '<i class="fas fa-cogs me-2"></i>Actions',
                    render: function(data, type, row) {
                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        html +=
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px" onclick="editKpi(' +
                            JSON.stringify(row).replace(/"/g, '&quot;') + ')">';
                        html += '<i class="fas fa-edit"></i> | EDIT';
                        html += '</button>';
                        html +=
                            '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 80px" onclick="deleteKpi(' +
                            row.id + ')">';
                        html += '<i class="fas fa-trash"></i> | DEL';
                        html += '</button>';
                        html += '</div>';
                        return html;
                    }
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
