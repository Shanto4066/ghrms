{{-- Rendered on page load and by HomeController@celebrations (prev/next). --}}
@php
    $dayLabel = $date->isToday() ? 'Today'
        : ($date->isYesterday() ? 'Yesterday'
        : ($date->isTomorrow() ? 'Tomorrow' : $date->format('D')));
    $statusMap = [
        'sent'      => ['Wished', 'celeb-badge--ok', 'fa-solid fa-check'],
        'failed'    => ['Failed', 'celeb-badge--bad', 'fa-solid fa-xmark'],
        'scheduled' => ['Scheduled', 'celeb-badge--info', 'fa-regular fa-clock'],
        'excluded'  => ['Excluded', 'celeb-badge--muted', 'fa-solid fa-ban'],
        'none'      => ['Not wished', 'celeb-badge--muted', 'fa-solid fa-minus'],
    ];
@endphp
<div class="celeb-list" data-date="{{ $date->toDateString() }}" data-count="{{ $people->count() }}"
    data-label="{{ $dayLabel }}, {{ $date->format('d M Y') }}">
    @forelse ($people as $p)
        @php
            $initials = collect(preg_split('/\s+/', trim($p->full_name ?? '')))
                ->filter()->reject(function ($w) { return in_array(strtolower(rtrim($w, '.')), ['md', 'mst', 'mrs', 'mr', 'ms']); })
                ->take(2)->map(function ($w) { return mb_strtoupper(mb_substr($w, 0, 1)); })->implode('');
        @endphp
        <div class="celeb-item">
            <div class="celeb-avatar {{ $type === 'age65' ? 'celeb-avatar--age' : '' }}">{{ $initials ?: '?' }}</div>
            <div class="celeb-info">
                @php $displayName = mb_convert_case(mb_strtolower(trim($p->full_name ?? '')), MB_CASE_TITLE, 'UTF-8'); @endphp
                <div class="celeb-name" title="{{ $displayName }}">{{ $displayName }}</div>
                @php
                    $meta = collect([$p->desig_name, $p->depart_name])->filter()->implode(' · ') ?: '—';
                    if ($p->emp_code) {
                        $meta .= ' | ' . $p->emp_code;
                    }
                @endphp
                <div class="celeb-meta" title="{{ $meta }}">{{ $meta }}</div>
                @if ($type === 'age65' && $p->dob)
                    <div class="celeb-meta">DOB {{ \Carbon\Carbon::parse($p->dob)->format('d M Y') }}</div>
                @endif
            </div>
            @if ($type === 'birthday')
                @php
                    [$label, $cls, $icon] = $statusMap[$p->wish_status] ?? $statusMap['none'];
                    $tips = [
                        'sent'      => 'Birthday wish email sent ' . optional($p->wish_time ?? null)->format('d M Y, h:i a'),
                        'failed'    => 'Send failed: ' . \Illuminate\Support\Str::limit($p->wish_error ?? '', 200),
                        'scheduled' => 'Will be sent by the daily 01:00 AM job',
                        'excluded'  => 'No wish mail: ' . ($p->wish_error ?? ''),
                    ];
                    $tip = $tips[$p->wish_status] ?? 'No wish recorded for this date';
                @endphp
                <span class="celeb-badge {{ $cls }}" title="{{ $tip }}"><i class="{{ $icon }}"></i> {{ $label }}</span>
            @else
                <span class="celeb-badge celeb-badge--warn" title="Turns {{ \App\Http\Controllers\HomeController::RETIREMENT_AGE }} on this date">
                    {{ \App\Http\Controllers\HomeController::RETIREMENT_AGE }}Y
                </span>
            @endif
        </div>
    @empty
        <div class="celeb-empty">
            <i class="{{ $type === 'age65' ? 'fa-solid fa-hourglass-half' : 'fa-solid fa-cake-candles' }}"></i>
            <div>{{ $type === 'age65' ? 'No one turns ' . \App\Http\Controllers\HomeController::RETIREMENT_AGE . ' on this day' : 'No birthdays on this day' }}</div>
        </div>
    @endforelse
</div>
