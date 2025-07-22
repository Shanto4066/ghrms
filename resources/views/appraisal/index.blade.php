@extends('../layout/' . $layout)

@section('subhead')
    <title>Performance Review</title>
    <style>
        <style>.select2-container--default .select2-selection--single {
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
            color: #888;
            background: #f4f6fa !important;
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
            background: #bbb;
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
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Performance Review</h2>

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
            ajax: "{{ route('appraisal.get-apprisal-data') }}",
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
                    title: "Year",
                    render: function(data, type, row) {
                        return '<div class="d-flex flex-column">' +
                            '<span class="fw-bold"><i class="fas fa-calendar me-2 text-primary"></i>' + (
                                moment(row.end_date).format('YYYY') || '') + '</span>' +
                            '</div>';
                    }
                },
                {
                    title: '<i class="fas fa-weight-hanging me-2 text-primary"></i>Total Weight/Total KPI',
                    render: function(data, type, row) {
                        const weight = parseFloat(row.total_weight) || 0;
                        const badgeColor = weight === 100 ? 'success' : 'warning';
                        const totalKpi = row.total_score || 0;
                        return `
                            <div class="d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-1" style="min-width:120px;">
                                    <span>
                                        <i class="fas fa-weight-hanging text-${badgeColor}" style="font-size:1.2em;"></i>
                                        <span class="ms-1" style="font-size:1.1em;">Total Weight</span>
                                    </span>
                                    <span class="value-badge">${weight}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center" style="min-width:120px;">
                                    <span>
                                        <i class="fas fa-list-ol text-info" style="font-size:1.1em;"></i>
                                        <span class="ms-1" style="font-size:1.05em;">Total Achivement </span>
                                    </span>

                                    <span class="value-badge ps-2">${totalKpi}</span>
                                </div>
                            </div>
                        `;
                    },
                    width: '15%'
                },
                {
                    title: '<i class="fas fa-chart-line me-2 text-primary"></i>Obtain Marks',
                    render: function(data, type, row) {
                        var kpi_score = row.kpi_score;
                        var core_score = row.core_score;
                        var html = '';
                        html += '<b><div class="" style="font-size:1.05em;">60% of Achived KPIs: ';
                        html += kpi_score;
                        html += '</div> </b>';
                        html += '<br>'
                        html += '<b><div class="" style="font-size:1.05em;">Core Competencies Weight: ';
                        html += row.core_score;
                        html += '</div></b>';
                        return html;
                    },
                    width: '20%'
                },
                {
                    title: '<i class="fas fa-traffic-light me-2 text-primary"></i>Status',
                    className: 'text-center',
                    render: function(data, type, row) {
                        // console.log(row.lm_status);
                        const weight = parseFloat(row.total_weight) || 0;

                        var html = '';
                        if (weight != 100) {
                            html +=
                                '<div class="badge kpi-status-badge w3-orange">KPI Incomplete</div>';
                            return html;
                        }
                        if (row.status == 1) {
                            html +=
                                '<div class="badge kpi-status-badge bg-success">LM Evaluation Complete</div>';

                        } else if (row.status == 2) {
                            html +=
                                '<div class="badge kpi-status-badge bg-success">Hobu Evaluation Complete</div>';
                        } else if (row.status == 3) {
                            html +=
                                '<div class="badge kpi-status-badge bg-success">CoF Evaluation Complete</div>';
                        }
                        else if (row.status == 4) {
                            html +=
                                '<div class="badge kpi-status-badge bg-success">HR Evaluation Complete</div>';
                        }
                        else if (row.status == 5) {
                            html += '<div class="badge kpi-status-badge bg-success">Complete</div>';
                        } else {
                            html +=
                                '<div class="badge kpi-status-badge bg-danger"> Evaluation Pending</div>';

                        }
                        return html;
                    },
                    width: '15%'
                },
                {
                    title: '<i class="fas fa-tools me-2 text-primary"></i>Actions',
                    render: function(data, type, row) {
                        // console.log(row);
                        const weight = parseFloat(row.total_weight) || 0;
                        var auth = '{{ Auth::user()->role_id }}';

                        var html = '';

                        html += '<div class="d-flex gap-2">';

                        if (row.is_lm == 1) {

                            if ((row.lm_status == 0) || (row.lm_status == null)) {
                                if (weight == 100) {

                                    html +=
                                        '<button type="button" class="btn btn-sm btn-info" onclick="viewDetails(' +
                                        row.emp_id + ')">' +
                                        '<i class="fas fa-check me-1"></i> LM</button>';
                                }
                            }
                            if (row.lm_status == 1) {
                                html +=
                                    '<button type="button" class="btn btn-sm btn-info" onclick="viewLMEvaluationDetails(' +
                                    row.emp_id + ')">' +
                                    '<i class="fas fa-eye me-1"></i> LM View</button>';

                            }

                        }
                        if (row.is_hobu == 1) {

                            if ((row.hobu_status == 0) || (row.hobu_status == null)) {
                                if (weight == 100) {
                                    html +=
                                        '<button type="button" class="btn btn-sm btn-warning" onclick="viewDetailsHobu(' +
                                        row.emp_id + ')">' +
                                        '<i class="fas fas fa-check me-1"></i> HoBu</button>';
                                }
                            } else if ((row.hobu_status == 1)) {

                                html +=
                                    '<button type="button" class="btn btn-sm btn-warning" onclick="viewHobuEvaluationDetails(' +
                                    row.emp_id + ')">' +
                                    '<i class="fas fa-eye me-1"></i> Hobu View</button>';
                            }

                        }
                        // console.log(row.cof_status);
                        if(row.cof_id != null){

                            if (row.is_cof == 1) {

                                if ((row.cof_status == 0) || (row.hobu_status == null)) {
                                if (weight == 100) {
                                    html +=
                                        '<button type="button" class="btn btn-sm w3-lime" onclick="viewDetailsCoF(' +
                                        row.emp_id + ')">' +
                                        '<i class="fas fas fa-check me-1"></i> CoF</button>';
                                }
                                } else if ((row.cof_status == 1)) {

                                html +=
                                    '<button type="button" class="btn btn-sm w3-lime" onclick="viewCoFEvaluationDetails(' +
                                    row.emp_id + ')">' +
                                    '<i class="fas fa-eye me-1"></i> CoF View</button>';
                                }

                            }
                        }

                        if (auth == 6 || auth == 7 || auth == 1) {
                            if ((row.hr_status == 0) || (row.hr_status == null)) {

                                html +=
                                    ' <button type="button" class="btn btn-sm w3-teal" onclick="viewDetailsHRD(' +
                                    row.emp_id + ')">' +
                                    '<i class="fas fa-check me-1"></i> HR</button>';
                            } else if (row.hr_status == 1) {
                                html +=
                                    ' <button type="button" class="btn btn-sm w3-teal" onclick="viewHREvaluationDetails(' +
                                    row.emp_id + ')">' +
                                    '<i class="fas fa-eye me-1"></i> HR View</button>';
                            }
                            if (row.status != 5) {

                                html +=
                                    '<button type="button" class="btn btn-sm w3-red" onclick="viewDetailsMGT(' +
                                    row.emp_id + ')">' +
                                    '<i class="fas fa-check me-1"></i>Final Decision</button>';
                            }

                        }

                        html += '</div>';

                        return html;
                        // return '<div class="d-flex gap-2">' +
                        //     '<button type="button" class="btn btn-sm btn-info" onclick="viewDetails(' + row.emp_id + ')">' +
                        //     '<i class="fas fa-eye me-1"></i>Details (LM)</button>' +
                        //     '<button type="button" class="btn btn-sm btn-warning" onclick="viewDetailsHobu(' + row.emp_id + ')">' +
                        //     '<i class="fas fa-eye me-1"></i>Details (HoBu)</button>' +
                        //     '</div>';
                    },
                    width: '13%'
                }
            ]
        });

        // all select2 value change trigger
        $('#pCompany').on('change', function() {
            if (this.value == '') {
                aTable.columns(0).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(0).search(regExSearch, true, false).draw();
            }
            var info = aTable.page.info();
            var tRecord = info.recordsTotal;
            var fRecord = aTable.rows({
                search: 'applied'
            }).count();
            $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);
            aTable.state.clear();
        });

        $('#pEmp').on('change', function() {
            if (this.value == '') {
                aTable.columns(1).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(1).search(regExSearch, true, false).draw();
            }
            var info = aTable.page.info();
            var tRecord = info.recordsTotal;
            var fRecord = aTable.rows({
                search: 'applied'
            }).count();
            $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);
            aTable.state.clear();
        });
        $('#pDept').on('change', function() {

            if (this.value == '') {
                aTable.columns(2).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(2).search(regExSearch, true, false).draw();
            }
            var info = aTable.page.info();
            var tRecord = info.recordsTotal;
            var fRecord = aTable.rows({
                search: 'applied'
            }).count();
            $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);
            aTable.state.clear();
        });
        $('#pDesig').on('change', function() {
            if (this.value == '') {
                aTable.columns(3).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(3).search(regExSearch, true, false).draw();
            }
            var info = aTable.page.info();
            var tRecord = info.recordsTotal;
            var fRecord = aTable.rows({
                search: 'applied'
            }).count();
            $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);
            aTable.state.clear();
        });
        $('#pType').on('change', function() {
            if (this.value == '') {
                aTable.columns(4).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(4).search(regExSearch, true, false).draw();
            }
            var info = aTable.page.info();
            var tRecord = info.recordsTotal;
            var fRecord = aTable.rows({
                search: 'applied'
            }).count();
            $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);
            aTable.state.clear();
        });
        $('#pStatus').on('change', function() {
            if (this.value == '') {
                aTable.columns(5).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(5).search(regExSearch, true, false).draw();
            }
            var info = aTable.page.info();
            var tRecord = info.recordsTotal;
            var fRecord = aTable.rows({
                search: 'applied'
            }).count();
            $('#vCtn').html('Found ' + fRecord + ' in ' + tRecord);
            aTable.state.clear();
        });

        $('#EntryTable').on('change', 'input.editor-active', function() {

            if ($(this).prop("checked") == true) {

                $.ajax({
                    beforeSend: function() {
                        $("#llogo").addClass("spinner");
                    },
                    error: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    type: "GET",
                    url: "{{ route('pimupdateUserStatus') }}", // Route
                    data: {
                        'rowId': ListRowID,
                        'Status_value': 'Active'
                    },
                    success: function(res) {
                        message(res.mes, '#29912b', 'white', 'error',
                            'Success');
                    }
                })

            } else {

                $.ajax({
                    beforeSend: function() {
                        $("#llogo").addClass("spinner");
                    },
                    error: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    type: "GET",
                    url: "{{ route('pimupdateUserStatus') }}", // Route
                    data: {
                        'rowId': ListRowID,
                        'Status_value': 'Inactive'
                    },
                    success: function(res) {
                        message(res.mes, '#29912b', 'white', 'error',
                            'Success');
                    }
                })
            }
        });

        // Get Row ID for Edit
        function aChange(rowID) {
            ListRowID = rowID;
        }

        function viewDetails(emp_id) {
            console.log(emp_id);

            let url = "{{ route('appraisal.get-apprisal-data-by-empid', ':emp_id') }}";
            url = url.replace(':emp_id', emp_id);
            document.location.href = url;
        }

        function viewLMEvaluationDetails(emp_id) {

            let url = "{{ route('appraisal.get_apprisal_data_by_empid_lm_evaluation', ':emp_id') }}";
            url = url.replace(':emp_id', emp_id);
            document.location.href = url;
        }

        function viewHobuEvaluationDetails(emp_id) {

            let url = "{{ route('appraisal.get_apprisal_data_by_empid_hobu_evaluation', ':emp_id') }}";
            url = url.replace(':emp_id', emp_id);
            document.location.href = url;
        }

        function viewCoFEvaluationDetails(emp_id) {

            let url = "{{ route('appraisal.get_apprisal_data_by_empid_cof_evaluation', ':emp_id') }}";
            url = url.replace(':emp_id', emp_id);
            document.location.href = url;
        }
        function viewHREvaluationDetails(emp_id) {

            let url = "{{ route('appraisal.get_apprisal_data_by_empid_hr_evaluation', ':emp_id') }}";
            url = url.replace(':emp_id', emp_id);
            document.location.href = url;
        }

        function viewDetailsHobu(emp_id) {


            let url = "{{ route('appraisal.get-apprisal-data-by-empid-hobu', ':emp_id') }}";
            url = url.replace(':emp_id', emp_id);
            document.location.href = url;
        }

        function viewDetailsCoF(emp_id) {


            let url = "{{ route('appraisal.get-apprisal-data-by-empid-cof', ':emp_id') }}";
            url = url.replace(':emp_id', emp_id);
            document.location.href = url;
        }

        function viewDetailsHRD(emp_id) {


            let url = "{{ route('appraisal.get-apprisal-data-by-empid-hrd', ':emp_id') }}";
            url = url.replace(':emp_id', emp_id);
            document.location.href = url;
        }

        function viewDetailsMGT(emp_id) {


            let url = "{{ route('appraisal.get-apprisal-data-by-empid-mgt', ':emp_id') }}";
            url = url.replace(':emp_id', emp_id);
            document.location.href = url;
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
            // console.log(eid);

            // aTable.state.save(true);
            if (ty == 1) {
                window.location.href = route('kpiAssign.create', eid);
            } else if (ty == 2) {

                window.location.href = route('kpiAssign.achived', eid);
            }

        }
    </script>
@endsection
