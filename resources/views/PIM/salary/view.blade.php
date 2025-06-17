@extends('../layout/' . $layout)

@section('subhead')
    <title>Salary Details</title>

    <style>
        .select2 {
            width: 100% !important;
            padding: 0;
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Salary Details</h2>
    </div>

    <div class="box p-5">
        @php
            $total_salary = 0;
            $total_deduction = 0;
            $salary = 0;
            $deduction = 0;
            $allowance = 0;
        @endphp
        <form action="" id="form_salary">
            <div class="form-label-group in-border">
                <input form="form_salary" type="text" id="effective_from" class="form-control" placeholder="Effective From"
                    name="effective_from" autocomplete="off">
                <label for="effective_from">Effective From</label>
            </div>

            <input type="hidden" name="id" id="form_salary_id" form="form_salary"
                @isset($emp) value="{{ $emp->id }}"  @endisset>
            <div class="card">
                <div class="card-body">
                    @isset($payRoll)
                        <h3 class="w3-text-red">Salary</h3> <br>
                        @if ($counter > 0)
                            <table class="table table-hover">
                                <tbody>
                                    @foreach ($payRoll->payrole_details as $item)
                                        @if ($item->payroll_item->type == 1)
                                            <tr>
                                                <td class="">{{ $item->payroll_item->item_name }}</td>
                                                <td class="">

                                                    <i class="fa-solid fa-bangladeshi-taka-sign"></i>
                                                    {{ $salary = ($emp->gross_salary * $item->percent ?? $item->flat) / 100 }}
                                                </td>
                                            </tr>
                                            @php
                                                $total_salary = $total_salary + $salary;
                                            @endphp
                                        @endif
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <td><b>Total</b></td>
                                    <td><i class="fa-solid fa-bangladeshi-taka-sign"></i>
                                        <b>{{ $total_salary }}</b>
                                    </td>
                                    <input type="hidden" name="gross_salary" id="gross_salary" form="form_salary"
                                        value="{{ $total_salary }}">
                                </tfoot>
                            </table>

                        @endif
                        <br>

                        <h3 class="w3-text-green">Deduction <button type="button" id="add_deduction"
                                class="btn btn-sm btn-outline-success">
                                Add More +
                            </button></h3> <br>
                        @if ($counter > 0)
                            <table class="table table-hover">
                                <tbody>
                                    @foreach ($payRoll->payrole_details as $item)
                                        @if ($item->payroll_item->type == 3)
                                            <tr>
                                                <td>{{ $item->payroll_item->item_name }}</td>
                                                <td>
                                                    @if ($item->editable_item != 1)
                                                        <i class="fa-solid fa-bangladeshi-taka-sign"></i>
                                                        @if ($item->applied_on)
                                                            @php
                                                                $which_info = $item->payroll_item_rate(
                                                                    $payRoll->id,
                                                                    $item->applied_on,
                                                                );

                                                                $per_info = $item->payroll_item_rate(
                                                                    $payRoll->id,
                                                                    $item->payroll_item_id,
                                                                );

                                                                $grss =
                                                                    ($emp->gross_salary * $which_info->percent) / 100;
                                                            @endphp
                                                            {{ $deduction = ($grss * $per_info->percent) / 100 }}
                                                        @else
                                                            {{ $deduction = ($emp->gross_salary * $item->percent ?? $item->flat) / 100 }}
                                                        @endif
                                                    @else
                                                        <input type="text" class="form-control" id="" name=""
                                                            value="{{ $item->percent ?? $item->flat }}">
                                                    @endif
                                                </td>
                                            </tr>

                                            @php
                                                $total_deduction = $total_deduction + $deduction;
                                            @endphp
                                        @endif
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td><b>Total</b></td>
                                        <td><i class="fa-solid fa-bangladeshi-taka-sign"></i>
                                            <b>{{ $total_deduction }}</b>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        @endif
                        <br>

                        <h3 class="w3-text-blue">Allowance <button type="button" id="add_allowance"
                                class="btn btn-sm btn-outline-info mb-2"> Add More + </button></h3>
                        @if ($counter > 0)
                            <table class="table table-hover">
                                <tbody>
                                    @foreach ($payRoll->payrole_details as $item)
                                        @if ($item->payroll_item->type == 2)
                                            <tr>
                                                <td>{{ $item->payroll_item->item_name }}</td>
                                                <td class="text-center">
                                                    @if ($item->editable_item != 1)
                                                        <i class="fa-solid fa-bangladeshi-taka-sign"></i>
                                                        {{ $allowance = ($emp->gross_salary * $item->payroll_item->itemDetail->percent) / 100 }}
                                                    @else
                                                        <input type="text" class="form-control" id="" name=""
                                                            value="{{ $item->percent ?? $item->flat }}">
                                                    @endif

                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    @else
                        <p class="text-center w3-text-red">Payroll Policy Not Configured.</p>
                    @endisset
                </div>
                <div class="text-end mt-3">
                    @isset($payRoll)
                        <button type="button" onclick="salaryFormCheck()" id="salary_form"
                            class="btn-hover-sm color-5 hvr-grow m-3"><i class="w-5 h-5"></i>
                            Save</button>
                    @endisset

                </div>
            </div>
        </form>
    </div>
@endsection

@section('script')
    <script></script>
@endsection
