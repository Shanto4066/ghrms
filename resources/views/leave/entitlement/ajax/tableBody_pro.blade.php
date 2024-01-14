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
    function getPivotArray(dataArray, rowIndex, colIndex, dataIndex) {
        //Code from https://techbrij.com
        var result = {},
            ret = [];
        var newCols = [];
        for (var i = 0; i < dataArray.length; i++) {

            if (!result[dataArray[i][rowIndex]]) {
                result[dataArray[i][rowIndex]] = {};
            }
            result[dataArray[i][rowIndex]][dataArray[i][colIndex]] = dataArray[i][dataIndex];

            //To get column names
            if (newCols.indexOf(dataArray[i][colIndex]) == -1) {
                newCols.push(dataArray[i][colIndex]);
            }
        }

        newCols.sort();
        var item = [];

        //Add Header Row
        item.push('Item');
        item.push.apply(item, newCols);
        ret.push(item);

        //Add content 
        for (var key in result) {
            item = [];
            item.push(key);
            for (var i = 0; i < newCols.length; i++) {
                item.push(result[key][newCols[i]] || "-");
            }
            ret.push(item);
        }
        return ret;
    }
</script>
