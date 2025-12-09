@extends('../layout/' . $layout)

@section('subhead')
    <title>HR Action - Confirmation</title>
    <style>
        /* Ultra Slim Modern Design */
        .confirmation-list-container {
            background: #f8fafc;
            padding: 15px;
        }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
        }

        .page-header h2 {
            color: #fff;
            font-weight: 600;
            font-size: 22px;
            margin: 0;
        }

        .employee-card {
            background: #fff;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: all 0.2s ease;
            border-left: 3px solid #667eea;
            display: flex;
            align-items: center;
            gap: 15px;
            overflow: hidden;
        }

        .employee-card:hover {
            transform: translateX(3px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
        }

        .employee-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 2px solid #e2e8f0;
            object-fit: cover;
            flex-shrink: 0;
        }

        .employee-main {
            flex: 1;
            min-width: 0;
            width: 200px;
            min-width: 200px;
            max-width: 200px;
            overflow: hidden;
        }

        .employee-name {
            font-size: 15px;
            font-weight: 600;
            color: #1a202c;
            margin-bottom: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .employee-meta {
            font-size: 11px;
            color: #718096;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .employee-meta span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .info-section {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            flex: 1;
            min-width: 0;
            max-width: none;
        }

        .info-service {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 220px;
            max-width: 220px;
            overflow: hidden;
        }

        .info-status {
            display: flex;
            flex-direction: column;
            gap: 2px;
            width: 140px;
            min-width: 140px;
            max-width: 140px;
            overflow: hidden;
        }
        .info-Request {
            display: flex;
            flex-direction: column;
            gap: 2px;
            width: 200px;
            min-width: 200px;
            max-width: 200px;
            overflow: hidden;
        }

        .months-column {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 60px;
            max-width: 60px;
            overflow: hidden;
            align-items: center;
            justify-content: center;
        }

        .months-value {
            font-size: 32px;
            font-weight: 900;
            text-align: center;
            width: 100%;
            line-height: 1.2;
        }

        .months-label {
            font-size: 11px;
            font-weight: 700;
            text-align: center;
            width: 100%;
        }

        .months-red {
            color: #dc3545;
        }

        .months-yellow {
            color: #ffc107;
        }

        .months-green {
            color: #28a745;
        }

        .info-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #a0aec0;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 12px;
            font-weight: 500;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .info-value .badge {
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 12px;
            font-weight: 600;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .status-active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }

        .status-inactive {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: #fff;
        }

        .request-badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .request-none {
            background: #edf2f7;
            color: #718096;
        }

        .request-initiate {
            background: #fef3c7;
            color: #92400e;
        }

        .request-progress {
            background: #dbeafe;
            color: #1e40af;
        }

        .request-completed {
            background: #d1fae5;
            color: #065f46;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-shrink: 0;
            width: 160px;
            min-width: 140px;
            max-width: 140px;
        }

        .action-btn {
            padding: 8px 10px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            white-space: nowrap;
            width: 100%;
        }

        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }

        .action-btn i {
            font-size: 12px;
        }

        .btn-permanent {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: #fff;
        }

        .btn-extend {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: #fff;
        }

        .btn-dismiss {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: #fff;
        }

        .btn-history {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: #fff;
        }

        .job-age-badge {
            display: inline-flex;
            align-items: center;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: #fff;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 10px;
        }

        .blood-badge {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: #fff;
        }

        .table-wrapper {
            background: transparent;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            padding: 8px 16px;
            font-size: 13px;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        /* Hide default table styling */
        #EntryTable {
            border: none !important;
        }

        #EntryTable thead {
            display: none;
        }

        #EntryTable tbody tr {
            background: transparent !important;
            border: none !important;
        }

        #EntryTable tbody td {
            border: none !important;
            padding: 0 !important;
            background: transparent !important;
            overflow: visible !important;
        }

        .loading-state {
            text-align: center;
            padding: 40px 20px;
            color: #718096;
        }

        .loading-state i {
            font-size: 36px;
            color: #667eea;
            margin-bottom: 15px;
        }

        /* Responsive adjustments */
        @media (max-width: 1200px) {
            .info-section {
                gap: 15px;
            }
            .info-item {
                min-width: 100px;
            }
        }

        @media (max-width: 768px) {
            .employee-card {
                flex-direction: column;
                align-items: flex-start;
            }
            .action-buttons {
                width: 100%;
                flex-wrap: wrap;
            }
            .action-btn {
                flex: 1;
                min-width: calc(50% - 3px);
            }
        }

        /* Modern Form Styles */
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
        }

        .input-group-text {
            border-right: none;
        }

        .form-control.border-start-0, .form-select[style*="border-left: 0"] {
            border-left: none !important;
        }

        .form-label.fw-semibold {
            font-weight: 600;
            color: #495057;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .modal-footer {
            padding: 1rem 1.5rem;
        }

        /* Filter Tabs Styles */
        .filter-tabs {
            background: #fff;
            border-radius: 8px;
            padding: 10px 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .filter-tabs .nav-tabs {
            border-bottom: 2px solid #e2e8f0;
        }

        .filter-tabs .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #718096;
            font-weight: 600;
            padding: 10px 20px;
            margin-right: 5px;
            border-radius: 0;
            transition: all 0.2s ease;
        }

        .filter-tabs .nav-tabs .nav-link:hover {
            color: #667eea;
            background-color: #f7fafc;
        }

        .filter-tabs .nav-tabs .nav-link.active {
            color: #667eea;
            background-color: transparent;
            border-bottom-color: #667eea;
        }
    </style>
@endsection

@section('subcontent')
    <div class="confirmation-list-container">
        <div class="page-header">
            <h2><i class="fa fa-clipboard-list me-2"></i>HR Action - Confirmation</h2>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs mb-3">
            <ul class="nav nav-tabs" id="filterTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="all-tab" data-filter="all" type="button" role="tab">
                        <i class="fa fa-list me-2"></i>ALL
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="lm-tab" data-filter="LM" type="button" role="tab">
                        <i class="fa fa-user-tie me-2"></i>LM
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="hobu-tab" data-filter="HOBU" type="button" role="tab">
                        <i class="fa fa-user-shield me-2"></i>HOBU
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="hr-tab" data-filter="HR" type="button" role="tab">
                        <i class="fa fa-user-md me-2"></i>HR
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="completed-tab" data-filter="Completed" type="button" role="tab">
                        <i class="fa fa-check-circle me-2"></i>Completed
                    </button>
                </li>
            </ul>
        </div>

        <div class="table-wrapper">
            <table id="EntryTable" width="100%" class="table">
                <thead></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <!-- History Modal -->
    <div class="modal fade" id="historyModal" tabindex="-1" aria-labelledby="historyModalLabel" aria-hidden="true">
        <div class="modal-dialog" style="max-width: 85%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="historyModalLabel">Action History</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="historyEmployeeInfo" class="mb-4 p-3 bg-light rounded">
                        <!-- Employee info will be loaded here -->
                    </div>
                    <div id="historyActionsList">
                        <!-- Actions will be loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" onclick="printHistory()">
                        <i class="fa fa-print" style="margin-right: 5px;"></i> Print
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- HR Action Modal -->
    <div class="modal fade" id="hrActionModal" tabindex="-1" aria-labelledby="hrActionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="hrActionModalLabel">HR Recommendation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="hrActionForm">
                    <div class="modal-body">
                        <input type="hidden" id="hr_confirmation_id" name="confirmation_id">
                        <input type="hidden" id="hr_emp_id" name="emp_id">

                        <!-- Employee Field with Icon -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fa fa-user text-primary me-2"></i>Employee
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fa fa-user text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0 ps-0" id="hr_emp_name" readonly style="background-color: #f8f9fa;">
                            </div>
                        </div>

                        <!-- LM and HOBU Information Boxes Side by Side -->
                        <div class="row mb-4">
                            <!-- LM Information Box (Left) -->
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                                    <div class="card-body">
                                        <h6 class="mb-3 fw-bold text-primary">
                                            <i class="fa fa-user-tie me-2"></i>Line Manager (LM) Information
                                        </h6>
                                        <div id="lm_info_box">
                                            <div class="text-center text-muted py-3">
                                                <i class="fa fa-spinner fa-spin fa-2x"></i>
                                                <div class="mt-2">Loading...</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- HOBU Information Box (Right) -->
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                                    <div class="card-body">
                                        <h6 class="mb-3 fw-bold text-info">
                                            <i class="fa fa-user-shield me-2"></i>Head of Business Unit (HOBU) Information
                                        </h6>
                                        <div id="hobu_info_box">
                                            <div class="text-center text-muted py-3">
                                                <i class="fa fa-spinner fa-spin fa-2x"></i>
                                                <div class="mt-2">Loading...</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4" style="border-top: 2px solid #dee2e6;">

                        <h5 class="my-5 fw-bold text-dark">
                            <i class="fa fa-clipboard-check text-primary me-2"></i>HR Recommendation
                        </h5>

                        <!-- Action Type, Due Date, Salary in one row -->
                        <div class="row mb-3">
                            <div class="col-md-6" id="hr_action_type_col">
                                <label for="hr_action_type" class="form-label fw-semibold">
                                    Action Type <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fa fa-briefcase text-primary"></i>
                                    </span>
                                    <select class="form-select" id="hr_action_type" name="action_type" required style="border-left: 0;">
                                        <option value="">Select Action</option>
                                        <option value="8">
                                            <i class="fa fa-check-circle"></i> Permanent
                                        </option>
                                        <option value="11">Extend</option>
                                        <option value="12">Dismiss</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" id="hr_due_date_group" style="display: none;">
                                <label for="hr_due_date" class="form-label fw-semibold">
                                    <i class="fa fa-calendar-alt text-primary me-2"></i>Due Date <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="hr_due_date" name="due_date" placeholder="DD-MMM-YYYY" readonly>
                            </div>
                            <div class="col-md-6" id="hr_salary_col">
                                <label for="hr_salary_amount" class="form-label fw-semibold">
                                    Salary Increment (if any)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        ৳
                                    </span>
                                    <input type="number" class="form-control" id="hr_salary_amount" name="salary_amount" step="0.01" min="0" placeholder="0.00" style="border-left: 0;">
                                </div>
                            </div>
                        </div>

                        <!-- Comments full row -->
                        <div class="mb-3">
                            <label for="hr_comments" class="form-label fw-semibold">
                                <i class="fa fa-comment-dots text-primary me-2"></i>Comments
                            </label>
                            <textarea class="form-control" id="hr_comments" name="comments" rows="4" placeholder="Enter your comments here..." style="resize: vertical;"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                            <i class="fa fa-times me-2"></i>Close
                        </button>
                        <button type="submit" class="btn btn-primary shadow-sm">
                            <i class="fa fa-save me-2"></i>Save Action
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        var aTable;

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
                searchPlaceholder: "Search employees...",
                zeroRecords: '<div class="loading-state"><i class="fa fa-searchfa fa-inbox fa-3x mb-3 opacity-50"></i><div>No employees found</div></div>',
                loadingRecords: '<div class="loading-state"><i class="fa fa-spinner fa-spin"></i><div>Loading employees...</div></div>',
                processing: '<div class="loading-state"><i class="fa fa-spinner fa-spin"></i><div>Processing...</div></div>'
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
                url: "{{ route('confirmation.hr-data') }}"
            },
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }],
            columns: [{
                className: 'never',
                visible: false,
                data: 'company',
            }, {
                className: 'never',
                visible: false,
                data: 'full_name',
            }, {
                className: 'never',
                visible: false,
                data: 'depart_name',
            }, {
                className: 'never',
                visible: false,
                data: 'desig_name',
            }, {
                title: 'Employee',
                render: function(data, type, row) {
                    var man = "'" + "{{ asset('resources/images/appimages/man.png') }}" + "'";
                    var wman = "'" + "{{ asset('resources/images/appimages/female.svg') }}" + "'";
                    var image_path = '';
                    if (row.image_path != null) {
                        image_path = '{{ asset('') }}' + 'public/' + row.image_path;
                    }

                    var full_name = row.full_name || 'Empty';
                    var emp_code = row.emp_code || 'Empty';
                    var macid = row.machine_id || 'Empty';
                    var mid = row.id || 'Empty';
                    var role_name = row.role_name || 'Empty';
                    var marital_status = row.marital_status || 'Empty';
                    var blood = row.blood_group || 'Empty';

                    var avatarSrc = man;
                    if (row.gender == 'Female') {
                        avatarSrc = wman;
                    }
                    if (row.image_path != null) {
                        avatarSrc = image_path;
                    }

                    // Service Details
                    var desig_name = row.desig_name || 'Empty';
                    var depart_name = row.depart_name || 'Empty';
                    var company = row.company || 'Empty';
                    var doj = row.doj || 'Empty';
                    var employee_age = row.employee_age || 'N/A';

                    // Status
                    var emp_type = row.emp_type;
                    var estatus = row.estatuski;
                    var confirmation_date = row.confirmation_date;

                    // Request Info
                    var confirmation_status = row.confirmation_status || '';
                    var action_type = row.action_type || '';
                    var action_by = row.action_by || '';

                    var html = '';
                    html += '<div class="employee-card">';

                    // Avatar with Name - First column
                    html += '<div style="display: flex; align-items: center; gap: 12px; flex-shrink: 0; width: 250px; min-width: 250px; max-width: 250px;">';
                    html += '<img src="' + avatarSrc + '" class="employee-avatar" onerror="this.src=' + (row.gender == 'Female' ? wman : man) + '">';
                    html += '<div class="employee-main">';
                    html += '<div class="employee-name">' + full_name + '</div>';
                    html += '<div class="employee-meta">';
                    html += '<span><i class="fa fa-id-card"></i> ' + emp_code + '</span>';
                    html += '<span><i class="fa fa-user"></i> ' + marital_status + '</span>';
                    html += '<span class="badge blood-badge">' + blood + '</span>';
                    html += '</div>';
                    html += '</div>';
                    html += '</div>';

                    // Info Section - Service, Status, Request
                    html += '<div class="info-section">';

                    // Service Details - Second column
                    html += '<div class="info-service">';
                    html += '<div class="info-label"><i class="fa fa-briefcase"></i> Service</div>';
                    html += '<div class="info-value">' + desig_name + ' - ' + depart_name + '</div>';
                    html += '<div class="info-value" style="font-size: 11px; color: #718096;"><i class="fa fa-building"></i> ' + company + '</div>';
                    html += '<div class="info-value" style="font-size: 11px; color: #718096;"><i class="fa fa-calendar"></i> ' + doj + ' <span class="job-age-badge">' + employee_age + '</span></div>';
                    html += '</div>';

                    // Status - Third column
                    html += '<div class="info-status">';
                    html += '<div class="info-label"><i class="fa fa-info-circle"></i> Status</div>';
                    html += '<div class="info-value">' + emp_type + '</div>';

                    // Get latest action status and date
                    var allActions = row.all_actions || [];
                    var latestStatus = confirmation_status || '';
                    var latestActionDate = confirmation_date || '';

                    // If no status from latest confirmation, check all actions for the most recent status
                    if (!latestStatus && allActions.length > 0) {
                        // Get the most recent action (first one since they're ordered by created_at desc)
                        latestStatus = allActions[0].status || '';
                    }

                    // Get latest action created_at date
                    if (allActions.length > 0 && allActions[0].created_at) {
                        try {
                            var createdDate = new Date(allActions[0].created_at);
                            var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                            var day = String(createdDate.getDate()).padStart(2, '0');
                            var month = monthNames[createdDate.getMonth()];
                            var year = createdDate.getFullYear();
                            latestActionDate = day + '-' + month + '-' + year;
                        } catch(e) {
                            // Keep original confirmation_date if parsing fails
                        }
                    }

                    // Display status badge
                    if (latestStatus) {
                        var statusClass = 'request-none';
                        if (latestStatus == 'initiate') statusClass = 'request-initiate';
                        else if (latestStatus == 'In Progress') statusClass = 'request-progress';
                        else if (latestStatus == 'Completed') statusClass = 'request-completed';

                        html += '<div style="margin-top: 4px;"><span class="request-badge ' + statusClass + '">' + latestStatus + '</span></div>';
                    }

                    html += '<div class="info-value" style="font-size: 11px; color: #718096;"><i class="fa fa-calendar-check"></i> ' + latestActionDate + '</div>';

                    html += '</div>';

                    // Request Info - Fourth column
                    html += '<div class="info-Request">';
                    html += '<div class="info-label"><i class="fa fa-file-alt"></i> Request</div>';

                    // Display LM, HOBU, HR actions if any
                    if (allActions.length > 0) {
                        allActions.forEach(function(action) {
                            var actionTypeText = '';
                            if (action.action_type == 8) actionTypeText = 'Permanent';
                            else if (action.action_type == 11) actionTypeText = 'Extend';
                            else if (action.action_type == 12) actionTypeText = 'Dismiss';

                            if (actionTypeText && action.action_by) {
                                html += '<div class="info-value" style="margin-bottom: 4px;">' + actionTypeText + ' (' + action.action_by + ')</div>';
                            }
                        });
                    } else if (confirmation_status) {
                        var actionTypeText = '';
                        if (action_type == 8) actionTypeText = 'Permanent';
                        else if (action_type == 11) actionTypeText = 'Extend';
                        else if (action_type == 12) actionTypeText = 'Dismiss';

                        var requestClass = 'request-none';
                        if (confirmation_status == 'initiate') requestClass = 'request-initiate';
                        else if (confirmation_status == 'In Progress') requestClass = 'request-progress';
                        else if (confirmation_status == 'Completed') requestClass = 'request-completed';

                        html += '<div class="info-value">' + actionTypeText + ' <span style="font-size: 10px; color: #718096;">(' + action_by + ')</span></div>';
                        html += '<div style="margin-top: 4px;"><span class="request-badge ' + requestClass + '">' + confirmation_status + '</span></div>';
                    } else {
                        html += '<div class="info-value" style="color: #718096;">No Request</div>';
                        html += '<div style="margin-top: 4px;"><span class="request-badge request-none">None</span></div>';
                    }
                    html += '</div>';

                    // Total Months - Fifth column
                    var totalMonths = 0;
                    var monthsColorClass = 'months-green';
                    if (doj && doj != 'Empty') {
                        try {
                            // Parse DOJ date (format: DD-MMM-YYYY)
                            var dojParts = doj.split('-');
                            if (dojParts.length == 3) {
                                var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                                var monthIndex = monthNames.indexOf(dojParts[1]);
                                if (monthIndex !== -1) {
                                    var dojDate = new Date(parseInt(dojParts[2]), monthIndex, parseInt(dojParts[0]));
                                    var today = new Date();
                                    var yearsDiff = today.getFullYear() - dojDate.getFullYear();
                                    var monthsDiff = today.getMonth() - dojDate.getMonth();
                                    totalMonths = (yearsDiff * 12) + monthsDiff;

                                    // Determine color based on months
                                    if (totalMonths >= 6) {
                                        monthsColorClass = 'months-red';
                                    } else if (totalMonths >= 3) {
                                        monthsColorClass = 'months-yellow';
                                    } else {
                                        monthsColorClass = 'months-green';
                                    }
                                }
                            }
                        } catch(e) {
                            totalMonths = 0;
                        }
                    }

                    html += '<div class="months-column">';
                    html += '<div class="info-label" style="visibility: hidden;">Months</div>'; // Spacer for alignment
                    html += '<div class="months-value ' + monthsColorClass + '">' + totalMonths + '</div>';
                    html += '<div class="months-label text-muted">Months</div>';
                    html += '</div>';

                    html += '</div>';

                    // Action Buttons - 2x2 Grid
                    var empId = row.id;
                    var confirmationId = row.confirmation_id;
                    html += '<div class="action-buttons">';
                    if (confirmationId) {
                        html += '<button class="btn btn-sm btn-primary" style="width: 90px;" onclick="openHrActionModal(' + empId + ', ' + confirmationId + ', \'' + row.full_name + '\', ' + row.action_type + ', \'' + row.action_by + '\', \'' + (row.confirmation_comments || '') + '\', ' + (row.salary_amount || 0) + ', \'' + (row.confirmation_status || 'initiate') + '\')" title="HR Action">Action</button>';
                    } else {
                        html += '<button class="btn btn-sm btn-success" style="width: 90px;" onclick="openHrActionModal(' + empId + ', null, \'' + row.full_name + '\', null, null, null, null, null)" title="Create Request">Create</button>';
                    }
                    html += '<button class="btn btn-sm btn-info" style="width: 90px;" onclick="openHistoryModal(' + empId + ')" title="View History">History</button>';
                    html += '</div>';

                    html += '</div>';
                    return html;
                }
            }]
        });

        // Tab filtering functionality
        var currentFilter = 'all';

        // Custom filter function
        $.fn.dataTable.ext.search.push(
            function(settings, data, dataIndex) {
                if (settings.nTable.id !== 'EntryTable') {
                    return true;
                }

                if (currentFilter === 'all') {
                    return true;
                }

                var row = aTable.row(dataIndex).data();
                if (!row) return false;

                var allActions = row.all_actions || [];

                if (currentFilter === 'LM') {
                    // Show only rows where action was taken by LM
                    return allActions.some(function(action) {
                        return action.action_by === 'LM';
                    });
                } else if (currentFilter === 'HOBU') {
                    // Show rows where action was taken by LM and/or HOBU
                    return allActions.some(function(action) {
                        return action.action_by === 'LM' || action.action_by === 'HOBU';
                    });
                } else if (currentFilter === 'HR') {
                    // Show rows where action was taken by HR
                    return allActions.some(function(action) {
                        return action.action_by === 'HR';
                    });
                } else if (currentFilter === 'Completed') {
                    // Show rows where status is Completed
                    var confirmationStatus = row.confirmation_status || '';
                    if (confirmationStatus === 'Completed') {
                        return true;
                    }
                    // Also check in all_actions
                    return allActions.some(function(action) {
                        return action.status === 'Completed';
                    });
                }

                return true;
            }
        );

        // Tab click handlers
        $('#filterTabs button').on('click', function() {
            var filter = $(this).data('filter');

            // Update active tab
            $('#filterTabs button').removeClass('active');
            $(this).addClass('active');

            // Update current filter
            currentFilter = filter;

            // Redraw table with new filter
            aTable.draw();
        });

        function openHrActionModal(empId, confirmationId, empName, actionType, actionBy, comments, salaryAmount, status) {
            $('#hr_emp_id').val(empId);
            $('#hr_confirmation_id').val(confirmationId || '');
            $('#hr_emp_name').val(empName);

            // Reset form - always keep fields blank
            $('#hr_action_type').val('');
            $('#hr_comments').val('');
            $('#hr_salary_amount').val('');
            $('#hr_due_date').val('');
            $('#hr_due_date_group').hide();
            $('#hr_due_date').prop('required', false);

            // Default to 2 columns
            $('#hr_action_type_col').removeClass('col-md-4').addClass('col-md-6');
            $('#hr_salary_col').removeClass('col-md-4').addClass('col-md-6');

            // Fetch LM and HOBU actions
            $('#lm_info_box').html('<div class="text-center text-muted py-3"><i class="fa fa-spinner fa-spin fa-2x"></i><div class="mt-2">Loading...</div></div>');
            $('#hobu_info_box').html('<div class="text-center text-muted py-3"><i class="fa fa-spinner fa-spin fa-2x"></i><div class="mt-2">Loading...</div></div>');

            $.ajax({
                url: "{{ route('confirmation.lm-hobu-actions', ':empId') }}".replace(':empId', empId),
                type: 'GET',
                success: function(res) {
                    if (res.success) {
                        // Display LM Information
                        var lmHtml = '';
                        if (res.lm_action) {
                            var actionBadge = '';
                            if (res.lm_action.action_type_text == 'Permanent') {
                                actionBadge = '<span class="badge bg-success"><i class="fa fa-check-circle me-1"></i>' + res.lm_action.action_type_text + '</span>';
                            } else if (res.lm_action.action_type_text == 'Extend') {
                                actionBadge = '<span class="badge bg-warning text-dark"><i class="fa fa-clock me-1"></i>' + res.lm_action.action_type_text + '</span>';
                            } else if (res.lm_action.action_type_text == 'Dismiss') {
                                actionBadge = '<span class="badge bg-danger"><i class="fa fa-times-circle me-1"></i>' + res.lm_action.action_type_text + '</span>';
                            } else {
                                actionBadge = '<span class="badge bg-secondary">' + res.lm_action.action_type_text + '</span>';
                            }

                            lmHtml += '<div class="mb-3 p-2 rounded" style="background-color: rgba(255,255,255,0.7);">';
                            lmHtml += '<div class="mb-2"><i class="fa fa-briefcase text-primary me-2"></i><strong>Latest Requested Action:</strong></div>';
                            lmHtml += '<div class="ms-4 mb-3">' + actionBadge + '</div>';
                            lmHtml += '<div class="mb-2"><i class="fa fa-comment text-info me-2"></i><strong>Latest Comments:</strong></div>';
                            lmHtml += '<div class="ms-4 mb-3 text-muted">' + (res.lm_action.comments || '<span class="text-muted">N/A</span>') + '</div>';
                            lmHtml += '<div class="mb-3"><i class="fa fa-dollar-sign text-success me-2"></i><strong>Salary Recommendation:</strong> <span class="fw-bold text-success">' + (res.lm_action.salary_amount ? '৳ ' + res.lm_action.salary_amount : '<span class="text-muted">N/A</span>') + '</span></div>';
                            if (res.lm_action.due_date) {
                                lmHtml += '<div class="mb-3"><i class="fa fa-calendar-alt text-warning me-2"></i><strong>Due Date:</strong> <span class="fw-semibold">' + res.lm_action.due_date + '</span></div>';
                            }
                            lmHtml += '</div>';
                        } else {
                            lmHtml = '<div class="text-center text-muted py-4">';
                            lmHtml += '<i class="fa fa-inbox fa-3x mb-3 opacity-50"></i>';
                            lmHtml += '<div>No LM action found</div>';
                            lmHtml += '</div>';
                        }
                        $('#lm_info_box').html(lmHtml);

                        // Display HOBU Information
                        var hobuHtml = '';
                        if (res.hobu_action) {
                            var actionBadge = '';
                            if (res.hobu_action.action_type_text == 'Permanent') {
                                actionBadge = '<span class="badge bg-success"><i class="fa fa-check-circle me-1"></i>' + res.hobu_action.action_type_text + '</span>';
                            } else if (res.hobu_action.action_type_text == 'Extend') {
                                actionBadge = '<span class="badge bg-warning text-dark"><i class="fa fa-clock me-1"></i>' + res.hobu_action.action_type_text + '</span>';
                            } else if (res.hobu_action.action_type_text == 'Dismiss') {
                                actionBadge = '<span class="badge bg-danger"><i class="fa fa-times-circle me-1"></i>' + res.hobu_action.action_type_text + '</span>';
                            } else {
                                actionBadge = '<span class="badge bg-secondary">' + res.hobu_action.action_type_text + '</span>';
                            }

                            hobuHtml += '<div class="mb-3 p-2 rounded" style="background-color: rgba(255,255,255,0.7);">';
                            hobuHtml += '<div class="mb-2"><i class="fa fa-briefcase text-info me-2"></i><strong>Latest Requested Action:</strong></div>';
                            hobuHtml += '<div class="ms-4 mb-3">' + actionBadge + '</div>';
                            hobuHtml += '<div class="mb-2"><i class="fa fa-comment text-info me-2"></i><strong>Latest Comments:</strong></div>';
                            hobuHtml += '<div class="ms-4 mb-3 text-muted">' + (res.hobu_action.comments || '<span class="text-muted">N/A</span>') + '</div>';
                            hobuHtml += '<div class="mb-3"><i class="fa fa-dollar-sign text-success me-2"></i><strong>Salary Recommendation:</strong> <span class="fw-bold text-success">' + (res.hobu_action.salary_amount ? '৳ ' + res.hobu_action.salary_amount : '<span class="text-muted">N/A</span>') + '</span></div>';
                            if (res.hobu_action.due_date) {
                                hobuHtml += '<div class="mb-3"><i class="fa fa-calendar-alt text-warning me-2"></i><strong>Due Date:</strong> <span class="fw-semibold">' + res.hobu_action.due_date + '</span></div>';
                            }
                            hobuHtml += '</div>';
                        } else {
                            hobuHtml = '<div class="text-center text-muted py-4">';
                            hobuHtml += '<i class="fa fa-inbox fa-3x mb-3 opacity-50"></i>';
                            hobuHtml += '<div>No HOBU action found</div>';
                            hobuHtml += '</div>';
                        }
                        $('#hobu_info_box').html(hobuHtml);
                    }
                },
                error: function() {
                    $('#lm_info_box').html('<div class="text-danger">Error loading LM information</div>');
                    $('#hobu_info_box').html('<div class="text-danger">Error loading HOBU information</div>');
                }
            });

            $('#hrActionModal').modal('show');
        }

        // Initialize daterangepicker for due_date
        function initDueDatePicker() {
            $('#hr_due_date').daterangepicker({
                singleDatePicker: true,
                autoApply: true,
                showDropdowns: true,
                autoUpdateInput: false,
                locale: {
                    format: "DD-MMM-YYYY",
                    cancelLabel: 'Clear'
                }
            });

            $('#hr_due_date').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD-MMM-YYYY'));
            });

            $('#hr_due_date').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });
        }

        // Show/hide due_date field based on action type
        $('#hr_action_type').on('change', function() {
            var actionType = $(this).val();
            if (actionType == 11) {
                $('#hr_due_date_group').show();
                $('#hr_due_date').prop('required', true);
                // Adjust columns: Action Type (col-md-4), Due Date (col-md-4), Salary (col-md-4)
                $('#hr_action_type_col').removeClass('col-md-6').addClass('col-md-4');
                $('#hr_salary_col').removeClass('col-md-6').addClass('col-md-4');
                // Initialize daterangepicker if not already initialized
                if (!$('#hr_due_date').data('daterangepicker')) {
                    initDueDatePicker();
                }
            } else {
                $('#hr_due_date_group').hide();
                $('#hr_due_date').prop('required', false);
                $('#hr_due_date').val('');
                // Adjust columns: Action Type (col-md-6), Salary (col-md-6)
                $('#hr_action_type_col').removeClass('col-md-4').addClass('col-md-6');
                $('#hr_salary_col').removeClass('col-md-4').addClass('col-md-6');
            }
        });

        $('#hrActionForm').on('submit', function(e) {
            e.preventDefault();

            var confirmationId = $('#hr_confirmation_id').val();
            var actionType = $('#hr_action_type').val();
            if (!actionType) {
                message('Please select an action type', '#FF0000', 'white', 'error', 'Error');
                return;
            }

            // Convert due_date from DD-MMM-YYYY to YYYY-MM-DD format for backend
            var dueDate = $('#hr_due_date').val() || null;
            if (dueDate) {
                // Convert DD-MMM-YYYY to YYYY-MM-DD
                var dateParts = dueDate.split('-');
                if (dateParts.length === 3) {
                    var months = {
                        'Jan': '01', 'Feb': '02', 'Mar': '03', 'Apr': '04',
                        'May': '05', 'Jun': '06', 'Jul': '07', 'Aug': '08',
                        'Sep': '09', 'Oct': '10', 'Nov': '11', 'Dec': '12'
                    };
                    var day = dateParts[0].padStart(2, '0');
                    var month = months[dateParts[1]] || '01';
                    var year = dateParts[2];
                    dueDate = year + '-' + month + '-' + day;
                }
            }

            // HR should always create a NEW action entry, not update existing LM/HOBU actions
            // The confirmationId is only for reference to display LM/HOBU info, not for updating
            var formData = {
                emp_id: $('#hr_emp_id').val(),
                action_type: actionType,
                comments: $('#hr_comments').val(),
                salary_amount: $('#hr_salary_amount').val() || null,
                status: 'In Progress', // Always set to "In Progress" when HR saves
                due_date: dueDate,
                action_by: 'HR' // Always mark as HR action
            };

            // Always use storeAction to create new HR action entry
            var url = "{{ route('confirmation.action.store') }}";

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                },
                error: function(res) {
                    $("#llogo").removeClass("spinner");
                    var errorMessage = res.responseJSON?.message || 'Error occurred';
                    message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                },
                type: 'POST',
                url: url,
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    message(res.message, '#29912b', 'white', 'error', 'Success');
                    $('#hrActionModal').modal('hide');
                    aTable.ajax.reload();
                }
            });
        });

        function openHistoryModal(empId) {
            $('#historyModal').modal('show');
            $('#historyEmployeeInfo').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
            $('#historyActionsList').html('');

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                },
                error: function(res) {
                    $("#llogo").removeClass("spinner");
                    var errorMessage = res.responseJSON?.message || 'Error occurred';
                    message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                },
                type: 'GET',
                url: "{{ route('confirmation.history', ':empId') }}".replace(':empId', empId),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    if (res.success) {
                        // Display employee information
                        var emp = res.employee;
                        var empInfoHtml = '<div class="row">';
                        empInfoHtml += '<div class="col-md-6"><strong>Employee Code:</strong> ' + (emp.emp_code || 'N/A') + '</div>';
                        empInfoHtml += '<div class="col-md-6"><strong>Name:</strong> ' + (emp.full_name || 'N/A') + '</div>';
                        empInfoHtml += '<div class="col-md-6"><strong>Designation:</strong> ' + (emp.desig_name || 'N/A') + '</div>';
                        empInfoHtml += '<div class="col-md-6"><strong>Department:</strong> ' + (emp.depart_name || 'N/A') + '</div>';
                        empInfoHtml += '<div class="col-md-6"><strong>Company:</strong> ' + (emp.company || 'N/A') + '</div>';
                        empInfoHtml += '<div class="col-md-6"><strong>Date of Joining:</strong> ' + (emp.doj || 'N/A') + '</div>';
                        empInfoHtml += '</div>';
                        $('#historyEmployeeInfo').html(empInfoHtml);

                        // Display actions
                        if (res.actions && res.actions.length > 0) {
                            var actionsHtml = '<table class="table table-bordered table-striped">';
                            actionsHtml += '<thead><tr>';
                            actionsHtml += '<th>Action By</th>';
                            actionsHtml += '<th>Comments</th>';
                            actionsHtml += '<th>Salary Amount</th>';
                            actionsHtml += '<th>Due Date</th>';
                            actionsHtml += '<th>Action Type</th>';
                            actionsHtml += '</tr></thead><tbody>';

                            res.actions.forEach(function(action) {
                                actionsHtml += '<tr>';
                                actionsHtml += '<td>' + action.action_by + ' (' + (action.action_by_name || 'Unknown') + ' - ' + (action.action_by_code || 'N/A') + ')</td>';
                                actionsHtml += '<td>' + (action.comments || 'N/A') + '</td>';
                                actionsHtml += '<td>' + (action.salary_amount ? action.salary_amount : 'N/A') + '</td>';
                                actionsHtml += '<td>' + (action.due_date ? action.due_date : 'N/A') + '</td>';
                                actionsHtml += '<td>' + action.action_type_text + '</td>';
                                actionsHtml += '</tr>';
                            });

                            actionsHtml += '</tbody></table>';
                            $('#historyActionsList').html(actionsHtml);
                        } else {
                            $('#historyActionsList').html('<div class="alert alert-info">No action history found for this employee.</div>');
                        }
                    }
                }
            });
        }

        function printHistory() {
            // Get employee info and actions HTML
            var employeeInfo = document.getElementById('historyEmployeeInfo').innerHTML;
            var actionsList = document.getElementById('historyActionsList').innerHTML;

            // Create a temporary print container
            var printContainer = document.createElement('div');
            printContainer.id = 'printContainer';
            printContainer.innerHTML = '<h2 style="color: #000; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px;">Action History Report</h2>' +
                '<div class="employee-info" style="background-color: #fff; border: 1px solid #000; padding: 15px; margin-bottom: 20px;">' + employeeInfo + '</div>' +
                actionsList;

            // Add print styles - all black and white
            var printStyles = document.createElement('style');
            printStyles.innerHTML = `
                @media print {
                    @page {
                        margin: 0;
                    }
                    * {
                        color: #000 !important;
                        background: #fff !important;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                    html, body {
                        margin: 0 !important;
                        padding: 0 !important;
                    }
                    body * {
                        visibility: hidden;
                    }
                    #printContainer, #printContainer * {
                        visibility: visible;
                        color: #000 !important;
                        background: #fff !important;
                    }
                    #printContainer {
                        position: absolute;
                        left: 0;
                        top: 0;
                        width: 100%;
                        padding: 20px;
                        margin: 0 !important;
                        background: #fff !important;
                    }
                    #printContainer h2 {
                        color: #000 !important;
                        border-bottom: 2px solid #000 !important;
                        margin-top: 0 !important;
                    }
                    .employee-info {
                        background: #fff !important;
                        border: 1px solid #000 !important;
                    }
                    .table {
                        width: calc(100% - 5px);
                        border-collapse: collapse;
                        margin-top: 20px;
                        margin-right: 5px;
                        font-size: 11px !important;
                    }
                    .table th, .table td {
                        border: 1px solid #000 !important;
                        padding: 8px 5px 8px 8px;
                        text-align: left;
                        color: #000 !important;
                        background: #fff !important;
                        word-wrap: break-word;
                        word-break: break-word;
                        white-space: normal;
                        font-size: 11px !important;
                    }
                    .table th {
                        background: #fff !important;
                        font-weight: bold;
                        color: #000 !important;
                        border: 1px solid #000 !important;
                        font-size: 11px !important;
                    }
                    .badge {
                        padding: 4px 8px;
                        border: 1px solid #000 !important;
                        font-size: 10px !important;
                        background: #fff !important;
                        color: #000 !important;
                    }
                    .badge.bg-warning,
                    .badge.bg-info,
                    .badge.bg-success {
                        background: #fff !important;
                        color: #000 !important;
                        border: 1px solid #000 !important;
                    }
                    .alert {
                        background: #fff !important;
                        border: 1px solid #000 !important;
                        color: #000 !important;
                    }
                }
            `;

            // Append to body temporarily
            document.body.appendChild(printContainer);
            document.head.appendChild(printStyles);

            // Trigger print
            window.print();

            // Clean up after printing
            setTimeout(function() {
                document.body.removeChild(printContainer);
                document.head.removeChild(printStyles);
            }, 100);
        }
    </script>
@endsection
