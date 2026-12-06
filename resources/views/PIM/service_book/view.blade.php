@extends('../layout/' . $layout)

@section('subhead')
    <title>Service Book Timeline – {{ $employee->full_name }}</title>
    <style>
        :root {
            --brand: #33338a;
            --brand2: #3a5fc8;
            --active: #15803d;
            --activebg: #dcfce7;
            --closed: #017efb;
            --closedbg: rgba(11, 90, 238, 0.14);
            --line: #e2e8f0;
            --mute: #64748b;
            --panel: #ffffff;
            --ink: #1e293b;
        }

        .history-wrap {
            max-width: 1080px;
            margin: 0 auto;
            padding: 20px 10px 60px;
        }

        .page-header-hero {
            background: #fff;
            color: #000;
            border-radius: 14px;
            padding: 22px 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 14px rgba(30, 58, 138, 0.15);
        }

        .hero-who {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .hero-avatar {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #e4e3fb;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 20px;
            color: #667eea;
            flex-shrink: 0;
            overflow: hidden;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .hero-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-who b {
            font-size: 20px;
            display: block;
            line-height: 1.25;
        }

        .hero-acts {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .hero-btn {
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .hero-btn-back {
            background: #ececec;
            color: #000;
            border: 1px solid #d1d5db;
        }
        .hero-btn-back:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 12px;
            margin: 18px 0;
        }

        .stat-card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 14px 18px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .stat-card b {
            font-size: 22px;
            display: block;
            color: var(--ink);
        }

        .stat-card span {
            font-size: 12px;
            color: var(--mute);
        }

        /* Filter bar */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            margin: 10px 0 20px;
        }

        .filter-chip {
            background: var(--panel);
            color: var(--ink);
            border: 1px solid var(--line);
            padding: 6px 16px;
            border-radius: 99px;
            font-weight: 500;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .filter-chip.active, .filter-chip[aria-pressed="true"] {
            background: var(--brand2);
            color: #fff;
            border-color: var(--brand2);
        }

        .filter-chip.hide-open-active {
            background: #0f172a;
            color: #fff;
            border-color: #0f172a;
        }

        .filter-search {
            flex: 1;
            min-width: 200px;
            padding: 8px 14px;
            border-radius: 99px;
            border: 1px solid var(--line);
            background: var(--panel);
            color: var(--ink);
            font-size: 13px;
            outline: none;
        }
        .filter-search:focus {
            border-color: var(--brand2);
            box-shadow: 0 0 0 2px rgba(58, 95, 200, 0.15);
        }

        /* Timeline list */
        .tl-list {
            position: relative;
            margin: 0;
            padding: 0 0 0 28px;
            list-style: none;
        }

        .tl-list:before {
            content: "";
            position: absolute;
            left: 9px;
            top: 8px;
            bottom: 8px;
            width: 2px;
            background: var(--line);
        }

        .tl-item {
            position: relative;
            margin-bottom: 20px;
        }

        .tl-dot {
            position: absolute;
            left: -27px;
            top: 18px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 3px solid #f8fafc;
        }

        .tl-card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 16px 20px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
            transition: box-shadow 0.2s;
        }
        .tl-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .tl-top {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 12px;
            align-items: center;
        }

        .tl-tag {
            font-weight: 700;
            font-size: 11px;
            padding: 3px 10px;
            border-radius: 99px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .tag-active { background: var(--activebg); color: var(--active); }
        .tag-closed { background: var(--closedbg); color: var(--closed); }

        .tl-ttl {
            font-weight: 600;
            font-size: 15px;
            color: var(--ink);
        }

        .tl-vol {
            font-size: 12px;
            font-weight: 600;
            color: var(--mute);
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 6px;
        }

        .tl-top-right {
            margin-left: auto;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .tl-ts {
            color: var(--mute);
            font-size: 12px;
        }

        .sb-card-toggle {
            border: 1px solid var(--line);
            background: #f8fafc;
            color: var(--ink);
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.15s;
        }
        .sb-card-toggle:hover {
            background: #e2e8f0;
        }

        .sb-preview-btn{
            border: 1px solid var(--line);
            background: #e4eff9;
            color: var(--ink);
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.15s;
        }

        .tl-body {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid var(--line);
        }

        .tl-body.is-collapsed {
            display: none;
        }

        .tl-by {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 18px;
            align-items: center;
            margin-bottom: 12px;
            font-size: 13px;
            color: var(--mute);
        }

        .tl-by-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .tl-by-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--brand2);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            display: grid;
            place-items: center;
            text-transform: uppercase;
            font-style: normal;
        }

        .tl-by-avatar.closed-avatar {
            background: #475569;
        }

        .sb-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 10px;
        }

        .sb-detail-box {
            background: #f8fafc;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 10px 12px;
        }

        .sb-detail-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--mute);
            font-weight: 600;
            margin-bottom: 4px;
        }

        .sb-detail-value {
            font-size: 13px;
            font-weight: 600;
            color: var(--ink);
            word-break: break-word;
        }

        .sb-detail-sub {
            font-size: 12px;
            color: var(--mute);
            margin-top: 2px;
        }

        .tl-reason {
            font-size: 13px;
            color: #475569;
            background: #f8fafc;
            border-left: 3px solid #cbd5e1;
            padding: 8px 12px;
            border-radius: 4px;
            margin-top: 12px;
        }

        /* Capacity Box (Active Book Only) */
        .sb-cap-panel {
            margin-top: 12px;
            background: #f8fafc;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 12px 14px;
        }

        .sb-cap-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
        }

        .sb-cap-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--ink);
        }

        .sb-cap-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 12px;
        }

        .sb-cap-card {
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 10px 12px;
        }

        .sb-cap-row {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            line-height: 1.2;
        }

        .sb-cap-tag {
            width: 22px;
            font-weight: 700;
            color: #475569;
            flex-shrink: 0;
        }

        .sb-cap-bar {
            flex: 1;
            height: 8px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }

        .sb-cap-fill {
            height: 100%;
            border-radius: 999px;
            transition: width 0.2s ease;
        }

        .sb-cap-fill.is-ok { background-color: #16a34a; }
        .sb-cap-fill.is-warn { background-color: #d97706; }
        .sb-cap-fill.is-danger { background-color: #dc2626; }

        .sb-cap-pct {
            width: 38px;
            text-align: right;
            font-weight: 700;
            flex-shrink: 0;
        }

        .sb-cap-pct.is-ok { color: #15803d; }
        .sb-cap-pct.is-warn { color: #b45309; }
        .sb-cap-pct.is-danger { color: #dc2626; }

        .sb-cap-meta {
            margin-top: 6px;
            font-size: 11px;
            color: var(--mute);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 6px;
        }

        .empty-history {
            text-align: center;
            color: var(--mute);
            padding: 50px 20px;
            background: var(--panel);
            border-radius: 12px;
            border: 1px dashed var(--line);
        }
    </style>
@endsection

@section('subcontent')
    <div class="history-wrap">

        {{-- 1. Hero Header --}}
        <div class="page-header-hero">
            <div class="hero-who">
                <div class="hero-avatar">
                    @php
                        $empInitials = strtoupper(substr($employee->f_name ?? 'E', 0, 1) . substr($employee->l_name ?? 'M', 0, 1));
                    @endphp
                    @if (!empty($employee->image_path))
                        <img src="{{ asset('public/' . $employee->image_path) }}" alt="{{ $employee->full_name }}"
                            onerror="this.onerror=null;this.parentElement.innerHTML='{{ $empInitials }}';">
                    @else
                        {{ $empInitials }}
                    @endif
                </div>
                <div>
                    <b>{{ $employee->full_name ?: trim(($employee->f_name ?? '') . ' ' . ($employee->l_name ?? '')) }}</b>
                    <div>
                        Emp Code: <strong>{{ $employee->emp_code ?? '—' }}</strong>
                    </div>
                    <div>
                        Company: <strong>{{ $employee->sbuCompany?->sbu_name ?? $employee->buCompany?->bu_name ?? $employee->brandCompany?->brand_name ?? '—' }}</strong>
                    </div>
                    <div>
                        {{ $employee->designation?->desig_name ?? 'No designation' }}
                        @if ($employee->department)
                            | {{ $employee->department->depart_name }}
                        @endif
                    </div>
                </div>
            </div>

            <div class="hero-acts">
                <a href="{{ route('serviceBookList') }}" class="hero-btn hero-btn-back">
                    <i class="fa fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        {{-- 2. Stats Summary --}}
        <div class="stats-grid">
            <div class="stat-card">
                <b>{{ $stats['total'] }}</b>
                <span>Total Service Books</span>
            </div>
            <div class="stat-card">
                <b style="color:var(--active);">{{ $stats['active'] }}</b>
                <span>Active Books</span>
            </div>
            <div class="stat-card">
                <b style="color:var(--closed);">{{ $stats['closed'] }}</b>
                <span>Closed Books</span>
            </div>
            <!-- <div class="stat-card">
                <b style="font-size:15px;line-height:1.4;">
                    @if ($stats['latest'])
                        {{ $stats['latest']->book_no }}
                    @else
                        —
                    @endif
                </b>
                <span>
                    @if ($stats['latest'])
                        Latest ({{ $stats['latest']->status_label }}) &bull; {{ \Carbon\Carbon::parse($stats['latest']->opened_on)->format('d M Y') }}
                    @else
                        No Service Book yet
                    @endif
                </span>
            </div> -->
        </div>

        {{-- 3. Filter Bar, Hide Open & Search --}}
        <div class="filter-bar" id="sbFilterBar">
            <button type="button" class="filter-chip active" data-filter="all">All</button>
            <button type="button" class="filter-chip" data-filter="active">Active</button>
            <button type="button" class="filter-chip" data-filter="closed">Closed</button>
            <!-- <button type="button" class="filter-chip" id="btnHideOpen" aria-pressed="false">
                <i class="fa-regular fa-eye-slash"></i> Hide Open
            </button> -->
            <button type="button" class="filter-chip" id="btnToggleAllCards" data-state="expanded">
                <i class="fa-solid fa-compress"></i> Hide All Details
            </button>
            <input type="search" id="sbSearch" class="filter-search" placeholder="Search book number, reason, opened/closed by..." aria-label="Search service books">
        </div>

        {{-- 4. Service Book Timeline --}}
        <ol class="tl-list" id="sbTimelineList">
            @forelse ($books as $book)
                @php
                    $isActive     = $book->is_active;
                    $statusKey    = $isActive ? 'active' : 'closed';
                    $dotColor     = $isActive ? 'var(--active)' : 'var(--closed)';
                    $openedByName = $book->opened_by_name ?: 'System';
                    $openedInit   = strtoupper(substr($openedByName, 0, 2));
                    $closedByName = $book->closed_by_name ?: null;
                    $closedInit   = $closedByName ? strtoupper(substr($closedByName, 0, 2)) : null;

                    $openedDateFmt    = $book->opened_on ? \Carbon\Carbon::parse($book->opened_on)->format('d M Y') : '—';
                    $closedDateFmt    = $book->closed_on ? \Carbon\Carbon::parse($book->closed_on)->format('d M Y') : '—';
                    $effectiveDateFmt = $book->effective_date ? \Carbon\Carbon::parse($book->effective_date)->format('d M Y') : '—';

                    $searchText = strtolower(trim(implode(' ', [
                        $book->book_no ?? '',
                        $book->status_label ?? '',
                        $openedByName,
                        $closedByName ?? '',
                        $book->open_reason ?? '',
                        $book->close_reason ?? '',
                        $book->close_remarks ?? '',
                        $openedDateFmt,
                        $closedDateFmt,
                        $effectiveDateFmt,
                    ])));
                @endphp
                <li class="tl-item" data-status="{{ $statusKey }}" data-search="{{ $searchText }}">
                    <span class="tl-dot" style="background: {{ $dotColor }};"></span>
                    <div class="tl-card">
                        <div class="tl-top">
                            <span class="tl-tag tag-{{ $statusKey }}">{{ $book->status_label }}</span>
                            <span class="tl-ttl">{{ $book->book_no }}</span>
                            <!-- <span class="tl-vol">Vol. {{ $book->seq }}</span> -->

                            <div class="tl-top-right">
                                <!-- <span class="tl-ts">
                                    <i class="fa-regular fa-calendar me-1"></i>Opened {{ $openedDateFmt }}
                                </span> -->
                                <button type="button"
                                    class="sb-preview-btn"
                                    data-book-id="{{ $book->id }}"
                                    data-book-no="{{ $book->book_no }}">
                                <i class="fa-solid fa-print"></i> print
                            </button>
                                <button type="button" class="sb-card-toggle" aria-expanded="true">
                                    <i class="fa-solid fa-chevron-up"></i>
                                    <span class="sb-card-toggle-label">Hide</span>
                                </button>
                            </div>
                        </div>

                        <div class="tl-body">
                            <div class="tl-by">
                                <span class="tl-by-item">
                                    <i class="tl-by-avatar">{{ $openedInit }}</i>
                                    <span>Opened by <b>{{ $openedByName }}</b></span>
                                </span>
                                @if (!$isActive)
                                    <span class="tl-by-item">
                                        <i class="tl-by-avatar closed-avatar">{{ $closedInit ?? '—' }}</i>
                                        <span>Closed by <b>{{ $closedByName ?? '—' }}</b></span>
                                    </span>
                                @endif
                            </div>

                            <div class="sb-details-grid">
                                <div class="sb-detail-box">
                                    <div class="sb-detail-label">Book Number</div>
                                    <div class="sb-detail-value">{{ $book->book_no }}</div>
                                    <div class="sb-detail-sub">Status: {{ $book->status_label }}</div>
                                </div>

                                <div class="sb-detail-box">
                                    <div class="sb-detail-label">Effective Date</div>
                                    <div class="sb-detail-value">{{ $effectiveDateFmt }}</div>
                                    <div class="sb-detail-sub">Record coverage start</div>
                                </div>

                                <div class="sb-detail-box">
                                    <div class="sb-detail-label">Opening</div>
                                    <div class="sb-detail-value">{{ $openedDateFmt }}</div>
                                    <div class="sb-detail-sub">
                                        By: {{ $openedByName }}
                                        @if (!empty($book->open_reason))
                                            &bull; {{ $book->open_reason }}
                                        @endif
                                    </div>
                                </div>

                                <div class="sb-detail-box">
                                    <div class="sb-detail-label">Closing</div>
                                    <div class="sb-detail-value">{{ $closedDateFmt }}</div>
                                    <div class="sb-detail-sub">
                                        @if ($isActive)
                                            Currently active (open)
                                        @else
                                            By: {{ $closedByName ?? '—' }}
                                            @if (!empty($book->close_reason))
                                                &bull; {{ $book->close_reason }}
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if (!empty($book->close_remarks))
                                <div class="tl-reason">
                                    <i class="fa-regular fa-comment-dots me-1"></i>
                                    <strong>Closing Remarks:</strong> {{ $book->close_remarks }}
                                </div>
                            @endif

                            {{-- Capacity is only displayed on the active book timeline --}}
                            @if ($book->capacity_pct_a5 !== null && $book->capacity_pct_a4 !== null)
                                @php
                                    $capFormats = [
                                        'A5' => [
                                            'pct'       => max(0, min(100, (int) $book->capacity_pct_a5)),
                                            'section'   => $book->capacity_section_a5 ?? 'Owner',
                                            'breakdown' => is_array($book->capacity_breakdown_a5) ? $book->capacity_breakdown_a5 : [],
                                            'source'    => ($book->capacity_source_a5 ?? 'estimated') === 'dom' ? 'Exact' : 'Approximate',
                                        ],
                                        'A4' => [
                                            'pct'       => max(0, min(100, (int) $book->capacity_pct_a4)),
                                            'section'   => $book->capacity_section_a4 ?? 'Owner',
                                            'breakdown' => is_array($book->capacity_breakdown_a4) ? $book->capacity_breakdown_a4 : [],
                                            'source'    => ($book->capacity_source_a4 ?? 'estimated') === 'dom' ? 'Exact' : 'Approximate',
                                        ],
                                    ];
                                @endphp
                                <div class="sb-cap-panel">
                                    <div class="sb-cap-header">
                                        <span class="sb-cap-title">
                                            <i class="fa-solid fa-gauge-high me-1"></i> Record completeness
                                        </span>
                                    </div>
                                    <div class="sb-cap-grid">
                                        @foreach ($capFormats as $label => $cap)
                                            @php
                                                $stateCls = $cap['pct'] >= 90 ? 'is-danger' : ($cap['pct'] >= 70 ? 'is-warn' : 'is-ok');
                                                $bd = $cap['breakdown'];
                                            @endphp
                                            <div class="sb-cap-card">
                                                <div class="sb-cap-row">
                                                    <span class="sb-cap-tag">{{ $label }}</span>
                                                    <div class="sb-cap-bar">
                                                        <div class="sb-cap-fill {{ $stateCls }}" style="width: {{ $cap['pct'] }}%"></div>
                                                    </div>
                                                    <span class="sb-cap-pct {{ $stateCls }}">{{ $cap['pct'] }}%</span>
                                                </div>
                                                <div class="sb-cap-meta">
                                                    <span>Bottleneck: <strong>{{ $cap['section'] }}</strong> (Approximate)</span> <!--{{ $cap['source'] }}-->
                                                    <span>
                                                        Owner: {{ $bd['owner'] ?? 0 }}% &bull;
                                                        Wages: {{ $bd['wages'] ?? 0 }}% &bull;
                                                        Leave: {{ $bd['leave'] ?? 0 }}% &bull;
                                                        Conduct: {{ $bd['conduct'] ?? 0 }}%
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </li>
            @empty
                <li class="empty-history" id="emptyState">
                    <i class="fa-solid fa-book fa-2x mb-2 d-block text-muted"></i>
                    No Service Books found for this employee yet.
                </li>
            @endforelse
        </ol>

    </div>

    {{-- Service Book Report Modal --}}
    <div class="modal fade" id="serviceBookModal" tabindex="-1" aria-labelledby="serviceBookModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header py-2 px-4" style="background:#064e3b;">
                    <h6 class="modal-title text-white fw-bold" id="serviceBookModalLabel">
                        <i class="fa-regular fa-file-lines me-2"></i>Service Book Report
                        <span id="serviceBookModalBookNo" class="ms-2 fw-normal opacity-75"></span>
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" style="background:#e7e5dc;">
                    <div id="reportLoadingSpinner" class="text-center py-5">
                        <div class="spinner-border text-success" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="mt-2 text-muted small">Generating report&hellip;</div>
                    </div>
                    <iframe
                        id="serviceBookFrame"
                        src=""
                        style="width:100%; height:85vh; border:none; display:none;"
                    ></iframe>
                </div>
                <div class="modal-footer py-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted small fw-semibold me-1">
                            <i class="fa fa-file-alt me-1"></i>Format:
                        </span>
                        <div class="btn-group" role="group" aria-label="Page format">
                            <input type="radio" class="btn-check" name="sbFormat" id="sbFormatA4" value="a4" checked>
                            <label class="btn btn-outline-secondary btn-sm" for="sbFormatA4">
                                <i class="fa fa-file me-1"></i>A4
                            </label>
                            <input type="radio" class="btn-check" name="sbFormat" id="sbFormatA5" value="a5">
                            <label class="btn btn-outline-secondary btn-sm" for="sbFormatA5">
                                <i class="fa fa-file me-1"></i>A5
                            </label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                            <i class="fa fa-times me-1"></i>Close
                        </button>
                        <button type="button" class="btn btn-sm btn-success" id="btnPrintServiceBook">
                            <i class="fa fa-print me-1"></i>Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterBar = document.getElementById('sbFilterBar');
            const searchInput = document.getElementById('sbSearch');
            const btnHideOpen = document.getElementById('btnHideOpen');
            const btnToggleAllCards = document.getElementById('btnToggleAllCards');
            const timelineList = document.getElementById('sbTimelineList');
            const items = document.querySelectorAll('#sbTimelineList .tl-item');

            let currentFilter = 'all';
            let hideOpen = false;

            function filterItems() {
                const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
                let visibleCount = 0;

                items.forEach(function (item) {
                    const status = item.getAttribute('data-status');
                    const searchData = item.getAttribute('data-search') || '';

                    const matchesFilter = (currentFilter === 'all' || status === currentFilter);
                    const matchesHideOpen = !(hideOpen && status === 'active');
                    const matchesSearch = (!query || searchData.includes(query));

                    if (matchesFilter && matchesHideOpen && matchesSearch) {
                        item.style.display = '';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                let emptyNotice = document.getElementById('filterEmptyNotice');
                if (visibleCount === 0 && items.length > 0) {
                    if (!emptyNotice) {
                        emptyNotice = document.createElement('li');
                        emptyNotice.id = 'filterEmptyNotice';
                        emptyNotice.className = 'empty-history';
                        emptyNotice.innerHTML = '<i class="fa fa-search fa-2x mb-2 d-block text-muted"></i>No Service Books match your search or filter.';
                        timelineList.appendChild(emptyNotice);
                    }
                    emptyNotice.style.display = '';
                } else if (emptyNotice) {
                    emptyNotice.style.display = 'none';
                }
            }

            function setCardCollapsed(card, collapsed) {
                const body = card.querySelector('.tl-body');
                const btn = card.querySelector('.sb-card-toggle');
                if (!body || !btn) return;

                body.classList.toggle('is-collapsed', collapsed);
                btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                const icon = btn.querySelector('i');
                const label = btn.querySelector('.sb-card-toggle-label');
                if (icon) {
                    icon.className = collapsed ? 'fa-solid fa-chevron-down' : 'fa-solid fa-chevron-up';
                }
                if (label) {
                    label.textContent = collapsed ? 'Open' : 'Hide';
                }
            }

            function syncToggleAllButton() {
                if (!btnToggleAllCards || items.length === 0) return;
                const anyExpanded = Array.from(items).some(function (item) {
                    const body = item.querySelector('.tl-body');
                    return body && !body.classList.contains('is-collapsed');
                });
                btnToggleAllCards.setAttribute('data-state', anyExpanded ? 'expanded' : 'collapsed');
                btnToggleAllCards.innerHTML = anyExpanded
                    ? '<i class="fa-solid fa-compress"></i> Hide All Details'
                    : '<i class="fa-solid fa-expand"></i> Open All Details';
            }

            if (filterBar) {
                filterBar.addEventListener('click', function (e) {
                    const chip = e.target.closest('.filter-chip[data-filter]');
                    if (!chip) return;

                    filterBar.querySelectorAll('.filter-chip[data-filter]').forEach(function (c) {
                        c.classList.remove('active');
                    });
                    chip.classList.add('active');
                    currentFilter = chip.getAttribute('data-filter');

                    if (currentFilter === 'active' && hideOpen) {
                        hideOpen = false;
                        btnHideOpen.classList.remove('hide-open-active');
                        btnHideOpen.setAttribute('aria-pressed', 'false');
                    }

                    filterItems();
                });
            }

            if (btnHideOpen) {
                btnHideOpen.addEventListener('click', function () {
                    hideOpen = !hideOpen;
                    btnHideOpen.classList.toggle('hide-open-active', hideOpen);
                    btnHideOpen.setAttribute('aria-pressed', hideOpen ? 'true' : 'false');

                    if (hideOpen && currentFilter === 'active') {
                        currentFilter = 'all';
                        filterBar.querySelectorAll('.filter-chip[data-filter]').forEach(function (c) {
                            c.classList.toggle('active', c.getAttribute('data-filter') === 'all');
                        });
                    }

                    filterItems();
                });
            }

            if (btnToggleAllCards) {
                btnToggleAllCards.addEventListener('click', function () {
                    const shouldCollapse = btnToggleAllCards.getAttribute('data-state') !== 'collapsed';
                    items.forEach(function (item) {
                        const card = item.querySelector('.tl-card');
                        if (card) setCardCollapsed(card, shouldCollapse);
                    });
                    syncToggleAllButton();
                });
            }

            if (timelineList) {
                timelineList.addEventListener('click', function (e) {
                    const toggleBtn = e.target.closest('.sb-card-toggle');
                    if (!toggleBtn) return;
                    const card = toggleBtn.closest('.tl-card');
                    const body = card ? card.querySelector('.tl-body') : null;
                    if (!body) return;
                    setCardCollapsed(card, !body.classList.contains('is-collapsed'));
                    syncToggleAllButton();
                });
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterItems);
            }

            const sbModalEl = document.getElementById('serviceBookModal');
            const sbFrame = document.getElementById('serviceBookFrame');
            const sbSpinner = document.getElementById('reportLoadingSpinner');
            const sbModalBookNo = document.getElementById('serviceBookModalBookNo');
            const btnPrintSb = document.getElementById('btnPrintServiceBook');
            const reportBaseUrl = "{{ route('pim.service-book', $employee->id) }}";
            let activePreviewBookId = null;

            function selectedFormat() {
                const checked = document.querySelector('input[name="sbFormat"]:checked');
                return checked ? checked.value : 'a4';
            }

            function loadServiceBookFrame(bookId) {
                if (!sbFrame || !sbSpinner || !bookId) return;
                sbFrame.style.display = 'none';
                sbSpinner.style.display = 'block';
                sbFrame.src = reportBaseUrl + '?format=' + encodeURIComponent(selectedFormat()) + '&book_id=' + encodeURIComponent(bookId);
            }

            if (sbFrame && sbSpinner) {
                sbFrame.addEventListener('load', function () {
                    if (!sbFrame.getAttribute('src')) return;
                    sbSpinner.style.display = 'none';
                    sbFrame.style.display = 'block';
                });
            }

            if (timelineList) {
                timelineList.addEventListener('click', function (e) {
                    const previewBtn = e.target.closest('.sb-preview-btn');
                    if (!previewBtn) return;

                    activePreviewBookId = previewBtn.getAttribute('data-book-id');
                    const bookNo = previewBtn.getAttribute('data-book-no') || '';

                    if (sbModalBookNo) {
                        sbModalBookNo.textContent = bookNo ? '— ' + bookNo : '';
                    }

                    if (sbFrame && sbSpinner) {
                        sbFrame.style.display = 'none';
                        sbSpinner.style.display = 'block';
                        sbFrame.removeAttribute('src');
                    }

                    if (sbModalEl) {
                        bootstrap.Modal.getOrCreateInstance(sbModalEl).show();
                    }

                    loadServiceBookFrame(activePreviewBookId);
                });
            }

            document.querySelectorAll('input[name="sbFormat"]').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    if (activePreviewBookId) {
                        loadServiceBookFrame(activePreviewBookId);
                    }
                });
            });

            if (btnPrintSb && sbFrame) {
                btnPrintSb.addEventListener('click', function () {
                    if (sbFrame.getAttribute('src')) {
                        sbFrame.contentWindow.focus();
                        sbFrame.contentWindow.print();
                    }
                });
            }

            if (sbModalEl && sbFrame && sbSpinner) {
                sbModalEl.addEventListener('hidden.bs.modal', function () {
                    activePreviewBookId = null;
                    sbFrame.style.display = 'none';
                    sbFrame.removeAttribute('src');
                    sbSpinner.style.display = 'block';
                });
            }
        });
    </script>
@endsection
