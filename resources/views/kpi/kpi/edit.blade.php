@extends('../layout/' . $layout)

@section('subhead')
    <title>Edit KPI</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">KPI</h2>

    </div>
    <div class="row mt-2">

        <div class="col-md-9">
            <div class="card">

                <div class="card-header">
                    <b>Edit KPI</b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form id="myForm">
                                @csrf
                                <div class="row align-items-center">
                                    <input type="hidden" id="rowId" name="rowId" value="1">
                                    <input type="hidden" id="rowId" name="kpi_ms_id" value="{{ $kpi_m->id }}">
                                    <input type="hidden" id="rowId" name="kpi_ds_id" value="{{ $kpi_ds->id }}">
                                    <div class="col-md-12 mt-3 fw-medium">
                                        <label for="oEmail">KPI Name</label>
                                        <input id="oEmail" name="name" type="text" value="{{ $kpi_ds->name }}"
                                            onkeyup="this.value = initCap(this.value);" class="form-control"
                                            placeholder="Enter KPI Name">
                                    </div>

                                    <div class="col-md-6 mt-3 fw-medium">
                                        <label for="oEmail">KRA</label>
                                        <select name="kra_id" id="kra_id" class="form-control select2">
                                            <option value="">Select KRA</option>
                                            @foreach ($all_kras as $kra)
                                                <option value="{{ $kra->id }}" {{ $kpi_ds->kra_id == $kra->id ? 'selected' : '' }}>{{ $kra->kra_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6 mt-2 mt-3 fw-medium">
                                        <label for="oEmail">Employee</label>
                                        <input id="oEmail" readonly name="emp_name" type="text" value="{{ $emps->full_name }} ({{ $emps->emp_code }})"
                                            class="form-control">
                                    </div>

                                    <div class="col-md-3 mt-2 mt-3 fw-medium">
                                        <label for="oEmail">Period</label>
                                        <input id="oEmail" readonly name="period" type="text" value="{{ \Carbon\Carbon::parse($kpi_periods->start_date)->format('d-M-Y') }} ~ {{ \Carbon\Carbon::parse($kpi_periods->end_date)->format('d-M-Y') }}"
                                            class="form-control">
                                    </div>
                                    <div class="col-md-3 mt-2 mt-3 fw-medium">
                                        <label for="oEmail">Frequency</label>
                                        <select name="frequency" id="frequency" class="form-control">
                                            <option value="">Select Employee</option>
                                            <option value="Weekly" {{ $kpi_m->frequency == 'Weekly' ? 'selected' : '' }}>Weekly</option>
                                            <option value="Monthly" {{ $kpi_m->frequency == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                                            <option value="Quarterly" {{ $kpi_m->frequency == 'Quarterly' ? 'selected' : '' }}>Quarterly</option>
                                            <option value="Yearly" {{ $kpi_m->frequency == 'Yearly' ? 'selected' : '' }}>Yearly</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3 mt-3 fw-medium">
                                        <label for="weight">Weight</label>
                                        <input id="weight" name="weight" type="number" value="{{ $kpi_ds->weight }}"
                                            onkeyup="validateWeight(this);" class="form-control" min="1"
                                            max="100" placeholder="1-100">
                                    </div>

                                    <div class="col-md-3 mt-3 fw-medium">
                                        <label for="target">Target</label>
                                        <input id="target" name="target" type="text" value="{{ number_format($kpi_ds->target, 0) }}"
                                            onkeyup="validateWeight(this);" class="form-control" min="1"
                                            max="100" placeholder="1-100">
                                    </div>
                                    <div class="text-end mt-3 mt-2">
                                        <button type="button" onclick="save()" class="btn-hover-sm color-5 hvr-grow m-3"><i class="w-5 h-5"></i> Save</button>
                                    </div>

                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

    </div>
@endsection

@section('script')
    <script type="text/javascript">

        $('#kra_id').select2();
        $('#emp_id').select2();
        $('#period_id').select2();
        $('#frequency').select2();

        // $(document).ready(function() {
        //     $('#frequency').val('{{ $kpi_m->frequency }}').trigger('change');
        //     $('#frequency_value').val('{{ $kpi_m->frequency_value }}').trigger('change');
        // });


        // $('#frequency').on('change', function() {
        //     var frequency = $(this).val();
        //     var $frequencyValue = $('#frequency_value');

        //     if (frequency === 'Weekly') {
        //         // Add Week-01 to Week-53
        //         $frequencyValue.empty().append('<option value="">=Weekly Value=</option>');
        //         for (var i = 1; i <= 53; i++) {
        //             var weekNum = i.toString().padStart(2, '0');
        //             $frequencyValue.append('<option value="' + weekNum + '">Week-' + weekNum + '</option>');
        //         }
        //     } else if (frequency === 'Monthly') {
        //         // Add months
        //         $frequencyValue.empty().append('<option value="">=Monthly Value=</option>');
        //         var months = [{
        //                 name: 'Jan',
        //                 value: '1'
        //             },
        //             {
        //                 name: 'Feb',
        //                 value: '2'
        //             },
        //             {
        //                 name: 'Mar',
        //                 value: '3'
        //             },
        //             {
        //                 name: 'Apr',
        //                 value: '4'
        //             },
        //             {
        //                 name: 'May',
        //                 value: '5'
        //             },
        //             {
        //                 name: 'Jun',
        //                 value: '6'
        //             },
        //             {
        //                 name: 'Jul',
        //                 value: '7'
        //             },
        //             {
        //                 name: 'Aug',
        //                 value: '8'
        //             },
        //             {
        //                 name: 'Sep',
        //                 value: '9'
        //             },
        //             {
        //                 name: 'Oct',
        //                 value: '10'
        //             },
        //             {
        //                 name: 'Nov',
        //                 value: '11'
        //             },
        //             {
        //                 name: 'Dec',
        //                 value: '12'
        //             }
        //         ];
        //         months.forEach(function(month) {
        //             $frequencyValue.append('<option value="' + month.value + '">' + month.name +
        //                 '</option>');
        //         });
        //     } else if (frequency === 'Quarterly') {
        //         // Add quarters
        //         $frequencyValue.empty().append('<option value="">=Quarterly Value=</option>');
        //         for (var i = 1; i <= 4; i++) {
        //             $frequencyValue.append('<option value="Q' + i + '">Q' + i + '</option>');
        //         }
        //     } else if (frequency === 'Yearly') {
        //         // Get years from period
        //         $frequencyValue.empty().append('<option value="">=Yearly Value=</option>');
        //         var selectedPeriod = $('#period_id option:selected').text();

        //         // Clear existing options
        //         $frequencyValue.empty();

        //         if (selectedPeriod == "Select Period") {
        //             $frequencyValue.append('<option value="">Select Period First</option>');
        //             $('#period_id').select2('open');
        //         } else {
        //             $frequencyValue.append('<option value="">=Frequency Value=</option>');
        //             var periodStartDate = selectedPeriod.split('~')[0].trim();
        //             var periodEndDate = selectedPeriod.split('~')[1].trim();
        //             var startYear = new Date(periodStartDate).getFullYear();
        //             var endYear = new Date(periodEndDate).getFullYear();

        //             for (var year = startYear; year <= endYear; year++) {
        //                 $frequencyValue.append('<option value="' + year + '">' + year + '</option>');
        //             }
        //         }
        //     }

        //     // Trigger change event to update select2
        //     $frequencyValue.trigger('change');
        // });


        // Function to validate weight input (1-100)
        function validateWeight(input) {
            // Remove any non-numeric characters
            input.value = input.value.replace(/[^0-9]/g, '');

            // Convert to number
            let value = parseInt(input.value);

            // Validate range
            if (value < 1) {
                input.value = 1;
            } else if (value > 100) {
                input.value = 100;
            }
        }

        function save() {

            // var allInputs = $("#myForm").serialize();
            var formData = new FormData(myForm);

                $.ajax({
                    beforeSend: function() {
                        $("#llogo").addClass("spinner");
                    },
                    error: function(res) {
                        $("#llogo").removeClass("spinner");
                    },
                    complete: function() {
                        $("#llogo").removeClass("spinner");
                    },
                    type: 'POST',
                    url: "{{ route('store.kpi') }}", // Route
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    success: function(res) {
                        if (res.types == 'e') {
                            message(res.messege, '#FF0000', 'white', 'error', 'error');
                        } else {
                            $('#myForm')[0].reset();
                            $('#emp_id').val('').trigger('change');
                            $('#kra_id').val('').trigger('change');
                            $('#period_id').val('').trigger('change');
                            $('#frequency').val('').trigger('change');
                            $('#weight').val('');
                            $('#target').val('');
                            window.location.href = "{{ route('mkpi.index') }}";
                            message(res.messege, '#29912b', 'white', 'error', 'Success');
                        }
                    }
                });


        }
    </script>
@endsection
