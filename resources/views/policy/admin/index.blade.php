@extends('../layout/' . $layout)

@section('subhead')
    <title>Manage Policies</title>
    @include('policy.partials.styles')
@endsection

@section('subcontent')
<div class="pa-scope" style="padding:15px 0">

    <div class="intro-y d-flex flex-column flex-sm-row align-items-sm-center gap-2 mb-4">
        <h2 class="fs-lg fw-medium me-auto mb-0">Manage Policies &amp; Advisories</h2>
        <a href="{{ route('policy.admin.create') }}" class="pa-btn primary">
            <i class="fa-solid fa-plus"></i> New policy / advisory
        </a>
    </div>

    @include('policy.partials.flash')

    <div class="row g-3 mb-1">
        <div class="col-6 col-lg-3">
            <div class="pa-card pa-stat">
                <span class="pa-stat-value">{{ $stats['released'] }}</span>
                <span class="pa-stat-label">Released (published)</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="pa-card pa-stat">
                <span class="pa-stat-value">{{ number_format($totalEmployees) }}</span>
                <span class="pa-stat-label">Active employees</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="pa-card pa-stat">
                <span class="pa-stat-value" style="color:#15803d">{{ number_format($stats['fully_done']) }}</span>
                <span class="pa-stat-label">Accepted everything released</span>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="pa-card pa-stat">
                <span class="pa-stat-value" style="color:#c2410c">{{ number_format($stats['outstanding']) }}</span>
                <span class="pa-stat-label">Still pending ({{ $stats['compliance'] }}% overall)</span>
            </div>
        </div>
    </div>

    <div class="pa-card">
        @if ($policies->isEmpty())
            <p class="text-muted mb-0">Nothing yet. Create the first policy or advisory.</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Version</th>
                            <th>Effective</th>
                            <th>Status</th>
                            <th style="min-width:200px">Read &amp; accepted</th>
                            <th class="text-center" style="width:210px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($policies as $policy)
                            @php
                                $c       = $ackCounts->get($policy->id);
                                $done    = (int) optional($c)->total;
                                $manual  = (int) optional($c)->manual;
                                $percent = $totalEmployees ? round($done * 100 / $totalEmployees) : 0;
                                $badge   = ['Published' => 'ok', 'Draft' => 'pending', 'Archived' => 'muted'][$policy->status];
                            @endphp
                            <tr>
                                <td style="min-width:220px">
                                    <a href="{{ route('policy.admin.show', $policy) }}" class="fw-medium">{{ $policy->title }}</a>
                                    @if ($policy->attachment_path)
                                        <i class="fa-solid fa-paperclip text-muted ms-1" title="Has attachment"></i>
                                    @endif
                                </td>
                                <td><span class="pa-badge info">{{ $policy->type }}</span></td>
                                <td>{{ $policy->version }}</td>
                                <td class="text-nowrap">{{ optional($policy->effective_date)->format('d-M-Y') }}</td>
                                <td class="text-nowrap">
                                    <span class="pa-badge {{ $badge }}">{{ $policy->status }}</span>
                                    @if ($policy->published_at)
                                        <div class="text-muted" style="font-size:12px">{{ $policy->published_at->format('d-M-Y') }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if ($policy->status === 'Draft')
                                        <span class="text-muted">Not released</span>
                                    @else
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="pa-progress flex-grow-1"><span style="width:{{ $percent }}%"></span></div>
                                            <span class="text-nowrap fw-medium">{{ $done }} / {{ $totalEmployees }}</span>
                                        </div>
                                        @if ($manual)
                                            <div class="text-muted" style="font-size:12px">incl. {{ $manual }} manual</div>
                                        @endif
                                    @endif
                                </td>
                                <td class="text-center text-nowrap">
                                    {{-- Same soft circular buttons as PIM > Salary (resources/css/action-buttons.css) --}}
                                    <div class="action-group">
                                        <button type="button" class="action-btn action-btn-more js-more"
                                                data-policy="{{ $policy->id }}" data-title="{{ $policy->title }}"
                                                aria-haspopup="menu" aria-expanded="false"
                                                data-tippy-content="More" aria-label="More actions for {{ $policy->title }}">
                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                        </button>
                                        <a href="{{ route('policy.admin.edit', $policy) }}" class="action-btn action-btn-edit"
                                           data-tippy-content="Edit" aria-label="Edit"><i class="fa-regular fa-pen-to-square"></i></a>
                                        <a href="{{ route('policy.admin.form', $policy) }}" class="action-btn action-btn-statement"
                                           data-tippy-content="Blank form" aria-label="Blank form"><i class="fa-regular fa-file-pdf"></i></a>

                                        @if ($policy->status !== 'Published')
                                            <form method="POST" action="{{ route('policy.admin.status', $policy) }}" class="d-inline js-confirm-form"
                                                  data-type="success" data-title="Publish this {{ strtolower($policy->type) }}?"
                                                  data-message="Every active employee will have to read and accept <strong>{{ e($policy->title) }}</strong> before they can use the portal."
                                                  data-sub="Employees see it as soon as they open their next page." data-ok="Yes, publish">
                                                @csrf
                                                <input type="hidden" name="status" value="Published">
                                                <button type="submit" class="action-btn action-btn-success" data-tippy-content="Publish" aria-label="Publish">
                                                    <i class="fa-solid fa-paper-plane"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('policy.admin.status', $policy) }}" class="d-inline js-confirm-form"
                                                  data-type="warning" data-icon="fa-solid fa-box-archive" data-title="Archive this {{ strtolower($policy->type) }}?"
                                                  data-message="Employees who have not accepted <strong>{{ e($policy->title) }}</strong> will no longer be asked to."
                                                  data-sub="Existing acceptances are kept." data-ok="Yes, archive">
                                                @csrf
                                                <input type="hidden" name="status" value="Archived">
                                                <button type="submit" class="action-btn action-btn-warning" data-tippy-content="Archive" aria-label="Archive">
                                                    <i class="fa-solid fa-box-archive"></i>
                                                </button>
                                            </form>
                                        @endif

                                        @if ($policy->status === 'Draft')
                                            <form method="POST" action="{{ route('policy.admin.destroy', $policy) }}" class="d-inline js-confirm-form"
                                                  data-type="danger" data-title="Delete this draft?"
                                                  data-message="<strong>{{ e($policy->title) }}</strong> and its attachment will be removed permanently."
                                                  data-ok="Yes, delete">
                                                @csrf
                                                <button type="submit" class="action-btn action-btn-delete" data-tippy-content="Delete" aria-label="Delete">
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
</div>

@include('policy.partials.confirm-modal')

{{-- 3-dot menu: one floating menu shared by every row (kept outside the table so it is never clipped) --}}
<div id="paMoreMenu" class="pa-scope pa-menu" role="menu" hidden>
    <button type="button" role="menuitem" data-act="view"><i class="fa-regular fa-rectangle-list"></i> View</button>
    <button type="button" role="menuitem" data-act="preview"><i class="fa-regular fa-file-lines"></i> Preview</button>
    <button type="button" role="menuitem" data-act="pdf"><i class="fa-solid fa-print"></i> PDF / Print</button>
</div>

{{-- View: the document as employees see it --}}
<div class="modal fade pa-scope" id="paViewModal" tabindex="-1" aria-labelledby="paViewTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content pa-modal">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="paViewTitle">View</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="paViewBody" style="background:var(--pa-page)"></div>
        </div>
    </div>
</div>

{{-- PDF / Print: all employees, one company or one employee --}}
<div class="modal fade pa-scope" id="paBulkModal" tabindex="-1" aria-labelledby="paBulkTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width:580px">
        <div class="modal-content pa-modal">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-semibold" id="paBulkTitle">Download PDF forms</h5>
                    <div class="text-muted" id="paBulkPolicy" style="font-size:13px"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <label class="pa-choice" data-scope="all">
                    <input type="radio" name="paBulkScope" value="all" checked>
                    <span class="pa-choice-text">
                        <strong>All employees</strong>
                        <small>One PDF with the form of every active employee, page by page, ready to print ({{ number_format($totalEmployees) }}).</small>
                    </span>
                </label>

                <label class="pa-choice" data-scope="company">
                    <input type="radio" name="paBulkScope" value="company">
                    <span class="pa-choice-text">
                        <strong>One company</strong>
                        <small>One PDF with the forms of that company's active employees, page by page, ready to print.</small>
                        <select class="form-select mt-2" id="paBulkCompany" aria-label="Company" hidden>
                            <option value="">Select a company…</option>
                            @foreach ($companies as $c)
                                <option value="{{ $c['value'] }}" data-total="{{ $c['total'] }}">{{ $c['name'] }} ({{ $c['total'] }})</option>
                            @endforeach
                        </select>
                    </span>
                </label>

                <label class="pa-choice" data-scope="employee">
                    <input type="radio" name="paBulkScope" value="employee">
                    <span class="pa-choice-text">
                        <strong>One employee</strong>
                        <small>A single PDF form, filled with the employee's details.</small>
                        <span id="paEmpPicker" class="d-block mt-2" hidden>
                            <input type="search" class="form-control" id="paEmpSearch" autocomplete="off"
                                   placeholder="Type a name or employee ID…" aria-label="Search employee">
                            <span id="paEmpResults" class="pa-results" role="listbox" hidden></span>
                            <span id="paEmpChosen" class="pa-chosen" hidden>
                                <span id="paEmpChosenText"></span>
                                <button type="button" id="paEmpClear" aria-label="Choose a different employee">&times;</button>
                            </span>
                        </span>
                    </span>
                </label>

                <div id="paBulkProgress" class="mt-3" hidden>
                    <div class="pa-progress" style="height:10px"><span id="paBulkBar" style="width:0"></span></div>
                    <div id="paBulkStatus" class="mt-2" style="font-size:13px" aria-live="polite"></div>
                </div>
            </div>

            <div class="modal-footer gap-2">
                <button type="button" class="pa-btn" id="paBulkCancel" data-bs-dismiss="modal">Close</button>
                <button type="button" class="pa-btn primary" id="paBulkGo"><i class="fa-solid fa-download"></i> <span id="paBulkGoText">Download</span></button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
@include('policy.partials.confirm-js')
<script>
$(function () {
    if (typeof initTooltips === 'function') initTooltips('.pa-scope');

    var base  = @json(url('/policy/manage'));
    var urls  = { search: @json(route('policy.admin.employee-search')) };
    var csrf  = $('meta[name="csrf-token"]').attr('content');
    var totalEmployees = @json($totalEmployees);
    var fmt   = function (n) { return Number(n).toLocaleString('en-US'); };

    // Modals sit outside the themed page wrapper so nothing there can trap them.
    ['paViewModal', 'paBulkModal'].forEach(function (id) { document.body.appendChild(document.getElementById(id)); });
    var menu = document.getElementById('paMoreMenu');
    document.body.appendChild(menu);
    var viewModal = bootstrap.Modal.getOrCreateInstance(document.getElementById('paViewModal'));
    var bulkEl    = document.getElementById('paBulkModal');
    var bulkModal = bootstrap.Modal.getOrCreateInstance(bulkEl);

    /* ---------------- 3-dot menu ---------------- */
    var openFor = null;

    function closeMenu() {
        menu.hidden = true;
        if (openFor) { openFor.setAttribute('aria-expanded', 'false'); openFor = null; }
    }

    function placeMenu(btn) {
        var r = btn.getBoundingClientRect(), w = menu.offsetWidth, h = menu.offsetHeight;
        var left = Math.min(Math.max(8, r.right - w), window.innerWidth - w - 8);
        var top  = r.bottom + 6;
        if (top + h > window.innerHeight - 8) top = Math.max(8, r.top - h - 6);
        menu.style.left = left + 'px';
        menu.style.top  = top + 'px';
    }

    $(document).on('click', '.js-more', function (e) {
        e.stopPropagation();
        var btn = this, same = (openFor === btn);
        closeMenu();
        if (same) return;
        openFor = btn;
        btn.setAttribute('aria-expanded', 'true');
        menu.hidden = false;
        placeMenu(btn);
        menu.querySelector('button').focus();
    });

    $(document).on('click', function (e) { if (!menu.hidden && !menu.contains(e.target)) closeMenu(); });
    window.addEventListener('scroll', function () { if (!menu.hidden) closeMenu(); }, true);
    window.addEventListener('resize', closeMenu);

    menu.addEventListener('keydown', function (e) {
        var items = Array.prototype.slice.call(menu.querySelectorAll('button')), i = items.indexOf(document.activeElement);
        if (e.key === 'ArrowDown') { e.preventDefault(); items[(i + 1) % items.length].focus(); }
        if (e.key === 'ArrowUp')   { e.preventDefault(); items[(i - 1 + items.length) % items.length].focus(); }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !menu.hidden) { var b = openFor; closeMenu(); if (b) b.focus(); }
    });

    $(menu).on('click', '[data-act]', function () {
        var act = this.dataset.act, id = openFor.dataset.policy, title = openFor.dataset.title;
        closeMenu();
        if (act === 'view')    openView(id, title);
        if (act === 'preview') window.open(base + '/' + id + '/form?inline=1', '_blank', 'noopener');
        if (act === 'pdf')     openBulk(id, title);
    });

    /* ---------------- View ---------------- */
    function openView(id, title) {
        $('#paViewTitle').text(title);
        $('#paViewBody').html('<div class="text-center text-muted py-5">Loading…</div>');
        viewModal.show();
        fetch(base + '/' + id + '/view', { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(function (r) { if (!r.ok) throw new Error(); return r.text(); })
            .then(function (html) { $('#paViewBody').html(html); })
            .catch(function () { $('#paViewBody').html('<div class="alert alert-danger m-0">Could not load the document.</div>'); });
    }

    /* ---------------- PDF / Print ---------------- */
    var current = null, running = false, cancelled = false, chosen = null, searchTimer = null, searchSeq = 0;

    function scope() { return $('input[name="paBulkScope"]:checked').val(); }

    function refreshBulk() {
        var sc = scope();
        $('.pa-choice').removeClass('is-selected').filter('[data-scope="' + sc + '"]').addClass('is-selected');
        $('#paBulkCompany').prop('hidden', sc !== 'company');
        $('#paEmpPicker').prop('hidden', sc !== 'employee');

        var ok = true, label = 'Download';
        if (sc === 'all') {
            label = 'Download PDF (' + fmt(totalEmployees) + ' forms)';
        } else if (sc === 'company') {
            var opt = $('#paBulkCompany option:selected');
            ok = !!$('#paBulkCompany').val();
            label = ok ? 'Download PDF (' + fmt(opt.data('total')) + ' forms)' : 'Download PDF';
        } else {
            ok = !!chosen;
            label = 'Download PDF';
        }
        $('#paBulkGoText').text(label);
        $('#paBulkGo').prop('disabled', !ok || running);
    }

    function setStatus(text, kind) {
        $('#paBulkStatus').text(text).css('color', kind === 'error' ? '#b42318' : '');
    }

    function setProgress(done, total) {
        $('#paBulkBar').css('width', (total ? Math.round(done * 100 / total) : 0) + '%');
        setStatus('Creating PDFs… ' + fmt(done) + ' of ' + fmt(total));
    }

    function openBulk(id, title) {
        current = { id: id, title: title };
        running = false; cancelled = false; chosen = null;
        $('#paBulkPolicy').text(title);
        $('input[name="paBulkScope"][value="all"]').prop('checked', true);
        $('#paBulkCompany').val('');
        $('#paEmpSearch').val('');
        $('#paEmpResults').prop('hidden', true).empty();
        $('#paEmpChosen').prop('hidden', true);
        $('#paEmpSearch').prop('hidden', false);
        $('#paBulkProgress').prop('hidden', true);
        $('#paBulkBar').css('width', '0');
        $('#paBulkCancel').text('Close');
        refreshBulk();
        bulkModal.show();
    }

    $('input[name="paBulkScope"]').on('change', function () {
        refreshBulk();
        if (scope() === 'employee') setTimeout(function () { $('#paEmpSearch').trigger('focus'); }, 50);
    });
    $('#paBulkCompany').on('change', refreshBulk);

    // closing the dialog while PDFs are being made stops the job
    bulkEl.addEventListener('hide.bs.modal', function () { if (running) cancelled = true; });

    /* employee picker */
    function renderResults(rows) {
        var $r = $('#paEmpResults').empty();
        if (!rows.length) $r.append($('<span class="pa-result-empty"></span>').text('No active employee found.'));
        rows.forEach(function (e) {
            var $b = $('<button type="button" class="pa-result" role="option"></button>');
            $b.append($('<strong></strong>').text(e.name)).append($('<span class="text-muted"></span>').text('  ·  ' + e.code));
            $b.append($('<span class="pa-result-sub"></span>').text([e.company, e.department].filter(Boolean).join('  ·  ')));
            $b.on('click', function (ev) { ev.preventDefault(); chooseEmployee(e); });
            $r.append($b);
        });
        $r.prop('hidden', false);
    }

    function chooseEmployee(e) {
        chosen = e;
        $('#paEmpResults').prop('hidden', true).empty();
        $('#paEmpSearch').val('').prop('hidden', true);
        $('#paEmpChosenText').text(e.name + ' (' + e.code + ')');
        $('#paEmpChosen').prop('hidden', false);
        refreshBulk();
    }

    $('#paEmpClear').on('click', function (ev) {
        ev.preventDefault();
        chosen = null;
        $('#paEmpChosen').prop('hidden', true);
        $('#paEmpSearch').prop('hidden', false).trigger('focus');
        refreshBulk();
    });

    $('#paEmpSearch').on('input', function () {
        clearTimeout(searchTimer);
        var q = this.value.trim();
        if (q.length < 2) { $('#paEmpResults').prop('hidden', true).empty(); return; }
        searchTimer = setTimeout(function () {
            var seq = ++searchSeq;
            fetch(urls.search + '?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
                .then(function (r) { return r.json(); })
                .then(function (j) { if (seq === searchSeq) renderResults(j.data || []); })
                .catch(function () {});
        }, 250);
    });

    /* download */
    function post(url, data) {
        return fetch(url, {
            method: 'POST', credentials: 'same-origin', body: new URLSearchParams(data),
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (j) {
                if (!res.ok) throw new Error(j.message || ('Request failed (' + res.status + ')'));
                return j;
            });
        });
    }

    /* Fetch a file, hand it to the browser as a download, then close the modal. */
    async function saveFile(url, fallbackName) {
        var res = await fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        if (!res.ok) throw new Error('The download failed (' + res.status + '). Please try again.');
        var name = fallbackName, cd = res.headers.get('Content-Disposition') || '';
        var m = /filename\*=UTF-8''([^;]+)/i.exec(cd) || /filename="?([^";]+)"?/i.exec(cd);
        if (m) { try { name = decodeURIComponent(m[1]); } catch (e) { name = m[1]; } }
        var blob = await res.blob();
        var href = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = href; a.download = name; a.style.display = 'none';
        document.body.appendChild(a); a.click(); a.remove();
        setTimeout(function () { URL.revokeObjectURL(href); }, 60000);
    }

    function downloadDone() {
        bulkModal.hide();
        if (window.iziToast) iziToast.success({ title: 'Done', message: 'Your PDF has been downloaded.', position: 'topRight' });
    }

    async function runBulk(sc) {
        running = true; cancelled = false;
        $('#paBulkProgress').prop('hidden', false);
        $('#paBulkCancel').text('Cancel');
        refreshBulk();
        setStatus('Getting the employee list…');
        $('#paBulkBar').css('width', '0');

        try {
            var prefix = base + '/' + current.id + '/bulk/';
            var prep = await post(prefix + 'prepare', { scope: sc, company: sc === 'company' ? $('#paBulkCompany').val() : '' });
            var offset = 0;
            setProgress(0, prep.total);

            while (offset < prep.total) {
                if (cancelled) { setStatus('Cancelled.'); return; }
                var r = await post(prefix + prep.token + '/chunk', { offset: offset });
                if (r.next <= offset) throw new Error('The download stopped unexpectedly. Please try again.');
                offset = r.next;
                setProgress(offset, r.total);
                if (r.done) break;
            }

            if (cancelled) { setStatus('Cancelled.'); return; }
            $('#paBulkBar').css('width', '100%');
            setStatus('Joining the pages and downloading…');
            await saveFile(prefix + prep.token + '/pdf', 'policy-forms.pdf');
            downloadDone();
        } catch (err) {
            setStatus(err.message || 'Something went wrong. Please try again.', 'error');
        } finally {
            running = false;
            $('#paBulkCancel').text('Close');
            refreshBulk();
        }
    }

    $('#paBulkGo').on('click', function () {
        var sc = scope();
        if (running) return;
        if (sc === 'employee') {
            if (!chosen) return;
            running = true; refreshBulk();
            setStatus('Downloading…'); $('#paBulkProgress').prop('hidden', false); $('#paBulkBar').css('width', '100%');
            saveFile(base + '/' + current.id + '/form/' + chosen.id, 'policy-form.pdf')
                .then(downloadDone)
                .catch(function (err) { setStatus(err.message || 'Something went wrong. Please try again.', 'error'); })
                .finally(function () { running = false; refreshBulk(); });
            return;
        }
        if (sc === 'company' && !$('#paBulkCompany').val()) return;
        runBulk(sc);
    });
});
</script>
@endsection
