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
                            <th class="text-center" style="width:120px">Action</th>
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
                                    <a class="pa-btn sm" href="{{ route('policy.admin.show', $policy) }}" title="Open">Open</a>
                                    <a class="pa-btn sm" href="{{ route('policy.admin.edit', $policy) }}" title="Edit" aria-label="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
