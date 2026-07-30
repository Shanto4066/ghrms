@extends('../layout/' . $layout)
@section('subhead')
    <title>Apprisal</title>
@endsection
@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Apprisal of {{ $kpi_assign[0]->full_name }}
            [{{ $kpi_assign[0]->emp_code }}]</h2>
    </div>
    <div class="box p-5">
        <div class="row">

            @if (isset($kpi_assign) && count($kpi_assign) > 0)
                <div class="col-md-3">
                    <div class="card shadow-sm">
                        <div class="card-body text-center">
                            <div class="d-flex aligh-center justify-content-center  mb-3">

                                <img id="emp_image"
                                    src="{{ asset('/public/' . $kpi_assign[0]->image_path ?? 'default-avatar.png') }}"
                                    alt="Employee" class="rounded-circle"
                                    style="width: 100px; height: 100px; object-fit: cover;">
                            </div>
                            <h5 id="emp_name" class="mb-1">{{ $kpi_assign[0]->full_name }}</h5>
                            <p id="emp_code" class="text-muted mb-1">{{ $kpi_assign[0]->emp_code }}</p>
                            <p id="emp_designation" class="text-muted mb-1">{{ $kpi_assign[0]->desig_name }}</p>
                            <p id="emp_department" class="text-muted mb-1">{{ $kpi_assign[0]->depart_name }}</p>
                            <p id="emp_company" class="text-muted">{{ $kpi_assign[0]->company }}</p>
                        </div>
                    </div>

                    <div class="card shadow-sm mt-4">
                        <div class="card-body">
                            <p class="pre_gross_salary  fw-bold">
                                Pre Gross Salary:
                                <b>{{ $kpi_assign[0]->gross_salary ? number_format($kpi_assign[0]->gross_salary, 2) : 'N/A' }}</b>
                            </p>
                            <p id="doj" class="text-muted- fw-bold">Date of Joining: {{ $kpi_assign[0]->doj }}</p>

                            <p class="text-muted- fw-bold">Last Increment Date: -</p>
                            <p class="text-muted- fw-bold">Last Promotion: - </p>
                            <p class="text-muted- fw-bold">Last Promotion Date: -</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-9">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h4 class="card-title mb-4"><b>KPI</b></h4>
                            <div class="alert alert-secondary mb-4">
                                <strong>Appraiser will invite Appraisee to Read and Provide Comments on the End of Year
                                    Appraisal Performance on KPI (60%) and Non-Kpi Assessment (40%).</strong><br>
                                <span class="fw-bold">Legend:</span> Use the +, - buttons to select the score
                                for
                                each competency. Maximum score is shown for each item.
                            </div>

                            <div class="table-responsive">
                                <table class="table table-sm table-bordered small mb-2">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#SL</th>
                                            <th>KRA</th>
                                            <th>KPIs</th>
                                            <th>Weight</th>
                                            <th>Weighted Achivement</th>
                                            <th>Target</th>
                                            <th>Achivement (%)</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($kpi_assign as $kpi_a)
                                            <tr>

                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $kpi_a->kra_name }}</td>
                                                <td>{{ $kpi_a->name }}</td>
                                                <td class="text-center">{{ $kpi_a->weight }}</td>
                                                <td class="text-center">{{ $kpi_a->achive_weight }} </td>
                                                <td class="text-center">{{ $kpi_a->target }}
                                                    <small>({{ $kpi_a->frequency }} -
                                                        {{ $kpi_a->measure_by }}) </small>
                                                    <br>
                                                    @php
                                                        if ($kpi_a->frequency == 'Monthly') {
                                                            $total = 12;
                                                        } elseif ($kpi_a->frequency == 'Quarterly') {
                                                            $total = 4;
                                                        } elseif ($kpi_a->frequency == 'Yearly') {
                                                            $total = 1;
                                                        } else {
                                                            $total = 52;
                                                        }

                                                        $count = 0;
                                                        if ($kpi_a->pid != $total) {
                                                            $count++;
                                                        } else {
                                                        }
                                                    @endphp
                                                    @if ($kpi_a->pid != $total)
                                                        <span class="text-danger">{{ $kpi_a->pid }} out of
                                                            {{ $total }}</span>
                                                    @else
                                                        <span class="text-success">{{ $kpi_a->pid }} out of
                                                            {{ $total }}</span>
                                                    @endif

                                                    <br>

                                                </td>
                                                <td class="text-center">{{ $kpi_a->kpi_percent }}</td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td class="text-end fw-bold" colspan="3"><b>KPI Total</b></td>
                                            <td class="text-center">
                                                <b>{{ array_sum(array_column($kpi_assign->toArray(), 'weight')) }}</b>
                                            </td>
                                            <td class="text-center"><b><span
                                                        class="total_achived_weight">{{ array_sum(array_column($kpi_assign->toArray(), 'achive_weight')) }}</span></b>
                                            </td>
                                            <td class="text-center">

                                                {{-- {{ array_sum(array_column($kpi_assign->toArray(), 'target')) }} --}}
                                            </td>
                                            <td class="text-center">
                                                {{-- <b>{{ number_format(array_sum(array_column($kpi_assign->toArray(), 'kpi_percent')) > 0 ? (array_sum(array_column($kpi_assign->toArray(), 'kpi_percent')) * 100) / array_sum(array_column($kpi_assign->toArray(), 'target')) : 0, 2) }}%</b> --}}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            @if ($count > 0)
                                <div class="my-5 float-end">
                                    <input type="checkbox" id="agreed" name="incomplete_kpi_agreed" value=""
                                        class="form-check-input me-2">
                                    <label for="agreeCheckbox" class="form-check-label">
                                        <b>Incomplete KPI, please check if you agree.</b>
                                    </label>
                                </div>
                            @endif
                            <form>
                                <div class="mt-5 float-start">
                                    <p><b>Non-Kpi Assessment</b></p>
                                </div>
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 40px;">Sl#</th>
                                            <th>Non-Kpi Assessment</th>
                                            <th style="width: 80px;">Score</th>
                                            <th class="text-center" style="width: 260px;">Obtained Score</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Section A -->
                                        <tr class="table-secondary">
                                            <td colspan="4"><strong>A - JOB KNOWLEDGE [30]</strong></td>
                                        </tr>
                                        <tr>
                                            <td class="p-0 text-center">1</td>
                                            <td class="p-0"><span style="margin-left: 1rem; display: inline-block;">Job
                                                    Knowledge</span></td>
                                            <td class="p-0 text-center">5</td>
                                            <td class="p-0">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_a1">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">2</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Analysis
                                                    of Problem & Suggestions for work improvement</span></td>
                                            <td class="p-0  text-center">10</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_a2">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">3</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Follow up
                                                    of proper Procedure</span></td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_a3">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">4</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Accuracy,
                                                    Precision, Thoroughness & Neatness</span></td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_a4">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="border-none">
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Reliability &
                                                    Decision
                                                    Making</span></td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_a5">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <!-- Section B -->
                                        <tr class="table-secondary">
                                            <td colspan="4"><strong>B - QUALITY OF WORK [20]</strong></td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">1</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Priority
                                                    Setting</span>
                                            </td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_b1">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">2</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Amount
                                                    of work Completed</span></td>
                                            <td class="p-0  text-center">10</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_b2">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">3</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Adherence to Work
                                                    Schedule</span></td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_b3">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <!-- Section C -->
                                        <tr class="table-secondary">
                                            <td colspan="4"><strong>C - APPROACH TO WORK [20]</strong></td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">1</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Initiative &
                                                    Innovativeness</span></td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_c1">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">2</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Planning</span></td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_c2">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">3</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Following
                                                    Instructions</span></td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_c3">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">4</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Regular
                                                    Attendance & Discipline</span></td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_c4">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <!-- Section D -->
                                        <tr class="table-secondary">
                                            <td colspan="4"><strong>D - INTERPERSONAL SKILLS AND ORGANISATION CULTURE
                                                    [30]</strong></td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">1</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Interaction with
                                                    others
                                                    (superiors, co-workers & other staffs)</span></td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_d1">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">2</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Team
                                                    Work (Team participant, contribution and commitment to team
                                                    success)</span>
                                            </td>
                                            <td class="p-0  text-center">10</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_d2">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">3</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Ability
                                                    to convey thoughts & feelings with clarity</span></td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_d3">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">4</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Integrity, Loyalty &
                                                    Organizational Ethics</span></td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_d4">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0"><span
                                                    style="margin-left: 1rem; display: inline-block;">Follows
                                                    Organizational Policies and Procedures</span></td>
                                            <td class="p-0  text-center">5</td>
                                            <td class="p-0 ">
                                                <div class="input-group input-group-sm custom-spin-group"
                                                    style="max-width:220px;">
                                                    <div class="input-group-prepend">
                                                        <button class="btn btn-outline-secondary btn-spin-minus"
                                                            type="button" onclick="handleMinusClick(this)">-</button>
                                                    </div>
                                                    <input type="text" oninput="testValidation(this)"
                                                        class="form-control score-input" value="0" name="score_d5">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-outline-secondary btn-spin-plus"
                                                            type="button" onclick="handlePlusClick(this)">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="2" class="text-end fw-bold">Non-Kpi Assessment Total</td>
                                            <td class="text-center">100</td>
                                            <td class="total_score_of_core_competencies text-end">100</td>
                                        </tr>
                                    </tfoot>
                                </table>

                                <div class=" mt-2">
                                    <div class="d-flex  justify-content-between">
                                        <span class="fw-bold"> Obtain Marks</span>
                                    </div>

                                    <table class="table table-bordered table-sm mt-2">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-center">Weight Achived (KPIs)</th>
                                                <th class="text-center">60% of Achived KPIs</th>
                                                <th class="text-center">Non-Kpi Assessment Weight </th>
                                                <th class="text-center">40% of Achived <br> Non-Kpi Assessment</th>
                                                <td class="text-center fw-bold">Total Achived</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center">
                                                    <b>{{ array_sum(array_column($kpi_assign->toArray(), 'achive_weight')) }}</b>
                                                </td>
                                                <td class="text-center fw-bold">
                                                    <span
                                                        class="fourty_percent_of_achived_weight">{{ (array_sum(array_column($kpi_assign->toArray(), 'achive_weight')) * 60) / 100 }}</span>
                                                </td>
                                                <td class="text-center fw-bold">
                                                    <span class="total_score_of_core_competencies text-end"></span>
                                                </td>
                                                <td class="text-center fw-bold">
                                                    <span class="core_score_of_core_competencies"></span>
                                                </td>
                                                <td>
                                                    <b><span class="total_perforance"></span></b>
                                                </td>
                                            </tr>
                                        </tbody>

                                    </table>
                                    <div class="mb-2 float-end ">
                                        {{-- <b>Auto Increment Value BDT<span class="clearfix float-end new_salary- px-4"></span></b> --}}
                                        <input type="hidden" name="incremented_amount" id="incremented_amount">
                                    </div>

                                </div>

                                @isset($app->emp_note)
                                    <div class=" mt-2">
                                        <div class="d-flex  justify-content-between">
                                            <span class="fw-bold"> Staff Notes</span>
                                        </div>

                                        <table class="table table-bordered table-sm mt-2" style="table-layout: fixed; width: 100%;">
                                            <tbody>
                                                <tr>
                                                    <td class="text-start" style="white-space: normal;">
                                                        <div style="word-break: break-all; max-width: 200px;">
                                                            {{ $app->emp_note }}
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>

                                    </div>
                                @endisset

                                <div class="mb-2 mt-5 p-2">
                                    <p class="w3-blue fw-bold p-1">LM Recommendation</p>
                                    <div class="row mt-2">
                                        <div class="col-md-4 form-check" style="padding-left: 12px">
                                            <input class="form-check-input" type="checkbox" id="incrementCheckbox"
                                                name="increment" value="0" required>
                                            <label class="form-check-label" for="incrementCheckbox">
                                                <b>Increment Recommendation</b>
                                            </label>
                                        </div>

                                        <div class="col-md-3" id="present_salary_div">

                                            <label class="form-check-label" for="incrementCheckbox">
                                                <b>Present Salary</b>
                                            </label>

                                            <input class="form-control " type="text" id="present_salary"
                                                name="" value="{{ $kpi_assign[0]->gross_salary }}" disabled>
                                        </div>

                                        <div class="col-md-3" id="present_salary_div">

                                            <label class="form-check-label" for="incrementCheckbox">
                                                <b>Auto Incremented Amount</b>
                                            </label>

                                            <input class="form-control " type="text" id="auto_increment_salary"
                                                name="" value="{{ $kpi_assign[0]->gross_salary }}" disabled>
                                        </div>
                                        <div class="col-md-4"></div>

                                        <div class="col-md-3 mt-2">
                                            <label class="form-check-label" for="">
                                                <b> Discretionary Increment (if any)</b>
                                            </label>

                                            <input class="form-control " type="text" id="recommended_amount"
                                                name="lm_salary_increment" value="" disabled>
                                        </div>
                                        <div class="col-md-3 mt-2">
                                            <label class="form-check-label" for="">
                                                <b> Recommended Gross Salary</b>
                                            </label>

                                            <input class="form-control " type="text" id="gross_recommended_amount"
                                                name="gross_recommended_amount" value="" disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-2 mt-4">
                                    <div class="row mt-2">

                                        <div class="col-md-4 form-check" style="padding: 19px;">
                                            <input class="form-check-input" type="checkbox" id="promotionCheckbox"
                                                name="promotion" value="1">
                                            <label class="form-check-label" for="promotionCheckbox">
                                                <b>Promotion Recommendation</b>
                                            </label>
                                        </div>
                                        {{-- <div class="col-md-2 form-check d-flex align-items-center justify-content-center">

                                        </div> --}}

                                        <div class="col-md-3 " id="present_design_div">

                                            <label class="form-check-label" for="">
                                                <b>Present Designation</b>
                                            </label>

                                            <input class="form-control " type="text" id="present_designation"
                                                name="" value="{{ $kpi_assign[0]->desig_name }}" disabled>
                                        </div>

                                        <div class="col-md-3 d-none" id="recommended_design_div">
                                            <label class="form-check-label" for="incrementCheckbox">
                                                <b>Recommended Designation</b>
                                            </label>
                                            <input type="text" class="form-control designation-"
                                                id="lm_recomended_designation" name="lm_recomended_designation">
                                            {{-- <select name="lm_recomended_designation" class="form-control designation"
                                                id="lm_recomended_designation" required>
                                                <option value="">Select Designation</option>
                                                @foreach ($designations as $designation)
                                                    <option value="{{ $designation->id }}">{{ $designation->desig_name }}
                                                    </option>
                                                @endforeach
                                            </select> --}}
                                        </div>
                                    </div>
                                </div>

                                {{-- Succession Planning Pool and hipo --}}
                                <div class="mb-2 mt-3 ">
                                    <div class="row">
                                        <div class="col-md-5 ml-3">
                                            <div class="row">
                                                <div class="col-md-10">
                                                    <span class="fw-bold">Succession Planning Pool</span>
                                                </div>

                                                <div class="col-md-2"></div>
                                                <div style="margin-left: 19px" class="col-md-2 mt-2 form-check">
                                                    <input class="form-check-input" type="checkbox" id=""
                                                        name="succession_planing_pool" value="1">
                                                    <label for="">Yes</label>
                                                </div>
                                                <div
                                                    class="col-md-2 mt-2 form-check d-flex align-items-center justify-content-center">

                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="row">

                                                <div class="col-md-10">
                                                    <span class="fw-bold">High Potential (HiPo)</span>
                                                </div>
                                                <div class="col-md-2"></div>
                                                <div
                                                    class="col-md-2 mt-2 form-check d-flex align-items-center justify-content-center">
                                                    <input class="form-check-input" type="checkbox" id=""
                                                        name="hipo" value="1">
                                                    <label for="">Yes</label>
                                                </div>
                                                {{-- <div
                                                    class="col-md-2 mt-2 form-check d-flex align-items-center justify-content-center">
                                                    <input class="form-check-input" type="radio" id=""
                                                        name="hipo" value="0">
                                                    <label for="">No</label>
                                                </div> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Training Recommended --}}
                                <div class="mb-2 mt-3 ">
                                    <div class="row mt-2">

                                        <div class="col-md-12 ">
                                            <span class="fw-bold">Training Recommended</span>
                                        </div>
                                        <div class="col-md-3 mt-2 form-check" style="padding-left: 19px;">
                                            <input class="form-check-input" type="checkbox" id="training_recommended"
                                                name="training_recommended" value="1" style="padding-top: 5px;">
                                            <label for="">Yes</label>
                                        </div>

                                        <div class="col-md-8 d-none" id="training_recommended_div">

                                            <input class="form-control" placeholder="Enter Training Details"
                                                type="text" id="training_name" name="training_name" value="">
                                        </div>

                                    </div>
                                </div>

                                {{-- comment and remarks --}}
                                <div class="mb-3 mt-4">

                                    <label class="form-label"><b>Comments & Remarks</b></label>
                                    <textarea class="form-control" id="remarkss" name="remarks" rows="3"
                                        placeholder="Enter your remarks here..."></textarea>
                                </div>
                                <div class="text-end">
                                    <button type="button" class="btn btn-primary" onclick="submitAppraisal()">Submit
                                        Appraisal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-danger">
                    No data found
                </div>
            @endif
        </div>
    </div>

    @push('styles')
        <style>
            .custom-spin-group .score-input {
                text-align: center;
                min-width: 50px;
                height: 28px;
                padding: 0.15rem;
            }

            .custom-spin-group .btn-spin-minus,
            .custom-spin-group .btn-spin-plus {
                width: 36px;
                height: 28px;
                padding: 0.15rem;
            }

            .table td {
                padding: 0.25rem 0.5rem;
                line-height: 1.2;
            }

            .table th {
                padding: 0.25rem 0.5rem;
                line-height: 1.2;
            }

            .table-secondary td {
                padding: 0.15rem 0.5rem;
            }
        </style>
    @endpush
@endsection
@section('script')
    <script>
        $('#incrementCheckbox').change(function() {
            if ($(this).is(':checked')) {


                $('#recommended_amount').removeAttr('disabled');
            } else {

                $('#recommended_amount').attr('disabled', 'disabled');

            }
        });

        $('#promotionCheckbox').change(function() {
            if ($(this).is(':checked')) {
                $('#recommended_design_div').removeClass('d-none');
            } else {
                $('#recommended_design_div').addClass('d-none');
            }
        });


        $('#training_recommended').change(function() {
            if ($(this).is(':checked')) {
                $('#training_recommended_div').removeClass('d-none');
            } else {
                $('#training_recommended_div').addClass('d-none');
            }
        });

        $('.designation').select2({
            placeholder: 'Select Designation',
            allowClear: true,
            width: '100%'
        });
        // Handle paste
        $('.score-input').on('paste', function(e) {
            e.preventDefault();
            var pasted = (e.originalEvent || e).clipboardData.getData('text');
            var val = pasted.replace(/[^0-9]/g, '');
            if (val === '') val = '0';
            $(this).val(val);
            testValidation(this);
        });

        // Handle blur
        $('.score-input').on('blur', function() {
            var val = $(this).val();
            if (val === '' || isNaN(val)) {
                $(this).val('0');
                testValidation(this);
            }
        });

        // Initialize all inputs
        $('.score-input').each(function() {
            testValidation(this);

            calculateScores();
        });

        // Calculate total scores
        function calculateScores() {
            let totalScore = 0;
            let sectionAScore = 0;
            let sectionBScore = 0;
            let sectionCScore = 0;
            let sectionDScore = 0;

            // Calculate Section A scores (Job Knowledge)
            for (let i = 1; i <= 5; i++) {
                sectionAScore += parseInt($(`input[name="score_a${i}"]`).val()) || 0;
            }

            // Calculate Section B scores (Quality of Work)
            for (let i = 1; i <= 3; i++) {
                sectionBScore += parseInt($(`input[name="score_b${i}"]`).val()) || 0;
            }

            // Calculate Section C scores (Approach to Work)
            for (let i = 1; i <= 4; i++) {
                sectionCScore += parseInt($(`input[name="score_c${i}"]`).val()) || 0;
            }

            // Calculate Section D scores (Interpersonal Skills)
            for (let i = 1; i <= 5; i++) {
                sectionDScore += parseInt($(`input[name="score_d${i}"]`).val()) || 0;
            }

            // Calculate total score
            totalScores = sectionAScore + sectionBScore + sectionCScore + sectionDScore;

            // Calculate core score (40% of total)
            const coreScore = ((sectionAScore + sectionBScore + sectionCScore + sectionDScore) / 100) * 40;
            $('.total_score_of_core_competencies').text(totalScores.toFixed(2));
            $('.core_score_of_core_competencies').text(coreScore.toFixed(2));
            var fourty_percent_of_achived_weight = $('.fourty_percent_of_achived_weight').html();
            var total_perforance = parseFloat(fourty_percent_of_achived_weight) + parseFloat(coreScore);

            $('.total_perforance').text(total_perforance.toFixed(2));

            var gross_salary = '{{ $kpi_assign[0]->gross_salary }}';
            if (total_perforance >= 90) {
                var percent_val = 20;
                var new_salary = ((gross_salary * percent_val) / 100);

            } else if (total_perforance >= 70 && total_perforance < 90) {
                var percent_val = 15;
                var new_salary = ((gross_salary * percent_val) / 100);
            } else if (total_perforance >= 50 && total_perforance < 70) {
                var percent_val = 10;
                var new_salary = ((gross_salary * percent_val) / 100);
            } else if (total_perforance >= 30 && total_perforance < 50) {
                var percent_val = 5;
                var new_salary = ((gross_salary * percent_val) / 100);
            } else {
                var percent_val = 3;
                var new_salary = ((gross_salary * percent_val) / 100);
            }
            $('.new_salary').html(new Intl.NumberFormat().format(new_salary.toFixed(0)));
            $('#incremented_amount').val(new_salary.toFixed(2));

            $("#gross_recommended_amount").val(
                new Intl.NumberFormat().format(parseFloat($('#present_salary').val()) + parseFloat(new_salary))
            );
            // console.log(new_salary);

            $('#auto_increment_salary').val(new_salary);
            return {
                coreScore: coreScore.toFixed(2),
                sectionAScore,
                sectionBScore,
                sectionCScore,
                sectionDScore
            };
        }

        // Global function for input validation
        function testValidation(input) {
            var val = input.value.replace(/[^0-9]/g, '');
            if (val === '') val = '0';
            var max = parseInt(input.closest('tr').querySelector('td:nth-child(3)').textContent.trim(), 10) ||
                5;
            val = parseInt(val, 10);
            if (val < 0) val = 0;
            if (val > max) val = max;
            input.value = val;
            calculateScores();
        }

        // Global function for button clicks
        function handleMinusClick(button) {
            var input = button.closest('.custom-spin-group').querySelector('.score-input');
            var currentVal = parseInt(input.value, 10) || 0;
            if (currentVal > 0) {
                input.value = currentVal - 1;
                testValidation(input);
            }
            calculateScores();
        }

        function handlePlusClick(button) {
            var input = button.closest('.custom-spin-group').querySelector('.score-input');
            var currentVal = parseInt(input.value, 10) || 0;
            var max = parseInt(input.closest('tr').querySelector('td:nth-child(3)').textContent.trim(), 10) ||
                5;
            if (currentVal < max) {
                input.value = currentVal + 1;
                testValidation(input);
            }
            calculateScores();
        }

        $('#recommended_amount').on('input', function() {
            $('#gross_recommended_amount').val(
                new Intl.NumberFormat().format(parseFloat($(this).val()) + parseFloat($('#present_salary')
                    .val()) + parseFloat($('#incremented_amount').val()))
            );
        });





        // Submit Appraisal Function
        function submitAppraisal() {

            var score_a1 = $('input[name="score_a1"]').val();
            if (score_a1 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_a1"]').focus();
                return false;
            }
            var score_a2 = $('input[name="score_a2"]').val();
            if (score_a2 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_a2"]').focus();
                return false;
            }
            var score_a3 = $('input[name="score_a3"]').val();
            if (score_a3 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_a3"]').focus();
                return false;
            }
            var score_a4 = $('input[name="score_a4"]').val();
            if (score_a4 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_a4"]').focus();
                return false;
            }
            var score_a5 = $('input[name="score_a5"]').val();
            if (score_a5 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_a5"]').focus();
                return false;
            }
            var score_b1 = $('input[name="score_b1"]').val();
            if (score_b1 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_b1"]').focus();
                return false;
            }

            var score_b2 = $('input[name="score_b2"]').val();
            if (score_b2 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_b2"]').focus();
                return false;
            }

            var score_b3 = $('input[name="score_b3"]').val();
            if (score_b3 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_b3"]').focus();
                return false;
            }

            var score_c1 = $('input[name="score_c1"]').val();
            if (score_c1 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_c1"]').focus();
                return false;
            }

            var score_c2 = $('input[name="score_c2"]').val();
            if (score_c2 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_c2"]').focus();
                return false;
            }

            var score_c3 = $('input[name="score_c3"]').val();
            if (score_c3 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_c3"]').focus();
                return false;
            }
            var score_c4 = $('input[name="score_c4"]').val();
            if (score_c4 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_c4"]').focus();
                return false;
            }


            var score_d1 = $('input[name="score_d1"]').val();
            if (score_d1 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_d1"]').focus();
                return false;
            }

            var score_d2 = $('input[name="score_d2"]').val();
            if (score_d2 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_d2"]').focus();
                return false;
            }

            var score_d3 = $('input[name="score_d3"]').val();
            if (score_d3 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_d3"]').focus();
                return false;
            }
            var score_d4 = $('input[name="score_d4"]').val();
            if (score_d4 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_d4"]').focus();
                return false;
            }
            var score_d5 = $('input[name="score_d5"]').val();
            if (score_d5 < 1) {
                message('Please Enter minimum score.', '#FF0000', 'white', 'error', 'Error');
                $('input[name="score_d5"]').focus();
                return false;
            }


            const count = '{{ $count }}';
            if (count > 0) {
                if ($("#agreed").prop('checked') != true) {
                    message('Incomplete KPI, please check if you agree', '#FF0000', 'white', 'error', 'Error');
                    $('#agreed').focus();
                    return false;
                }

            }

            if ($("#incrementCheckbox").prop('checked') != true) {
                message('Increment Recommendation Not Checked', '#FF0000', 'white', 'error', 'Error');
                $('#incrementCheckbox').focus();
                return false;
            }

            var promotionCheckbox = $('#promotionCheckbox').is(':checked') ? 1 : 0;
            if (promotionCheckbox == 1) {
                if ($('#lm_recomended_designation').val() == '') {
                    message('Please select recommended designation', '#FF0000', 'white', 'error', 'Error');
                    $('#lm_recomended_designation').focus();
                    return false;
                }
            }

            var remarkss = $('#remarkss').val();

            if (remarkss == '') {
                message('Please Enter comment & remarks', '#FF0000', 'white', 'error', 'Error');
                $('#remarkss').focus();
                return false;
            }

            const scores = calculateScores();
            const formData = {
                emp_mid: '{{ $kpi_assign[0]->emp_id }}',
                year: '{{ date('Y', strtotime($kpi_assign[0]->end_date)) }}',
                score_a1: $('input[name="score_a1"]').val(),
                score_a2: $('input[name="score_a2"]').val(),
                score_a3: $('input[name="score_a3"]').val(),
                score_a4: $('input[name="score_a4"]').val(),
                score_a5: $('input[name="score_a5"]').val(),
                score_b1: $('input[name="score_b1"]').val(),
                score_b2: $('input[name="score_b2"]').val(),
                score_b3: $('input[name="score_b3"]').val(),
                score_c1: $('input[name="score_c1"]').val(),
                score_c2: $('input[name="score_c2"]').val(),
                score_c3: $('input[name="score_c3"]').val(),
                score_c4: $('input[name="score_c4"]').val(),
                score_d1: $('input[name="score_d1"]').val(),
                score_d2: $('input[name="score_d2"]').val(),
                score_d3: $('input[name="score_d3"]').val(),
                score_d4: $('input[name="score_d4"]').val(),
                score_d5: $('input[name="score_d5"]').val(),
                remarks: $('textarea[name="remarks"]').val(),
                core_score: scores.coreScore,
                incremented_amount: $('#incremented_amount').val(),
                lm_salary_increment: $('#recommended_amount').val(),
                kpi_score: $('.fourty_percent_of_achived_weight')
                    .text(), // This should be populated from KPI evaluation
                total_score: $('.total_perforance')
                    .text(), // Initially same as core score, will be updated with KPI
                promotionCheckbox: $('#promotionCheckbox').is(':checked') ? 1 : 0,
                lm_recomended_designation: $('#lm_recomended_designation').val(),

                lm_succession_planing_pool: $('input[name="succession_planing_pool"]:checked').val(),
                lm_hipo: $('input[name="hipo"]:checked').val(),
                lm_training_recommended: $('#training_recommended').is(':checked') ? 1 : 0,
                lm_training_name: $('#training_name').val(),
                incomplete_kpi_agreed: $('#agreed').is(':checked') ? 1 : 0,
                lm_status: 1,
                status: 1, // Assuming this is the status for LM evaluation
            };

            // Show loading state
            const submitBtn = $('button[onclick="submitAppraisal()"]');
            const originalText = submitBtn.text();
            submitBtn.prop('disabled', true).text('Submitting...');

            // Send AJAX request
            $.ajax({
                url: '{{ route('appraisal.score.save') }}',
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        message('Appraisal submitted successfully', '#29912b', 'white', 'error',
                            'Success');
                        // window.location.reload();
                        window.location.href = '{{ route('appraisal.index') }}';
                    } else {
                        message(response.message || 'Failed to submit appraisal', '#FF0000',
                            'white', 'error',
                            'Error');
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'Failed to submit appraisal';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                },
                complete: function() {
                    // Reset button state
                    submitBtn.prop('disabled', false).text(originalText);
                }
            });
        };
    </script>
@endsection
