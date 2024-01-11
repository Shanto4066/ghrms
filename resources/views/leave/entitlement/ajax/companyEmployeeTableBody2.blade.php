<table class="table table-separate table-head-custom table-checkable table-striped text-nowrap">
    <thead>
        <tr>
            <th>#</th>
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
        @isset($employeeHistory)
            @foreach ($employeeHistory as $emp)
                <tr>
                    <td>{{ $loop->index + 1 }}</td>
                    <td>{{ $emp->full_name }}</td>
                    <td>{{ ucfirst($emp->gender) }}</td>
                    <td>{{ $emp->doj }}</td>
                    <td>
                        {{ $emp->employmentType->name ?? '' }}

                    </td>
                    @foreach ($lts as $lt)
                        <td>

                            @php
                                $employemnt_types = explode(',', $lt->emp_type);
                            @endphp

                            @if ($emp->gender == ucfirst($lt->gender_specification))
                                @if (in_array($emp->emp_type, $employemnt_types))
                                    <span class="text-danger">N/A</span>
                                @else
                                    {{ $lt->number_of_days }}
                                @endif
                            @elseif($lt->gender_specification == 'all')
                                @if (in_array($emp->emp_type, $employemnt_types))
                                    <span class="text-danger">N/A</span>
                                @else
                                    {{ $lt->number_of_days }}
                                @endif
                            @else
                                <span class="text-danger">N/A</span>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
            <div class="ajax-pagination-area">


                {{ $employeeHistory->appends([
                    'employeeHistory' => isset($employeeHistory) ? $employeeHistory : null
                    ])->render()
                }}

            </div>
        @endisset
    </tbody>
</table>
