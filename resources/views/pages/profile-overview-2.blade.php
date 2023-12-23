@extends('../layout/' . $layout)

@section('subhead')
    <title>Profile - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Profile Layout</h2>
    </div>
    <!-- BEGIN: Profile Info -->
    <div class="intro-y box px-5 pt-5 mt-5">
        <div class="d-flex flex-column flex-lg-row border-bottom border-gray-200 dark-border-dark-5 pb-5 mx-n5">
            <div class="d-flex flex-1 px-5 align-items-center justify-content-center justify-content-lg-start">
                <div class="w-20 h-20 w-sm-24 h-sm-24 flex-none w-lg-32 h-lg-32 image-fit position-relative">
                    <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                </div>
                <div class="ms-5">
                    <div class="w-24 w-sm-40 truncate white-space-sm-wrap fw-medium fs-lg">{{ $fakers[0]['users'][0]['name'] }}</div>
                    <div class="text-gray-600">{{ $fakers[0]['jobs'][0] }}</div>
                </div>
            </div>
            <div class="mt-6 mt-lg-0 flex-1 dark-text-gray-300 px-5 border-start border-end border-gray-200 dark-border-dark-5 border-top border-top-lg-0 pt-5 pt-lg-0">
                <div class="fw-medium text-center text-lg-start mt-lg-3">Contact Details</div>
                <div class="d-flex flex-column justify-content-center align-items-center align-items-lg-start mt-4">
                    <div class="truncate white-space-sm-normal d-flex align-items-center">
                        <i data-feather="mail" class="w-4 h-4 me-2"></i> {{ $fakers[0]['users'][0]['email'] }}
                    </div>
                    <div class="truncate white-space-sm-normal d-flex align-items-center mt-3">
                        <i data-feather="instagram" class="w-4 h-4 me-2"></i> Instagram {{ $fakers[0]['users'][0]['name'] }}
                    </div>
                    <div class="truncate white-space-sm-normal d-flex align-items-center mt-3">
                        <i data-feather="twitter" class="w-4 h-4 me-2"></i> Twitter {{ $fakers[0]['users'][0]['name'] }}
                    </div>
                </div>
            </div>
            <div class="mt-6 mt-lg-0 flex-1 d-flex align-items-center justify-content-center px-5 border-top border-lg-0 border-gray-200 dark-border-dark-5 pt-5 pt-lg-0">
                <div class="text-center rounded-2 w-20 py-3">
                    <div class="fw-medium text-theme-1 dark-text-theme-10 fs-xl">201</div>
                    <div class="text-gray-600">Orders</div>
                </div>
                <div class="text-center rounded-2 w-20 py-3">
                    <div class="fw-medium text-theme-1 dark-text-theme-10 fs-xl">1k</div>
                    <div class="text-gray-600">Purchases</div>
                </div>
                <div class="text-center rounded-2 w-20 py-3">
                    <div class="fw-medium text-theme-1 dark-text-theme-10 fs-xl">492</div>
                    <div class="text-gray-600">Reviews</div>
                </div>
            </div>
        </div>
        <ul class="nav nav-link-tabs flex-column flex-sm-row justify-content-center justify-content-lg-start" role="tablist">
            <li id="profile-tab" class="nav-item" role="presentation">
                <a href="javascript:;" class="nav-link px-0 me-sm-8 d-flex align-items-center active" data-bs-toggle="pill" data-bs-target="#profile" role="tab" aria-controls="profile-tab" aria-selected="true">
                    <i class="w-4 h-4 me-2" data-feather="user"></i> Profile
                </a>
            </li>
            <li id="account-tab" class="nav-item" role="presentation">
                <a href="javascript:;" class="nav-link px-0 me-sm-8 d-flex align-items-center" data-bs-toggle="pill" data-bs-target="#account" role="tab" aria-controls="account-tab" aria-selected="false">
                    <i class="w-4 h-4 me-2" data-feather="shield"></i> Account
                </a>
            </li>
            <li id="change-password-tab" class="nav-item" role="presentation">
                <a href="javascript:;" class="nav-link px-0 me-sm-8 d-flex align-items-center" data-bs-toggle="pill" data-bs-target="#change-password" role="tab" aria-controls="change-password-tab" aria-selected="false">
                    <i class="w-4 h-4 me-2" data-feather="lock"></i> Change Password
                </a>
            </li>
            <li id="settings-tab" class="nav-item" role="presentation">
                <a href="javascript:;" class="nav-link px-0 me-sm-8 d-flex align-items-center" data-bs-toggle="pill" data-bs-target="#settings" role="tab" aria-controls="settings-tab" aria-selected="false">
                    <i class="w-4 h-4 me-2" data-feather="settings"></i> Settings
                </a>
            </li>
        </ul>
    </div>
    <!-- END: Profile Info -->
    <div class="intro-y tab-content mt-5">
        <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
            <div class="grid columns-12 gap-6">
                <!-- BEGIN: Latest Uploads -->
                <div class="intro-y box g-col-12 g-col-lg-6">
                    <div class="d-flex align-items-center px-5 py-5 py-sm-3 border-bottom border-gray-200 dark-border-dark-5">
                        <h2 class="fw-medium fs-base me-auto">Latest Uploads</h2>
                        <div class="dropdown ms-auto d-sm-none">
                            <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                            </a>
                            <div class="dropdown-menu w-40">
                                <ul class="dropdown-content">
                                    <li>
                                        <a href="javascript:;" class="dropdown-item">All Files</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <button class="btn btn-outline-secondary d-none d-sm-flex">All Files</button>
                    </div>
                    <div class="p-5">
                        <div class="d-flex align-items-center">
                            <div class="file">
                                <a href="" class="w-12 file__icon file__icon--directory"></a>
                            </div>
                            <div class="ms-4">
                                <a class="fw-medium" href="">Documentation</a>
                                <div class="text-gray-600 fs-xs mt-0.5">40 KB</div>
                            </div>
                            <div class="dropdown ms-auto">
                                <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item d-flex align-items-center">
                                                <i data-feather="users" class="w-4 h-4 me-2"></i> Share File
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item d-flex align-items-center">
                                                <i data-feather="trash" class="w-4 h-4 me-2"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-5">
                            <div class="file">
                                <a href="" class="w-12 file__icon file__icon--file">
                                    <div class="file__icon__file-name fs-xs">MP3</div>
                                </a>
                            </div>
                            <div class="ms-4">
                                <a class="fw-medium" href="">Celine Dion - Ashes</a>
                                <div class="text-gray-600 fs-xs mt-0.5">40 KB</div>
                            </div>
                            <div class="dropdown ms-auto">
                                <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item d-flex align-items-center">
                                                <i data-feather="users" class="w-4 h-4 me-2"></i> Share File
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item d-flex align-items-center">
                                                <i data-feather="trash" class="w-4 h-4 me-2"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-5">
                            <div class="file">
                                <a href="" class="w-12 file__icon file__icon--empty-directory"></a>
                            </div>
                            <div class="ms-4">
                                <a class="fw-medium" href="">Resources</a>
                                <div class="text-gray-600 fs-xs mt-0.5">0 KB</div>
                            </div>
                            <div class="dropdown ms-auto">
                                <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item d-flex align-items-center">
                                                <i data-feather="users" class="w-4 h-4 me-2"></i> Share File
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item d-flex align-items-center">
                                                <i data-feather="trash" class="w-4 h-4 me-2"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Latest Uploads -->
                <!-- BEGIN: Work In Progress -->
                <div class="intro-y box g-col-12 g-col-lg-6">
                    <div class="d-flex align-items-center px-5 py-5 py-sm-0 border-bottom border-gray-200 dark-border-dark-5">
                        <h2 class="fw-medium fs-base me-auto">Work In Progress</h2>
                        <div class="dropdown ms-auto d-sm-none">
                            <a class="dropdown-toggle w-5 h-5 block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                            </a>
                            <div class="nav dropdown-menu w-40" role="tablist">
                                <ul class="dropdown-content">
                                    <li id="work-in-progress-new-tab">
                                        <a href="javascript:;" data-toggle="tab" data-target="#work-in-progress-new" class="dropdown-item" role="tab" aria-controls="work-in-progress-new-tab" aria-selected="true">New</a>
                                    </li>
                                    <li id="work-in-progress-last-week-tab">
                                        <a href="javascript:;" data-toggle="tab" data-target="#work-in-progress-last-week" class="dropdown-item" role="tab" aria-controls="work-in-progress-last-week-tab" aria-selected="false">Last Week</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <ul class="nav nav-link-tabs ms-auto d-none d-sm-flex" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a href="javascript:;" class="nav-link py-5 px-0 ms-6 active" data-bs-toggle="pill" data-bs-target="#work-in-progress-new" role="tab" aria-controls="work-in-progress-new-tab" aria-selected="true">New</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="javascript:;" class="nav-link py-5 px-0 ms-6" data-bs-toggle="pill" data-bs-target="#work-in-progress-last-week" role="tab" aria-controls="work-in-progress-last-week-tab" aria-selected="false">Last Week</a>
                            </li>
                        </ul>
                    </div>
                    <div class="p-5">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="work-in-progress-new" role="tabpanel" aria-labelledby="work-in-progress-new-tab">
                                <div>
                                    <div class="d-flex">
                                        <div class="me-auto">Pending Tasks</div>
                                        <div>20%</div>
                                    </div>
                                    <div class="progress h-1 mt-2">
                                        <div class="progress-bar w-1/2" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="mt-5">
                                    <div class="d-flex">
                                        <div class="me-auto">Completed Tasks</div>
                                        <div>2 / 20</div>
                                    </div>
                                    <div class="progress h-1 mt-2">
                                        <div class="progress-bar w-1/4" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div class="mt-5">
                                    <div class="d-flex">
                                        <div class="me-auto">Tasks In Progress</div>
                                        <div>42</div>
                                    </div>
                                    <div class="progress h-1 mt-2">
                                        <div class="progress-bar w-3/4" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <a href="" class="btn btn-secondary d-block w-40 mx-auto mt-5">View More Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Work In Progress -->
                <!-- BEGIN: Daily Sales -->
                <div class="intro-y box g-col-12 g-col-lg-6">
                    <div class="d-flex align-items-center px-5 py-5 py-sm-3 border-bottom border-gray-200 dark-border-dark-5">
                        <h2 class="fw-medium fs-base me-auto">Daily Sales</h2>
                        <div class="dropdown ms-auto d-sm-none">
                            <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                            </a>
                            <div class="dropdown-menu w-40">
                                <ul class="dropdown-content">
                                    <li>
                                        <a href="javascript:;" class="dropdown-item">
                                            <i data-feather="file" class="w-4 h-4 me-2"></i> Download Excel
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <button class="btn btn-outline-secondary d-none d-sm-flex">
                            <i data-feather="file" class="w-4 h-4 me-2"></i> Download Excel
                        </button>
                    </div>
                    <div class="p-5">
                        <div class="position-relative d-flex align-items-center">
                            <div class="w-12 h-12 flex-none image-fit">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                            </div>
                            <div class="ms-4 me-auto">
                                <a href="" class="fw-medium">{{ $fakers[0]['users'][0]['name'] }}</a>
                                <div class="text-gray-600 me-5 me-sm-5">Bootstrap 4 HTML Admin Template</div>
                            </div>
                            <div class="fw-medium text-gray-700 dark-text-gray-500">+$19</div>
                        </div>
                        <div class="position-relative d-flex align-items-center mt-5">
                            <div class="w-12 h-12 flex-none image-fit">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[1]['photos'][0]) }}">
                            </div>
                            <div class="ms-4 me-auto">
                                <a href="" class="fw-medium">{{ $fakers[1]['users'][0]['name'] }}</a>
                                <div class="text-gray-600 me-5 me-sm-5">Bootstrap HTML Admin Template</div>
                            </div>
                            <div class="fw-medium text-gray-700 dark-text-gray-500">+$25</div>
                        </div>
                        <div class="position-relative d-flex align-items-center mt-5">
                            <div class="w-12 h-12 flex-none image-fit">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[2]['photos'][0]) }}">
                            </div>
                            <div class="ms-4 me-auto">
                                <a href="" class="fw-medium">{{ $fakers[2]['users'][0]['name'] }}</a>
                                <div class="text-gray-600 me-5 me-sm-5">Vuejs HTML Admin Template</div>
                            </div>
                            <div class="fw-medium text-gray-700 dark-text-gray-500">+$21</div>
                        </div>
                    </div>
                </div>
                <!-- END: Daily Sales -->
                <!-- BEGIN: Latest Tasks -->
                <div class="intro-y box g-col-12 g-col-lg-6">
                    <div class="d-flex align-items-center px-5 py-5 py-sm-0 border-bottom border-gray-200 dark-border-dark-5">
                        <h2 class="fw-medium fs-base me-auto">Latest Tasks</h2>
                        <div class="dropdown ms-auto d-sm-none">
                            <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                            </a>
                            <div class="nav dropdown-menu w-40" role="tablist">
                                <ul class="dropdown-content">
                                    <li>
                                        <a id="latest-tasks-new-tab" href="javascript:;" data-toggle="tab" data-target="#latest-tasks-new" class="dropdown-item" role="tab" aria-controls="latest-tasks-new-tab" aria-selected="true">New</a>
                                    </li>
                                    <li>
                                        <a id="latest-tasks-last-week-tab" href="javascript:;" data-toggle="tab" data-target="#latest-tasks-last-week" class="dropdown-item" role="tab" aria-controls="latest-tasks-last-week-tab" aria-selected="false">Last Week</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <ul class="nav nav-link-tabs ms-auto d-none d-sm-flex" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a href="javascript:;" class="nav-link py-5 px-0 ms-6 active" data-bs-toggle="pill" data-bs-target="#latest-tasks-new" role="tab" aria-controls="latest-tasks-new-tab" aria-selected="true">New</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="javascript:;" class="nav-link py-5 px-0 ms-6" data-bs-toggle="pill" data-bs-target="#latest-tasks-last-week" role="tab" aria-controls="latest-tasks-last-week-tab" aria-selected="false">Last Week</a>
                            </li>
                        </ul>
                    </div>
                    <div class="p-5">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="latest-tasks-new" role="tabpanel" aria-labelledby="latest-tasks-new-tab">
                                <div class="d-flex align-items-center">
                                    <div class="border-start-2 border-theme-1 dark-border-theme-1 ps-4">
                                        <a href="" class="fw-medium">Create New Campaign</a>
                                        <div class="text-gray-600">10:00 AM</div>
                                    </div>
                                    <div class="form-check form-switch ms-auto">
                                        <input class="form-check-input me-0" type="checkbox">
                                    </div>
                                </div>
                                <div class="d-flex align-items-center mt-5">
                                    <div class="border-start-2 border-theme-1 dark-border-theme-1 ps-4">
                                        <a href="" class="fw-medium">Meeting With Client</a>
                                        <div class="text-gray-600">02:00 PM</div>
                                    </div>
                                    <div class="form-check form-switch ms-auto">
                                        <input class="form-check-input me-0" type="checkbox">
                                    </div>
                                </div>
                                <div class="d-flex align-items-center mt-5">
                                    <div class="border-start-2 border-theme-1 dark-border-theme-1 ps-4">
                                        <a href="" class="fw-medium">Create New Repository</a>
                                        <div class="text-gray-600">04:00 PM</div>
                                    </div>
                                    <div class="form-check form-switch ms-auto">
                                        <input class="form-check-input me-0" type="checkbox">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Latest Tasks -->
                <!-- BEGIN: New Products -->
                <div class="intro-y box g-col-12">
                    <div class="d-flex align-items-center px-5 py-3 border-bottom border-gray-200 dark-border-dark-5">
                        <h2 class="fw-medium fs-base me-auto">New Products</h2>
                        <button data-carousel="new-products" data-target="prev" class="tiny-slider-navigator btn btn-outline-secondary px-2 me-2">
                            <i data-feather="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button data-carousel="new-products" data-target="next" class="tiny-slider-navigator btn btn-outline-secondary px-2">
                            <i data-feather="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div id="new-products" class="tiny-slider py-5">
                        @foreach (array_slice($fakers, 0, 5) as $faker)
                            <div class="px-5">
                                <div class="d-flex flex-column flex-lg-row align-items-center pb-5">
                                    <div class="d-flex flex-column flex-sm-row align-items-center pe-5 border-end-lg border-gray-200 dark-border-dark-5">
                                        <div class="me-sm-5">
                                            <div class="w-20 h-20 image-fit">
                                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $faker['images'][0]) }}">
                                            </div>
                                        </div>
                                        <div class="me-auto text-center text-sm-start mt-3 mt-sm-0">
                                            <a href="" class="fw-medium fs-lg">{{ $faker['products'][0]['name'] }}</a>
                                            <div class="text-gray-600 mt-1 mt-sm-0">{{ $faker['news'][0]['short_content'] }}</div>
                                        </div>
                                    </div>
                                    <div class="w-full w-lg-auto mt-6 mt-lg-0 pt-4 pt-lg-0 flex-1 d-flex align-items-center justify-content-center px-5 border-top border-top-lg-0 border-gray-200 dark-border-dark-5">
                                        <div class="text-center rounded-2 w-20 py-3">
                                            <div class="fw-medium text-theme-1 dark-text-theme-10 fs-xl">{{ $faker['totals'][0] }}</div>
                                            <div class="text-gray-600">Orders</div>
                                        </div>
                                        <div class="text-center rounded-2 w-20 py-3">
                                            <div class="fw-medium text-theme-1 dark-text-theme-10 fs-xl">{{ $faker['totals'][1] }}k</div>
                                            <div class="text-gray-600">Purchases</div>
                                        </div>
                                        <div class="text-center rounded-2 w-20 py-3">
                                            <div class="fw-medium text-theme-1 dark-text-theme-10 fs-xl">{{ $faker['totals'][0] }}</div>
                                            <div class="text-gray-600">Reviews</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex flex-column flex-sm-row align-items-center border-top border-gray-200 dark-border-dark-5 pt-5">
                                    <div class="w-full w-sm-auto d-flex justify-content-center justify-content-sm-start align-items-center border-bottom border-bottom-sm-0 border-gray-200 dark-border-dark-5 pb-5 pb-sm-0">
                                        <div class="px-3 py-2 bg-theme-14 dark-bg-dark-5 dark-text-gray-300 text-theme-10 rounded fw-medium me-3">{{ $faker['dates'][0] }}</div>
                                        <div class="text-gray-600">Date of Release</div>
                                    </div>
                                    <div class="d-flex ms-sm-auto mt-5 mt-sm-0">
                                        <button class="btn btn-secondary w-20 ms-auto">Preview</button>
                                        <button class="btn btn-secondary w-20 ms-2">Details</button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <!-- END: New Products -->
                <!-- BEGIN: New Authors -->
                <div class="intro-y box g-col-12">
                    <div class="d-flex align-items-center px-5 py-3 border-bottom border-gray-200 dark-border-dark-5">
                        <h2 class="fw-medium fs-base me-auto">New Authors</h2>
                        <button data-carousel="new-authors" data-target="prev" class="tiny-slider-navigator btn btn-outline-secondary px-2 me-2">
                            <i data-feather="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button data-carousel="new-authors" data-target="next" class="tiny-slider-navigator btn btn-outline-secondary px-2">
                            <i data-feather="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div id="new-authors" class="tiny-slider py-5">
                        @foreach (array_slice($fakers, 0, 5) as $faker)
                            <div class="px-5">
                                <div class="d-flex flex-column flex-lg-row align-items-center pb-5">
                                    <div class="flex-1 d-flex flex-column flex-sm-row align-items-center pe-5 border-end-lg border-gray-200 dark-border-dark-5">
                                        <div class="me-sm-5">
                                            <div class="w-20 h-20 image-fit">
                                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $faker['photos'][0]) }}">
                                            </div>
                                        </div>
                                        <div class="me-auto text-center text-sm-start mt-3 mt-sm-0">
                                            <a href="" class="fw-medium fs-lg">{{ $faker['users'][0]['name'] }}</a>
                                            <div class="text-gray-600 mt-1 mt-sm-0">{{ $faker['jobs'][0] }}</div>
                                        </div>
                                    </div>
                                    <div class="w-full w-lg-auto mt-6 mt-lg-0 pt-4 pt-lg-0 flex-1 d-flex flex-column justify-content-center align-items-center align-items-lg-start px-5 border-top border-top-lg-0 border-gray-200 dark-border-dark-5">
                                        <div class="d-flex align-items-center">
                                            <a href="" class="w-8 h-8 rounded-circle d-flex align-items-center justify-content-center border me-2 text-gray-500">
                                                <i class="w-3 h-3 fill-current" data-feather="facebook"></i>
                                            </a>
                                            {{ $faker['users'][0]['email'] }}
                                        </div>
                                        <div class="d-flex align-items-center mt-2">
                                            <a href="" class="w-8 h-8 rounded-circle d-flex align-items-center justify-content-center border me-2 text-gray-500">
                                                <i class="w-3 h-3 fill-current" data-feather="twitter"></i>
                                            </a>
                                            {{ $faker['users'][0]['name'] }}
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex flex-column flex-sm-row align-items-center border-top border-gray-200 dark-border-dark-5 pt-5">
                                    <div class="w-full w-sm-auto d-flex justify-content-center justify-content-sm-start align-items-center border-bottom border-bottom-sm-0 border-gray-200 dark-border-dark-5 pb-5 pb-sm-0">
                                        <div class="px-3 py-2 bg-theme-14 dark-bg-dark-5 dark-text-gray-300 text-theme-10 rounded fw-medium me-3">{{ $faker['dates'][0] }}</div>
                                        <div class="text-gray-600">Joined Date</div>
                                    </div>
                                    <div class="d-flex ms-sm-auto mt-5 mt-sm-0">
                                        <button class="btn btn-secondary w-20 ms-auto">Message</button>
                                        <button class="btn btn-secondary w-20 ms-2">Profile</button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <!-- END: New Authors -->
            </div>
        </div>
    </div>
@endsection
