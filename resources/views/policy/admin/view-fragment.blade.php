{{-- The document as employees see it; loaded into the "View" modal on the Manage Policies list. --}}
<div class="pdoc">
    @include('policy.partials.document', ['policy' => $policy, 'employee' => null, 'copyLabel' => 'STAFF COPY', 'showBlankDetails' => true])
    <div class="pdoc-box">
        <div class="pdoc-bar">Acknowledgment</div>
        <div class="pdoc-ack-text" style="border-bottom:0">{{ $policy->ack_text_rendered }}</div>
    </div>
</div>
