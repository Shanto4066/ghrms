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
                                    <select class="custom-select w-100 form-control select2 " id="emps_name"
                                        name="emps_name" form="leave-search">
                                        <option value="">ALL</option>

                                    </select>
                                    <label for="status">Employee</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2 " id="f_kpi_id" name="f_kpi_id"
                                        form="leave-search">
                                        <option value="">ALL</option>

                                    </select>
                                    <label for="status">KPI</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2 " id="f_kra_id" name="f_kra_id"
                                        form="leave-search">
                                        <option value="">ALL</option>

                                    </select>
                                    <label for="status">KRA</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-label-group in-border mt-3">
                                    <select class="custom-select w-100 form-control select2 " id="period_id"
                                        name="period_id" form="leave-search">
                                        <option value="">ALL</option>
                                        @foreach ($periods as $item)
                                            <option value="{{ $item->id }}">{{ $item->start_date }} ~
                                                {{ $item->end_date }}</option>
                                        @endforeach
                                    </select>
                                    <label for="status">Period</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-label-group in-border mt-3">
                                    <select name="frequency" id="frequency" class="form-control">
                                        <option value="">=Frequency=</option>
                                        <option value="Weekly">Weekly</option>
                                        <option value="Monthly">Monthly</option>
                                        <option value="Quarterly">Quarterly</option>
                                        <option value="Yearly">Yearly</option>
                                    </select>
                                    <label for="status">Frequency</label>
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
            initComplete: function(row, data) {

                var api = this.api();

                // Generating select2 value and lavel from data

                api.column(7).data().unique().sort().each(function(d, j) {
                    $("#emps_name").append(new Option(d, d));
                });
                api.column(8).data().unique().sort().each(function(d, j) {
                    $("#f_kpi_id").append(new Option(d, d));
                });
                api.column(9).data().unique().sort().each(function(d, j) {
                    $("#f_kra_id").append(new Option(d, d));
                });
                // api.column(11).data().unique().sort().each(function(d, j) {
                //     $("#frequency").append(new Option(d, d));
                // });

            },
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }],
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
                            var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep',
                                'Oct', 'Nov', 'Dec'
                            ];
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

                        var frequencyHtml = '<div class="text-xs text-primary">' + frequencyDisplay +
                            '</div>';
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
                            '<button type="button" class="btn btn-sm btn-primary hvr-grow m-1 w3-text-white" style="width: 30px" onclick="edit(' +
                            kpi_ms_id + ',' + kpi_ds_id + ');">';
                        html += '<i class="fa fa-edit"></i> </button>';
                        html +=
                            '<button type="button" class="btn btn-sm btn-danger hvr-grow m-1" style="width: 30px">';
                        html += '<i class="fa fa-times"></i> </button>';
                        html += '</div>';
                        return html;
                    }
                },
                {
                    visible: false,
                    data: 'emp_name'
                },
                {
                    visible: false,
                    data: 'name'
                },
                {
                    visible: false,
                    data: 'kra_name'
                },
                {
                    visible: false,
                    data: 'kpi_period_id'
                },
                {
                    visible: false,
                    data: 'frequency'
                },


            ]
        });

        $('#emps_name').on('change', function() {
            if (this.value == '') {
                aTable.columns(7).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(7).search(regExSearch, true, false).draw();
            }
            aTable.state.clear();
        });
        $('#f_kpi_id').on('change', function() {
            if (this.value == '') {
                aTable.columns(8).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(8).search(regExSearch, true, false).draw();
            }
            aTable.state.clear();
        });
        $('#f_kra_id').on('change', function() {
            if (this.value == '') {
                aTable.columns(9).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(9).search(regExSearch, true, false).draw();
            }
            aTable.state.clear();
        });
        $('#period_id').on('change', function() {


            if (this.value == '') {
                aTable.columns(10).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(10).search(regExSearch, true, false).draw();
            }
            aTable.state.clear();
        });
        $('#frequency').on('change', function() {


            if (this.value == '') {
                aTable.columns(11).search('', true, false, false).draw(false);
            } else {
                regExSearch = '^' + this.value + '$';
                aTable.columns(11).search(regExSearch, true, false).draw();
            }
            aTable.state.clear();
        });

        //Edit Model
        function edit(kpi_ms_id, kpi_ds_id) {
            return window.location.href =
                "{{ route('mkpi.edit', ['kpi_ms_id' => ':kpi_ms_id', 'kpi_ds_id' => ':kpi_ds_id']) }}".replace(':kpi_ms_id',
                    kpi_ms_id).replace(':kpi_ds_id', kpi_ds_id);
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

        $('#kra_id').select2();
        $('#emp_id').select2();
        $('#period_id').select2();
        $('#frequency').select2();
        $('#frequency_value').select2();

        // Function to update frequency value options based on selected frequency
        // $('#frequency').on('change', function() {
        //     var frequency = $(this).val();
        //     var $frequencyValue = $('#frequency_value');

        //     if (frequency === 'Weekly') {
        //         // Add Week-01 to Week-53
        //         $frequencyValue.empty().append('<option value="">=Weekly Value=</option>');
        //         for (var i = 1; i <= 53; i++) {
        //             var weekNum = i.toString().padStart(2, '0');
        //             $frequencyValue.append('<option value="' + weekNum + '">Week-' + weekNum + '</option>');
        //         }
        //     } else if (frequency === 'Monthly') {
        //         // Add months
        //         $frequencyValue.empty().append('<option value="">=Monthly Value=</option>');
        //         var months = [{
        //                 name: 'Jan',
        //                 value: '1'
        //             },
        //             {
        //                 name: 'Feb',
        //                 value: '2'
        //             },
        //             {
        //                 name: 'Mar',
        //                 value: '3'
        //             },
        //             {
        //                 name: 'Apr',
        //                 value: '4'
        //             },
        //             {
        //                 name: 'May',
        //                 value: '5'
        //             },
        //             {
        //                 name: 'Jun',
        //                 value: '6'
        //             },
        //             {
        //                 name: 'Jul',
        //                 value: '7'
        //             },
        //             {
        //                 name: 'Aug',
        //                 value: '8'
        //             },
        //             {
        //                 name: 'Sep',
        //                 value: '9'
        //             },
        //             {
        //                 name: 'Oct',
        //                 value: '10'
        //             },
        //             {
        //                 name: 'Nov',
        //                 value: '11'
        //             },
        //             {
        //                 name: 'Dec',
        //                 value: '12'
        //             }
        //         ];
        //         months.forEach(function(month) {
        //             $frequencyValue.append('<option value="' + month.value + '">' + month.name +
        //                 '</option>');
        //         });
        //     } else if (frequency === 'Quarterly') {
        //         // Add quarters
        //         $frequencyValue.empty().append('<option value="">=Quarterly Value=</option>');
        //         for (var i = 1; i <= 4; i++) {
        //             $frequencyValue.append('<option value="Q' + i + '">Q' + i + '</option>');
        //         }
        //     } else if (frequency === 'Yearly') {
        //         // Get years from period
        //         $frequencyValue.empty().append('<option value="">=Yearly Value=</option>');
        //         var selectedPeriod = $('#period_id option:selected').text();

        //         // Clear existing options
        //         $frequencyValue.empty();

        //         if (selectedPeriod == "ALL") {
        //             $frequencyValue.append('<option value="">Select Period First</option>');
        //             $('#period_id').select2('open');
        //         } else {
        //             $frequencyValue.append('<option value="">=Frequency Value=</option>');
        //             var periodStartDate = selectedPeriod.split('~')[0].trim();
        //             var periodEndDate = selectedPeriod.split('~')[1].trim();
        //             var startYear = new Date(periodStartDate).getFullYear();
        //             var endYear = new Date(periodEndDate).getFullYear();

        //             for (var year = startYear; year <= endYear; year++) {
        //                 $frequencyValue.append('<option value="' + year + '">' + year + '</option>');
        //             }
        //         }
        //     }

        //     // Trigger change event to update select2
        //     $frequencyValue.trigger('change');
        // });

        // Also update frequency values when period changes (for yearly frequency)
        $('#period_id').on('change', function() {
            if ($('#frequency').val() === 'Yearly') {
                $('#frequency').trigger('change');
            }
        });
    </script>
@endsection
