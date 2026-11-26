@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee History – {{ $employee->full_name }}</title>
    <style>
        :root {
            --brand: #33338a;
            --brand2: #3a5fc8;
            --join: #1f9d63;
            --joinbg: #e1f5eb;
            --edit: #3a5fc8;
            --editbg: #e4ebfc;
            --tr: #d9791a;
            --trbg: #fdeedb;
            --old: #b3322f;
            --oldbg: #fde9e8;
            --new: #17754a;
            --newbg: #e3f6ec;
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
            /* background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); */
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
            /* background: linear-gradient(135deg, #a855f7, #6366f1); */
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

        .hero-who span {
            font-size: 13px;
            opacity: 0.9;
            margin-top: 3px;
            display: inline-block;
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
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .hero-btn-back:hover {
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
        }

        .hero-btn-edit {
            background: #fff;
            color: #1e3a8a;
        }
        .hero-btn-edit:hover {
            background: #f1f5f9;
            color: #1e3a8a;
        }

        .hero-btn-tr {
            background: #f59e0b;
            color: #fff;
        }
        .hero-btn-tr:hover {
            background: #d97706;
            color: #fff;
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
        }

        .filter-chip.active, .filter-chip[aria-pressed="true"] {
            background: var(--brand2);
            color: #fff;
            border-color: var(--brand2);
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
            gap: 8px 14px;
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

        .tag-join { background: var(--joinbg); color: var(--join); }
        .tag-edit { background: var(--editbg); color: var(--edit); }
        .tag-transfer { background: var(--trbg); color: var(--tr); }

        .tl-ttl {
            font-weight: 600;
            font-size: 15px;
            color: var(--ink);
        }

        .tl-ts {
            margin-left: auto;
            color: var(--mute);
            font-size: 12px;
        }

        .tl-by {
            display: flex;
            gap: 8px;
            align-items: center;
            margin: 8px 0 4px;
            font-size: 13px;
            color: var(--mute);
        }

        .tl-by-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--brand2);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            display: grid;
            place-items: center;
            text-transform: uppercase;
        }

        .tl-reason {
            font-size: 13px;
            color: #475569;
            background: #f8fafc;
            border-left: 3px solid #cbd5e1;
            padding: 6px 12px;
            border-radius: 4px;
            margin: 8px 0;
            font-style: italic;
        }

        /* Changes table */
        .chg-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 13px;
        }

        .chg-table th {
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--mute);
            font-weight: 600;
            padding: 6px 10px;
            background: #f8fafc;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }

        .chg-table td {
            padding: 8px 10px;
            border-bottom: 1px solid var(--line);
            vertical-align: top;
        }

        .chg-field {
            font-weight: 600;
            color: var(--ink);
        }

        .chg-sec {
            font-size: 11px;
            color: var(--mute);
            font-weight: 400;
            display: block;
        }

        .val-old {
            background: var(--oldbg);
            color: var(--old);
            padding: 2px 8px;
            border-radius: 5px;
            text-decoration: line-through;
            font-size: 12px;
            display: inline-block;
        }

        .val-new {
            background: var(--newbg);
            color: var(--new);
            padding: 2px 8px;
            border-radius: 5px;
            font-weight: 500;
            font-size: 12px;
            display: inline-block;
        }

        .empty-history {
            text-align: center;
            color: var(--mute);
            padding: 50px 20px;
            background: var(--panel);
            border-radius: 12px;
            border: 1px dashed var(--line);
        }

        .table-responsive-box {
            overflow-x: auto;
        }
    </style>
@endsection

@section('subcontent')
    <div class="history-wrap">

        {{-- 1. Hero Header --}}
        <div class="page-header-hero">
            <div class="hero-who">
                <div class="hero-avatar">
                    @if (!empty($employee->image_path))
                        <img src="{{ asset($employee->image_path) }}" alt="{{ $employee->full_name }}" onerror="this.onerror=null;this.parentElement.innerHTML='{{ strtoupper(substr($employee->f_name ?? 'E', 0, 1) . substr($employee->l_name ?? 'M', 0, 1)) }}';">
                    @else
                        {{ strtoupper(substr($employee->f_name ?? 'E', 0, 1) . substr($employee->l_name ?? 'M', 0, 1)) }}
                    @endif
                </div>
                <div>
                    <b>{{ $employee->full_name ?: ($employee->f_name . ' ' . $employee->l_name) }}</b>
                    <div>
                        Emp Code: <strong>{{ $employee->emp_code ?? '—' }}</strong>
                    </div>
                    
                    <!-- <div>
                        Machine Id: <strong>{{ $employee->machine_id ?? '—' }}</strong>
                    </div> -->
                    <div>
                        Company: <strong>{{ $employee->sbuCompany?->sbu_name ?? $employee->buCompany?->bu_name ?? $employee->brandCompany?->brand_name ?? '—' }}</strong>
                    </div>
                    <div>
                        {{ $employee->designation?->desig_name ?? 'No designation' }}
                        @if($employee->department)
                            | {{ $employee->department->depart_name }}
                        @endif
                    </div>
                    <!-- <span>
                        Emp Code: <strong>{{ $employee->emp_code ?? '—' }}</strong> &bull;
                        Machine: <strong>{{ $employee->machine_id ?? '—' }}</strong> &bull;
                        {{ $employee->designation?->desig_name ?? 'No designation' }}
                        @if($employee->department)
                            ({{ $employee->department->depart_name }})
                        @endif
                    </span> -->
                </div>
            </div>

            <div class="hero-acts">
                <a href="{{ route('pimIndex') }}" class="hero-btn hero-btn-back">
                    <i class="fa fa-arrow-left"></i> Back to List
                </a>
                <!-- <a href="{{ route('pimindexNew', $employee->id) }}" class="hero-btn hero-btn-edit">
                    <i class="fa fa-edit"></i> Edit Employee
                </a>
                <a href="{{ route('transfer.create', ['emp_id' => $employee->id]) }}" class="hero-btn hero-btn-tr">
                    <i class="fa fa-exchange-alt"></i> Transfer Employee
                </a> -->
            </div>
        </div>

        {{-- 2. Stats Summary --}}
        <div class="stats-grid">
            <div class="stat-card">
                <b>{{ $stats['total'] }}</b>
                <span>Total History</span>
            </div>
            <div class="stat-card">
                <b style="color:var(--edit);">{{ $stats['edits'] }}</b>
                <span>Edits</span>
            </div>
            <div class="stat-card">
                <b style="color:var(--tr);">{{ $stats['transfers'] }}</b>
                <span>Transfers</span>
            </div>
            <div class="stat-card">
                <b style="font-size:15px;line-height:1.4;">
                    @if($stats['last'])
                        {{ $stats['last']->created_at->format('d M Y, h:i A') }}
                    @else
                        —
                    @endif
                </b>
                <span>
                    @if($stats['last'] && $stats['last']->performer)
                        Last change by {{ $stats['last']->performer->name }}
                    @else
                        No changes yet
                    @endif
                </span>
            </div>
        </div>

        {{-- 3. Filter Bar & Search --}}
        <div class="filter-bar" id="historyFilterBar">
            <button type="button" class="filter-chip active" data-filter="all">All</button>
            <button type="button" class="filter-chip" data-filter="join">Join</button>
            <button type="button" class="filter-chip" data-filter="edit">Edit</button>
            <button type="button" class="filter-chip" data-filter="transfer">Transfer</button>
            <input type="search" id="historySearch" class="filter-search" placeholder="Search field, value, reason or performer..." aria-label="Search history">
        </div>

        {{-- 4. Timeline Events --}}
        <ol class="tl-list" id="timelineList">
            @forelse ($histories as $history)
                @php
                    $dotColor = match ($history->event_type) {
                        'join'     => 'var(--join)',
                        'transfer' => 'var(--tr)',
                        default    => 'var(--edit)',
                    };
                    $performerName = $history->performer?->name ?? 'System Admin';
                    $performerInit = strtoupper(substr($performerName, 0, 2));
                    $searchText = strtolower($history->event_type . ' ' . $history->title . ' ' . $history->reason . ' ' . $performerName);
                    if (is_array($history->changes)) {
                        foreach ($history->changes as $c) {
                            $searchText .= ' ' . strtolower(($c['label'] ?? '') . ' ' . ($c['old'] ?? '') . ' ' . ($c['new'] ?? ''));
                        }
                    }
                @endphp
                <li class="tl-item" data-type="{{ $history->event_type }}" data-search="{{ $searchText }}">
                    <span class="tl-dot" style="background: {{ $dotColor }};"></span>
                    <div class="tl-card">
                        <div class="tl-top">
                            <span class="tl-tag tag-{{ $history->event_type }}">{{ ucfirst($history->event_type) }}</span>
                            <span class="tl-ttl">{{ $history->title }}</span>
                            <span class="tl-ts">
                                <i class="fa fa-clock-o me-1"></i>{{ $history->created_at->format('d M Y, h:i A') }}
                            </span>
                        </div>

                        <div class="tl-by">
                            <i class="tl-by-avatar">{{ $performerInit }}</i>
                            <span>
                                by <b>{{ $performerName }}</b>
                                @if ($history->effective_date)
                                    &bull; effective <b>{{ \Carbon\Carbon::parse($history->effective_date)->format('d M Y') }}</b>
                                @endif
                            </span>
                        </div>

                        @if ($history->reason)
                            <div class="tl-reason">
                                <i class="fa fa-commenting-o me-1"></i> {{ $history->reason }}
                            </div>
                        @endif

                        @if (!empty($history->changes) && is_array($history->changes))
                            <div class="table-responsive-box">
                                <table class="chg-table">
                                    <thead>
                                        <tr>
                                            <th style="width:30%;">Field</th>
                                            <th style="width:35%;">Previous Value</th>
                                            <th style="width:35%;">New Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($history->changes as $ch)
                                            <tr>
                                                <td>
                                                    <span class="chg-field">{{ $ch['label'] ?? $ch['field'] }}</span>
                                                    <span class="chg-sec">{{ $ch['section'] ?? '' }}</span>
                                                </td>
                                                <td>
                                                    @if (($ch['old'] ?? '') === '' || ($ch['old'] ?? '') === '—')
                                                        <span class="text-muted">—</span>
                                                    @else
                                                        <span class="val-old">{{ $ch['old'] }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if (($ch['new'] ?? '') === '' || ($ch['new'] ?? '') === '—')
                                                        <span class="text-muted">—</span>
                                                    @else
                                                        <span class="val-new">{{ $ch['new'] }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </li>
            @empty
                <li class="empty-history" id="emptyState">
                    <i class="fa fa-history fa-2x mb-2 d-block text-muted"></i>
                    No history records found for this employee yet.
                </li>
            @endforelse
        </ol>

    </div>

    {{-- Interactive Filtering & Real-time Search Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterBar = document.getElementById('historyFilterBar');
            const searchInput = document.getElementById('historySearch');
            const items = document.querySelectorAll('#timelineList .tl-item');
            let currentFilter = 'all';

            function filterItems() {
                const query = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                items.forEach(function (item) {
                    const itemType = item.getAttribute('data-type');
                    const searchData = item.getAttribute('data-search') || '';

                    const matchesFilter = (currentFilter === 'all' || itemType === currentFilter);
                    const matchesSearch = (!query || searchData.includes(query));

                    if (matchesFilter && matchesSearch) {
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
                        emptyNotice.innerHTML = '<i class="fa fa-search fa-2x mb-2 d-block text-muted"></i>No history records match your search or filter.';
                        document.getElementById('timelineList').appendChild(emptyNotice);
                    }
                    emptyNotice.style.display = '';
                } else if (emptyNotice) {
                    emptyNotice.style.display = 'none';
                }
            }

            if (filterBar) {
                filterBar.addEventListener('click', function (e) {
                    const chip = e.target.closest('.filter-chip');
                    if (!chip) return;

                    filterBar.querySelectorAll('.filter-chip').forEach(c => c.classList.remove('active'));
                    chip.classList.add('active');

                    currentFilter = chip.getAttribute('data-filter');
                    filterItems();
                });
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterItems);
            }
        });
    </script>
@endsection
