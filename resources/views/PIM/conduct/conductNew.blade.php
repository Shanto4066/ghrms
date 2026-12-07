@extends('../layout/' . $layout)
@php $isEdit = isset($conduct); @endphp
@section('subhead')
    <title>{{ $isEdit ? 'Edit Employee Conduct Record' : 'Add Employee Conduct Record' }}</title>
    <style>
        .conduct-new-container { padding: 15px; }
        .conduct-new-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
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
        #empResults { margin-top: 8px; }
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
        .conduct-selected { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
        .conduct-selected-info { flex: 1 1 240px; }
        .conduct-label { font-size: 13px; font-weight: 600; color: #475569; }
        .conduct-field { border-radius: 8px; }
        .conduct-form-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; }
        .conduct-loading, .conduct-no-results { padding: 12px; color: #64748b; font-size: 13px; }
        @media (max-width: 767.98px) { .conduct-new-container { padding: 8px; } .conduct-new-card { padding: 14px; } }
    </style>
@endsection

@section('subcontent')
    <div class="conduct-new-container">
        <div class="intro-y d-flex flex-column flex-sm-row align-items-center mb-4">
            <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">{{ $isEdit ? 'Edit Employee Conduct Record' : 'Add Employee Conduct Record' }}</h2>
            <a href="{{ route('pim.conduct.index', ['layout' => 'side-menu']) }}" class="btn btn-outline-secondary mt-2 mt-sm-0">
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

        <div class="conduct-new-card" id="empPickCard" style="{{ !empty($selectedEmployee) ? 'display:none;' : '' }}">
            <label for="empSearch" class="conduct-label d-block mb-2">Search employee</label>
            <div class="conduct-search-box">
                <i data-feather="search" style="width:16px;"></i>
                <input type="search" class="form-control" id="empSearch" placeholder="Search by employee name or code" autocomplete="off">
            </div>
            <div id="empResults" aria-live="polite"></div>
        </div>

        <div class="conduct-new-card" id="empInfoCard" style="{{ !empty($selectedEmployee) ? '' : 'display:none;' }}">
            <div class="conduct-selected" id="empInfo"></div>
        </div>

        <form method="POST" action="{{ $isEdit ? route('pim.conduct.update', $conduct->id) : route('pim.conduct.store') }}" id="conductForm">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif
            <input type="hidden" name="emp_id" id="empId" value="{{ old('emp_id', $selectedEmployee['id'] ?? '') }}">

            <div class="conduct-new-card" id="conductFieldsCard" style="{{ !empty($selectedEmployee) ? '' : 'display:none;' }}">
                <h5 class="mb-3" style="font-weight:600;">Conduct details</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="conductDate" class="conduct-label mb-1">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control conduct-field @error('conduct_date') is-invalid @enderror"
                            id="conductDate" name="conduct_date" value="{{ old('conduct_date', $isEdit ? $conduct->conduct_date?->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
                        @error('conduct_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="conductNote" class="conduct-label mb-1">Conduct note <span class="text-danger">*</span></label>
                        <textarea class="form-control conduct-field @error('conduct_note') is-invalid @enderror" id="conductNote"
                            name="conduct_note" rows="4" required>{{ old('conduct_note', $isEdit ? $conduct->conduct_note : '') }}</textarea>
                        @error('conduct_note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <!-- <div class="col-12">
                        <label for="conductNoteBn" class="conduct-label mb-1">Conduct note (Bangla)</label>
                        <textarea class="form-control conduct-field @error('conduct_note_bn') is-invalid @enderror" id="conductNoteBn"
                            name="conduct_note_bn" rows="4">{{ old('conduct_note_bn', $isEdit ? $conduct->conduct_note_bn : '') }}</textarea>
                        @error('conduct_note_bn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div> -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="conductNoteBn" class="conduct-label mb-0">Conduct note (Bangla)</label>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="translateNoteBtn">
                                Translate to Bangla
                            </button>
                        </div>
                        <textarea class="form-control conduct-field @error('conduct_note_bn') is-invalid @enderror" id="conductNoteBn"
                            name="conduct_note_bn" rows="4">{{ old('conduct_note_bn', $isEdit ? $conduct->conduct_note_bn : '') }}</textarea>
                        @error('conduct_note_bn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="text-danger small mt-1 d-none" id="translateNoteError"></div>
                    </div>
                </div>

                <div class="conduct-form-actions">
                    <a href="{{ route('pim.conduct.index', ['layout' => 'side-menu']) }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-success" id="saveConductBtn" {{ !empty($selectedEmployee) ? '' : 'disabled' }}>
                        <i data-feather="save" style="width:16px;" class="me-1"></i> {{ $isEdit ? 'Update Conduct' : 'Save Conduct' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script>
        $(function () {
            var selectedEmployee = @json($selectedEmployee ?? null);
            var isEditMode = {{ isset($conduct) ? 'true' : 'false' }};
            var searchResults = {};
            var searchTimer = null;

            function escapeHtml(value) {
                return $('<div>').text(value == null ? '' : String(value)).html();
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

            function renderEmployeeCard(employee) {
                if (!employee) return;
                var image = escapeHtml(photoUrl(employee));
                var fallback = employee.gender === 'Female'
                    ? "{{ asset('resources/images/appimages/female.svg') }}"
                    : "{{ asset('resources/images/appimages/man.png') }}";

                $('#empInfo').html(
                    '<img class="conduct-avatar rounded-circle border" src="' + image + '" alt="' + escapeHtml(employee.full_name) +
                    '" onerror="this.onerror=null;this.src=\'' + escapeHtml(fallback) + '\';">' +
                    '<div class="conduct-selected-info">' +
                        '<div class="fw-semibold" style="font-size:17px;">' + escapeHtml(employee.full_name) + '</div>' +
                        '<div class="conduct-result-meta">' + escapeHtml(employee.emp_code || '') + '</div>' +
                        '<div class="conduct-result-meta">' + escapeHtml([employee.designation_name || employee.designation, employee.department_name || employee.department].filter(Boolean).join(' · ')) + '</div>' +
                        '<div class="conduct-result-meta">' + escapeHtml(employee.company_name || '') + '</div>' +
                    '</div>' +
                    (isEditMode ? '' : '<button type="button" class="btn btn-outline-secondary btn-sm" id="changeEmployeeBtn">Change employee</button>')
                );
                $('#empId').val(employee.id);
                $('#empPickCard').hide();
                $('#empInfoCard, #conductFieldsCard').show();
                $('#saveConductBtn').prop('disabled', false);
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
                            '<span class="conduct-result-meta d-block">' + escapeHtml([employee.designation_name || employee.designation, employee.department_name || employee.department].filter(Boolean).join(' · ')) + '</span>' +
                            '<span class="conduct-result-meta d-block">' + escapeHtml(employee.company_name || '') + '</span></span>' +
                    '</button>';
                });
                $('#empResults').html(html);
            }

            function searchEmployees() {
                var query = $('#empSearch').val().trim();
                clearTimeout(searchTimer);
                if (query.length < 2) {
                    $('#empResults').empty();
                    return;
                }

                searchTimer = setTimeout(function () {
                    $('#empResults').html('<div class="conduct-loading"><i class="fa fa-spinner fa-spin"></i> Searching...</div>');
                    $.getJSON('{{ route("pim.conduct.search-employee") }}', { q: query })
                        .done(renderResults)
                        .fail(function () {
                            $('#empResults').html('<div class="conduct-no-results text-danger">Could not search employees. Please try again.</div>');
                        });
                }, 250);
            }

            $('#empSearch').on('input', searchEmployees);

            $(document).on('click', '.conduct-result', function () {
                selectedEmployee = searchResults[String($(this).data('employee-id'))];
                renderEmployeeCard(selectedEmployee);
            });

            $(document).on('click', '#changeEmployeeBtn', function () {
                selectedEmployee = null;
                $('#empId').val('');
                $('#empInfo').empty();
                $('#empInfoCard, #conductFieldsCard').hide();
                $('#empPickCard').show();
                $('#empSearch').val('').trigger('focus');
                $('#empResults').empty();
                $('#saveConductBtn').prop('disabled', true);
            });

            if (selectedEmployee) {
                renderEmployeeCard(selectedEmployee);
            }

            if (typeof feather !== 'undefined') feather.replace();

            $('#translateNoteBtn').on('click', function () {
                var $btn = $(this);
                var $error = $('#translateNoteError');
                var text = $('#conductNote').val().trim();

                $error.addClass('d-none').text('');

                if (!text) {
                    $error.removeClass('d-none').text('Please enter a conduct note first.');
                    $('#conductNote').trigger('focus');
                    return;
                }

                var originalHtml = $btn.html();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Translating...');

                $.ajax({
                    url: '{{ route("pim.conduct.translate-note") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        text: text
                    }
                }).done(function (res) {
                    if (res && typeof res.translated === 'string') {
                        $('#conductNoteBn').val(res.translated);
                    } else {
                        $error.removeClass('d-none').text('No translation returned. Please try again.');
                    }
                }).fail(function () {
                    $error.removeClass('d-none').text('Could not translate note. Please try again.');
                }).always(function () {
                    $btn.prop('disabled', false).html(originalHtml);
                });
            });
        });
    </script>
@endsection
