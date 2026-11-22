<style>
    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 2px solid transparent;
        background: transparent;
        margin: 0 1px;
        font-size: 12px;
        transition: background 0.2s, border-color 0.2s;
        text-decoration: none;
    }

    .action-btn-edit {
        border-color: #1cc88a;
        color: #1cc88a;
    }

    .action-btn-delete {
        border-color: #f6c23e;
        color: #f6c23e;
    }
    .action-btn-status {
    border-color: #3b82f6;
    color: #3b82f6;
    }
    .action-btn-status:hover {
        background: #3b82f6;
        color: #fff;
    }
</style>
{{-- List View for Company Level --}}
<div class="intro-y g-col-12">
    <div class="box">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fs-base fw-bold text-gray-700 m-0">All Companies</h3>
                <button type="button" class="btn btn-sm btn-primary" onclick="openAddCompanyModal()">
                    <i class="fa-solid fa-plus me-1"></i> New Company
                </button>
            </div>
            <div class="table-responsive">
                <table id="buLevelListTable"
                    class="table border table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Company Name</th>
                            <th>Company Type</th>
                            <th>Parent</th>
                            <th>Short Code</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $sl = 1; @endphp

                        {{-- BU Level Companies --}}
                        @foreach ($company_bu_levels as $company_bu_level)
                            <tr>
                                <td>{{ $sl++ }}</td>
                                <!-- <td>{{ $company_bu_level->bu_name }}</td> -->
                                 <td>
                                    <div class="fw-medium">{{ $company_bu_level->bu_name }}</div>
                                    @if (!empty($company_bu_level->bu_name_bn))
                                        <div class="text-muted fs-xs">{{ $company_bu_level->bu_name_bn }}</div>
                                    @endif
                                </td>
                                <td><span class="badge bg-primary">BU</span></td>
                                <td>—</td>

                                <td>{{ $company_bu_level->bu_code ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ ($company_bu_level->status ?? 'Active') === 'Active' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $company_bu_level->status ?? 'Active' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <!-- Status Change Action Button -->
                                        <a href="javascript:;" class="action-btn action-btn-edit" title="Edit"
                                           onclick='openEditCompanyModal("bu", @json($company_bu_level))'>
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <a href="javascript:;" class="action-btn action-btn-status" title="Change Status"
                                        onclick='openStatusModal("bu", {{ $company_bu_level->id }}, "{{ $company_bu_level->bu_name }}", "{{ $company_bu_level->status ?? 'Active' }}")'>
                                            <i class="fa fa-toggle-on"></i>
                                        </a>
                                        <a href="javascript:;" class="action-btn action-btn-delete" title="Delete"><i class="fa-regular fa-trash-can"></i></a>
                                    </div>
                                </td>
                                
                            </tr>
                        @endforeach

                        {{-- SBU Level Companies --}}
                        @foreach ($company_sbu_levels as $company_sbu_level)
                            @php
                                $parentBu = $company_bu_levels->where('id', $company_sbu_level->bu_id)->first();
                            @endphp
                            <tr>
                                <td>{{ $sl++ }}</td>
                                <!-- <td>{{ $company_sbu_level->sbu_name }}</td> -->
                                 <td>
                                    <div class="fw-medium">{{ $company_sbu_level->sbu_name }}</div>
                                    @if (!empty($company_sbu_level->sbu_name_bn))
                                        <div class="text-muted fs-xs">{{ $company_sbu_level->sbu_name_bn }}</div>
                                    @endif
                                </td>
                                <td><span class="badge bg-success">SBU</span></td>
                                <td>{{ $parentBu ? $parentBu->bu_name : '—' }}</td>
                                <td>{{ $company_sbu_level->sbu_code ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ ($company_sbu_level->status ?? 'Active') === 'Active' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $company_sbu_level->status ?? 'Active' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="javascript:;" class="action-btn action-btn-edit" title="Edit"
                                           onclick='openEditCompanyModal("sbu", @json($company_sbu_level))'>
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <a href="javascript:;" class="action-btn action-btn-status" title="Change Status"
                                            onclick='openStatusModal("sbu", {{ $company_sbu_level->id }}, "{{ $company_sbu_level->sbu_name }}", "{{ $company_sbu_level->status ?? 'Active' }}")'>
                                                <i class="fa fa-toggle-on"></i>
                                        </a>
                                        <a href="javascript:;" class="action-btn action-btn-delete" title="Delete"><i class="fa-regular fa-trash-can"></i></a>
                                    </div>
                                </td>
                                
                            </tr>
                        @endforeach

                        {{-- BO (Brand) Level Companies --}}
                        @foreach ($company_brand_levels as $company_brand_level)
                            @php
                                $parentSbu = $company_sbu_levels->where('id', $company_brand_level->sbu_id)->first();
                            @endphp
                            <tr>
                                <td>{{ $sl++ }}</td>
                                <!-- <td>{{ $company_brand_level->brand_name }}</td> -->
                                 <td>
                                    <div class="fw-medium">{{ $company_brand_level->brand_name }}</div>
                                    @if (!empty($company_brand_level->brand_name_bn))
                                        <div class="text-muted fs-xs">{{ $company_brand_level->brand_name_bn }}</div>
                                    @endif
                                </td>
                                <td><span class="badge bg-warning">BO</span></td>
                                <td>{{ $parentSbu ? $parentSbu->sbu_name : '—' }}</td>
                                <td>{{ $company_brand_level->brand_code ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ ($company_brand_level->status ?? 'Active') === 'Active' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $company_brand_level->status ?? 'Active' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="javascript:;" class="action-btn action-btn-edit" title="Edit"
                                           onclick='openEditCompanyModal("bo", @json($company_brand_level))'>
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <a href="javascript:;" class="action-btn action-btn-status" title="Change Status"
                                            onclick='openStatusModal("bo", {{ $company_brand_level->id }}, "{{ $company_brand_level->brand_name }}", "{{ $company_brand_level->status ?? 'Active' }}")'>
                                                <i class="fa fa-toggle-on"></i>
                                        </a>
                                        <a href="javascript:;" class="action-btn action-btn-delete" title="Delete"><i class="fa-regular fa-trash-can"></i></a>
                                    </div>
                                </td>
                                
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('basic_settings.company.edit_company_modal')

{{-- Status Change Modal --}}
<div id="companyStatusModal" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-base">Change Company Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('company.statusUpdate') }}" method="POST">
                @csrf
                <div class="modal-body p-3">
                    <input type="hidden" id="status_company_type" name="company_type">
                    <input type="hidden" id="status_company_id" name="company_id">

                    <div class="mb-3">
                        <label class="form-label text-muted fs-xs mb-1">Company</label>
                        <div class="fw-bold" id="status_company_name"></div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-medium">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status_select" name="status" required>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer p-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>
