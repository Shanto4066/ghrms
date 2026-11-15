@extends('../layout/' . $layout)

@section('subhead')
    <title>Salary Reports</title>
@endsection

@section('subcontent')
    @push('css')
        <style>
            /* theme tokens: light (default) / dark (html.dark, set by layout/base.blade.php) */
            .sr {
                --sr-border: #e2e8f0;
                --sr-muted: #64748b;
                --sr-tile-bg: #f8fafc;
                --sr-tile-hover: #eef4ff;
                --sr-tile-border: #cbd5e1;
                --sr-input-bg: #fff;
                --sr-input-fg: #1e293b;
                --sr-accent: #164790;
                --sr-danger-bg: #fef2f2;
                --sr-danger-fg: #b91c1c;
                --sr-danger-border: #fecaca;
                --sr-pop-bg: #fff;
                --sr-pop-shadow: 0 10px 30px rgba(15, 23, 42, .18);
            }

            html.dark .sr {
                --sr-border: #3b4560;
                --sr-muted: #a0aec0;
                --sr-tile-bg: #28314a;
                --sr-tile-hover: #324064;
                --sr-tile-border: #4a5578;
                --sr-input-bg: #232a3b;
                --sr-input-fg: #f6f7f8;
                --sr-accent: #8fb4f5;
                --sr-danger-bg: #3b1d24;
                --sr-danger-fg: #fca5a5;
                --sr-danger-border: #7f1d1d;
                --sr-pop-bg: #2b3450;
                --sr-pop-shadow: 0 10px 30px rgba(0, 0, 0, .5);
            }

            .sr .sr-section-title {
                display: flex;
                align-items: center;
                gap: 8px;
                font-weight: 600;
                font-size: 14px;
                margin-bottom: 14px;
            }

            .sr .sr-section-title i {
                color: var(--sr-accent);
            }

            .sr .sr-params {
                display: grid;
                grid-template-columns: 1fr;
                gap: 16px;
            }

            @media (min-width: 768px) {
                .sr .sr-params {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            @media (min-width: 1280px) {
                .sr .sr-params {
                    grid-template-columns: 1fr 2fr 1fr 1fr;
                }
            }

            .sr .sr-label {
                display: block;
                font-size: 12px;
                font-weight: 600;
                color: var(--sr-muted);
                text-transform: uppercase;
                letter-spacing: .04em;
                margin-bottom: 6px;
            }

            .sr .sr-hint {
                font-size: 11px;
                color: var(--sr-muted);
                margin-top: 4px;
            }

            .sr .form-control,
            .sr .form-select {
                min-height: 44px;
                background-color: var(--sr-input-bg);
                color: var(--sr-input-fg);
                border: 1px solid var(--sr-tile-border);
                border-radius: 6px;
            }

            .sr .form-control[readonly] {
                background-color: var(--sr-input-bg);
                cursor: pointer;
            }

            /* select2 (same look as the other salary pages) */
            .sr .select2 {
                width: 100% !important;
            }

            .sr .select2-container--default .select2-selection--single {
                height: 44px;
                background-color: var(--sr-input-bg);
                border: 1px solid var(--sr-tile-border);
                border-radius: 6px;
            }

            .sr .select2-container--default .select2-selection--single .select2-selection__rendered {
                line-height: 42px;
                color: var(--sr-input-fg);
                padding-left: 12px;
            }

            .sr .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 42px;
            }

            .sr .select2-container--default .select2-selection--single .select2-selection__clear {
                height: 42px;
                line-height: 42px;
                color: var(--sr-muted);
            }

            html.dark .select2-dropdown {
                background-color: #2b3450;
                border-color: #4a5578;
                color: #f6f7f8;
            }

            html.dark .select2-container--default .select2-search--dropdown .select2-search__field {
                background-color: #232a3b;
                color: #f6f7f8;
                border-color: #4a5578;
            }

            html.dark .select2-container--default .select2-results__option--highlighted[aria-selected],
            html.dark .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
                background-color: #164790;
                color: #fff;
            }

            html.dark .select2-container--default .select2-results__option[aria-selected=true],
            html.dark .select2-container--default .select2-results__option--selected {
                background-color: #3b4560;
            }

            /* month year picker */
            .sr .sr-month {
                position: relative;
            }

            .sr .sr-month .sr-month-icon {
                position: absolute;
                right: 12px;
                top: 50%;
                transform: translateY(-50%);
                color: var(--sr-muted);
                pointer-events: none;
            }

            .sr .sr-month-pop {
                display: none;
                position: absolute;
                z-index: 30;
                top: calc(100% + 4px);
                left: 0;
                width: 260px;
                max-width: 100%;
                padding: 10px;
                background: var(--sr-pop-bg);
                border: 1px solid var(--sr-border);
                border-radius: 8px;
                box-shadow: var(--sr-pop-shadow);
            }

            .sr .sr-month-pop.open {
                display: block;
            }

            .sr .sr-month-year {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 8px;
                font-weight: 600;
            }

            .sr .sr-month-grid {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 6px;
            }

            .sr .sr-month-btn {
                min-height: 44px;
                border: 1px solid var(--sr-border);
                border-radius: 6px;
                background: transparent;
                color: var(--sr-input-fg);
                cursor: pointer;
            }

            .sr .sr-month-btn:hover {
                background: var(--sr-tile-hover);
            }

            .sr .sr-month-btn.active {
                background: var(--sr-accent);
                border-color: var(--sr-accent);
                color: #fff;
            }

            html.dark .sr .sr-month-btn.active {
                color: #0f172a;
            }

            .sr .sr-year-btn {
                width: 44px;
                height: 44px;
                border: 0;
                border-radius: 6px;
                background: transparent;
                color: var(--sr-input-fg);
                cursor: pointer;
            }

            .sr .sr-year-btn:hover {
                background: var(--sr-tile-hover);
            }

            /* button groups */
            .sr .sr-groups {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr));
                gap: 16px;
            }

            .sr .sr-group {
                border: 1px solid var(--sr-border);
                border-radius: 8px;
                padding: 14px;
            }

            .sr .sr-group-title {
                font-size: 12px;
                font-weight: 700;
                color: var(--sr-muted);
                text-transform: uppercase;
                letter-spacing: .05em;
                margin-bottom: 10px;
            }

            .sr .sr-tiles {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(88px, 1fr));
                gap: 10px;
            }

            .sr .sr-tile {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 6px;
                min-height: 84px;
                padding: 10px 6px;
                text-align: center;
                font-size: 13px;
                font-weight: 500;
                line-height: 1.2;
                color: var(--sr-input-fg);
                background: var(--sr-tile-bg);
                border: 1px solid var(--sr-tile-border);
                border-radius: 8px;
                cursor: pointer;
                transition: background .15s, border-color .15s, transform .1s;
            }

            .sr .sr-tile i {
                font-size: 22px;
                color: var(--sr-accent);
            }

            .sr .sr-tile:hover:not(.is-disabled),
            .sr .sr-tile:focus-visible:not(.is-disabled) {
                background: var(--sr-tile-hover);
                border-color: var(--sr-accent);
                outline: none;
            }

            .sr .sr-tile:active:not(.is-disabled) {
                transform: scale(.97);
            }

            .sr .sr-tile.is-disabled {
                opacity: .45;
                cursor: not-allowed;
                filter: grayscale(1);
            }

            .sr .sr-actions {
                display: flex;
                flex-wrap: wrap;
                justify-content: flex-end;
                gap: 10px;
                margin-top: 20px;
            }

            .sr .sr-actions .btn {
                min-height: 44px;
                min-width: 110px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
            }

            @media (max-width: 575px) {
                .sr .sr-actions .btn {
                    flex: 1 1 100%;
                }
            }

            .sr .sr-alert {
                display: none;
                margin-bottom: 16px;
                padding: 10px 14px;
                border-radius: 6px;
                font-size: 14px;
                background: var(--sr-danger-bg);
                color: var(--sr-danger-fg);
                border: 1px solid var(--sr-danger-border);
            }
        </style>
    @endpush

    <div class="sr">
        <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
            <h2 class="fs-lg fw-medium me-auto">Salary Reports</h2>
        </div>

        <div class="box p-5 mt-5">
            <div class="sr-section-title"><i class="fa-solid fa-sliders"></i> Parameters</div>
            <div id="sr-alert" class="sr-alert" role="alert"></div>

            <div class="sr-params">
                <div>
                    <label class="sr-label" for="sr_company_type">Company Type</label>
                    <select id="sr_company_type" class="form-select">
                        <option value="">=Select Company Type=</option>
                        <option value="BU">BU</option>
                        <option value="SBU">SBU</option>
                        <option value="BO">BO</option>
                    </select>
                </div>
                <div>
                    <label class="sr-label" for="sr_company_id">Company Name</label>
                    <select id="sr_company_id" class="form-control select2">
                        <option value="">=Select Company=</option>
                    </select>
                </div>
                <div>
                    <label class="sr-label" for="sr_month">Month Year</label>
                    <div class="sr-month" id="sr_month_wrap">
                        <input type="text" id="sr_month" class="form-control pe-5" placeholder="e.g. Nov-2026"
                            autocomplete="off" readonly>
                        <i class="fa-regular fa-calendar sr-month-icon"></i>
                        <div class="sr-month-pop" id="sr_month_pop">
                            <div class="sr-month-year">
                                <button type="button" class="sr-year-btn" id="sr_year_prev" aria-label="Previous year"><i
                                        class="fa-solid fa-chevron-left"></i></button>
                                <span id="sr_year_label"></span>
                                <button type="button" class="sr-year-btn" id="sr_year_next" aria-label="Next year"><i
                                        class="fa-solid fa-chevron-right"></i></button>
                            </div>
                            <div class="sr-month-grid" id="sr_month_grid"></div>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="sr-label" for="sr_bank">Bank Name</label>
                    <select id="sr_bank" class="form-control select2">
                        <option value="ANY" selected>ANY</option>
                        @foreach ($banks as $bank)
                            <option value="{{ $bank }}">{{ $bank }}</option>
                        @endforeach
                    </select>
                    <div class="sr-hint">Used by the Bank statement and Bank advice.</div>
                </div>
            </div>
        </div>

        <div class="box p-5 mt-5">
            <div class="sr-section-title"><i class="fa-solid fa-file-lines"></i> Reports</div>
            <div class="sr-groups">

                <div class="sr-group">
                    <div class="sr-group-title">Statements</div>
                    <div class="sr-tiles">
                        <button type="button" class="sr-tile" data-statement="all"><i
                                class="fa-solid fa-file-invoice"></i>All</button>
                        <button type="button" class="sr-tile" data-statement="Bank"><i
                                class="fa-solid fa-building-columns"></i>Bank</button>
                        <button type="button" class="sr-tile" data-statement="Cash"><i
                                class="fa-solid fa-money-bill-wave"></i>Cash</button>
                        <button type="button" class="sr-tile" data-report="deptwise"><i
                                class="fa-solid fa-sitemap"></i>Dept Wise</button>
                    </div>
                </div>

                <div class="sr-group">
                    <div class="sr-group-title">Advise</div>
                    <div class="sr-tiles">
                        <button type="button" class="sr-tile" data-advice="bank" title="Download Bank Advice (xlsx)"><i
                                class="fa-solid fa-building-columns"></i>Bank</button>
                        <button type="button" class="sr-tile" data-advice-page="cash" title="Open Cash Advice"><i
                                class="fa-solid fa-money-bill-wave"></i>Cash</button>
                        <button type="button" class="sr-tile is-disabled" aria-disabled="true" title="Coming soon"><i
                                class="fa-solid fa-money-check-dollar"></i>Cheque</button>
                    </div>
                </div>

                <div class="sr-group">
                    <div class="sr-group-title">Approval</div>
                    <div class="sr-tiles">
                        <button type="button" class="sr-tile" data-approval="fund" title="Open Fund Approval"><i
                                class="fa-solid fa-sack-dollar"></i>Fund Approval</button>
                    </div>
                </div>

                <div class="sr-group">
                    <div class="sr-group-title">Provident Fund</div>
                    <div class="sr-tiles">
                        <button type="button" class="sr-tile is-disabled" aria-disabled="true" title="Coming soon"><i
                                class="fa-solid fa-file-invoice-dollar"></i>Statement</button>
                        <button type="button" class="sr-tile is-disabled" aria-disabled="true" title="Coming soon"><i
                                class="fa-solid fa-file-excel"></i>Excel</button>
                        <button type="button" class="sr-tile is-disabled" aria-disabled="true" title="Coming soon"><i
                                class="fa-solid fa-right-left"></i>Fund Transfer</button>
                    </div>
                </div>

                <div class="sr-group">
                    <div class="sr-group-title">Excel Format</div>
                    <div class="sr-tiles">
                        <button type="button" class="sr-tile is-disabled" aria-disabled="true" title="Coming soon"><i
                                class="fa-solid fa-file-excel"></i>Excel</button>
                    </div>
                </div>

                <div class="sr-group">
                    <div class="sr-group-title">Accounts Report</div>
                    <div class="sr-tiles">
                        <button type="button" class="sr-tile is-disabled" aria-disabled="true" title="Coming soon"><i
                                class="fa-solid fa-chart-pie"></i>Summary</button>
                        <button type="button" class="sr-tile is-disabled" aria-disabled="true" title="Coming soon"><i
                                class="fa-solid fa-location-dot"></i>Location Wise Salary</button>
                    </div>
                </div>
            </div>

            <div class="sr-actions">
                <button type="button" class="btn btn-outline-secondary" id="sr_clear"><i
                        class="fa-solid fa-eraser"></i> Clear</button>
                <a href="{{ route('home') }}" class="btn btn-outline-danger" id="sr_exit"><i
                        class="fa-solid fa-power-off"></i> Exit</a>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        (function() {
            const BUs = @json($BU);
            const SBUs = @json($SBU);
            const BRANDs = @json($BRAND);
            const statementUrl = "{{ route('payroll.salary.reports.statement') }}";
            const deptWiseUrl = "{{ route('payroll.salary.reports.deptwise') }}";
            const bankAdviceUrl = "{{ route('payroll.salary.reports.bankadvice') }}";
            const cashAdviceUrl = "{{ route('payroll.salary.reports.cashadvice') }}";
            const fundApprovalUrl = "{{ route('payroll.salary.reports.fundapproval') }}";
            const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

            // ---------- company type -> company (same source lists as Salary Process) ----------
            function companyData(type) {
                const src = type === 'BU' ? BUs : type === 'SBU' ? SBUs : type === 'BO' ? BRANDs : [];
                return src.map(function(item) {
                    return {
                        id: String(item.id),
                        text: item.text
                    };
                });
            }

            function initCompany(type) {
                const $c = $('#sr_company_id');
                if ($c.hasClass('select2-hidden-accessible')) {
                    $c.select2('destroy');
                }
                $c.empty().append('<option value=""></option>');
                $c.select2({
                    placeholder: type ? '=Select ' + type + ' Company=' : '=Select Company=',
                    data: companyData(type),
                    allowClear: true
                });
                $c.val('').trigger('change');
            }

            $(document).ready(function() {
                $('#sr_company_type').select2({
                    placeholder: '=Select Company Type=',
                    minimumResultsForSearch: Infinity
                }).on('change', function() {
                    initCompany($(this).val());
                });
                initCompany('');
                $('#sr_bank').select2({
                    minimumResultsForSearch: 8
                });
                renderMonthGrid();
            });

            // ---------- month year picker (month granularity, shown as Nov-2026) ----------
            let pickerYear = new Date().getFullYear();
            let selected = null; // {y, m} m = 0..11

            function renderMonthGrid() {
                $('#sr_year_label').text(pickerYear);
                const $g = $('#sr_month_grid').empty();
                MONTHS.forEach(function(name, i) {
                    const active = selected && selected.y === pickerYear && selected.m === i;
                    $('<button type="button" class="sr-month-btn"></button>')
                        .toggleClass('active', !!active)
                        .text(name)
                        .on('click', function() {
                            selected = {
                                y: pickerYear,
                                m: i
                            };
                            $('#sr_month').val(name + '-' + pickerYear);
                            closeMonth();
                            renderMonthGrid();
                        })
                        .appendTo($g);
                });
            }

            function closeMonth() {
                $('#sr_month_pop').removeClass('open');
            }

            $('#sr_month').on('click focus', function() {
                if (selected) {
                    pickerYear = selected.y;
                }
                renderMonthGrid();
                $('#sr_month_pop').addClass('open');
            });
            $('#sr_year_prev').on('click', function() {
                pickerYear--;
                renderMonthGrid();
            });
            $('#sr_year_next').on('click', function() {
                pickerYear++;
                renderMonthGrid();
            });
            $(document).on('click', function(e) {
                if (!$(e.target).closest('#sr_month_wrap').length) {
                    closeMonth();
                }
            });
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeMonth();
                }
            });

            // ---------- alerts ----------
            function showAlert(msg) {
                $('#sr-alert').text(msg).show();
            }

            function hideAlert() {
                $('#sr-alert').hide().text('');
            }

            // ---------- required parameters (company type, company, month) ----------
            // returns {type, company, month} or null (after showing an alert)
            function collectParams() {
                hideAlert();
                const type = $('#sr_company_type').val();
                const company = $('#sr_company_id').val();
                const missing = [];
                if (!type) missing.push('Company Type');
                if (!company) missing.push('Company Name');
                if (!selected) missing.push('Month Year');
                if (missing.length) {
                    showAlert('Please select: ' + missing.join(', ') + '.');
                    return null;
                }
                return {
                    type: type,
                    company: company,
                    month: selected.y + '-' + String(selected.m + 1).padStart(2, '0')
                };
            }

            // ---------- statements: All / Bank / Cash ----------
            $('.sr-tile[data-statement]').on('click', function() {
                const p = collectParams();
                if (!p) {
                    return;
                }
                const payment = $(this).data('statement');
                const params = new URLSearchParams({
                    company_type: p.type,
                    company_id: p.company,
                    month: p.month,
                    payment_type: payment,
                    bank_name: payment === 'Bank' ? ($('#sr_bank').val() || 'ANY') : 'ANY'
                });
                window.open(statementUrl + '?' + params.toString(), '_blank');
            });

            // ---------- statements: Dept Wise (all employees; bank filter not used) ----------
            $('.sr-tile[data-report="deptwise"]').on('click', function() {
                const p = collectParams();
                if (!p) {
                    return;
                }
                const params = new URLSearchParams({
                    company_type: p.type,
                    company_id: p.company,
                    month: p.month
                });
                window.open(deptWiseUrl + '?' + params.toString(), '_blank');
            });

            // ---------- advise: Cash (printable page in a new tab; bank filter not used) ----------
            $('.sr-tile[data-advice-page="cash"]').on('click', function() {
                const p = collectParams();
                if (!p) {
                    return;
                }
                const params = new URLSearchParams({
                    company_type: p.type,
                    company_id: p.company,
                    month: p.month
                });
                window.open(cashAdviceUrl + '?' + params.toString(), '_blank');
            });

            // ---------- approval: Fund Approval (printable page in a new tab; bank filter not used) ----------
            $('.sr-tile[data-approval="fund"]').on('click', function() {
                const p = collectParams();
                if (!p) {
                    return;
                }
                const params = new URLSearchParams({
                    company_type: p.type,
                    company_id: p.company,
                    month: p.month
                });
                window.open(fundApprovalUrl + '?' + params.toString(), '_blank');
            });

            // ---------- advise: Bank (xlsx download, stays on this page) ----------
            $('.sr-tile[data-advice="bank"]').on('click', function() {
                const p = collectParams();
                if (!p) {
                    return;
                }
                const $tile = $(this);
                if ($tile.data('busy')) {
                    return;
                }
                const params = new URLSearchParams({
                    company_type: p.type,
                    company_id: p.company,
                    month: p.month,
                    bank_name: $('#sr_bank').val() || 'ANY'
                });
                $tile.data('busy', true).css('opacity', .6);

                fetch(bankAdviceUrl + '?' + params.toString(), {
                        credentials: 'same-origin'
                    })
                    .then(function(res) {
                        if (res.ok) {
                            const cd = res.headers.get('Content-Disposition') || '';
                            const m = /filename\*?=(?:UTF-8'')?"?([^";]+)"?/i.exec(cd);
                            const name = m ? decodeURIComponent(m[1]) : 'Bank_Advice.xlsx';
                            return res.blob().then(function(blob) {
                                const url = URL.createObjectURL(blob);
                                const a = document.createElement('a');
                                a.href = url;
                                a.download = name;
                                document.body.appendChild(a);
                                a.click();
                                a.remove();
                                setTimeout(function() {
                                    URL.revokeObjectURL(url);
                                }, 1000);
                            });
                        }
                        // friendly message page (404 / 422): show its text in the alert
                        return res.text().then(function(html) {
                            const doc = new DOMParser().parseFromString(html, 'text/html');
                            const msg = doc.querySelector('.card p');
                            showAlert(msg ? msg.textContent.trim() : 'Could not generate the Bank Advice.');
                        });
                    })
                    .catch(function() {
                        showAlert('Could not generate the Bank Advice. Please try again.');
                    })
                    .finally(function() {
                        $tile.data('busy', false).css('opacity', '');
                    });
            });

            // ---------- not yet implemented ----------
            $(document).on('click', '.sr-tile.is-disabled', function(e) {
                e.preventDefault();
                e.stopPropagation();
            });

            // ---------- clear ----------
            $('#sr_clear').on('click', function() {
                hideAlert();
                $('#sr_company_type').val('').trigger('change');
                selected = null;
                pickerYear = new Date().getFullYear();
                $('#sr_month').val('');
                closeMonth();
                renderMonthGrid();
                $('#sr_bank').val('ANY').trigger('change');
            });
        })();
    </script>
@endsection
