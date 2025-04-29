@extends('../layout/' . $layout)

@section('subhead')
    <title>KPI</title>
@endsection


@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">KPIs</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> New</button>
        </div>
    </div>

    <div class="box p-5">

        <div class="card mb-2">
            <div class="card-body">
                <div class="row">
                    <form id="leave-search">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2 " id="f_emp_id"
                                        name="f_emp_id" form="leave-search">
                                        <option value="">ALL</option>

                                    </select>
                                    <label for="status">KPI</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2 " id="f_kpi_id"
                                        name="f_kpi_id" form="leave-search">
                                        <option value="">ALL</option>

                                    </select>
                                    <label for="status">KPI</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2 " id="f_kra_id"
                                        name="f_kra_id" form="leave-search">
                                        <option value="">ALL</option>

                                    </select>
                                    <label for="status">KPI</label>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2 " id="f_frequency_id"
                                        name="f_frequency_id" form="leave-search">
                                        <option value="">ALL</option>

                                    </select>
                                    <label for="status">Frequency</label>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2 " id="f_frequency_val_id"
                                        name="f_frequency_val_id" form="leave-search">
                                        <option value="">ALL</option>

                                    </select>
                                    <label for="status">Frequency Value</label>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>

        <table class="table table-hover table-striped" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y">
                    <th>SL#</th>
                    <th>KPI</th>
                    <th>KRA & Period</th>
                    <th>Employee</th>
                    <th>Target & Frequency</th>
                    <th>Line Manager</th>
                    <th>Actions</th>
                    {{-- <th>Status</th>
                    <th>Actions</th> --}}
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        //Call New Form
        function new_button() {
            return window.location.href = "{{ route('mkpi.create') }}";
        }

        //DataTable
        aTable = $('#EntryTable').DataTable({
            processing: false,
            serverSide: false,
            ordering: false,
            paging: true,
            pageLength: 5,
            lengthMenu: [
                [5, 10, 50, 100, -1],
                [5, 10, 50, 100, "All"]
            ],
            bDestroy: true,
            language: {
                search: '',
                searchPlaceholder: "Search by anything",
                zeroRecords: 'No records found',
                emptyTable: 'No data available in table',
            },
            ajax: "{{ route('mkpi.get-kpi-data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    render: function(data, type, row) {
                        var kpi = row.name;
                        return kpi;
                    }
                },
                {
                    render: function(data, type, row) {

                        var sd = moment(row.start_date).format('DD MMM YYYY');
                        var ed = moment(row.end_date).format('DD MMM YYYY');

                        var kra = '<div class="text-xs">' + row.kra_name + '</div>';
                        var period = '<div class="text-xs text-primary">' + sd + ' - ' + ed + '</div>';
                        return kra + period;
                    }
                },
                {
                    render: function(data, type, row) {

                        var fullname = row.emp_name;
                        var department = row.depart_name;

                        var fullname = '<div class="text-xs">' + fullname + '</div>';
                        var department = '<div class="text-xs text-primary">' + department + '</div>';
                        return fullname + department;
                    }
                },
                {
                    render: function(data, type, row) {
                        var target = Math.floor(row.target);
                        var frequency = row.frequency;
                        var frequency_value = row.frequency_value;
                        var weight = row.weight;
                        var target =
                            '<div class="text-xs"><i class="fa-brands fa-nfc-directional me-1"></i>' +
                            target + '/' + weight + '</div>';

                        // Format frequency display based on frequency type
                        var frequencyDisplay = frequency;
                        if (frequency === 'Monthly' && frequency_value) {
                            // Convert numeric month to month name
                            var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                            var monthIndex = parseInt(frequency_value) - 1; // Convert to 0-based index
                            if (monthIndex >= 0 && monthIndex < 12) {
                                frequencyDisplay = frequency + ' (' + monthNames[monthIndex] + ')';
                            }
                        } else if (frequency === 'Weekly' && frequency_value) {
                            frequencyDisplay = frequency + ' (Week-' + frequency_value + ')';
                        } else if (frequency === 'Quarterly' && frequency_value) {
                            frequencyDisplay = frequency + ' (Q' + frequency_value + ')';
                        } else if (frequency === 'Yearly' && frequency_value) {
                            frequencyDisplay = frequency + ' (' + frequency_value + ')';
                        }

                        var frequencyHtml = '<div class="text-xs text-primary">' + frequencyDisplay + '</div>';
                        return target + frequencyHtml;
                    }
                },
                {
                    render: function(data, type, row) {
                        var lm_name = row.lm_name;
                        var lm_name = '<div class="text-xs"><i class="fa-solid fa-person-rifle me-1"></i>' +
                            lm_name + '</div>';
                        return lm_name;
                    }
                },
                {
                    render: function(data, type, row) {
                        var kpi_ds_id = row.kpi_ds_id;
                        var kpi_ms_id = row.id;
                        var html = '';
                        html += '<div class="row align-items-center">';
                        html +=
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1 w3-text-white" style="width: 30px" onclick="edit(' + kpi_ms_id + ',' + kpi_ds_id + ');">';
                        html += '<i class="fa fa-edit"></i> </button>';
                        html +=
                            '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 30px">';
                        html += '<i class="fa fa-times"></i> </button>';
                        html += '</div>';
                        return html;
                    }
                }


            ]
        });

        //Edit Model
        function edit(kpi_ms_id, kpi_ds_id) {
            return window.location.href = "{{ route('mkpi.edit', ['kpi_ms_id' => ':kpi_ms_id', 'kpi_ds_id' => ':kpi_ds_id']) }}".replace(':kpi_ms_id', kpi_ms_id).replace(':kpi_ds_id', kpi_ds_id);
        }



        //Delete Row Data
        function del(del_id) {

            $.ajax({
                beforeSend: function() {
                    $("#llogo").addClass("spinner");
                    $("#loading-overlay").show();
                },
                error: function(res) {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                    var errorMessage = res.status + ': ' + res.statusText
                    message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                },
                complete: function() {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                },
                type: 'GET',
                url: "{{ route('destroy-leave-period') }}", // Route
                data: {
                    'del_id': del_id
                },
                success: function(res) {
                    $("#llogo").removeClass("spinner");
                    $("#loading-overlay").hide();
                    if (res.types == 'e') {
                        message(res.messege, '#FF0000', 'white', 'error', 'error');
                    } else {
                        message(res.messege, '#29912b', 'white', 'error', 'Success');

                        $('#EntryTable').DataTable().ajax.reload(function(settings, json) {
                            $.switcher();
                        });
                    }
                }
            });
        }
    </script>
@endsection
