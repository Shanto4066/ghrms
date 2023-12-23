@extends('../layout/' . $layout)

@section('subhead')
    <title>Profile - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Profile Layout</h2>
    </div>
    <div class="grid columns-12 gap-6 mt-5">
        <!-- BEGIN: Profile Menu -->
        <div class="g-col-12 g-col-lg-4 g-col-xxl-3 d-flex d-lg-block flex-column-reverse">
            <div class="intro-y box mt-5 mt-lg-0">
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
                                        <i data-feather="activity" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Export to PDF
                                    </a>
                                </li>
                                <li>
                                    <a href="" class="dropdown-item">
                                        <i data-feather="box" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Export to Excel
                                        <div class="fs-xs text-white px-1 rounded-pill bg-theme-6 ms-auto">10</div>
                                    </a>
                                </li>
                                <li>
                                    <a href="" class="dropdown-item">
                                        <i data-feather="layout" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Export to CSV
                                    </a>
                                </li>
                                <li>
                                    <a href="" class="dropdown-item">
                                        <i data-feather="sidebar" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Export to Word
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
                    <a class="d-flex align-items-center text-theme-1 dark-text-white fw-medium" href="">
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
            <div class="intro-y box p-5 bg-theme-1 text-white mt-5">
                <div class="d-flex align-items-center">
                    <div class="fw-medium fs-lg">Important Update</div>
                    <div class="fs-xs bg-white dark-bg-theme-1 dark-text-white text-gray-800 px-1 rounded-2 ms-auto">New</div>
                </div>
                <div class="mt-4">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</div>
                <div class="fw-medium d-flex mt-5">
                    <button type="button" class="btn py-1 px-2 border-white text-white dark-border-gray-700 dark-text-gray-300">Take Action</button>
                    <button type="button" class="btn py-1 px-2 border-transparent text-white dark-text-gray-500 ms-auto">Dismiss</button>
                </div>
            </div>
        </div>
        <!-- END: Profile Menu -->
        <div class="g-col-12 g-col-lg-8 g-col-xxl-9">
            <div class="grid columns-12 gap-6">
                <!-- BEGIN: Daily Sales -->
                <div class="intro-y box g-col-12 g-col-xxl-6">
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
                <!-- BEGIN: Announcement -->
                <div class="intro-y box g-col-12 g-col-xxl-6">
                    <div class="d-flex align-items-center px-5 py-3 border-bottom border-gray-200 dark-border-dark-5">
                        <h2 class="fw-medium fs-base me-auto">Announcement</h2>
                        <button data-carousel="announcement" data-target="prev" class="tiny-slider-navigator btn btn-outline-secondary px-2 me-2">
                            <i data-feather="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button data-carousel="announcement" data-target="next" class="tiny-slider-navigator btn btn-outline-secondary px-2">
                            <i data-feather="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div class="tiny-slider py-5" id="announcement">
                        <div class="px-5">
                            <div class="fw-medium fs-lg">Rubick Admin Template</div>
                            <div class="text-gray-700 dark-text-gray-600 mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever. <br><br> Lorem Ipsum is simply dummy text of the printing and typesetting industry since the 1500s.</div>
                            <div class="d-flex align-items-center mt-5">
                                <div class="px-3 py-2 bg-theme-14 dark-bg-dark-5 dark-text-gray-300 text-theme-10 rounded fw-medium">02 June 2021</div>
                                <button class="btn btn-secondary ms-auto">View Details</button>
                            </div>
                        </div>
                        <div class="px-5">
                            <div class="fw-medium fs-lg">Rubick Admin Template</div>
                            <div class="text-gray-700 dark-text-gray-600 mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever. <br><br> Lorem Ipsum is simply dummy text of the printing and typesetting industry since the 1500s.</div>
                            <div class="d-flex align-items-center mt-5">
                                <div class="px-3 py-2 bg-theme-14 dark-bg-dark-5 dark-text-gray-300 text-theme-10 rounded fw-medium">02 June 2021</div>
                                <button class="btn btn-secondary ms-auto">View Details</button>
                            </div>
                        </div>
                        <div class="px-5">
                            <div class="fw-medium fs-lg">Rubick Admin Template</div>
                            <div class="text-gray-700 dark-text-gray-600 mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever. <br><br> Lorem Ipsum is simply dummy text of the printing and typesetting industry since the 1500s.</div>
                            <div class="d-flex align-items-center mt-5">
                                <div class="px-3 py-2 bg-theme-14 dark-bg-dark-5 dark-text-gray-300 text-theme-10 rounded fw-medium">02 June 2021</div>
                                <button class="btn btn-secondary ms-auto">View Details</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Announcement -->
                <!-- BEGIN: Projects -->
                <div class="intro-y box g-col-12 g-col-xxl-6">
                    <div class="d-flex align-items-center px-5 py-3 border-bottom border-gray-200 dark-border-dark-5">
                        <h2 class="fw-medium fs-base me-auto">Projects</h2>
                        <button data-carousel="projects" data-target="prev" class="tiny-slider-navigator btn btn-outline-secondary px-2 me-2">
                            <i data-feather="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button data-carousel="projects" data-target="next" class="tiny-slider-navigator btn btn-outline-secondary px-2">
                            <i data-feather="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div class="tiny-slider py-5" id="projects">
                        <div class="px-5">
                            <div class="fw-medium fs-lg">Rubick Admin Template</div>
                            <div class="text-gray-700 dark-text-gray-600 mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</div>
                            <div class="mt-5">
                                <div class="d-flex text-gray-600">
                                    <div class="me-auto">Pending Tasks</div>
                                    <div>20%</div>
                                </div>
                                <div class="progress h-1 mt-2">
                                    <div class="progress-bar w-1/2" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                        <div class="px-5">
                            <div class="fw-medium fs-lg">Rubick Admin Template</div>
                            <div class="text-gray-700 dark-text-gray-600 mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</div>
                            <div class="mt-5">
                                <div class="d-flex text-gray-600">
                                    <div class="me-auto">Pending Tasks</div>
                                    <div>20%</div>
                                </div>
                                <div class="progress h-1 mt-2">
                                    <div class="progress-bar w-1/2" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                        <div class="px-5">
                            <div class="fw-medium fs-lg">Rubick Admin Template</div>
                            <div class="text-gray-700 dark-text-gray-600 mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.</div>
                            <div class="mt-5">
                                <div class="d-flex text-gray-600">
                                    <div class="me-auto">Pending Tasks</div>
                                    <div>20%</div>
                                </div>
                                <div class="progress h-1 mt-2">
                                    <div class="progress-bar w-1/2" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Projects -->
                <!-- BEGIN: Today Schedules -->
                <div class="intro-y box g-col-12 g-col-xxl-6">
                    <div class="d-flex align-items-center px-5 py-3 border-bottom border-gray-200 dark-border-dark-5">
                        <h2 class="fw-medium fs-base me-auto">Today Schedules</h2>
                        <button data-carousel="today-schedule" data-target="prev" class="tiny-slider-navigator btn btn-outline-secondary px-2 me-2">
                            <i data-feather="chevron-left" class="w-4 h-4"></i>
                        </button>
                        <button data-carousel="today-schedule" data-target="next" class="tiny-slider-navigator btn btn-outline-secondary px-2">
                            <i data-feather="chevron-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                    <div class="tiny-slider py-5" id="today-schedule">
                        <div class="px-5 text-center text-sm-start">
                            <div class="fw-medium fs-lg">Developing rest API with Laravel 7</div>
                            <div class="text-gray-700 dark-text-gray-600 mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry</div>
                            <div class="mt-2">11:15AM - 12:30PM</div>
                            <div class="d-flex flex-column flex-sm-row align-items-center mt-5">
                                <div class="d-flex align-items-center text-gray-600">
                                    <i data-feather="map-pin" class="d-none d-sm-block w-4 h-4 me-2"></i> 1396 Pooh Bear Lane, New Market
                                </div>
                                <button class="btn btn-secondary py-1 px-2 ms-sm-auto mt-3 mt-sm-0 ms-sm-auto mt-3 mt-sm-0">View On Map</button>
                            </div>
                        </div>
                        <div class="px-5 text-center text-sm-start">
                            <div class="fw-medium fs-lg">Developing rest API with Laravel 7</div>
                            <div class="text-gray-700 dark-text-gray-600 mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry</div>
                            <div class="mt-2">11:15AM - 12:30PM</div>
                            <div class="d-flex flex-column flex-sm-row align-items-center mt-5">
                                <div class="d-flex align-items-center text-gray-600">
                                    <i data-feather="map-pin" class="d-none d-sm-block w-4 h-4 me-2"></i> 1396 Pooh Bear Lane, New Market
                                </div>
                                <button class="btn btn-secondary py-1 px-2 ms-sm-auto mt-3 mt-sm-0 ms-sm-auto mt-3 mt-sm-0">View On Map</button>
                            </div>
                        </div>
                        <div class="px-5 text-center text-sm-start">
                            <div class="fw-medium fs-lg">Developing rest API with Laravel 7</div>
                            <div class="text-gray-700 dark-text-gray-600 mt-2">Lorem Ipsum is simply dummy text of the printing and typesetting industry</div>
                            <div class="mt-2">11:15AM - 12:30PM</div>
                            <div class="d-flex flex-column flex-sm-row align-items-center mt-5">
                                <div class="d-flex align-items-center text-gray-600">
                                    <i data-feather="map-pin" class="d-none d-sm-block w-4 h-4 me-2"></i> 1396 Pooh Bear Lane, New Market
                                </div>
                                <button class="btn btn-secondary py-1 px-2 ms-sm-auto mt-3 mt-sm-0 ms-sm-auto mt-3 mt-sm-0">View On Map</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Today Schedules -->
                <!-- BEGIN: Top Products -->
                <div class="intro-y box g-col-12 g-col-xxl-6">
                    <div class="d-flex align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                        <h2 class="fw-medium fs-base me-auto">Top Products</h2>
                        <div class="dropdown ms-auto">
                            <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                            </a>
                            <div class="dropdown-menu w-40">
                                <ul class="dropdown-content p-2">
                                    <li>
                                        <a href="" class="dropdown-item">
                                            <i data-feather="edit-2" class="w-4 h-4 me-2"></i> New Chat
                                        </a>
                                    </li>
                                    <li>
                                        <a href="" class="dropdown-item">
                                            <i data-feather="trash" class="w-4 h-4 me-2"></i> Delete
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <ul class="nav nav-boxed-tabs flex-column justify-content-center flex-sm-row" role="tablist">
                            <li id="top-products-laravel-tab" class="nav-item" role="presentation">
                                <a href="javascript:;" class="nav-link w-full w-sm-20 px-0 text-center mb-2 mb-sm-0 mx-sm-2 active" data-bs-toggle="pill" data-bs-target="#top-products-laravel-tab" role="tab" aria-controls="top-products-laravel-tab" aria-selected="true">
                                    <i data-feather="box" class="d-block w-6 h-6 mb-2 mx-auto"></i> Laravel
                                </a>
                            </li>
                            <li id="top-products-symfony-tab" class="nav-item" role="presentation">
                                <a href="javascript:;" class="nav-link w-full w-sm-20 px-0 text-center mb-2 mb-sm-0 mx-sm-2" data-bs-toggle="pill" data-bs-target="#top-products-symfony-tab" role="tab" aria-controls="top-products-symfony-tab" aria-selected="false">
                                    <i data-feather="inbox" class="d-block w-6 h-6 mb-2 mx-auto"></i> Symfony
                                </a>
                            </li>
                            <li id="top-products-bootstrap-tab" class="nav-item" role="presentation">
                                <a href="javascript:;" class="nav-link w-full w-sm-20 px-0 text-center mb-2 mb-sm-0 mx-sm-2" data-bs-toggle="pill" data-bs-target="#top-products-bootstrap-tab" role="tab" aria-controls="top-products-bootstrap-tab" aria-selected="false">
                                    <i data-feather="activity" class="d-block w-6 h-6 mb-2 mx-auto"></i> Bootstrap
                                </a>
                            </li>
                        </ul>
                        <div class="intro-y tab-content mt-8">
                            <div class="tab-pane fade show active" id="top-products-laravel" role="tabpanel" aria-labelledby="top-products-laravel-tab">
                                <div class="d-flex flex-column flex-sm-row align-items-center">
                                    <div class="me-auto">
                                        <a href="" class="fw-medium">Wordpress Template</a>
                                        <div class="text-gray-600 mt-1">HTML, PHP, Mysql</div>
                                    </div>
                                    <div class="w-full w-sm-auto d-flex align-items-center mt-3 mt-sm-0">
                                        <div class="bg-theme-18 text-theme-9 rounded px-2 me-5">+20%</div>
                                        <div class="progress h-1 mt-2 w-sm-40">
                                            <div class="progress-bar w-1/2" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex flex-column flex-sm-row align-items-center mt-5">
                                    <div class="me-auto">
                                        <a href="" class="fw-medium">Laravel Template</a>
                                        <div class="text-gray-600 mt-1">PHP, Mysql</div>
                                    </div>
                                    <div class="w-full w-sm-auto d-flex align-items-center mt-3 mt-sm-0">
                                        <div class="bg-theme-18 text-theme-9 rounded px-2 me-5">+55%</div>
                                        <div class="progress h-1 mt-2 w-sm-40">
                                            <div class="progress-bar w-2/3" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex flex-column flex-sm-row align-items-center mt-5">
                                    <div class="me-auto">
                                        <a href="" class="fw-medium">Bootstrap HTML Template</a>
                                        <div class="text-gray-600 mt-1">HTML, CSS, JS</div>
                                    </div>
                                    <div class="w-full w-sm-auto d-flex align-items-center mt-3 mt-sm-0">
                                        <div class="bg-theme-18 text-theme-9 rounded px-2 me-5">+40%</div>
                                        <div class="progress h-1 mt-2 w-sm-40">
                                            <div class="progress-bar w-3/4" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Top Products -->
                <!-- BEGIN: Work In Progress -->
                <div class="intro-y box g-col-12 g-col-xxl-6">
                    <div class="d-flex align-items-center px-5 py-5 py-sm-0 border-bottom border-gray-200 dark-border-dark-5">
                        <h2 class="fw-medium fs-base me-auto">Work In Progress</h2>
                        <div class="dropdown ms-auto d-sm-none">
                            <a class="dropdown-toggle w-5 h-5 block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                            </a>
                            <div class="nav dropdown-menu w-40" role="tablist">
                                <ul class="dropdown-content">
                                    <li>
                                        <a id="work-in-progress-new-tab" href="javascript:;" data-toggle="tab" data-target="#work-in-progress-new" class="dropdown-item" role="tab" aria-controls="work-in-progress-new-tab" aria-selected="true">New</a>
                                    </li>
                                    <li>
                                        <a id="work-in-progress-last-week-tab" href="javascript:;" data-toggle="tab" data-target="#work-in-progress-last-week" class="dropdown-item" role="tab" aria-controls="work-in-progress-last-week-tab" aria-selected="false">Last Week</a>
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
                                <div class="mt-5">
                                    <div class="d-flex">
                                        <div class="me-auto">Tasks In Review</div>
                                        <div>70%</div>
                                    </div>
                                    <div class="progress h-1 mt-2">
                                        <div class="progress-bar w-4/5" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <a href="" class="btn btn-secondary d-block w-40 mx-auto mt-5">View More Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END: Work In Progress -->
                <!-- BEGIN: Latest Tasks -->
                <div class="intro-y box g-col-12 g-col-xxl-6">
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
                                    <div class="border-start-2 border-theme-1 ps-4">
                                        <a href="" class="fw-medium">Create New Campaign</a>
                                        <div class="text-gray-600">10:00 AM</div>
                                    </div>
                                    <div class="form-check form-switch ms-auto">
                                        <input class="form-check-input me-0" type="checkbox" checked>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center mt-5">
                                    <div class="border-start-2 border-theme-1 ps-4">
                                        <a href="" class="fw-medium">Meeting With Client</a>
                                        <div class="text-gray-600">02:00 PM</div>
                                    </div>
                                    <div class="form-check form-switch ms-auto">
                                        <input class="form-check-input me-0" type="checkbox">
                                    </div>
                                </div>
                                <div class="d-flex align-items-center mt-5">
                                    <div class="border-start-2 border-theme-1 ps-4">
                                        <a href="" class="fw-medium">Create New Repository</a>
                                        <div class="text-gray-600">04:00 PM</div>
                                    </div>
                                    <div class="form-check form-switch ms-auto">
                                        <input class="form-check-input me-0" type="checkbox">
                                    </div>
                                </div>
                                <div class="d-flex align-items-center mt-5">
                                    <div class="border-start-2 border-theme-1 ps-4">
                                        <a href="" class="fw-medium">Meeting With Client</a>
                                        <div class="text-gray-600">10:00 AM</div>
                                    </div>
                                    <div class="form-check form-switch ms-auto">
                                        <input class="form-check-input me-0" type="checkbox" checked>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center mt-5">
                                    <div class="border-start-2 border-theme-1 ps-4">
                                        <a href="" class="fw-medium">Create New Repository</a>
                                        <div class="text-gray-600">11:00 PM</div>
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
                <!-- BEGIN: General Statistics -->
                <div class="intro-y box g-col-12 g-col-xxl-6">
                    <div class="d-flex align-items-center px-5 py-5 py-sm-3 border-bottom border-gray-200 dark-border-dark-5">
                        <h2 class="fw-medium fs-base me-auto">General Statistics</h2>
                        <div class="dropdown ms-auto">
                            <button class="dropdown-toggle btn btn-outline-secondary fw-normal" aria-expanded="false" data-bs-toggle="dropdown">
                                Export <i data-feather="chevron-down" class="w-4 h-4 ms-2"></i>
                            </button>
                            <div class="dropdown-menu w-40">
                                <ul class="dropdown-content">
                                    <li><h6 class="dropdown-header py-0">Export Options</h6></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a href="" class="dropdown-item">
                                            <i data-feather="printer" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> Print
                                        </a>
                                    </li>
                                        <li>
                                        <a href="" class="dropdown-item">
                                            <i data-feather="external-link" class="w-4 h-4 text-gray-700 dark:text-gray-300 me-2"></i> Excel
                                        </a>
                                    </li>
                                        <li>
                                        <a href="" class="dropdown-item">
                                            <i data-feather="file-text" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> CSV
                                        </a>
                                    </li>
                                        <li>
                                        <a href="" class="dropdown-item">
                                            <i data-feather="archive" class="w-4 h-4 text-gray-700 dark-text-gray-300 me-2"></i> PDF
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="d-flex flex-column flex-sm-row align-items-center">
                            <div class="d-flex flex-wrap flex-sm-nowrap me-auto">
                                <div class="d-flex align-items-center me-5 mb-1 mb-sm-0">
                                    <div class="w-2 h-2 bg-theme-11 rounded-circle me-3"></div>
                                    <span>Author Sales</span>
                                </div>
                                <div class="d-flex align-items-center me-5 mb-1 mb-sm-0">
                                    <div class="w-2 h-2 bg-theme-1 rounded-circle me-3"></div>
                                    <span>Product Profit</span>
                                </div>
                            </div>
                            <div class="dropdown mt-3 mt-sm-0 me-auto me-sm-0">
                                <button class="dropdown-toggle btn btn-outline-secondary fw-normal" aria-expanded="false" data-bs-toggle="dropdown">
                                    Filter by Month <i data-feather="chevron-down" class="w-4 h-4 ms-2"></i>
                                </button>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content overflow-y-auto h-32">
                                        <li>
                                            <a href="" class="dropdown-item">January</a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">February</a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">March</a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">June</a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">July</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="report-chart mt-8">
                            <canvas id="report-line-chart" height="130"></canvas>
                        </div>
                    </div>
                </div>
                <!-- END: General Statistics -->
            </div>
        </div>
    </div>
@endsection
