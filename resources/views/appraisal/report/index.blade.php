@extends('../layout/' . $layout)
@section('subhead')
    <title>Apprisal Report</title>
@endsection
@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Apprisal Report</h2>
    </div>
    <div class="box p-5">
        <div class="row">
            <div class="table-responsive">
                <div class="row pt-0 mt-1 mb-1">
                    <div class="col-md-6">
                        <div class="form-label-group in-border mt-3">
                            <select class="custom-select w-100 form-control select2 department_list" id="comp_name"
                                name="comp_name" form="attendance-search">
                                <option value="">All Company</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-label-group in-border mt-3">
                            <select class="custom-select w-100 form-control select2 department_list" id="comp_name"
                                name="comp_name" form="attendance-search">
                                <option value="">KPI Period</option>
                                @foreach ($periods as $period)
                                    <option value="{{ $period->id }}">{{ $period->period }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="table-responsive">

            <table class="table  table-hover table-striped border table-bordered table-hover" id="EntryTable" width="100%">
                <thead>
                    <tr class="intro-y-">
                        <th>Employee Details</th>
                        <th>Designation & Department</th>
                        <th>Company</th>
                        <th>Own Achivment</th>
                        <th>LM Evaulation</th>
                        <th>Auto Increment</th>
                        <th>LM Increment Amount</th>
                        <th>HoBu Increment Amount</th>
                        <th>LM Remarks</th>
                        <th>HoBu Remarks</th>
                        <th>HR Remarks</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>

    @push('styles')
    @endpush
@endsection
@section('script')
    <script></script>
@endsection
