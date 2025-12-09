@extends('../layout/' . $layout)

@section('subhead')
    <title>Confirmation List</title>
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
            width: 100px;
            min-width: 100px;
            max-width: 100px;
            overflow: hidden;
        }
        .info-Request {
            display: flex;
            flex-direction: column;
            gap: 2px;
            width: 110px;
            min-width: 110px;
            max-width: 110px;
            overflow: hidden;
        }

        .months-column {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 50px;
            max-width: 50px;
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
            display: grid;
            grid-template-columns: repeat(2, 1fr);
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
    </style>
@endsection

@section('subcontent')
    <div class="confirmation-list-container">
        <div class="page-header">
            <h2><i class="fa fa-clipboard-list me-2"></i>Confirmation List</h2>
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

    <!-- Action Modal -->
    <div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="actionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="actionModalLabel">Request Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="actionForm">
                    <div class="modal-body">
                        <input type="hidden" id="action_emp_id" name="emp_id">
                        <input type="hidden" id="action_type" name="action_type">

                        <div class="mb-4 text-center">
                            <div id="action_type_display" style="font-size: 24px; font-weight: 700; color: #667eea; padding: 15px; background: linear-gradient(135deg, #f6f8fb 0%, #e9ecef 100%); border-radius: 8px; border: 2px solid #667eea;"></div>
                        </div>

                        <div class="mb-3" id="due_date_group" style="display: none;">
                            <label for="due_date" class="form-label">
                                <i class="fa fa-calendar me-2"></i>Due Date <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="due_date" name="due_date" placeholder="DD-MMM-YYYY" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="comments" class="form-label">
                                <i class="fa fa-comment me-2"></i>Breife about his/her performance <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" id="comments" name="comments" rows="3"></textarea>
                        </div>

                        <div class="mb-3" id="salary_amount_group">
                            <label for="salary_amount" class="form-label">
                                <i class="fa fa-money-bill me-2"></i>Salary Increase (if any)
                            </label>
                            <input type="number" class="form-control" id="salary_amount" name="salary_amount" step="0.01" min="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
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
                zeroRecords: '<div class="loading-state"><i class="fa fa-search"></i><div>No employees found</div></div>',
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
                url: "{{ route('confirmation.data') }}"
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
                    html += '<div class="action-buttons">';
                    html += '<button class="btn btn-sm btn-primary"  onclick="openActionModal(' + empId + ', 8, \'Permanent\')" title="Permanent">Permanent</button>';
                    html += '<button class="btn btn-sm btn-info"  onclick="openActionModal(' + empId + ', 11, \'Extend\')" title="Extend">Extend</button>';
                    html += '<button class="btn btn-sm btn-danger"  onclick="openActionModal(' + empId + ', 12, \'Dismiss\')" title="Dismiss">Dismiss</button>';
                    html += '<button class="btn btn-sm btn-success"  onclick="openHistoryModal(' + empId + ')" title="History">History</button>';
                    html += '</div>';

                    html += '</div>';
                    return html;
                }
            }]
        });

        function openActionModal(empId, actionType, actionName) {
            $('#action_emp_id').val(empId);
            $('#action_type').val(actionType);
            $('#action_type_display').text(actionName);
            $('#comments').val('');
            $('#salary_amount').val('');
            $('#due_date').val('');

            // Set color based on action type
            var actionColor = '#667eea';
            var actionBg = 'linear-gradient(135deg, #f6f8fb 0%, #e9ecef 100%)';
            var actionBorder = '#667eea';

            if (actionType == 8) {
                // Permanent - Green
                actionColor = '#11998e';
                actionBg = 'linear-gradient(135deg, #11998e 0%, #38ef7d 100%)';
                actionBorder = '#11998e';
            } else if (actionType == 11) {
                // Extend - Pink
                actionColor = '#f5576c';
                actionBg = 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)';
                actionBorder = '#f5576c';
            } else if (actionType == 12) {
                // Dismiss - Yellow/Red
                actionColor = '#fa709a';
                actionBg = 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)';
                actionBorder = '#fa709a';
            }

            $('#action_type_display').css({
                'color': '#fff',
                'background': actionBg,
                'border-color': actionBorder
            });

            if (actionType == 11) {
                $('#due_date_group').show();
                $('#due_date').prop('required', true);
                // Initialize daterangepicker if not already initialized
                if (!$('#due_date').data('daterangepicker')) {
                    initDueDatePicker();
                }
            } else {
                $('#due_date_group').hide();
                $('#due_date').prop('required', false);
            }

            if (actionType == 12) {
                $('#salary_amount_group').hide();
            } else {
                $('#salary_amount_group').show();
            }

            $('#actionModal').modal('show');
        }

        // Initialize daterangepicker for due_date
        function initDueDatePicker() {
            if ($('#due_date').data('daterangepicker')) {
                $('#due_date').data('daterangepicker').remove();
            }
            $('#due_date').daterangepicker({
                singleDatePicker: true,
                autoApply: true,
                showDropdowns: true,
                autoUpdateInput: false,
                locale: {
                    format: "DD-MMM-YYYY",
                    cancelLabel: 'Clear'
                }
            });

            $('#due_date').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD-MMM-YYYY'));
            });

            $('#due_date').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });
        }

        $('#actionForm').on('submit', function(e) {
            e.preventDefault();

            // Convert due_date from DD-MMM-YYYY to YYYY-MM-DD format for backend
            var dueDate = $('#due_date').val() || null;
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

            var formData = {
                emp_id: $('#action_emp_id').val(),
                action_type: $('#action_type').val(),
                comments: $('#comments').val(),
                salary_amount: $('#salary_amount').val() || null,
                due_date: dueDate
            };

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
                url: "{{ route('confirmation.action.store') }}",
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    message(res.message, '#29912b', 'white', 'error', 'Success');
                    $('#actionModal').modal('hide');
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

                        if (res.actions && res.actions.length > 0) {
                            var actionsHtml = '<table class="table table-bordered table-striped">';
                            actionsHtml += '<thead><tr>';
                            actionsHtml += '<th>Action Type</th>';
                            actionsHtml += '<th>Action By</th>';
                            actionsHtml += '<th>Status</th>';
                            actionsHtml += '<th>Comments</th>';
                            actionsHtml += '<th>Salary Amount</th>';
                            actionsHtml += '<th>Due Date</th>';
                            actionsHtml += '<th>Created At</th>';
                            actionsHtml += '</tr></thead><tbody>';

                            res.actions.forEach(function(action) {
                                var statusBadge = '';
                                if (action.status == 'initiate') {
                                    statusBadge = '<span class="badge bg-warning">Initiate</span>';
                                } else if (action.status == 'In Progress') {
                                    statusBadge = '<span class="badge bg-info">In Progress</span>';
                                } else if (action.status == 'Completed') {
                                    statusBadge = '<span class="badge bg-success">Completed</span>';
                                }

                                actionsHtml += '<tr>';
                                actionsHtml += '<td>' + action.action_type_text + '</td>';
                                actionsHtml += '<td>' + action.action_by + ' (' + (action.action_by_name || 'Unknown') + ' - ' + (action.action_by_code || 'N/A') + ')</td>';
                                actionsHtml += '<td>' + statusBadge + '</td>';
                                actionsHtml += '<td>' + (action.comments || 'N/A') + '</td>';
                                actionsHtml += '<td>' + (action.salary_amount ? action.salary_amount : 'N/A') + '</td>';
                                actionsHtml += '<td>' + (action.due_date ? action.due_date : 'N/A') + '</td>';
                                actionsHtml += '<td>' + action.created_at_formatted + '</td>';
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
            var employeeInfo = document.getElementById('historyEmployeeInfo').innerHTML;
            var actionsList = document.getElementById('historyActionsList').innerHTML;

            var printContainer = document.createElement('div');
            printContainer.id = 'printContainer';
            printContainer.innerHTML = '<h2 style="color: #000; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px;">Action History Report</h2>' +
                '<div class="employee-info" style="background-color: #fff; border: 1px solid #000; padding: 15px; margin-bottom: 20px;">' + employeeInfo + '</div>' +
                actionsList;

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

            document.body.appendChild(printContainer);
            document.head.appendChild(printStyles);

            window.print();

            setTimeout(function() {
                document.body.removeChild(printContainer);
                document.head.removeChild(printStyles);
            }, 100);
        }
    </script>
@endsection
