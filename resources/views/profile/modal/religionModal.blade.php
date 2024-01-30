<form id="myform">
    <div id="religion_modal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <!-- BEGIN: Modal Header -->
                <div class="modal-header">
                    <i data-feather="plus-square" class="w-5 h-5 me-2"></i>
                    <h2 class="fw-medium fs-base me-auto">Edit Religion
                    </h2>
                </div>
                <!-- END: Modal Header -->
                <!-- BEGIN: Modal Body -->
                <div class="modal-body grid grid-cols-12 gap-4 gap-y-3">

                    <div class="row" id="spinShowHide" style="display: none">
                        <div class="container position-relative text-center">
                            <div class="row hvr-icon-spin">
                                <div class="logo">
                                    <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}" alt="profile Pic"
                                        height="35" width="35" id="nslogo" class="hvr-icon spinner" />
                                </div>
                                <div class="position-absolute top-0 start-0">
                                    <img src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="35"
                                        width="35">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="g-col-12 mt-10">
                        <label for="name_en">Date Of Birth</label>
                        <select class="custom-select w-100 form-control select2" form="form_general" id="religion"
                            name="religion">

                            <option value="" selected>Select Religion</option>
                            <option
                                @isset($emp)
                                                    {{ $emp->religion == 'African Traditional Diasporic' ? 'selected' : '' }}
                                                @endisset
                                value="African Traditional Diasporic">African Traditional Diasporic
                            </option>
                            <option
                                @isset($emp)
                                                {{ $emp->religion == 'Agnostic' ? 'selected' : '' }}
                                                @endisset
                                value="Agnostic">Agnostic</option>
                            <option
                                @isset($emp)
                                                {{ $emp->religion == 'Atheist' ? 'selected' : '' }}
                                                @endisset
                                value="Atheist">Atheist</option>
                            <option
                                @isset($emp)
                                                {{ $emp->religion == "Baha'i" ? 'selected' : '' }}
                                                @endisset
                                value="Baha'i">Baha'i</option>
                            <option
                                @isset($emp)
                                                {{ $emp->religion == 'Buddhism' ? 'selected' : '' }}
                                                @endisset
                                value="Buddhism">Buddhism</option>
                            <option
                                @isset($emp)
                                                {{ $emp->religion == 'Cao Dai' ? 'selected' : '' }}
                                                @endisset
                                value="Cao Dai">Cao Dai</option>
                            <option
                                @isset($emp)
                                                {{ $emp->religion == 'Chinese traditional religion' ? 'selected' : '' }}
                                                @endisset
                                value="Chinese traditional religion">Chinese traditional religion
                            </option>
                            <option
                                @isset($emp)
                                                {{ $emp->religion == 'Christianity' ? 'selected' : '' }}
                                                @endisset
                                value="Christianity">Christianity</option>
                            <option
                                @isset($emp)
                                                {{ $emp->religion == 'Hinduism' ? 'selected' : '' }}
                                                @endisset
                                value="Hinduism">Hinduism</option>
                            <option
                                @isset($emp)
                                                {{ $emp->religion == 'Islam' ? 'selected' : '' }}
                                                @endisset
                                value="Islam">Islam</option>
                            <option
                                @isset($emp)
                                                {{ $emp->religion == 'Jainism' ? 'selected' : '' }}
                                                @endisset
                                value="Jainism">Jainism</option>
                            <option
                                @isset($emp) {{ $emp->religion == 'Juche' ? 'selected' : '' }} @endisset
                                value="Juche">Juche</option>

                            <option
                                @isset($emp) {{ $emp->religion == 'Judaism' ? 'selected' : '' }} @endisset
                                value="Judaism">Judaism</option>
                            <option
                                @isset($emp) {{ $emp->religion == 'Neo-Paganism' ? 'selected' : '' }} @endisset
                                value="Neo-Paganism">Neo-Paganism</option>
                            <option
                                @isset($emp) {{ $emp->religion == 'Nonreligious' ? 'selected' : '' }} @endisset
                                value="Nonreligious">Nonreligious</option>

                            <option
                                @isset($emp) {{ $emp->religion == 'Rastafarianism' ? 'selected' : '' }} @endisset
                                value="Rastafarianism">Rastafarianism</option>
                            <option
                                @isset($emp) {{ $emp->religion == 'Secular' ? 'selected' : '' }} @endisset
                                value="Secular">Secular</option>
                            <option
                                @isset($emp) {{ $emp->religion == 'Shinto' ? 'selected' : '' }} @endisset
                                value="Shinto">Shinto</option>
                            <option
                                @isset($emp) {{ $emp->religion == 'Sikhism' ? 'selected' : '' }} @endisset
                                value="Sikhism">Sikhism</option>
                            <option
                                @isset($emp) {{ $emp->religion == 'Spiritism' ? 'selected' : '' }} @endisset
                                value="Spiritism">Spiritism</option>
                            <option
                                @isset($emp) {{ $emp->religion == 'Tenrikyo' ? 'selected' : '' }} @endisset
                                value="Tenrikyo">Tenrikyo</option>
                            <option
                                @isset($emp) {{ $emp->religion == 'Unitarian-Universalism' ? 'selected' : '' }} @endisset
                                value="Unitarian-Universalism">Unitarian-Universalism</option>
                            <option
                                @isset($emp) {{ $emp->religion == 'Zoroastrianism' ? 'selected' : '' }} @endisset
                                value="Zoroastrianism">Zoroastrianism</option>
                            <option
                                @isset($emp) {{ $emp->religion == 'Primal-indigenous' ? 'selected' : '' }} @endisset
                                value="Primal-indigenous">Primal-indigenous</option>
                            <option
                                @isset($emp) {{ $emp->religion == 'Other' ? 'selected' : '' }} @endisset
                                value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <!-- END: Modal Body -->
                <!-- BEGIN: Modal Footer -->
                <div class="modal-footer text-end mt-10">
                    <button type="button" data-bs-dismiss="modal" onclick="document.getElementById('myform').reset();"
                        class="btn-hover-sm color-11 hvr-grow me-5"><i data-feather="x" class="w-5 h-5"></i>
                        Cancel</button>
                    <button type="button" onclick="FromsCheck();" form="myform"
                        class="btn-hover-sm color-5 hvr-grow"><i data-feather="save" class="w-5 h-5"></i>
                        Save</button>
                </div>
                <!-- END: Modal Footer -->
            </div>
        </div>
    </div>
</form>
