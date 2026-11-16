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
                            <!-- <th>Company Name</th> -->
                            <th>BU</th>
                            <th>SBU</th>
                            <th>BO</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $sl = 1; @endphp
                        @foreach ($company_bu_levels as $company_bu_level)
                            @php
                                $buSbus = $company_sbu_levels->where('bu_id', $company_bu_level->id);
                                $hasSbu = $buSbus->count() > 0;
                            @endphp

                            @if ($hasSbu)
                                @foreach ($buSbus as $sbu)
                                    @php
                                        $sbuBrands = $company_brand_levels->where('sbu_id', $sbu->id);
                                        $hasBrand = $sbuBrands->count() > 0;
                                    @endphp

                                    @if ($hasBrand)
                                        @foreach ($sbuBrands as $brand)
                                            <tr>
                                                <td>{{ $sl++ }}</td>
                                                <!-- <td>{{ $company_bu_level->bu_name }}</td> -->
                                                <td>{{ $company_bu_level->bu_name }}</td>
                                                <td>{{ $sbu->sbu_name }}</td>
                                                <td>{{ $brand->brand_name }}</td>
                                                <td>
                                                    <div class="d-flex gap-1">
                                                        <a href="javascript:;" class="btn btn-sm btn-primary" title="Add"><i data-feather="plus-circle"></i></a>
                                                        <a href="javascript:;" class="btn btn-sm btn-success" title="Edit"><i data-feather="edit"></i></a>
                                                        <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete"><i data-feather="trash"></i></a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td>{{ $sl++ }}</td>
                                            <!-- <td>{{ $company_bu_level->bu_name }}</td> -->
                                            <td>{{ $company_bu_level->bu_name }}</td>
                                            <td>{{ $sbu->sbu_name }}</td>
                                            <td>—</td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="javascript:;" class="btn btn-sm btn-primary" title="Add"><i data-feather="plus-circle"></i></a>
                                                    <a href="javascript:;" class="btn btn-sm btn-success" title="Edit"><i data-feather="edit"></i></a>
                                                    <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete"><i data-feather="trash"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            @else
                                <tr>
                                    <td>{{ $sl++ }}</td>
                                    <!-- <td>{{ $company_bu_level->bu_name }}</td> -->
                                    <td>{{ $company_bu_level->bu_name }}</td>
                                    <td>—</td>
                                    <td>—</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="javascript:;" class="btn btn-sm btn-primary" title="Add"><i data-feather="plus-circle"></i></a>
                                            <a href="javascript:;" class="btn btn-sm btn-success" title="Edit"><i data-feather="edit"></i></a>
                                            <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete"><i data-feather="trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
