<table class="table table-separate table-head-custom table-checkable table-striped text-nowrap">
    <thead>
        <tr>
            <td>Leave Type</td>
            <td>Total </td>
            {{-- <td>Gender</td> --}}
            {{-- <td>Joining Date</td> --}}
            {{-- <td>Employee Type</td> --}}
            {{-- @isset($lts)
                @foreach ($lts as $lt)
                    <td>{{ ucfirst($lt->short_code) }}</td>
                @endforeach
            @endisset --}}
        </tr>
    </thead>

    <tbody id="clear-data">
        @isset($results)
            @foreach ($results as $result)
                <tr>

                    <td>
                        {{ $result->leave_name }}
                    </td>

                    <td>
                        {{ $result->qty }}
                    </td>

                </tr>
            @endforeach

        @endisset

    </tbody>
</table>

<script>

</script>
