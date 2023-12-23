@extends('../layout/' . $layout)

@section('subhead')
    <title>Validation - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Form Validation</h2>
    </div>
    <div class="row gap-y-6 mt-5">
        <div class="intro-y col-12 col-lg-6">
            <!-- BEGIN: Form Validation -->
            <div class="intro-y box">
                <div class="d-flex flex-column flex-sm-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Implementation</h2>
                    <div class="form-check form-switch w-full w-sm-auto ms-sm-auto mt-3 mt-sm-0 ps-0">
                        <label class="form-check-label ms-0 ms-sm-2" for="show-example-1">Show example code</label>
                        <input id="show-example-1" data-target="#form-validation" class="show-code form-check-input me-0 ms-3" type="checkbox">
                    </div>
                </div>
                <div id="form-validation" class="p-5">
                    <div class="preview">
                        <!-- BEGIN: Validation Form -->
                        <form class="validate-form">
                            <div class="input-form">
                                <label for="validation-form-1" class="form-label w-full d-flex flex-column flex-sm-row">
                                    Name <span class="ms-sm-auto mt-1 mt-sm-0 fs-xs text-gray-600">Required, at least 2 characters</span>
                                </label>
                                <input id="validation-form-1" type="text" name="name" class="form-control" placeholder="John Legend" minlength="2" required>
                            </div>
                            <div class="input-form mt-3">
                                <label for="validation-form-2" class="form-label w-full d-flex flex-column flex-sm-row">
                                    Email <span class="ms-sm-auto mt-1 mt-sm-0 fs-xs text-gray-600">Required, email address format</span>
                                </label>
                                <input id="validation-form-2" type="email" name="email" class="form-control" placeholder="example@gmail.com" required>
                            </div>
                            <div class="input-form mt-3">
                                <label for="validation-form-3" class="form-label w-full d-flex flex-column flex-sm-row">
                                    Password <span class="ms-sm-auto mt-1 mt-sm-0 fs-xs text-gray-600">Required, at least 6 characters</span>
                                </label>
                                <input id="validation-form-3" type="password" name="password" class="form-control" placeholder="secret" minlength="6" required>
                            </div>
                            <div class="input-form mt-3">
                                <label for="validation-form-4" class="form-label w-full d-flex flex-column flex-sm-row">
                                    Age <span class="ms-sm-auto mt-1 mt-sm-0 fs-xs text-gray-600">Required, integer only & maximum 3 characters</span>
                                </label>
                                <input id="validation-form-4" type="number" name="age" class="form-control" placeholder="21" required>
                            </div>
                            <div class="input-form mt-3">
                                <label for="validation-form-5" class="form-label w-full d-flex flex-column flex-sm-row">
                                    Profile URL <span class="ms-sm-auto mt-1 mt-sm-0 fs-xs text-gray-600">Optional, URL format</span>
                                </label>
                                <input id="validation-form-5" type="url" name="url" class="form-control" placeholder="https://google.com">
                            </div>
                            <div class="input-form mt-3">
                                <label for="validation-form-6" class="form-label w-full d-flex flex-column flex-sm-row">
                                    Comment <span class="ms-sm-auto mt-1 mt-sm-0 fs-xs text-gray-600">Required, at least 10 characters</span>
                                </label>
                                <textarea id="validation-form-6" class="form-control" name="comment" placeholder="Type your comments" minlength="10" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary mt-5">Register</button>
                        </form>
                        <!-- END: Validation Form -->
                        <!-- BEGIN: Success Notification Content -->
                        <div
                            id="success-notification-content"
                            class="toastify-content d-none d-flex"
                        >
                            <i class="text-theme-6" data-feather="check-circle"></i>
                            <div class="ms-4 me-4">
                            <div class="fw-medium">Registration success!</div>
                            <div class="text-gray-600 mt-1">
                                Please check your e-mail for further info!
                            </div>
                            </div>
                        </div>
                        <!-- END: Success Notification Content -->
                        <!-- BEGIN: Failed Notification Content -->
                        <div
                            id="failed-notification-content"
                            class="toastify-content d-none d-flex"
                        >
                            <i class="text-theme-9" data-feather="x-circle"></i>
                            <div class="ms-4 me-4">
                            <div class="fw-medium">Registration failed!</div>
                            <div class="text-gray-600 mt-1">
                                Please check the fileld form.
                            </div>
                            </div>
                        </div>
                        <!-- END: Failed Notification Content -->
                    </div>
                    <div class="source-code d-none">
                        <button data-target="#copy-form-validation" class="copy-code btn py-1 px-2 btn-outline-secondary">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Copy example code
                        </button>
                        <div class="overflow-y-auto mt-3 rounded-2">
                            <pre id="copy-form-validation" class="source-preview">
                                <code class="fs-xs p-0 rounded-2 html ps-5 pt-8 pb-4 mb-n10 mt-n10">
                                    {{ \Hp::formatCode('
                                        <!-- BEGIN: Validation Form -->
                                        <form class="validate-form">
                                            <div class="input-form">
                                                <label for="validation-form-1" class="form-label w-full d-flex flex-column flex-sm-row">
                                                    Name <span class="ms-sm-auto mt-1 mt-sm-0 fs-xs text-gray-600">Required, at least 2 characters</span>
                                                </label>
                                                <input id="validation-form-1" type="text" name="name" class="form-control" placeholder="John Legend" minlength="2" required>
                                            </div>
                                            <div class="input-form mt-3">
                                                <label for="validation-form-2" class="form-label w-full d-flex flex-column flex-sm-row">
                                                    Email <span class="ms-sm-auto mt-1 mt-sm-0 fs-xs text-gray-600">Required, email address format</span>
                                                </label>
                                                <input id="validation-form-2" type="email" name="email" class="form-control" placeholder="example@gmail.com" required>
                                            </div>
                                            <div class="input-form mt-3">
                                                <label for="validation-form-3" class="form-label w-full d-flex flex-column flex-sm-row">
                                                    Password <span class="ms-sm-auto mt-1 mt-sm-0 fs-xs text-gray-600">Required, at least 6 characters</span>
                                                </label>
                                                <input id="validation-form-3" type="password" name="password" class="form-control" placeholder="secret" minlength="6" required>
                                            </div>
                                            <div class="input-form mt-3">
                                                <label for="validation-form-4" class="form-label w-full d-flex flex-column flex-sm-row">
                                                    Age <span class="ms-sm-auto mt-1 mt-sm-0 fs-xs text-gray-600">Required, integer only & maximum 3 characters</span>
                                                </label>
                                                <input id="validation-form-4" type="number" name="age" class="form-control" placeholder="21" required>
                                            </div>
                                            <div class="input-form mt-3">
                                                <label for="validation-form-5" class="form-label w-full d-flex flex-column flex-sm-row">
                                                    Profile URL <span class="ms-sm-auto mt-1 mt-sm-0 fs-xs text-gray-600">Optional, URL format</span>
                                                </label>
                                                <input id="validation-form-5" type="url" name="url" class="form-control" placeholder="https://google.com">
                                            </div>
                                            <div class="input-form mt-3">
                                                <label for="validation-form-6" class="form-label w-full d-flex flex-column flex-sm-row">
                                                    Comment <span class="ms-sm-auto mt-1 mt-sm-0 fs-xs text-gray-600">Required, at least 10 characters</span>
                                                </label>
                                                <textarea id="validation-form-6" class="form-control" name="comment" placeholder="Type your comments" minlength="10" required></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary mt-5">Register</button>
                                        </form>
                                        <!-- END: Validation Form -->
                                        <!-- BEGIN: Success Notification Content -->
                                        <div
                                            id="success-notification-content"
                                            class="toastify-content d-none d-flex"
                                        >
                                            <i class="text-theme-9" data-feather="check-circle"></i>
                                            <div class="ms-4 me-4">
                                            <div class="fw-medium">Registration success!</div>
                                            <div class="text-gray-600 mt-1">
                                                Please check your e-mail for further info!
                                            </div>
                                            </div>
                                        </div>
                                        <!-- END: Success Notification Content -->
                                        <!-- BEGIN: Failed Notification Content -->
                                        <div
                                            id="failed-notification-content"
                                            class="toastify-content d-none d-flex"
                                        >
                                            <i class="text-theme-6" data-feather="x-circle"></i>
                                            <div class="ms-4 me-4">
                                            <div class="fw-medium">Registration failed!</div>
                                            <div class="text-gray-600 mt-1">
                                                Please check the fileld form.
                                            </div>
                                            </div>
                                        </div>
                                        <!-- END: Failed Notification Content -->
                                    ') }}
                                </code>
                            </pre>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END: Form Validation -->
        </div>
    </div>
@endsection
