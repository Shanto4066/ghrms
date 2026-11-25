@extends('../layout/' . $layout)

@section('subhead')
    <title>Reports</title>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Reports</h2>
    </div>

    <div class="box p-5" style="min-height: 550px;">
        <div class="row">

            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-header w3-deep-orange">Email Report</div>
                            <div class="card-body">

                                <ul>
                                    <li class="">
                                        <a href="{{ route('emailAssign.report') }}" style="font-size: 15px;">- Company wise
                                            Report</a>
                                    </li>

                                    <li class="">
                                        <a href="{{ route('domainAssign.report') }}" style="font-size: 15px;">- Domain wise
                                            Email Report</a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('emailAssign.Inventoryreport') }}" style="font-size: 15px;">-
                                            Email Inventory Summary</a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('emailAssign.primaryEmailReport') }}" style="font-size: 15px;">-
                                            Employee Primary Contact Email </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-header w3-teal">Phone & Ext Report</div>
                            <div class="card-body">

                                <ul>
                                    <li class="">
                                        <a href="{{ route('phoneAssign.Report') }}" style="font-size: 15px;">- Company wise
                                            Report</a>
                                    </li>
                                    <li>
                                        <a href="">-</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-header w3-blue">Assets Report</div>
                            <div class="card-body">

                                <ul>

                                    <li class="">
                                        <a href="{{ route('employeeAssets.index') }}" style="font-size: 15px;">-
                                            Employees Assets</a>
                                    </li>
                                    <li>
                                        <a href="">-</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-header w3-orange">Attendance Report</div>
                            <div class="card-body">

                                <ul>
                                    <li class="">
                                        <a href="{{ route('namewise_attendance') }}" style="font-size: 15px;">-
                                            Attendance Report</a>
                                    </li>
                                    <li class="pt-2">
                                        <a href="{{ route('namewise_attendance') }}" style="font-size: 15px;">-
                                            Team Attendance Report</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-header w3-indigo">Salary Configuration Report</div>
                            <div class="card-body">
                                <ul>
                                    <li class="">
                                        <a href="{{ route('salaryConfig.report') }}" style="font-size: 14px;">- Company wise Report</a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('salaryConfig.draftReport') }}" style="font-size: 14px;">- Company wise Draft Payroll</a>
                                    </li>
                                    <!-- <li class="">
                                        <a href="{{ route('salaryConfig.draftReportEmployee') }}" style="font-size: 14px;">- Company wise Draft Payroll Per Employee</a>
                                    </li> -->
                                    <li class="mt-1">
                                        <a href="{{ route('salaryConfig.employeeReport') }}" style="font-size: 14px;">- Employee wise Report</a>
                                    </li>
                                </ul>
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
    <script type="text/javascript"></script>
@endsection