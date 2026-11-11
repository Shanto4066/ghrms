@extends('../layout/' . $layout)

@section('subhead')
    <title>Salary Summery</title>
@endsection


@section('subcontent')
    @push('css')
    @endpush
    <div class="row">
        <div class="box p-5">
            <div class="row">
                <div class="col-md-12">
                    <table class="table table-hover border table-striped" id="EntryTable" width="100%">
                        <thead>

                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        //date picker

        //DataTable
        aTable = $('#EntryTable').DataTable({
            processing: false,
            serverSide: false,
            ordering: false,
            responsive: true,
            paging: true,
            bDestroy: true,
            pageLength: 10,
            ajax: "{{ route('payroll.salary.summery.datatable') }}",
            columnDefs: [{
                "defaultContent": "-",
                "targets": "_all",
            }],
            columns: [{
                    title: 'Company & Staff',
                    render: function(data, type, row) {
                        return '<i class="fa fa-building text-primary"></i> <span class="fw-bold">' + row
                            .company_name + '</span><br> Total Staff ' + row.total_employee + '';
                    },
                    className: 'text-left align-middle'
                },
                {
                    title: 'Processed',
                    render: function(data, type, row) {
                        var process_type = row.process_type;
                        var bonus_type = row.bonus_type ?? '';
                        var process_date = moment(row.process_date).format('DD-MMM-YYYY');
                        var icon = process_type === 'Salary' ?
                            '<i class="fa fa-money-bill-wave text-success"></i>' :
                            '<i class="fa fa-gift text-warning"></i>';
                        var badgeClass = process_type === 'Salary' ? 'badge bg-success' :
                            'badge bg-warning text-dark';
                        return icon + ' <span class="' + badgeClass + '">' + process_type +
                            ' ' + bonus_type +
                            '</span><br><small class="text-muted"><i class="fa fa-calendar-alt"></i> ' +
                            process_date + '</small>';
                    },
                    className: 'text-left align-middle'
                },
                {
                    title: 'Total Salary',
                    render: function(data, type, row) {
                        var salary = row.total_salary ? Number(row.total_salary).toLocaleString('en-US') :
                            '0';
                        return '<span class="fw-bold border rounded-3 p-2"><i class="fa fa-coins text-warning"></i> ' +
                            salary + '</span>';
                    },
                    className: 'text-center align-middle'
                },
                {
                    title: 'Status',
                    render: function(data, type, row) {
                        var status = row.status;
                        var badgeClass = status === 'Proccesed' ? 'badge bg-warning p-2 text-dark' :
                            'badge bg-success p-2 text-white';
                        return '<span class="' + badgeClass + '">' + status + '</span>';
                    },
                    className: 'text-center align-middle'
                },
                {
                    title: 'Actions',
                    render: function(data, type, row) {


                        var idd = "'" + row.id + "'";
                        var status = "'" + row.status + "'";


                        var html = '';
                        html += '<div class="text-center">';
                        html += '<button type="button" class="btn btn-sm btn-success m-1" onclick="showdetailsview(' +
                            idd + ');">';
                        html += '<i class="fa-solid fa-binoculars"></i></button>';
                        html += '<button type="button" class="btn btn-sm btn-primary m-1" onclick="edit(' +
                            idd + ');">';
                        html += '<i class="fa fa-edit"></i></button>';
                        html += '<button type="button" class="btn btn-sm btn-danger m-1" onclick="del(' +
                            idd + ',' + status + ');">';
                        html += '<i class="fa fa-trash-alt"></i></button>';
                        html += '</div>';
                        return html;
                    },
                    className: 'text-center align-middle'
                },
            ]
        });

        function edit(id) {
            window.location.href = "{{ route('payroll.salary.summery.edit', ['id' => ':id']) }}".replace(':id', id);
        }

        function showdetailsview(id) {
            // Open pay bill report in new tab
            var url = "{{ route('payroll.salary.paybill.report', ['id' => ':id']) }}".replace(':id', id);
            window.open(url, '_blank');
        }

        function del(id, status) {

            if (status == 'Approved') {
                message('Approved salary summery cannot be deleted!', '#FF0000', 'white', 'error', 'Error');
                return false;
            }

            iziToast.info({
                timeout: 20000,
                overlay: true,
                displayMode: 'once',
                id: 'inputs',
                zindex: 999,
                title: 'Are you sure you want to delete this salary summery?',
                message: '',
                position: 'center',
                drag: false,
                buttons: [
                    ['<button class="save">Yes</button>', function(instance, toast, button, e, inputs) {
                        $.ajax({
                            beforeSend: function() {
                                $("#llogo").addClass("spinner");
                            },
                            error: function(res) {
                                $("#llogo").removeClass("spinner");
                                var errorMessage = res.status + ': ' + res.statusText
                                message(errorMessage, '#FF0000', 'white', 'error', 'Error');
                            },
                            complete: function() {
                                $("#llogo").removeClass("spinner");
                            },
                            url: "{{ route('payroll.salary.deleteSalarySummery', ['id' => ':id']) }}"
                                .replace(':id', id),
                            type: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                message(response.message, '#008000', 'white', 'success',
                                    'Success');
                                aTable.ajax.reload();
                            }
                        });
                        instance.hide({
                            transitionOut: 'fadeOut'
                        }, toast, 'button');
                    }, true],
                    ['<button>No</button>', function(instance, toast, button, e, inputs) {
                        instance.hide({
                            transitionOut: 'fadeOut'
                        }, toast, 'button');
                    }]
                ],

            });
        }
    </script>
@endsection
