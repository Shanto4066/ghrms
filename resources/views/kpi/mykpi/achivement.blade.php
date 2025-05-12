@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee KPI</title>
    <style>
        .titles_blue {
            color: cornflowerblue;
            font-size: 11px;
        }

        .radio-icon {
            position: relative;
            display: inline-block;
            width: 20px;
            height: 20px;
        }

        .radio-icon i {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 12px;
            color: #28a745;
        }

        .radio-icon.disagree i {
            color: #dc3545;
        }

        input[type="radio"]:checked+.radio-icon i {
            display: block;
        }

        input[type="radio"]:not(:checked)+.radio-icon i {
            display: none;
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
                            <img class="rounded-circle w-20 h-20 mb-3" alt="">
                        </div>


                        <div class="fw-medium fs-lg text-center"></div>
                        <div class="text-slate-500 text-center mt-1 titles_blue" style="font-size: 12px;"></div>
                        <div class="text-slate-500 text-center mt-1"></div>
                        <div class="text-slate-500 text-center mt-1"></div>
                        <div class="text-slate-500 text-center mt-1"></div>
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
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-end">
                                <a href="{{ url('own-kpi-list') }}" class="btn btn-danger btn-sm me-2">Cancel</a>
                                <button type="button" onclick="save()" class="btn btn-primary btn-sm "
                                    id="saveBtn">Save</button>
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
        // Function to update frequency value options based on selected frequency
        $('#frequency').on('change', function() {
            var frequency = $(this).val();
            var $frequencyValue = $('#frequency_value');

            if (frequency === 'Weekly') {
                // Add Week-01 to Week-53
                $frequencyValue.empty().append('<option value="">=Weekly Value=</option>');
                for (var i = 1; i <= 52; i++) {
                    var weekNum = i.toString().padStart(2, '0');
                    $frequencyValue.append('<option value="' + weekNum + '">Week-' + weekNum + '</option>');
                }
            } else if (frequency === 'Monthly') {
                // Add months
                $frequencyValue.empty().append('<option value="">=Monthly Value=</option>');
                var months = [{
                        name: 'Jan',
                        value: 'Jan'
                    },
                    {
                        name: 'Feb',
                        value: 'Feb'
                    },
                    {
                        name: 'Mar',
                        value: 'Mar'
                    },
                    {
                        name: 'Apr',
                        value: 'Apr'
                    },
                    {
                        name: 'May',
                        value: 'May'
                    },
                    {
                        name: 'Jun',
                        value: 'Jun'
                    },
                    {
                        name: 'Jul',
                        value: 'Jul'
                    },
                    {
                        name: 'Aug',
                        value: 'Aug'
                    },
                    {
                        name: 'Sep',
                        value: 'Sep'
                    },
                    {
                        name: 'Oct',
                        value: 'Oct'
                    },
                    {
                        name: 'Nov',
                        value: 'Nov'
                    },
                    {
                        name: 'Dec',
                        value: 'Dec'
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
    </script>
@endsection
