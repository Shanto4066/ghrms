 <div class="tab-pane fade" id="v-pills-trainings" role="tabpanel" aria-labelledby="v-pills-trainings-tab">

    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto"></h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" data-bs-toggle="modal"
                data-bs-target="#new-training-modal" class="btn-hover-sm color-5 hvr-grow"><i
                    data-feather="plus" class="w-6 h-6"></i>
                New</button>
        </div>
    </div>

    <div class="container">
        <div class="table-responsive">

            <table class="cell-border hover stripe table-sm" id="EntryTable">
                <thead>
                    <tr>
                        <th class="text-center">#SL</th>
                        <th class="text-center">Training Name</th>
                        <th class="text-center">Start Date</th>
                        <th class="text-center">End Date</th>
                        <th class="text-center">Training Institute</th>
                        <th class="text-center">Result</th>
                        <th class="text-center">Location</th>
                        <th class="text-center">Duration</th>
                        <th class="text-center">Effectiveness</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($emp_trainings as $emp_training)
                        <tr>
                            <td class="text-center">{{ $loop->index + 1 }}</td>
                            <td class="text-center">{{ $emp_training->traning_name }}</td>
                            <td class="text-center">
                                {{ date_format(new DateTime($emp_training->start_date), 'd-M-Y') }}
                            </td>
                            <td class="text-center">
                                {{ date_format(new DateTime($emp_training->end_date), 'd-M-Y') }}
                            </td>
                            <td class="text-center">{{ $emp_training->institute_name }}</td>
                            <td class="text-center">{{ $emp_training->result }} </td>
                            <td class="text-center">{{ $emp_training->location }} </td>
                            <td class="text-center">{{ $emp_training->duration }} </td>
                            <td class="text-center">{{ $emp_training->effectiveness }} </td>
                            <td class="text-center">
                                <div class="btn-group" role="group" aria-label="Basic example">

                                    <button style="width: 50px;" type="button"
                                        class="btn btn-sm btn-info hvr-grow" data-bs-toggle="modal"
                                        data-bs-target="#previewAttachment{{ $emp_training->id }}">
                                        <i class="ri-profile-line" style="color: #fff;"></i>
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade"
                                        id="previewAttachment{{ $emp_training->id }}"
                                        data-bs-backdrop="static" data-bs-keyboard="false"
                                        tabindex="-1" aria-labelledby="staticBackdropLabel"
                                        aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"
                                                        id="staticBackdropLabel">Preview Attachment
                                                    </h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">

                                                        <div class="col-md-10 offset-1">

                                                            <img width="100%" width="100%"
                                                                src="{{ asset('public/'.$emp_training->certificates) }}"
                                                                alt="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <button style="width: 50px;" type="button"
                                        class="btn btn-sm btn-primary hvr-grow"
                                        data-bs-toggle="modal"
                                        data-bs-target="#edit_training{{ $emp_training->id }}">
                                        <i class="ri-edit-box-line"></i>
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade"
                                        id="edit_training{{ $emp_training->id }}"
                                        data-bs-backdrop="static" data-bs-keyboard="false"
                                        tabindex="-1" aria-labelledby="staticBackdropLabel"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"
                                                        id="staticBackdropLabel">Edit Training Details
                                                    </h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <form method="post"
                                                    action="{{ route('pim-training-store') }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="training_name"
                                                                            class="form-control"
                                                                            placeholder="Enter Training Name"
                                                                            name="traning_name"
                                                                            autocomplete="off"
                                                                            value="{{ $emp_training->traning_name }}">
                                                                        <label for="tt8">Training
                                                                            Name</label>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="start_date"
                                                                            class="form-control training_start_date"
                                                                            placeholder="Start Date"
                                                                            name="start_date"
                                                                            autocomplete="off"
                                                                            value="{{ $emp_training->start_date }}">

                                                                        <label for="start_date">Start
                                                                            Date</label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">

                                                                <div class="form-group">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="end_date"
                                                                            class="form-control training_end_date"
                                                                            placeholder="End Date"
                                                                            name="end_date"
                                                                            autocomplete="off"
                                                                            value="{{ $emp_training->end_date }}">

                                                                        <label for="end_date">End
                                                                            Date</label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group mt-2">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="tinstitute_name"
                                                                            class="form-control"
                                                                            placeholder="Enter Where Trained"
                                                                            name="institute_name"
                                                                            value="{{ $emp_training->institute_name }}"
                                                                            autocomplete="off">
                                                                        <label for="tt8">Where
                                                                            Trained</label>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <input type="hidden" name="emp_mid"
                                                                id="form_training_id"
                                                                @isset($emp) value="{{ $emp->id }}"  @endisset>
                                                            <input type="hidden" name="id"
                                                                id="form_training_id"
                                                                value="{{ $emp_training->id }}">

                                                            <input type="hidden" name="updateCheck"
                                                                id="form_training_id"
                                                                value="update">

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group mt-2">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="training_duration"
                                                                            class="form-control"
                                                                            placeholder="Enter Duration"
                                                                            value="{{ $emp_training->duration }}"
                                                                            name="duration"
                                                                            autocomplete="off">
                                                                        <label
                                                                            for="tt8">Duration</label>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group mt-2">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="training_result"
                                                                            class="form-control"
                                                                            placeholder="Enter Result"
                                                                            value="{{ $emp_training->result }}"
                                                                            name="result"
                                                                            autocomplete="off">
                                                                        <label
                                                                            for="tt8">Result</label>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group mt-2">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="effectiveness"
                                                                            class="form-control"
                                                                            placeholder="Enter Effectiveness"
                                                                            value="{{ $emp_training->effectiveness }}"
                                                                            name="effectiveness"
                                                                            autocomplete="off">
                                                                        <label
                                                                            for="tt8">Effectiveness</label>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group mt-2">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="location"
                                                                            value="{{ $emp_training->location }}"
                                                                            class="form-control"
                                                                            placeholder="Enter location"
                                                                            name="location"
                                                                            autocomplete="off">
                                                                        <label
                                                                            for="tt8">Location</label>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group mt-2">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="file"
                                                                            id="certificate"
                                                                            class="form-control"
                                                                            placeholder="Enter Certificate Upload"
                                                                            name="certificate"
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
                                                                class="w-5 h-5"></i> Cancel</button>
                                                        <button type="submit"
                                                            class="btn-hover-sm color-5 hvr-grow toastrDefaultSuccess"><i
                                                                data-feather="save"
                                                                class="w-5 h-5"></i> Save</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <a href="{{ route('admin.deleteTraining',$emp_training->id) }}" style="width: 50px;"
                                        class="btn btn-sm btn-danger hvr-grow">
                                        <i class="ri-delete-bin-6-line hvr-buzz"></i>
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