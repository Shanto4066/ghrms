@extends('../layout/' . $layout)

@section('subhead')
    <title>Help Desk</title>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Help Desk</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="window.location='{{ route('help.create') }}'"
                class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus" class="w-6 h-6"></i> New</button>
        </div>
    </div>

    <div class="box p-5" style="min-height: 550px;">
        <div class="table-responsive">

            <table class="table  table-hover table-striped" id="EntryTable" width="100%">
                <thead>
                    <tr class="intro-y">
                        <th>SL#</th>
                        <th>Title</th>
                        {{-- <th>Details</th> --}}
                        <th>Created By</th>
                        <th>Created at</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        //DataTable
        aTable = $('#EntryTable').DataTable({
            processing: false,
            serverSide: false,

            ajax: "{{ route('help.getdata') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'title',
                    name: 'title'
                },
                // {
                //     data: 'details',
                //     name: 'details'
                // },
                {
                    data: 'createdBy',
                    name: 'createdBy'
                },
                {
                    render: function(data, type, row) {
                        return moment(row.created_at).format("DD-MMM-YYYY h:mm:ss a");

                    }
                },
                {
                    render: function(data, type, row) {

                        var idd = "'" + row.id + "'";

                        var html = '';
                        html += '<div class="row justify-content-center align-items-center">';
                        html +=
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px;" onclick="CallEdit(' +
                            idd + ',1)">';
                        html += '<i class="ri-arrow-up-line"></i> | EDIT</button>';
                        html +=
                            '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 80px;" onclick="CallEdit(' +
                            idd + ',2)">';
                        html += '<i class="ri-arrow-up-line"></i> | DEL</button>';
                        html += '</div>';
                        return html;
                    }
                },
            ]
        });

        function CallEdit(eid, ty) {

            aTable.state.save(true);
            if (ty == 1) {
                window.location.href = route('help.edit', eid);
            } else {
                window.location.href = route('help.delete', eid);
            }

        }
    </script>
@endsection
