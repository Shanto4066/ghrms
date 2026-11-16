{{-- Params: $type ('birthday'|'age65'), $title, $icon, $people (today's list) --}}
<div class="card shadow-lg rounded-3 dark-bg-dark-2 celeb-card" data-type="{{ $type }}"
    data-url="{{ route('home.celebrations') }}" data-today="{{ now()->toDateString() }}">
    <div class="card-header d-flex align-items-center justify-content-between gap-2">
        <div class="card-title w3-text-blue-grey mb-0 d-flex align-items-center gap-2">
            <i class="{{ $icon }}"></i> {{ $title }}
        </div>
        <span class="celeb-count" title="People on this date">{{ $people->count() }}</span>
    </div>
    <div class="celeb-nav">
        <button type="button" class="btn btn-outline-secondary celeb-btn" data-step="-1" aria-label="Previous day">
            <i class="fa-solid fa-chevron-left"></i>
        </button>
        <div class="celeb-date">
            <span class="celeb-date-label"></span>
            <button type="button" class="celeb-today d-none">Back to today</button>
        </div>
        <button type="button" class="btn btn-outline-secondary celeb-btn" data-step="1" aria-label="Next day">
            <i class="fa-solid fa-chevron-right"></i>
        </button>
    </div>
    <div class="card-body p-1 celeb-body">
        @include('home.partials.celebration-list', ['type' => $type, 'date' => now()->startOfDay(), 'people' => $people])
    </div>
</div>
