{{-- List View for Company BU Level --}}
<div class="intro-y g-col-12">
    <div class="box">
        <div class="card-body">
            <div class="table-responsive">
                <table id="buLevelListTable"
                    class="table border table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Company Name</th>
                            <th>Company Type</th>
                            <th>Parent</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $sl = 1; @endphp

                        {{-- BU Level Companies --}}
                        @foreach ($company_bu_levels as $company_bu_level)
                            <tr>
                                <td>{{ $sl++ }}</td>
                                <td>{{ $company_bu_level->bu_name }}</td>
                                <td><span class="badge bg-primary">BU</span></td>
                                <td>—</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <!-- <a href="javascript:;" class="btn btn-sm btn-primary" title="Add"><i data-feather="plus-circle"></i></a> -->
                                        <a href="javascript:;" class="btn btn-sm btn-success" title="Edit"><i data-feather="edit"></i></a>
                                        <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete"><i data-feather="trash"></i></a>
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
                                <td>{{ $company_sbu_level->sbu_name }}</td>
                                <td><span class="badge bg-success">SBU</span></td>
                                <td>{{ $parentBu ? $parentBu->bu_name : '—' }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <!-- <a href="javascript:;" class="btn btn-sm btn-primary" title="Add"><i data-feather="plus-circle"></i></a> -->
                                        <a href="javascript:;" class="btn btn-sm btn-success" title="Edit"><i data-feather="edit"></i></a>
                                        <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete"><i data-feather="trash"></i></a>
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
                                <td>{{ $company_brand_level->brand_name }}</td>
                                <td><span class="badge bg-warning">BO</span></td>
                                <td>{{ $parentSbu ? $parentSbu->sbu_name : '—' }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <!-- <a href="javascript:;" class="btn btn-sm btn-primary" title="Add"><i data-feather="plus-circle"></i></a> -->
                                        <a href="javascript:;" class="btn btn-sm btn-success" title="Edit"><i data-feather="edit"></i></a>
                                        <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete"><i data-feather="trash"></i></a>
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
