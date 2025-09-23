@extends('../layout/' . $layout)
@section('subhead')
    <title>Appraisal Report</title>
@endsection
@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Appraisal Report</h2>
    </div>
    <div class="box p-5">
        <div class="intro-y d-flex flex-row-reverse mt-5">
            <div class="text-right">
                <button class="btn btn-primary w-20 mr-2" onclick="exportExcel()"><i data-feather="file-text"
                        class="w-4 h-4 mr-2"></i> Excel</button>
            </div>
        </div>

        <div class="row">
            <div class="table-responsive">
                <div class="row pt-0 mt-1 mb-1">
                    {{-- <div class="col-md-6">
                        <div class="form-label-group in-border mt-3">
                            <select class="custom-select w-100 form-control select2 department_list" id="comp_name"
                                name="comp_name" form="attendance-search">
                                <option value="">All Company</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->cname }}">{{ $company->cname }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-label-group in-border mt-3">
                            <select class="custom-select w-100 form-control select2 department_list" id="period_id"
                                name="period_id" form="attendance-search">
                                <option value="">KPI Period</option>
                                @foreach ($periods as $period)
                                    <option value="{{ $period->id }}">{{ $period->period }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div> --}}
                </div>
            </div>

        </div>

        <div class="table-responsive">

            <table class="table  table-hover table-striped border table-bordered table-hover" id="EntryTable"
                width="100%">
                <thead>
                    <tr class="intro-y">
                        <th>Employee Details</th>
                        <th>Company</th>
                        <th>Office</th>
                        <th>ID & Job Age</th>
                        <th>Self</th>
                        <th>Score</th>
                        <th>Gross Salary</th>
                        <th>Previous Incremented Amount</th>
                        <th>LM Recommendation</th>
                        <th>HOBU Recommendation</th>
                        <th>HR Recommendation</th>
                        <th>Promotions</th>
                        <th>LM Remarks</th>
                        <th>HoBu Remarks</th>
                        <th>HR Remarks</th>
                    </tr>
                </thead>
                <tbody class="filtered-data">
                    @foreach ($EmpAppraisalScores as $eas)
                        <tr>
                            <td>
                                {{ $eas->full_name }}
                                <br>
                                {{ $eas->desig_name }}
                                <br>
                                {{ $eas->depart_name }}
                                <br>
                                <small class="w3-text-black">{{ $eas->company }}</small>
                            </td>
                            <td>{{ $eas->company }}</td>
                            <td>{{ $eas->office_location }}</td>
                            <td>
                                <span class="">{{ $eas->emp_code }} | {{ $eas->machine_id }}</span>
                                <br>
                                <small class="w3-text-black">{{ $eas->doj }} | {{ $eas->job_age }}</small>
                            </td>
                            <td>
                                @php
                                    $retVal = number_format(($eas->avg_own_percent * 60) / 100, 2);
                                    if ($retVal > 60) {
                                        $retVal = 60;
                                    } else {
                                        $retVal = $retVal;
                                    }
                                @endphp
                                Self KPI: <b>{{ $retVal }}</b>
                            </td>
                            <td>KPI: <b>{{ $eas->kpi_score }}</b>
                                <br>
                                Core: <b>{{ $eas->core_score }}</b>
                            </td>

                            <td><b>BDT {{ number_format($eas->gross_salary, 0) }}</b></td>
                            <td>
                                @php

                                    $datas = DB::table('salary_ms')
                                        ->selectRaw(
                                            'id,emp_mid,entry_type,
                                        gross_salary,
                                        status,
                                        effective_from,
                                        gross_salary - COALESCE(
                                            LAG(gross_salary) OVER (PARTITION BY emp_mid ORDER BY effective_from),
                                            gross_salary
                                        ) AS changed_salary,f_month_to_year(TIMESTAMPDIFF(MONTH,LAG(effective_from) OVER (PARTITION BY emp_mid ORDER BY effective_from),effective_from)) AS diff_months',
                                        )
                                        ->where('emp_mid', $eas->emp_mid)
                                        ->orderBy('effective_from', 'desc')
                                        ->limit(3)
                                        ->get();
                                @endphp
                                @foreach ($datas as $item)
                                    {{ \Carbon\Carbon::parse($item->effective_from)->format('Y') }}:
                                    @if ($item->changed_salary != 0)
                                        <b>BDT {{ $item->changed_salary }}</b>
                                    @else
                                        <b>0</b>
                                    @endif
                                    <br>
                                @endforeach
                            </td>
                            <td><b>BDT {{ number_format($eas->incremented_amount + $eas->lm_salary_increment, 0) }}</b>

                                @if ($eas->incremented_amount)
                                    <b>({{ number_format((($eas->incremented_amount + $eas->lm_salary_increment) / $eas->gross_salary) * 100, 2) }}%)</b>
                                {{-- @else
                                    - --}}
                                @endif

                                <br>
                                <small>Market adj.: {{ number_format($eas->lm_salary_increment, 0) }}</small>
                                <br>
                                <small>Auto Inc.: {{ number_format($eas->incremented_amount, 0) }}</small>
                            </td>
                            <td>
                                <b>BDT {{ number_format($eas->hobu_salary_increment, 0) }}</b>
                                @if ($eas->hobu_salary_increment)
                                    <b>({{ number_format(($eas->hobu_salary_increment / $eas->gross_salary) * 100, 2) }}%)</b>
                                {{-- @else
                                    - --}}
                                @endif
                            </td>


                            <td>
                                <b>BDT {{ number_format($eas->hr_salary_increment, 0) }}</b>

                                @if ($eas->hr_salary_increment)

                                    <b>
                                        ({{ number_format(($eas->hr_salary_increment / $eas->gross_salary) * 100, 2) }}%)
                                    </b>
                                {{-- @else
                                    - --}}
                                @endif

                            </td>

                            <td>
                                @if ($eas->promotionCheckbox == 1)
                                    LM: <span class="w3-text-black">Yes</span>
                                    (<b>{{ $eas->lm_recomended_designation }}</b>)
                                @else
                                    LM:<span class="badge-danger">No</span>
                                @endif
                                <br>
                                @if ($eas->HoBupromotionCheckbox == 1)
                                    Hobu: <span class="w3-text-black">Yes
                                        (<b>{{ $eas->hobu_recomended_designation }}</b>)</span>
                                @else
                                    Hobu: <span class="badge-danger">No</span>
                                @endif
                                <br>
                                @if ($eas->HR_promotionCheckbox == 1)
                                    HR: <span class="w3-text-black">Yes
                                        (<b>{{ $eas->hr_recomended_designation }}</b>)</span>
                                @else
                                    HR: <span class="badge-danger">No</span>
                                @endif


                            </td>
                            <td>{{ $eas->remarks }}</td>
                            <td>{{ $eas->hobu_recommendation }}</td>
                            <td>{{ $eas->hr_recommendation }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('styles')
    @endpush
@endsection
@section('script')
    <script>
        function exportExcel() {
            var company = $("#comp_name").val();
            var period_id = $("#period_id").val();

            // Create URL with query parameters
            var url = "{{ route('appraisal.report.export') }}";
            var params = new URLSearchParams();
            if (company) params.append('comp_name', company);
            if (period_id) params.append('period_id', period_id);

            // Redirect to export URL
            window.location.href = url + '?' + params.toString();
        }

        $("#comp_name").on("change", function() {
            var selectedCompany = $(this).val();


            $.ajax({

                url: "{{ route('appraisal.report.filter') }}",
                type: 'GET',
                data: {
                    comp_name: selectedCompany,
                    period_id: $("#period_id").val()
                },
                success: function(response) {
                    // Update the table with the filtered data
                    $('.filtered-data').empty();
                    if (response.length === 0) {
                        $('.filtered-data').append(
                            '<tr><td colspan="11" class="text-center">No data found</td></tr>');
                        return;
                    }
                    $.each(response, function(index, value) {
                        $('.filtered-data').append(
                            `<tr>
                                <td>
                                {{ $eas->full_name }}
                                <br>
                                <span class="w3-text-blue">{{ $eas->emp_code }}</span>
                                <br>
                                <small class="w3-text-black">{{ $eas->doj }} | {{ $eas->job_age }}</small>
                            </td>
                            <td>
                                {{ $eas->desig_name }}
                                <br>
                                <span class="w3-text-blue">{{ $eas->depart_name }}</span>
                                <br>
                                <small class="w3-text-black">{{ $eas->company }}</small>
                            </td>
                            <td>KPI: <b>{{ $eas->kpi_score }}</b>
                                <br>
                                Core: <b>{{ $eas->core_score }}</b>
                            </td>
                            <td><b>BDT {{ number_format($eas->gross_salary, 0) }}</b></td>

                            <td><b>BDT {{ number_format($eas->incremented_amount + $eas->lm_salary_increment, 0) }}</b>
                                <b>({{ number_format((($eas->incremented_amount + $eas->lm_salary_increment) * 100) / ($eas->gross_salary + $eas->incremented_amount + $eas->lm_salary_increment), 2) }}%)</b>
                                <br>
                                <small>Market adj.: {{ number_format($eas->lm_salary_increment, 0) }}</small>
                                <br>
                                <small>Auto Inc.: {{ number_format($eas->incremented_amount, 0) }}</small>
                            </td>
                            <td>
                                <b>BDT {{ number_format($eas->hobu_salary_increment, 0) }}</b>
                               <b>({{ number_format(($eas->hobu_salary_increment * 100) / ($eas->gross_salary + $eas->hobu_salary_increment), 2) }}%)</b>
                            </td>


                            <td>
                                <b>BDT {{ number_format($eas->hr_salary_increment, 0) }}</b>
                               <b> ({{ number_format(($eas->hr_salary_increment * 100) / ($eas->gross_salary + $eas->hr_salary_increment), 2) }}%)</b>
                            </td>
                            <td>
                                @if ($eas->promotionCheckbox == 1)
                                    LM: <span class="w3-text-black">Yes</span> (<b>{{ $eas->lm_recomended_designation }}</b>)
                                @else
                                    LM:<span class="badge-danger">No</span>
                                @endif
                                <br>
                                @if ($eas->HoBupromotionCheckbox == 1)
                                    Hobu: <span class="w3-text-black">Yes (<b>{{ $eas->hobu_recomended_designation }}</b>)</span>
                                @else
                                    Hobu: <span class="badge-danger">No</span>
                                @endif
                                <br>
                                @if ($eas->HR_promotionCheckbox == 1)
                                    HR: <span class="w3-text-black">Yes (<b>{{ $eas->hr_recomended_designation }}</b>)</span>
                                @else
                                    HR: <span class="badge-danger">No</span>
                                @endif


                            </td>
                            <td>{{ $eas->remarks }}</td>
                            <td>{{ $eas->hobu_recommendation }}</td>
                            <td>{{ $eas->hr_recommendation }}</td>
                            </tr>`
                        );

                    });
                }
            });
        });

        $("#period_id").on("change", function() {
            var period_id = $(this).val();


            $.ajax({

                url: "{{ route('appraisal.report.filter') }}",
                type: 'GET',
                data: {
                    period_id: period_id,
                    comp_name: $("#comp_name").val()
                },
                success: function(response) {
                    // Update the table with the filtered data
                    $('.filtered-data').empty();
                    if (response.length === 0) {
                        $('.filtered-data').append(
                            '<tr><td colspan="11" class="text-center">No data found</td></tr>');
                        return;
                    }
                    $.each(response, function(index, value) {
                        $('.filtered-data').append(
                            `<tr>
                                <td>
                                {{ $eas->full_name }}
                                <br>
                                <span class="w3-text-blue">{{ $eas->emp_code }}</span>
                                <br>
                                <small class="w3-text-black">{{ $eas->doj }} | {{ $eas->job_age }}</small>
                            </td>
                            <td>
                                {{ $eas->desig_name }}
                                <br>
                                <span class="w3-text-blue">{{ $eas->depart_name }}</span>
                                <br>
                                <small class="w3-text-black">{{ $eas->company }}</small>
                            </td>
                            <td>KPI: <b>{{ $eas->kpi_score }}</b>
                                <br>
                                Core: <b>{{ $eas->core_score }}</b>
                            </td>
                            <td><b>BDT {{ number_format($eas->gross_salary, 0) }}</b></td>

                            <td><b>BDT {{ number_format($eas->incremented_amount + $eas->lm_salary_increment, 0) }}</b>
                                <b>({{ number_format((($eas->incremented_amount + $eas->lm_salary_increment) * 100) / ($eas->gross_salary + $eas->incremented_amount + $eas->lm_salary_increment), 2) }}%)</b>
                                <br>
                                <small>Market adj.: {{ number_format($eas->lm_salary_increment, 0) }}</small>
                                <br>
                                <small>Auto Inc.: {{ number_format($eas->incremented_amount, 0) }}</small>
                            </td>
                            <td>
                                <b>BDT {{ number_format($eas->hobu_salary_increment, 0) }}</b>
                               <b>({{ number_format(($eas->hobu_salary_increment * 100) / ($eas->gross_salary + $eas->hobu_salary_increment), 2) }}%)</b>
                            </td>


                            <td>
                                <b>BDT {{ number_format($eas->hr_salary_increment, 0) }}</b>
                               <b> ({{ number_format(($eas->hr_salary_increment * 100) / ($eas->gross_salary + $eas->hr_salary_increment), 2) }}%)</b>
                            </td>
                            <td>
                                @if ($eas->promotionCheckbox == 1)
                                    LM: <span class="w3-text-black">Yes</span> (<b>{{ $eas->lm_recomended_designation }}</b>)
                                @else
                                    LM:<span class="badge-danger">No</span>
                                @endif
                                <br>
                                @if ($eas->HoBupromotionCheckbox == 1)
                                    Hobu: <span class="w3-text-black">Yes (<b>{{ $eas->hobu_recomended_designation }}</b>)</span>
                                @else
                                    Hobu: <span class="badge-danger">No</span>
                                @endif
                                <br>
                                @if ($eas->HR_promotionCheckbox == 1)
                                    HR: <span class="w3-text-black">Yes (<b>{{ $eas->hr_recomended_designation }}</b>)</span>
                                @else
                                    HR: <span class="badge-danger">No</span>
                                @endif


                            </td>
                            <td>{{ $eas->remarks }}</td>
                            <td>{{ $eas->hobu_recommendation }}</td>
                            <td>{{ $eas->hr_recommendation }}</td>
                            </tr>`
                        );

                    });
                }
            });
        });
    </script>
@endsection
