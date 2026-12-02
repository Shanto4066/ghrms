@extends('../layout/' . $layout)

@section('subhead')
    <title>Departments</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Departments</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="new_button()" class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus"
                    class="w-6 h-6"></i> New</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="myform" method="POST" action="{{ route('dept.store') }}">
        {{ csrf_field() }}
        <div id="dept_modal" class="modal fade" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">New Department</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">
                        <div class="g-col-12 mt-10">
                            <label for="depart_name"> Enter Department Name</label>
                            <!-- 
                            onkeyup="this.value = initCap(this.value);"
onkeyup="this.value = initCap(this.value);"
                            -->
                            <input type="text" form="myform" 
                                class="form-control flex-1 text-center" name="depart_name" id="depart_name"
                                placeholder="Enter Department name" value="{{ old('depart_name') }}">

                            <input type="text" hidden form="myform" 
                                class="form-control flex-1 text-center" name="id" id="id" placeholder="id"
                                value="{{ old('id') }}">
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

        <table class="table table-hover table-striped" style="width:100%" id="EntryTable" width="100%">
            <thead>
                <tr class="intro-y">
                    <th class="text-center">Sn#</th>
                    <th class="text-center">Name</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Created By</th>
                    <th class="text-center">Created Date</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($departments as $department)
                    <tr>
                        <td class="text-center">{{ $loop->iteration++ }}</td>
                        <td id="dname" style="cursor: pointer"
                            onclick="edit_model('{{ $department->depart_name }}','{{ $department->id }}');"
                            class="text-left">{{ $department->depart_name }}</td>
                        <td class="text-center">
                            <div class="form-check form-check-inline">
                                <!-- <input class="form-check-input" type="checkbox" onchange="aChange('{{ $department->id }}');"
                                    role="switch" id="isactive" {{ $department->depart_status == 1 ? 'checked' : '' }}>
                                <input type="text" hidden id="cID"> -->
                                <input class="form-check-input" type="checkbox"
                                    onchange="aChange('{{ $department->id }}', this)"
                                    role="switch" id="isactive" {{ $department->depart_status == 1 ? 'checked' : '' }}>
                            </div>
                        </td>
                        <td class="text-center">{{ $department->createdBy->name ?? 'Manual' }}</td>
                        <td class="text-center">{{ $department->created_at->format('d-M-Y h:i A') }}</td>
                        <td>
                            <div class="row d-flex justify-content-center">
                                <button onclick="edit_model('{{ $department->depart_name }}','{{ $department->id }}');"
                                    id="openmodel" class="btn btn-sm btn-primary hvr-grow m-1" style="width: 80px"><i
                                        class="ri-arrow-up-line"></i> | EDIT</button>

                                <a href="{{ route('del_dept', [$department->id]) }}"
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
        $.switcher();

        function edit_model(name, idd) {
            document.getElementById("depart_name").value = name;
            document.getElementById("id").value = idd;
            $('#dept_modal').modal('show');
        }

        function new_button() {
            document.getElementById("depart_name").value = "";
            document.getElementById("id").value = "";
            $('#dept_modal').modal('show');
        }

        function aChange(idd) {
            // document.getElementById("cID").value = idd;
            checkbox.dataset.departmentId = id;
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


            const element1 = document.querySelectorAll('#isactive');
            if (element1.length !== 0) {
                for (var i = 0; i < element1.length; i++) {
                    element1[i].addEventListener('change', function() {
                        if ($(this).prop("checked") == true) {
                            // var cID = document.getElementById('cID').value;
                            var cID = this.dataset.departmentId;
                            $.ajax({
                                beforeSend: function() {
                                    $("#llogo").addClass("spinner");
                                    $("#loading-overlay").show();
                                },
                                error: function() {
                                    $("#llogo").removeClass("spinner");
                                },
                                complete: function() {
                                    $("#llogo").removeClass("spinner");
                                    $("#loading-overlay").hide();
                                },
                                type: "GET",
                                url: "{{ route('update_dept') }}", // Route
                                data: {
                                    'rowId': cID,
                                    'Status_value': 1
                                },
                                success: function(res) {
                                    message(res.mes, '#29912b', 'white', 'error', 'Success');
                                }
                            })

                        } else {

                            // var cID = document.getElementById('cID').value;
                            var cID = this.dataset.departmentId;
                            $.ajax({
                                beforeSend: function() {
                                    $("#llogo").addClass("spinner");
                                },
                                complete: function() {
                                    $("#llogo").removeClass("spinner");
                                },
                                type: "GET",
                                url: "{{ route('update_dept') }}", // Route
                                data: {
                                    'rowId': cID,
                                    'Status_value': 0
                                },
                                success: function(res) {
                                    message(res.mes, '#29912b', 'white', 'error', 'Success');
                                }
                            })

                        }
                    });
                }
            }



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
