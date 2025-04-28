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
                                    <input type="hidden" id="rowId" name="rowId" value="{{ $kpi->id }}">
                                    <div class="col-md-12 mt-3 fw-medium">
                                        <label for="oEmail">KPI Name</label>
                                        <input id="oEmail" name="name" type="text" value="{{ $kpi->name }}"
                                            onkeyup="this.value = initCap(this.value);" class="form-control"
                                            placeholder="Enter KPI Name">
                                    </div>

                                    <div class="col-md-6 mt-3 fw-medium">
                                        <label for="oEmail">KRA</label>
                                        <select name="kra_id" id="kra_id" class="form-control select2">
                                            <option value="">Select KRA</option>
                                            @foreach ($kras as $kra)
                                                <option value="{{ $kra->id }}" {{ $kpi->kra_id == $kra->id ? 'selected' : '' }}>{{ $kra->kra_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 mt-2 mt-3 fw-medium">
                                        <label for="oEmail">Employee</label>
                                        <select name="emp_id" id="emp_id" class="form-control select2">
                                            <option value="">=Select=</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3 mt-2 mt-3 fw-medium">
                                        <label for="oEmail">Period</label>
                                        <select name="kpi_period_id" id="period_id" class="form-control select2">
                                            <option value="">Select Period</option>
                                            @foreach ($kpi_periods as $kpi_period)
                                                <option value="{{ $kpi_period->id }}" {{ $kpi->kpi_period_id == $kpi_period->id ? 'selected' : '' }}>
                                                    {{ \Carbon\Carbon::parse($kpi_period->start_date)->format('d-M-Y') }} ~
                                                    {{ \Carbon\Carbon::parse($kpi_period->end_date)->format('d-M-Y') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 mt-2 mt-3 fw-medium">
                                        <label for="oEmail">Frequency</label>
                                        <select name="frequency" id="frequency" class="form-control">
                                            <option value="">Select Employee</option>
                                            <option value="Weekly" {{ $kpi->frequency == 'Weekly' ? 'selected' : '' }}>Weekly</option>
                                            <option value="Monthly" {{ $kpi->frequency == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                                            <option value="Quarterly" {{ $kpi->frequency == 'Quarterly' ? 'selected' : '' }}>Quarterly</option>
                                            <option value="Yearly" {{ $kpi->frequency == 'Yearly' ? 'selected' : '' }}>Yearly</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3 mt-3 fw-medium">
                                        <label for="weight">Weight</label>
                                        <input id="weight" name="weight" type="number" value="{{ $kpi->weight }}"
                                            onkeyup="validateWeight(this);" class="form-control" min="1"
                                            max="100" placeholder="1-100">
                                    </div>

                                    <div class="col-md-3 mt-3 fw-medium">
                                        <label for="target">Target</label>
                                        <input id="target" name="target" type="text" value="{{ number_format($kpi->target, 0) }}"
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


        const $emps = @json($emps);
        // console.log($emps);

        const $kpi = @json($kpi);
        const $emp_id = $kpi.emp_id;



        $('#emp_id').select2({
            data: $emps,
            templateResult: SearchState,
            templateSelection: SelectState,
            placeholder: '=Select=',
            matcher: function(params, data) {
                // If there are no search terms, return all of the data
                if ($.trim(params.term) === '') {
                    return data;
                }

                // Do not display the item if there is no 'id' property
                if (typeof data.text === 'undefined') {
                    return null;
                }

                // Search in multiple fields
                var searchTerm = params.term.toLowerCase();
                if (data.full_name && data.full_name.toLowerCase().indexOf(searchTerm) > -1) {
                    return data;
                }
                if (data.emp_code && data.emp_code.toLowerCase().indexOf(searchTerm) > -1) {
                    return data;
                }
                if (data.depart_name && data.depart_name.toLowerCase().indexOf(searchTerm) > -1) {
                    return data;
                }
                if (data.desig_name && data.desig_name.toLowerCase().indexOf(searchTerm) > -1) {
                    return data;
                }

                // Return `null` if the term should not be displayed
                return null;
            }
        });

        // Set the value for #emp_id select2 and trigger change event
        $(document).ready(function() {
            if ($emp_id) {
                $('#emp_id').val($emp_id).trigger('change');
            }
        });

        // Function to generate random color
        function getRandomColor() {
            var colors = ['primary', 'success', 'danger', 'warning', 'info', 'dark'];
            return colors[Math.floor(Math.random() * colors.length)];
        }

        function SearchState(state) {
            if (!state.id) {
                return state.text || '=Select=';
            }

            var randomColor = getRandomColor();
            var $state = $(
                '<div class="d-flex" style="border-left: 3px solid var(--bs-' + randomColor +
                ');"><div class="d-flex align-items-center"><div class="flex-grow-1 ms-2"><h5 class="my-0">' +
                state.full_name + ' <span class="text-danger" style="font-size: 10px;">' + state.emp_code +
                '</span></h5><h6 class="my-0 ">' + state.depart_name + ' | ' + state.desig_name +
                '</h6></div></div></div>');
            return $state;
        };

        function SelectState(state) {
            if (!state.id) {
                return state.text || '=Select=';
            }
            var baseUrl = state.imagepath;

            var $state = $('<span>' + state.full_name + ' <span class="text-muted" style="font-size: 10px;">' +
                state.emp_code + '</span></span> ');
            return $state;
        };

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
