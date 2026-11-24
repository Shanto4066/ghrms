@extends('../layout/' . $layout)

@php
    // Not yet accepted → show it in a locked modal the user cannot dismiss.
    $forced = !$ack && $policy->status === 'Published';
@endphp

@section('subhead')
    <title>{{ $policy->type }} - {{ $policy->title }}</title>
    @include('policy.partials.styles')
    @if ($forced)
        <style>
            #policyModal .modal-dialog { max-width: 980px; }
            #policyModal .modal-content {
                background: var(--pa-surface); color: var(--pa-text);
                border: 1px solid var(--pa-soft-border); border-radius: 12px; overflow: hidden;
            }
            #policyModal .modal-header, #policyModal .modal-footer { border-color: var(--pa-soft-border); }
            #policyModal .modal-body { background: var(--pa-page); padding: 16px; }
            #policyModal .pdoc { border: 0; }
            #policyModal .pa-step { font-size: 12px; color: var(--pa-muted); font-weight: 600; }
            #policyModal .pa-read-hint { font-size: 12px; color: var(--pa-warn-fg); }
            #policyModal .pdoc-accept { padding: 0; margin: 0; }
            #policyModal .pdoc-accept.is-locked { opacity: .55; cursor: not-allowed; }
            #policyModal .pdoc-accept.is-locked input { cursor: not-allowed; }
            .modal-backdrop.show { opacity: .7; }
            @media (max-width: 575.98px) {
                #policyModal .modal-body { padding: 8px; }
                #policyModal .modal-footer { flex-direction: column; align-items: stretch; }
                #policyModal .modal-footer .pa-btn { width: 100%; }
            }
        </style>
    @endif
@endsection

@section('subcontent')
@if ($forced)
    {{-- Page behind the modal: the backdrop blocks it, and the server blocks every other route anyway. --}}
    <div class="pa-scope" style="padding:15px 0">
        <div class="pa-card text-center" style="padding:40px 20px">
            <i class="fa-solid fa-shield-halved" style="font-size:36px;color:#1e40af"></i>
            <h2 class="fs-lg fw-medium mt-3 mb-1">Action required</h2>
            <p class="text-muted mb-3">Read and accept the pending {{ \Illuminate\Support\Str::plural('item', $pendingCount) }} to continue using the portal.</p>
            <button type="button" class="pa-btn primary" data-bs-toggle="modal" data-bs-target="#policyModal">Open {{ strtolower($policy->type) }}</button>
        </div>
    </div>

    <div class="modal fade pa-scope" id="policyModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
         aria-labelledby="policyModalTitle" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-fullscreen-md-down">
            <form method="POST" action="{{ route('policy.my.accept', $policy) }}" id="acceptForm" class="modal-content">
                @csrf
                <div class="modal-header d-flex flex-wrap gap-2">
                    <div class="me-auto">
                        @if ($pendingCount > 1)
                            <div class="pa-step">{{ $pendingCount }} items waiting for you · this is the first</div>
                        @endif
                        <h5 class="modal-title fw-semibold" id="policyModalTitle">
                            Please read and accept this {{ strtolower($policy->type) }}
                        </h5>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @if ($policy->attachment_path)
                            <a class="pa-btn sm" href="{{ route('policy.my.attachment', $policy) }}">
                                <i class="fa-solid fa-paperclip"></i> Attachment
                            </a>
                        @endif
                        <a class="pa-btn sm" href="{{ route('policy.my.form', $policy) }}">
                            <i class="fa-solid fa-file-pdf"></i> Form
                        </a>
                    </div>
                </div>

                <div class="modal-body" id="policyBody">
                    @include('policy.partials.flash')
                    <div class="pdoc">
                        @include('policy.partials.document', ['policy' => $policy, 'employee' => $employee])
                        <div id="readEnd" style="height:1px"></div>
                    </div>
                </div>

                <div class="modal-footer d-block">
                    <label class="pdoc-accept is-locked" for="agree" id="agreeLabel">
                        <input type="checkbox" name="agree" id="agree" value="1" disabled>
                        <span style="font-weight:700">{{ $policy->ack_text_rendered }}</span>
                    </label>
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                        <span class="pa-read-hint me-auto" id="readHint">
                            <i class="fa-solid fa-arrow-down"></i> Scroll to the end to enable the checkbox.
                        </span>
                        <a href="{{ route('logout1') }}" class="pa-btn">Logout</a>
                        <button type="submit" class="pa-btn primary" id="acceptBtn" disabled>
                            <i class="fa-solid fa-check"></i> Accept
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@else
    <div class="pa-scope" style="padding:15px 0">
        <div class="intro-y d-flex flex-column flex-sm-row align-items-sm-center gap-2 mb-4">
            <h2 class="fs-lg fw-medium me-auto mb-0">{{ $policy->type }}: {{ $policy->title }}</h2>
            <div class="d-flex flex-wrap gap-2">
                @if ($policy->attachment_path)
                    <a class="pa-btn sm" href="{{ route('policy.my.attachment', $policy) }}">
                        <i class="fa-solid fa-paperclip"></i> {{ \Illuminate\Support\Str::limit($policy->attachment_name, 28) }}
                    </a>
                @endif
                <a class="pa-btn sm" href="{{ route('policy.my.form', $policy) }}">
                    <i class="fa-solid fa-file-pdf"></i> Download form
                </a>
                <a class="pa-btn sm" href="{{ route('policy.my.index') }}">Back to list</a>
            </div>
        </div>

        @include('policy.partials.flash')

        <div class="pdoc">
            @include('policy.partials.document', ['policy' => $policy, 'employee' => $employee])

            <div class="pdoc-box">
                <div class="pdoc-bar">Acknowledgment</div>
                <div class="pdoc-ack-text">{{ $policy->ack_text_rendered }}</div>
                @if ($ack)
                    <div class="d-flex flex-wrap align-items-center gap-2" style="padding:10px 8px">
                        <span class="pa-badge ok"><i class="fa-solid fa-check"></i> Accepted</span>
                        <span>{{ $ack->acknowledged_at->format('d-M-Y h:i A') }}</span>
                        @if ($ack->method === 'Manual')
                            <span class="pa-badge manual">Manual (accepted by admin)</span>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif
@endsection

@section('script')
@if ($forced)
<script>
    (function () {
        var modalEl = document.getElementById('policyModal');
        var body    = document.getElementById('policyBody');
        var box     = document.getElementById('agree');
        var label   = document.getElementById('agreeLabel');
        var btn     = document.getElementById('acceptBtn');
        var hint    = document.getElementById('readHint');

        // Lift out of the themed content wrapper so transforms there cannot trap the fixed modal.
        document.body.appendChild(modalEl);
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl, { backdrop: 'static', keyboard: false });
        modal.show();

        function unlock() {
            if (!box.disabled) return;
            box.disabled = false;
            label.classList.remove('is-locked');
            hint.innerHTML = '<i class="fa-solid fa-check"></i> Tick the box, then press Accept.';
        }

        function checkRead() {
            // Unlock once the reader reaches the end (or when everything already fits on screen).
            if (body.scrollTop + body.clientHeight >= body.scrollHeight - 24) unlock();
        }

        body.addEventListener('scroll', checkRead, { passive: true });
        modalEl.addEventListener('shown.bs.modal', checkRead);
        window.addEventListener('resize', checkRead);

        box.addEventListener('change', function () { btn.disabled = !box.checked; });
        document.getElementById('acceptForm').addEventListener('submit', function (e) {
            if (!box.checked) { e.preventDefault(); return; }
            btn.disabled = true;
        });
    })();
</script>
@endif
@endsection
