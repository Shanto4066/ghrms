@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee KPI</title>
    <style>
        .titles_blue {
            color: cornflowerblue;
            font-size: 11px;
        }
    </style>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Employee KPI</h2>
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
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-label-group in-border mt-3">
                                        <select class="custom-select w-100 form-control select2 " id="period_id"
                                            name="period_id" form="leave-search">
                                            <option value="">ALL</option>
                                            @foreach ($periods as $item)
                                                <option value="{{ $item->id }}">{{ $item->start_date }} ~
                                                    {{ $item->end_date }}</option>
                                            @endforeach
                                        </select>
                                        <label for="status">Period</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-label-group in-border mt-3">
                                        <select name="frequency" id="frequency" class="form-control">
                                            <option value="">=Frequency=</option>
                                            <option value="Weekly">Weekly</option>
                                            <option value="Monthly">Monthly</option>
                                            <option value="Quarterly">Quarterly</option>
                                            <option value="Yearly">Yearly</option>
                                        </select>
                                        <label for="status">Frequency</label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-label-group in-border mt-3">
                                        <select class="custom-select w-100 form-control select2 " id="frequency_value"
                                            name="frequency_value" form="leave-search">
                                            <option value="">ALL</option>

                                        </select>
                                        <label for="status">Frequency Value</label>
                                    </div>
                                </div>
                            </div>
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
                                            <input type="text" class="form-control form-control-sm" name="period"
                                                placeholder="Period" value="01-01-2022 to 31-12-2023" readonly>
                                        </td>
                                        <td class="">
                                            <input type="text" class="form-control form-control-sm" name="kra_name"
                                                value="Bug Fixing" placeholder="KRA Name" readonly>
                                        </td>
                                        <td class="">
                                            <input type="text" class="form-control form-control-sm" name="kpi_name"
                                                value="1st softare update" placeholder="KPI Name" readonly>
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
                                            <input type="text" readonly class="form-control form-control-sm"
                                                value="10" name="weight" placeholder="Weight">
                                        </td>
                                        <td>
                                            <input type="text" value="08" class="form-control form-control-sm"
                                                name="target" placeholder="Target" readonly>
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
    <script>
        $('#period_id').select2();
        $('#frequency').select2();
        $('#frequency_value').select2();

        // Function to update frequency value options based on selected frequency
        $('#frequency').on('change', function() {
            var frequency = $(this).val();
            var $frequencyValue = $('#frequency_value');

            if (frequency === 'Weekly') {
                // Add Week-01 to Week-53
                $frequencyValue.empty().append('<option value="">=Weekly Value=</option>');
                for (var i = 1; i <= 53; i++) {
                    var weekNum = i.toString().padStart(2, '0');
                    $frequencyValue.append('<option value="' + weekNum + '">Week-' + weekNum + '</option>');
                }
            } else if (frequency === 'Monthly') {
                // Add months
                $frequencyValue.empty().append('<option value="">=Monthly Value=</option>');
                var months = [{
                        name: 'Jan',
                        value: '1'
                    },
                    {
                        name: 'Feb',
                        value: '2'
                    },
                    {
                        name: 'Mar',
                        value: '3'
                    },
                    {
                        name: 'Apr',
                        value: '4'
                    },
                    {
                        name: 'May',
                        value: '5'
                    },
                    {
                        name: 'Jun',
                        value: '6'
                    },
                    {
                        name: 'Jul',
                        value: '7'
                    },
                    {
                        name: 'Aug',
                        value: '8'
                    },
                    {
                        name: 'Sep',
                        value: '9'
                    },
                    {
                        name: 'Oct',
                        value: '10'
                    },
                    {
                        name: 'Nov',
                        value: '11'
                    },
                    {
                        name: 'Dec',
                        value: '12'
                    }
                ];
                months.forEach(function(month) {
                    $frequencyValue.append('<option value="' + month.value + '">' + month.name +
                        '</option>');
                });
            } else if (frequency === 'Quarterly') {
                // Add quarters
                $frequencyValue.empty().append('<option value="">=Quarterly Value=</option>');
                for (var i = 1; i <= 4; i++) {
                    $frequencyValue.append('<option value="Q' + i + '">Q' + i + '</option>');
                }
            } else if (frequency === 'Yearly') {
                // Get years from period
                $frequencyValue.empty().append('<option value="">=Yearly Value=</option>');
                var selectedPeriod = $('#period_id option:selected').text();

                // Clear existing options
                $frequencyValue.empty();

                if (selectedPeriod == "ALL") {
                    $frequencyValue.append('<option value="">Select Period First</option>');
                    $('#period_id').select2('open');
                } else {
                    $frequencyValue.append('<option value="">=Frequency Value=</option>');
                    var periodStartDate = selectedPeriod.split('~')[0].trim();
                    var periodEndDate = selectedPeriod.split('~')[1].trim();
                    var startYear = new Date(periodStartDate).getFullYear();
                    var endYear = new Date(periodEndDate).getFullYear();

                    for (var year = startYear; year <= endYear; year++) {
                        $frequencyValue.append('<option value="' + year + '">' + year + '</option>');
                    }
                }
            }

            // Trigger change event to update select2
            $frequencyValue.trigger('change');
        });

        // Also update frequency values when period changes (for yearly frequency)
        $('#period_id').on('change', function() {
            if ($('#frequency').val() === 'Yearly') {
                $('#frequency').trigger('change');
            }
        });
    </script>
@endsection
