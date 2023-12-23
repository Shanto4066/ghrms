@extends('../layout/' . $layout)

@section('subhead')
    <title>Wizard - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="d-flex align-items-center mt-8">
        <h2 class="intro-y fs-lg fw-medium me-auto">Wizard Layout</h2>
    </div>
    <!-- BEGIN: Wizard Layout -->
    <div class="intro-y box py-10 py-sm-20 mt-5">
        <div class="d-flex justify-content-center">
            <button class="intro-y w-10 h-10 rounded-circle btn btn-primary mx-2">1</button>
            <button class="intro-y w-10 h-10 rounded-circle btn bg-gray-200 dark-bg-dark-1 text-gray-600 mx-2">2</button>
            <button class="intro-y w-10 h-10 rounded-circle btn bg-gray-200 dark-bg-dark-1 text-gray-600 mx-2">3</button>
        </div>
        <div class="px-5 mt-10">
            <div class="fw-medium text-center fs-lg">Setup Your Account</div>
            <div class="text-gray-600 text-center mt-2">To start off, please enter your username, email address and password.</div>
        </div>
        <div class="px-5 px-sm-20 mt-10 pt-10 border-top border-gray-200 dark-border-dark-5">
            <div class="fw-medium fs-base">Profile Settings</div>
            <div class="grid columns-12 gap-4 gap-y-5 mt-5">
                <div class="intro-y g-col-12 g-col-sm-6">
                    <label for="input-wizard-1" class="form-label">From</label>
                    <input id="input-wizard-1" type="text" class="form-control" placeholder="example@gmail.com">
                </div>
                <div class="intro-y g-col-12 g-col-sm-6">
                    <label for="input-wizard-2" class="form-label">To</label>
                    <input id="input-wizard-2" type="text" class="form-control" placeholder="example@gmail.com">
                </div>
                <div class="intro-y g-col-12 g-col-sm-6">
                    <label for="input-wizard-3" class="form-label">Subject</label>
                    <input id="input-wizard-3" type="text" class="form-control" placeholder="Important Meeting">
                </div>
                <div class="intro-y g-col-12 g-col-sm-6">
                    <label for="input-wizard-4" class="form-label">Has the Words</label>
                    <input id="input-wizard-4" type="text" class="form-control" placeholder="Job, Work, Documentation">
                </div>
                <div class="intro-y g-col-12 g-col-sm-6">
                    <label for="input-wizard-5" class="form-label">Doesn't Have</label>
                    <input id="input-wizard-5" type="text" class="form-control" placeholder="Job, Work, Documentation">
                </div>
                <div class="intro-y g-col-12 g-col-sm-6">
                    <label for="input-wizard-6" class="form-label">Size</label>
                    <select id="input-wizard-6" class="form-select">
                        <option>10</option>
                        <option>25</option>
                        <option>35</option>
                        <option>50</option>
                    </select>
                </div>
                <div class="intro-y g-col-12 d-flex align-items-center justify-content-center justify-content-sm-end mt-5">
                    <button class="btn btn-secondary w-24">Previous</button>
                    <button class="btn btn-primary w-24 ms-2">Next</button>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Wizard Layout -->
@endsection
