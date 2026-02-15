@extends('../layout/' . $layout)

@section('subhead')
    <title>Holidays</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Holidays</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> New</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform" method="POST" action="{{ route('holidays.store') }}">
        {{ csrf_field() }}
        <div id="dept_modal" class="modal fade" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">New Holidays</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">
                        <div class="g-col-12 mt-10">
                            <label for="date"> Enter Date</label>
                            <input type="text" form="myform"
                                class="form-control flex-1 text-center date" name="date" id="date"
                                placeholder="Enter Date" value="{{ old('date') }}">

                            <label for="name"> Enter Name</label>
                            <input type="text" form="myform" onkeyup="this.value = initCap(this.value);"
                                class="form-control flex-1 text-center" name="name" id="name"
                                placeholder="Enter Name" value="{{ old('name') }}">

                            <input type="text" hidden form="myform" onkeyup="this.value = initCap(this.value);"
                                class="form-control flex-1 text-center" name="id" id="id" placeholder="id"
                                value="0">

                            <input type="text" hidden form="myform" class="form-control flex-1 text-center"
                                name="created_by" value="{{ Auth::user()->name }}">
                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">
                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i> Cancel</button>
                        <button type="submit" form="myform" class="btn-hover-sm color-5 hvr-grow"><i data-feather="save"
                                class="w-5 h-5"></i> Save</button>
                    </div>
                    <!-- END: Modal Footer -->
                </div>
            </div>
        </div>
    </form>
    <!-- END: New Order Modal hvr-grow-->

    <div class="box p-5">
        <div class="row mt-3 mb-5 border rounded align-items-end py-5">
            <div class="col-6 border-end">
                <label for="year_filter" class="form-label"> <i data-feather="filter" class="w-4 h-4 me-1"></i> Filter by Year</label>
                <form id="year_form" action="{{ route('go_holidays') }}" method="GET" class="d-flex align-items-center gap-2">
                    <select name="year" id="year_filter" class="form-select w-auto" onchange="this.form.submit()">
                        @php $currentYear = (int) date('Y'); @endphp
                        @for ($y = $currentYear + 1; $y >= $currentYear - 5; $y--)
                            <option value="{{ $y }}" {{ request('year', $currentYear) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </form>
            </div>
            <div class="col-6">
                <form id="up" action="{{ route('uploadusers') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-2 align-items-end">
                        <div class="col-7">
                            <label for="holiday_file" class="form-label">Upload Excel</label>
                            <input type="file" form="up" id="holiday_file" name="file" accept=".xls,.xlsx" class="form-control">
                        </div>
                        <div class="col-5">
                            <button type="submit" form="up" class="btn btn-primary me-1"><i data-feather="upload-cloud" class="w-4 h-4 me-1"></i>Upload</button>
                            <a href="{{ route('downloadholidaysample') }}" class="btn btn-info" style="color: white"><i data-feather="download" class="w-4 h-4 me-1"></i>Download Sample</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-hover table-striped" style="width:100%" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y">
                    <th class="text-center">Sn#</th>
                    <th class="text-center">Date</th>
                    <th class="text-center">Name</th>
                    <th class="text-center">Created By</th>
                    <th class="text-center">Created Date</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($holidays as $holiday)
                    <tr>
                        <td class="text-center">{{ $loop->iteration++ }}</td>
                        <td id="dname" style="cursor: pointer"
                            onclick="edit_model('{{ $holiday->id }}','{{ $holiday->name }}','{{ $holiday->date }}');"
                            class="text-left">
                            {{ date_format(new DateTime($holiday->date), 'd-M-Y') }}</td>
                        <td class="text-center">{{ $holiday->name }}</td>
                        <td class="text-center">{{ @$holiday->createdBy->name }}</td>
                        <td class="text-center">{{ $holiday->created_at->format('d-M-Y h:i A') }}</td>
                        <td>
                            <div class="row d-flex justify-content-center">
                                <button
                                    onclick="edit_model('{{ $holiday->id }}','{{ $holiday->name }}','{{ $holiday->date }}');"
                                    id="openmodel" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px"><i
                                        class="ri-arrow-up-line"></i> | EDIT</button>

                                <a href="{{ route('delholidays', [$holiday->id]) }}"
                                    class="btn btn-sm btn-danger hvr-grow m-1"
                                    style="width: 80px; pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i
                                        class="ri-delete-bin-6-line hvr-buzz"></i> |
                                    Del</a>

                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@section('script')
    <script type="text/javascript">
        $('.date').daterangepicker({
            autoApply: true,
            singleDatePicker: true,
            autoUpdateInput: false,
            locale: {
                format: 'DD-MMM-Y',
                cancelLabel: 'Clear'
            }
        });
        $('input[name="date"]').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD-MMM-Y'));
        });

        function edit_model(idd, name, date) {
            document.getElementById("id").value = idd;
            document.getElementById("name").value = name;
            document.getElementById("date").value = date;
            $('#dept_modal').modal('show');
        }

        function new_button() {
            document.getElementById("name").value = "";
            document.getElementById("date").value = "";
            document.getElementById("id").value = "0";
            $('#dept_modal').modal('show');
        }



        $(document).ready(function() {

            $(function() {
                $("#EntryTable").DataTable({
                    "responsive": true,
                    "lengthChange": true,
                    "autoWidth": false,
                    "pageLength": 10,
                    "paging": true,
                    "ordering": true,
                    buttons: ["pdf", "print", "excel"],
                    columnDefs: [{
                        orderable: false,
                        targets: [5, 2]
                    }],
                    lengthMenu: [
                        [10, 25, 50, -1],
                        [10, 25, 50, 'All'],
                    ],

                });

            });


        });

        @if (!empty($errors->all()))
            @foreach ($errors->all() as $eerror)
                message("{{ $eerror }}", '#FF0000', 'white', 'error', 'error');
            @endforeach
        @endif

        @if (Session::has('messege'))
            var type = "{{ Session::get('alert-type') }}"
            var mess = "{{ Session::get('messege') }}"
            switch (type) {
                case 's':
                    message(mess, '#29912b', 'white', 'error', 'Success');
                    break;
                case 'e':
                    message(mess, '#FF0000', 'white', 'error', 'error');
                    break;
            }
        @endif
    </script>
@endsection
