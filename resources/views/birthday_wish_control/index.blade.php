@extends('../layout/' . $layout)

@php
    use App\Http\Controllers\BirthdayWishControlController as BWC;
@endphp

@section('subhead')
    <title>Birthday Wish Control</title>
    @include('policy.partials.styles')
    <style>
        .bw-scroll { max-height: 420px; overflow: auto; }
        .bw-scroll thead th { position: sticky; top: 0; z-index: 1; }
        .pa-scope .bw-scroll thead th { background: var(--pa-page); }
        .pa-scope .select2-container { width: 100% !important; }
        .pa-scope .select2-selection { background: var(--pa-surface) !important; border-color: var(--pa-soft-border) !important; min-height: 40px; }
        .pa-scope .select2-search__field { color: var(--pa-text); }
        .pa-scope .select2-dropdown { background: var(--pa-surface); border-color: var(--pa-soft-border); color: var(--pa-text); }
        html.dark .pa-scope .select2-selection__choice { background: #334155; border-color: #475569; color: #e2e8f0; }
        html.dark .pa-scope .select2-results__option[aria-selected="true"] { background: #334155; }
        .pa-scope .form-control::placeholder { color: var(--pa-muted); }
    </style>
@endsection

@section('subcontent')
<div class="pa-scope" style="padding:15px 0">

    <div class="intro-y mb-4">
        <h2 class="fs-lg fw-medium mb-1">Birthday Wish Control</h2>
        <div class="text-muted">Employees listed here get no birthday wish email.</div>
    </div>

    @include('policy.partials.flash')

    {{-- Group rules --}}
    <div class="pa-card">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-2 mb-3">
            <div class="me-auto">
                <h3 class="fs-base fw-bold mb-0">Rules</h3>
                <div class="text-muted" style="font-size:13px">All conditions of a rule must match. Matching any one active rule stops the mail.</div>
            </div>
            @if ($can[BWC::PERM_RULE_ADD])
                <button type="button" class="pa-btn primary js-rule-add"><i class="fa-solid fa-plus"></i> Add rule</button>
            @endif
        </div>

        @if ($rules->isEmpty())
            <p class="text-muted mb-0">No rule yet. Everyone gets the birthday wish, except employees excluded below.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Companies</th>
                            <th>Gross salary</th>
                            <th style="min-width:200px">Designations</th>
                            <th class="text-center">Employees</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rules as $rule)
                            <tr>
                                <td style="min-width:180px">{{ $rule->companies ? $rule->company_list->implode(', ') : 'All' }}</td>
                                <td class="text-nowrap">{{ $rule->salary_below ? 'Below ' . number_format($rule->salary_below) . ' or blank' : 'Any' }}</td>
                                <td>{{ $rule->designation_ids ? ($rule->designation_list->implode(', ') ?: 'Deleted designation') : 'All' }}</td>
                                <td class="text-center fw-medium">{{ number_format($rule->matched) }}</td>
                                <td><span class="pa-badge {{ $rule->is_active ? 'ok' : 'muted' }}">{{ $rule->is_active ? 'Active' : 'Inactive' }}</span></td>
                                <td class="text-center text-nowrap">
                                    <div class="action-group">
                                        @if ($can[BWC::PERM_RULE_EDIT])
                                            <button type="button" class="action-btn action-btn-edit js-rule-edit" title="Edit" aria-label="Edit rule"
                                                data-url="{{ route('birthday-wish-control.rules.update', $rule->id) }}"
                                                data-companies="{{ json_encode($rule->companies ?? []) }}"
                                                data-salary="{{ $rule->salary_below }}"
                                                data-designations="{{ $rule->designation_options->toJson() }}">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </button>
                                        @endif
                                        @if ($can[BWC::PERM_RULE_STATUS])
                                            <form method="POST" action="{{ route('birthday-wish-control.rules.status', $rule->id) }}" class="d-inline js-confirm-form"
                                                data-type="{{ $rule->is_active ? 'warning' : 'primary' }}"
                                                data-title="{{ $rule->is_active ? 'Deactivate this rule?' : 'Activate this rule?' }}"
                                                data-message="{{ $rule->is_active ? 'These employees will get birthday wishes again.' : 'These employees will stop getting birthday wishes.' }}">
                                                @csrf
                                                <button type="submit" class="action-btn {{ $rule->is_active ? 'action-btn-warning' : 'action-btn-success' }}"
                                                    title="{{ $rule->is_active ? 'Deactivate' : 'Activate' }}" aria-label="{{ $rule->is_active ? 'Deactivate rule' : 'Activate rule' }}">
                                                    <i class="fa-solid {{ $rule->is_active ? 'fa-pause' : 'fa-play' }}"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if ($can[BWC::PERM_RULE_DELETE])
                                            <form method="POST" action="{{ route('birthday-wish-control.rules.destroy', $rule->id) }}" class="d-inline js-confirm-form"
                                                data-type="danger" data-title="Delete this rule?"
                                                data-message="Employees matched only by this rule will get birthday wishes again." data-ok="Yes, delete">
                                                @csrf
                                                <button type="submit" class="action-btn action-btn-delete" title="Delete" aria-label="Delete rule">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Individual employees --}}
    <div class="pa-card">
        <h3 class="fs-base fw-bold mb-3">Excluded employees</h3>

        @if ($can[BWC::PERM_EMP_ADD])
            <form method="POST" action="{{ route('birthday-wish-control.employees.store') }}" class="row g-2 mb-3">
                @csrf
                <input type="hidden" name="emp_id" id="bwEmpId">
                <div class="col-12 col-md-5">
                    <input type="search" class="form-control" id="bwEmpSearch" autocomplete="off"
                        placeholder="Type a name or employee ID…" aria-label="Search employee">
                    <div id="bwEmpResults" class="pa-results" role="listbox" hidden></div>
                </div>
                <div class="col-12 col-md-5">
                    <input type="text" class="form-control" name="reason" maxlength="255" placeholder="Reason (optional)" aria-label="Reason">
                </div>
                <div class="col-12 col-md-2 d-grid align-self-start">
                    <button type="submit" class="pa-btn primary" id="bwEmpAdd" disabled><i class="fa-solid fa-user-slash"></i> Exclude</button>
                </div>
            </form>
        @endif

        @if ($exclusions->isEmpty())
            <p class="text-muted mb-0">No employee excluded individually.</p>
        @else
            <div class="table-responsive bw-scroll">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Company</th>
                            <th>Reason</th>
                            @if ($can[BWC::PERM_EMP_REMOVE])
                                <th class="text-center">Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($exclusions as $x)
                            <tr>
                                <td class="text-nowrap">{{ $x->emp_code }}</td>
                                <td style="min-width:160px">{{ $x->full_name ?? 'Unknown employee' }}</td>
                                <td>{{ $x->desig_name }}</td>
                                <td style="min-width:160px">{{ $x->company }}</td>
                                <td style="min-width:140px">{{ $x->reason }}</td>
                                @if ($can[BWC::PERM_EMP_REMOVE])
                                    <td class="text-center">
                                        <div class="action-group">
                                            <form method="POST" action="{{ route('birthday-wish-control.employees.destroy', $x->id) }}" class="d-inline js-confirm-form"
                                                data-type="danger" data-title="Remove from exclude list?"
                                                data-message="<strong>{{ e($x->full_name) }}</strong> will no longer be excluded individually." data-ok="Yes, remove">
                                                @csrf
                                                <button type="submit" class="action-btn action-btn-delete" title="Remove" aria-label="Remove {{ $x->full_name }}">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Result of every active rule plus the individual list --}}
    <div class="pa-card">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-2 mb-3">
            <h3 class="fs-base fw-bold mb-0 me-auto">Who gets no wish ({{ number_format($excluded->count()) }} of {{ number_format($activeTotal) }} active)</h3>
            @if ($excluded->isNotEmpty())
                <input type="search" class="form-control" id="bwFilter" style="max-width:280px" placeholder="Filter this list…" aria-label="Filter list">
            @endif
        </div>

        @if ($excluded->isEmpty())
            <p class="text-muted mb-0">Nobody. Every active employee gets the birthday wish.</p>
        @else
            <div class="table-responsive bw-scroll">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Company</th>
                            <th>Why</th>
                        </tr>
                    </thead>
                    <tbody id="bwList">
                        @foreach ($excluded as $row)
                            <tr>
                                <td class="text-nowrap">{{ $row->emp_code }}</td>
                                <td style="min-width:160px">{{ $row->full_name }}</td>
                                <td>{{ $row->desig_name }}</td>
                                <td style="min-width:160px">{{ $row->company }}</td>
                                <td style="min-width:180px">{{ $row->why }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@include('policy.partials.confirm-modal')

@if ($can[BWC::PERM_RULE_ADD] || $can[BWC::PERM_RULE_EDIT])
    <div class="modal fade pa-scope" id="bwRuleModal" tabindex="-1" aria-labelledby="bwRuleTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content pa-modal" id="bwRuleForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="bwRuleTitle">Add rule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label" for="bwCompanies">Companies</label>
                        <select class="form-select" name="companies[]" id="bwCompanies" multiple>
                            @foreach ($companies as $value => $company)
                                <option value="{{ $value }}">{{ $company['name'] }} ({{ $company['total'] }})</option>
                            @endforeach
                        </select>
                        <div class="text-muted mt-1" style="font-size:12px">Leave blank for all companies.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="bwSalary">Gross salary below</label>
                        <input type="number" class="form-control" name="salary_below" id="bwSalary" min="1" step="1" placeholder="Leave blank for any salary">
                        <div class="text-muted mt-1" style="font-size:12px">Employees with a blank salary are counted as below the limit.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="bwDesignations">Designations</label>
                        <select class="form-select" name="designation_ids[]" id="bwDesignations" multiple></select>
                        <div class="text-muted mt-1" style="font-size:12px">Leave blank for all designations.</div>
                    </div>
                    <div class="pa-badge info" id="bwCount" aria-live="polite" style="white-space:normal"></div>
                </div>
                <div class="modal-footer gap-2">
                    <button type="button" class="pa-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="pa-btn primary">Save rule</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection

@section('script')
@include('policy.partials.confirm-js')
<script>
$(function () {
    var csrf = $('meta[name="csrf-token"]').attr('content');

    $('#bwFilter').on('input', function () {
        var q = this.value.toLowerCase();
        $('#bwList tr').each(function () { this.hidden = this.textContent.toLowerCase().indexOf(q) === -1; });
    });

    /* ---------------- rule modal ---------------- */
    var modalEl = document.getElementById('bwRuleModal');
    if (modalEl) {
        document.body.appendChild(modalEl);
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl, { focus: false });
        var byCompany = @json((object) $designationOptions);
        var $designations = $('#bwDesignations'), $companies = $('#bwCompanies');
        var timer, seq = 0;

        var multi = function ($el, placeholder) {
            $el.select2({ dropdownParent: $(modalEl).find('.modal-body'), placeholder: placeholder, width: '100%', closeOnSelect: false });
        };
        multi($companies, 'All companies');
        multi($designations, 'All designations');

        // Designations of the picked companies (all companies when none), one per name.
        var designationsFor = function () {
            var keys = $companies.val() || [];
            if (!keys.length) keys = Object.keys(byCompany);
            var seen = {}, list = [];
            keys.forEach(function (key) {
                (byCompany[key] || []).forEach(function (d) {
                    var name = d.name.toLowerCase();
                    if (!seen[name]) { seen[name] = true; list.push(d); }
                });
            });
            return list.sort(function (a, b) { return a.name.localeCompare(b.name); });
        };

        // Picks are matched by name and kept even if nobody in the picked companies holds them.
        var fillDesignations = function (picked) {
            var used = {};
            $designations.empty();
            designationsFor().forEach(function (d) {
                var key = d.name.toLowerCase();
                var on = picked.some(function (p) { return p.name.toLowerCase() === key; });
                used[key] = true;
                $designations.append(new Option(d.name, d.id, on, on));
            });
            picked.forEach(function (p) {
                var key = p.name.toLowerCase();
                if (!used[key]) { used[key] = true; $designations.append(new Option(p.name, p.id, true, true)); }
            });
            $designations.trigger('change');
        };

        var count = function () {
            clearTimeout(timer);
            var mine = ++seq;
            if (!($companies.val() || []).length && !$('#bwSalary').val() && !($designations.val() || []).length) {
                $('#bwCount').text('Pick a company or a designation, or give a salary limit.');
                return;
            }
            timer = setTimeout(function () {
                $.ajax({
                    url: @json(route('birthday-wish-control.rules.preview')),
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    data: $('#bwRuleForm').serializeArray().filter(function (f) { return f.name !== '_token'; })
                }).done(function (r) {
                    if (mine === seq) $('#bwCount').text(r.count + ' active employee(s) match this rule.');
                }).fail(function () {
                    if (mine === seq) $('#bwCount').text('Could not count the matching employees.');
                });
            }, 300);
        };

        var open = function (title, url, companies, salary, picked) {
            $('#bwRuleTitle').text(title);
            $('#bwRuleForm').attr('action', url);
            $companies.val(companies).trigger('change.select2');
            $('#bwSalary').val(salary);
            fillDesignations(picked);
            modal.show();
        };

        $('.js-rule-add').on('click', function () {
            open('Add rule', @json(route('birthday-wish-control.rules.store')), [], '', []);
        });
        $('.js-rule-edit').on('click', function () {
            var d = this.dataset;
            open('Edit rule', d.url, JSON.parse(d.companies || '[]'), d.salary, JSON.parse(d.designations || '[]'));
        });
        $companies.on('change', function () {
            fillDesignations($designations.find(':selected').map(function () { return { id: this.value, name: this.text }; }).get());
        });
        $designations.on('change', count);
        $('#bwSalary').on('input', count);
    }

    /* ---------------- employee search ---------------- */
    var $search = $('#bwEmpSearch'), $results = $('#bwEmpResults'), searchTimer, searchSeq = 0;

    $search.on('input', function () {
        var q = this.value.trim(), mine = ++searchSeq;
        clearTimeout(searchTimer);
        $('#bwEmpId').val('');
        $('#bwEmpAdd').prop('disabled', true);
        if (q.length < 2) { $results.prop('hidden', true).empty(); return; }
        searchTimer = setTimeout(function () {
            $.getJSON(@json(route('birthday-wish-control.employee-search')), { q: q }).done(function (r) {
                if (mine !== searchSeq) return;
                $results.empty().prop('hidden', false);
                if (!r.data.length) { $results.append($('<span class="pa-result-empty">').text('No employee found.')); return; }
                r.data.forEach(function (e) {
                    var label = e.full_name + ' (' + (e.emp_code || '-') + ')';
                    $('<button type="button" class="pa-result" role="option">')
                        .append($('<span>').text(label))
                        .append($('<span class="pa-result-sub">').text([e.desig_name, e.company].filter(Boolean).join(' · ')))
                        .on('click', function () {
                            $('#bwEmpId').val(e.id);
                            $search.val(label);
                            $results.prop('hidden', true);
                            $('#bwEmpAdd').prop('disabled', false);
                        })
                        .appendTo($results);
                });
            });
        }, 300);
    });
});
</script>
@endsection
