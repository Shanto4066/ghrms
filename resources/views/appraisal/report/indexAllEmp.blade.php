@extends('../layout/' . $layout)
@section('subhead')
    <title>Appraisal Report</title>
@endsection
@section('subcontent') 
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Appraisal Report</h2>
    </div>
    <div class="box p-5">
        <div class="intro-y d-flex flex-wrap align-items-end justify-content-between gap-3 mt-3 mb-3 report-filter">
            <div class="d-flex flex-wrap align-items-end gap-3">
                <div class="filter-field">
                    <label class="fs-sm fw-medium mb-1">Company Type</label>
                    <select class="form-control form-control-sm w-100" id="company_type" name="company_type">
                        <option value="">All</option>
                        <option value="BU">BU</option>
                        <option value="SBU">SBU</option>
                        <option value="BO">BO</option>
                    </select>
                </div>
                <div class="filter-field">
                    <label class="fs-sm fw-medium mb-1">Company</label>
                    <select class="form-control form-control-sm w-100" id="company_id" name="company_id">
                        <option value="">All Companies</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary filter-btn" id="btn_search">
                        <i data-feather="search" class="w-4 h-4 me-1"></i> Search
                    </button>
                    <button type="button" class="btn btn-outline-secondary filter-btn" id="btn_reset">
                        <i data-feather="rotate-ccw" class="w-4 h-4 me-1"></i> Reset
                    </button>
                </div>
            </div>
            <div>
                <button type="button" class="btn btn-primary filter-btn" onclick="exportExcel()">
                    <i data-feather="file-text" class="w-4 h-4 me-1"></i> Excel
                </button>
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
                        <th>Employee ID</th>
                        <th>Employee Details</th>
                        <th>Company</th>
                        <th>Office</th>
                        <th>ID & Job Age</th>
                        <th>Self</th>
                        <th>Score</th>
                        <th>Gross Salary</th>
                        <!-- <th>Previous Incremented Amount</th> -->
                        <th>Employee Remarks</th>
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
                        <tr class="emp-row" data-company="{{ strtolower(trim($eas->company)) }}">
                            <td>{{ $eas->emp_code }}</td>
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
                            <!-- <td>
                                @foreach ($salaryHistory[$eas->emp_mid] ?? [] as $item)
                                    {{ \Carbon\Carbon::parse($item->effective_from)->format('Y') }}:
                                    @if ($item->changed_salary != 0)
                                        <b>BDT {{ $item->changed_salary }}</b>
                                    @else
                                        <b>0</b>
                                    @endif
                                    <br>
                                @endforeach
                            </td> -->
                            <td>
                                @if ($eas->emp_note)
                                    {{ $eas->emp_note }}
                                @else
                                    <span class="badge-danger">-</span>
                                @endif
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
                                    LM:<span class="badge-danger">-</span>
                                @endif
                                <br>
                                @if ($eas->HoBupromotionCheckbox == 1)
                                    Hobu: <span class="w3-text-black">Yes
                                        (<b>{{ $eas->hobu_recomended_designation }}</b>)</span>
                                @else
                                    Hobu: <span class="badge-danger">-</span>
                                @endif
                                <br>
                                @if ($eas->HR_promotionCheckbox == 1)
                                    HR: <span class="w3-text-black">Yes
                                        (<b>{{ $eas->hr_recomended_designation }}</b>)</span>
                                @else
                                    HR: <span class="badge-danger">-</span>
                                @endif


                            </td>
                            <td>{{ $eas->remarks }}</td>
                            <td>{{ $eas->hobu_recommendation }}</td>
                            <td>{{ $eas->hr_recommendation }}</td>
                        </tr>
                    @endforeach
                    <tr class="no-data-row" style="display:none;">
                        <td colspan="15" class="text-center">No data found</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    @push('css')
        <style>
            .report-filter .filter-field {
                width: 260px;
                max-width: 100%;
            }

            .report-filter .filter-btn {
                height: 34px;
                display: inline-flex;
                align-items: center;
                padding: 0 14px;
                white-space: nowrap;
            }

            .report-filter .select2-container .select2-selection--single {
                height: 34px;
            }
        </style>
    @endpush
@endsection
@section('script')
    <script>
        $('#company_type').select2({
            width: '100%'
        });
        $('#company_id').select2({
            placeholder: 'All Companies',
            allowClear: true,
            width: '100%'
        });

        // company names (lowercased) of the currently selected type
        var typeCompanyNames = [];

        function normalizeName(name) {
            return $.trim(name || '').toLowerCase();
        }

        $('#company_type').on('change', function() {
            var companyType = $(this).val();
            var $company = $('#company_id');

            typeCompanyNames = [];
            $company.empty().append('<option value="">All Companies</option>').val('').trigger('change');
            if (!companyType) {
                $company.select2({
                    placeholder: 'All Companies',
                    allowClear: true,
                    width: '100%'
                });
                return;
            }

            $.ajax({
                url: "{{ route('pimgetCompany') }}",
                type: 'GET',
                data: {
                    pType: companyType
                },
                success: function(response) {
                    $.each(response.data || [], function(index, item) {
                        $company.append(new Option(item.name, item.id));
                        typeCompanyNames.push(normalizeName(item.name));
                    });
                    $company.select2({
                        placeholder: '=Select ' + companyType + '=',
                        allowClear: true,
                        width: '100%'
                    });
                }
            });
        });

        $('#btn_search').on('click', function() {
            var companyType = $('#company_type').val();
            var companyName = $('#company_id').val() ? normalizeName($('#company_id option:selected').text()) : '';
            var visible = 0;

            $('.filtered-data .emp-row').each(function() {
                var rowCompany = $(this).data('company') + '';
                var show = true;

                if (companyName) {
                    show = rowCompany === companyName;
                } else if (companyType) {
                    show = typeCompanyNames.indexOf(rowCompany) !== -1;
                }

                $(this).toggle(show);
                if (show) visible++;
            });

            $('.filtered-data .no-data-row').toggle(visible === 0);
        });

        $('#btn_reset').on('click', function() {
            $('#company_type').val('').trigger('change');
            $('.filtered-data .emp-row').show();
            $('.filtered-data .no-data-row').hide();
        });

        function exportExcel() {
            var companyType = $('#company_type').val();
            var company = $('#company_id').val() ? $.trim($('#company_id option:selected').text()) : '';
            var period_id = $("#period_id").val();

            // Create URL with query parameters
            var url = "{{ route('appraisal.report.export') }}";
            var params = new URLSearchParams();
            if (companyType) params.append('comp_type', companyType);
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
