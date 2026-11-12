<div class="tab-pane fade" id="v-pills-languages" role="tabpanel"
                        aria-labelledby="v-pills-languages-tab">
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto"></h2>
        <div class="w-sm-auto d-flex mb-3">
            <button href="javascript:;" data-bs-toggle="modal"
                data-bs-target="#new-language-modal" class="btn-hover-sm color-5 hvr-grow"><i
                    data-feather="plus" class="w-6 h-6"></i>
                New</button>
        </div>
    </div>
    <div class="table-responsive">

        <table class="cell-border hover stripe table-sm" width="100%" id="EntryTable">
            <thead>
                <tr>
                    <th class="text-center">#SL</th>
                    <th class="text-center">Language</th>
                    <th class="text-center">Proficiency</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($emp_languages as $language)
                    <tr>
                        <td class="text-center">{{ $loop->index + 1 }}</td>
                        <td class="text-center">{{ $language->language_name }}</td>
                        <td class="text-center">{{ $language->proficiency }}</td>

                        <td class="text-center">
                            <div class="btn-group" role="group" aria-label="Basic example">

                                {{-- <a href="" class="btn btn-sm btn-primary hvr-grow "
                                    style="width: 50px;"><i class="ri-edit-box-line"></i>
                                </a> --}}

                                <button style="width: 50px;" type="button"
                                    class="btn btn-sm btn-primary hvr-grow" data-bs-toggle="modal"
                                    data-bs-target="#edit-language-modal{{ $language->id }}">
                                    <i class="ri-edit-box-line"></i>
                                </button>

                                <!-- BEGIN: language Modal -->
                                <div id="edit-language-modal{{ $language->id }}"
                                    class="modal fade w3-animate-zoom" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <!-- BEGIN: Modal Header -->
                                            <div class="modal-header">
                                                <h2 class="fw-medium fs-base me-auto">Add New Language
                                                </h2>
                                            </div>
                                            <!-- END: Modal Header -->
                                            <form id=""
                                                action="{{ route('pim-language-store') }}"
                                                method="post">
                                                <!-- BEGIN: Modal Body -->
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6 col-sm-6 col-lg-4">
                                                            <div class="form-group">
                                                                <div
                                                                    class="form-label-group in-border">
                                                                    <input type="text"
                                                                        id="language_name"
                                                                        class="form-control"
                                                                        placeholder="Enter Language"
                                                                        value="{{ $language->language_name }}"
                                                                        name="language_name"
                                                                        autocomplete="off">
                                                                    <label
                                                                        for="tt8">Language</label>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        @csrf
                                                        <input type="hidden" name="emp_mid"
                                                            id="form_language_id"
                                                            @isset($emp) value="{{ $emp->id }}"  @endisset>
                                                        <input type="hidden" name="id"
                                                            id=""
                                                            value="{{ $language->id }}">
                                                        <input type="hidden" name="updateCheck"
                                                            id="" value="update">

                                                        <div class="col-md-6 col-sm-6 col-lg-4">
                                                            <div class="form-group">
                                                                <div
                                                                    class="form-label-group in-border">
                                                                    <select
                                                                        class="custom-select w-100 form-control"
                                                                        id="language_proficiency"
                                                                        name="proficiency">
                                                                        <option value="">
                                                                            Choose...</option>
                                                                        <option value="Beginner"
                                                                            {{ $language->proficiency == 'Beginner' ? 'selected' : '' }}>
                                                                            Beginner</option>
                                                                        <option
                                                                            value="Lower intermediate"
                                                                            {{ $language->proficiency == 'Lower intermediate' ? 'selected' : '' }}>
                                                                            Lower Intermediate</option>
                                                                        <option value="Intermediate"
                                                                            {{ $language->proficiency == 'Intermediate' ? 'selected' : '' }}>
                                                                            Intermediate</option>
                                                                        <option
                                                                            value="Upper Intermediate"
                                                                            {{ $language->proficiency == 'Upper Intermediate' ? 'selected' : '' }}>
                                                                            Upper Intermediate</option>
                                                                        <option value="Advanced"
                                                                            {{ $language->proficiency == 'Advanced' ? 'selected' : '' }}>
                                                                            Advanced</option>
                                                                        <option value="Native speaker"
                                                                            {{ $language->proficiency == 'Native speaker' ? 'selected' : '' }}>
                                                                            Native speaker</option>

                                                                    </select>
                                                                    <label
                                                                        for="tt8">Proficiency</label>
                                                                </div>

                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <!-- END: Modal Body -->
                                                <!-- BEGIN: Modal Footer -->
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
                                            <!-- END: Modal Footer -->

                                        </div>
                                    </div>
                                </div>
                                <!-- END: language Modal -->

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