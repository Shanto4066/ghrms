@extends('../layout/' . $layout)

@section('subhead')
    <title>My Policies</title>
    @include('policy.partials.styles')
@endsection

@section('subcontent')
<div class="pa-scope" style="padding:15px 0">

    <div class="intro-y d-flex align-items-center mb-4">
        <h2 class="fs-lg fw-medium me-auto mb-0">My Policies &amp; Advisories</h2>
    </div>

    @include('policy.partials.flash')

    <div class="row g-3 mb-1">
        <div class="col-12 col-sm-4">
            <div class="pa-card pa-stat">
                <span class="pa-stat-value">{{ $total }}</span>
                <span class="pa-stat-label">Released to you</span>
            </div>
        </div>
        <div class="col-6 col-sm-4">
            <div class="pa-card pa-stat">
                <span class="pa-stat-value" style="color:#15803d">{{ $accepted }}</span>
                <span class="pa-stat-label">Read &amp; accepted</span>
            </div>
        </div>
        <div class="col-6 col-sm-4">
            <div class="pa-card pa-stat">
                <span class="pa-stat-value" style="color:#c2410c">{{ $total - $accepted }}</span>
                <span class="pa-stat-label">Pending</span>
            </div>
        </div>
    </div>

    <div class="pa-card">
        @if ($policies->isEmpty())
            <p class="text-muted mb-0">No policy or advisory has been released yet.</p>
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
                            <th>Accepted on</th>
                            <th class="text-center" style="width:150px">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($policies as $policy)
                            @php $ack = $acks->get($policy->id); @endphp
                            <tr>
                                <td style="min-width:220px">{{ $policy->title }}</td>
                                <td><span class="pa-badge info">{{ $policy->type }}</span></td>
                                <td>{{ $policy->version }}</td>
                                <td class="text-nowrap">{{ optional($policy->effective_date)->format('d-M-Y') }}</td>
                                <td class="text-nowrap">
                                    @if ($ack)
                                        <span class="pa-badge ok">Accepted</span>
                                        @if ($ack->method === 'Manual')
                                            <span class="pa-badge manual">Manual</span>
                                        @endif
                                    @else
                                        <span class="pa-badge pending">Pending</span>
                                    @endif
                                    @if ($policy->status === 'Archived')
                                        <span class="pa-badge muted">Archived</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">{{ $ack ? $ack->acknowledged_at->format('d-M-Y h:i A') : '-' }}</td>
                                <td class="text-center text-nowrap">
                                    <a class="pa-btn sm {{ $ack ? '' : 'primary' }}" href="{{ route('policy.my.show', $policy) }}">
                                        {{ $ack ? 'View' : 'Read & accept' }}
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
