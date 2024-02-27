@extends('../layout/' . $layout)

@section('subhead')
    <title>Edit Payroll Policy</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }

        table tr {
            white-space: nowrap;
        }

        /* Table Styles */
        .border-3 {
            border-width: 2px !important;
        }

        .table-wrapper {
            border-radius: 7px;
            box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.2);
        }

        .fl-table {
            border-radius: 7px;
            font-size: 15px;
            font-weight: normal;
            border: none;
            border-collapse: collapse;
            width: 100%;
            max-width: 100%;
            white-space: nowrap;
            background-color: white;
        }

        .fl-table td,
        .fl-table th {
            text-align: center;
        }

        .fl-table td {
            font-size: 15px;
            border: 1px solid #e6e6e6;
        }

        .fl-table th {
            color: #ffffff;
            background: #ad0505;
        }

        tr th:first-child {
            border-radius: 7px 0px 0px 0px;
        }

        tr th:last-child {
            border-radius: 0px 7px 0px 0px;
        }

        .databox {
            display: block;
            width: 100%;
            margin-bottom: 3px;
            padding: 5px;
            border: 1px solid #d2d2d2;
            font-size: 18px;
        }

        .databox .label {
            padding: 0 10px 0 0;
            margin: 0 10px 0 0;
            border-right: 1px solid #d2d2d2;
            font-weight: 600;
        }

        .databox .icn {
            padding: 0;
            margin: 0;
        }

        .databox .data {
            font-weight: 500;
            text-transform: capitalize;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Edit Payroll Policy</h2>

    </div>


    <div class="box p-5 mt-2" style="min-height: 550px;">
        <div class="row">
            <div class="col-md-12">
                <form id="" method="post" action="{{ route('update.payroll-policy', $id) }}">
                    @csrf
                    <div class="card ">

                        <div class="card-body">
                            <div class="row">

                                <div class="col-md-4 col-sm-4 col-lg-4">
                                    <div class="form-label-group in-border mt-3">
                                        <select class="custom-select w-100 form-control select2 company_type"
                                            onchange="getCompany(this.value)" id="company_type" name="company_type">
                                            <option value="">Choose...</option>
                                            <option value="BU" {{ $id->company_type == 'BU' ? 'selected' : '' }}>BU
                                            </option>
                                            <option value="SBU" {{ $id->company_type == 'SBU' ? 'selected' : '' }}>SBU
                                            </option>
                                            <option value="BO" {{ $id->company_type == 'BO' ? 'selected' : '' }}>BO
                                            </option>
                                        </select>
                                        <label for="company_type">Company Type</label>
                                    </div>
                                </div>

                                <input type="hidden" name="type" value="company">

                                <div class="col-md-4 col-sm-4 col-lg-4">
                                    <div class="form-label-group in-border mt-3">
                                        <select class="custom-select w-100 form-control" id="company_id" name="company_id">
                                            <option selected value="">Choose...</option>
                                            @if ($id->company_type == 'SBU')
                                                <option selected value="{{ $id->company_id }}">
                                                    {{ $id->sbuCompany->sbu_name ?? '' }}</option>
                                            @elseif ($id->company_type == 'BU')
                                                <option selected value="{{ $id->company_id }}">
                                                    {{ $id->buCompany->bu_name ?? '' }}</option>
                                            @elseif ($id->company_type == 'BO')
                                                <option selected value="{{ $id->company_id }}">
                                                    {{ $id->brandCompany->brand_name ?? '' }}</option>
                                            @endif
                                        </select>
                                        <label for="company_id">Company Name</label>
                                    </div>
                                </div>

                                <div class="col-md-4 col-sm-4 col-lg-4">
                                    <div class="form-label-group in-border mt-3">
                                        <input type="text" class="form-control"
                                            value="{{ date_format(new DateTime($id->effective_date), 'd-M-Y') }}"
                                            id="effective_date" name="effective_date" autocomplete="off">
                                        <label for="effective_date">Effective Date</label>
                                    </div>
                                </div>
                            </div>


                            <div class="card">
                                <div class="card-header ">
                                    <h3 class=""><b>Add Payroll Head</b>
                                        <button type="button" id="add" class="btn btn-sm btn-outline-info">

                                            <i class="fa fa-plus fa-1x"></i>
                                        </button>
                                    </h3>
                                </div>
                                <div class="card-body m-0">
                                    <table width="100%" id="dynamicTable">
                                        <thead>
                                            <tr>
                                                <th>Payroll Type</th>
                                                <th>Payroll Item</th>
                                                <th>Grade</th>
                                                <th>Applied On</th>
                                                <th>Amount Type</th>
                                                <th class="type_select">Percentage / Flat Amount</th>
                                                <th class="type_select"> </th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($payroll_details as $pd)
                                                <tr>
                                                    <td class="m-0 p-0">
                                                        <div class="form-label-group in-border m-0 p-0">
                                                            <select
                                                                class="custom-select w-100 form-control select2 payrollType"
                                                                onchange="getPayrollItem()"
                                                                id="payrollType{{ $pd->id }}"
                                                                name="addmore[{{ $pd->id }}][type]">
                                                                <option value="">Choose...</option>
                                                                <option value="1"
                                                                    {{ $pd->type == 1 ? 'selected' : '' }}>Salary</option>
                                                                <option value="2"
                                                                    {{ $pd->type == 2 ? 'selected' : '' }}>Allowance
                                                                </option>
                                                                <option value="3"
                                                                    {{ $pd->type == 3 ? 'selected' : '' }}>Deduction
                                                                </option>
                                                            </select>

                                                        </div>
                                                    </td>

                                                    <td class="m-0 p-0">

                                                        <div class="form-label-group in-border m-0 p-0">
                                                            <select class="custom-select w-100 form-control select2"
                                                                id="payroll_item_id{{ $pd->id }}"
                                                                name="addmore[{{ $pd->id }}][payroll_item_id]">
                                                                <option value="">Choose...</option>

                                                                {!! payroll_items($pd->payroll_item_id, $pd->type) !!}

                                                            </select>

                                                        </div>
                                                    </td>

                                                    <td class="m-0 p-0">

                                                        <div class="form-label-group in-border m-0 p-0">
                                                            <select class="custom-select w-100 form-control select2 "
                                                                id="grade_id{{ $pd->id }}"
                                                                name="addmore[{{ $pd->id }}][grade_id]">
                                                                <option value="">Choose...</option>
                                                                <option {{ $pd->grade_id == 0 ? 'selected' : '' }}
                                                                    value="all">All</option>
                                                                @foreach ($grades as $grade)
                                                                    <option
                                                                        {{ $pd->grade_id == $grade->id ? 'selected' : '' }}
                                                                        value="{{ $grade->id }}">
                                                                        {{ ucfirst($grade->name) }}
                                                                    </option>
                                                                @endforeach
                                                            </select>

                                                        </div>
                                                    </td>

                                                    <td class="m-0 p-0">

                                                        <div class="form-label-group in-border m-0 p-0">
                                                            <select class="custom-select w-100 form-control select2"
                                                                id="applied_on{{ $pd->id }}"
                                                                name="addmore[{{ $pd->id }}][applied_on]">
                                                                <option selected value="">Choose...</option>
                                                                @foreach ($all_items as $item)
                                                                    <option
                                                                        {{ $pd->applied_on == $item->id ? 'selected' : '' }}
                                                                        value="{{ $item->id }}">
                                                                        {{ $item->item_name }}</option>
                                                                @endforeach
                                                            </select>

                                                        </div>
                                                    </td>

                                                    <td class="m-0 p-0">

                                                        <div class="form-label-group in-border m-0 p-0">
                                                            <select class="custom-select w-100 form-control select2 "
                                                                id="amount_type{{ $pd->id }}"
                                                                name="addmore[{{ $pd->id }}][amount_type]">

                                                                <option
                                                                    {{ $pd->amount_type == 'Percentage' ? 'selected' : '' }}
                                                                    value="Percentage">Percentage</option>
                                                                <option {{ $pd->amount_type == 'Flat' ? 'selected' : '' }}
                                                                    value="Flat">Flat</option>

                                                            </select>

                                                        </div>
                                                    </td>

                                                    @if ($pd->amount_type == 'Percentage')
                                                        <td class="m-0 p-0 type_percent">
                                                            <div class="form-label-group in-border m-0 p-0">
                                                                <input value="{{ $pd->percent }}" type="text"
                                                                    class="form-control form-control-sm pt-1" id="percent{{ $pd->id }}"
                                                                    name="addmore[{{ $pd->id }}][percent]"
                                                                    placeholder="">
                                                                {{-- <label for="">Percent Amount</label> --}}
                                                            </div>
                                                        </td>

                                                        <td class="m-0 p-0 type_flat" style="display: none">
                                                            <div class="form-label-group in-border m-0 p-0">
                                                                <input type="text" class="form-control form-control-sm pt-1"
                                                                    id="flat{{ $pd->id }}"
                                                                    name="addmore[{{ $pd->id }}][flat]"
                                                                    placeholder="">
                                                                {{-- <label for="">Flat Amount</label> --}}
                                                            </div>
                                                        </td>
                                                    @elseif($pd->amount_type == 'Flat')
                                                        <td class="m-0 p-0 type_flat" style="display: none">
                                                            <div class="form-label-group in-border m-0 p-0">
                                                                <input value="{{ $pd->flat }}" type="text"
                                                                    class="form-control form-control-sm pt-1" id="flat{{ $pd->id }}"
                                                                    name="addmore[{{ $pd->id }}][flat]"
                                                                    placeholder="">
                                                                {{-- <label for="">Flat Amount</label> --}}
                                                            </div>
                                                        </td>

                                                        <td class="m-0 p-0 type_percent">
                                                            <div class="form-label-group in-border m-0 p-0">
                                                                <input type="text" class="form-control form-control-sm pt-1"
                                                                    id="percent{{ $pd->id }}"
                                                                    name="addmore[{{ $pd->id }}][percent]"
                                                                    placeholder="">
                                                                {{-- <label for="">Percent Amount</label> --}}
                                                            </div>
                                                        </td>
                                                    @endif

                                                    <td class="m-0 p-0 text-center">
                                                        <input type="hidden"
                                                            name="addmore[{{ $pd->id }}][editable_item]"
                                                            value="0" />
                                                        <input type="checkbox"
                                                            {{ $pd->editable_item == 1 ? 'checked' : '' }} value="1"
                                                            name="editable_item" id="editable_item{{ $pd->id }}">
                                                        <label for="">Editable or not</label>

                                                    </td>
                                                    <td class="m-0 p-0">
                                                        <div class="row">
                                                            <div class="col-md-3"> <button
                                                                    class="btn btn-sm btn-outline-danger remove-tr"> <i
                                                                        class="fa fa-trash"></i> </button> </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex">
                            {{-- <button type="button" class="btn btn-sm btn-danger w-24 me-1 mb-2 mx-auto">Cancel</button> --}}
                            <button type="submit" class="btn btn-sm btn-primary w-24 me-1 mb-2 mx-auto">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        @if ($errors->any())
            @foreach ($errors->all() as $eerror)
                message("{{ $errors->first() }}", '#FF0000', 'white', 'error', 'Error');
            @endforeach
        @endif

        @if ($errors->any())
            message("{{ $errors->first() }}", '#FF0000', 'white', 'error', 'Error');
        @endif

        $('#effective_date').daterangepicker({
            singleDatePicker: true,
            autoApply: true,
            showDropdowns: true,
            autoUpdateInput: false,

            locale: {
                format: "DD-MMM-YYYY",
                cancelLabel: 'Clear'
            },
        });
        $('input[name="effective_date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        $(document).ready(function() {
            $('.select2').select2();
            $("#payrollType").select2({});
            $("#company_type").select2({});
            $("#company_id").select2({});
            $("#payroll_item_id").select2({});
            $("#grade_id").select2({});
            $("#applied_on").select2({});
            $("#amount_type").select2({});

        });

        function getCompany(type) {


            var company_list = $("#company_id");


            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                },
                error: function(res) {
                    $("#llogo").removeClass("spinner");

                    var errorMessage = res.status + ': ' + res.statusText
                    message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                },
                type: 'GET',
                url: "{{ route('pimgetCompany') }}", // Route
                data: {
                    'pType': type
                },
                success: function(res) {



                    $('option', company_list).remove();
                    $('#company_id').append('<option value="">--Select Company--</option>');

                    for (var i = 0; i < res.data.length; i++) {
                        $('<option/>', {
                            'value': res.data[i].id,
                            'text': res.data[i].name
                        }).appendTo('#company_id');
                    }

                }
            });
        }

        function getPayrollItem() {

            var payRollType = $(".payrollType").val();
            // alert(payRollType);
            var url = window.location.origin + `/get-payroll-item-by-${payRollType}-type`;

            $.getJSON(url, function(data) {
                $('option', '#payroll_item_id').remove();
                $('#payroll_item_id').append('<option value="">Choose...</option>');

                data.forEach(element => {
                    $('<option/>', {
                        'value': element.id,
                        'text': element.item_name
                    }).appendTo('#payroll_item_id');
                });
            });
        }

        function getPayrollItemNew(i) {


            var payRollType = $("#payrollType" + i).val();
            var url = window.location.origin + `/get-payroll-item-by-${payRollType}-type`;

            $.getJSON(url, function(data) {
                $('option', '#payroll_item_ids' + i).remove();
                $('#payroll_item_ids' + i).append('<option value="">Choose...</option>');

                data.forEach(element => {
                    $('<option/>', {
                        'value': element.id,
                        'text': element.item_name
                    }).appendTo('#payroll_item_ids' + i);
                });
            });
        }

        $('#amount_type').change(function() {
            const amount_type = $('#amount_type').val();

            if (amount_type == 'Percentage') {

                // $('.type_select').css('display', '');
                $('.type_percent').css('display', '');
                $('.type_flat').css('display', 'none');
                $('.type_flat').val(0);;

            } else if (amount_type == 'Flat') {
                // $('.type_select').css('display', '');
                $('.type_flat').css('display', '');
                $('.type_percent').css('display', 'none');
                $('.type_percent').val(0);

            }
        });
    </script>


    <script type="text/javascript">
        var i = 0;

        $("#add").click(function() {

            ++i;


            $("#dynamicTable").append(
                '<tr><td class="m-0 p-0"><div class="form-label-group in-border m-0 p-0"><select class="form-control form-control-sm payrollType' +
                i + '" onchange="getPayrollItemNew(' + i + ')" id="payrollType' + i +
                '" name="addmore[' + i +
                '][type]"> <option value="">Choose...</option>  <option value="1">Salary</option> <option value="2">Allowance</option> <option value="3">Deduction</option> </select>  </div></td><td class="m-0 p-0"> <div class="form-label-group in-border m-0 p-0"> <select class="form-control form-control-sm payroll_item_ids' +
                i +
                '" id="payroll_item_ids' + i +
                '" name="addmore[' + i +
                '][payroll_item_id]"><option  value="">Choose...</option>  </select>  </div> </td> <td class="m-0 p-0"> <div class="form-label-group in-border m-0 p-0"> <select class="form-control form-control-sm grade_id' +
                i +
                '" id="grade_id' + i +
                '" name="addmore[' + i +
                '][grade_id]"> <option  value="">Choose...</option> <option value="all">All</option> @foreach ($grades as $grade) <option value="{{ $grade->id }}">{{ ucfirst($grade->name) }} </option> @endforeach </select>  </td> <td class="m-0 p-0"> <div class="form-label-group in-border m-0 p-0"> <select class="form-control form-control-sm" id="applied_on' +
                i +
                '" name="addmore[' + i +
                '][applied_on]"> <option selected value="">Choose...</option> @foreach ($all_items as $item) <option  value="{{ $item->id }}"> {{ $item->item_name }}</option> @endforeach </select> </div></td> <td class="m-0 p-0"> <div class="form-label-group in-border m-0 p-0"> <select class="form-control form-control-sm " name="addmore[' +
                i +
                '][amount_type]" id="amount_type' +
                i +
                '" > <option value="Percentage">Percentage</option> <option value="Flat">Flat</option> </select> </div> </td> <td class="m-0 p-0 type_percent' +
                i +
                '"> <div class="form-label-group in-border m-0 p-0"> <input type="text" class="form-control form-control-sm"  id="percent' +
                i +
                '" name="addmore[' +
                i +
                '][percent] " placeholder=""> </div> </td> <td style="display: none" class="m-0 p-0 type_flat' +
                i +
                '"> <div class="form-label-group in-border m-0 p-0"> <input type="text" class="form-control form-control-sm"  id="flat' +
                i +
                '" name="addmore[' +
                i +
                '][flat]" placeholder="">  </div> </td> <td class="m-0 p-0 text-center"><input type="hidden" name="addmore[' +
                i +
                '][editable_item]" value="0" /> <input type="checkbox" name="addmore[' +
                i +
                '][editable_item]" id="editable_item' +
                i +
                '"> <label for="">Editable or not</label> </td> <td class="m-0 p-0"> <div class="row">  <div class="col-md-3"> <button class="btn btn-sm btn-outline-danger remove-tr"> <i class="fa fa-trash"></i> </button>  </div>  </div> </td> </tr>'
            );

            $("#payrollType" + i).select2({});
            $("#applied_on" + i).select2({});
            $("#payroll_item_ids" + i).select2({});
            $("#grade_id" + i).select2({});
            $("#amount_type" + i).select2({});

            $('#amount_type' + i).change(function() {
                const amount_type = $('#amount_type' + i).val();

                if (amount_type == 'Percentage') {

                    $('.type_percent' + i).css('display', '');
                    $('.type_flat' + i).css('display', 'none');
                    $('.type_flat' + i).val(0);;

                } else if (amount_type == 'Flat') {
                    $('.type_flat' + i).css('display', '');
                    $('.type_percent' + i).css('display', 'none');
                    $('.type_percent' + i).val(0);

                }
            });

        });

        $(document).on('click', '.remove-tr', function() {
            $(this).parents('tr').remove();
        });

        $ta = $('#company_type').val();
    </script>
@endsection
