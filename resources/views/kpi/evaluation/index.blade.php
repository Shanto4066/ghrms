@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee KPI Evaluation</title>
    <style>
        .titles {
            font-weight: 500;
        }

        .rSummery {
            font-size: 1.2rem;
            font-weight: 500;
        }

        .titles_blue {
            color: cornflowerblue;
            font-size: 11px;
        }

        .progress-bar-success {
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            color: #fff;
            text-align: center;
            white-space: nowrap;
            background-color: #14ae5c;
            transition: width 0.6s ease;
        }

        .progress-bar-failure {

            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            color: #fff;
            text-align: center;
            white-space: nowrap;
            background-color: #ec221f;
            transition: width 0.6s ease;
        }

        .table.dataTable td.fixed_width {
            width: 10px;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Employee KPI Evaluation</h2>

    </div>

    <div class="box p-5">

        <div class="table-responsive">

            <table id="EntryTable" width="100%"
                class="table table-responsive border table-bordered table-striped table-hover">
                <thead>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
    <div id="kpi_evaluation_details" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="myform">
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
                                        <div class="mb-3">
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
                                                    <p id="kpi_frequency" class="mb-0 fw-bold"></p>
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
                                                    <h6 class="text-muted mb-2"><i class="fas fa-trophy me-2"></i>Achieved
                                                    </h6>
                                                    <p id="kpi_achieved" class="mb-0 fw-bold"></p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- User Input Section -->
                                        <div class="row mt-4">
                                            <div class="col-12">
                                                <div class="border rounded p-3">
                                                    <h6 class="text-muted mb-3"><i class="fas fa-edit me-2"></i>Evaluation
                                                        Input</h6>
                                                    <div class="row">
                                                        <input type="hidden" id="ms_id" name="ms_id">
                                                        <input type="hidden" id="ds_id" name="ds_id">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Line Manager's Evaluation</label>
                                                            <div class="input-group">
                                                                <input type="number" class="form-control"
                                                                    id="line_manager_evaluation" min="0"
                                                                    form="myform" max="100" step="2"
                                                                    oninput="validateEvaluation(this)">
                                                                <span class="input-group-text"><i
                                                                        class="fa-solid fa-handshake-angle"></i></span>
                                                            </div>
                                                            <small class="text-danger" id="evaluation_error"
                                                                style="display: none;">Evaluation cannot exceed target
                                                                value</small>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Comments</label>
                                                            <textarea class="form-control" form="myform" id="evaluation_comments" rows="3"
                                                                placeholder="Add your comments here..."></textarea>
                                                        </div>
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

                        <button type="button" onclick="submitEvaluation('disagreed')"
                            class="btn btn-sm btn-danger hvr-grow me-1">
                            <i class="fas fa-times-circle me-1"></i>Disagreed
                        </button>

                        <button type="button" onclick="submitEvaluation('agreed')"
                            class="btn btn-sm btn-success hvr-grow">
                            <i class="fas fa-check-circle me-1"></i>Agreed
                        </button>
                    </div>
                    <!-- END: Modal Footer -->
                </form>
            </div>
        </div>
    </div>

    <div id="kpi_disAgree_details" class="modal zoomer" data-bs-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="myform">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header w3-indigo">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">KPI Disagree</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body">
                        <div class="row" id="spinShowHide" style="display: none">
                            <div class="container position-relative text-center">
                                <div class="row hvr-icon-spin">
                                    <div class="logo">
                                        <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}"
                                            alt="profile Pic" height="35" width="35" id="nslogo"
                                            class="hvr-icon spinner" />
                                    </div>
                                    <div class="position-absolute top-0 start-0"><img
                                            src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="35"
                                            width="35">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-md-3 mb-3">

                            </div>
                            <div class="col-md-9">

                            </div>
                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">

                        <button type="button" data-bs-dismiss="modal" onclick="closeModal()"
                            class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                            Cancel</button>


                        <button type="button" onclick="FromsCheck();" form="myform"
                            class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                            Save</button>
                    </div>
                    <!-- END: Modal Footer -->
                </form>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        $('.select2').select2();

        var firstValue = $("#myform").serialize();
        var ListRowID = "";
        //Call New Form
        function new_button() {
            let url = "{{ route('pimindexNew') }}";
            document.location.href = url;
        }

        //DataTable
        aTable = $('#EntryTable').DataTable({
            processing: false,
            serverSide: false,
            autoWidth: false,
            stateSave: true,
            responsive: true,
            ordering: false,
            destroy: true,

            pagingType: "full_numbers",
            language: {
                search: '',
                searchPlaceholder: "Anything..",
                zeroRecords: 'No Employee found'
            },


            ajax: {
                beforeSend: function() {
                    $('#llogo').addClass('spinner');
                },
                error: function() {
                    $("#llogo").removeClass("spinner");
                },
                complete: function() {
                    $('#llogo').removeClass('spinner');
                },
                type: 'GET',
                url: "{{ route('kpiEvaluation.getDate') }}"
            },
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }, {
                "visible": false,
                "targets": 0
            }, ],
            columns: [{
                    data: 'DT_RowIndex',
                    title: 'DT_RowIndex',
                },
                {
                    data: 'DT_RowIndex',
                    title: 'SL',
                },
                {
                    width: '30%',
                    title: 'KPI Name & KRA',
                    render: function(data, type, row) {
                        var kpi_name = row.kpi_name || 'Empty';
                        var kra_name = row.kra_name || 'Empty';
                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles" >' + kpi_name + '</div>';
                        html += '<div class="titles_blue" style="font-size:13px;">' + kra_name + '</div>';
                        html += '</div>';
                        return html;
                    }
                },

                {
                    width: '30%',
                    title: 'Employee Details',
                    render: function(data, type, row) {

                        var full_name = row.full_name || 'Empty';
                        var emp_code = row.emp_code || 'Empty';
                        var desig_name = row.desig_name || 'Empty';
                        // html += '<div class="titles_blue" style="font-size:13px;">' + desig_name + '</div>';

                        var html = '';


                        html += '<div class="col-10">';

                        html += '<div class="d-block" style="padding-left: 10px;">';
                        html += '<div class="titles" >' + full_name + '</div>';
                        html += '<div class="titles_blue" style="font-size:13px;">' + emp_code + ' | ' +
                            desig_name + '</div>';

                        html += '</div>';

                        html += '</div>';

                        return html;
                    }
                },
                {
                    width: '10%',
                    title: 'Deptartment & Comapany',
                    render: function(data, type, row) {
                        var depart_name = row.depart_name || 'Empty';
                        var company = row.company || 'Empty';
                        var html = '';
                        html += '<div class="titles_blue-" style="font-size:13px;">' + depart_name +
                            '</div>';
                        html += '<div class="titles_blue" style="font-size:13px;">' + company + '</div>';
                        return html;

                    }
                },
                {
                    width: '20%',
                    title: 'Weight & Target',
                    render: function(data, type, row) {
                        var weight = row.weight || 'Empty';



                        var target = row.target || 'Empty';

                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles" > <i class="fas fa-balance-scale me-2"></i>' + weight +
                            '</div>';
                        html +=
                            '<div class="titles_blue" style="font-size:13px;"> <i class="fa-brands fa-nfc-directional me-2"></i>' +
                            Math.floor(target) + '</div>';

                        html += '</div>';

                        return html;

                    }
                },

                {
                    width: '10%',
                    title: 'Achievement & Frequency ',
                    render: function(data, type, row) {


                        var achived = row.achieved || 'Empty';
                        // var period = '01 Jan 2023 - 31 Dec 2023';
                        var html = '';
                        html += '<div class="d-block">';
                        html += '<div class="titles"> <i class="fas fa-trophy me-2"></i>' + achived +
                            '</div>';

                        var frequency = row.frequency || 'Empty';

                        let frequencyDisplay = row.frequency_value || 'Empty';
                        if (row.frequency === 'Monthly') {
                            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep',
                                'Oct', 'Nov', 'Dec'
                            ];
                            const monthIndex = parseInt(row.frequency_value) - 1;
                            frequencyDisplay = `${row.frequency} (${months[monthIndex]})`;
                        } else if (row.frequency === 'Weekly') {
                            frequencyDisplay =
                                `${row.frequency} (Week-${row.frequency_value.padStart(2, '0')})`;
                        } else if (row.frequency === 'Quarterly') {
                            const quarters = ['Q1', 'Q2', 'Q3', 'Q4'];
                            const quarterIndex = parseInt(row.frequency_value) - 1;
                            frequencyDisplay = `${row.frequency} (${quarters[quarterIndex]})`;
                        } else if (row.frequency === 'Yearly') {
                            const year = new Date(kpiPeriod.end_date).getFullYear();
                            frequencyDisplay = `${row.frequency} (${year})`;
                        } else {
                            frequencyDisplay = `${row.frequency} (${row.frequency_value})`;
                        }

                        html +=
                            '<div class="titles_blue" style="font-size:13px;"> <i class="fas fa-clock me-2"></i>' +
                            frequencyDisplay +
                            '</div>';

                        return html;

                    }
                },


                {
                    width: '10%',
                    title: 'Actions',
                    render: function(data, type, row) {
                        var ms_id = "'" + row.ms_id + "'";
                        var ds_id = "'" + row.id + "'";
                        var emp_id = "'" + row.emp_id + "'";

                        var html = '';
                        html += '<div class="d-flex justify-content-center align-items-center">';

                        html +=
                            '<button type="button" class=" btn btn-sm btn-primary hvr-grow m-1" style="width: 30px" onclick="agree_details_modal(' +
                            ms_id + ',' + ds_id + ')" ><i class="fa fa-check text-white"></i></button>';
                        html +=
                            '<button type="button" class=" btn btn-sm btn-danger hvr-grow m-1" style="width: 30px" onclick="kpi_disAgree_modal(' +
                            ms_id + ',' + ds_id + ')" ><i class="fa fa-times text-white"></i></button>';
                        html +=
                            '<div><button class="btn btn-sm btn-warning hvr-grow m-1" onclick="CallEdit(' +
                                emp_id + ',2)" ><i class="fa fa-trophy text-white"></i></button></div>';
                        html +=
                            '<div><a href="#" class="btn btn-sm btn-info hvr-grow m-1" ><i class="fa fa-flag text-white"></i></a></div>';
                        html += '</div>';

                        return html;

                    }
                },
            ]
        });

        // all select2 value change trigger




        // Get Row ID for Edit
        function aChange(rowID) {
            ListRowID = rowID;
        }

        //Delete Row Data
        function del(del_id) {

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                    $("#loading-overlay").show();
                },
                error: function(res) {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                    var errorMessage = res.status + ': ' + res.statusText
                    message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                },
                type: 'GET',
                url: "{{ route('destroy-role') }}", // Route
                data: {
                    'del_id': del_id
                },
                success: function(res) {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                    } else {
                        message(res.messege, '#29912b', 'white', 'error', 'Success');

                        $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                            $.switcher();
                        });
                    }
                }
            });
        }

        function CallEdit(eid, ty) {


            aTable.state.save(true);
            if (ty == 1) {
                // window.location.href = route('kpiAssign.create', eid);
            } else if (ty == 2) {
                window.location.href = route('kpiEvaluation.evaluation', eid);
            }

        }

        function agree_details_modal(ms_id, ds_id) {
            $('#kpi_evaluation_details').modal('show');
            $('#ms_id').val(ms_id);
            $('#ds_id').val(ds_id);
            $.ajax({
                url: "{{ route('kpiEvaluation.getKpiDetails', [':msId', ':dsId']) }}".replace(':msId', ms_id)
                    .replace(':dsId', ds_id),
                type: 'GET',
                data: {
                    ms_id: ms_id,
                    ds_id: ds_id
                },
                success: function(response) {
                    console.log(response);

                    const data = response[0];
                    const kpiDetails = data.kpi_ds[0];
                    const employee = data.emp;
                    const kpiPeriod = data.kpi_period;

                    // Set employee information
                    $('#emp_image').attr('src', employee.image_path ? '{{ asset('') }}' + employee
                        .image_path : '{{ asset('resources/images/appimages/man.png') }}');
                    $('#emp_name').text(employee.full_name);
                    $('#emp_code').text(employee.emp_code);
                    $('#emp_designation').text(employee.desig_name);
                    $('#emp_department').text(employee.depart_name);
                    $('#emp_company').text(employee.company);

                    // Format and set KPI period
                    const formatDate = (dateString) => {
                        const date = new Date(dateString);
                        const day = date.getDate().toString().padStart(2, '0');
                        const month = date.toLocaleString('default', {
                            month: 'short'
                        });
                        const year = date.getFullYear();
                        return `${day}-${month}-${year}`;
                    };

                    const startDate = formatDate(kpiPeriod.start_date);
                    const endDate = formatDate(kpiPeriod.end_date);
                    $('#kpi_period').html(
                        `<span class="badge bg-primary ms-2 p-2"><i class="far fa-calendar-alt me-1"></i>${startDate} to ${endDate}</span>`
                    );

                    // Set KPI details
                    $('#kpi_name').text(kpiDetails.name);
                    $('#kra_name').text(kpiDetails.kra.kra_name);
                    $('#kpi_weight').text(kpiDetails.weight);

                    // Format frequency display
                    let frequencyDisplay = data.frequency;
                    if (data.frequency === 'Monthly') {
                        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct',
                            'Nov', 'Dec'
                        ];
                        const monthIndex = parseInt(data.frequency_value) - 1;
                        frequencyDisplay = `${data.frequency} (${months[monthIndex]})`;
                    } else if (data.frequency === 'Weekly') {
                        frequencyDisplay = `${data.frequency} (Week-${data.frequency_value.padStart(2, '0')})`;
                    } else if (data.frequency === 'Quarterly') {
                        const quarters = ['Q1', 'Q2', 'Q3', 'Q4'];
                        const quarterIndex = parseInt(data.frequency_value) - 1;
                        frequencyDisplay = `${data.frequency} (${quarters[quarterIndex]})`;
                    } else if (data.frequency === 'Yearly') {
                        const year = new Date(kpiPeriod.end_date).getFullYear();
                        frequencyDisplay = `${data.frequency} (${year})`;
                    } else {
                        frequencyDisplay = `${data.frequency} (${data.frequency_value})`;
                    }
                    $('#kpi_frequency').text(frequencyDisplay);

                    $('#kpi_target').text(kpiDetails.target);
                    $('#kpi_achieved').text(kpiDetails.achieved);

                    // Set initial achievement input value
                    $('#line_manager_evaluation').val(Math.floor(kpiDetails.achieved));
                    // Store target value as data attribute for validation
                    $('#line_manager_evaluation').data('target', kpiDetails.target);

                    // Calculate and set progress bar
                    updateProgressBar(kpiDetails.target, kpiDetails.achieved);

                    // Add event listener for achievement input
                    $('#line_manager_evaluation').on('input', function() {
                        const newValue = $(this).val();
                        if (validateEvaluation(this)) {
                            updateProgressBar(kpiDetails.target, newValue);
                        }
                    });
                }
            });
        }

        function validateEvaluation(input) {
            const value = parseFloat(input.value);
            const target = parseFloat($(input).data('target'));
            const errorElement = $('#evaluation_error');

            if (value > target) {
                errorElement.show();
                input.value = target;
                return false;
            } else {
                errorElement.hide();
                return true;
            }
        }

        function updateProgressBar(target, achieved) {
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

        function kpi_disAgree_modal(ms_id, ds_id) {
            $('#kpi_disAgree_details').modal('show');

        }

        function submitEvaluation(status) {
            const evaluation = $('#line_manager_evaluation').val();
            const comments = $('#evaluation_comments').val();
            const ds_id = $('#ds_id').val();
            const ms_id = $('#ms_id').val();
            if (!evaluation) {
                alert('Please enter evaluation value');
                return;
            }

            // Here you can add your AJAX call to save the evaluation

            $.ajax({
                beforeSend: function() {
                    $('#spinShowHide').show();
                },
                error: function(res) {
                    $('#spinShowHide').hide();
                },
                complete: function() {
                    $('#spinShowHide').hide();
                },
                type: 'POST',
                url: "{{ route('kpiEvaluation.save-kpi-evaluation') }}", // Route
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },

                data: ({
                    status: status,
                    evaluation: evaluation,
                    comments: comments,
                    ms_id: ms_id,
                    ds_id: ds_id
                }),

                success: function(res) {
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                    } else {

                        message(res.messege, '#29912b', 'white', 'error', 'Success');
                        $('#approver option:first').prop('selected', true).trigger(
                            "change"); // reset dropdown value

                        $('#domain_modal').modal('hide');

                        document.getElementById('myform').reset();

                        $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                            $.switcher();
                        });
                    }
                }
            });

            // end ajax call

            // Close the modal after submission
            $('#kpi_evaluation_details').modal('hide');
        }
    </script>
@endsection
