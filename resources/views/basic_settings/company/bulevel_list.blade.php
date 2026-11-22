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
                                    <div class="d-flex gap-1">
                                        <a href="javascript:;" class="action-btn action-btn-edit" title="Edit"
                                           onclick='openEditCompanyModal("bu", @json($company_bu_level))'>
                                            <i class="fa fa-pencil"></i>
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
                                    <div class="d-flex gap-1">
                                        <a href="javascript:;" class="action-btn action-btn-edit" title="Edit"
                                           onclick='openEditCompanyModal("sbu", @json($company_sbu_level))'>
                                            <i class="fa fa-pencil"></i>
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
                                    <div class="d-flex gap-1">
                                        <a href="javascript:;" class="action-btn action-btn-edit" title="Edit"
                                           onclick='openEditCompanyModal("bo", @json($company_brand_level))'>
                                            <i class="fa fa-pencil"></i>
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
