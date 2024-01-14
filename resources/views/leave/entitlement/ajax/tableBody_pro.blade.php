<table class="table table-separate table-head-custom table-checkable table-striped text-nowrap">
    <thead>
        <tr>

            <td>Employee</td>

            {{-- <td>Gender</td> --}}
            <td>Joining Date</td>
            <td>Employee Type</td>
            @isset($lts)
                @foreach ($lts as $lt)
                    <td>{{ ucfirst($lt->short_code) }}</td>
                @endforeach
            @endisset
        </tr>
    </thead>
    {{-- <tbody id="clear-data">
        @isset($emp)

            <tr>

                <td>{{ $emp->full_name }}</td>
                <td>{{ ucfirst($emp->gender) }}</td>
                <td>{{ $emp->doj }}</td>
                <td>
                    {{ $emp->employmentType->name ?? '' }}

                </td>
                @isset($lts)
                    @foreach ($lts as $lt)
                        <td>

                            @php
                                $employemnt_types = explode(',', $lt->emp_type);
                            @endphp

                            @if ($emp->gender == ucfirst($lt->gender_specification))
                                @if (in_array($emp->emp_type, $employemnt_types))
                                    <span class="text-danger">N/A</span>
                                @else
                                    @if ($value == 12)
                                        {{ number_format($lt->number_of_days / $value, 2) }}
                                    @else
                                        {{ $lt->number_of_days }}
                                    @endif
                                @endif
                            @elseif($lt->gender_specification == 'all')
                                @if (in_array($emp->emp_type, $employemnt_types))
                                    <span class="text-danger">N/A</span>
                                @else
                                    @if ($value == 12)

                                        @php

                                            if ($emp->doj > $lastLeavePeriodDate->format('Y-m-d') ) {
                                                $total_value = number_format($lt->number_of_days / $value, 2) * $value;
                                                echo round($total_value);
                                            } else {

                                                $date1 = date('d-m-Y', strtotime($emp->doj));

                                                $date2 = $to_date_LeavePeriodDate;

                                                $diff = abs(strtotime($date2) - strtotime($date1));

                                                $years = floor($diff / (365 * 60 * 60 * 24));

                                                $months = floor(($diff - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));

                                                $total_value = number_format($lt->number_of_days / $value, 2) * $months;
                                                echo round($total_value);

                                            }
                                        @endphp
                                    @else
                                        {{ $lt->number_of_days }}
                                    @endif
                                @endif
                            @else
                                <span class="text-danger">N/A</span>
                            @endif
                        </td>
                    @endforeach
                @endisset

            </tr>

        @endisset

    </tbody> --}}
    <tbody id="clear-data">
        @isset($results)

            <td>
                {{ $results->full_name }}
            </td>
            <td>
                {{ $results->doj }}
            </td>
            <td>
                {{ $results->et_name }}
            </td>
            <td>
                {{ $results->AL }}
            </td>
            <td>
                {{ $results->CL }}
            </td>
            <td>
                {{ $results->SL }}
            </td>
            <td>
                {{ $results->ML }}
            </td>

        @endisset

    </tbody>
</table>
