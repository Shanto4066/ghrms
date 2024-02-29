@extends('../layout/' . $layout)

@section('subhead')
    <title>Payroll Policy Details </title>

    <style>
        table tr {
            white-space: nowrap;
        }

        @media print {
            .noPrint {
                display: none;
            }
        }
    </style>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Payroll Policy Details

            <button type="button" class="btn btn-sm btn-outline-primary mt-2 noPrint" onclick="printDiv('printableArea')">
                <i class="fa fa-print"></i> &nbsp; Print
            </button>
            {{-- <input type="button"
                class="btn btn-sm btn-defailt mt-2 noPrint" onclick="printDiv('printableArea')" /> --}}
        </h2>
    </div>

    <div class="box p-5 mt-2">
        <div class="row">
            <div class="col-lg-12">
                <!--begin::Card-->
                <div class="card" id="printableArea">
                    <div class="card-header" style="background: #34328f;">

                        <div class="col-lg-6 offset-lg-3 text-center">
                            <p class="font-weight-bold" style="font-size: 20px; color:#ffffff;">
                                Payroll Policy Details
                            </p>
                        </div>
                        <p style="font-size: 16px; color:#ffffff;">
                            <b>
                                Company:

                                @if ($pm->company_type == 'BU')
                                    {{ @$pm->buCompany->bu_name }}
                                @elseif($pm->company_type == 'SBU')
                                    {{ @$pm->sbuCompany->sbu_name }}
                                @else
                                    {{ @$pm->brandCompany->brand_name }}
                                @endif
                            </b>
                        </p>
                        <p style="font-size: 14px; color:#ffffff;">
                            @php
                                $date = date_create($pm->effective_date);
                            @endphp
                            <b>Effective Date: {{ date_format($date, 'd-M-Y') }}</b>
                        </p>

                    </div>
                    <div class="card-body">
                        <div class="table-responsive">


                            <table class="table">
                                <tr>
                                    <th>Payroll Type</th>
                                    <th>Payroll Item</th>
                                    <th>Grade</th>
                                    <th>Amount Type</th>
                                    <th>Percentage / Flat Amount</th>
                                </tr>

                                @foreach ($details as $key => $detls)
                                    @if ($detls->type == 1)
                                        @php
                                            $c = $detls->detailsOfType($detls->payroll_master_id, $detls->type)->count();
                                        @endphp
                                        <tr>

                                            <td rowspan="{{ $c + 1 }}">
                                                @if ($detls->type == 1)
                                                    Salary
                                                @elseif($detls->type == 2)
                                                    Allowance
                                                @elseif($detls->type == 3)
                                                    Deduction
                                                @endif
                                            </td>
                                            @foreach ($detls->detailsOfType($detls->payroll_master_id, $detls->type) as $item)
                                        <tr>
                                            <td>{{ @$item->payroll_item->item_name }}</td>
                                            <td>
                                                @if ($item->grade_id != 0)
                                                    {{ @$item->grade->name }}
                                                @else
                                                    All
                                                @endif
                                            </td>
                                            <td>

                                                {{ $item->amount_type }}
                                            </td>
                                            <td>
                                                @if ($item->percent)
                                                    {{ $item->percent }}%
                                                @elseif ($item->flat)
                                                    BDT {{ $item->flat ?? '0' }}
                                                @else
                                                    0
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tr>
                                @endif
                                @if ($detls->type == 2)
                                    @php
                                        $c = $detls->detailsOfType($detls->payroll_master_id, $detls->type)->count();
                                    @endphp
                                    <tr>

                                        <td rowspan="{{ $c + 1 }}">
                                            @if ($detls->type == 1)
                                                Salary
                                            @elseif($detls->type == 2)
                                                Allowance
                                            @elseif($detls->type == 3)
                                                Deduction
                                            @endif
                                        </td>
                                        @foreach ($detls->detailsOfType($detls->payroll_master_id, $detls->type) as $item)
                                    <tr>
                                        <td>{{ @$item->payroll_item->item_name }}</td>
                                        <td>
                                            @if ($item->grade_id != 0)
                                                {{ @$item->grade->name }}
                                            @else
                                                All
                                            @endif
                                        </td>
                                        <td>

                                            {{ $item->amount_type }}
                                        </td>
                                        <td>
                                            @if ($item->percent)
                                                {{ $item->percent }}%
                                            @elseif ($item->flat)
                                                BDT {{ $item->flat ?? '0' }}
                                            @else
                                                0
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tr>
                                @endif
                                @if ($detls->type == 3)
                                    @php
                                        $c = $detls->detailsOfType($detls->payroll_master_id, $detls->type)->count();
                                    @endphp
                                    <tr>

                                        <td rowspan="{{ $c + 1 }}">
                                            @if ($detls->type == 1)
                                                Salary
                                            @elseif($detls->type == 2)
                                                Allowance
                                            @elseif($detls->type == 3)
                                                Deduction
                                            @endif
                                        </td>
                                        @foreach ($detls->detailsOfType($detls->payroll_master_id, $detls->type) as $item)
                                    <tr>
                                        <td>{{ @$item->payroll_item->item_name }}</td>
                                        <td>
                                            @if ($item->grade_id != 0)
                                                {{ @$item->grade->name }}
                                            @else
                                                All
                                            @endif
                                        </td>
                                        <td>

                                            {{ $item->amount_type }}
                                        </td>
                                        <td>
                                            @if ($item->percent)
                                                {{ $item->percent }}%
                                            @elseif ($item->flat)
                                                BDT {{ $item->flat ?? '0' }}
                                            @else
                                                0
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tr>
                                @endif
                                @endforeach
                            </table>
                        </div>

                    </div>
                </div>
                <!--end::Card-->
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
        }
    </script>
@endsection
