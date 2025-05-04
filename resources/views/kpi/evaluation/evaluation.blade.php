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
                                        <th colspan="8">
                                            <div class="d-flex justify-content-end">
                                                <button type="button" class="btn btn-primary btn-sm" id="agreeAllBtn">Agree
                                                    All</button>
                                            </div>
                                        </th>
                                    </tr>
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
                                <button type="button" onclick="save()" class="btn btn-primary btn-sm " id="saveBtn">Save</button>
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
                            '<input type="text" value="' + (item.target ? Math.floor(item.target) :
                            '') +
                            '" class="form-control form-control-sm" name="target" placeholder="Target" readonly>' +
                            '</td>' +
                            '<td class="m-0 p-0">' +
                            '<input type="text" class="form-control form-control-sm" name="achived" value="' +
                            (item.achieved ? Math.floor(item.achieved) : '') +
                            '" placeholder="achived" readonly>' +
                            '</td>' +
                            '<td class="m-0 p-0">' +
                            '<input type="text" disabled class="form-control form-control-sm" name="evaluation" value="' +
                            (item.evaluation ? Math.floor(item.evaluation) : '') +
                            '" placeholder="evaluation">' +
                            '</td>' +

                            '<td class="m-0 p-0 text-center">' +
                            '<input type="radio" class="form-check-input ml-2 agreed-disagreed" name="agreed_disagreed_' +
                            item.id + '" value="agreed" id="agreed_' + item.id + '">' +
                            '<label class="radio-icon" for="agreed_' + item.id +
                            '"><i class="fas fa-check-double"></i></label>' +
                            '</td>' +

                            '<td class="m-0 p-0 text-center">' +
                            '<input type="radio" class="form-check-input ml-2 agreed-disagreed" name="agreed_disagreed_' +
                            item.id + '" value="disagreed" id="disagreed_' + item.id + '">' +
                            '<label class="radio-icon disagree" for="disagreed_' + item.id +
                            '"><i class="fas fa-times"></i></label>' +
                            '</td>' +
                            '<td class="m-0 p-0">' +
                            '<input type="hidden" value="' + (item.kpim_id || '') +'" class="form-control form-control-sm" name="kpi_mid" readonly>' +
                            '</td>' +
                            '<td class="m-0 p-0">' +
                            '<input type="hidden" value="' +(item.kpid_id || '') +'" class="form-control form-control-sm" name="kpi_ds_id" readonly>' +
                            '</td>' +
                            '</tr>';

                        $("#kpi-table tbody").append(row);
                    });
                }
            })
        }

        $(document).on('change', '.agreed-disagreed', function() {
            var $radio = $(this);
            var $row = $radio.closest('tr');
            var $evaluationField = $row.find('input[name="evaluation"]');
            var achievedValue = $row.find('input[name="achived"]').val();
            var targetValue = $row.find('input[name="target"]').val();

            // Always copy achieved value to evaluation field
            $evaluationField.val(achievedValue);

            if ($radio.val() === 'agreed') {
                // If agreed, disable evaluation
                $evaluationField.prop('readonly', true);
                $evaluationField.prop('disabled', true);
            } else if ($radio.val() === 'disagreed') {
                // If disagreed, enable evaluation for editing
                $evaluationField.prop('readonly', false);
                $evaluationField.prop('disabled', false);
            }
        });

        // Add validation for evaluation field
        $(document).on('input', 'input[name="evaluation"]', function() {
            var $evaluationField = $(this);
            var $row = $evaluationField.closest('tr');
            var targetValue = parseFloat($row.find('input[name="target"]').val()) || 0;
            var currentValue = parseFloat($evaluationField.val()) || 0;

            if (currentValue > targetValue) {
                $evaluationField.val(targetValue);
                message('Evaluation value cannot exceed target value of ' + targetValue, '#FF0000', 'white',
                    'error', 'Error');
            }
        });

        // Agree All functionality
        $('#agreeAllBtn').on('click', function() {
            var $button = $(this);
            var isAgreeAll = $button.text() === 'Agree All';

            var $rows = $('#kpi-table tbody tr');
            $rows.each(function() {
                var $row = $(this);
                var $agreedRadio = $row.find('input[value="agreed"]');
                var $disagreedRadio = $row.find('input[value="disagreed"]');
                var $evaluationField = $row.find('input[name="evaluation"]');
                var achievedValue = $row.find('input[name="achived"]').val();
                var targetValue = $row.find('input[name="target"]').val();

                // Always copy achieved value to evaluation field
                $evaluationField.val(achievedValue);

                if (isAgreeAll) {
                    // Agree All
                    $agreedRadio.prop('checked', true);
                    $disagreedRadio.prop('checked', false);
                    $evaluationField.prop('readonly', true);
                    $evaluationField.prop('disabled', true);
                } else {
                    // Disagree All
                    $agreedRadio.prop('checked', false);
                    $disagreedRadio.prop('checked', true);
                    $evaluationField.prop('readonly', false);
                    $evaluationField.prop('disabled', false);
                }
            });

            // Toggle button text
            $button.text(isAgreeAll ? 'Disagree All' : 'Agree All');
        });

        // Save data to database using ajax
        function save() {

            var frequency = $('#frequency').val();
            var frequencyValue = $('#frequency_value').val();

            if (!frequency) {
                message('Please select frequency', '#FF0000', 'white', 'error', 'Error');
                return false;
            }

            if (!frequencyValue) {
                message('Please select frequency value', '#FF0000', 'white', 'error', 'Error');
                return false;
            }

            //add #kpi-table table data to array
            var kpiTableData = [];
            $('#kpi-table tbody tr').each(function() {
                const row = $(this);
                kpiTableData.push({
                    kpi_name: row.find('input[name="kpi_name"]').val(),
                    kra_name: row.find('input[name="kra_name"]').val(),
                    weight: row.find('input[name="weight"]').val(),
                    target: row.find('input[name="target"]').val(),
                    achived: row.find('input[name="achived"]').val(),
                    evaluation: row.find('input[name="evaluation"]').val(),
                    kpi_mid: row.find('input[name="kpi_mid"]').val(),
                    kpi_ds_id: row.find('input[name="kpi_ds_id"]').val()
                });
            });

            console.log(kpiTableData);


            $.ajax({
                beforeSend: function() {
                    $('#spinShowHide').show();
                    $('#llogo').addClass('spinner');
                },
                error: function(res) {
                    $('#spinShowHide').hide();
                    $('#llogo').removeClass('spinner');
                    const ErrowArray = res.responseJSON['message'];
                    const EE = res.responseJSON['exception'];
                    const msgs = ErrowArray.split(':');
                    if (EE == 'ErrorException') {
                        message(ErrowArray, '#FF0000', 'white', 'error', 'Error');
                    } else {
                        message(msgs[2], '#FF0000', 'white', 'error', msgs[1]);
                    }
                },
                complete: function() {
                    $('#spinShowHide').hide();
                    $('#llogo').removeClass('spinner');
                },
                type: 'POST',
                url: "{{ route('kpiAssign.store') }}", // Route
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    kpi_table_data: kpiTableData,
                    frequency: frequency,
                    frequency_value: frequencyValue
                },
                cache: false,
                success: function(res) {
                    message(res.messege, '#29912b', 'white', 'Success', 'Success');
                }
            });

        }
    </script>
@endsection
