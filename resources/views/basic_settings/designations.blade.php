@extends('../layout/' . $layout)

@section('subhead')
    <title>Designations</title>
@endsection

@section('subcontent')

    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Designations</h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" onclick="window.location='{{ route('Createdesig') }}'"
                class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus" class="w-6 h-6"></i> New</button>
        </div>
    </div>

    <!-- BEGIN: New Order Modal -->
    <form id="editDesigForm" method="POST" action="{{ route('update_desig_single') }}">
        {{ csrf_field() }}
        <div id="desig_modal" class="modal fade" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <!-- BEGIN: Modal Header -->
                    <div class="modal-header">
                        <i data-feather="edit" class="w-5 h-5 me-2"></i>
                        <h2 class="fw-medium fs-base me-auto">Edit Designation</h2>
                    </div>
                    <!-- END: Modal Header -->
                    <!-- BEGIN: Modal Body -->
                    <div class="modal-body">
                        <div class="mt-2 fw-medium">
                            <label for="desig_name">Designation Name</label>
                            <input type="text" form="editDesigForm" onkeyup="this.value = initCap(this.value);"
                                class="form-control flex-1" name="desig_name" id="desig_name"
                                placeholder="Enter Designation" value="{{ old('desig_name') }}">

                            <input type="text" hidden form="editDesigForm"
                                class="form-control flex-1 text-center" name="desigId" id="desigId"
                                placeholder="id" value="{{ old('id') }}">

                            <input type="text" hidden form="editDesigForm" class="form-control flex-1 text-center"
                                name="created_by" id="created_by" value="{{ Auth::user()->name }}">
                        </div>

                        <div class="mt-3 fw-medium">
                            <label for="modal_desig_name_bn">পদবীর নাম</label>
                            <input type="text" form="editDesigForm"
                                class="form-control flex-1" name="desig_name_bn" id="modal_desig_name_bn"
                                placeholder="পদবীর নাম লিখুন" value="{{ old('desig_name_bn') }}">
                        </div>
                    </div>
                    <!-- END: Modal Body -->
                    <!-- BEGIN: Modal Footer -->
                    <div class="modal-footer text-end mt-10">
                        <button type="button" data-bs-dismiss="modal" class="btn-hover-sm color-11 hvr-grow me-5"><i
                                data-feather="x" class="w-5 h-5"></i> Cancel</button>
                        <button type="submit" form="editDesigForm" class="btn-hover-sm color-5 hvr-grow"><i data-feather="save"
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
                    <th class="text-center">Attachment</th>
                    <th class="text-center">Created By</th>
                    <th class="text-center">Created Date</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($designations as $designation)
                    <tr>
                        <td class="text-center">{{ $loop->iteration++ }}</td>
                        <td style="cursor: pointer" class="text-left"> <!-- onclick="edit_model('{{ addslashes($designation->desig_name) }}', '{{ $designation->id }}', '{{ addslashes($designation->desig_name_bn ?? '') }}');"-->
                            <div class="fw-medium">{{ $designation->desig_name }}</div>
                            @if (!empty($designation->desig_name_bn))
                                <div class="text-muted fs-xs">{{ $designation->desig_name_bn }}</div>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" onchange="aChange('{{ $designation->id}}');" role="switch" id="isactive"
                                    {{ $designation->desig_status == 1 ? 'checked' : '' }} >
                                    <input type="text" hidden id="cID">
                            </div>
                        </td>
                        <td class="text-center"><a href="{{ route('desig.downdesig', $designation->file_name) }}">{{ $designation->file_name }}</a></td>
                        <td class="text-center">{{ $designation->created_by ?: 'Manuall' }}</td>
                        <td class="text-center">{{ $designation->created_at->format('d-M-Y h:i A') }}</td>
                        <td class="text-center">
                            <div class="action-group justify-content-center">
                                <a href="{{ route('edit_desig', [$designation->id]) }}"
                                    class="action-btn action-btn-edit"
                                    data-tippy-content="Edit Designation"
                                    aria-label="Edit Designation">
                                    <i class="fa-regular fa-pen-to-square"></i>
                                </a>

                                <a href="{{ route('del_desig', [$designation->id]) }}"
                                    class="action-btn action-btn-delete"
                                    data-tippy-content="Delete Designation"
                                    aria-label="Delete Designation"
                                    style="{{ Auth::user()->user_type == 'Operator' ? 'pointer-events: none; opacity: 0.5;' : '' }}">
                                    <i class="fa-regular fa-trash-can"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@section('script')
    <script src="{{ asset('/resources/js/avro-v1.1.4.min.js') }}"></script>
    <script src="{{ asset('/resources/js/bangla-transliteration.js') }}"></script>
    <script type="text/javascript">

        $.switcher();

        function edit_model( name, idd, name_bn ){
            document.getElementById("desig_name").value = name;
            document.getElementById("desigId").value = idd;
            if (document.getElementById("modal_desig_name_bn")) {
                document.getElementById("modal_desig_name_bn").value = name_bn || '';
            }
            $('#desig_modal').modal('show');
        }

        function aChange(idd) {
            document.getElementById("cID").value= idd;
        }

        $(document).ready(function() {
            bindAutoTransliteration('#desig_name', '#modal_desig_name_bn');
            attachBanglaInputSuggestions('#modal_desig_name_bn');

            var table = $("#EntryTable").DataTable({
                "responsive": true,
                "lengthChange": true,
                "autoWidth": false,
                "pageLength": 10,
                "paging": true,
                "ordering": true,
                buttons: ["pdf", "print", "excel"],
                columnDefs: [{
                    orderable: false,
                    targets: [5,2]
                }],
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'All'],
                ],
            });

            // Re-initialize tooltips whenever DataTables redraws (page change, search, sort)
            $('#EntryTable').on('draw.dt', function () {
                initTooltips('#EntryTable');
            });
            initTooltips('#EntryTable');


            const element1 = document.querySelectorAll('#isactive');
            if (element1.length !== 0) {
                for (var i = 0; i < element1.length; i++) {
                    element1[i].addEventListener('change', function() {
                        if ($(this).prop("checked") == true) {
                            var cID=document.getElementById('cID').value;
                            $.ajax({
                                beforeSend: function(){
                                    $("#llogo").addClass("spinner");
                                    $("#loading-overlay").show();
                            },
                            error: function() {
                                $("#llogo").removeClass("spinner");
                            },
                            complete: function(){
                                $("#llogo").removeClass("spinner");
                                $("#loading-overlay").hide();
                            },
                            type: "GET",
                              url: "{{ route('update_desig') }}", // Route
                              data: { 'rowId':cID,'Status_value':1 },
                              success: function (res) {
                                message(res.mes, '#29912b', 'white', 'error', 'Success');
                                }
                             })

                        } else {

                            var cID=document.getElementById('cID').value;
                            $.ajax({
                                beforeSend: function(){
                                    $("#llogo").addClass("spinner");
                            },
                            complete: function(){
                                $("#llogo").removeClass("spinner");
                            },
                            type: "GET",
                              url: "{{ route('update_desig') }}", // Route
                              data: { 'rowId':cID,'Status_value':0 },
                              success: function (res) {
                                message(res.mes, '#29912b', 'white', 'error', 'Success');
                                }
                             })

                        }
                    });
                }
            }



        });


    </script>
@endsection
