@extends('../layout/' . $layout)
@section('subhead')
    <title>Apprisal</title>
@endsection
@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Apprisal Of {{ $kpi_assign[0]->full_name }}
            [{{ $kpi_assign[0]->emp_code }}]</h2>
    </div>
    <div class="box p-5">
        <div class="row">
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
                                        <th>Own Assessment</th>
                                        <th>Own Achivement Weight</th>
                                        <th>LM Assessment</th>
                                        <th>Weighted Achivement</th>
                                        <th>Target</th>
                                        <th>Achivement</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $value = 0;
                                    @endphp
                                    @foreach ($kpi_assign as $kpi_a)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center">{{ $kpi_a->kpi->kra->kra_name ?? '' }}</td>
                                            <td class="text-center">{{ $kpi_a->kpi->name ?? '' }}</td>
                                            <td class="text-center">{{ $kpi_a->weight }}</td>
                                            <td class="text-center">{{ $kpi_a->own_assessment }}</td>
                                            <td class="text-center">
                                                @if (
                                                    $kpi_a->measure_by == 'Time to Resolve' ||
                                                        $kpi_a->measure_by == 'Hours Log' ||
                                                        $kpi_a->measure_by == 'Deadline-Based' ||
                                                        $kpi_a->measure_by == 'Months' ||
                                                        $kpi_a->measure_by == 'Weeks' ||
                                                        $kpi_a->measure_by == 'Days')
                                                    @php
                                                        $total =
                                                            ($kpi_a->weight *
                                                                number_format(
                                                                    ($kpi_a->target / $kpi_a->own_assessment) * 100,
                                                                    2,
                                                                )) /
                                                            100;
                                                        if ($total > $kpi_a->weight) {
                                                            $total = $kpi_a->weight;
                                                        } else {
                                                            $total = number_format($total, 2);
                                                        }
                                                        $value += number_format($total, 2);
                                                    @endphp
                                                    {{ $total }}
                                                @else
                                                    @php
                                                        $total =
                                                            ($kpi_a->weight *
                                                                number_format(
                                                                    ($kpi_a->own_assessment / $kpi_a->target) * 100,
                                                                    2,
                                                                )) /
                                                            100;
                                                        if ($total > $kpi_a->weight) {
                                                            $total = $kpi_a->weight;
                                                        } else {
                                                            $total = number_format($total, 2);
                                                        }
                                                        $value += number_format($total, 2);
                                                    @endphp
                                                    {{ $total }}
                                                @endif
                                            </td>
                                            <td class="text-center">{{ $kpi_a->lm_assessment }}</td>
                                            <td class="text-center">{{ $kpi_a->achive_weight }}</td>
                                            <td class="text-center">{{ $kpi_a->target }} <small>({{ $kpi_a->frequency }} -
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
                                                {{ $kpi_a->performances() }} out of
                                                {{ $total }}

                                                {{-- @if ($kpi_a->performances->count() != $total)
                                                    <span class="text-danger">{{ $kpi_a->performances->count() }} out of
                                                        {{ $total }}</span>
                                                @else
                                                    <span class="text-success">{{ $kpi_a->performances->count() }} out of
                                                        {{ $total }}</span>
                                                @endif --}}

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
                                        <td></td>
                                        <td class="text-center"><b>{{ number_format($value, 2) }}
                                                ({{ number_format(($value * 60) / 100, 2) }} out of 60)</b></td>
                                        <td class="text-center"></td>
                                        <td class="text-center"><b><span
                                                    class="total_achived_weight">{{ array_sum(array_column($kpi_assign->toArray(), 'achive_weight')) }}</span></b>
                                        </td>
                                        <td class="text-center">

                                        </td>
                                        <td class="text-center">
                                            {{-- <b>{{ number_format(array_sum(array_column($kpi_assign->toArray(), 'kpi_percent')) > 0 ? (array_sum(array_column($kpi_assign->toArray(), 'kpi_percent')) * 100) / array_sum(array_column($kpi_assign->toArray(), 'target')) : 0, 2) }}%</b> --}}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        @if ($kpi_assign[0]->incomplete_kpi_agreed == 1)
                            <div class="my-5 float-end">

                                <label for="agreeCheckbox" class="form-check-label text-danger">
                                    N.B: <b>Incomplete KPI</b>
                                </label>
                            </div>
                        @endif
                        <form>
                            <div class="mt-5 mb-2 float-start">
                                <p><b>Non-Kpi Assessment</b></p>

                            </div>
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 40px;">Sl#</th>
                                        <th>Non-Kpi Assessment</th>
                                        <th style="width: 80px;">Score</th>
                                        <th class="text-center" style="width: 260px;">LM Score</th>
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
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_a1 }}</td>
                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">2</td>
                                        <td class="p-0"><span style="margin-left: 1rem; display: inline-block;">Analysis
                                                of Problem & Suggestions for work improvement</span></td>
                                        <td class="p-0  text-center">10</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_a2 }}</td>


                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">3</td>
                                        <td class="p-0"><span style="margin-left: 1rem; display: inline-block;">Follow up
                                                of proper Procedure</span></td>
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_a3 }}</td>

                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">4</td>
                                        <td class="p-0"><span style="margin-left: 1rem; display: inline-block;">Accuracy,
                                                Precision, Thoroughness & Neatness</span></td>
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_a4 }}</td>

                                    </tr>
                                    <tr class="border-none">
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0"><span
                                                style="margin-left: 1rem; display: inline-block;">Reliability & Decision
                                                Making</span></td>
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_a5 }}</td>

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
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_b1 }}</td>

                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">2</td>
                                        <td class="p-0"><span style="margin-left: 1rem; display: inline-block;">Amount
                                                of work Completed</span></td>
                                        <td class="p-0  text-center">10</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_b2 }}</td>
                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">3</td>
                                        <td class="p-0"><span
                                                style="margin-left: 1rem; display: inline-block;">Adherence
                                                to Work
                                                Schedule</span></td>
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_b3 }}</td>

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
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_c1 }}</td>

                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">2</td>
                                        <td class="p-0"><span
                                                style="margin-left: 1rem; display: inline-block;">Planning</span></td>
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_c2 }}</td>

                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">3</td>
                                        <td class="p-0"><span
                                                style="margin-left: 1rem; display: inline-block;">Following
                                                Instructions</span></td>
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_c3 }}</td>

                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">4</td>
                                        <td class="p-0"><span style="margin-left: 1rem; display: inline-block;">Regular
                                                Attendance & Discipline</span></td>
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_c4 }}</td>

                                    </tr>
                                    <!-- Section D -->
                                    <tr class="table-secondary">
                                        <td colspan="4"><strong>D - INTERPERSONAL SKILLS AND ORGANISATION CULTURE
                                                [30]</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">1</td>
                                        <td class="p-0"><span
                                                style="margin-left: 1rem; display: inline-block;">Interaction with others
                                                (superiors, co-workers & other staffs)</span></td>
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_d1 }}</td>

                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">2</td>
                                        <td class="p-0"><span style="margin-left: 1rem; display: inline-block;">Team
                                                Work (Team participant, contribution and commitment to team success)</span>
                                        </td>
                                        <td class="p-0  text-center">10</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_d2 }}</td>

                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">3</td>
                                        <td class="p-0"><span style="margin-left: 1rem; display: inline-block;">Ability
                                                to convey thoughts & feelings with clarity</span></td>
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_d3 }}</td>

                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">4</td>
                                        <td class="p-0"><span
                                                style="margin-left: 1rem; display: inline-block;">Integrity, Loyalty &
                                                Organizational Ethics</span></td>
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_d4 }}</td>

                                    </tr>
                                    <tr>
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0"><span style="margin-left: 1rem; display: inline-block;">Follows
                                                Organizational Policies and Procedures</span></td>
                                        <td class="p-0  text-center">5</td>
                                        <td class="p-0 text-center">{{ $kpi_assign[0]->score_d5 }}</td>

                                    </tr>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2" class="text-end fw-bold">Non-Kpi Assessment Total</td>
                                        <td class="text-center fw-bold">100</td>
                                        <td class="text-center fw-bold">
                                            {{ ($kpi_assign[0]->core_score * 100) / 40 }}</td>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>

                            <div class=" mt-2">
                                <span class="fw-bold">Obtain Marks</span>
                                <br>

                                <table class="table table-bordered table-sm mt-2">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center">Weight Achived (KPIs)</th>
                                            <th class="text-center">60% of Achived KPIs</th>
                                            <th class="text-center">Non-Kpi Assessment Weight</th>
                                            <th class="text-center">40% of Achived <br> Non-Kpi Assessment</th>
                                            <td class="text-center fw-bold">Total Achived</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center">
                                                <b>{{ array_sum(array_column($kpi_assign->toArray(), 'achive_weight')) }}</b>
                                            </td>
                                            <td class="text-center fw">
                                                <b>
                                                    <span
                                                        class="fourty_percent_of_achived_weight">{{ (array_sum(array_column($kpi_assign->toArray(), 'achive_weight')) * 60) / 100 }}</span>
                                                </b>
                                            </td>
                                            <td class="text-center fw">
                                                <b>{{ ($kpi_assign[0]->core_score * 100) / 40 }}</b>
                                            </td>
                                            <td class="text-center fw-bold">
                                                <span class="core_score_of_core_competencies">
                                                    {{ $kpi_assign[0]->core_score }}</span>
                                                </span>
                                            </td>
                                            <td>
                                                <b><span class="total_perforance">
                                                        {{ $kpi_assign[0]->total_score }}
                                                    </span> </b>
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>
                            </div>

                            @isset($app->emp_note)
                                <div class=" mt-2">
                                    <span class="fw-bold">Staff Notes</span>
                                    <br>
                                    <table class="table table-bordered table-sm mt-2"
                                            style="table-layout: fixed; width: 100%;">
                                            <tbody>
                                                <tr>
                                                    <td class="text-start"
                                                        style="word-break: break-all; white-space: normal;">
                                                        {{ $app->emp_note }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                </div>
                            @endisset

                            <div class=" mt-2">
                                <span class="fw-bold">Other Recommendation [LM]</span>
                                <br>

                                <table class="table table-bordered table-sm mt-2">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Name</th>
                                            <th class="text-center"> Recommended</th>
                                            <th class="text-center w3-blue"> HoBu Recommendation <small>(checked if
                                                    yes)</small></th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center">
                                                <b>Succession Planning Pool</b>
                                            </td>
                                            <td class="text-center fw">
                                                <b>
                                                    @if ($kpi_assign[0]->lm_succession_planing_pool == 1)
                                                        <i class="fas fa-check-circle w3-text-green"></i> Yes
                                                    @else
                                                        <i class="fas fa-times-circle w3-text-red"></i> No
                                                    @endif

                                                </b>
                                            </td>
                                            <td class="text-center fw">
                                                <input type="checkbox" id="hobu_succession_planing_pool"
                                                    name="hobu_succession_planing_pool" value="1">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">
                                                <b>High Potential (HiPo)</b>
                                            </td>
                                            <td class="text-center fw">
                                                <b>
                                                    @if ($kpi_assign[0]->lm_hipo == 1)
                                                        <i class="fas fa-check-circle w3-text-green"></i> Yes
                                                    @else
                                                        <i class="fas fa-times-circle w3-text-red"></i> No
                                                    @endif

                                                </b>
                                            </td>
                                            <td class="text-center fw">
                                                <input type="checkbox" id="hobu_hipo" name="hobu_hipo" value="1">
                                            </td>
                                        </tr>
                                        @if ($kpi_assign[0]->lm_training_recommended == 1)
                                            <tr>
                                                <td class="text-center">
                                                    <b>Training </b>
                                                </td>
                                                <td class="text-center fw">

                                                    @if ($kpi_assign[0]->lm_training_recommended == 1)
                                                        Training Name: <b>
                                                            {{ ucfirst($kpi_assign[0]->lm_training_name) }}</b>
                                                    @else
                                                        <i class="fas fa-times-circle w3-text-red"></i> No
                                                    @endif


                                                </td>
                                                <td class="text-center fw">

                                                    <input type="checkbox" id="hobu_training_recommended"
                                                        name="hobu_training_recommended" value="1">
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>

                                </table>
                            </div>

                            <div class=" mt-2">
                                <span class="fw-bold">Salary Recommendation [LM]</span>
                                <br>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm mt-2">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-center">Current Salary</th>
                                                <th class="text-center">Auto Increased Amount</th>
                                                <th class="text-center">Discretionary Increment</th>
                                                <th class="text-center">Recommended Salary</th>

                                                <th class="text-center">Comments & Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center current_sal" width="10">
                                                    {{ number_format($kpi_assign[0]->gross_salary, 0) }}
                                                </td>
                                                <td class="text-center" width="10">
                                                    {{ number_format($kpi_assign[0]->incremented_amount, 0) }}</td>
                                                <td class="text-center" width="20">
                                                    {{ number_format($kpi_assign[0]->lm_salary_increment, 0) }}</td>
                                                <td class="text-center" width="20">
                                                    {{ number_format($kpi_assign[0]->gross_salary + $kpi_assign[0]->incremented_amount + $kpi_assign[0]->lm_salary_increment, 0) }}
                                                </td>

                                                <td class="text-start text-wrap" width="40">
                                                    {{ $kpi_assign[0]->remarks }}
                                                    {{-- {{ substr($kpi_assign[0]->remarks, 0, 30) }}
                                                    @if (strlen($kpi_assign[0]->remarks) > 30)
                                                        <br>
                                                        {{ substr($kpi_assign[0]->remarks, 30) }}
                                                    @endif --}}

                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>



                            <div class="mb-2 mt-3">
                                <div class="w3-blue fw-bold p-1">

                                    <b>HoBu Recommendation</b>
                                </div>
                                <div class="row mt-2">

                                    <div class="col-md-3 form-check" style="padding-left: 12px;">
                                        <input class="form-check-input" type="checkbox" id="incrementCheckbox"
                                            name="increment" value="1">
                                        <label class="form-check-label" for="incrementCheckbox">
                                            <b>Increment</b>
                                        </label>
                                    </div>

                                    <div class="col-md-3 " id="present_salary_div">
                                        <label class="form-check-label" for="incrementCheckbox">
                                            <b>Present Salary</b>
                                        </label>

                                        <input class="form-control " type="text" id="present_salary" name=""
                                            value="{{ $kpi_assign[0]->gross_salary }}" disabled>
                                    </div>



                                    <div class="col-md-3 d-none-">
                                        <label class="form-check-label" for="incrementCheckbox">
                                            <b>Recommended Increse Amount</b>
                                        </label>

                                        <input class="form-control" type="text" id="hobu_salary_increment"
                                            name="hobu_salary_increment" value="" disabled>
                                    </div>

                                    <div class="col-md-3 d-none-" id="recommended_amount_gross_div">
                                        <label class="form-check-label" for="incrementCheckbox">
                                            <b>Recommended Salary</b>
                                        </label>

                                        <input class="form-control " type="text" id="gross_s_salary_increment"
                                            name="gross_s_salary_increment" value="" disabled>
                                    </div>
                                </div>

                            </div>

                            {{-- @if ($kpi_assign[0]->promotionCheckbox == 1) --}}
                            <div class=" mt-2">
                                <span class="fw-bold">Promotion Recommendation [LM]</span>
                                <br>

                                <table class="table table-bordered table-sm mt-2">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Current Designation</th>
                                            <th class="text-center">Recommended Designation</th>
                                            <th class="text-center w3-blue">HoBu Recommendation <small>(checked if
                                                    yes)</small></th>
                                            <th class="text-center hobu-recommended-designation d-none ">HoBu
                                                Recommendation Designation</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center">
                                                <b>{{ $kpi_assign[0]->desig_name }}</b>
                                            </td>
                                            <td class="text-center fw">
                                                @if ($kpi_assign[0]->promotionCheckbox == 1)
                                                    <b
                                                        class="value_desi">{{ $kpi_assign[0]->lm_recomended_designation }}</b>
                                                @else
                                                    <span> <i class="fas fa-times-circle w3-text-red"></i> No</span>
                                                @endif
                                            </td>
                                            <td class="text-center fw">
                                                <input type="checkbox" id="HoBupromotionCheckbox"
                                                    name="promotionCheckbox" value="1">
                                            </td>
                                            <td class="hobu-recommended-designation d-none">
                                                <input type="text" class="form-control"
                                                    id="hobu_recomended_designation" name="hobu_recomended_designation"
                                                    placeholder="Enter Designation">
                                            </td>


                                        </tr>
                                    </tbody>

                                </table>
                            </div>
                            {{-- @endif --}}
                            <div class="mb-3 mt-4">

                                <label class="form-label fw-bold">Comments & Remarks</label>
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
        $("#gross_s_salary_increment").val($('.current_sal').html());
        $('#incrementCheckbox').change(function() {
            if ($(this).is(':checked')) {
                $("#hobu_salary_increment").removeAttr('disabled');

            } else {
                $("#hobu_salary_increment").attr('disabled', 'disabled');

            }
        });


        $('#HoBupromotionCheckbox').change(function() {
            if ($(this).is(':checked')) {
                $('.hobu-recommended-designation').removeClass('d-none');
                $('#hobu_recomended_designation').val($(".value_desi").html());
            } else {
                $('.hobu-recommended-designation').addClass('d-none');
                $('#hobu_recomended_designation').val('');

            }
        });

        $('#hobu_salary_increment').on('input', function() {

            $("#gross_s_salary_increment").val(
                new Intl.NumberFormat().format(parseFloat($(this).val()) + parseFloat($('#present_salary')
                    .val()))
            );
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


        // Submit Appraisal Function
        function submitAppraisal() {
            var remarkss = $('#remarkss').val();

            if (remarkss === '') {
                message('Please Enter comment & remarks', '#FF0000', 'white', 'error', 'Error');
                $('#remarkss').focus();
                return false;
            }
            const scores = calculateScores();
            const formData = {
                emp_mid: '{{ $kpi_assign[0]->emp_id }}',
                year: '{{ date('Y') }}',
                remarks: $('textarea[name="remarks"]').val(),
                core_score: scores.coreScore,
                hobu_salary_increment: $('#hobu_salary_increment').val(),
                kpi_score: $('.fourty_percent_of_achived_weight')
                    .text(), // This should be populated from KPI evaluation
                total_score: $('.total_perforance')
                    .text(), // Initially same as core score, will be updated with KPI
                HoBupromotionCheckbox: $('#HoBupromotionCheckbox').is(':checked') ? 1 : 0,
                hobu_succession_planing_pool: $('#hobu_succession_planing_pool').is(':checked') ? 1 : 0,
                hobu_succession_planing_pool: $('#hobu_succession_planing_pool').is(':checked') ? 1 : 0,
                hobu_hipo: $('#hobu_hipo').is(':checked') ? 1 : 0,
                hobu_training_recommended: $('#hobu_training_recommended').is(':checked') ? 1 : 0,
                hobu_recomended_designation: $("#hobu_recomended_designation").val(),
            };

            // Show loading state
            const submitBtn = $('button[onclick="submitAppraisal()"]');
            const originalText = submitBtn.text();
            submitBtn.prop('disabled', true).text('Submitting...');

            // Send AJAX request
            $.ajax({
                url: '{{ route('appraisal.HoBu.save') }}',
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
