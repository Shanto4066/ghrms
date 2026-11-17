<div class="tab-pane fade" id="v-pills-employment" role="tabpanel"
                        aria-labelledby="v-pills-employment-tab">

    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto"></h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" data-bs-toggle="modal"
                data-bs-target="#new-employment-modal" class="btn-hover-sm color-5 hvr-grow"><i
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
                        <th class="text-center">Employer Name</th>
                        <th class="text-center">Joined Date</th>
                        <th class="text-center">Left Date</th>
                        <th class="text-center">Duration</th>
                        <th class="text-center">Designation</th>
                        <th class="text-center">Salary</th>
                        <th class="text-center">Cause Of Leave</th>
                        <th class="text-center">Address</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($emp_employments as $employment)
                        <tr>
                            <td class="text-center">{{ $loop->index + 1 }}</td>
                            <td class="text-center">{{ ucfirst($employment->employer_name) }}</td>
                            <td class="text-center">
                                {{ date_format(new DateTime($employment->join_date), 'd-M-Y') }}</td>
                            <td class="text-center">
                                {{ date_format(new DateTime($employment->left_date), 'd-M-Y') }} </td>
                            <td class="text-center">{{ $employment->duration }}</td>

                            <td class="text-center">{{ ucfirst($employment->designation) }}</td>
                            <td class="text-center">{{ $employment->salary }}</td>
                            <td class="text-center">{{ $employment->cause_of_leave }}</td>
                            <td class="text-center">{{ $employment->company_address }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group" aria-label="Basic example">

                                    <button style="width: 50px;" type="button"
                                        class="btn btn-sm btn-info hvr-grow" data-bs-toggle="modal"
                                        data-bs-target="#previewAttachment_emp{{ $employment->id }}">
                                        <i class="ri-profile-line" style="color: #fff;"></i>
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade"
                                        id="previewAttachment_emp{{ $employment->id }}"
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
                                                                src="{{ asset($employment->attachments) }}"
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
                                        data-bs-target="#edit_employment{{ $employment->id }}">
                                        <i class="ri-edit-box-line"></i>
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade"
                                        id="edit_employment{{ $employment->id }}"
                                        data-bs-backdrop="static" data-bs-keyboard="false"
                                        tabindex="-1" aria-labelledby="staticBackdropLabel"
                                        aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"
                                                        id="staticBackdropLabel">Edit Employment
                                                        Details
                                                    </h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('pim-employment-store') }}"
                                                    method="post" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="row">

                                                            <input type="hidden" name="emp_mid"
                                                                id="form_emploment_id"
                                                                @isset($emp) value="{{ $emp->id }}"  @endisset>

                                                            <input type="hidden" name="id"
                                                                id=""
                                                                value="{{ $employment->id }}">

                                                            <input type="hidden" name="updateCheck"
                                                                id="" value="update">

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="employer_name"
                                                                            class="form-control"
                                                                            placeholder="Enter Employer Name"
                                                                            name="employer_name"
                                                                            value="{{ $employment->employer_name }}"
                                                                            autocomplete="off">
                                                                        <label for="tt8">Employer
                                                                            Name</label>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="join_date"
                                                                            class="join_date form-control"
                                                                            placeholder="Joined Date"
                                                                            name="join_date"
                                                                            autocomplete="off"
                                                                            value="{{ $employment->join_date }}">

                                                                        <label
                                                                            for="joined_date">Joined
                                                                            Date</label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">

                                                                <div class="form-group">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="left_date"
                                                                            class="left_date form-control"
                                                                            placeholder="Left Date"
                                                                            name="left_date"
                                                                            value="{{ $employment->left_date }}"
                                                                            autocomplete="off">

                                                                        <label for="left_date">Left
                                                                            Date</label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group mt-2">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="employment_designation"
                                                                            class="form-control"
                                                                            placeholder="Enter Designation"
                                                                            name="designation"
                                                                            value="{{ $employment->designation }}"
                                                                            autocomplete="off">
                                                                        <label
                                                                            for="designation">Designation</label>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group mt-2">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="employment_salary"
                                                                            class="form-control"
                                                                            placeholder="Enter salary"
                                                                            value="{{ $employment->salary }}"
                                                                            name="salary"
                                                                            autocomplete="off">
                                                                        <label
                                                                            for="tt8">Salary</label>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group mt-2">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="text"
                                                                            id="cause_of_leave"
                                                                            placeholder="Enter Cause Of Leave"
                                                                            class="form-control"
                                                                            name="cause_of_leave"
                                                                            value="{{ $employment->cause_of_leave }}"
                                                                            autocomplete="off">
                                                                        <label for="tt8">Cause Of
                                                                            Leave</label>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-8">
                                                                <div class="form-group mt-2">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <textarea id="company_address" class="form-control" placeholder="Enter Address" name="company_address"
                                                                            autocomplete="off" cols="3" rows="2">{{ $employment->company_address }}</textarea>
                                                                        <label
                                                                            for="company_address">Address</label>
                                                                    </div>

                                                                </div>
                                                            </div>

                                                            <div class="col-md-6 col-sm-6 col-lg-4">
                                                                <div class="form-group mt-2">
                                                                    <div
                                                                        class="form-label-group in-border">
                                                                        <input type="file"
                                                                            id="attachment"
                                                                            class="form-control"
                                                                            name="attachment"
                                                                            autocomplete="off">
                                                                        <label
                                                                            for="tt8">Attachment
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

                                    {{-- <a href="" class="btn btn-sm btn-danger hvr-grow "
                                        style="width: 50px; pointer-events:{{ Auth::user()->user_type == 'Operator' ? 'none' : 'painted' }} "><i
                                            class="ri-delete-bin-6-line hvr-buzz"></i>
                                    </a> --}}
                                </div>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>