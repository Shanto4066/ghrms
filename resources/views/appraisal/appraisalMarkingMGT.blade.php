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


                        <form>


                            <div class=" mt-2">
                                <span class="fw-bold">Obtain Marks</span>
                                <br>

                                <table class="table table-bordered table-sm mt-2">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center fw-bold">Weight Achived (KPIs)</th>
                                            <th class="text-center fw-bold">60% of Achived KPIs</th>
                                            <th class="text-center fw-bold">Non-Kpi Assessment Weight</th>
                                            <th class="text-center fw-bold">40% of Achived <br> Non-Kpi Assessment</th>
                                            <td class="text-center fw-bold">Total Achived</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center">
                                                {{ array_sum(array_column($kpi_assign->toArray(), 'achive_weight')) }}%
                                            </td>
                                            <td class="text-center fw">
                                                <span
                                                    class="fourty_percent_of_achived_weight">{{ (array_sum(array_column($kpi_assign->toArray(), 'achive_weight')) * 60) / 100 }}</span>
                                            </td>
                                            <td class="text-center">
                                                {{ ($kpi_assign[0]->core_score * 100) / 40 }}
                                            </td>
                                            <td class="text-center ">
                                                <span class="core_score_of_core_competencies">
                                                    {{ $kpi_assign[0]->core_score }}</span>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="total_perforance">
                                                    {{ $kpi_assign[0]->total_score }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>
                            </div>

                            @isset($app->emp_note)
                                <div class=" mt-2">
                                    <span class="fw-bold">Staff Notes</span>
                                    <br>
                                    <table class="table table-bordered table-sm mt-2" style="table-layout: fixed; width: 100%;">
                                        <tbody>
                                            <tr>
                                                <td class="text-start" style="word-break: break-all; white-space: normal;">
                                                    {{ $app->emp_note }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            @endisset

                            <div class=" mt-2">
                                <span class="fw-bold">Other Recommendation</span>
                                <br>

                                <table class="table table-bordered table-sm mt-2">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Name</th>
                                            <th class="text-center">LM Recommended</th>
                                            <th class="text-center">HoBU Recommended</th>
                                            @if ($emp->has_cof == 1)
                                                <th class="text-center">CoF Recommendation</th>
                                            @endif
                                            <th class="text-center">HR Recommended</th>
                                            <th class="text-center w3-blue">Approved <br> <small>(checked if yes)</small>
                                            </th>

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
                                                <b>
                                                    @if ($kpi_assign[0]->hobu_succession_planing_pool == 1)
                                                        <i class="fas fa-check-circle w3-text-green"></i> Yes
                                                    @else
                                                        <i class="fas fa-times-circle w3-text-red"></i> No
                                                    @endif

                                                </b>
                                            </td>
                                            @if ($emp->has_cof == 1)
                                                <td class="text-center fw">
                                                    <b>
                                                        @if ($kpi_assign[0]->cof_succession_planing_pool == 1)
                                                            <i class="fas fa-check-circle w3-text-green"></i> Yes
                                                        @else
                                                            <i class="fas fa-times-circle w3-text-red"></i> No
                                                        @endif

                                                    </b>
                                                </td>
                                            @endif
                                            <td class="text-center fw">
                                                <b>
                                                    @if ($kpi_assign[0]->hr_succession_planing_pool == 1)
                                                        <i class="fas fa-check-circle w3-text-green"></i> Yes
                                                    @else
                                                        <i class="fas fa-times-circle w3-text-red"></i> No
                                                    @endif

                                                </b>
                                            </td>
                                            <td class="text-center fw">
                                                <input type="checkbox" id="approved_succession_planing_pool"
                                                    name="approved_succession_planing_pool">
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
                                                <b>
                                                    @if ($kpi_assign[0]->hobu_hipo == 1)
                                                        <i class="fas fa-check-circle w3-text-green"></i> Yes
                                                    @else
                                                        <i class="fas fa-times-circle w3-text-red"></i> No
                                                    @endif

                                                </b>
                                            </td>
                                            @if ($emp->has_cof == 1)
                                                <td class="text-center fw">
                                                    <b>
                                                        @if ($kpi_assign[0]->cof_hipo == 1)
                                                            <i class="fas fa-check-circle w3-text-green"></i> Yes
                                                        @else
                                                            <i class="fas fa-times-circle w3-text-red"></i> No
                                                        @endif

                                                    </b>
                                                </td>
                                            @endif
                                            <td class="text-center fw">
                                                <b>
                                                    @if ($kpi_assign[0]->hr_hipo == 1)
                                                        <i class="fas fa-check-circle w3-text-green"></i> Yes
                                                    @else
                                                        <i class="fas fa-times-circle w3-text-red"></i> No
                                                    @endif

                                                </b>
                                            </td>
                                            <td class="text-center fw">
                                                <input type="checkbox" id="approved_hipo" name="approved_hipo"
                                                    value="1">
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
                                                    <b>

                                                        @if ($kpi_assign[0]->hobu_training_recommended == 1)
                                                            <i class="fas fa-check-circle w3-text-green"></i> Yes
                                                        @else
                                                            <i class="fas fa-times-circle w3-text-red"></i> No
                                                        @endif
                                                    </b>


                                                </td>
                                                @if ($emp->has_cof == 1)
                                                    <td class="text-center fw">
                                                        <b>

                                                            @if ($kpi_assign[0]->cof_training_recommended == 1)
                                                                <i class="fas fa-check-circle w3-text-green"></i> Yes
                                                            @else
                                                                <i class="fas fa-times-circle w3-text-red"></i> No
                                                            @endif
                                                        </b>
                                                    </td>
                                                @endif
                                                <td class="text-center fw">
                                                    <b>

                                                        @if ($kpi_assign[0]->hr_training_recommended == 1)
                                                            <i class="fas fa-check-circle w3-text-green"></i> Yes
                                                        @else
                                                            <i class="fas fa-times-circle w3-text-red"></i> No
                                                        @endif
                                                    </b>


                                                </td>
                                                <td class="text-center fw">

                                                    <input type="checkbox" id="approve_training_recommended"
                                                        name="approve_training_recommended" value="1">
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>

                                </table>
                            </div>

                            <div class=" mt-2">
                                <span class="fw-bold">Salary Recommendation [LM]</span>
                                <br>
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
                                            <td class="text-center"> <span id="current_gross">
                                                    {{ $kpi_assign[0]->gross_salary }} </span></td>
                                            <td class="text-center">{{ $kpi_assign[0]->incremented_amount }}</td>
                                            <td class="text-center">{{ $kpi_assign[0]->lm_salary_increment }}</td>
                                            <td class="text-center">
                                                {{ $kpi_assign[0]->gross_salary + $kpi_assign[0]->incremented_amount + $kpi_assign[0]->lm_salary_increment }}
                                            </td>

                                            <td class="text-start">

                                                {{ substr($kpi_assign[0]->remarks, 0, 30) }}
                                                @if (strlen($kpi_assign[0]->remarks) > 20)
                                                    <br>
                                                    {{ substr($kpi_assign[0]->remarks, 20) }}
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>

                            <div class=" mt-2">
                                <span class="fw-bold">Salary Recommendation [HoBu]</span>
                                <br>
                                <table class="table table-bordered table-sm mt-2">
                                    <thead class="table-light">
                                        <th class="text-center" width="20">Current Salary</th>
                                        <th class="text-center" width="20">Increased Amount</th>
                                        <th class="text-center" width="20">Recommended Salary</th>
                                        <th class="text-center" width="40">Comments & Remarks</th>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center gross_sal" width="20">
                                                {{ $kpi_assign[0]->gross_salary }}</td>
                                            <td class="text-center" width="20">
                                                {{ $kpi_assign[0]->hobu_salary_increment }}</td>

                                            <td class="text-center" width="20">
                                                {{ $kpi_assign[0]->gross_salary + $kpi_assign[0]->hobu_salary_increment }}
                                            </td>

                                            <td class="text-start" width="40">
                                                {{ substr($kpi_assign[0]->hobu_recommendation, 0, 30) }}
                                                @if (strlen($kpi_assign[0]->hobu_recommendation) > 20)
                                                    <br>
                                                    {{ substr($kpi_assign[0]->hobu_recommendation, 20) }}
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>

                            @if ($emp->has_cof == 1)
                                <div class=" mt-2">
                                    <span class="fw-bold">Salary Recommendation [CoF]</span>
                                    <br>
                                    <table class="table table-bordered table-sm mt-2">
                                        <thead class="table-light">
                                            <th class="text-center" width="20">Current Salary</th>
                                            <th class="text-center" width="20">Increased Amount</th>
                                            <th class="text-center" width="20">Recommended Salary</th>
                                            <th class="text-center" width="40">Comments & Remarks</th>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-center" width="20">{{ $kpi_assign[0]->gross_salary }}
                                                </td>
                                                <td class="text-center" width="20">
                                                    {{ $kpi_assign[0]->cof_salary_increment }}</td>
                                                <td class="text-center" width="20">
                                                    {{ $kpi_assign[0]->gross_salary + $kpi_assign[0]->cof_salary_increment }}
                                                </td>

                                                <td class="text-start" width="40">
                                                    {{ substr($kpi_assign[0]->cof_recommendation, 0, 30) }}
                                                    @if (strlen($kpi_assign[0]->cof_recommendation) > 20)
                                                        <br>
                                                        {{ substr($kpi_assign[0]->cof_recommendation, 20) }}
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                            @endif


                            <div class=" mt-2">
                                <span class="fw-bold">Salary Recommendation [HR]</span>
                                <br>
                                <table class="table table-bordered table-sm mt-2">
                                    <thead class="table-light">
                                        <th class="text-center" width="20">Current Salary</th>
                                        <th class="text-center" width="20">Increased Amount</th>
                                        <th class="text-center" width="20">Recommended Salary</th>
                                        <th class="text-center" width="40">Comments & Remarks</th>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center" width="20">{{ $kpi_assign[0]->gross_salary }}
                                            </td>
                                            <td class="text-center" width="20">
                                                {{ $kpi_assign[0]->hr_salary_increment }}</td>
                                            <td class="text-center" width="20">
                                                {{ $kpi_assign[0]->gross_salary + $kpi_assign[0]->hr_salary_increment }}
                                            </td>

                                            <td class="text-start" width="40">
                                                {{ substr($kpi_assign[0]->hr_recommendation, 0, 30) }}
                                                @if (strlen($kpi_assign[0]->hr_recommendation) > 20)
                                                    <br>
                                                    {{ substr($kpi_assign[0]->hr_recommendation, 20) }}
                                                @endif
                                                {{--
                                                {{ substr($kpi_assign[0]->hr_recommendation, 0, 10) }}
                                                @if (strlen($kpi_assign[0]->hr_recommendation) > 20)
                                                    <br>
                                                    {{ substr($kpi_assign[0]->hr_recommendation, 90) }}
                                                @endif --}}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>

                            <div class="mb-2 mt-3">
                                <div class="w3-blue fw-bold p-1">
                                    <b>Final Approved</b>
                                </div>

                                <div class="row mt-2">

                                    <div class="col-md-4 form-check " style="padding-left: 12px;">
                                        <input class="form-check-input" type="checkbox" id="incrementCheckbox"
                                            name="increment" value="1">
                                        <label class="form-check-label" for="incrementCheckbox">
                                            <b>Increment Approved</b>
                                        </label>
                                    </div>

                                    <div class="col-md-2" id="present_salary_div">

                                        <label class="form-check-label" for="incrementCheckbox">
                                            <b>Present Salary</b>
                                        </label>

                                        <input class="form-control " type="text" id="present_salary" name=""
                                            value="{{ $kpi_assign[0]->gross_salary }}" disabled>
                                    </div>

                                    <div class="col-md-3" id="">
                                        <label class="form-check-label" for="">
                                            <b>Approved Increse Amount</b>
                                        </label>

                                        <input class="form-control " type="text" id="approved_increment"
                                            name="approved_increment" value="" disabled>
                                    </div>
                                    <div class="col-md-2" id="total_gross_amount_div">
                                        <label class="form-check-label fw-bold" for="">
                                            {{-- New Gross Amount --}}
                                            Approved Salary
                                        </label>

                                        <input class="form-control " type="text" id="gross_recommended_amount"
                                            name="gross_recommended_amount" value="" disabled>
                                    </div>
                                </div>
                            </div>


                            {{-- @if ($kpi_assign[0]->promotionCheckbox == 1) --}}
                            <div class=" mt-2">
                                <span class="fw-bold">Promotion Recommendation</span>
                                <br>

                                <table class="table table-bordered table-sm mt-2 small">
                                    <thead>
                                        <tr>
                                            <th class="text-center">Current <br> Designation</th>
                                            <th class="text-center">LM Recommended <br> Designation</th>
                                            <th class="text-center">HoBu <br> Recommended Designation</th>
                                            @if ($emp->has_cof == 1)
                                                <th class="text-center">CoF Recommended <br> Designation</th>
                                            @endif
                                            <th class="text-center">HR Recommended <br> Designation</th>
                                            <th class="text-center w3-blue">Approved <br> <small>(checked if yes)</small>
                                            </th>
                                            <th class="text-center hr-recommended-designation d-none ">Approved
                                                <br> Designation
                                            </th>
                                            </th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center">
                                                <b>{{ $kpi_assign[0]->desig_name }}</b>
                                            </td>
                                            <td class="text-center fw">
                                                @if ($kpi_assign[0]->promotionCheckbox == 1)
                                                    <b class="">{{ $kpi_assign[0]->lm_recomended_designation }}</b>
                                                @else
                                                    <span> <i class="fas fa-times-circle w3-text-red"></i> No</span>
                                                @endif
                                            </td>
                                            <td class="text-center fw">

                                                @if ($kpi_assign[0]->HoBupromotionCheckbox == 1)
                                                    <b
                                                        class="value_desi">{{ $kpi_assign[0]->hobu_recomended_designation }}</b>
                                                @else
                                                    <span> <i class="fas fa-times-circle w3-text-red"></i> No</span>
                                                @endif
                                            </td>
                                            @if ($emp->has_cof == 1)
                                                <td class="text-center fw">
                                                    @if ($kpi_assign[0]->cof_promotionCheckbox == 1)
                                                        <b
                                                            class="value_desi">{{ $kpi_assign[0]->cof_recomended_designation }}</b>
                                                    @else
                                                        <span> <i class="fas fa-times-circle w3-text-red"></i> No</span>
                                                    @endif
                                                </td>
                                            @endif
                                            <td class="text-center fw">

                                                @if ($kpi_assign[0]->HR_promotionCheckbox == 1)
                                                    <b
                                                        class="value_desi">{{ $kpi_assign[0]->hr_recomended_designation }}</b>
                                                @else
                                                    <span> <i class="fas fa-times-circle w3-text-red"></i> No</span>
                                                @endif

                                            </td>
                                            <td class="text-center">
                                                <input type="checkbox" id="approved_designation"
                                                    name="approved_designation" value="1">
                                            </td>
                                            <td class="hr-recommended-designation d-none">
                                                <input type="text" class="form-control" id="approved_designation_name"
                                                    name="approved_designation_name" placeholder="Enter Designation">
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
        $('#incrementCheckbox').change(function() {
            if ($(this).is(':checked')) {
                $('#approved_increment').removeAttr('disabled');
            } else {
                $('#approved_increment').attr('disabled', true);
            }
        });

        $('#approved_designation').change(function() {
            if ($(this).is(':checked')) {
                $('.hr-recommended-designation').removeClass('d-none');
                $('#approved_designation_name').val($(".value_desi").html());
            } else {
                $('.hr-recommended-designation').addClass('d-none');
                $('#approved_designation_name').val('');

            }
        });
        $("#gross_recommended_amount").val($(".gross_sal").html());

        $('#approved_increment').on('input', function() {
            $('#gross_recommended_amount').val(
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
                hr_salary_increment: $('#hr_salary_increment').val(),
                kpi_score: $('.fourty_percent_of_achived_weight')
                    .text(), // This should be populated from KPI evaluation
                total_score: $('.total_perforance')
                    .text(), // Initially same as core score, will be updated with KPI
                approved_designation: $('#approved_designation').is(':checked') ? 1 : 0,
                approved_succession_planing_pool: $('#approved_succession_planing_pool').is(':checked') ? 1 : 0,
                approved_hipo: $('#approved_hipo').is(':checked') ? 1 : 0,
                approve_training_recommended: $('#approve_training_recommended').is(':checked') ? 1 : 0,
                approved_increment: $('#approved_increment').val(),
                approved_designation_name: $('#approved_designation_name').val(),
            };

            // Show loading state
            const submitBtn = $('button[onclick="submitAppraisal()"]');
            const originalText = submitBtn.text();
            submitBtn.prop('disabled', true).text('Submitting...');

            // Send AJAX request
            $.ajax({
                url: '{{ route('appraisal.final.save') }}',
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
