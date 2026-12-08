@extends('../layout/' . $layout)

@section('subhead')
    <title>Memo Types</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Memo Types</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button type="button" onclick="newMemoType()" class="btn-hover-sm color-5 hvr-grow">
                <i data-feather="plus" class="w-6 h-6"></i> New
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div>Please correct the following errors:</div>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div id="memo_type_modal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="memoTypeForm" method="POST" action="{{ route('memo-type.store', ['layout' => 'side-menu']) }}">
                    @csrf
                    <div class="modal-header">
                        <i data-feather="file-text" class="w-5 h-5 me-2"></i>
                        <h2 id="memoTypeModalTitle" class="fw-medium fs-base me-auto">{{ old('id') ? 'Edit Memo Type' : 'New Memo Type' }}</h2>
                    </div>

                    <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">
                        <input type="hidden" name="id" id="memo_type_id" value="{{ old('id') }}">

                        <div class="g-col-12">
                            <label for="type_name" class="form-label">Type Name</label>
                            <input type="text" class="form-control" name="type_name" id="type_name"
                                placeholder="Enter memo type name" value="{{ old('type_name') }}" required maxlength="255">
                            @error('type_name')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="g-col-12">
                            <label for="type_name_bn" class="form-label">Bangla Type Name</label>
                            <input type="text" class="form-control" name="type_name_bn" id="type_name_bn"
                                placeholder="বাংলায় মেমোর ধরন লিখুন" value="{{ old('type_name_bn') }}" maxlength="255">
                            @error('type_name_bn')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="g-col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch"
                                    name="linked_to_service_book" id="linked_to_service_book" value="1"
                                    {{ old('linked_to_service_book') ? 'checked' : '' }}>
                                <label class="form-check-label" for="linked_to_service_book">Linked to Service Book</label>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer text-end mt-5">
                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-3">Cancel</button>
                        <button type="submit" form="memoTypeForm" class="btn-hover-sm color-5 hvr-grow">
                            <i data-feather="save" class="w-5 h-5"></i> Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="box p-5">
        <table class="table table-hover table-striped" style="width:100%" id="EntryTable">
            <thead>
                <tr class="intro-y">
                    <th class="text-center">Sn#</th>
                    <th>Type Name</th>
                    <!-- <th>Bangla Type Name</th> -->
                    <th class="text-center">Linked to Service Book</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Created By</th>
                    <th class="text-center">Updated By</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($memoTypes as $memoType)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td>
                            <div class="fw-medium">{{ $memoType->type_name }}</div>
                            @if (!empty($memoType->type_name_bn))
                                <div class="text-muted fs-xs">{{ $memoType->type_name_bn }}</div>
                            @endif
                        </td>
                        <!-- <td>{{ $memoType->type_name_bn ?: '—' }}</td> -->
                        <td class="text-center">{{ $memoType->linked_to_service_book ? 'Yes' : 'No' }}</td>
                        <td class="text-center">
                            <form method="POST" action="{{ route('memo-type.status', ['memoType' => $memoType->id, 'layout' => 'side-menu']) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $memoType->status ? 0 : 1 }}">
                                <div class="form-check form-switch d-inline-block">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                        aria-label="{{ $memoType->status ? 'Deactivate' : 'Activate' }} {{ $memoType->type_name }}"
                                        {{ $memoType->status ? 'checked' : '' }} onchange="this.form.submit()">
                                </div>
                            </form>
                        </td>
                        <!-- <td class="text-center">{{ $memoType->created_at?->format('d-M-Y h:i A') ?? '—' }}</td> -->
                         <td class="text-center">
                            <div>{{ $memoType->createdBy?->name ?? '—' }}</div>
                            <small class="text-muted">
                                {{ $memoType->created_at?->format('d-M-Y h:i A') ?? '—' }}
                            </small>
                        </td>
                        <td class="text-center">
                            <div>{{ $memoType->updatedBy?->name ?? '—' }}</div>
                            <small class="text-muted">
                                {{ $memoType->updated_by ? $memoType->updated_at?->format('d-M-Y h:i A') : '' }}
                            </small>
                        </td>
                        <td class="text-center">
                            <div class="memo-type-actions"
                                data-id="{{ $memoType->id }}"
                                data-name="{{ $memoType->type_name }}"
                                data-name-bn="{{ $memoType->type_name_bn }}"
                                data-linked="{{ $memoType->linked_to_service_book ? 1 : 0 }}">
                            </div>
                        </td>
                    </tr>
                @empty
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@section('script')
    <script src="{{ asset('/resources/js/avro-v1.1.4.min.js') }}"></script>
    <script src="{{ asset('/resources/js/bangla-transliteration.js') }}"></script>
    <script>
        function showMemoTypeModal() {
            const modal = document.getElementById('memo_type_modal');
            if (window.bootstrap && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modal).show();
            } else {
                $('#memo_type_modal').modal('show');
            }
        }

        function newMemoType() {
            document.getElementById('memoTypeForm').reset();
            document.getElementById('memo_type_id').value = '';
            document.getElementById('memoTypeModalTitle').textContent = 'New Memo Type';
            showMemoTypeModal();
        }

        document.querySelectorAll('[data-edit-memo-type]').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('memo_type_id').value = this.dataset.id;
                document.getElementById('type_name').value = this.dataset.name;
                document.getElementById('type_name_bn').value = this.dataset.nameBn || '';
                document.getElementById('linked_to_service_book').checked = this.dataset.linked === '1';
                document.getElementById('memoTypeModalTitle').textContent = 'Edit Memo Type';
                showMemoTypeModal();
            });
        });

        $(document).ready(function () {
            // Keep the Bangla type name in sync while entering the English name.
            bindAutoTransliteration('#type_name', '#type_name_bn');

            // Allow direct Bangla typing with transliteration suggestions.
            attachBanglaInputSuggestions('#type_name_bn');

            document.querySelectorAll('.memo-type-actions').forEach(function (container) {
                const id = container.dataset.id;

                container.innerHTML = ActionButton.group([
                    {
                        type: 'edit',
                        href: 'javascript:;',
                        tooltip: 'Edit Memo Type',
                        className: 'js-memo-type-edit',
                        attr: `data-id="${id}"`
                    },
                    
                ]);

                if (window.initTooltips) {
                    window.initTooltips(container);
                }
            });

            if ($.fn.DataTable) {
                $('#EntryTable').DataTable({
                    responsive: true,
                    lengthChange: true,
                    autoWidth: false,
                    pageLength: 10,
                    ordering: false,
                    language: { emptyTable: 'No memo types have been added.' },
                    columnDefs: [{ orderable: false, targets: [4, 6] }],
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']]
                });
            }

            $(document).on('click', '.js-memo-type-edit', function (event) {
                event.preventDefault();

                const rowActions = this.closest('.memo-type-actions');

                document.getElementById('memo_type_id').value = rowActions.dataset.id;
                document.getElementById('type_name').value = rowActions.dataset.name;
                document.getElementById('type_name_bn').value = rowActions.dataset.nameBn || '';
                document.getElementById('linked_to_service_book').checked =
                    rowActions.dataset.linked === '1';
                document.getElementById('memoTypeModalTitle').textContent = 'Edit Memo Type';

                showMemoTypeModal();
            });
        });

        @if ($errors->any())
            showMemoTypeModal();
        @endif
    </script>
@endsection
