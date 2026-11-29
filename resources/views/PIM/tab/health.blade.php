<div class="tab-pane fade" id="v-pills-health" role="tabpanel"
                        aria-labelledby="v-pills-health-tab">

    <form action="" id="form_health">
        <div id="section-health-en">
            <fieldset class="field-set-health-section">
                <legend>Health</legend>
                <div class="container">
                    <div class="overflow-x-auto">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <td>
                                        <b>
                                            Have you been absent from work for illness for more than <br>
                                            three
                                            days in the last year?
                                        </b>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                            <div class="form-check me-2">
                                                <input id="radio-switch-4" class="form-check-input"
                                                    type="radio" name="long_sickleave"
                                                    form="form_health" value="Yes"
                                                    @isset($emp_health)
                                                        {{ $emp_health->long_sickleave == 'Yes' ? 'checked' : '' }}
                                                    @endisset>
                                                <label class="form-check-label"
                                                    for="radio-switch-4">Yes</label>
                                            </div>
                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                <input id="radio-switch-5" class="form-check-input"
                                                    type="radio" name="long_sickleave"
                                                    form="form_health" value="No"
                                                    @isset($emp_health)
                                                    {{ $emp_health->long_sickleave == 'No' ? 'checked' : '' }}
                                                @endisset>
                                                <label class="form-check-label"
                                                    for="radio-switch-5">No</label>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>
                                            Height:
                                        </b>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-label-group in-border">
                                                        <input type="text" id="feet"
                                                            class="form-control" form="form_health"
                                                            placeholder="Enter Ft" name="feet"
                                                            @isset($emp_health)
                                                                value="{{ $emp_health->feet }}"
                                                            @endisset
                                                            autocomplete="off">
                                                        <label for="tt8">Feet</label>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-label-group in-border">
                                                        <input type="text" id="inchi"
                                                            form="form_health" class="form-control"
                                                            placeholder="Enter Inch" name="inchi"
                                                            @isset($emp_health)
                                                                value="{{ $emp_health->inchi }}"
                                                            @endisset
                                                            autocomplete="off">
                                                        <label for="tt8">Inch</label>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <div class="form-label-group in-border">
                                                        <input type="text" id="cm"
                                                            form="form_health" class="form-control"
                                                            placeholder="Enter Cm" name="cm"
                                                            readonly
                                                            @isset($emp_health)
                                                                value="{{ $emp_health->cm }}"
                                                            @endisset
                                                            autocomplete="off">
                                                        <label for="tt8">Cm</label>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Any physical disability?</b>
                                    </td>
                                    <input type="hidden" name="emp_mid" id="form_education_id"
                                        form="form_education"
                                        @isset($emp) value="{{ $emp->id }}"  @endisset>
                                    <td>
                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                            <div class="form-check me-2">
                                                <input id="radio-switch-4" class="form-check-input"
                                                    type="radio" form="form_health"
                                                    name="physical_disability" value="Yes"
                                                    @isset($emp_health)
                                                    {{ $emp_health->physical_disability == 'Yes' ? 'checked' : '' }}
                                                @endisset>
                                                <label class="form-check-label"
                                                    for="radio-switch-4">Yes</label>
                                            </div>
                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                <input id="radio-switch-5" class="form-check-input"
                                                    type="radio" form="form_health"
                                                    name="physical_disability" value="No"
                                                    @isset($emp_health)
                                                    {{ $emp_health->physical_disability == 'No' ? 'checked' : '' }}
                                                @endisset>
                                                <label class="form-check-label"
                                                    for="radio-switch-5">No</label>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Visible Distinguish Mark?</b>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                            <input type="text" class="form-control"
                                                name="distinguish_mark" form="form_health"
                                                id="distinguish_mark"
                                                @isset($emp_health)
                                                value="{{ $emp_health->distinguish_mark }}"
                                            @endisset>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>Date of last illness</b>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control"
                                            name="last_illness_date" form="form_health"
                                            @isset($emp_health)
                                                value="{{ $emp_health->last_illness_date }}"
                                            @endisset
                                            id="last_illness_date">

                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <b>
                                            What major illness you have had?
                                        </b>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control"
                                            placeholder="What major illness you have had"
                                            name="major_illness_name"
                                            @isset($emp_health)
                                            value="{{ $emp_health->major_illness_name }}"
                                        @endisset
                                            form="form_health" id="major_illness_name">

                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>
                                            Nature of illness
                                        </b>
                                    </td>
                                    <td>
                                        <input type="text" form="form_health"
                                            @isset($emp_health)
                                            value="{{ $emp_health->nature_of_illness }}"
                                        @endisset
                                            placeholder="Nature of illness" class="form-control"
                                            name="nature_of_illness">

                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </fieldset>

            <fieldset class="field-set-interest-section mt-3">
                <legend>Interest</legend>
                <div class="container">
                    <div class="overflow-x-auto">
                        <table class="table table-bordered">

                            <tbody>
                                <tr>
                                    <td>
                                        <b>
                                            What subjects of interest do you find time for in your <br>
                                            leisure
                                            ?
                                        </b>
                                    </td>
                                    <td>
                                        <input type="text" name="subjects_of_interest"
                                            class="form-control" id="subjects_of_interest"
                                            form="form_health"
                                            @isset($emp_health)
                                                value="{{ $emp_health->subjects_of_interest }}"
                                            @endisset
                                            placeholder="What subjects of interest do you find time for in your leisure">
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>
                                            Do you play any games?
                                        </b>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                            <div class="form-check me-2">
                                                <input id="radio-switch-4" class="form-check-input"
                                                    type="radio" form="form_health"
                                                    name="play_games" value="Yes"
                                                    @isset($emp_health)
                                                    {{ $emp_health->play_games == 'Yes' ? 'checked' : '' }}
                                                @endisset>
                                                <label class="form-check-label"
                                                    for="radio-switch-4">Yes</label>
                                            </div>
                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                <input id="radio-switch-5" class="form-check-input"
                                                    type="radio" form="form_health"
                                                    name="play_games" value="No"
                                                    @isset($emp_health)
                                                    {{ $emp_health->play_games == 'No' ? 'checked' : '' }}
                                                @endisset>
                                                <label class="form-check-label"
                                                    for="radio-switch-5">No</label>
                                            </div>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <b>
                                            Do you belong to any club?
                                        </b>
                                    </td>
                                    <td>
                                        <input type="text" name="belong_to_club"
                                            class="form-control" id="belong_to_club"
                                            @isset($emp_health)
                                                value="{{ $emp_health->belong_to_club }}"
                                            @endisset
                                            form="form_health" placeholder="Do you belong to any club">
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <b>
                                            Are you taking any course of study in your spare time?
                                        </b>
                                    </td>
                                    <td>
                                        <input type="text" name="course_of_study"
                                            class="form-control" id="course_of_study"
                                            form="form_health"
                                            @isset($emp_health)
                                                value="{{ $emp_health->course_of_study }}"
                                            @endisset
                                            placeholder="Are you taking any course of study in your spare time">
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <b>
                                            Were you in any games teams at school or college?
                                        </b>
                                    </td>
                                    <td>
                                        <input type="text" name="college_games"
                                            class="form-control" id="college_games" form="form_health"
                                            @isset($emp_health)
                                                value="{{ $emp_health->college_games }}"
                                            @endisset
                                            placeholder="Were you in any games teams at school or college">
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <b>
                                            Do you own your own home?
                                        </b>
                                    </td>
                                    <td>
                                        <input type="text" name="own_home" class="form-control"
                                            id="own_home" form="form_health"
                                            @isset($emp_health)
                                                value="{{ $emp_health->own_home }}"
                                            @endisset
                                            placeholder="Were you in any games teams at school or college">
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <b>
                                            Did you hold any poisition of reponsibily at school or colleage?
                                        </b>
                                    </td>
                                    <td>
                                        <input type="text" name="colleage_reponsibily"
                                            class="form-control" id="colleage_reponsibily"
                                            form="form_health"
                                            @isset($emp_health)
                                                value="{{ $emp_health->colleage_reponsibily }}"
                                            @endisset
                                            placeholder="Did you hold any poisition of reponsibily at school or colleage">
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <b>
                                            Do you have own a car?
                                        </b>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-coloumn flex-sm-row mt-2">

                                            <div class="form-check me-2">
                                                <input id="radio-switch-4" class="form-check-input"
                                                    type="radio" form="form_health" name="own_car"
                                                    value="Yes"
                                                    @isset($emp_health)
                                                    {{ $emp_health->own_car == 'Yes' ? 'checked' : '' }}
                                                @endisset>
                                                <label class="form-check-label"
                                                    for="radio-switch-4">Yes</label>
                                            </div>
                                            <div class="form-check me-2 mt-2 mt-sm-0">
                                                <input id="radio-switch-5" class="form-check-input"
                                                    type="radio" form="form_health" name="own_car"
                                                    @isset($emp_health)
                                                    {{ $emp_health->own_car == 'No' ? 'checked' : '' }}
                                                @endisset
                                                    value="No">
                                                <label class="form-check-label"
                                                    for="radio-switch-5">No</label>
                                            </div>

                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <b>
                                            Licence Number
                                        </b>
                                    </td>
                                    <td>
                                        <input type="text" name="licence_number"
                                            class="form-control" id="licence_number"
                                            @isset($emp_health)
                                                value="{{ $emp_health->licence_number }}"
                                            @endisset
                                            form="form_health" placeholder="Licence Number">
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </fieldset>
        </div>

        <div id="section-health-bn" style="display: none;">
            <fieldset class="field-set-health-section">
                <legend>স্বাস্থ্য তথ্য</legend>
                <div class="container">
                    <div class="row p-3">
                        <!-- উচ্চতা (Height) -->
                        <div class="col-md-12 col-sm-12 col-lg-12">
                            <div class="form-group mt-3">
                                <label class="fw-medium mb-1">উচ্চতা</label>
                                <div class="row">
                                    <div class="col-4">
                                        <div class="form-label-group in-border">
                                            <input type="text" form="form_health" id="feet_bn"
                                                class="form-control" placeholder="ফুট"
                                                name="feet_bn" autocomplete="off"
                                                value="{{ $emp_health->feet_bn ?? '' }}">
                                            <label for="feet_bn">ফুট</label>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="form-label-group in-border">
                                            <input type="text" form="form_health" id="inchi_bn"
                                                class="form-control" placeholder="ইঞ্চি"
                                                name="inchi_bn" autocomplete="off"
                                                value="{{ $emp_health->inchi_bn ?? '' }}">
                                            <label for="inchi_bn">ইঞ্চি</label>
                                        </div>
                                    </div>
                                     <!-- সেমি -->
                                    <div class="col-4">
                                        <div class="form-label-group in-border">
                                            <input type="text" form="form_health" id="cm_bn"
                                                class="form-control" placeholder="সেমি"
                                                readonly
                                                name="cm_bn" autocomplete="off"
                                                value="{{ $emp_health->cm_bn ?? '' }}">
                                            <label for="cm_bn">সেমি</label>
                                        </div>
                                    </div>
                                </div>
                                <!-- <small class="text-muted ps-1">English: <span id="ref-health-height" class="fw-bold">not entered yet</span></small> -->
                            </div>
                        </div>
                        <!-- দৃশ্যমান শনাক্তকরণ চিহ্ন (Visible Distinguish Mark) -->
                        <div class="col-md-6 col-sm-6 col-lg-6">
                            <div class="form-group mt-3">
                                <div class="form-label-group in-border">
                                    <input type="text" form="form_health" id="distinguish_mark_bn"
                                        class="form-control" placeholder="সনাক্তকরণ চিহ্ন লিখুন"
                                        name="distinguish_mark_bn" autocomplete="off"
                                        value="{{ $emp_health->distinguish_mark_bn ?? '' }}">
                                    <label for="distinguish_mark_bn">সনাক্তকরণ চিহ্ন</label>
                                </div>
                                <!-- <small class="text-muted ps-1">English: <span id="ref-health-distinguish-mark" class="fw-bold">not entered yet</span></small> -->
                            </div>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>

        
        <input type="hidden" name="emp_mid" id="form_health_id" form="form_health"
            value="{{ $emp->id ?? '' }}">

        <div class="text-end mt-3">
            <button type="button" onclick="healthFormCheck()" id="health_forms"
                class="btn-hover-sm color-5 hvr-grow m-3"><i class="w-5 h-5"></i>
                Save</button>
        </div>
    </form>
</div>