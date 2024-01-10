<table class="table table-separate table-head-custom table-checkable table-striped text-nowrap">
    <thead>
        <tr>

            <td>Employee</td>

            <td>Gender</td>
            <td>Joining Date</td>
            <td>Employee Type</td>
            @isset($lts)
                @foreach ($lts as $lt)
                    <td>{{ ucfirst($lt->short_code) }}</td>
                @endforeach
            @endisset
        </tr>
    </thead>
    <tbody id="clear-data">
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
                                    {{ number_format($lt->number_of_days/$value, 2) }}
                                    @else
                                        {{ $lt->number_of_days }}
                                    @endif
                                @endif
                            @elseif($lt->gender_specification == 'all')
                                @if (in_array($emp->emp_type, $employemnt_types))
                                    <span class="text-danger">N/A</span>
                                @else
                                @if ($value == 12)
                                    {{-- permanent employee  --}}
                                    @if ($emp->emp_type == 8)
                                        {{ number_format($lt->number_of_days) }}

                                    {{-- probation employee  --}}

                                    @elseif($emp->emp_type == 1)

                                        {{ number_format($lt->number_of_days/$value, 2)*8 }}

                                    @endif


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

    </tbody>
</table>
