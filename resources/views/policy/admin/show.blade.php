@extends('../layout/' . $layout)

@section('subhead')
    <title>{{ $policy->title }}</title>
    @include('policy.partials.styles')
    <style>
        #empTable td { vertical-align: middle; }
        .pa-filter-card {
            width: 100%; text-align: left; font: inherit; color: inherit; cursor: pointer;
            transition: border-color .15s, box-shadow .15s, transform .15s;
        }
        .pa-filter-card:hover { border-color: var(--pa-border); transform: translateY(-1px); }
        .pa-filter-card:focus-visible { outline: 2px solid #1e40af; outline-offset: 2px; }
        .pa-filter-card.is-active { border: 2px solid #1e40af; box-shadow: 0 4px 14px rgba(30,64,175,.15); }
        html.dark .pa-filter-card.is-active { border-color: #93c5fd; }
        .pa-scope .nav-tabs .nav-link { color: var(--pa-muted); font-weight: 600; }
        .pa-scope .nav-tabs .nav-link.active { color: var(--pa-text); background: var(--pa-surface); border-color: var(--pa-soft-border) var(--pa-soft-border) transparent; }
        .pa-scope .nav-tabs { border-color: var(--pa-soft-border); }
        .pa-confirm { --pc: #dc2626; --pc-soft: #fef2f2; background: var(--pa-surface); color: var(--pa-text); border: 0; border-radius: 14px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,.15); }
        .pa-confirm.is-warning { --pc: #d97706; --pc-soft: #fffbeb; }
        .pa-confirm.is-primary { --pc: #2563eb; --pc-soft: #eff6ff; }
        html.dark .pa-confirm { --pc-soft: rgba(255,255,255,.08); }
        .pa-confirm-bar { height: 5px; background: var(--pc); }
        .pa-confirm-icon { flex: 0 0 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; background: var(--pc-soft); color: var(--pc); }
        .pa-confirm-ok, .pa-confirm-ok:hover { background: var(--pc); border-color: var(--pc); color: #fff; }
        html.dark #manualModal .modal-content { background: #1e293b; color: #e2e8f0; }
        html.dark #manualModal .form-control { background: #0f172a; color: #e2e8f0; border-color: #334155; }
        html.dark #manualModal .btn-close { filter: invert(1); }
    </style>
@endsection

@section('subcontent')
@php
    $pending = max($total - $accepted, 0);
    $percent = $total ? round($accepted * 100 / $total, 1) : 0;
    $badge   = ['Published' => 'ok', 'Draft' => 'pending', 'Archived' => 'muted'][$policy->status];
@endphp
<div class="pa-scope" style="padding:15px 0">

    <div class="intro-y d-flex flex-column flex-lg-row align-items-lg-center gap-2 mb-4">
        <div class="me-auto">
            <a href="{{ route('policy.admin.index') }}" class="text-muted" style="font-size:13px">&larr; Manage Policies</a>
            <h2 class="fs-lg fw-medium mb-0 mt-1">
                {{ $policy->title }}
                <span class="pa-badge {{ $badge }} align-middle ms-1">{{ $policy->status }}</span>
            </h2>
            <div class="text-muted" style="font-size:13px">{{ $policy->type }} · {{ $policy->version_label }}</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="pa-btn sm" href="{{ route('policy.admin.edit', $policy) }}"><i class="fa-solid fa-pen"></i> Edit</a>
            <a class="pa-btn sm" href="{{ route('policy.admin.form', $policy) }}"><i class="fa-solid fa-file-pdf"></i> Blank form</a>
            @if ($policy->attachment_path)
                <a class="pa-btn sm" href="{{ route('policy.admin.attachment', $policy) }}"><i class="fa-solid fa-paperclip"></i> Attachment</a>
            @endif

            @if ($policy->status !== 'Published')
                <form method="POST" action="{{ route('policy.admin.status', $policy) }}"
                      class="js-confirm-form" data-type="primary" data-title="Publish this {{ strtolower($policy->type) }}?" data-message="Every active employee will have to read and accept it before they can use the portal." data-sub="Employees see it as soon as they open their next page." data-ok="Yes, publish">
                    @csrf
                    <input type="hidden" name="status" value="Published">
                    <button class="pa-btn sm primary"><i class="fa-solid fa-paper-plane"></i> Publish</button>
                </form>
            @else
                <form method="POST" action="{{ route('policy.admin.status', $policy) }}"
                      class="js-confirm-form" data-type="warning" data-title="Archive this {{ strtolower($policy->type) }}?" data-message="Employees who have not accepted it yet will no longer be asked to." data-sub="Existing acceptances are kept." data-ok="Yes, archive">
                    @csrf
                    <input type="hidden" name="status" value="Archived">
                    <button class="pa-btn sm"><i class="fa-solid fa-box-archive"></i> Archive</button>
                </form>
            @endif

            @if ($policy->status === 'Draft')
                <form method="POST" action="{{ route('policy.admin.destroy', $policy) }}" class="js-confirm-form" data-type="danger" data-title="Delete this draft?" data-message="The draft and its attachment will be removed permanently." data-ok="Yes, delete">
                    @csrf
                    <button class="pa-btn sm danger"><i class="fa-solid fa-trash"></i> Delete</button>
                </form>
            @elseif ($policy->status === 'Archived' && $accepted === 0)
                <form method="POST" action="{{ route('policy.admin.status', $policy) }}">
                    @csrf
                    <input type="hidden" name="status" value="Draft">
                    <button class="pa-btn sm">Back to draft</button>
                </form>
            @endif
        </div>
    </div>

    @include('policy.partials.flash')

    <div class="row g-3 mb-1">
        <div class="col-6 col-lg">
            <button type="button" class="pa-card pa-stat pa-filter-card is-active" data-filter="">
                <span class="pa-stat-value" data-count="all">{{ number_format($total) }}</span>
                <span class="pa-stat-label">Active employees</span>
            </button>
        </div>
        <div class="col-6 col-lg">
            <button type="button" class="pa-card pa-stat pa-filter-card" data-filter="Accepted">
                <span class="pa-stat-value" style="color:#15803d" data-count="Accepted">{{ number_format($accepted) }}</span>
                <span class="pa-stat-label">Read &amp; accepted (<span data-count="percent">{{ $percent }}</span>%)</span>
            </button>
        </div>
        <div class="col-6 col-lg">
            <button type="button" class="pa-card pa-stat pa-filter-card" data-filter="Self">
                <span class="pa-stat-value" style="color:#0f766e" data-count="Self">{{ number_format($accepted - $manual) }}</span>
                <span class="pa-stat-label">Accepted by employee</span>
            </button>
        </div>
        <div class="col-6 col-lg">
            <button type="button" class="pa-card pa-stat pa-filter-card" data-filter="Manual">
                <span class="pa-stat-value" style="color:#7e22ce" data-count="Manual">{{ number_format($manual) }}</span>
                <span class="pa-stat-label">Accepted manually by admin</span>
            </button>
        </div>
        <div class="col-12 col-lg">
            <button type="button" class="pa-card pa-stat pa-filter-card" data-filter="Pending">
                <span class="pa-stat-value" style="color:#c2410c" data-count="Pending">{{ number_format($pending) }}</span>
                <span class="pa-stat-label">Pending</span>
            </button>
        </div>
    </div>

    <ul class="nav nav-tabs mb-0" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabEmployees" type="button" role="tab">Employees</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabPreview" type="button" role="tab">Preview</button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="tabEmployees" role="tabpanel">
            <div class="pa-card" style="border-top-left-radius:0">
                <div class="row g-2 mb-3">
                    <div class="col-12 col-md-4">
                        <select class="form-select" id="filterStatus" aria-label="Filter by status">
                            <option value="" data-label="All employees">All employees</option>
                            <option value="Accepted" data-label="Accepted (any)">Accepted (any)</option>
                            <option value="Self" data-label="Accepted by employee">Accepted by employee</option>
                            <option value="Manual" data-label="Accepted manually">Accepted manually</option>
                            <option value="Pending" data-label="Pending">Pending</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-8 d-flex justify-content-md-end align-items-center">
                        <button type="button" class="pa-btn danger" id="revokeAllBtn" {{ $accepted ? '' : 'disabled' }}
                                title="Remove every acceptance so all employees must accept again">
                            <i class="fa-solid fa-rotate-left"></i> Revoke all acceptances
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="empTable" class="table table-bordered table-striped table-hover" width="100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Employee</th>
                                <th>Company / Department</th>
                                <th>Status</th>
                                <th>Accepted on</th>
                                <th class="text-center" style="width:130px">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tabPreview" role="tabpanel">
            <div class="pa-card" style="border-top-left-radius:0">
                <div class="pdoc">
                    @include('policy.partials.document', ['policy' => $policy, 'employee' => null, 'copyLabel' => 'STAFF COPY', 'showBlankDetails' => true])
                    <div class="pdoc-box">
                        <div class="pdoc-bar">Acknowledgment</div>
                        <div class="pdoc-ack-text" style="border-bottom:0">{{ $policy->ack_text_rendered }}</div>
                    </div>
                    <p class="text-muted mb-0" style="font-size:13px">
                        Signature blocks and the {{ strtolower($policy->office_copy_label) }} appear in the downloaded PDF form.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Confirmation (revoke, revoke all, publish, archive, delete) --}}
<div class="modal fade pa-scope" id="paConfirmModal" tabindex="-1" aria-labelledby="paConfirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:440px">
        <div class="modal-content pa-confirm is-danger">
            <div class="pa-confirm-bar"></div>
            <div class="modal-body d-flex gap-3" style="padding:24px 24px 10px">
                <div class="pa-confirm-icon"><i id="paConfirmIcon" class="fa-solid fa-triangle-exclamation"></i></div>
                <div class="flex-grow-1">
                    <h5 class="fw-bold mb-1" id="paConfirmTitle" style="font-size:16px">Are you sure?</h5>
                    <p class="mb-0" id="paConfirmMessage" style="font-size:14px;line-height:1.6"></p>
                    <p class="mb-0 mt-2 text-muted" id="paConfirmSub" style="font-size:13px"></p>
                </div>
            </div>
            <div class="modal-footer border-0 gap-2" style="padding:12px 24px 22px">
                <button type="button" class="pa-btn" id="paConfirmCancel" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="pa-btn pa-confirm-ok" id="paConfirmOk"><span>Yes, continue</span></button>
            </div>
        </div>
    </div>
</div>

{{-- Manual accept --}}
<div class="modal fade" id="manualModal" tabindex="-1" aria-labelledby="manualModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="manualModalTitle">Accept on behalf of employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Mark <strong id="manualEmpName"></strong> as accepted. The record is tagged <span class="pa-badge manual" style="background:#f3e8ff;color:#6b21a8">Manual</span> with your name.</p>
                <label class="form-label" for="manualRemarks" style="font-weight:600;font-size:13px">Remarks</label>
                <input class="form-control" id="manualRemarks" maxlength="500" placeholder="Signed paper form received">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="manualSubmit">Mark accepted</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(function () {
    var isPublished = @json($policy->status === 'Published');
    var urls = {
        data:   @json(route('policy.admin.employees', $policy)),
        form:   @json(route('policy.admin.form', [$policy, '__EMP__'])),
        accept: @json(route('policy.admin.manual-accept', [$policy, '__EMP__'])),
        revoke: @json(route('policy.admin.revoke', [$policy, '__EMP__'])),
        revokeAll: @json(route('policy.admin.revoke-all', $policy))
    };
    var url = function (key, id) { return urls[key].replace('__EMP__', id); };
    var esc = function (s) { return $('<div>').text(s == null ? '' : s).html(); };

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

    var table = $('#empTable').DataTable({
        ajax: { url: urls.data, dataSrc: 'data' },
        pageLength: 25,
        order: [],
        autoWidth: false,
        columns: [
            { data: 'emp_code', render: function (d) { return esc(d); } },
            { data: 'name', render: function (d, t, r) {
                if (t !== 'display') return (r.name || '') + ' ' + (r.designation || '');
                return '<div class="fw-medium">' + esc(r.name) + '</div><div class="text-muted" style="font-size:12px">' + esc(r.designation) + '</div>';
            } },
            { data: 'company', render: function (d, t, r) {
                if (t !== 'display') return (r.company || '') + ' ' + (r.department || '');
                return '<div>' + esc(r.company) + '</div><div class="text-muted" style="font-size:12px">' + esc(r.department) + '</div>';
            } },
            { data: 'status', render: function (d, t, r) {
                if (t !== 'display') return r.status + ' ' + (r.method || '');
                if (r.status === 'Pending') return '<span class="pa-badge pending">Pending</span>';
                var html = '<span class="pa-badge ok">Accepted</span>';
                if (r.method === 'Manual') {
                    html += ' <span class="pa-badge manual" title="' + esc((r.by ? 'By ' + r.by : '') + (r.remarks ? ' — ' + r.remarks : '')) + '">Manual</span>';
                }
                return html;
            } },
            { data: 'accepted_at', render: function (d, t, r) {
                if (t === 'sort') return r.accepted_ts;
                if (!d) return '-';
                return '<span class="text-nowrap">' + esc(d) + '</span>' + (r.by ? '<div class="text-muted" style="font-size:12px">by ' + esc(r.by) + '</div>' : '');
            } },
            { data: null, orderable: false, className: 'text-center text-nowrap', render: function (d, t, r) {
                var html = '<a class="pa-btn sm" href="' + url('form', r.id) + '" title="Download filled form" aria-label="Download filled form"><i class="fa-solid fa-file-pdf"></i></a> ';
                if (r.status === 'Pending' && isPublished) {
                    html += '<button type="button" class="pa-btn sm js-accept" data-id="' + r.id + '" data-name="' + esc(r.name) + '" title="Accept manually">Accept</button>';
                } else if (r.status === 'Accepted') {
                    html += '<button type="button" class="pa-btn sm danger js-revoke" data-id="' + r.id + '" data-name="' + esc(r.name) + '" title="Revoke: employee must accept again" aria-label="Revoke acceptance"><i class="fa-solid fa-rotate-left"></i> Revoke</button>';
                }
                return html;
            } }
        ]
    });

    var filterMap = { '': '', Pending: '^Pending', Accepted: '^Accepted', Self: '^Accepted Self', Manual: '^Accepted Manual' };

    function applyFilter(v) {
        $('#filterStatus').val(v);
        $('.pa-filter-card').removeClass('is-active').attr('aria-pressed', 'false')
            .filter('[data-filter="' + v + '"]').addClass('is-active').attr('aria-pressed', 'true');
        table.column(3).search(filterMap[v], true, false).draw();
    }

    $('#filterStatus').on('change', function () { applyFilter(this.value); });

    $('.pa-filter-card').on('click', function () {
        var v = String($(this).data('filter') || '');
        applyFilter(v);
        var list = document.getElementById('tabEmployees');
        bootstrap.Tab.getOrCreateInstance(document.querySelector('[data-bs-target="#tabEmployees"]')).show();
        list.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    // Keep the cards and the dropdown counts in step with the table data (also after manual accept / undo).
    table.on('xhr', function (e, settings, json) {
        var rows = (json && json.data) || [];
        var c = { all: rows.length, Accepted: 0, Self: 0, Manual: 0, Pending: 0 };
        rows.forEach(function (r) {
            if (r.status === 'Pending') { c.Pending++; return; }
            c.Accepted++;
            c[r.method === 'Manual' ? 'Manual' : 'Self']++;
        });
        var fmt = function (n) { return Number(n).toLocaleString('en-US'); };
        Object.keys(c).forEach(function (k) { $('[data-count="' + k + '"]').text(fmt(c[k])); });
        $('#revokeAllBtn').prop('disabled', c.Accepted === 0);
        $('[data-count="percent"]').text(c.all ? Math.round(c.Accepted * 1000 / c.all) / 10 : 0);
        $('#filterStatus option').each(function () {
            var key = this.value || 'all';
            $(this).text($(this).data('label') + ' (' + fmt(c[key]) + ')');
        });
    });

    var modal = new bootstrap.Modal(document.getElementById('manualModal'));
    var currentId = null;

    $('#empTable').on('click', '.js-accept', function () {
        currentId = $(this).data('id');
        $('#manualEmpName').text($(this).data('name'));
        $('#manualRemarks').val('');
        modal.show();
    });

    $('#manualSubmit').on('click', function () {
        var btn = $(this).prop('disabled', true);
        $.post(url('accept', currentId), { remarks: $('#manualRemarks').val() })
            .done(function (res) {
                modal.hide();
                notify('success', res.message);
                table.ajax.reload(null, false);
            })
            .fail(function (xhr) { notify('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Could not save.'); })
            .always(function () { btn.prop('disabled', false); });
    });

    /**
     * Ask in this page's own confirmation modal (#paConfirmModal), then run `action`.
     * `action(done)` must call done() when finished so the modal closes.
     */
    var confirmEl = document.getElementById('paConfirmModal');
    document.body.appendChild(confirmEl); // keep the fixed modal out of themed wrappers
    var confirmModal = bootstrap.Modal.getOrCreateInstance(confirmEl);
    var confirmAction = null;
    var themes = {
        danger:  { icon: 'fa-solid fa-triangle-exclamation', cls: 'is-danger' },
        warning: { icon: 'fa-solid fa-circle-exclamation',   cls: 'is-warning' },
        primary: { icon: 'fa-solid fa-circle-question',      cls: 'is-primary' }
    };

    function askThen(opts, action) {
        var t = themes[opts.type] || themes.danger;
        $(confirmEl).find('.pa-confirm').removeClass('is-danger is-warning is-primary').addClass(t.cls);
        $('#paConfirmIcon').attr('class', opts.icon || t.icon);
        $('#paConfirmTitle').text(opts.title || 'Are you sure?');
        $('#paConfirmMessage').html(opts.message || '');
        $('#paConfirmSub').text(opts.subMessage || '').toggle(!!opts.subMessage);
        $('#paConfirmCancel').text(opts.cancelText || 'Cancel');
        $('#paConfirmOk').prop('disabled', false).find('span').text(opts.confirmText || 'Yes, continue');
        confirmEl.dataset.busy = opts.busyText || 'Please wait...';
        confirmAction = action;
        confirmModal.show();
    }

    $('#paConfirmOk').on('click', function () {
        if (!confirmAction) return;
        var run = confirmAction;
        confirmAction = null;
        $(this).prop('disabled', true).find('span').text(confirmEl.dataset.busy);
        run(function () { confirmModal.hide(); });
    });

    $('#empTable').on('click', '.js-revoke', function () {
        var id = $(this).data('id');
        askThen({
            type: 'danger',
            icon: 'fa-solid fa-rotate-left',
            title: 'Revoke this acceptance?',
            message: '<strong>' + esc($(this).data('name')) + '</strong> will have to read and accept it again the next time they open the portal.',
            subMessage: 'A copy of the old acceptance is kept in the audit log.',
            cancelText: 'Cancel',
            confirmText: 'Yes, revoke',
            busyText: 'Revoking...'
        }, function (done) {
            $.post(url('revoke', id))
                .done(function (res) { notify('success', res.message); table.ajax.reload(null, false); })
                .fail(function (xhr) { notify('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Could not revoke.'); })
                .always(done);
        });
    });

    $('#revokeAllBtn').on('click', function () {
        var n = $('[data-count="Accepted"]').first().text();
        var btn = $(this);
        askThen({
            type: 'danger',
            icon: 'fa-solid fa-rotate-left',
            title: 'Revoke all ' + n + ' acceptances?',
            message: '<strong>Every employee</strong> will have to read and accept this {{ strtolower($policy->type) }} again before they can use the portal.',
            subMessage: 'This cannot be undone. A copy of each acceptance is kept in the audit log.',
            cancelText: 'Cancel',
            confirmText: 'Yes, revoke all',
            busyText: 'Revoking...'
        }, function (done) {
            btn.prop('disabled', true);
            $.post(urls.revokeAll)
                .done(function (res) { notify('success', res.message); table.ajax.reload(null, false); })
                .fail(function (xhr) { notify('error', (xhr.responseJSON && xhr.responseJSON.message) || 'Could not revoke.'); btn.prop('disabled', false); })
                .always(done);
        });
    });

    // Publish / Archive / Delete forms: confirm in the same modal, then submit natively.
    $('.js-confirm-form').on('submit', function (e) {
        var form = this;
        if (form.dataset.confirmed === '1') return;
        e.preventDefault();
        askThen({
            type: form.dataset.type || 'danger',
            title: form.dataset.title,
            message: form.dataset.message,
            subMessage: form.dataset.sub || false,
            cancelText: 'Cancel',
            confirmText: form.dataset.ok || 'Yes, continue',
            busyText: 'Please wait...'
        }, function () {
            form.dataset.confirmed = '1';
            form.submit();
        });
    });

    function notify(type, message) {
        if (window.iziToast) {
            iziToast[type === 'success' ? 'success' : 'error']({ message: message, position: 'topRight' });
        } else {
            alert(message);
        }
    }
});
</script>
@endsection
