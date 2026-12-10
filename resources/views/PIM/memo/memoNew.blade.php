@extends('../layout/' . $layout)
@php
    $isEdit = isset($memo);
    $defaultTypeId = old('memo_type_id', $isEdit ? $memo->memo_type_id : ($memoTypes->first()->id ?? ''));
    $defaultAudience = old('audience_type', $isEdit ? $memo->audience_type : 'individual');
    $defaultTemplateId = old('memo_template_id', $isEdit ? $memo->memo_template_id : '');
    $defaultDeptId = old('department_id', $isEdit ? $memo->department_id : '');
    $defaultCompanyKey = old('company_key', $selectedCompanyKey ?? '');
    $initialRecipients = !empty($oldSelectedRecipients) ? $oldSelectedRecipients : ($selectedRecipients ?? []);
@endphp
@section('subhead')
    <title>{{ $isEdit ? 'Edit Memo' : 'New Memo' }}</title>
    <style>
        .conduct-new-container { padding: 15px; }
        .conduct-new-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
        }
        .memo-step-title {
            font-size: 12px;
            font-weight: 700;
            color: #3f3d9e;
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }
        .memo-pill-group {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .memo-pill-btn {
            font-size: 13px;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 20px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
            cursor: pointer;
            transition: all .15s ease;
        }
        .memo-pill-btn.active {
            background: #3f3d9e;
            border-color: #3f3d9e;
            color: #fff;
        }
        .memo-recip-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }
        .memo-recip-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e7e6fb;
            color: #3f3d9e;
            font-size: 13px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 6px;
        }
        .memo-recip-chip button {
            border: 0;
            background: none;
            color: #3f3d9e;
            font-weight: 700;
            line-height: 1;
            padding: 0 2px;
            cursor: pointer;
        }
        .conduct-search-box { position: relative; }
        .conduct-search-box i,
        .conduct-search-box svg {
            position: absolute;
            top: 50%;
            left: 13px;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }
        .conduct-search-box input { min-height: 44px; padding-left: 40px; border-radius: 8px; }
        #empResults {
            margin-top: 8px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #eef2f7;
        }
        #empResults:empty { display: none; }
        .conduct-result {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 10px 12px;
            border: 0;
            border-bottom: 1px solid #eef2f7;
            background: #fff;
            color: #1e293b;
            text-align: left;
        }
        .conduct-result:hover, .conduct-result:focus { background: #f8fafc; }
        .conduct-avatar { width: 44px; height: 44px; object-fit: cover; flex: 0 0 44px; }
        .conduct-result-meta { color: #64748b; font-size: 12px; line-height: 1.5; }
        .conduct-label { font-size: 13px; font-weight: 600; color: #475569; }
        .conduct-field { border-radius: 8px; }
        .memo-editor {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
            background: #fff;
        }
        .memo-editor-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            align-items: center;
            padding: 6px 8px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .memo-editor-toolbar button {
            height: 32px;
            min-width: 32px;
            padding: 0 8px;
            border: 0;
            background: transparent;
            border-radius: 5px;
            color: #334155;
            cursor: pointer;
        }
        .memo-editor-toolbar button:hover { background: #e2e8f0; }
        .memo-editor-toolbar button.active {
            background: #e7e6fb;
            color: #3f3d9e;
        }
        .memo-editor-surface {
            border: 0;
            border-radius: 0;
            min-height: 180px;
            max-height: 420px;
            overflow-y: auto;
            padding: 12px 14px;
            line-height: 1.6;
            background: #fff;
            color: #1e293b;
        }
        .memo-editor-surface:focus {
            outline: none;
            box-shadow: none;
        }
        .memo-editor-surface ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin: 6px 0;
        }
        .memo-editor-surface ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin: 6px 0;
        }
        .memo-chain {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            font-size: 13px;
            margin-top: 12px;
        }
        .memo-chain-step {
            background: #eef0f6;
            color: #1f2430;
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: 500;
        }
        .conduct-form-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; }
        .conduct-loading, .conduct-no-results { padding: 12px; color: #64748b; font-size: 13px; }
        @media (max-width: 767.98px) { .conduct-new-container { padding: 8px; } .conduct-new-card { padding: 14px; } }
    </style>
@endsection

@section('subcontent')
    <div class="conduct-new-container">
        <div class="intro-y d-flex flex-column flex-sm-row align-items-center mb-4">
            <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">{{ $isEdit ? 'Edit Memo' : 'New Memo' }}</h2>
            <a href="{{ route('pim.memo.index', ['layout' => 'side-menu']) }}" class="btn btn-outline-secondary mt-2 mt-sm-0">
                <i data-feather="arrow-left" style="width:16px;"></i> Back to list
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $isEdit ? route('pim.memo.update', $memo->id) : route('pim.memo.store') }}" id="memoForm">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif
            <input type="hidden" name="memo_type_id" id="memoTypeId" value="{{ $defaultTypeId }}">
            <input type="hidden" name="audience_type" id="audienceType" value="{{ $defaultAudience }}">
            <input type="hidden" name="submit_action" id="submitAction" value="draft">
            <div id="recipientHiddenInputs"></div>

            <!-- 1. Memo Type -->
            <div class="conduct-new-card">
                <div class="memo-step-title">1 · Memo type</div>
                <div class="memo-pill-group" id="typePills">
                    @foreach ($memoTypes as $type)
                        <button type="button"
                            class="memo-pill-btn {{ (string) $defaultTypeId === (string) $type->id ? 'active' : '' }}"
                            data-type-id="{{ $type->id }}"
                            data-type-name="{{ $type->type_name }}"
                            data-service-book="{{ $type->linked_to_service_book ? '1' : '0' }}">
                            {{ $type->type_name }}
                        </button>
                    @endforeach
                </div>
                <div class="conduct-result-meta mt-2" id="typeHint"></div>

                <div class="row g-3 mt-2">
                    <div class="col-md-4">
                        <label for="memoDate" class="conduct-label mb-1">Memo date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control conduct-field @error('memo_date') is-invalid @enderror"
                            id="memoDate" name="memo_date"
                            value="{{ old('memo_date', $isEdit && $memo->memo_date ? $memo->memo_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
                        @error('memo_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <!-- 2. Addressed To -->
            <div class="conduct-new-card">
                <div class="memo-step-title">2 · Addressed to</div>
                <div class="memo-pill-group mb-3" id="audPills">
                    <button type="button" class="memo-pill-btn {{ $defaultAudience === 'individual' ? 'active' : '' }}" data-aud="individual">Individual</button>
                    <button type="button" class="memo-pill-btn {{ $defaultAudience === 'department' ? 'active' : '' }}" data-aud="department">Department</button>
                    <button type="button" class="memo-pill-btn {{ $defaultAudience === 'company' ? 'active' : '' }}" data-aud="company">Company</button>
                    <button type="button" class="memo-pill-btn {{ $defaultAudience === 'all_employees' ? 'active' : '' }}" data-aud="all_employees">All employees</button>
                </div>

                <!-- Individual picker -->
                <div id="audIndividualWrap" style="{{ $defaultAudience === 'individual' ? '' : 'display:none;' }}">
                    <div class="memo-recip-chips" id="recipChips"></div>
                    <div class="conduct-search-box">
                        <i data-feather="search" style="width:16px;"></i>
                        <input type="search" class="form-control" id="empSearch" placeholder="Search by employee name or code..." autocomplete="off">
                    </div>
                    <div id="empResults" aria-live="polite"></div>
                </div>

                <!-- Department picker -->
                <div id="audDepartmentWrap" class="row g-3" style="{{ $defaultAudience === 'department' ? '' : 'display:none;' }}">
                    <div class="col-md-6">
                        <label for="departmentId" class="conduct-label mb-1">Select department <span class="text-danger">*</span></label>
                        <select class="form-select conduct-field" id="departmentId" name="department_id">
                            <option value="">Choose department...</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" {{ (string) $defaultDeptId === (string) $department->id ? 'selected' : '' }}>
                                    {{ $department->depart_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Company picker -->
                <div id="audCompanyWrap" class="row g-3" style="{{ $defaultAudience === 'company' ? '' : 'display:none;' }}">
                    <div class="col-md-6">
                        <label for="companyKey" class="conduct-label mb-1">Select company <span class="text-danger">*</span></label>
                        <select class="form-select conduct-field" id="companyKey" name="company_key">
                            <option value="">Choose company...</option>
                            @foreach (['BU' => 'Business Units', 'SBU' => 'Sub Business Units', 'BO' => 'Brand Offices'] as $companyType => $companyTypeLabel)
                                <optgroup label="{{ $companyTypeLabel }}">
                                    @foreach ($companies[$companyType] as $company)
                                        <option value="{{ $companyType }}:{{ $company['id'] }}" {{ (string) $defaultCompanyKey === ($companyType . ':' . $company['id']) ? 'selected' : '' }}>
                                            {{ $company['name'] }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('company_key')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="conduct-result-meta mt-2" id="reachText"></div>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label for="ccText" class="conduct-label mb-1">CC</label>
                        <input type="text" class="form-control conduct-field @error('cc_text') is-invalid @enderror"
                            id="ccText" name="cc_text" value="{{ old('cc_text', $isEdit ? $memo->cc_text : 'Line Manager') }}"
                            placeholder="e.g. Line Manager, Department Head">
                        @error('cc_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <!-- 3. Content -->
            <div class="conduct-new-card">
                <div class="memo-step-title">3 · Content</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="memoTemplateId" class="conduct-label mb-1">Start from template</label>
                        <select class="form-select conduct-field" id="memoTemplateId" name="memo_template_id">
                            <option value="">Blank</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="memoSubject" class="conduct-label mb-1">Subject <span class="text-danger">*</span></label>
                        <input type="text" class="form-control conduct-field @error('subject') is-invalid @enderror"
                            id="memoSubject" name="subject" value="{{ old('subject', $isEdit ? $memo->subject : '') }}" required>
                        @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="memoSubjectBn" class="conduct-label mb-0">Subject (Bangla)</label>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="translateSubjectBtn">
                                Translate to Bangla
                            </button>
                        </div>
                        <input type="text" class="form-control conduct-field @error('subject_bn') is-invalid @enderror"
                            id="memoSubjectBn" name="subject_bn" value="{{ old('subject_bn', $isEdit ? $memo->subject_bn : '') }}">
                        @error('subject_bn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="text-danger small mt-1 d-none" id="translateSubjectError"></div>
                    </div>
                    <div class="col-12">
                        <label for="memoBodyEditor" class="conduct-label mb-1">Body <span class="text-danger">*</span></label>
                        <div class="memo-editor @error('body') border-danger @enderror" id="memoBodyWrap">
                            <div class="memo-editor-toolbar">
                                <button type="button" title="Bold" data-cmd="bold"><b>B</b></button>
                                <button type="button" title="Italic" data-cmd="italic"><i>I</i></button>
                                <button type="button" title="Numbered list" data-cmd="insertOrderedList">1. List</button>
                                <button type="button" title="Bulleted list" data-cmd="insertUnorderedList">&bull; List</button>
                                <select class="memo-insert-field form-select form-select-sm border-0 bg-transparent fw-semibold text-primary w-auto">
                                    <option value="">+ Insert field</option>
                                    <option value="{employee_name}">{employee_name}</option>
                                    <option value="{employee_id}">{employee_id}</option>
                                    <option value="{designation}">{designation}</option>
                                    <option value="{department}">{department}</option>
                                </select>
                            </div>
                            <div id="memoBodyEditor" class="memo-editor-surface" role="textbox" aria-multiline="true" aria-label="Memo body"></div>
                            <textarea class="d-none" id="memoBody" name="body">{{ old('body', $isEdit ? $memo->body : '') }}</textarea>
                        </div>
                        @error('body')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        <div class="conduct-result-meta mt-1">Fields such as {employee_name} fill in per recipient when the memo is issued.</div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="memoBodyBnEditor" class="conduct-label mb-0">Body (Bangla)</label>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="translateBodyBtn">
                                Translate to Bangla
                            </button>
                        </div>
                        <div class="memo-editor @error('body_bn') border-danger @enderror" id="memoBodyBnWrap">
                            <div class="memo-editor-toolbar">
                                <button type="button" title="Bold" data-cmd="bold"><b>B</b></button>
                                <button type="button" title="Italic" data-cmd="italic"><i>I</i></button>
                                <button type="button" title="Numbered list" data-cmd="insertOrderedList">1. List</button>
                                <button type="button" title="Bulleted list" data-cmd="insertUnorderedList">&bull; List</button>
                                <select class="memo-insert-field form-select form-select-sm border-0 bg-transparent fw-semibold text-primary w-auto">
                                    <option value="">+ Insert field</option>
                                    <option value="{employee_name}">{employee_name}</option>
                                    <option value="{employee_id}">{employee_id}</option>
                                    <option value="{designation}">{designation}</option>
                                    <option value="{department}">{department}</option>
                                </select>
                            </div>
                            <div id="memoBodyBnEditor" class="memo-editor-surface" role="textbox" aria-multiline="true" aria-label="Memo body Bangla"></div>
                            <textarea class="d-none" id="memoBodyBn" name="body_bn">{{ old('body_bn', $isEdit ? $memo->body_bn : '') }}</textarea>
                        </div>
                        @error('body_bn')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        <div class="text-danger small mt-1 d-none" id="translateBodyError"></div>
                    </div>
                </div>
            </div>

            <!-- 4. Options & Approval -->
            <div class="conduct-new-card">
                <div class="memo-step-title">4 · Options &amp; approval</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="optAck" name="require_acknowledgement"
                                {{ old('require_acknowledgement', $isEdit ? $memo->require_acknowledgement : true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="optAck">Require acknowledgement</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="optConf" name="is_confidential"
                                {{ old('is_confidential', $isEdit ? $memo->is_confidential : false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="optConf">Mark confidential</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="optNotify" name="notify_portal_email"
                                {{ old('notify_portal_email', $isEdit ? $memo->notify_portal_email : true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="optNotify">Notify by portal and email</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="optSb" name="post_to_service_book"
                                {{ old('post_to_service_book', $isEdit ? $memo->post_to_service_book : false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="optSb">Post entry to Service Book</label>
                        </div>
                    </div>

                    <div class="col-md-4" id="replyDueWrap" style="display:none;">
                        <label for="replyDueDate" class="conduct-label mb-1">Written reply due by</label>
                        <input type="date" class="form-control conduct-field @error('reply_due_date') is-invalid @enderror"
                            id="replyDueDate" name="reply_due_date"
                            value="{{ old('reply_due_date', $isEdit && $memo->reply_due_date ? $memo->reply_due_date->format('Y-m-d') : '') }}">
                        @error('reply_due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="memo-chain" id="approvalChain"></div>

                <div class="conduct-form-actions">
                    <a href="{{ route('pim.memo.index', ['layout' => 'side-menu']) }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="button" class="btn btn-outline-primary" id="saveDraftBtn">
                        <i data-feather="save" style="width:16px;" class="me-1"></i> {{ $isEdit ? 'Update Draft' : 'Save Draft' }}
                    </button>
                    <button type="button" class="btn btn-success" id="submitApprovalBtn">
                        <i data-feather="send" style="width:16px;" class="me-1"></i> Submit for Approval
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script>
        if (window.CKEDITOR) {
            CKEDITOR.disableAutoInline = true;
        }
        $(function () {
            if (window.CKEDITOR) {
                CKEDITOR.disableAutoInline = true;
                if (CKEDITOR.instances && CKEDITOR.instances.memoBodyEditor) {
                    CKEDITOR.instances.memoBodyEditor.destroy(true);
                }
            }
            var isEdit = {{ $isEdit ? 'true' : 'false' }};
            var templates = @json($templates);
            var departmentCounts = @json($departmentCounts);
            var companyCounts = @json($companyCounts);
            var allEmployeesCount = {{ (int) $allEmployeesCount }};
            var selectedRecipients = @json($initialRecipients);
            var currentTemplateId = "{{ $defaultTemplateId }}";
            var preparedByName = @json(auth()->user()->name ?? 'HR Executive');

            var typeHints = {
                'Notice': 'General instruction to staff.',
                'Circular': 'Policy or schedule for a group or everyone.',
                'Office Order': 'Posting, transfer or duty assignment.',
                'Show Cause': 'Asks the employee to explain in writing. Adds a reply date.',
                'Warning': 'Formal warning. Recorded in the Service Book.',
                'Appreciation': 'Recognition for good work.'
            };

            var searchResults = {};
            var searchTimer = null;

            function escapeHtml(value) {
                return $('<div>').text(value == null ? '' : String(value)).html();
            }

            function activeTypeBtn() {
                return $('#typePills .memo-pill-btn.active');
            }

            function activeTypeName() {
                return activeTypeBtn().data('type-name') || '';
            }

            function isIndividualOnlyType(typeName) {
                return typeName === 'Show Cause' || typeName === 'Warning';
            }

            function populateTemplates(typeId, preserveSelection) {
                var $tpl = $('#memoTemplateId');
                var prev = preserveSelection ? currentTemplateId : '';
                $tpl.empty().append('<option value="">Blank</option>');

                templates.forEach(function (tpl) {
                    if (String(tpl.memo_type_id) === String(typeId)) {
                        $tpl.append(
                            $('<option>', {
                                value: tpl.id,
                                text: tpl.name
                            })
                        );
                    }
                });

                if (prev) {
                    $tpl.val(String(prev));
                }
            }

            function applyTypeState(applyDefaults) {
                var $btn = activeTypeBtn();
                var typeId = $btn.data('type-id') || '';
                var typeName = $btn.data('type-name') || '';
                var linkedSb = String($btn.data('service-book')) === '1';

                $('#memoTypeId').val(typeId);
                $('#typeHint').text(typeHints[typeName] || '');

                var isShowCause = typeName === 'Show Cause';
                $('#replyDueWrap').toggle(isShowCause);

                var chainHtml = '<b >Approval chain:</b>' +
                    '<span class="memo-chain-step">Prepared · ' + escapeHtml(preparedByName) + '</span> → ' +
                    (isShowCause ? '<span class="memo-chain-step">Review · Line Manager</span> → ' : '') +
                    '<span class="memo-chain-step">Approve · Head of HR</span>';
                $('#approvalChain').html(chainHtml);

                if (applyDefaults) {
                    var isDisc = isIndividualOnlyType(typeName);
                    $('#optConf').prop('checked', isDisc);
                    $('#optSb').prop('checked', linkedSb || isDisc || typeName === 'Office Order');

                    if (isDisc && $('#audienceType').val() !== 'individual') {
                        setAudience('individual');
                    }
                }

                populateTemplates(typeId, !applyDefaults);
            }

            function setAudience(aud) {
                $('#audienceType').val(aud);
                $('#audPills .memo-pill-btn').removeClass('active');
                $('#audPills .memo-pill-btn[data-aud="' + aud + '"]').addClass('active');

                $('#audIndividualWrap').toggle(aud === 'individual');
                $('#audDepartmentWrap').toggle(aud === 'department');
                $('#audCompanyWrap').toggle(aud === 'company');
                updateReachText();
            }

            function renderRecipientChips() {
                var chipsHtml = '';
                var hiddenHtml = '';

                selectedRecipients.forEach(function (emp) {
                    var label = emp.full_name + (emp.emp_code ? ' · ' + emp.emp_code : '');
                    chipsHtml += '<span class="memo-recip-chip">' +
                        escapeHtml(label) +
                        '<button type="button" class="remove-recip-btn" data-id="' + escapeHtml(emp.id) + '" aria-label="Remove">&times;</button>' +
                        '</span>';
                    hiddenHtml += '<input type="hidden" name="recipient_emp_ids[]" value="' + escapeHtml(emp.id) + '">';
                });

                $('#recipChips').html(chipsHtml);
                $('#recipientHiddenInputs').html(hiddenHtml);
                updateReachText();
            }

            function updateReachText() {
                var aud = $('#audienceType').val();
                var count = 0;

                if (aud === 'individual') {
                    count = selectedRecipients.length;
                } else if (aud === 'department') {
                    var deptId = $('#departmentId').val();
                    count = deptId ? (parseInt(departmentCounts[deptId] || 0, 10)) : 0;
                } else if (aud === 'company') {
                    var companyKey = $('#companyKey').val();
                    count = companyKey ? (parseInt(companyCounts[companyKey] || 0, 10)) : 0;
                } else if (aud === 'all_employees') {
                    count = allEmployeesCount;
                }

                $('#reachText').text('Will be sent to ' + count.toLocaleString() + ' employee' + (count === 1 ? '' : 's') + '.');
            }

            function photoUrl(employee) {
                var fallback = employee.gender === 'Female'
                    ? "{{ asset('resources/images/appimages/female.svg') }}"
                    : "{{ asset('resources/images/appimages/man.png') }}";
                if (!employee.image_path) return fallback;
                if (/^https?:\/\//i.test(employee.image_path) || employee.image_path.indexOf('/') === 0) {
                    return employee.image_path;
                }
                return "{{ asset('') }}" + 'public/' + employee.image_path.replace(/^\/+/, '');
            }

            function renderResults(employees) {
                searchResults = {};
                if (!employees.length) {
                    $('#empResults').html('<div class="conduct-no-results">No active employees found.</div>');
                    return;
                }

                var html = '';
                employees.forEach(function (employee) {
                    searchResults[String(employee.id)] = employee;
                    var fallback = employee.gender === 'Female'
                        ? "{{ asset('resources/images/appimages/female.svg') }}"
                        : "{{ asset('resources/images/appimages/man.png') }}";
                    html += '<button type="button" class="conduct-result" data-employee-id="' + escapeHtml(employee.id) + '">' +
                        '<img class="conduct-avatar rounded-circle border" src="' + escapeHtml(photoUrl(employee)) + '" alt="" ' +
                            'onerror="this.onerror=null;this.src=\'' + escapeHtml(fallback) + '\';">' +
                        '<span><span class="d-block fw-semibold">' + escapeHtml(employee.full_name) + '</span>' +
                            '<span class="conduct-result-meta">' + escapeHtml(employee.emp_code || '') + '</span>' +
                            '<span class="conduct-result-meta d-block">' + escapeHtml([employee.designation_name, employee.department_name].filter(Boolean).join(' · ')) + '</span>' +
                            '<span class="conduct-result-meta d-block">' + escapeHtml(employee.company_name || '') + '</span></span>' +
                    '</button>';
                });
                $('#empResults').html(html);
            }

            function createRichEditor(wrapSelector, editorId, textareaId) {
                var $wrap = $(wrapSelector);
                var editorEl = document.getElementById(editorId);
                var $textarea = $('#' + textareaId);
                var savedRange = null;

                if (window.CKEDITOR && CKEDITOR.instances && CKEDITOR.instances[editorId]) {
                    CKEDITOR.instances[editorId].destroy(true);
                }
                editorEl.setAttribute('contenteditable', 'true');

                function saveSelection() {
                    var sel = window.getSelection();
                    if (!sel || sel.rangeCount === 0) return;
                    var range = sel.getRangeAt(0);
                    if (editorEl.contains(range.commonAncestorContainer)) {
                        savedRange = range.cloneRange();
                    }
                }

                function restoreSelection() {
                    editorEl.focus();
                    if (!savedRange) return;
                    var sel = window.getSelection();
                    sel.removeAllRanges();
                    sel.addRange(savedRange);
                }

                function syncToTextarea() {
                    var text = (editorEl.textContent || '').replace(/\u00A0/g, ' ').trim();
                    var hasHtml = editorEl.innerHTML.trim() !== '' && (text !== '' || /<(ol|ul|li|b|strong|i|em)/i.test(editorEl.innerHTML));
                    $textarea.val(hasHtml ? editorEl.innerHTML : '');
                }

                function setContent(raw) {
                    var val = raw == null ? '' : String(raw);
                    if (/<[a-z][\s\S]*>/i.test(val)) {
                        editorEl.innerHTML = val;
                    } else {
                        editorEl.innerHTML = escapeHtml(val).replace(/\r?\n/g, '<br>');
                    }
                    syncToTextarea();
                }

                function updateToolbarState() {
                    $wrap.find('[data-cmd]').each(function () {
                        var cmd = $(this).data('cmd');
                        var active = false;
                        try {
                            active = document.queryCommandState(cmd);
                        } catch (e) {
                            active = false;
                        }
                        $(this).toggleClass('active', !!active);
                    });
                }

                function insertAtCursor(text) {
                    restoreSelection();
                    if (!document.execCommand('insertText', false, text)) {
                        editorEl.innerHTML += escapeHtml(text);
                    }
                    saveSelection();
                    syncToTextarea();
                }

                $(editorEl).on('input keyup mouseup focus', function () {
                    saveSelection();
                    syncToTextarea();
                    updateToolbarState();
                });

                $wrap.find('.memo-editor-toolbar button[data-cmd]').on('mousedown', function (e) {
                    e.preventDefault();
                    var cmd = $(this).data('cmd');
                    restoreSelection();
                    document.execCommand(cmd, false, null);
                    saveSelection();
                    syncToTextarea();
                    updateToolbarState();
                });

                $wrap.find('.memo-insert-field').on('change', function () {
                    var val = $(this).val();
                    if (val) {
                        insertAtCursor(val);
                        $(this).val('');
                    }
                });

                setContent($textarea.val());

                return {
                    el: editorEl,
                    sync: syncToTextarea,
                    setContent: setContent,
                    getPlainText: function () {
                        return (editorEl.innerText || editorEl.textContent || '').trim();
                    }
                };
            }

            var enBodyEditor = createRichEditor('#memoBodyWrap', 'memoBodyEditor', 'memoBody');
            var bnBodyEditor = createRichEditor('#memoBodyBnWrap', 'memoBodyBnEditor', 'memoBodyBn');

            $('#typePills').on('click', '.memo-pill-btn', function () {
                $('#typePills .memo-pill-btn').removeClass('active');
                $(this).addClass('active');
                applyTypeState(true);
            });

            $('#audPills').on('click', '.memo-pill-btn', function () {
                var aud = $(this).data('aud');
                var typeName = activeTypeName();
                // if (isIndividualOnlyType(typeName) && aud !== 'individual') {
                //     alert(typeName + ' memos can only be addressed to an individual employee.');
                //     return;
                // }
                setAudience(aud);
            });

            $('#departmentId, #companyKey').on('change', updateReachText);

            $('#memoTemplateId').on('change', function () {
                var tplId = $(this).val();
                if (!tplId) {
                    return;
                }
                var found = templates.find(function (t) { return String(t.id) === String(tplId); });
                if (found) {
                    $('#memoSubject').val(found.subject || '');
                    enBodyEditor.setContent(found.body || '');
                }
            });

            $('#empSearch').on('input', function () {
                var query = $(this).val().trim();
                clearTimeout(searchTimer);
                if (query.length < 2) {
                    $('#empResults').empty();
                    return;
                }

                searchTimer = setTimeout(function () {
                    $('#empResults').html('<div class="conduct-loading"><i class="fa fa-spinner fa-spin"></i> Searching...</div>');
                    $.getJSON('{{ route("pim.memo.search-employee") }}', { q: query })
                        .done(renderResults)
                        .fail(function () {
                            $('#empResults').html('<div class="conduct-no-results text-danger">Could not search employees. Please try again.</div>');
                        });
                }, 250);
            });

            $(document).on('click', '.conduct-result', function () {
                var emp = searchResults[String($(this).data('employee-id'))];
                if (!emp) return;

                var exists = selectedRecipients.some(function (r) { return String(r.id) === String(emp.id); });
                if (!exists) {
                    selectedRecipients.push(emp);
                    renderRecipientChips();
                }
                $('#empSearch').val('');
                $('#empResults').empty();
            });

            $(document).on('click', '.remove-recip-btn', function () {
                var id = String($(this).data('id'));
                selectedRecipients = selectedRecipients.filter(function (r) { return String(r.id) !== id; });
                renderRecipientChips();
            });

            function translateField($btn, $error, text, emptyMessage, onSuccess) {
                $error.addClass('d-none').text('');

                if (!text) {
                    $error.removeClass('d-none').text(emptyMessage);
                    return;
                }

                var originalHtml = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Translating...');

                $.ajax({
                    url: '{{ route("pim.memo.translate") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        text: text
                    }
                }).done(function (res) {
                    if (res && typeof res.translated === 'string') {
                        onSuccess(res.translated);
                    } else {
                        $error.removeClass('d-none').text('No translation returned. Please try again.');
                    }
                }).fail(function () {
                    $error.removeClass('d-none').text('Could not translate text. Please try again.');
                }).always(function () {
                    $btn.prop('disabled', false).html(originalHtml);
                });
            }

            $('#translateSubjectBtn').on('click', function () {
                var text = $('#memoSubject').val().trim();
                translateField(
                    $(this),
                    $('#translateSubjectError'),
                    text,
                    'Please enter a subject first.',
                    function (translated) { $('#memoSubjectBn').val(translated); }
                );
                if (!text) $('#memoSubject').trigger('focus');
            });

            $('#translateBodyBtn').on('click', function () {
                var text = enBodyEditor.getPlainText();
                translateField(
                    $(this),
                    $('#translateBodyError'),
                    text,
                    'Please enter a memo body first.',
                    function (translated) { bnBodyEditor.setContent(translated); }
                );
                if (!text) enBodyEditor.el.focus();
            });

            function submitWithAction(action) {
                enBodyEditor.sync();
                bnBodyEditor.sync();
                if (!$('#memoBody').val().trim()) {
                    alert('Please enter the memo body.');
                    enBodyEditor.el.focus();
                    return;
                }
                $('#submitAction').val(action);
                $('#memoForm').trigger('submit');
            }

            $('#saveDraftBtn').on('click', function () {
                submitWithAction('draft');
            });

            $('#submitApprovalBtn').on('click', function () {
                submitWithAction('submit');
            });

            if ($.fn.select2) {
                $('#departmentId').select2({ placeholder: 'Choose department...', allowClear: true, width: '100%' });
                $('#companyKey').select2({ placeholder: 'Choose company...', allowClear: true, width: '100%' });
            }

            applyTypeState(!isEdit && !{{ old('memo_type_id') ? 'true' : 'false' }});
            renderRecipientChips();
            setAudience($('#audienceType').val());

            if (typeof feather !== 'undefined') feather.replace();
        });
    </script>
@endsection
