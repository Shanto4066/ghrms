@extends('../layout/' . $layout)

@section('subhead')
    <title>Salary Summery Edit</title>
@endsection

@section('subcontent')
    @push('css')
        <style>
            /* theme tokens: light (default) / dark (html.dark, set by layout/base.blade.php) */
            .sse {
                --sse-border: #e2e8f0;
                --sse-muted: #64748b;
                --sse-head-bg: #f1f5f9;
                --sse-row-hover: #f8fafc;
                --sse-input-bg: #fff;
                --sse-input-fg: #1e293b;
                --sse-chip-bg: #e2e8f0;
            }

            html.dark .sse {
                --sse-border: #3b4560;
                --sse-muted: #a0aec0;
                --sse-head-bg: #28314a;
                --sse-row-hover: #2a3350;
                --sse-input-bg: #232a3b;
                --sse-input-fg: #f6f7f8;
                --sse-chip-bg: #3b4560;
            }

            .sse .sse-info {
                display: grid;
                grid-template-columns: 1fr;
                gap: 12px;
            }

            @media (min-width: 768px) {
                .sse .sse-info {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            @media (min-width: 1280px) {
                .sse .sse-info {
                    grid-template-columns: repeat(4, 1fr);
                }
            }

            .sse .sse-label {
                font-size: 12px;
                color: var(--sse-muted);
                text-transform: uppercase;
                letter-spacing: .04em;
            }

            .sse .sse-value {
                font-weight: 600;
                font-size: 16px;
                word-break: break-word;
            }

            .sse .sse-scroll {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .sse table.sse-table {
                width: 100%;
                min-width: 760px;
                border-collapse: collapse;
            }

            .sse table.sse-table th,
            .sse table.sse-table td {
                padding: 10px 12px;
                border-bottom: 1px solid var(--sse-border);
                vertical-align: middle;
                white-space: nowrap;
            }

            .sse table.sse-table thead th {
                background: var(--sse-head-bg);
                font-size: 13px;
            }

            .sse table.sse-table tbody tr:hover {
                background: var(--sse-row-hover);
            }

            .sse table.sse-table tfoot td {
                font-weight: 700;
                background: var(--sse-head-bg);
                border-top: 2px solid var(--sse-border);
            }

            .sse .num {
                text-align: right;
            }

            .sse .sse-btn {
                min-height: 44px;
                min-width: 44px;
                padding: 0 16px;
                border-radius: 6px;
                border: 1px solid transparent;
                cursor: pointer;
                font-weight: 500;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
            }

            .sse .sse-btn[disabled] {
                opacity: .5;
                cursor: not-allowed;
            }

            .sse .sse-btn-danger {
                background: #dc2626;
                color: #fff;
            }

            .sse .sse-btn-primary {
                background: #164790;
                color: #fff;
            }

            .sse .sse-btn-ghost {
                background: transparent;
                color: var(--sse-input-fg);
                border-color: var(--sse-border);
            }

            .sse .sse-row-remove {
                background: transparent;
                color: #dc2626;
                border-color: #dc2626;
                min-height: 44px;
                min-width: 44px;
            }

            .sse .sse-check {
                width: 20px;
                height: 20px;
                cursor: pointer;
            }

            .sse .sse-check-cell {
                width: 52px;
                text-align: center;
            }

            .sse select.sse-select {
                min-height: 44px;
                padding: 0 12px;
                border: 1px solid var(--sse-border);
                border-radius: 6px;
                background: var(--sse-input-bg);
                color: var(--sse-input-fg);
                width: 100%;
            }

            .sse .sse-badge {
                display: inline-block;
                padding: 4px 10px;
                border-radius: 999px;
                font-size: 13px;
                font-weight: 600;
            }

            .sse .sse-badge.Proccesed {
                background: #fef3c7;
                color: #92400e;
            }

            .sse .sse-badge.Approved {
                background: #dcfce7;
                color: #166534;
            }

            .sse .sse-badge.Rejected {
                background: #fee2e2;
                color: #991b1b;
            }

            html.dark .sse .sse-badge.Proccesed {
                background: #78350f;
                color: #fde68a;
            }

            html.dark .sse .sse-badge.Approved {
                background: #14532d;
                color: #bbf7d0;
            }

            html.dark .sse .sse-badge.Rejected {
                background: #7f1d1d;
                color: #fecaca;
            }

            .sse .sse-locked {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 10px 14px;
                border-radius: 6px;
                border: 1px solid #16a34a;
                background: rgba(22, 163, 74, .12);
                font-weight: 500;
            }

            .sse .sse-bar {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 12px;
            }

            .sse .sse-add-row {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                align-items: flex-start;
            }

            .sse .sse-add-row .sse-add-select {
                flex: 1 1 280px;
                min-width: 0;
            }

            /* select2 (multiple) */
            .sse .select2-container {
                width: 100% !important;
            }

            .sse .select2-container--default .select2-selection--multiple {
                min-height: 44px;
                border: 1px solid var(--sse-border);
                background: var(--sse-input-bg);
            }

            .sse .select2-container--default .select2-selection--multiple .select2-selection__choice {
                background: var(--sse-chip-bg);
                color: var(--sse-input-fg);
                border-color: var(--sse-border);
            }

            html.dark .select2-dropdown {
                background: #232a3b;
                color: #f6f7f8;
                border-color: #3b4560;
            }

            html.dark .select2-container--default .select2-search--dropdown .select2-search__field {
                background: #313a55;
                color: #f6f7f8;
            }

            html.dark .select2-container--default .select2-results__option[aria-selected=true],
            html.dark .select2-container--default .select2-results__option--selected {
                background: #313a55;
            }

            html.dark .select2-container--default .select2-selection--multiple .select2-search__field {
                color: #f6f7f8;
            }
        </style>
    @endpush

    <div class="sse">
        <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8 mb-3">
            <h2 class="fs-lg fw-medium me-auto">Salary Summery Edit</h2>
            <a href="{{ route('payroll.salary.summery.index') }}" class="sse-btn sse-btn-ghost mt-2 mt-sm-0">
                <i class="fa fa-arrow-left"></i> Back
            </a>
        </div>

        {{-- master info --}}
        <div class="box p-5 mb-4">
            <div class="sse-info">
                <div>
                    <div class="sse-label">Company</div>
                    <div class="sse-value" id="m_company">{{ $companyName }}</div>
                </div>
                <div>
                    <div class="sse-label">Process Type</div>
                    <div class="sse-value" id="m_type">{{ $master->process_type }} {{ $master->bonus_type }}</div>
                </div>
                <div>
                    <div class="sse-label">Process Date</div>
                    <div class="sse-value" id="m_date">{{ \Carbon\Carbon::parse($master->process_date)->format('d-M-Y') }}</div>
                </div>
                <div>
                    <div class="sse-label">Status</div>
                    <div class="sse-value"><span id="m_status" class="sse-badge {{ $master->status }}">{{ $master->status }}</span></div>
                </div>
            </div>

            <hr class="my-4" style="border-color: var(--sse-border);">

            <div id="locked_box" class="sse-locked" style="display:none;">
                <i class="fa fa-lock"></i>
                <span>This salary process is Approved and locked. Employees and status can no longer be changed.</span>
            </div>

            <div id="status_box" class="row g-2 align-items-end">
                <div class="col-12 col-md-4 col-xl-3">
                    <label for="status_select" class="sse-label mb-1">Change status</label>
                    <select id="status_select" class="sse-select">
                        <option value="Proccesed">Proccesed</option>
                        <option value="Approved">Approved</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                </div>
                <div class="col-12 col-md-auto">
                    <button type="button" class="sse-btn sse-btn-primary w-100" id="btn_status">
                        <i class="fa fa-check"></i> Update Status
                    </button>
                </div>
            </div>
        </div>

        {{-- add employees --}}
        <div class="box p-5 mb-4" id="add_box" style="display:none;">
            <div class="sse-label mb-2">Add employees to this process</div>
            <div class="sse-add-row">
                <div class="sse-add-select">
                    <select id="add_emp" multiple="multiple" data-placeholder="Select employees to add"></select>
                </div>
                <button type="button" class="sse-btn sse-btn-primary" id="btn_add">
                    <i class="fa fa-plus"></i> Add Selected
                </button>
            </div>
        </div>

        {{-- employees --}}
        <div class="box p-5">
            <div class="sse-bar">
                <div class="fw-medium">Employees in this process (<span id="emp_count">0</span>)</div>
                <button type="button" class="sse-btn sse-btn-danger" id="btn_remove_sel" style="display:none;" disabled>
                    <i class="fa fa-trash-alt"></i> Remove Selected (<span id="sel_count">0</span>)
                </button>
            </div>
            <div class="sse-scroll">
                <table class="sse-table" id="emp_table">
                    <thead>
                        <tr>
                            <th class="sse-check-cell col-check"><input type="checkbox" class="sse-check" id="chk_all"
                                    aria-label="Select all"></th>
                            <th>Emp Code</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th class="num">Salary</th>
                            <th class="num">Allowance</th>
                            <th class="num">Gross</th>
                            <th class="num">Deduction</th>
                            <th class="num">Net</th>
                            <th class="col-check text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="emp_body"></tbody>
                    <tfoot id="emp_foot"></tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        var SSE = {
            id: {{ $master->id }},
            dataUrl: "{{ route('payroll.salary.summery.edit.data', ['id' => $master->id]) }}",
            removeUrl: "{{ route('payroll.salary.summery.edit.remove', ['id' => $master->id]) }}",
            addUrl: "{{ route('payroll.salary.summery.edit.add', ['id' => $master->id]) }}",
            statusUrl: "{{ route('payroll.salary.summery.edit.status', ['id' => $master->id]) }}",
            canEdit: false,
            locked: false,
            employees: []
        };

        function sseEsc(v) {
            return $('<div>').text(v == null ? '' : v).html();
        }

        function sseNum(v) {
            return Number(v || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function sseAjaxError(res) {
            var msg = (res.responseJSON && (res.responseJSON.message || (res.responseJSON.errors && Object.values(res
                .responseJSON.errors)[0][0]))) || (res.status + ': ' + res.statusText);
            message(msg, '#FF0000', 'white', 'error', 'Error');
        }

        function sseConfirm(title, onYes) {
            iziToast.info({
                timeout: 20000,
                overlay: true,
                displayMode: 'once',
                id: 'inputs',
                zindex: 9999,
                title: title,
                message: '',
                position: 'center',
                drag: false,
                buttons: [
                    ['<button class="save">Yes</button>', function(instance, toast) {
                        instance.hide({
                            transitionOut: 'fadeOut'
                        }, toast, 'button');
                        onYes();
                    }, true],
                    ['<button>No</button>', function(instance, toast) {
                        instance.hide({
                            transitionOut: 'fadeOut'
                        }, toast, 'button');
                    }]
                ]
            });
        }

        function sseSelCount() {
            return $('.sse-row-chk:checked').length;
        }

        function sseSyncSelection() {
            var n = sseSelCount();
            $('#sel_count').text(n);
            $('#btn_remove_sel').prop('disabled', n === 0);
            var total = $('.sse-row-chk').length;
            $('#chk_all').prop('checked', total > 0 && n === total);
        }

        function sseRender(res) {
            var m = res.master;
            SSE.canEdit = m.can_edit_employees;
            SSE.locked = m.locked;
            SSE.employees = res.employees;

            $('#m_company').text(m.company_name);
            $('#m_type').text((m.process_type || '') + ' ' + (m.bonus_type || ''));
            $('#m_date').text(moment(m.process_date).format('DD-MMM-YYYY'));
            $('#m_status').attr('class', 'sse-badge ' + m.state).text(m.state);
            $('#status_select').val(m.state);

            // lock / permissions UI
            $('#locked_box').toggle(m.locked);
            $('#status_box').toggle(!m.locked);
            $('#add_box').toggle(m.can_edit_employees);
            $('#btn_remove_sel').toggle(m.can_edit_employees);
            $('.col-check').toggle(m.can_edit_employees);

            // employees table
            var html = '';
            $.each(res.employees, function(i, e) {
                html += '<tr>';
                if (m.can_edit_employees) {
                    html += '<td class="sse-check-cell"><input type="checkbox" class="sse-check sse-row-chk" value="' +
                        e.emp_id + '" aria-label="Select employee"></td>';
                }
                html += '<td>' + sseEsc(e.emp_code) + '</td>';
                html += '<td>' + sseEsc(e.emp_name) + '</td>';
                html += '<td>' + sseEsc(e.designation) + '</td>';
                html += '<td class="num">' + sseNum(e.salary) + '</td>';
                html += '<td class="num">' + sseNum(e.allowance) + '</td>';
                html += '<td class="num">' + sseNum(e.gross) + '</td>';
                html += '<td class="num">' + sseNum(e.deduction) + '</td>';
                html += '<td class="num">' + sseNum(e.net) + '</td>';
                if (m.can_edit_employees) {
                    html += '<td class="text-center"><button type="button" class="sse-btn sse-row-remove" data-emp="' +
                        e.emp_id + '" title="Remove"><i class="fa fa-trash-alt"></i></button></td>';
                }
                html += '</tr>';
            });
            var cols = m.can_edit_employees ? 10 : 8;
            if (!res.employees.length) {
                html = '<tr><td colspan="' + cols + '" class="text-center" style="color:var(--sse-muted)">No employees in this process.</td></tr>';
            }
            $('#emp_body').html(html);

            var t = res.totals;
            var foot = '<tr><td colspan="' + (m.can_edit_employees ? 4 : 3) +
                '" class="num">Grand Total</td><td class="num">' + sseNum(t.salary) +
                '</td><td class="num">' + sseNum(t.allowance) + '</td><td class="num">' + sseNum(t.gross) +
                '</td><td class="num">' + sseNum(t.deduction) + '</td><td class="num">' + sseNum(t.net) + '</td>' +
                (m.can_edit_employees ? '<td></td>' : '') + '</tr>';
            $('#emp_foot').html(foot);
            $('#emp_count').text(t.count);

            // addable employees (select2 multiple)
            var $sel = $('#add_emp');
            if ($sel.hasClass('select2-hidden-accessible')) {
                $sel.select2('destroy');
            }
            $sel.empty();
            if (m.can_edit_employees) {
                $.each(res.available, function(i, e) {
                    $sel.append($('<option>').val(e.id).text(e.emp_code + ' - ' + e.emp_name));
                });
                $sel.select2({
                    placeholder: 'Select employees to add',
                    width: '100%',
                    closeOnSelect: false
                });
            }
            $('#chk_all').prop('checked', false);
            sseSyncSelection();
        }

        function sseLoad() {
            $.ajax({
                url: SSE.dataUrl,
                type: 'GET',
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                },
                error: sseAjaxError,
                success: sseRender
            });
        }

        function ssePost(url, data, done) {
            $.ajax({
                url: url,
                type: 'POST',
                data: data,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                },
                error: function(res) {
                    sseAjaxError(res);
                    sseLoad(); // state may have changed (e.g. approved elsewhere)
                },
                success: function(res) {
                    message(res.message, '#008000', 'white', 'success', 'Success');
                    sseLoad();
                    if (done) done(res);
                }
            });
        }

        function sseRemove(ids) {
            if (!SSE.canEdit || !ids.length) return;
            sseConfirm('Remove ' + ids.length + ' employee(s) from this salary process?', function() {
                ssePost(SSE.removeUrl, {
                    emp_ids: ids
                });
            });
        }

        $(function() {
            sseLoad();

            $('#chk_all').on('change', function() {
                $('.sse-row-chk').prop('checked', this.checked);
                sseSyncSelection();
            });
            $('#emp_body').on('change', '.sse-row-chk', sseSyncSelection);
            $('#emp_body').on('click', '.sse-row-remove', function() {
                sseRemove([$(this).data('emp')]);
            });
            $('#btn_remove_sel').on('click', function() {
                sseRemove($('.sse-row-chk:checked').map(function() {
                    return this.value;
                }).get());
            });

            $('#btn_add').on('click', function() {
                var ids = $('#add_emp').val() || [];
                if (!SSE.canEdit) return;
                if (!ids.length) {
                    message('Select at least one employee to add.', '#FF0000', 'white', 'error', 'Error');
                    return;
                }
                ssePost(SSE.addUrl, {
                    emp_ids: ids
                });
            });

            $('#btn_status').on('click', function() {
                if (SSE.locked) return;
                var st = $('#status_select').val();
                var run = function() {
                    ssePost(SSE.statusUrl, {
                        status: st
                    });
                };
                if (st === 'Approved') {
                    sseConfirm('Approve this salary process? It will be locked and cannot be changed afterwards.', run);
                } else {
                    run();
                }
            });
        });
    </script>
@endsection
