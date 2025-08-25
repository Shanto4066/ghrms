@extends('../layout/' . $layout)

@section('subhead')
    <title> KPI Review</title>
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
        <h2 class="fs-lg fw-medium me-auto">KPI Review</h2>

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
                        <h2 class="fw-medium fs-base me-auto">Employee KPI Details</h2>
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
                                        <div class="d-flex aligh-center justify-content-center  mb-3">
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
                                                    <h6 class="text-muted mb-2"><i class="fas fa-bullseye me-2"></i>KPI Name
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

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="border rounded p-3">
                                                    <h6 class="text-muted mb-2"><i
                                                            class="fas fa-bullseye me-2"></i>Employe Achieved
                                                    </h6>
                                                    <p id="own_assessment" class="mb-0 fw-bold"></p>
                                                </div>

                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <div class="border rounded p-3">
                                                    <h6 class="text-muted mb-2"><i
                                                            class="fas fa-bullseye me-2"></i>Frequency value
                                                    </h6>
                                                    <p id="frequency_value" class="mb-0 fw-bold"></p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <div class="border rounded p-3">
                                                    <h6 class="text-muted mb-2"><i
                                                            class="fas fa-balance-scale me-2"></i>Employee Comment</h6>
                                                    <p id="own_comment" class="mb-0 fw-bold"></p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- User Input Section -->
                                        <div class="row mt-4">
                                            <div class="col-12">
                                                <div class="border rounded p-3">
                                                    <h6 class="text-muted mb-3"><i class="fas fa-edit me-2"></i>LM
                                                        Evaluation</h6>
                                                    <div class="row">
                                                        <input type="hidden" id="kpi_assign_id" name="kpi_assign_id">

                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label">Evaluation</label>
                                                            <div class="input-group">
                                                                <input type="number" class="form-control"
                                                                    id="lm_assessment" name="lm_assessment"
                                                                    min="0" max="100" step="2">
                                                                <span class="input-group-text"><i
                                                                        class="fa-solid fa-handshake-angle"></i></span>
                                                            </div>
                                                        </div>
                                                        <small class="text-danger" id="evaluation_error"
                                                            style="display: none;">Evaluation cannot exceed target
                                                            value</small>
                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label">Comment</label>
                                                            <textarea class="form-control" placeholder="Write your comment here" id="lm_comment" name="lm_comment"
                                                                cols="3" rows="2"></textarea>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Progress Bar -->
                                        {{-- <div class="mt-4">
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
                                        </div> --}}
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


                        <button type="button" id="disagree" onclick="submitAssessment('disagree')"
                            class="btn btn-sm btn-danger hvr-grow">
                            <i class="fas fa-check-circle me-1"></i>
                            <span class="disagree_title">Disagree</span>
                        </button>

                        <button type="button" id="agree" onclick="submitAssessment('agree')"
                            class="btn btn-sm btn-success hvr-grow">
                            <i class="fas fa-check-circle me-1"></i>Agree
                        </button>
                    </div>
                    <!-- END: Modal Footer -->
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        var YearlyValue = '';

        //DataTable
        aTable = $('#EntryTable').DataTable({
            processing: false,
            serverSide: false,
            ordering: false,
            paging: true,
            pageLength: 25,
            lengthMenu: [
                [5, 10, 25, 50, 100, -1],
                [5, 10, 25, 50, 100, "All"]
            ],
            bDestroy: true,
            language: {
                search: '',
                searchPlaceholder: "Search by anything",
                zeroRecords: 'No records found',
                emptyTable: 'No data available in table',
            },
            ajax: "{{ route('kpiEvaluation.getList') }}",
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }],
            columns: [{
                    title: '<i class="fas fa-users me-2 text-primary"></i>Employee',
                    render: function(data, type, row) {
                        return '<div class="d-flex flex-column">' +
                            '<span class="fw-bold"><i class="fas fa-user me-2 text-primary"></i>' + (row.emp
                                .full_name || '') + '</span>' +
                            '<small class="text-muted"><i class="fas fa-id-badge me-2 text-info"></i>' + (
                                row.emp.desig_name || '') + '</small>' +
                            '<small class="text-muted"><i class="fas fa-sitemap me-2 text-success"></i>' + (
                                row.emp.depart_name || '') + '</small>' +
                            '</div>';
                    },
                    width: '10%'
                },
                {
                    className: 'text-wrap',
                    title: 'KPI & Kra',
                    render: function(data, type, row) {
                        var kpi = row.kpi.name || '';
                        var kra = row.kpi.kra.kra_name || '';
                        return '<i class="fas fa-check-circle text-success me-2"></i>' + kpi +
                            '<br><small class="text-primary"><i class="fas fa-list me-2"></i>' + kra +
                            '</small>';
                    },
                    width: '20%'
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
                    },
                    width: '20%'
                },
                {
                    title: 'Target & Weight',
                    render: function(data, type, row) {
                        var target = row.target || '';
                        var measure_by = row.measure_by || '';
                        var weight = row.weight || '';
                        return '<i class="fa-solid fa-bullseye text-primary me-2"></i>' + target +
                            '<br><small class="text-success">' + measure_by + '</small>' +
                            '<br><i class="fas fa-balance-scale text-danger me-2"></i>' + weight;
                    },
                    width: '20%'
                },
                {
                    title: 'Own Achive & Frequency Value',
                    render: function(data, type, row) {
                        var own_assessment = row.own_assessment || '';
                        var frequency_value = row.frequency_value || '';
                        // var weight = row.weight || '';
                        return '<i class="fa-solid fa-trophy text-primary me-2"></i>' + own_assessment +
                            '<br><span class="text-info">' + frequency_value + '</span>' + '';
                    },
                    width: '20%'
                },
                {
                    title: '<i class="fas fa-cogs text-secondary me-2"></i>Actions',
                    render: function(data, type, row) {
                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        html +=
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="lm_input_index(' +
                            JSON.stringify(row).replace(/"/g, '&quot;') + ')">';
                        html += '<i class="fas fa-trophy text-warning"></i>';
                        html += '</button>';

                        html += '</div>';
                        return html;
                    },
                    width: '10%'
                }
            ]
        });

        // Edit KPI Function
        function lm_input_index(row) {

            // show agree button if it remove
            $('#agree').show();
            $('.disagree_title').text('Disagree');

            $('#kpi_assign_id').val(row.id);
            $('#kpi_name').html(row.kpi.name);
            $('#kra_name').html(row.kpi.kra.kra_name);
            $('#kpi_weight').html(row.weight);
            $('.kpi_frequency').html(row.frequency);
            $('#kpi_target').html(row.target);
            $('#kpi_measere_by').html(row.measure_by);

            $('#emp_image').attr('src', '/public/' + row.emp.image_path);
            $('#emp_name').html(row.emp.full_name);
            $('#emp_code').html(row.emp.emp_code);
            $('#emp_designation').html(row.emp.desig_name);
            $('#emp_department').html(row.emp.depart_name);
            $('#emp_company').html(row.emp.company);
            // set frequency_value
            $('#frequency_value').html(row.frequency_value);
            $('#own_comment').html(row.own_comment);
            $('#own_assessment').html(row.own_assessment);


            // Add event listener for achievement input
            $('#lm_assessment').on('input', function() {
                const newValue = $(this).val();
                // if (validateEvaluation(this)) {
                //     // updateProgressBar(row.target, newValue);
                // }
            });

            // Show the modal
            $('#kpi_details').modal('show');
            // console.log(row);

            $.ajax({

                url: "{{ route('ownKpi.myKpiPerformance', [':id']) }}".replace(':id', row.kpi_assign_id),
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

        // function validateEvaluation(input) {
        //     const value = parseFloat(input.value);
        //     const target = parseFloat($('#kpi_target').text());

        //     const errorElement = $('#evaluation_error');

        //     if (value > target) {
        //         errorElement.css('display', 'block');
        //         input.value = target;
        //         return false;
        //     } else {
        //         errorElement.css('display', 'none');
        //         return true;
        //     }
        // }



        function submitAssessment(type) {


            // if type is agree then agree button disabled
            if (type == 'agree') {

                var comment = $('#lm_comment').val();
                if (comment == '') {
                    // focus lm_assessment input
                    $('#lm_comment').focus();
                    message('Please provide a comment.', '#FF0000', 'white', 'Error', 'Error');
                    return;
                }
                var formData = $('#kpi-details-form').serialize();

                $.ajax({
                    type: 'POST',
                    url: "{{ route('kpiEvaluation.store') }}",
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {

                        if (response.success) {
                            message(response.message, '#29912b', 'white', 'Success', 'Success');
                            // reset form
                            $('#kpi-details-form')[0].reset();
                            $('#kpi_assign_id').val('0');

                            aTable.ajax.reload();
                            $('#kpi_details').modal('hide');
                        }
                    },
                    error: function(xhr, status, error) {
                        let msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message :
                            'An error occurred.';

                        // Check for duplicate entry error
                        if (msg.includes('Duplicate entry') && msg.includes('kpi_performances_unique')) {
                            msg =
                                'You have already submitted an assessment for this KPI and period. Duplicate entries are not allowed.';
                        }

                        message(msg, '#FF0000', 'white', 'error', 'Error');
                    }
                });


                // if type is disagree then disagree button disabled
            } else if (type == 'disagree') {
                console.log(1);

                $('#agree').hide();
                $('.disagree_title').text('Submit');
                $('#disagree').prop('disabled', false);
                // change button function parameter to agree
                $('#disagree').attr('onclick', 'submitAssessment("agree")');

                var marks = $('#lm_assessment').val();
                if (marks == '') {
                    // focus lm_assessment input
                    $('#lm_assessment').focus();
                    message('Please provide a evaluation.', '#FF0000', 'white', 'Error', 'Error');
                    return;
                }

                var comment = $('#lm_comment').val();
                if (comment == '') {
                    // focus lm_assessment input
                    $('#lm_comment').focus();
                    message('Please provide a comment.', '#FF0000', 'white', 'Error', 'Error');
                    return;
                }



            }


        }
    </script>
@endsection
