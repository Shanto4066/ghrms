@extends('../layout/' . $layout)

@section('subhead')
    <title>Create New KPI</title>
@endsection

@section('subcontent')
<div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
    <h2 class="fs-lg fw-medium me-auto">KPI</h2>

</div>
<div class="row mt-2">

    <div class="col-md-9">
        <div class="card">

            <div class="card-header">
                <b>Create New KPI</b>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <form method="POST" enctype="multipart/form-data" action="{{ route('store.kpi') }}">
                            @csrf
                            <div class="row align-items-center">
                                <div class="col-md-12 mt-3 fw-medium">
                                    <label for="oEmail">KPI Name</label>
                                    <input id="oEmail" name="kpi_name" type="text" value="{{ old('kpi_name') }}"
                                        onkeyup="this.value = initCap(this.value);" class="form-control"
                                        placeholder="Enter KPI Name">
                                </div>

                                <div class="col-md-6 mt-3 fw-medium">
                                    <label for="oEmail">KRA</label>
                                    <select name="kra_id" id="kra_id" class="form-control">
                                        <option value="">Select KRA</option>
                                        {{-- @foreach ($kras as $kra)
                                            <option value="{{ $kra->id }}">{{ $kra->kra_name }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="col-md-6 mt-2 mt-3 fw-medium">
                                    <label for="oEmail">Employee</label>
                                    <select name="emp_id" id="emp_id" class="form-control">
                                        <option value="">Select Employee</option>
                                        {{-- @foreach ($kras as $kra)
                                            <option value="{{ $kra->id }}">{{ $kra->kra_name }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>

                                <div class="col-md-3 mt-2 mt-3 fw-medium">
                                    <label for="oEmail">Period</label>
                                    <select name="period_id" id="period_id" class="form-control select2">
                                        <option value="">Select Employee</option>
                                        {{-- @foreach ($kras as $kra)
                                            <option value="{{ $kra->id }}">{{ $kra->kra_name }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="col-md-3 mt-2 mt-3 fw-medium">
                                    <label for="oEmail">Frequency</label>
                                    <select name="frequency" id="frequency" class="form-control">
                                        <option value="">Select Employee</option>
                                        <option value="Weekly">Weekly</option>
                                        <option value="Monthly">Monthly</option>
                                        <option value="Quarterly">Quarterly</option>
                                        <option value="Yearly">Yearly</option>
                                    </select>
                                </div>

                                <div class="col-md-3 mt-3 fw-medium">
                                    <label for="oEmail">Weight</label>
                                    <input id="oEmail" name="weight" type="text" value="{{ old('weight') }}"
                                        onkeyup="this.value = initCap(this.value);" class="form-control"
                                        placeholder="Enter KPI Name">
                                </div>

                                <div class="col-md-3 mt-3 fw-medium">
                                    <label for="oEmail">Target</label>
                                    <input id="oEmail" name="target" type="text" value="{{ old('target') }}"
                                        onkeyup="this.value = initCap(this.value);" class="form-control"
                                        placeholder="Enter KPI Name">
                                </div>
                                <div class="text-end mt-3 mt-2">
                                    <button type="submit" class="btn-hover-sm color-5 hvr-grow m-3"><i
                                            class="w-5 h-5"></i>
                                        Save</button>
                                </div>

                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>

</div>

@endsection

@section('script')
    <script type="text/javascript">


    </script>
@endsection
