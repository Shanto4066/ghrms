@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee Conduct</title>
    <style>
        .conduct-container { padding: 15px; }
        .conduct-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
            margin-bottom: 15px;
        }
        .conduct-filter-label {
            display: block;
            margin-bottom: 6px;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
        }
        .conduct-filter-control {
            min-height: 40px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
        }
        #conductTable.table {
            border-collapse: collapse !important;
            border: 1px solid #e2e8f0 !important;
        }
        #conductTable.table-bordered th,
        #conductTable.table-bordered td {
            border: 1px solid #e2e8f0 !important;
            padding: 10px 14px;
            vertical-align: middle;
        }
        #conductTable thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }
        #conductTable.table-striped tbody tr:nth-of-type(odd) { background: #f8fafc; }
        #conductTable.table-hover tbody tr:hover { background: #f1f5f9 !important; }
        #conductTable td.conduct-note-cell {
            min-width: 220px;
            max-width: 420px;
            white-space: normal !important;
            overflow-wrap: anywhere;
        }
        .conduct-employee-photo {
            width: 42px;
            height: 42px;
            object-fit: cover;
            border: 1px solid #cbd5e1;
        }
        .conduct-employee-name { color: #1e293b; font-weight: 600; }
        .conduct-employee-meta { color: #64748b; font-size: 12px; line-height: 1.5; }
        /* .conduct-actions { display: flex; justify-content: center; gap: 6px; white-space: nowrap; }
        .conduct-actions .btn { width: 32px; height: 32px; padding: 0; } */
        .conduct-empty-state { padding: 32px 12px !important; color: #64748b; text-align: center; }
        .conduct-btn{
            min-width: 100px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #fff;
            transition: transform 0.2s ease;
        }
        
        /* Select2 Custom Styling */
        .select2-container {
            width: 100% !important;
        }
        .select2-container--default .select2-selection--single {
            height: 42px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            background-color: #fff;
            font-size: 14px;
            position: relative;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #1e293b;
            padding-left: 12px;
            padding-right: 55px;
            line-height: normal;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            width: 100%;
        }
        .select2-container--default .select2-selection--single .select2-selection__clear {
            position: absolute !important;
            right: 28px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            float: none !important;
            margin: 0 !important;
            font-size: 16px;
            color: #94a3b8;
            cursor: pointer;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 6px;
            line-height: 1;
        }
        .select2-container--default .select2-selection--single .select2-selection__clear:hover {
            color: #ef4444;
        }
        .select2-container--default .select2-selection--single .select2-selection__clear::after {
            content: "|";
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 300;
            cursor: default;
            pointer-events: none;
            margin-left: 4px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
            right: 8px;
            position: absolute;
            top: 0;
        }
        .select2-dropdown {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            font-size: 14px;
        }
        @media (max-width: 767.98px) {
            .conduct-container { padding: 8px; }
            .conduct-card { padding: 14px; }
        }
    </style>
@endsection

@section('subcontent')
    <div class="conduct-container">
        <div class="intro-y d-flex flex-column flex-sm-row align-items-center mb-4">
            <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Employee Conduct Record</h2>
            <div class="w-sm-auto d-flex mt-2 mt-sm-0">
                <a href="{{ route('pim.conduct.create', ['layout' => 'side-menu']) }}" class="btn-hover-sm color-5 hvr-grow conduct-btn" id="addConductBtn">
                    <i data-feather="plus" class="w-4 h-4 me-1"></i> Conduct
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        <div class="conduct-card">
            <div class="row g-3 align-items-end">
                <div class="col-lg-3 col-md-6">
                    <label class="conduct-filter-label" for="filterEmployee">Employee</label>
                    <select class="form-select conduct-filter-control" id="filterEmployee">
                        <option value="">All employees</option>
                        @foreach (($employees ?? []) as $employee)
                            <option value="{{ $employee->id }}">
                                {{ $employee->full_name }}{{ $employee->emp_code ? ' (' . $employee->emp_code . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="conduct-filter-label" for="filterDepartment">Department</label>
                    <select class="form-select conduct-filter-control" id="filterDepartment">
                        <option value="">All departments</option>
                        <!-- @foreach (($departments ?? []) as $department)
                            <option value="{{ $department->id }}">{{ $department->depart_name }}</option>
                        @endforeach -->
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="conduct-filter-label" for="filterDesignation">Designation</label>
                    <select class="form-select conduct-filter-control" id="filterDesignation">
                        <option value="">All designations</option>
                        <!-- @foreach (($designations ?? []) as $designation)
                            <option value="{{ $designation->id }}">{{ $designation->desig_name }}</option>
                        @endforeach -->
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="conduct-filter-label" for="filterDateFrom">From date</label>
                    <input type="date" class="form-control conduct-filter-control" id="filterDateFrom">
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="conduct-filter-label" for="filterDateTo">To date</label>
                    <input type="date" class="form-control conduct-filter-control" id="filterDateTo">
                </div>
                <div class="col-lg-1 col-md-6">
                    <button type="button" class="btn btn-outline-secondary w-100" id="resetConductFilters" title="Clear filters">
                        Clear
                    </button>
                </div>
            </div>
        </div>

        <div class="conduct-card p-3 p-md-4">
            <div class="table-responsive">
                <table id="conductTable" class="table table-bordered table-striped table-hover w-100">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 75px;">Date</th>
                            <th>Conduct Note</th>
                            <th>Employee</th>
                            <th>Created By</th>
                            <th>Updated By</th>
                            <th class="text-center" style="max-width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(function () {
            function escapeHtml(value) {
                return String(value == null ? '' : value).replace(/[&<>"']/g, function (character) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[character];
                });
            }

            function employeeOf(row) {
                return row.employee || row.emp || {};
            }

            function displayName(row) {
                var employee = employeeOf(row);
                return row.full_name || employee.full_name || '—';
            }

            function photoUrl(row) {
                var employee = employeeOf(row);
                var fallback = employee.gender === 'Female'
                    ? "{{ asset('resources/images/appimages/female.svg') }}"
                    : "{{ asset('resources/images/appimages/man.png') }}";
                var path = employee.image_path;

                if (!path) return fallback;
                if (/^https?:\/\//i.test(path) || path.indexOf('/') === 0) return path;
                return "{{ asset('') }}" + 'public/' + path.replace(/^\/+/, '');
            }

            function auditName(row, field) {
                var relation = row[field + '_user'] || row[field + 'User'] || {};
                return row[field + '_name'] || relation.name || '—';
            }

            $('#filterEmployee').select2({
                placeholder: 'All employees',
                allowClear: true,
                width: '100%'
            });
            $('#filterDepartment').select2({
                placeholder: 'All departments',
                allowClear: true,
                width: '100%'
            });
            $('#filterDesignation').select2({
                placeholder: 'All designations',
                allowClear: true,
                width: '100%'
            });

            $.fn.dataTable.ext.search.push(function (settings, searchData, index, rowData) {
                if (settings.nTable.id !== 'conductTable') {
                    return true;
                }

                var empId = $('#filterEmployee').val();
                var deptId = $('#filterDepartment').val();
                var desigId = $('#filterDesignation').val();
                var fromDate = $('#filterDateFrom').val();
                var toDate = $('#filterDateTo').val();

                var employee = rowData.employee || {};
                var rowEmpId = String(rowData.emp_id || employee.id || '');
                var rowDeptId = String(employee.department_id || '');
                var rowDesigId = String(employee.designation_id || '');
                var rowDate = rowData.conduct_date_iso  || '';

                if (empId && rowEmpId !== String(empId)) return false;
                if (deptId && rowDeptId !== String(deptId)) return false;
                if (desigId && rowDesigId !== String(desigId)) return false;
                if (fromDate && (!rowDate || rowDate < fromDate)) return false;
                if (toDate && (!rowDate || rowDate > toDate)) return false;

                return true;
            });

            function populateDepartmentAndDesignationFilters(rows) {
                var deptMap = {};
                var desigMap = {};

                rows.each(function (row) {
                    var emp = employeeOf(row);

                    var deptId = emp.department_id;
                    var deptName = emp.department_name || (emp.department && emp.department.depart_name) || '';
                    if (deptId && deptName && !deptMap[deptId]) {
                        deptMap[deptId] = deptName;
                    }

                    var desigId = emp.designation_id;
                    var desigName = emp.designation_name || (emp.designation && emp.designation.desig_name) || '';
                    if (desigId && desigName && !desigMap[desigId]) {
                        desigMap[desigId] = desigName;
                    }
                });

                rebuildSelectOptions('#filterDepartment', 'All departments', deptMap);
                rebuildSelectOptions('#filterDesignation', 'All designations', desigMap);
            }

            function rebuildSelectOptions(selector, placeholder, itemsMap) {
                var $select = $(selector);
                var currentVal = $select.val();

                var entries = Object.keys(itemsMap).map(function (id) {
                    return { id: id, text: itemsMap[id] };
                }).sort(function (a, b) {
                    return a.text.localeCompare(b.text);
                });

                $select.empty().append('<option value="">' + placeholder + '</option>');
                entries.forEach(function (item) {
                    $select.append(
                        $('<option>', { value: item.id, text: item.text })
                    );
                });

                // Restore selection if still valid, and use 'change.select2' to avoid re-triggering table.draw()
                if (currentVal && itemsMap[currentVal]) {
                    $select.val(currentVal);
                } else {
                    $select.val('');
                }
                $select.trigger('change.select2');
            }

            var table = $('#conductTable').DataTable({
                
                processing: false,
                ajax: {
                    url: '{{ route("pim.conduct.data") }}',
                    dataSrc: 'data',
                    // data: function (request) {
                    //     request.employee_id = $('#filterEmployee').val();
                    //     request.department_id = $('#filterDepartment').val();
                    //     request.designation_id = $('#filterDesignation').val();
                    //     request.from_date = $('#filterDateFrom').val();
                    //     request.to_date = $('#filterDateTo').val();
                    // }
                },
                columns: [
                    {
                        data: 'conduct_date',
                        orderable: false,
                        searchable: true,
                        className: 'text-center',
                        render: function (data, type, row) {
                            return type === 'display' ? escapeHtml(data) : data || '';
                        }
                    },
                    {
                        data: 'conduct_note',
                        orderable: false,
                        defaultContent: '',
                        className: 'conduct-note-cell',
                        render: function (data, type, row) {
                            if (type !== 'display') return data || '';
                            return '<div style="white-space:pre-wrap;">' + escapeHtml(data || '—') + '</div>' +
                                (row.conduct_note_bn
                                    ? '<div class="conduct-employee-meta mt-1" style="white-space:pre-wrap;">' + escapeHtml(row.conduct_note_bn) + '</div>'
                                    : '');
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function (data, type, row) {
                            var employee = employeeOf(row);
                            var name = displayName(row);
                            var code = row.emp_code || employee.emp_code || '';
                            var department = employee.department_name || (employee.department && employee.department.depart_name) || '';
                            var designation = employee.designation_name || (employee.designation && employee.designation.desig_name) || '';
                            var company = employee.company_name || row.company_name || '';
                            if (type !== 'display') return [name, code, department, designation, company].join(' ');

                            return '<div class="conduct-employee-name">' + escapeHtml(name) + '</div>' +
                                (code ? '<div class="conduct-employee-meta">' + escapeHtml([code, designation].filter(Boolean).join(' | ')) + '</div>' : '') +
                                (department
                                    ? '<div class="conduct-employee-meta">' + escapeHtml(department) + '</div>'
                                    : '') +
                                (company ? '<div class="conduct-employee-meta">' + escapeHtml(company) + '</div>' : '');
                        }
                    },
                    
                    {
                        data: null,
                        orderable: false,
                        render: function (data, type, row) {
                            var name = auditName(row, 'created_by');
                            var createdAt = row.created_at || '';

                            if (type !== 'display') return name;

                            return escapeHtml(name) +
                                '<br><small class="conduct-employee-meta">' +
                                escapeHtml(createdAt) +
                                '</small>';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function (data, type, row) {
                            // var name = auditName(row, 'updated_by');
                            // return type === 'display' ? escapeHtml(name) : name;
                            var hasUpdater = row.updated_by_name
                            var name = auditName(row, 'updated_by');
                            var updatedAt = row.updated_at || '';

                            if (type !== 'display' || !hasUpdater) {
                                return type === 'display' ? escapeHtml(name) : name;
                            }

                            return escapeHtml(name) +
                                '<br><small class="conduct-employee-meta">' +
                                escapeHtml(updatedAt) +
                                '</small>';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        // render: function () {
                        //     return '<div class="conduct-actions">' +
                        //         '<button type="button" class="btn btn-sm btn-outline-primary" title="View" aria-label="View"><i class="fa fa-eye"></i></button>' +
                        //         '<button type="button" class="btn btn-sm btn-outline-warning" title="Edit" aria-label="Edit"><i class="fa fa-edit"></i></button>' +
                        //         '<button type="button" class="btn btn-sm btn-outline-danger" title="Delete" aria-label="Delete"><i class="fa fa-trash"></i></button>' +
                        //         '</div>';
                        // }

                         render: function (data, type, row) {
                            if (type !== 'display') return '';

                            return ActionButton.group([
                                // {
                                //     type: 'view',
                                //     href: 'javascript:void(0);',
                                //     tooltip: 'View',
                                //     className: 'conduct-view-btn',
                                //     attr: 'data-id="' + row.id + '"'
                                // },
                                {
                                    type: 'edit',
                                    href: 'javascript:void(0);',
                                    tooltip: 'Edit',
                                    className: 'conduct-edit-btn',
                                    attr: 'data-id="' + row.id + '"'
                                },
                                {
                                    type: 'delete',
                                    href: 'javascript:void(0);',
                                    tooltip: 'Delete',
                                    className: 'conduct-delete-btn',
                                    attr: 'data-id="' + row.id + '"'
                                }
                            ]);
                        }
                    }
                ],
                responsive: true,
                autoWidth: false,
                order: [],
                language: {
                    emptyTable: 'No conduct records found',
                    zeroRecords: 'No conduct records match these filters',
                    search: '',
                    searchPlaceholder: 'Search anything...',
                    loadingRecords: 'Loading...',
                },
                initComplete: function () {
                    populateDepartmentAndDesignationFilters(this.api().rows().data());
                }
            });

            table.on('xhr.dt', function () {
                setTimeout(function () {
                    populateDepartmentAndDesignationFilters(table.rows().data());
                }, 0);
            });

            $('#filterEmployee, #filterDepartment, #filterDesignation, #filterDateFrom, #filterDateTo')
                .on('change input', function () { table.draw(); });

            $('#resetConductFilters').on('click', function () {
                $('#filterEmployee, #filterDepartment, #filterDesignation').val('').trigger('change.select2');
                $('#filterDateFrom, #filterDateTo').val('');
                table.draw();
            });

            // $('#conductTable').on('click', '.conduct-view-btn', function () {
            //     var id = $(this).data('id');
            //     // view logic
            // });

            $('#conductTable').on('click', '.conduct-edit-btn', function () {
                var id = $(this).data('id');
                window.location.href = "{{ route('pim.conduct.edit', ['id' => '__ID__', 'layout' => 'side-menu']) }}".replace('__ID__', id);
            });

            $('#conductTable').on('click', '.conduct-delete-btn', function () {
                var id = $(this).data('id');
                ActionButton.confirm({
                    title: 'Delete Conduct Record?',
                    message: 'Are you sure you want to delete this conduct record?',
                    type: 'danger',
                    confirmText: 'Yes, delete',
                    onConfirm: function (modal) {
                        // send delete request for `id`, then modal.hide() & table.ajax.reload()
                    }
                });
            });
        });
    </script>
@endsection
