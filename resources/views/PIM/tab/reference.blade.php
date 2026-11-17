<div class="tab-pane fade" id="v-pills-referee" role="tabpanel"
                        aria-labelledby="v-pills-referee-tab">

    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto"></h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" data-bs-toggle="modal"
                data-bs-target="#new-reference-modal" class="btn-hover-sm color-5 hvr-grow"><i
                    data-feather="plus" class="w-6 h-6"></i>
                New</button>
        </div>
    </div>

    <div class="table-responsive">

        <table class="cell-border hover stripe table-sm" id="EntryTable">
            <thead>
                <tr>
                    <th class="text-center">#SL</th>
                    <th class="text-center">Referee Name</th>
                    <th class="text-center">Designation</th>
                    <th class="text-center">Organization Name</th>
                    <th class="text-center">Relation</th>
                    <th class="text-center">Phone</th>
                    <th class="text-center">Mobile</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Address</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($emp_references as $referee)
                    <tr>
                        <td class="text-center">{{ $loop->index + 1 }}</td>
                        <td class="text-center">{{ ucfirst($referee->reference_name) }}</td>
                        <td class="text-center">{{ $referee->designation }}</td>
                        <td class="text-center">{{ $referee->organization_name }}</td>
                        <td class="text-center">{{ $referee->relation }}</td>
                        <td class="text-center">{{ $referee->phone }}</td>
                        <td class="text-center">{{ $referee->mobile }}</td>
                        <td class="text-center">{{ $referee->email }}</td>
                        <td class="text-center">{{ $referee->address }}</td>

                        <td class="text-center">
                            <div class="btn-group" role="group" aria-label="Basic example">


                                <button style="width: 50px;" type="button"
                                    class="btn btn-sm btn-primary hvr-grow" data-bs-toggle="modal"
                                    data-bs-target="#edit_refer{{ $referee->id }}">
                                    <i class="ri-edit-box-line"></i>
                                </button>

                                <!-- Modal -->
                                <div class="modal fade" id="edit_refer{{ $referee->id }}"
                                    data-bs-backdrop="static" data-bs-keyboard="false"
                                    tabindex="-1" aria-labelledby="staticBackdropLabel"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="staticBackdropLabel">
                                                    Edit Employment Details
                                                </h5>
                                                <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>



                                            <form action="{{ route('pim-reference-store') }}"
                                                id="" method="post">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <input type="hidden" name="emp_mid"
                                                            id="form_reference_id"
                                                            @isset($emp) value="{{ $emp->id }}"  @endisset>

                                                        <input type="hidden" name="id"
                                                            id=""
                                                            value="{{ $referee->id }}">

                                                        <input type="hidden" name="updateCheck"
                                                            id="" value="update">

                                                        <div class="col-md-6 col-sm-6 col-lg-4">
                                                            <div class="form-group">
                                                                <div
                                                                    class="form-label-group in-border">
                                                                    <input type="text"
                                                                        id="reference_name"
                                                                        class="form-control"
                                                                        placeholder="Enter Referee Name"
                                                                        value="{{ $referee->reference_name }}"
                                                                        name="reference_name"
                                                                        autocomplete="off">
                                                                    <label
                                                                        for="reference_name">Referee
                                                                        Name</label>
                                                                </div>

                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-sm-6 col-lg-4">
                                                            <div class="form-group">
                                                                <div
                                                                    class="form-label-group in-border">
                                                                    <input type="text"
                                                                        id="designation_of_referee"
                                                                        class="form-control"
                                                                        placeholder="Enter Designation"
                                                                        name="designation"
                                                                        value="{{ $referee->designation }}"
                                                                        autocomplete="off">
                                                                    <label
                                                                        for="designation_of_referee">Designation</label>
                                                                </div>

                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-sm-6 col-lg-4">
                                                            <div class="form-group">
                                                                <div
                                                                    class="form-label-group in-border">
                                                                    <input type="text"
                                                                        id="organization_name"
                                                                        class="form-control"
                                                                        placeholder="Enter Organization"
                                                                        value="{{ $referee->organization_name }}"
                                                                        name="organization_name"
                                                                        autocomplete="off">
                                                                    <label
                                                                        for="organization_name">Organization</label>
                                                                </div>

                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-sm-6 col-lg-4">
                                                            <div class="form-group mt-2">
                                                                <div
                                                                    class="form-label-group in-border">
                                                                    <input type="text"
                                                                        id="relation"
                                                                        class="form-control"
                                                                        placeholder="Enter Relation"
                                                                        name="relation"
                                                                        value="{{ $referee->relation }}"
                                                                        autocomplete="off">
                                                                    <label
                                                                        for="relation">Relation</label>
                                                                </div>

                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-sm-6 col-lg-4">
                                                            <div class="form-group mt-2">
                                                                <div
                                                                    class="form-label-group in-border">
                                                                    <input type="text"
                                                                        id="phone"
                                                                        class="form-control"
                                                                        value="{{ $referee->phone }}"
                                                                        placeholder="Enter Phone"
                                                                        name="phone"
                                                                        autocomplete="off">
                                                                    <label
                                                                        for="tt8">Phone</label>
                                                                </div>

                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-sm-6 col-lg-4">
                                                            <div class="form-group mt-2">
                                                                <div
                                                                    class="form-label-group in-border">
                                                                    <input type="text"
                                                                        id="mobile_of_referee"
                                                                        class="form-control"
                                                                        placeholder="Enter Mobile"
                                                                        name="mobile"
                                                                        value="{{ $referee->mobile }}"
                                                                        autocomplete="off">
                                                                    <label
                                                                        for="tt8">Mobile</label>
                                                                </div>

                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-sm-6 col-lg-4">
                                                            <div class="form-group mt-2">
                                                                <div
                                                                    class="form-label-group in-border">
                                                                    <input type="text"
                                                                        id="email_of_referee"
                                                                        class="form-control"
                                                                        placeholder="Enter Email"
                                                                        name="email"
                                                                        value="{{ $referee->email }}"
                                                                        autocomplete="off">
                                                                    <label
                                                                        for="email">Email</label>
                                                                </div>

                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 col-sm-6 col-lg-8">
                                                            <div class="form-group mt-2">
                                                                <div
                                                                    class="form-label-group in-border">
                                                                    <textarea id="address_of_referee" class="form-control" placeholder="Enter Address" name="address"
                                                                        autocomplete="off" cols="3" rows="2">{{ $referee->address }}</textarea>
                                                                    <label
                                                                        for="tt8">Address</label>
                                                                </div>

                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="modal-footer text-end">
                                                    <button type="button" data-bs-dismiss="modal"
                                                        class="btn-hover-sm color-11 hvr-grow me-5"><i
                                                            data-feather="x" class="w-5 h-5"></i>
                                                        Cancel</button>
                                                    <button type="submit"
                                                        class="btn-hover-sm color-5 hvr-grow toastrDefaultSuccess"><i
                                                            data-feather="save" class="w-5 h-5"></i>
                                                        Save</button>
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