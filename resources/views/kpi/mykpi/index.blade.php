@extends('../layout/' . $layout)

@section('subhead')
    <title> My Assigned KPIs</title>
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

        #targetPie {
            max-width: 200px;
            max-height: 200px;
            width: 100% !important;
            height: auto !important;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        /* Important part */
        .modal-body {
            height: 250px;
            overflow-y: auto;
        }

        @media (min-height: 500px) {
            .modal-body {
                height: 400px;
            }
        }

        @media (min-height: 800px) {
            .modal-body {
                height: 600px;
            }
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">My Assigned KPIs</h2>
        <div class="w-sm-auto d-flex mb-3">
            {{-- <a href="{{ route('ownKpi.achivement') }}" class="btn btn-primary"><i class="fas fa-plus-circle me-2"></i>Input
                Achivement
            </a> --}}
        </div>
    </div>

    <div class="row justify-content-center g-1 my-2">
        <div class="col-md-5">
            <div class="card shadow-sm p-4 text-center" style="max-width: 400px; margin: 0 auto;">
                <h5 class="mb-3">{{ $data[0]->full_name ?? '' }}</h5>
                <div class="mb-2 text-muted">{{ $data[0]->desig_name ?? '' }} | {{ $data[0]->depart_name ?? '' }}</div>
                <div class="d-flex justify-content-center align-items-center mb-3 flex-column">
                    <canvas id="targetPie" width="80" height="80"></canvas>
                    <div class="d-flex justify-content-center gap-4 my-2" id="custom-legend">
                        <div class="d-flex align-items-center">
                            <span
                                style="display:inline-block;width:24px;height:12px;background:#22b573;border-radius:2px;margin-right:8px;"></span>
                            <span>Achieved</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span
                                style="display:inline-block;width:24px;height:12px;background:#f7b731;border-radius:2px;margin-right:8px;"></span>
                            <span>Remaining</span>
                        </div>
                    </div>
                </div>
                <div class="mb-2 fw-bold">Target Achievement: <span
                        class="text-success">{{ $data[0]->target_achive_percent ?? 0 }}%</span></div>
                <div class="row mt-4">
                    <div class="col-6">
                        <div class="fw-bold">{{ $data[0]->total_kpi ?? 0 }}</div>
                        <div class="small text-muted">Total KPI</div>
                    </div>
                    <div class="col-6">
                        <div class="fw-bold">{{ $data[0]->total_weight ?? 0 }}</div>
                        <div class="small text-muted">Total Weight</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card shadow-sm p-4 text-center" style="max-width: 400px; margin: 0 auto;">
                <div class="mb-2 fw-bold">Weight Achievement</div>
                <div class="mb-3">
                    <div class="progress progress-bg-success" style="height: 28px;">
                        <div class="progress-bar bg-success" role="progressbar"
                            style="width: {{ $data[0]->weight_achive_percent ?? 0 }}%; font-weight:600; font-size:1.2em;"
                            aria-valuenow="{{ $data[0]->weight_achive_percent ?? 0 }}" aria-valuemin="0"
                            aria-valuemax="100">
                            {{ $data[0]->weight_achive_percent ?? 0 }}%
                        </div>
                    </div>
                </div>
                <div class="small text-muted">This shows your overall weight achievement across all assigned KPIs.</div>
            </div>
        </div>
    </div>

    <div class="box p-5">
        <div class="table-responsive">
            <table class="table table-hover table-striped" id="EntryTable" width="100%">
                <thead>
                    <tr class="intro-y">
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div id="kpi_details" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="kpi-details-form">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header w3-indigo">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">KPI Details</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body">
                        <div class="row" id="spinShowHide" style="display: none">
                            <div class="container position-relative text-center">
                                <div class="row hvr-icon-spin">
                                    <div class="logo">
                                        <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                            height="35" width="35" id="nslogo" class="hvr-icon spinner" />
                                    </div>
                                    <div class="position-absolute top-0 start-0"><img
                                            src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="35"
                                            width="35">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- details here --}}
                        <div class="row">
                            <!-- Employee Info Card -->
                            <div class="col-md-4">

                                <div class="card shadow-sm">
                                    <div class="card-body text-center">
                                        <div class="d-flex aligh-center justify-content-center mb-3">
                                            <img id="emp_image" src="" alt="Employee" class="rounded-circle"
                                                style="width: 100px; height: 100px; object-fit: cover;">
                                        </div>
                                        <h5 id="emp_name" class="mb-1"></h5>
                                        <p id="emp_code" class="text-muted mb-1"><i class="fas fa-id-card me-2"></i></p>
                                        <p id="emp_designation" class="text-muted mb-1"><i class="fas fa-user-tie me-2"></i>
                                        </p>
                                        <p id="emp_department" class="text-muted mb-1"><i class="fas fa-building me-2"></i>
                                        </p>
                                        <p id="emp_company" class="text-muted"><i class="fas fa-industry me-2"></i></p>
                                    </div>
                                </div>

                                <div class="card shadow-sm mt-2 full_evaluation_data">
                                    <table class="table table-sm  table-responsive small">
                                        <thead>
                                            <tr>
                                                <th style="font-size: 10px;">Frequency Value</th>
                                                <th style="font-size: 10px;">Achieve</th>
                                                <th style="font-size: 10px;">LM </th>
                                            </tr>
                                        </thead>
                                        <tbody id="kpi_table_body">

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- KPI Details Card -->
                            <div class="col-md-8">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <h5 class="card-title mb-4"><i class="fas fa-chart-line me-2 text-primary"></i>KPI
                                            Details <span class="mb-0 fw-bold" id="kpi_period"></span></h5>

                                        <!-- KPI Metrics -->
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="border rounded p-3">
                                                    <h6 class="text-muted mb-2"><i class="fas fa-bullseye me-2"></i>KPI
                                                        Name
                                                    </h6>
                                                    <p id="kpi_name" class="mb-0 fw-bold"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <div class="border rounded p-3">
                                                    <h6 class="text-muted mb-2"><i class="fas fa-tasks me-2"></i>KRA</h6>
                                                    <p id="kra_name" class="mb-0 fw-bold"></p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Performance Metrics -->
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="border rounded p-3">
                                                    <h6 class="text-muted mb-2"><i
                                                            class="fas fa-balance-scale me-2"></i>Weight</h6>
                                                    <p id="kpi_weight" class="mb-0 fw-bold"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <div class="border rounded p-3">
                                                    <h6 class="text-muted mb-2"><i class="fas fa-clock me-2"></i>Frequency
                                                    </h6>
                                                    <p class="kpi_frequency" class="mb-0 fw-bold"></p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Target vs Achievement -->
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="border rounded p-3">
                                                    <h6 class="text-muted mb-2"><i class="fas fa-bullseye me-2"></i>Target
                                                    </h6>
                                                    <p id="kpi_target" class="mb-0 fw-bold"></p>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <div class="border rounded p-3">
                                                    <h6 class="text-muted mb-2"><i
                                                            class="fas fa-percentage me-2"></i>Measure By
                                                    </h6>
                                                    <p id="kpi_measere_by" class="mb-0 fw-bold"></p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- User Input Section -->
                                        <div class="row mt-4">
                                            <div class="col-12">
                                                <div class="border rounded p-3">
                                                    <h6 class="text-muted mb-3"><i class="fas fa-edit me-2"></i>Achivement
                                                        Input</h6>
                                                    <div class="row">
                                                        <input type="hidden" id="kpi_assign_id" name="kpi_assign_id">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Frequency Value</label>

                                                            <select name="frequency_value" class="form-select"
                                                                id="frequency_value">

                                                            </select>

                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Own Achivemnet</label>
                                                            <div class="input-group">
                                                                <input type="number" class="form-control"
                                                                    id="own_assessment" name="own_assessment"
                                                                    min="0" step="2">
                                                                {{-- oninput="validateEvaluation(this)" --}}
                                                                <span class="input-group-text"><i
                                                                        class="fa-solid fa-handshake-angle"></i></span>
                                                            </div>
                                                        </div>
                                                        <small class="text-danger" id="evaluation_error"
                                                            style="display: none;">Evaluation cannot exceed target
                                                            value</small>

                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label">Comment</label>
                                                            <textarea class="form-control" placeholder="Write your comment here" id="own_comment" name="own_comment"
                                                                cols="3" rows="2"></textarea>
                                                        </div>

                                                        {{-- <div class="col-md-12 mb-3">
                                                            <label class="form-label">Next Year Goal</label>
                                                            <textarea class="form-control" required placeholder="Write your goal here" id="next_goal" name="next_goal"
                                                                cols="3" rows="2"></textarea>
                                                        </div> --}}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Progress Bar -->
                                        <div class="mt-4">
                                            <h6 class="text-muted mb-2"><i class="fas fa-chart-bar me-2"></i>Performance
                                                Progress</h6>
                                            <div class="progress" style="height: 10px;">
                                                <div id="progress_bar" class="progress-bar" role="progressbar"
                                                    style="width: 0%"></div>
                                            </div>
                                            <div class="d-flex justify-content-between mt-2">
                                                <small class="text-muted"><i
                                                        class="fas fa-bullseye me-1"></i>Target</small>
                                                <small class="text-muted"><i
                                                        class="fas fa-trophy me-1"></i>Achieved</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- details end --}}

                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">
                        <button type="button" data-bs-dismiss="modal" onclick="closeModal()"
                            class="btn btn-sm btn-warning hvr-grow me-1"><i data-feather="x" class="w-4 h-4"></i>
                            Cancel</button>


                        <button type="button" onclick="submitAssessment()" class="btn btn-sm btn-success hvr-grow">
                            <i class="fas fa-check-circle me-1"></i>Submit
                        </button>
                    </div>
                    <!-- END: Modal Footer -->
                </form>
            </div>
        </div>
    </div>
    {{-- final comment modal auto open -- --}}
    @if ($data->count() > 0)
        @if ($final_comment == null)
            {{-- modal open when click this page --}}
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Please Enter Your Final Comment</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="card">
                                <div class="card-body">
                                    <form id="finalCommentForm">
                                        <div class="mb-1">
                                            <label for="finalComment" class="form-label"><b>Final Comment</b></label>
                                            <textarea class="form-control" id="finalComment" rows="14" placeholder="Your accomplishments this year, goals for next year and your expectations.."></textarea>
                                        </div>
                                        <input type="hidden" id="final_comment_emp_id"
                                            value="{{ $data[0]->emp_id ?? '' }}">
                                        <input type="hidden" id="final_comment_year" value="{{ $year ?? '' }}">
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" onclick="submitFinalComment()" class="btn btn-primary">Save
                                changes</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
@endsection

@section('script')
    <script type="text/javascript">
        var YearlyValue = '';


        $('#frequency_value').select2({
            dropdownParent: $('#kpi_details'),
            width: '100%',
            placeholder: '=Frequency Value=',
        });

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
            ajax: "{{ route('ownKpi.myKpiData') }}",
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }],
            columns: [{
                    title: '#SL',
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    title: 'KPI & Kra',
                    render: function(data, type, row) {
                        var kpi = row.kpi.name || '';
                        var kra = row.kpi.kra.kra_name || '';
                        return '<i class="fas fa-check-circle text-success me-2"></i>' + kpi +
                            '<br><small class="text-primary"><i class="fas fa-list me-2"></i>' + kra +
                            '</small>';
                    }
                },
                {
                    title: 'Period & Frequency',
                    render: function(data, type, row) {
                        var frequency = row.frequency || '';
                        var period = moment(row.kpi_period.start_date).format('DD-MMM-YYYY') + ' to ' +
                            moment(row.kpi_period.end_date).format('DD-MMM-YYYY') || '';
                        return '<i class="fas fa-calendar text-info me-2"></i>' + period +
                            '<br><small class="text-primary"><i class="fas fa-sitemap me-2"></i>' +
                            frequency + '</small>';
                    }
                },
                {
                    title: 'Weight',
                    render: function(data, type, row) {
                        var weight = row.weight || '';
                        var measure_by = row.measure_by || '';
                        return '<i class="fas fa-balance-scale text-danger me-2"></i>' + weight + '';
                    }
                },
                {
                    title: 'Target & Measure By',
                    render: function(data, type, row) {
                        var target = row.target || '';
                        var measure_by = row.measure_by || '';

                        return '<i class="fa-solid fa-bullseye text-primary me-2"></i>' + target +
                            '<br><small class="text-success">' + measure_by + '</small>';
                    }
                },
                {
                    title: 'Own Achievement',
                    render: function(data, type, row) {
                        console.log(row);

                        var own_assessment = row.own_assessment || '-';
                        var fre_val = row.frequency_value || '-';

                        return '<i class="fa-solid fa-trophy text-primary me-2"></i>' + own_assessment +
                            '<br> <small class="text-success">' + fre_val + '</small>';
                    }
                },
                // {
                //     title: 'LM Evaluation',
                //     render: function(data, type, row) {
                //         console.log(row);

                //         var lm_assessment = row.performance.lm_assessment || '';

                //         return '<i class="fa-solid fa-bullseye text-primary me-2"></i>' + lm_assessment +
                //             '';
                //     }
                // },
                {
                    title: '<i class="fas fa-cogs text-secondary me-2"></i>Actions',
                    render: function(data, type, row) {

                        if ((row.lm_assessment == 0) || (row.lm_assessment == null)) {

                            var html = '';
                            html += '<div class="row justify-content-center align-items-center">';
                            html +=
                                '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="achiveKpi(' +
                                JSON.stringify(row).replace(/"/g, '&quot;') + ')">';
                            html += '<i class="fas fa-trophy text-warning"></i>';
                            html += '</button>';

                            html += '</div>';
                            return html;
                        } else {
                            return '-';
                        }
                    }
                }
            ]
        });

        // Edit KPI Function
        function achiveKpi(row) {
            // Fill the form with the row data
            var meby = row.measure_by;

            $('#kpi_assign_id').val(row.id);
            $('#kpi_name').html(row.kpi.name);
            $('#kra_name').html(row.kpi.kra.kra_name);
            $('#kpi_weight').html(row.weight);
            $('.kpi_frequency').html(row.frequency);
            $('#kpi_target').html(row.target);
            $('#kpi_measere_by').html(row.measure_by);

            $('#emp_image').attr('src', row.emp.image_path);
            $('#emp_name').html(row.emp.full_name);
            $('#emp_code').html(row.emp.emp_code);
            $('#emp_designation').html(row.emp.desig_name);
            $('#emp_department').html(row.emp.depart_name);
            $('#emp_company').html(row.emp.company);


            // dropdown
            selectDropdownOptions(row.frequency, row);

            // Add event listener for achievement input
            $('#own_assessment').on('input', function() {
                const newValue = $(this).val();
                // console.log(newValue);

                // if (validateEvaluation(this)) {
                updateProgressBar(row.target, newValue, meby);
                // }
            });

            // Show the modal
            $('#kpi_details').modal('show');

            $.ajax({

                url: "{{ route('ownKpi.myKpiPerformance', [':id']) }}".replace(':id', row.id),
                type: 'GET',

                success: function(response) {
                    $('.full_evaluation_data').css('display', '');

                    $('#kpi_table_body').empty();
                    if (response.length > 0) {
                        $.each(response, function(index, value) {
                            var lm_assessment = value.lm_assessment;
                            if (lm_assessment == 0.00) {
                                lm_assessment = '-';
                            }
                            $('#kpi_table_body').append(
                                `<tr><td style="font-size:10px;">${value.frequency_value}</td> <td style="font-size:10px;">${value.own_assessment}</td> <td style="font-size:10px;">${lm_assessment}</td> </tr>`
                            );
                        });
                    } else {
                        $('.full_evaluation_data').css('display', 'none');
                    }
                }
            });


        }

        // Clear form when modal is closed
        $('#kpi_details').on('hidden.bs.modal', function() {
            $('#kpi-details-form')[0].reset();
            $('#kpi_assign_id').val('0');
        });

        function validateEvaluation(input) {
            const value = parseFloat(input.value);
            // console.log(value);

            const target = parseFloat($('#kpi_target').text());

            const errorElement = $('#evaluation_error');

            // if (value > target) {
            //     errorElement.css('display', 'block');
            //     input.value = target;
            //     return false;
            // } else {
            errorElement.css('display', 'none');
            return true;
            // }
        }

        function updateProgressBar(target, achieved, meby) {

            if ((meby == 'Time to Resolve') || (meby == 'Hours Log') || (meby == 'Days') || (meby == 'Weeks') || (meby ==
                    'Months') || (meby == 'Deadline')) {
                const progressPercentage = (target / achieved) * 100;
                const progressBar = $('#progress_bar');
                progressBar.css('width', progressPercentage + '%');

                // Set progress bar color based on achievement
                if (progressPercentage >= 100) {

                    progressBar.removeClass('bg-warning bg-danger').addClass('bg-success');
                } else if (progressPercentage <= 80) {
                    progressBar.removeClass('bg-success bg-danger').addClass('bg-warning');
                } else {
                    progressBar.removeClass('bg-success bg-warning').addClass('bg-danger');
                }

            } else {

                const progressPercentage = (achieved / target) * 100;
                const progressBar = $('#progress_bar');

                progressBar.css('width', progressPercentage + '%');

                // Set progress bar color based on achievement
                if (progressPercentage >= 100) {

                    progressBar.removeClass('bg-warning bg-danger').addClass('bg-success');
                } else if (progressPercentage >= 80) {
                    progressBar.removeClass('bg-success bg-danger').addClass('bg-warning');
                } else {
                    progressBar.removeClass('bg-success bg-warning').addClass('bg-danger');
                }
            }

        }


        function selectDropdownOptions(frequency, row) {
            var $frequencyValue = $('#frequency_value');


            if (frequency === 'Weekly') {

                // Add Week-01 to Week-53
                $frequencyValue.empty().append('<option value="">=Weekly Value=</option>');
                for (var i = 1; i <= 52; i++) {
                    var weekNum = i.toString().padStart(2, '0');
                    $frequencyValue.append('<option value="' + weekNum + '">Week-' + weekNum + '</option>');
                }
            } else if (frequency === 'Monthly') {

                // Add months
                $frequencyValue.empty().append('<option value="">=Monthly Value=</option>');
                var months = [{
                        name: 'Jan',
                        value: 'Jan'
                    },
                    {
                        name: 'Feb',
                        value: 'Feb'
                    },
                    {
                        name: 'Mar',
                        value: 'Mar'
                    },
                    {
                        name: 'Apr',
                        value: 'Apr'
                    },
                    {
                        name: 'May',
                        value: 'May'
                    },
                    {
                        name: 'Jun',
                        value: 'Jun'
                    },
                    {
                        name: 'Jul',
                        value: 'Jul'
                    },
                    {
                        name: 'Aug',
                        value: 'Aug'
                    },
                    {
                        name: 'Sep',
                        value: 'Sep'
                    },
                    {
                        name: 'Oct',
                        value: 'Oct'
                    },
                    {
                        name: 'Nov',
                        value: 'Nov'
                    },
                    {
                        name: 'Dec',
                        value: 'Dec'
                    }
                ];
                months.forEach(function(month) {
                    $frequencyValue.append('<option value="' + month.value + '">' + month.name +
                        '</option>');
                });
            } else if (frequency === 'Quarterly') {

                // Add quarters
                $frequencyValue.empty().append('<option value="">=Quarterly Value=</option>');
                for (var i = 1; i <= 4; i++) {
                    $frequencyValue.append('<option value="Q' + i + '">Q' + i + '</option>');
                }
            } else if (frequency === 'Yearly') {

                // Get years from period
                $frequencyValue.empty().append('<option value="">=Yearly Value=</option>');

                YearlyValue = moment(row.kpi_period.end_date).format('YYYY');
                // Clear existing options
                $frequencyValue.empty();

                // Append default option
                var year = moment(row.kpi_period.start_date).format('DD-MMM-YYYY') + ' to ' + moment(row.kpi_period
                    .end_date).format('DD-MMM-YYYY') || '';
                $frequencyValue.append('<option value="' + YearlyValue + '">' + year + '</option>');


            }
        }

        function submitAssessment() {
            var formData = $('#kpi-details-form').serialize();

            var comment = $('#own_comment').val();
            var own_assessment = $('#own_assessment').val();
            if (own_assessment == '') {
                message('Please provide own achievement value.', '#FF0000', 'white', 'Error', 'Error');
                return;
            }
            if (comment == '') {
                message('Please provide a comment.', '#FF0000', 'white', 'Error', 'Error');
                return;
            }

            $.ajax({
                type: 'POST',
                url: "{{ route('ownKpi.submitAssessment') }}",
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {

                    console.log(response);


                    if (response.success) {
                        message(response.message, '#29912b', 'white', 'Success', 'Success');
                        //reset progress_bar
                        $('#progress_bar').css('width', '0%');
                        aTable.ajax.reload();
                        $('#kpi_details').modal('hide');
                    }
                },
                error: function(xhr, status, error) {
                    let msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message :
                        'An error occurred.';
                    console.log(msg);

                    // Check for duplicate entry error
                    if (msg.includes('Duplicate entry') && msg.includes('kpi_performances_unique')) {
                        msg =
                            'You have already submitted an assessment for this KPI and period. Duplicate entries are not allowed.';
                    }

                    message(msg, '#FF0000', 'white', 'error', 'Error');
                }
            });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var ctx = document.getElementById('targetPie').getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Achieved', 'Remaining'],
                    datasets: [{
                        data: [{{ $data[0]->target_achive_percent ?? 0 }},
                            {{ 100 - ($data[0]->target_achive_percent ?? 0) }}
                        ],
                        backgroundColor: ['#22b573', '#f7b731'],
                        borderWidth: 0
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: true
                        },
                    }
                }
            });
        });
    </script>

    @if ($data->count() > 0)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    var myModal = new bootstrap.Modal(document.getElementById('exampleModal'));
                    myModal.show();
                }, 1000); // 1000ms = 1 second
            });

            function submitFinalComment() {
                var finalComment = $('#finalComment').val();

                if (finalComment.trim() === '') {
                    alert('Please enter a final comment before submitting.');
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: "{{ route('ownKpi.submitFinalComment') }}",
                    data: {
                        final_comment: finalComment,
                        emp_id: $('#final_comment_emp_id').val(),
                        year: $('#final_comment_year').val(),
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {

                        if (response.success) {
                            message(response.message, '#29912b', 'white', 'Success', 'Success');
                            $('#exampleModal').modal('hide');
                        } else {
                            alert('An error occurred while submitting your comment. Please try again.');
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('An error occurred while submitting your comment. Please try again.');
                    }
                });
            }
        </script>
    @endif
@endsection
