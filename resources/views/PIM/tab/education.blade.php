 <div class="tab-pane fade" id="v-pills-education" role="tabpanel" aria-labelledby="v-pills-education-tab">

    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto"></h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" data-bs-toggle="modal" data-bs-target="#new-order-modal"
                class="btn-hover-sm color-5 hvr-grow"><i data-feather="plus" class="w-6 h-6"></i>
                New</button>
        </div>
    </div>

    <div class="container">
        <div class="container">
            <div class="table-responsive">
                <table class="cell-border hover stripe table-sm" id="EntryTable">
                    <thead>
                        <tr>
                            <th class="text-center">#SL</th>
                            <th class="text-center">Degree Name</th>
                            <th class="text-center">Field Of Study (Major)</th>
                            <th class="text-center">Duration</th>
                            <th class="text-center">Institute Name</th>
                            <th class="text-center">Passing Year</th>
                            <th class="text-center">Result</th>
                            <th class="text-center">Board</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($emp_edus as $empEdu)
                            <tr>
                                <td class="text-center">{{ $loop->index + 1 }}</td>
                                <td class="text-center">{{ $empEdu->degree_name }}</td>
                                <td class="text-center">{{ $empEdu->major }}</td>
                                <td class="text-center">{{ $empEdu->duration }}</td>
                                <td class="text-center">{{ $empEdu->institute_name }}</td>
                                <td class="text-center">{{ $empEdu->passing_year }}</td>
                                <td class="text-center">{{ $empEdu->result }}</td>
                                <td class="text-center">{{ $empEdu->board ?? '-' }} </td>
                                <td class="text-center">

                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        {{-- <a href="" class="btn btn-sm btn-info hvr-grow "
                                            style="width: 50px;">
                                            <i class="ri-profile-line" style="color: #fff;"></i>
                                        </a> --}}

                                        <!-- Button trigger modal -->
                                        <button style="width: 50px;" type="button"
                                            class="btn btn-sm btn-info hvr-grow "
                                            data-bs-toggle="modal"
                                            data-bs-target="#previewModal{{ $empEdu->id }}">
                                            <i class="ri-profile-line" style="color: #fff;"></i>
                                        </button>

                                        <!-- preview modal -->
                                        <div class="modal fade" id="previewModal{{ $empEdu->id }}"
                                            tabindex="-1" aria-labelledby="exampleModalLabel"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5"
                                                            id="exampleModalLabel">Preview Certificate
                                                        </h1>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">

                                                            <div class="col-md-10 offset-1">
                                                                @if ($empEdu->file_type == 'pdf')
                                                                    <embed
                                                                        src="{{ asset('public/'.$empEdu->files) }}"
                                                                        width="600" height="500"
                                                                        alt="pdf" />
                                                                @endif
                                                                <img width="100%" width="100%"
                                                                    src="{{ asset('public/'.$empEdu->files) }}"
                                                                    alt="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button"
                                                            class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <style>
                                            .modal{
                                                height: 200% !important;
                                            }
                                        </style>



                                        <button style="width: 50px;" type="button"
                                            class="btn btn-sm btn-primary hvr-grow"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editEduModal{{ $empEdu->id }}">
                                            <i class="ri-edit-box-line"></i>
                                        </button>

                                        <!-- BEGIN: education Modal -->
                                        <div id="editEduModal{{ $empEdu->id }}"
                                            class="modal fade w3-animate-zoom" tabindex="-1"
                                            aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <!-- BEGIN: Modal Header -->
                                                    <div class="modal-header">
                                                        <h2 class="fw-medium fs-base me-auto">Edit
                                                            Education Details</h2>
                                                    </div>
                                                    <!-- END: Modal Header -->
                                                    <!-- BEGIN: Modal Body -->
                                                    <form action="{{ route('pim-education-store') }}"
                                                        method="post" enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <input type="hidden" name="emp_mid"
                                                                id="form_education_id"
                                                                @isset($emp) value="{{ $emp->id }}"  @endisset>
                                                            <input type="hidden" name="id"
                                                                id=""
                                                                value="{{ $empEdu->id }}">
                                                            <input type="hidden" name="updateCheck"
                                                                id="" value="update">
                                                            <div class="row">
                                                                <div
                                                                    class="col-md-6 col-sm-6 col-lg-4">
                                                                    <div class="form-group">
                                                                        <div
                                                                            class="form-label-group in-border">
                                                                            <input type="text"
                                                                                id="degree_name"
                                                                                class="form-control"
                                                                                placeholder="Enter Degree Name"
                                                                                value="{{ $empEdu->degree_name }}"
                                                                                name="degree_name"
                                                                                autocomplete="off">
                                                                            <label
                                                                                for="tt8">Degree
                                                                                Name</label>
                                                                        </div>

                                                                    </div>
                                                                </div>

                                                                <div
                                                                    class="col-md-6 col-sm-6 col-lg-4">
                                                                    <div class="form-group">
                                                                        <div
                                                                            class="form-label-group in-border">
                                                                            <input type="text"
                                                                                id="major"
                                                                                class="form-control"
                                                                                placeholder="Enter Field Of Study (Major)"
                                                                                name="major"
                                                                                value="{{ $empEdu->major }}"
                                                                                autocomplete="off">
                                                                            <label for="tt8">Field
                                                                                Of Study (Major)</label>
                                                                        </div>

                                                                    </div>
                                                                </div>

                                                                <div
                                                                    class="col-md-6 col-sm-6 col-lg-4">
                                                                    <div class="form-group">
                                                                        <div
                                                                            class="form-label-group in-border">
                                                                            <input type="text"
                                                                                id="edu_duration"
                                                                                class="form-control"
                                                                                placeholder="Enter Duration"
                                                                                name="duration"
                                                                                value="{{ $empEdu->duration }}"
                                                                                autocomplete="off">
                                                                            <label
                                                                                for="tt8">Duration</label>
                                                                        </div>

                                                                    </div>
                                                                </div>

                                                                <div
                                                                    class="col-md-6 col-sm-6 col-lg-4">
                                                                    <div class="form-group mt-2">
                                                                        <div
                                                                            class="form-label-group in-border">
                                                                            <input type="text"
                                                                                id="institute_name"
                                                                                class="form-control"
                                                                                placeholder="Enter Institution Name"
                                                                                name="institute_name"
                                                                                value="{{ $empEdu->institute_name }}"
                                                                                autocomplete="off">
                                                                            <label
                                                                                for="tt8">Institution
                                                                                Name</label>
                                                                        </div>

                                                                    </div>
                                                                </div>

                                                                <div
                                                                    class="col-md-6 col-sm-6 col-lg-4">
                                                                    <div class="form-group mt-2">
                                                                        <div
                                                                            class="form-label-group in-border">
                                                                            <input type="text"
                                                                                id="passing_year"
                                                                                class="form-control"
                                                                                placeholder="Enter Passing Year"
                                                                                value="{{ $empEdu->passing_year }}"
                                                                                name="passing_year"
                                                                                autocomplete="off">
                                                                            <label
                                                                                for="tt8">Passing
                                                                                Year</label>
                                                                        </div>

                                                                    </div>
                                                                </div>

                                                                <div
                                                                    class="col-md-6 col-sm-6 col-lg-4">
                                                                    <div class="form-group mt-2">
                                                                        <div
                                                                            class="form-label-group in-border">
                                                                            <input type="text"
                                                                                id="edu_result"
                                                                                class="form-control"
                                                                                placeholder="Enter Result"
                                                                                name="result"
                                                                                value="{{ $empEdu->result }}"
                                                                                autocomplete="off">
                                                                            <label
                                                                                for="tt8">Result</label>
                                                                        </div>

                                                                    </div>
                                                                </div>
                                                                <div
                                                                    class="col-md-6 col-sm-6 col-lg-4">
                                                                    <div class="form-group mt-2">
                                                                        <div
                                                                            class="form-label-group in-border">
                                                                            <input type="text"
                                                                                id="board"
                                                                                class="form-control"
                                                                                placeholder="Enter Board"
                                                                                name="board"
                                                                                value="{{ $empEdu->board }}"
                                                                                autocomplete="off">
                                                                            <label
                                                                                for="tt8">Board</label>
                                                                        </div>

                                                                    </div>
                                                                </div>

                                                                <div
                                                                    class="col-md-6 col-sm-6 col-lg-4">
                                                                    <div class="form-group mt-2">
                                                                        <div
                                                                            class="form-label-group in-border">
                                                                            <input type="file"
                                                                                id="file"
                                                                                class="form-control"
                                                                                placeholder="Enter Certificate Upload"
                                                                                name="file"
                                                                                autocomplete="off">
                                                                            <label
                                                                                for="tt8">Certificate
                                                                                Upload</label>
                                                                        </div>

                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <!-- END: Modal Body -->
                                                        <!-- BEGIN: Modal Footer -->
                                                        <div class="modal-footer text-end">
                                                            <button type="button"
                                                                data-bs-dismiss="modal"
                                                                class="btn-hover-sm color-11 hvr-grow me-5"><i
                                                                    data-feather="x"
                                                                    class="w-5 h-5"></i>
                                                                Cancel</button>
                                                            <button type="submit"
                                                                class="btn-hover-sm color-5 hvr-grow toastrDefaultSuccess"><i
                                                                    data-feather="save"
                                                                    class="w-5 h-5"></i>
                                                                Save</button>
                                                        </div>
                                                    </form>
                                                    <!-- END: Modal Footer -->
                                                </div>
                                            </div>
                                        </div>
                                        <!-- END: education Modal -->

                                        
                                        <a href="{{ route('admin.deleteEducation',$empEdu->id) }}" style="width: 50px;" type="button"
                                            class="btn btn-sm btn-danger">
                                            <i class="ri-delete-bin-6-line  hvr-buzz"></i>
                                        </a>
                                    </div>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
