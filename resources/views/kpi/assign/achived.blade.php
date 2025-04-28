@extends('../layout/' . $layout)

@section('subhead')
    <title>Asign KPI</title>
    <style>
        .titles_blue {
            color: cornflowerblue;
            font-size: 11px;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Assign KPI</h2>
    </div>
    <div class="box p-5">
        <div class="row">
            <div class="col-md-2">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-center align-items-center">
                            <img class="rounded-circle w-20 h-20 mb-3" src="{{ asset($img) }}" alt="">
                        </div>


                        <div class="fw-medium fs-lg text-center">{{ $emp[0]->full_name }}</div>
                        <div class="text-slate-500 text-center mt-1 titles_blue" style="font-size: 12px;">
                            {{ $emp[0]->desig_name }}</div>
                        <div class="text-slate-500 text-center mt-1">{{ $emp[0]->emp_code }} | {{ $emp[0]->doj }}</div>
                        <div class="text-slate-500 text-center mt-1">{{ $emp[0]->depart_name }}</div>
                        <div class="text-slate-500 text-center mt-1">{{ $emp[0]->company }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <b>KPI Achivement</b>
                    </div>
                    <form action="">
                        <div class="card-body">
                            <table class="table ">
                                <thead>
                                    <tr>
                                        <th class="">Period</th>
                                        <th class="">KRA</th>
                                        <th class="">KPI</th>
                                        <th class="">Frequency</th>
                                        <th class="">Weight</th>
                                        <th class="">Target</th>
                                        <th class="">Achived</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="kpi-row">
                                        <td class="">
                                            <input type="text" class="form-control form-control-sm" name="period" placeholder="Period" value="01-01-2022 to 31-12-2023" readonly>
                                        </td>
                                        <td class="">
                                            <input type="text" class="form-control form-control-sm" name="kra_name" value="Bug Fixing" placeholder="KRA Name" readonly>
                                        </td>
                                        <td class="">
                                            <input type="text" class="form-control form-control-sm" name="kpi_name" value="1st softare update"
                                                placeholder="KPI Name" readonly>
                                        </td>


                                        <td class="">
                                            <select name="frequency" readonly class="form-select form-select-sm">
                                                <option value="">Select</option>
                                                <option value="Weekly" selected>Weekly</option>
                                                <option value="Monthly">Monthly</option>
                                                <option value="Quarterly">Quarterly</option>
                                                <option value="Half Yearly">Half Yearly</option>
                                                <option value="Yearly">Yearly</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" readonly class="form-control form-control-sm" value="10" name="weight"
                                                placeholder="Weight">
                                        </td>
                                        <td>
                                            <input type="text" value="08" class="form-control form-control-sm" name="target"
                                                placeholder="Target" readonly>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm" name="achived"
                                                placeholder="achived">
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-end">
                                <a href="{{ url('kpi-assign-list') }}" class="btn btn-danger btn-sm me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary btn-sm ">Save</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    </div>
@endsection



@section('script')
    <script></script>
@endsection
