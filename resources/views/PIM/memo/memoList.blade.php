@extends('../layout/' . $layout)

@section('subhead')
    <title>Memo Management</title>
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
            min-width: 130px;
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
        .action-btn[disabled] {
            opacity: 0.5;
            pointer-events: none;
            cursor: not-allowed;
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
            <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Memo Management</h2>
            <div class="w-sm-auto d-flex mt-2 mt-sm-0">
                <a href="{{ route('pim.memo.create', ['layout' => 'side-menu']) }}" class="btn-hover-sm color-5 hvr-grow conduct-btn" id="addMemoBtn">
                    <i data-feather="plus" class="w-4 h-4 me-1"></i> New Memo
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        <div class="conduct-card">
            <div class="row g-3 align-items-end">
                <div class="col-lg-3 col-md-6">
                    <label class="conduct-filter-label" for="filterMemoType">Memo type</label>
                    <select class="form-select conduct-filter-control" id="filterMemoType">
                        <option value="">All types</option>
                        @foreach (($memoTypes ?? []) as $memoType)
                            <option value="{{ $memoType->id }}">{{ $memoType->type_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="conduct-filter-label" for="filterDepartment">Department</label>
                    <select class="form-select conduct-filter-control" id="filterDepartment">
                        <option value="">All departments</option>
                        @foreach (($departments ?? []) as $department)
                            <option value="{{ $department->id }}">{{ $department->depart_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-6">
                    <label class="conduct-filter-label" for="filterStatus">Status</label>
                    <select class="form-select conduct-filter-control" id="filterStatus">
                        <option value="">All statuses</option>
                        @foreach (($statuses ?? []) as $statusKey => $statusLabel)
                            <option value="{{ $statusKey }}">{{ $statusLabel }}</option>
                        @endforeach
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
                    <button type="button" class="btn btn-outline-secondary w-100" id="resetMemoFilters" title="Clear filters">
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
                            <th style="width: 170px;">Memo No.</th>
                            <th>Subject</th>
                            <th>Addressed to</th>
                            <th class="text-center" style="width: 140px;">Status</th>
                            <th class="text-center" style="max-width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="memoViewModal" tabindex="-1" aria-labelledby="memoViewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="memoViewModalLabel">Memo Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-md-6"><strong>Memo No.:</strong> <span id="viewMemoNo">—</span></div>
                        <div class="col-md-6"><strong>Date:</strong> <span id="viewMemoDate">—</span></div>
                        <div class="col-md-6"><strong>Type:</strong> <span id="viewMemoType">—</span></div>
                        <div class="col-md-6"><strong>Status:</strong> <span id="viewMemoStatus">—</span></div>
                        <div class="col-md-6"><strong>Addressed to:</strong> <span id="viewMemoTo">—</span></div>
                        <div class="col-md-6"><strong>CC:</strong> <span id="viewMemoCc">—</span></div>
                        <div class="col-md-6"><strong>Prepared by:</strong> <span id="viewMemoBy">—</span></div>
                    </div>
                    <div class="p-3 bg-light rounded border-start border-4 border-primary mb-3">
                        <strong>Subject:</strong> <span id="viewMemoSubject">—</span>
                    </div>
                    <div id="viewMemoBody" style="white-space: pre-line; line-height: 1.6;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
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

            var statusStyles = {
                draft: 'background:#eef0f6;color:#3a3f4d;',
                pending_approval: 'background:#fff3d6;color:#8a5a00;',
                issued: 'background:#e3efff;color:#1d4f9c;',
                acknowledged: 'background:#ddf4e8;color:#13734a;',
                withdrawn: 'background:#fde4e2;color:#a3271b;'
            };

            $('#filterMemoType').select2({
                placeholder: 'All types',
                allowClear: true,
                width: '100%'
            });
            $('#filterDepartment').select2({
                placeholder: 'All departments',
                allowClear: true,
                width: '100%'
            });
            $('#filterStatus').select2({
                placeholder: 'All statuses',
                allowClear: true,
                width: '100%'
            });

            $.fn.dataTable.ext.search.push(function (settings, searchData, index, rowData) {
                if (settings.nTable.id !== 'conductTable') {
                    return true;
                }

                var memoTypeId = $('#filterMemoType').val();
                var deptId = $('#filterDepartment').val();
                var status = $('#filterStatus').val();
                var fromDate = $('#filterDateFrom').val();
                var toDate = $('#filterDateTo').val();

                var rowTypeId = String(rowData.memo_type_id || '');
                var rowDeptId = String(rowData.department_id || '');
                var rowStatus = String(rowData.status || '');
                var rowDate = rowData.memo_date_iso || '';

                if (memoTypeId && rowTypeId !== String(memoTypeId)) return false;
                if (deptId && rowDeptId !== String(deptId)) return false;
                if (status && rowStatus !== String(status)) return false;
                if (fromDate && (!rowDate || rowDate < fromDate)) return false;
                if (toDate && (!rowDate || rowDate > toDate)) return false;

                return true;
            });

            var table = $('#conductTable').DataTable({
                processing: false,
                ajax: {
                    url: '{{ route("pim.memo.data") }}',
                    dataSrc: 'data'
                },
                columns: [
                    {
                        data: null,
                        orderable: false,
                        render: function (data, type, row) {
                            var memoNo = row.memo_no || 'DRAFT';
                            var memoDate = row.memo_date || '';
                            if (type !== 'display') return [memoNo, memoDate].join(' ');

                            return '<div class="conduct-employee-name">' + escapeHtml(memoNo) + '</div>' +
                                (memoDate ? '<div class="conduct-employee-meta">' + escapeHtml(memoDate) + '</div>' : '');
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        className: 'conduct-note-cell',
                        render: function (data, type, row) {
                            var subject = row.subject || '—';
                            var memoType = row.memo_type_name || '—';
                            if (type !== 'display') return [subject, memoType].join(' ');

                            return '<div class="conduct-employee-name">' + escapeHtml(subject) + '</div>' +
                                '<div class="conduct-employee-meta mt-1">' +
                                    '<span class="badge" style="background:#e7e6fb;color:#3f3d9e;font-weight:600;">' +
                                        escapeHtml(memoType) +
                                    '</span>' +
                                '</div>';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        render: function (data, type, row) {
                            var addressedTo = row.addressed_to_label || '—';
                            var preparedBy = row.prepared_by_name || '';
                            if (type !== 'display') return [addressedTo, preparedBy].join(' ');

                            return '<div class="conduct-employee-name">' + escapeHtml(addressedTo) + '</div>' +
                                (preparedBy && preparedBy !== '—'
                                    ? '<div class="conduct-employee-meta">By ' + escapeHtml(preparedBy) + '</div>'
                                    : '');
                        }
                    },
                    {
                        data: 'status',
                        orderable: false,
                        className: 'text-center',
                        render: function (data, type, row) {
                            var label = row.status_label || data || '—';
                            if (type !== 'display') return label;

                            var style = statusStyles[data] || 'background:#eef0f6;color:#3a3f4d;';
                            return '<span class="badge rounded-pill px-2 py-2" style="' + style + 'font-weight:600; font-size:0.875em;">' +
                                escapeHtml(label) +
                                '</span>';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function (data, type, row) {
                            if (type !== 'display') return '';

                            var isDraft = String(row.status || '') === 'draft';

                            return ActionButton.group([
                                {
                                    type: 'view',
                                    href: 'javascript:void(0);',
                                    tooltip: 'View',
                                    className: 'memo-view-btn',
                                    attr: 'data-id="' + row.id + '"'
                                },
                                {
                                    type: 'edit',
                                    href: 'javascript:void(0);',
                                    tooltip: isDraft ? 'Edit' : 'Editing is disabled for non-draft memos',
                                    className: 'memo-edit-btn',
                                    attr: 'data-id="' + row.id + '"' + (isDraft ? '' : ' disabled')
                                }
                            ]);
                        }
                    }
                ],
                responsive: true,
                autoWidth: false,
                order: [],
                language: {
                    emptyTable: 'No memos found',
                    zeroRecords: 'No memos match these filters',
                    search: '',
                    searchPlaceholder: 'Search anything...',
                    loadingRecords: 'Loading...',
                },
                drawCallback: function () {
                    if (typeof tippy === 'function') {
                        document.querySelectorAll('#conductTable [data-tippy-content]').forEach(function (el) {
                            if (!el._tippy) {
                                tippy(el, {
                                    theme: 'custom',
                                    animation: 'scale',
                                    arrow: true
                                });
                            }
                        });
                    }
                }
            });

            $('#filterMemoType, #filterDepartment, #filterStatus, #filterDateFrom, #filterDateTo')
                .on('change input', function () { table.draw(); });

            $('#resetMemoFilters').on('click', function () {
                $('#filterMemoType, #filterDepartment, #filterStatus').val('').trigger('change.select2');
                $('#filterDateFrom, #filterDateTo').val('');
                table.draw();
            });

            $('#conductTable').on('click', '.memo-view-btn', function () {
                var id = $(this).data('id');
                window.location.href = "{{ route('pim.memo.show', ['id' => '__ID__', 'layout' => 'side-menu']) }}".replace('__ID__', id);
            });

            // $('#conductTable').on('click', '.memo-edit-btn', function () {
            //     var id = $(this).data('id');
            //     window.location.href = "{{ route('pim.memo.edit', ['id' => '__ID__', 'layout' => 'side-menu']) }}".replace('__ID__', id);
            // });
            $('#conductTable').on('click', '.memo-edit-btn', function () {
                if ($(this).is('[disabled]')) return;
                var id = $(this).data('id');
                window.location.href = "{{ route('pim.memo.edit', ['id' => '__ID__', 'layout' => 'side-menu']) }}".replace('__ID__', id);
            });
        });
    </script>
@endsection
