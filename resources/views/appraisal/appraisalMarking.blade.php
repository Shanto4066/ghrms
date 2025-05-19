@extends('../layout/' . $layout)
@section('subhead')
    <title>Apprisal</title>
@endsection
@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Apprisal</h2>
    </div>
    <div class="box p-5">
        <div class="row">
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <div class="d-flex aligh-center justify-content-center  mb-3">
                            <img id="emp_image" src="{{ asset($kpi_assign->image_path ?? 'default-avatar.png') }}"
                                alt="Employee" class="rounded-circle"
                                style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                        <h5 id="emp_name" class="mb-1">{{ $kpi_assign->full_name }}</h5>
                        <p id="emp_code" class="text-muted mb-1">{{ $kpi_assign->emp_code }}</p>
                        <p id="emp_designation" class="text-muted mb-1">{{ $kpi_assign->desig_name }}</p>
                        <p id="emp_department" class="text-muted mb-1">{{ $kpi_assign->depart_name }}</p>
                        <p id="emp_company" class="text-muted">{{ $kpi_assign->company }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-9">

            </div>
        </div>
    </div>
@endsection
