@extends('../layout/' . $layout)

@section('subhead')
    <title>Update Profile - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Change Password</h2>
    </div>
    <div class="grid columns-12 gap-6">
        <!-- BEGIN: Profile Menu -->
        <div class="g-col-12 g-col-lg-4 g-col-xxl-3 d-flex d-lg-block flex-column-reverse">
            <div class="intro-y box mt-5">
                <div class="position-relative d-flex align-items-center p-5">
                    <div class="w-12 h-12 image-fit">
                        <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                    </div>
                    <div class="ms-4 me-auto">
                        <div class="fw-medium fs-base">{{ $fakers[0]['users'][0]['name'] }}</div>
                        <div class="text-gray-600">{{ $fakers[0]['jobs'][0] }}</div>
                    </div>
                    <div class="dropdown">
                        <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                            <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                        </a>
                        <div class="dropdown-menu w-56">
                            <ul class="dropdown-content">
                                <li><h6 class="dropdown-header">Export Options</h6></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a href="" class="dropdown-item">
                                        <i data-feather="activity" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> English
                                    </a>
                                </li>
                                <li>
                                    <a href="" class="dropdown-item">
                                        <i data-feather="box" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Indonesia
                                        <div class="fs-xs text-white px-1 rounded-pill bg-theme-6 ms-auto">10</div>
                                    </a>
                                </li>
                                <li>
                                    <a href="" class="dropdown-item">
                                        <i data-feather="layout" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> English
                                    </a>
                                </li>
                                <li>
                                    <a href="" class="dropdown-item">
                                        <i data-feather="sidebar" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Indonesia
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <div class="dropdown-footer">
                                        <button type="button" class="btn btn-primary py-1 px-2">Settings</button>
                                        <button type="button" class="btn btn-secondary py-1 px-2 ms-auto">View Profile</button>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="p-5 border-top border-gray-200 dark-border-dark-5">
                    <a class="d-flex align-items-center text-theme-1 dark-text-theme-10 fw-medium" href="">
                        <i data-feather="activity" class="w-4 h-4 me-2"></i> Personal Information
                    </a>
                    <a class="d-flex align-items-center mt-5" href="">
                        <i data-feather="box" class="w-4 h-4 me-2"></i> Account Settings
                    </a>
                    <a class="d-flex align-items-center mt-5" href="">
                        <i data-feather="lock" class="w-4 h-4 me-2"></i> Change Password
                    </a>
                    <a class="d-flex align-items-center mt-5" href="">
                        <i data-feather="settings" class="w-4 h-4 me-2"></i> User Settings
                    </a>
                </div>
                <div class="p-5 border-top border-gray-200 dark-border-dark-5">
                    <a class="d-flex align-items-center" href="">
                        <i data-feather="activity" class="w-4 h-4 me-2"></i> Email Settings
                    </a>
                    <a class="d-flex align-items-center mt-5" href="">
                        <i data-feather="box" class="w-4 h-4 me-2"></i> Saved Credit Cards
                    </a>
                    <a class="d-flex align-items-center mt-5" href="">
                        <i data-feather="lock" class="w-4 h-4 me-2"></i> Social Networks
                    </a>
                    <a class="d-flex align-items-center mt-5" href="">
                        <i data-feather="settings" class="w-4 h-4 me-2"></i> Tax Information
                    </a>
                </div>
                <div class="p-5 border-top border-gray-200 dark-border-dark-5 d-flex">
                    <button type="button" class="btn btn-primary py-1 px-2">New Group</button>
                    <button type="button" class="btn btn-outline-secondary py-1 px-2 ms-auto">New Quick Link</button>
                </div>
            </div>
        </div>
        <!-- END: Profile Menu -->
        <div class="g-col-12 g-col-lg-8 g-col-xxl-9">
            <!-- BEGIN: Change Password -->
            <div class="intro-y box mt-lg-5">
                <div class="d-flex align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                    <h2 class="fw-medium fs-base me-auto">Change Password</h2>
                </div>
                <div class="p-5">
                    <div>
                        <label for="change-password-form-1" class="form-label">Old Password</label>
                        <input id="change-password-form-1" type="password" class="form-control" placeholder="Input text">
                    </div>
                    <div class="mt-3">
                        <label for="change-password-form-2" class="form-label">New Password</label>
                        <input id="change-password-form-2" type="password" class="form-control" placeholder="Input text">
                    </div>
                    <div class="mt-3">
                        <label for="change-password-form-3" class="form-label">Confirm New Password</label>
                        <input id="change-password-form-3" type="password" class="form-control" placeholder="Input text">
                    </div>
                    <button type="button" class="btn btn-primary mt-4">Change Password</button>
                </div>
            </div>
            <!-- END: Change Password -->
        </div>
    </div>
@endsection
