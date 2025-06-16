@extends('../layout/' . $layout)
@section('subhead')
    <title>Appraisal Report</title>
@endsection
@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Appraisal Report</h2>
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
                    </div>
                </div>
            </div>

        </div>

        <div class="table-responsive">

            <table class="table  table-hover table-striped border table-bordered table-hover" id="EntryTable"
                width="100%">
                <thead>
                    <tr class="intro-y-">
                        <th>Employee Details</th>
                        <th>Designation & Department</th>
                        <th>Company</th>
                        <th>KPI Score</th>
                        <th>LM Evaulation</th>
                        <th>Auto Increment</th>
                        <th>LM Increment Amount</th>
                        <th>HoBu Increment Amount</th>
                        <th>HR Increment Amount</th>
                        <th>Final Approved Amount</th>
                        <th>LM Remarks</th>
                        <th>HoBu Remarks</th>
                        <th>HR Remarks</th>
                        <th>Final Remarks</th>
                    </tr>
                </thead>
                <tbody class="filtered-data">
                    @foreach ($EmpAppraisalScores as $eas)
                        <tr>
                            <td>
                                {{ $eas->full_name }}
                                <br>
                                <span class="w3-text-blue">{{ $eas->emp_code }}</span>
                                <br>
                                <small class="w3-text-black">{{ $eas->job_age }}</small>
                            </td>
                            <td>
                                {{ $eas->desig_name }}
                                <br>
                                <span class="w3-text-blue">{{ $eas->depart_name }}</span>
                            </td>
                            <td>{{ $eas->company }}</td>
                            <td>{{ $eas->kpi_score }}</td>
                            <td>{{ $eas->core_score }}</td>
                            <td>{{ $eas->incremented_amount }}</td>
                            <td>{{ $eas->lm_salary_increment }}</td>
                            <td>{{ $eas->hobu_salary_increment }}</td>
                            <td>{{ $eas->hr_salary_increment }}</td>
                            <td>{{ $eas->approved_increment }}</td>
                            <td>{{ $eas->remarks }}</td>
                            <td>{{ $eas->hobu_recommendation }}</td>
                            <td>{{ $eas->hr_recommendation }}</td>
                            <td>
                                <span class="w3-text-blue">{{ $eas->final_note }}</span>
                            </td>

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
                        $('.filtered-data').append('<tr><td colspan="11" class="text-center">No data found</td></tr>');
                        return;
                    }
                    $.each(response, function(index, value) {
                        $('.filtered-data').append(
                            `<tr>
                                <td>${value.full_name} <br>

                                    <span class="w3-text-blue">${value.emp_code}</span>
                                    <br>
                                    <small class="w3-text-black">${value.job_age}</small>
                                    </td>
                                <td>${value.desig_name}<br><span class="w3-text-blue">${value.depart_name}</span></td>
                                <td>${value.company}</td>
                                <td>${value.kpi_score}</td>
                                <td>${value.core_score}</td>
                                <td>${value.incremented_amount}</td>
                                <td>${value.lm_salary_increment}</td>
                                <td>${value.hobu_salary_increment}</td>
                                <td>${value.remarks}</td>
                                <td>${value.hobu_recommendation}</td>
                                <td><textarea name="" id="" cols="10" rows="1"></textarea></td>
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
                        $('.filtered-data').append('<tr><td colspan="11" class="text-center">No data found</td></tr>');
                        return;
                    }
                    $.each(response, function(index, value) {
                        $('.filtered-data').append(
                            `<tr>
                                <td>${value.full_name} <br>

                                    <span class="w3-text-blue">${value.emp_code}</span>
                                    <br>
                                    <small class="w3-text-black">${value.job_age}</small>
                                    </td>
                                <td>${value.desig_name}<br><span class="w3-text-blue">${value.depart_name}</span></td>
                                <td>${value.company}</td>
                                <td>${value.kpi_score}</td>
                                <td>${value.core_score}</td>
                                <td>${value.incremented_amount}</td>
                                <td>${value.lm_salary_increment}</td>
                                <td>${value.hobu_salary_increment}</td>
                                <td>${value.remarks}</td>
                                <td>${value.hobu_recommendation}</td>
                                <td><textarea name="" id="" cols="10" rows="1"></textarea></td>
                            </tr>`
                        );

                    });
                }
            });
        });
    </script>
@endsection
