@extends('../layout/' . $layout)

@section('subhead')
    <title>{{ $policy->exists ? 'Edit' : 'New' }} Policy / Advisory</title>
    @include('policy.partials.styles')
@endsection

@section('subcontent')
@php
    $v = fn ($field) => old($field, $field === 'effective_date' ? optional($policy->effective_date)->format('Y-m-d') : $policy->{$field});
@endphp
<div class="pa-scope" style="padding:15px 0">

    <div class="intro-y d-flex flex-column flex-sm-row align-items-sm-center gap-2 mb-4">
        <h2 class="fs-lg fw-medium me-auto mb-0">{{ $policy->exists ? 'Edit: ' . $policy->title : 'New policy / advisory' }}</h2>
        <a class="pa-btn" href="{{ $policy->exists ? route('policy.admin.show', $policy) : route('policy.admin.index') }}">Cancel</a>
    </div>

    @include('policy.partials.flash')

    @if ($policy->exists && $ackTotal > 0)
        <div class="alert alert-warning" role="alert">
            <strong>{{ $ackTotal }}</strong> employees have already accepted this version.
            For a real content change, create a new item with a new version number instead, so everyone accepts the new text.
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $policy->exists ? route('policy.admin.update', $policy) : route('policy.admin.store') }}">
        @csrf

        <div class="pa-card">
            <h3 class="fs-base fw-semibold mb-3">Basic information</h3>
            <div class="row g-3">
                <div class="col-12 col-md-3">
                    <label class="form-label" for="type">Type *</label>
                    <select class="form-select" name="type" id="type" required>
                        @foreach (\App\Models\Policy\Policy::TYPES as $t)
                            <option value="{{ $t }}" @selected($v('type') === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-9">
                    <label class="form-label" for="title">Title *</label>
                    <input class="form-control" name="title" id="title" value="{{ $v('title') }}" required maxlength="255"
                           placeholder="IT Security Advisory: Email Phishing and Credential Protection">
                    <div class="form-text">Shown in capitals on the dark title bar.</div>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label" for="version">Version *</label>
                    <input class="form-control" name="version" id="version" value="{{ $v('version') }}" required maxlength="30">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label" for="effective_date">Effective date</label>
                    <input type="date" class="form-control" name="effective_date" id="effective_date" value="{{ $v('effective_date') }}">
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label" for="org_name">Organisation *</label>
                    <input class="form-control" name="org_name" id="org_name" value="{{ $v('org_name') }}" required>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label" for="issuing_department">Issuing department *</label>
                    <input class="form-control" name="issuing_department" id="issuing_department" value="{{ $v('issuing_department') }}" required>
                </div>
            </div>
        </div>

        <div class="pa-card">
            <h3 class="fs-base fw-semibold mb-3">Content</h3>
            <div class="mb-3">
                <label class="form-label" for="intro">Introduction</label>
                <textarea class="form-control" name="intro" id="intro" rows="4">{{ $v('intro') }}</textarea>
                <div class="form-text">Paragraph under the title bar.</div>
            </div>
            <div class="row g-3 mb-2">
                <div class="col-12 col-md-6">
                    <label class="form-label" for="rules_heading">Rules column heading *</label>
                    <input class="form-control" name="rules_heading" id="rules_heading" value="{{ $v('rules_heading') }}" required>
                </div>
            </div>
            <div>
                <label class="form-label" for="rules">Rules</label>
                <textarea class="form-control" name="rules" id="rules" rows="8">{{ $v('rules') }}</textarea>
                <div class="form-text">Use a <strong>numbered list</strong>: each list item becomes one numbered row of the table. Bold text stays bold.</div>
            </div>
        </div>

        <div class="pa-card">
            <h3 class="fs-base fw-semibold mb-3">Acknowledgment &amp; form</h3>
            <div class="mb-3">
                <label class="form-label" for="ack_text">Acknowledgment statement *</label>
                <textarea class="form-control" name="ack_text" id="ack_text" rows="3" required maxlength="2000">{{ $v('ack_text') }}</textarea>
                <div class="form-text"><code>{version}</code> and <code>{title}</code> are filled in automatically.</div>
            </div>
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label" for="authorizer_heading">Authorizer section heading *</label>
                    <input class="form-control" name="authorizer_heading" id="authorizer_heading" value="{{ $v('authorizer_heading') }}" required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="authorizer_label">Authorizer name label *</label>
                    <input class="form-control" name="authorizer_label" id="authorizer_label" value="{{ $v('authorizer_label') }}" required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="office_copy_label">Office copy label *</label>
                    <input class="form-control" name="office_copy_label" id="office_copy_label" value="{{ $v('office_copy_label') }}" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="staff_copy_note">Staff copy footer note</label>
                    <input class="form-control" name="staff_copy_note" id="staff_copy_note" value="{{ $v('staff_copy_note') }}"
                           placeholder="{{ $policy->staff_copy_note_text }}">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="office_copy_note">Office copy footer note</label>
                    <input class="form-control" name="office_copy_note" id="office_copy_note" value="{{ $v('office_copy_note') }}"
                           placeholder="{{ $policy->office_copy_note_text }}">
                </div>
            </div>
        </div>

        <div class="pa-card">
            <h3 class="fs-base fw-semibold mb-3">Attachment (optional)</h3>
            @if ($policy->attachment_path)
                <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
                    <a href="{{ route('policy.admin.attachment', $policy) }}"><i class="fa-solid fa-paperclip"></i> {{ $policy->attachment_name }}</a>
                    <label class="d-flex align-items-center gap-2 mb-0">
                        <input type="checkbox" name="remove_attachment" value="1"> Remove
                    </label>
                </div>
            @endif
            <input type="file" class="form-control" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.png,.jpg,.jpeg">
            <div class="form-text">PDF, Office or image file, up to 10 MB. Employees can download it from the advisory page.</div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <button type="submit" class="pa-btn primary">
                <i class="fa-solid fa-floppy-disk"></i> {{ $policy->exists ? 'Save changes' : 'Save as draft' }}
            </button>
        </div>
    </form>
</div>
@endsection

@section('script')
<script>
    (function () {
        if (typeof CKEDITOR === 'undefined') return;
        var config = {
            versionCheck: false,
            height: 180,
            removePlugins: 'elementspath',
            resize_enabled: true,
            toolbar: [
                ['Bold', 'Italic', 'Underline'],
                ['NumberedList', 'BulletedList'],
                ['Link', 'Unlink'],
                ['RemoveFormat'],
                ['Undo', 'Redo']
            ]
        };
        CKEDITOR.replace('intro', Object.assign({}, config, { height: 120 }));
        CKEDITOR.replace('rules', Object.assign({}, config, { height: 320 }));
    })();
</script>
@endsection
