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
                            <table class="table table-bordered" id="kpi-table">
                                <thead>
                                    <tr>
                                        <th width="45%">KPI</th>
                                        <th width="25%">KRA</th>
                                        <th width="10%">Weight</th>
                                        <th width="10%">Target</th>
                                        <th width="10%">Achived</th>
                                        <th width="10%">Evaluation</th>
                                        <th width="10%">Agreed</th>
                                        <th width="10%">Disagreed</th>
                                    </tr>
                                </thead>
                                <tbody>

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

        //get filter data
        var periodId = '';
        var frequency = '';
        var frequencyValue = '';
        //get emp_id from $kpi
        var empId = '{{ $kpi[0]->emp_id }}';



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
            periodId = $("#period_id").val();

            getFilterData(periodId, frequency, frequencyValue, empId);
            // Trigger change event to update select2
            $frequencyValue.trigger('change');
        });

        // Also update frequency values when period changes (for yearly frequency)
        $('#period_id').on('change', function() {

            periodId = $(this).val();
            frequency = $('#frequency').val();
            frequencyValue = $('#frequency_value').val();
            getFilterData(periodId, frequency, frequencyValue, empId);

            if ($('#frequency').val() === 'Yearly') {
                $('#frequency').trigger('change');
            }
        });

        //get filter data
        $('#period_id').on('change', function() {
            var periodId = $(this).val();
            var frequency = $('#frequency').val();
            var frequencyValue = $('#frequency_value').val();



        })

        function getFilterData(periodId, frequency, frequencyValue, empId) {
            $.ajax({
                url: "{{ route('kpiAssign.get-filter-data') }}",
                type: "GET",
                data: {
                    period_id: periodId,
                    frequency: frequency,
                    frequency_value: frequencyValue,
                    emp_id: empId
                },
                success: function(response) {

                    // Clear existing table rows
                    $("#kpi-table tbody").empty();

                    response.forEach(function(item) {
                        var row = '<tr class="kpi-row">' +
                            '<td class="m-0 p-0">' +
                            '<input type="text" class="form-control form-control-sm" name="kpi_name" value="' +
                            (item.name || '') + '" placeholder="KPI Name" readonly>' +
                            '</td>' +
                            '<td class="m-0 p-0">' +
                            '<input type="text" class="form-control form-control-sm" name="kra_name" value="' +
                            (item.kra_name || '') + '" placeholder="KRA Name" readonly>' +
                            '</td>' +
                            '<td class="m-0 p-0">' +
                            '<input type="text" readonly class="form-control form-control-sm" value="' +
                            (item.weight || '') + '" name="weight" placeholder="Weight">' +
                            '</td>' +
                            '<td class="m-0 p-0">' +
                            '<input type="text" value="' + (item.target || '') +
                            '" class="form-control form-control-sm" name="target" placeholder="Target" readonly>' +
                            '</td>' +
                            '<td class="m-0 p-0">' +
                            '<input type="text" class="form-control form-control-sm" name="achived" value="' +
                            (item.achieved || '') + '" placeholder="achived" readonly>' +
                            '</td>' +
                            '<td class="m-0 p-0">' +
                            '<input type="text" class="form-control form-control-sm" name="evaluation" value="' +
                            (item.evaluation || '') + '" placeholder="evaluation">' +
                            '</td>' +

                            '<td class="m-0 p-0 text-center">' +
                            '<input type="checkbox" class="form-check-input ml-2 agreed-disagreed" name="agreed"  placeholder="evaluation">' +
                            '</td>' +

                            '<td class="m-0 p-0 text-center">' +
                            '<input type="checkbox" class="form-check-input ml-2 agreed-disagreed" name="disagreed"  placeholder="evaluation">' +
                            '</td>' +

                            '</tr>';

                        $("#kpi-table tbody").append(row);
                    });
                }
            })
        }

        $(document).on('change', '.agreed-disagreed', function() {

            var $checkbox = $(this);
            var $row = $checkbox.closest('tr');
            $row.find('.agreed-disagreed').not(this).prop('disabled', $checkbox.is(':checked'));
        });
    </script>
@endsection
