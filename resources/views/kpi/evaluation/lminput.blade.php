@extends('../layout/' . $layout)

@section('subhead')
    <title>LM KPI Assessment</title>
    <style>
        .progress {
            background-color: #f0f0f0;
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }

        .user-details {
            border-top: 1px solid #eee;
            padding-top: 1rem;
        }

        .badge {
            font-size: 0.8rem;
            padding: 0.5em 0.8em;
        }

        .input-group {
            width: 150px;
        }

        .progress-animated {
            transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">LM KPI Assessment</h2>

    </div>
    <div class="container-fluid">
        <input type="hidden" id="kpi_assign_id" value="{{ $KpiPerformances[0]->kpi_assign_id }}">
        @php
            $firstPerformance = is_array($KpiPerformances) ? $KpiPerformances[0] : $KpiPerformances->first();
            $employee = $firstPerformance->kpiAssign->emp ?? null;
        @endphp



        @if ($firstPerformance && $firstPerformance->kpiAssign && $firstPerformance->kpiAssign->emp)
            <div class="row">
                <!-- Left Side - User Info -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <img src="{{ asset($employee->image_path ?? 'default-avatar.png') }}" class="rounded-circle"
                                    style="width: 120px; height: 120px; object-fit: cover;">
                                <h4 class="mt-3 mb-1">{{ $employee->full_name ?? 'N/A' }}</h4>
                                <p class="text-muted mb-0">{{ $employee->desig_name ?? 'N/A' }}</p>
                                <p class="text-muted">{{ $employee->depart_name ?? 'N/A' }}</p>
                            </div>

                            <div class="user-details">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted"><i class="fas fa-id-badge text-primary me-2"></i>Employee
                                        ID:</span>
                                    <span>{{ $employee->emp_code ?? 'N/A' }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted"><i class="fas fa-envelope text-success me-2"></i>Email:</span>
                                    <span>{{ $employee->office_email ?? 'N/A' }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted"><i class="fas fa-mobile-alt text-info me-2"></i>Mobile:</span>
                                    <span>{{ $employee->office_mobile ?? 'N/A' }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted"><i class="fas fa-user-tie text-warning me-2"></i>Line
                                        Manager:</span>
                                    <span>{{ $employee->lm_name ?? 'N/A' }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted"><i class="fas fa-user-shield text-danger me-2"></i>HOBU:</span>
                                    <span>{{ $employee->hobu_name ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - KPI Performance Table -->
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="mb-0">KPI Performance Assessment</h5>
                        </div>
                        @php
                            $overallKpiPercent = $firstPerformance->kpiAssign->kpi_percent ?? 0;
                            $overallWeight = $firstPerformance->kpiAssign->achive_weight ?? 0;
                        @endphp
                        <div class="mb-3 p-5">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold">Overall Progress</span>
                                <span class="text-muted">
                                    KPI: {{ $overallKpiPercent }}% | Weight: {{ $overallWeight }}%
                                </span>
                            </div>
                            <div class="progress" style="height: 16px;">
                                <div class="progress-bar bg-success progress-animated" id="overallProgressBar"
                                    style="width: 0%" aria-valuenow="{{ $overallKpiPercent }}" aria-valuemin="0"
                                    aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Frequency</th>
                                            <th>KPI Name</th>
                                            <th>Target</th>
                                            <th>Own Assessment</th>
                                            <th>LM Assessment</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($KpiPerformances as $performance)
                                            <tr class="border">
                                                <td>
                                                    <span
                                                        class="badge bg-primary">{{ $performance->frequency_value }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-column">
                                                        <span
                                                            class="fw-bold">{{ $performance->kpiAssign->kpi->name ?? 'N/A' }}</span>
                                                        <small
                                                            class="text-muted">{{ $performance->kpiAssign->kpi->kra->kra_name ?? 'N/A' }}
                                                            | {{ $performance->id ?? 'N/A' }}</small>
                                                    </div>
                                                </td>
                                                <td>{{ $performance->kpiAssign->target ?? 'N/A' }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-user-check text-primary me-2"></i>
                                                        {{ $performance->own_assessment ?? 'N/A' }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control form-control-sm lm-assessment"
                                                        data-id="{{ $performance->id }}"
                                                        value="{{ $performance->lm_assessment }}" min="0"
                                                        max="100" step="5">
                                                </td>
                                                <td></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!-- Save button below the table -->
                            <div class="d-flex justify-content-end mt-3">
                                <button class="btn btn-primary" id="save-all-assessments">
                                    <i class="fas fa-save me-1"></i> Save All Assessments
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                No KPI performance data found for this employee.
            </div>
        @endif
    </div>
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var progressBar = document.getElementById('overallProgressBar');
            var percent = progressBar.getAttribute('aria-valuenow');
            setTimeout(function() {
                progressBar.style.width = percent + '%';
            }, 200);

            document.getElementById('save-all-assessments').addEventListener('click', function() {
                let updates = [];
                let kpiAssignId = $('#kpi_assign_id').val();
                document.querySelectorAll('.lm-assessment').forEach(function(input) {
                    updates.push({
                        id: input.getAttribute('data-id'),
                        lm_assessment: input.value
                    });
                });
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
                    url: '/kpi/lm-assessment/bulk',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    contentType: 'application/json',
                    data: JSON.stringify({
                        updates: updates,
                        kpi_assign_id: kpiAssignId
                    }),
                    success: function(response) {
                        message('All assessments saved successfully', '#29912b', 'white',
                            'Success', 'Success');
                    },
                    error: function(xhr) {
                        message('Failed to save assessments', '#FF0000', 'white', 'Error',
                            'Error');
                    }
                });
            });
        });
    </script>
@endsection
