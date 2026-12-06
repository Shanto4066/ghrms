@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee Service Book Management</title>
    <style>
        .titles {
            font-weight: 500;
        }

        .rSummery {
            font-size: 1.05rem;
            font-weight: 500;
        }

        .titles_blue {
            color: cornflowerblue;
            font-size: 12px;
            font-weight: 500;
        }

        .sb-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
        }

        .sb-badge-active {
            background-color: #dcfce7;
            color: #15803d;
        }

        .sb-badge-closed {
            background-color: rgba(11, 90, 238, 0.16);
            color: #017efb;
        }

        .sb-badge-not-opened {
            background-color: rgba(255, 0, 0, 0.15);
            color: #dc2626;
        }

        .sb-count-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 600;
            background-color: #f1f5f9;
            color: #334155;
        }

        .sb-count-pill.has-books {
            background-color: rgba(11, 90, 238, 0.14);
            color: #017efb;
        }

        .sb-cap-wrap {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            margin-top: 4px;
            text-align: center;
        }

        .sb-cap-inline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        /* .sb-cap-row {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            line-height: 1.1;
            cursor: default;
        } */
        .sb-cap-row {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 7px;
            border-radius: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 11px;
            line-height: 1.2;
            cursor: default;
        }

        .sb-cap-tag {
            /* width: 18px; */
            font-weight: 700;
            color: #475569;
            /* flex-shrink: 0; */
        }

        .sb-cap-bar {
            flex: 1;
            height: 6px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }

        .sb-cap-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.2s ease;
        }

        .sb-cap-fill.is-ok {
            background-color: #16a34a;
        }

        .sb-cap-fill.is-warn {
            background-color: #d97706;
        }

        .sb-cap-fill.is-danger {
            background-color: #dc2626;
        }

        .sb-cap-pct {
            width: 30px;
            text-align: right;
            font-weight: 600;
            flex-shrink: 0;
        }

        .sb-cap-pct.is-ok {
            color: #15803d;
        }

        .sb-cap-pct.is-warn {
            color: #b45309;
        }

        .sb-cap-pct.is-danger {
            color: #dc2626;
        }
        .sb-cap-approx {
            font-size: 10px;
            font-weight: 500;
            color: #64748b;
            text-align: center;
        }

        .action-btn.is-disabled {
            opacity: 0.42;
            cursor: not-allowed;
        }

        .action-btn.is-disabled:hover,
        .action-btn.is-disabled:focus-visible {
            transform: none;
            background: var(--ab-bg);
        }

        .select2-container {
            width: 100% !important;
        }

        .form-control:focus {
            border-color: #34328F;
            box-shadow: 0 0 0 0rem rgba(40, 167, 69, 0.25);
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8 mb-3">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Employee Service Book Management</h2>
    </div>

    <div class="intro-y box mb-3 p-4">
        <div class="row g-2 align-items-center">
            <!-- <div class="col-md-3 col-sm-6">
                <select class="form-select select2" id="fEmpCode">
                    <option value="">All Employee Code</option>
                </select>
            </div> -->
            <div class="col-md-3 col-sm-6">
                <select class="form-select select2" id="fEmpName">
                    <option value="">All Employee</option>
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <select class="form-select select2" id="fDept">
                    <option value="">All Department</option>
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <select class="form-select select2" id="fDesig">
                    <option value="">All Designation</option>
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <select class="form-select select2" id="fSbStatus">
                    <option value="">All Service Book Status</option>
                    <option value="Active">Active</option>
                    <option value="Closed">Closed</option>
                    <option value="Not Opened">Not Opened</option>
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <select class="form-select select2" id="fHasSb">
                    <option value="">All Employees (With / Without Book)</option>
                    <option value="with">With Service Book</option>
                    <option value="without">Without Service Book</option>
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <select class="form-select select2" id="fEmpStatus">
                    <option value="">All Employee Status</option>
                </select>
            </div>
            <div class="col-md-3 col-sm-6 ms-md-auto d-flex align-items-center justify-content-between justify-content-md-end gap-2">
                <p class="badge bg-info rSummery mb-0" id="vCtn">Filter Summary</p>
                <button type="button" id="btnResetFilters" class="btn btn-sm btn-outline-secondary">
                    <i class="fa fa-rotate-left me-1"></i> Reset
                </button>
            </div>
            
        </div>
    </div>

    <div class="box p-5">
        <div class="table-responsive">
            <table id="EntryTable" width="100%"
                class="table table-responsive border table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Employee</th>
                        <th>Service Details</th>
                        <th class="text-center">Service Books</th>
                        <th class="text-center">Status</th>
                        <th class="all text-center" style="width: 110px;">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    {{-- Open Service Book Modal --}}
    <div class="modal fade" id="openServiceBookModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="openServiceBookModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form id="openServiceBookForm">
                    @csrf
                    <input type="hidden" id="open_emp_id" name="emp_id">
                    <div class="modal-header">
                        <h5 class="modal-title fw-medium" id="openServiceBookModalLabel">
                            <i class="fa-solid fa-book-open me-2 text-success"></i>Open Service Book
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="open_emp_display" class="form-label fw-medium">Employee</label>
                                <input type="text" id="open_emp_display" class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="open_book_no" class="form-label fw-medium">Book Number</label>
                                <input type="text" id="open_book_no" class="form-control fw-semibold" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="open_company" class="form-label fw-medium">Company</label>
                                <input type="text" id="open_company" class="form-control" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="open_department" class="form-label fw-medium">Department</label>
                                <input type="text" id="open_department" class="form-control" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="open_designation" class="form-label fw-medium">Designation</label>
                                <input type="text" id="open_designation" class="form-control" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="open_date" class="form-label fw-medium">Opening Date <span class="text-danger">*</span></label>
                                <input type="date" id="open_date" name="opened_on" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label for="open_effective_date" class="form-label fw-medium">Effective Date</label>
                                <input type="date" id="open_effective_date" name="effective_date" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label for="open_reason" class="form-label fw-medium">Opening Reason <span class="text-danger">*</span></label>
                                <select id="open_reason" name="open_reason" class="form-select" required>
                                    <option value="">Select Reason</option>
                                    <option value="New Contract Terms">New Contract Terms</option>
                                    <option value="Inter Company Transfer">Inter Company Transfer</option>
                                    <option value="Book Full/Re-issue">Book Full/Re-issue</option>
                                    <option value="Rejoining After Separation">Rejoining After Separation</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="openServiceBookSubmitBtn" class="btn btn-success btn-sm">
                            <i class="fa-solid fa-check me-1"></i> Open Service Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Close Service Book Modal --}}
    <div class="modal fade" id="closeServiceBookModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="closeServiceBookModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form id="closeServiceBookForm">
                    @csrf
                    <input type="hidden" id="close_emp_id" name="emp_id">
                    <div class="modal-header">
                        <h5 class="modal-title fw-medium" id="closeServiceBookModalLabel">
                            <i class="fa-solid fa-lock me-2 text-danger"></i>Close Service Book
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info d-flex align-items-center justify-content-between py-2 px-3 mb-3">
                            <span>
                                <i class="fa-regular fa-calendar-check me-2"></i>
                                <strong>Maximum Latest Date Used in Service Book(Approx.):</strong>
                            </span>
                            <span id="close_max_date_display" class="fw-semibold">-</span>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-5">
                                <label for="close_emp_display" class="form-label fw-medium">Employee</label>
                                <input type="text" id="close_emp_display" class="form-control" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="close_book_no" class="form-label fw-medium">Book Number</label>
                                <input type="text" id="close_book_no" class="form-control fw-semibold" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="close_opened_on" class="form-label fw-medium">Opened On</label>
                                <input type="text" id="close_opened_on" class="form-control" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="close_company" class="form-label fw-medium">Company</label>
                                <input type="text" id="close_company" class="form-control" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="close_department" class="form-label fw-medium">Department</label>
                                <input type="text" id="close_department" class="form-control" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="close_designation" class="form-label fw-medium">Designation</label>
                                <input type="text" id="close_designation" class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="close_date" class="form-label fw-medium">Closing Date <span class="text-danger">*</span></label>
                                <input type="date" id="close_date" name="closed_on" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="close_reason" class="form-label fw-medium">Closing Reason <span class="text-danger">*</span></label>
                                <select id="close_reason" name="close_reason" class="form-select" required>
                                    <option value="">Select Reason</option>
                                    <option value="Book Full/Reissue">Book Full/Reissue</option>
                                    <option value="New Contract Terms">New Contract Terms</option>
                                    <option value="Inter Company Transfer">Inter Company Transfer</option>
                                    <option value="Resignation">Resignation</option>
                                    <option value="Termination">Termination</option>
                                    <option value="Retirement">Retirement</option>
                                    <option value="Death in Service">Death in Service</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="close_remarks" class="form-label fw-medium">Closing Remark</label>
                                <textarea id="close_remarks" name="close_remarks" class="form-control" rows="3" placeholder="Enter closing remarks (optional)..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="closeServiceBookSubmitBtn" class="btn btn-danger btn-sm">
                            <i class="fa-solid fa-lock me-1"></i> Close Service Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $(document).ready(function () {
            function escapeHtml(value) {
                if (value === null || value === undefined) return '';
                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }
            function formatSbDate(dateStr) {
                if (!dateStr) return '-';
                var parts = String(dateStr).substring(0, 10).split('-');
                if (parts.length !== 3) return escapeHtml(dateStr);
                var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                var mIdx = parseInt(parts[1], 10) - 1;
                return parts[2] + ' ' + (months[mIdx] || parts[1]) + ' ' + parts[0];
            }

            function initFilterSelect2(selector, placeholderText) {
                $(selector).select2({
                    placeholder: placeholderText,
                    allowClear: true,
                    width: '100%'
                });
            }

            initFilterSelect2('#fEmpName', 'All Employee');
            initFilterSelect2('#fDept', 'All Department');
            initFilterSelect2('#fDesig', 'All Designation');
            initFilterSelect2('#fSbStatus', 'All Service Book Status');
            initFilterSelect2('#fHasSb', 'All Employees (With / Without Book)');
            initFilterSelect2('#fEmpStatus', 'All Employee Status');

            function updateSummaryCount(tableApi) {
                if (!tableApi) return;
                var info    = tableApi.page.info();
                var total   = info.recordsTotal;
                var matched = tableApi.rows({ search: 'applied' }).count();
                $('#vCtn').text('Found ' + matched + ' in ' + total);
            }

            function populateUniqueSelectFromRows(rows, field, selector, selectedValue) {
                var $select = $(selector);
                var existing = {};
                $select.find('option').each(function () {
                    existing[$(this).val()] = true;
                });

                var values = [];
                rows.forEach(function (row) {
                    var val = row ? row[field] : null;
                    if (val !== null && val !== undefined && String(val).trim() !== '') {
                        var strVal = String(val).trim();
                        if (!existing[strVal]) {
                            existing[strVal] = true;
                            values.push(strVal);
                        }
                    }
                });

                values.sort().forEach(function (strVal) {
                    $select.append(new Option(strVal, strVal, false, false));
                });

                if (selectedValue !== undefined && selectedValue !== null) {
                    $select.val(selectedValue).trigger('change.select2');
                }
            }

            // Custom row-data filter for all Select2 dropdowns
            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                if (!settings || !settings.nTable || settings.nTable.id !== 'EntryTable') {
                    return true;
                }
                var rowData = settings.aoData[dataIndex] ? settings.aoData[dataIndex]._aData : null;
                if (!rowData) {
                    return true;
                }

                var empName   = $('#fEmpName').val();
                var dept      = $('#fDept').val();
                var desig     = $('#fDesig').val();
                var sbStatus  = $('#fSbStatus').val();
                var hasSb     = $('#fHasSb').val();
                var empStatus = $('#fEmpStatus').val();

                if (empName && String(rowData.full_name || '').trim() !== empName) {
                    return false;
                }
                if (dept && String(rowData.depart_name || '').trim() !== dept) {
                    return false;
                }
                if (desig && String(rowData.desig_name || '').trim() !== desig) {
                    return false;
                }
                if (sbStatus && String(rowData.sb_status || 'Not Opened').trim() !== sbStatus) {
                    return false;
                }
                if (empStatus && String(rowData.emp_status || '').trim() !== empStatus) {
                    return false;
                }

                var totalBooks = parseInt(rowData.total_books, 10) || 0;
                if (hasSb === 'with' && totalBooks === 0) {
                    return false;
                }
                if (hasSb === 'without' && totalBooks > 0) {
                    return false;
                }

                return true;
            });

            var savedCustomFilters = null;

            var aTable = $('#EntryTable').DataTable({
                processing: false,
                serverSide: false,
                autoWidth: false,
                stateSave: true,
                responsive: true,
                ordering: false,
                destroy: true,
                pagingType: 'full_numbers',
                language: {
                    search: '',
                    searchPlaceholder: 'Anything..',
                    zeroRecords: 'No Employee found'
                },
                ajax: {
                    beforeSend: function () {
                        $('#llogo').addClass('spinner');
                    },
                    error: function () {
                        $('#llogo').removeClass('spinner');
                    },
                    complete: function () {
                        $('#llogo').removeClass('spinner');
                    },
                    type: 'GET',
                    url: "{{ route('pim.service-book.data') }}"
                },
                stateSaveParams: function (settings, data) {
                    data.customServiceBookFilters = {
                        empName: $('#fEmpName').val() || '',
                        dept: $('#fDept').val() || '',
                        desig: $('#fDesig').val() || '',
                        sbStatus: $('#fSbStatus').val() || '',
                        hasSb: $('#fHasSb').val() || '',
                        empStatus: $('#fEmpStatus').val() || '',
                        empStatusInitialized: true
                    };
                },
                stateLoadParams: function (settings, data) {
                    if (data && data.customServiceBookFilters) {
                        savedCustomFilters = data.customServiceBookFilters;
                    }
                },
                columnDefs: [
                    {
                        defaultContent: '-',
                        targets: '_all'
                    }
                ],
                columns: [
                    {
                        data: 'image_path',
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            if (type !== 'display') return '';

                            var manUrl  = "{{ asset('resources/images/appimages/man.png') }}";
                            var wmanUrl = "{{ asset('resources/images/appimages/female.svg') }}";
                            var imagePath = '';
                            if (row.image_path !== null && row.image_path !== '') {
                                imagePath = "{{ asset('') }}" + 'public/' + row.image_path;
                            }

                            var fallbackUrl = row.gender === 'Female' ? wmanUrl : manUrl;
                            var srcUrl = imagePath || fallbackUrl;

                            return '<div class="w-10 h-10 flex-none rounded-pill border border-primary border-1 image-fit position-relative">'
                                + '<img alt="userImage" class="rounded-circle" data-action="zoom" src="' + escapeHtml(srcUrl) + '" onerror="this.onerror=null;this.src=\'' + fallbackUrl + '\'">'
                                + '</div>';
                        }
                    },
                    {
                        data: null,
                        render: function (data, type, row) {
                            if (type !== 'display') {
                                return [row.full_name || '', row.emp_code || ''].join(' ').trim();
                            }
                            var fullName = row.full_name || 'Empty';
                            var empCode  = row.emp_code || 'Empty';

                            var html = '<div class="d-block">';
                            html += '<div class="titles">' + escapeHtml(fullName) + '</div>';
                            html += '<div class="titles_blue">' + escapeHtml(empCode) + '</div>';
                            html += '</div>';
                            return html;
                        }
                    },
                    {
                        data: null,
                        render: function (data, type, row) {
                            if (type !== 'display') {
                                return [row.depart_name || '', row.desig_name || '', row.company || ''].join(' ').trim();
                            }
                            var desigName  = row.desig_name || 'Empty';
                            var departName = row.depart_name || 'Empty';
                            var company    = row.company || 'Empty';

                            var html = '<div class="d-block">';
                            html += '<div class="titles">' + escapeHtml(desigName) + ' - ' + escapeHtml(departName) + '</div>';
                            html += '<div class="titles_blue">' + escapeHtml(company) + '</div>';
                            html += '</div>';
                            return html;
                        }
                    },
                    {
                        data: 'total_books',
                        render: function (data, type, row) {
                            var total     = parseInt(data, 10) || 0;
                            var hasActive = parseInt(row.has_active_book, 10) === 1;
                            var bookNo    = hasActive ? row.active_book_no : row.latest_book_no;
                            var openedOn  = hasActive ? row.active_opened_on : row.latest_opened_on;

                            if (type !== 'display') {
                                return type === 'filter'
                                    ? [total, bookNo || '', openedOn || '', row.latest_closed_on || ''].join(' ').trim()
                                    : total;
                            }

                            var cls = total > 0 ? 'sb-count-pill has-books' : 'sb-count-pill';
                            var pillHtml = '<span class="' + cls + '">' + total + '</span>';

                            if (total > 0 && bookNo) {
                                var html = '<div class="d-block">';
                                html += '<div class="titles_blue">Book ' + total + ': ' + escapeHtml(bookNo) + '</div>';
                                html += '<div class="text-muted" style="font-size:11px;">Opened: ' + formatSbDate(openedOn) + '</div>';
                                if (!hasActive && (row.latest_closed_on || row.last_closed_on)) {
                                    html += '<div class="text-muted" style="font-size:11px;">Closed: ' + formatSbDate(row.latest_closed_on || row.last_closed_on) + '</div>';
                                }
                                html += '<div class="mt-1" style="font-size:11px;">Total: ' + pillHtml + '</div>';
                                html += '</div>';
                                return html;
                            }

                            return '<div class="d-block">'
                                + '<div class="text-muted" style="font-size:11px;">No Active Book</div>'
                                + '<div class="mt-1" style="font-size:11px;">Total: ' + pillHtml + '</div>'
                                + '</div>';
                        }
                    },
                    {
                        data: 'has_active_book',
                        className: 'text-center',
                        render: function (data, type, row) {
                            var hasActive  = parseInt(data, 10) === 1;
                            var totalBooks = parseInt(row.total_books, 10) || 0;
                            var sbStatus   = row.sb_status || (hasActive ? 'Active' : (totalBooks > 0 ? 'Closed' : 'Not Opened'));

                            if (type !== 'display') {
                                return type === 'filter'
                                    ? [sbStatus, row.latest_open_reason || '', row.latest_close_reason || ''].join(' ').trim()
                                    : sbStatus;
                            }

                            if (sbStatus === 'Active') {
                                var html = '<div><span class="sb-badge sb-badge-active">Active</span></div>';
                                if (row.latest_open_reason) {
                                    html += '<div class="text-muted mt-1" style="font-size:11px;">' + escapeHtml(row.latest_open_reason) + '</div>';
                                }

                                var renderCapRow = function (label, pct, section, breakdown, source) {
                                    var safePct = Math.max(0, Math.min(100, parseInt(pct, 10) || 0));
                                    var stateCls = safePct >= 90 ? 'is-danger' : (safePct >= 70 ? 'is-warn' : 'is-ok');
                                    var tip = label + ' Bottleneck: ' + (section || 'Owner') + ' (' + safePct + '%)';
                                    if (breakdown && typeof breakdown === 'object') {
                                        tip += ' — Owner: ' + (breakdown.owner ?? 0) + '%'
                                            + ', Wages: ' + (breakdown.wages ?? 0) + '%'
                                            + ', Leave: ' + (breakdown.leave ?? 0) + '%'
                                            + ', Conduct: ' + (breakdown.conduct ?? 0) + '%';
                                    }

                                    return '<div class="sb-cap-row" data-tippy-content="' + escapeHtml(tip) + '">'
                                        + '<span class="sb-cap-tag">' + label + '</span>'
                                        + '<span class="sb-cap-pct ' + stateCls + '">' + safePct + '%</span>'
                                        + '</div>';
                                };

                                if (row.capacity_pct_a5 !== null && row.capacity_pct_a4 !== null) {
                                    html += '<div class="sb-cap-wrap">';
                                    html += '<div class="sb-cap-inline">';
                                    html += renderCapRow('A5', row.capacity_pct_a5, row.capacity_section_a5, row.capacity_breakdown_a5, row.capacity_source_a5);
                                    html += renderCapRow('A4', row.capacity_pct_a4, row.capacity_section_a4, row.capacity_breakdown_a4, row.capacity_source_a4);
                                    html += '</div>';
                                    html += '<span class="sb-cap-approx">Approximate</span>';
                                    html += '</div>';
                                }

                                return html;
                            }

                            if (sbStatus === 'Closed') {
                                // return '<span class="sb-badge sb-badge-closed">Closed</span>';
                                var html = '<div><span class="sb-badge sb-badge-closed">Closed</span></div>';
                                if (row.latest_close_reason) {
                                    html += '<div class="text-muted mt-1" style="font-size:11px;">' + escapeHtml(row.latest_close_reason) + '</div>';
                                }
                                return html;
                            }

                            return '<span class="sb-badge sb-badge-not-opened">Not Opened</span>';
                        }
                    },
                    {
                        data: null,
                        className: 'all text-center',
                        responsivePriority: 1,
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            var empId      = row.id;
                            var totalBooks = parseInt(row.total_books, 10) || 0;
                            var hasActive  = parseInt(row.has_active_book, 10) === 1;

                            var canView  = totalBooks > 0;
                            var canOpen  = !hasActive;
                            var canClose = hasActive;
                            var viewUrl  = "{{ route('pim.service-book.view', ':emp') }}".replace(':emp', empId);

                            return ActionButton.group([
                                {
                                    type: 'view',
                                    href: canView ? viewUrl : 'javascript:;',
                                    icon: 'fa-regular fa-eye',
                                    tooltip: canView ? 'View Service Book' : 'No Service Book to view',
                                    className: canView ? 'sb-action-view' : 'sb-action-view is-disabled',
                                    attr: 'data-emp-id="' + empId + '"' + (canView ? '' : ' aria-disabled="true"')
                                },
                                {
                                    type: 'approve',
                                    href: 'javascript:;',
                                    icon: 'fa-solid fa-book-open',
                                    tooltip: canOpen ? 'Open Service Book' : 'Active Service Book already exists',
                                    className: canOpen ? 'sb-action-open' : 'sb-action-open is-disabled',
                                    attr: 'data-emp-id="' + empId + '"' + (canOpen ? '' : ' aria-disabled="true"')
                                },
                                {
                                    type: 'delete',
                                    href: 'javascript:;',
                                    icon: 'fa-solid fa-lock',
                                    tooltip: canClose ? 'Close Service Book' : 'No active Service Book to close',
                                    className: canClose ? 'sb-action-close' : 'sb-action-close is-disabled',
                                    attr: 'data-emp-id="' + empId + '"' + (canClose ? '' : ' aria-disabled="true"')
                                }
                            ]);
                        }
                    }
                ],
                initComplete: function () {
                    var api  = this.api();
                    var json = api.ajax.json() || {};
                    var rows = Array.isArray(json.data) ? json.data : [];

                    var restoredEmpName   = savedCustomFilters ? (savedCustomFilters.empName || '') : '';
                    var restoredDept      = savedCustomFilters ? (savedCustomFilters.dept || '') : '';
                    var restoredDesig     = savedCustomFilters ? (savedCustomFilters.desig || '') : '';
                    var restoredSbStatus  = savedCustomFilters ? (savedCustomFilters.sbStatus || '') : '';
                    var restoredHasSb     = savedCustomFilters ? (savedCustomFilters.hasSb || '') : '';
                    var restoredEmpStatus = savedCustomFilters ? (savedCustomFilters.empStatus || '') : '';

                    populateUniqueSelectFromRows(rows, 'full_name', '#fEmpName', restoredEmpName);
                    populateUniqueSelectFromRows(rows, 'depart_name', '#fDept', restoredDept);
                    populateUniqueSelectFromRows(rows, 'desig_name', '#fDesig', restoredDesig);
                    populateUniqueSelectFromRows(rows, 'emp_status', '#fEmpStatus', '');

                    if (restoredSbStatus) {
                        $('#fSbStatus').val(restoredSbStatus).trigger('change.select2');
                    }
                    if (restoredHasSb) {
                        $('#fHasSb').val(restoredHasSb).trigger('change.select2');
                    }

                    // Default Employee Status to Active on first visit (consistent with PIM/list.blade.php)
                    if (!savedCustomFilters || !savedCustomFilters.empStatusInitialized) {
                        if ($('#fEmpStatus option[value="Active"]').length > 0) {
                            $('#fEmpStatus').val('Active').trigger('change.select2');
                        }
                    } else if (restoredEmpStatus) {
                        $('#fEmpStatus').val(restoredEmpStatus).trigger('change.select2');
                    }

                    api.draw(false);
                    updateSummaryCount(api);
                    if (typeof initTooltips === 'function') {
                        initTooltips('#EntryTable');
                    }
                },
                drawCallback: function () {
                    updateSummaryCount(this.api());
                    if (typeof initTooltips === 'function') {
                        initTooltips('#EntryTable');
                    }
                }
            });

            $('#fEmpName, #fDept, #fDesig, #fSbStatus, #fHasSb, #fEmpStatus').on('change', function () {
                aTable.draw();
            });

            $('#btnResetFilters').on('click', function () {
                $('#fEmpName, #fDept, #fDesig, #fSbStatus, #fHasSb, #fEmpStatus')
                    .val('')
                    .trigger('change.select2');

                aTable.search('');
                aTable.state.clear();
                aTable.draw();
            });

            function notifyUser(type, text) {
                if (typeof iziToast !== 'undefined') {
                    if (type === 'success') {
                        iziToast.success({ message: text, position: 'topRight' });
                    } else if (type === 'warning') {
                        iziToast.warning({ message: text, position: 'topRight' });
                    } else {
                        iziToast.error({ message: text, position: 'topRight' });
                    }
                    return;
                }
                if (typeof message === 'function') {
                    var bg = type === 'success' ? '#29912b' : (type === 'warning' ? '#d97706' : '#FF0000');
                    var title = type === 'success' ? 'Success' : (type === 'warning' ? 'Warning' : 'Error');
                    message(text, bg, 'white', 'error', title);
                    return;
                }
                alert(text);
            }

            function extractErrorMessage(xhr, fallback) {
                if (xhr && xhr.responseJSON) {
                    if (xhr.responseJSON.errors) {
                        var firstKey = Object.keys(xhr.responseJSON.errors)[0];
                        if (firstKey && xhr.responseJSON.errors[firstKey].length) {
                            return xhr.responseJSON.errors[firstKey][0];
                        }
                    }
                    if (xhr.responseJSON.messege || xhr.responseJSON.message) {
                        return xhr.responseJSON.messege || xhr.responseJSON.message;
                    }
                }
                return fallback;
            }

            // Open Service Book modal flow
            $('#EntryTable').on('click', '.sb-action-open', function (e) {
                e.preventDefault();

                var $btn  = $(this);
                var empId = $btn.data('emp-id');
                if (!empId) return;

                if ($btn.hasClass('is-disabled') || $btn.attr('aria-disabled') === 'true') {
                    notifyUser('warning', 'This employee already has an active (unclosed) Service Book. Please close it before opening a new one.');
                    return;
                }

                var previewUrl = "{{ route('pim.service-book.open-preview', ':emp') }}".replace(':emp', empId);

                $.ajax({
                    url: previewUrl,
                    type: 'GET',
                    beforeSend: function () {
                        $('#llogo').addClass('spinner');
                    },
                    complete: function () {
                        $('#llogo').removeClass('spinner');
                    },
                    success: function (res) {
                        if (!res || !res.can_open) {
                            notifyUser('warning', (res && res.message) ? res.message : 'This employee already has an active (unclosed) Service Book.');
                            return;
                        }

                        var empDisplay = res.full_name ? (res.full_name + (res.emp_code ? ' (' + res.emp_code + ')' : '')) : (res.emp_code || '-');
                        $('#open_emp_id').val(res.emp_id);
                        $('#open_emp_display').val(empDisplay);
                        $('#open_book_no').val(res.book_no || '');
                        $('#open_company').val(res.company || '-');
                        $('#open_department').val(res.depart_name || '-');
                        $('#open_designation').val(res.desig_name || '-');
                        $('#open_date').val(res.default_opened_on || '');
                        $('#open_effective_date').val(res.effective_date || '');
                        $('#open_reason').val('');

                        var modalEl = document.getElementById('openServiceBookModal');
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    },
                    error: function (xhr) {
                        var msg = (xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.messege))
                            ? (xhr.responseJSON.message || xhr.responseJSON.messege)
                            : 'Failed to load Service Book opening details.';
                        notifyUser('error', msg);
                    }
                });
            });

            $('#openServiceBookForm').on('submit', function (e) {
                e.preventDefault();

                var $submitBtn = $('#openServiceBookSubmitBtn');
                var origHtml   = $submitBtn.html();
                $submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Opening...');

                $.ajax({
                    url: "{{ route('pim.service-book.open') }}",
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function (res) {
                        var modalEl = document.getElementById('openServiceBookModal');
                        var modal   = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();

                        notifyUser('success', (res && res.messege) ? res.messege : 'Service Book opened successfully.');
                        aTable.ajax.reload(null, false);
                    },
                    error: function (xhr) {
                        notifyUser('error', extractErrorMessage(xhr, 'Failed to open Service Book.'));
                    },
                    complete: function () {
                        $submitBtn.prop('disabled', false).html(origHtml);
                    }
                });
            });

            // Close Service Book modal flow
            $('#EntryTable').on('click', '.sb-action-close', function (e) {
                e.preventDefault();

                var $btn  = $(this);
                var empId = $btn.data('emp-id');
                if (!empId) return;

                if ($btn.hasClass('is-disabled') || $btn.attr('aria-disabled') === 'true') {
                    notifyUser('warning', 'This employee has no active Service Book to close.');
                    return;
                }

                var previewUrl = "{{ route('pim.service-book.close-preview', ':emp') }}".replace(':emp', empId);

                $.ajax({
                    url: previewUrl,
                    type: 'GET',
                    beforeSend: function () {
                        $('#llogo').addClass('spinner');
                    },
                    complete: function () {
                        $('#llogo').removeClass('spinner');
                    },
                    success: function (res) {
                        if (!res || !res.can_close) {
                            notifyUser('warning', (res && res.message) ? res.message : 'This employee does not have an active Service Book to close.');
                            return;
                        }

                        var empDisplay = res.full_name ? (res.full_name + (res.emp_code ? ' (' + res.emp_code + ')' : '')) : (res.emp_code || '-');
                        $('#close_emp_id').val(res.emp_id);
                        $('#close_emp_display').val(empDisplay);
                        $('#close_book_no').val(res.book_no || '');
                        $('#close_opened_on').val(res.opened_on_formatted || res.opened_on || '-');
                        $('#close_company').val(res.company || '-');
                        $('#close_department').val(res.depart_name || '-');
                        $('#close_designation').val(res.desig_name || '-');
                        $('#close_max_date_display').text(res.max_used_date_formatted || res.max_used_date || '-');

                        // if (res.max_used_date) {
                        //     $('#close_date').attr('min', res.max_used_date);
                        // } else {
                        //     $('#close_date').removeAttr('min');
                        // }
                        $('#close_date').removeAttr('min');
                        $('#close_date').val(res.default_closed_on || '');
                        $('#close_reason').val('');
                        $('#close_remarks').val('');

                        var modalEl = document.getElementById('closeServiceBookModal');
                        bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    },
                    error: function (xhr) {
                        notifyUser('error', extractErrorMessage(xhr, 'Failed to load Service Book closing details.'));
                    }
                });
            });

            $('#closeServiceBookForm').on('submit', function (e) {
                e.preventDefault();

                var $submitBtn = $('#closeServiceBookSubmitBtn');
                var origHtml   = $submitBtn.html();
                $submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin me-1"></i> Closing...');

                $.ajax({
                    url: "{{ route('pim.service-book.close') }}",
                    type: 'POST',
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function (res) {
                        var modalEl = document.getElementById('closeServiceBookModal');
                        var modal   = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();

                        notifyUser('success', (res && res.messege) ? res.messege : 'Service Book closed successfully.');
                        aTable.ajax.reload(null, false);
                    },
                    error: function (xhr) {
                        notifyUser('error', extractErrorMessage(xhr, 'Failed to close Service Book.'));
                    },
                    complete: function () {
                        $submitBtn.prop('disabled', false).html(origHtml);
                    }
                });
            });

            // Guard disabled View button clicks; active links navigate to the Service Book timeline view
            $('#EntryTable').on('click', '.sb-action-view', function (e) {
                var $btn = $(this);
                if ($btn.hasClass('is-disabled') || $btn.attr('aria-disabled') === 'true') {
                    e.preventDefault();
                    notifyUser('warning', 'This employee does not have any Service Book to view.');
                }
            });
        });
    </script>
@endsection
