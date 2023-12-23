@extends('../layout/' . $layout)

@section('subhead')
    <title>Calendar - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Calendar</h2>
        <div class="w-full w-sm-auto d-flex mt-4 mt-sm-0">
            <button class="btn btn-primary shadow-md me-2">Print Schedule</button>
            <div class="dropdown ms-auto ms-sm-0">
                <button class="dropdown-toggle btn px-2 box text-gray-700 dark-text-gray-300" aria-expanded="false" data-bs-toggle="dropdown">
                    <span class="w-5 h-5 d-flex align-items-center justify-content-center">
                        <i class="w-4 h-4" data-feather="plus"></i>
                    </span>
                </button>
                <div class="dropdown-menu w-40">
                    <ul class="dropdown-content">
                        <li>
                            <a href="" class="dropdown-item">
                                <i data-feather="share-2" class="w-4 h-4 me-2"></i> Share
                            </a>
                        </li>
                        <li>
                            <a href="" class="dropdown-item">
                                <i data-feather="settings" class="w-4 h-4 me-2"></i> Settings
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="grid columns-12 gap-5 mt-5">
        <!-- BEGIN: Calendar Side Menu -->
        <div class="g-col-12 g-col-xl-4 g-col-xxl-3">
            <div class="box p-5 intro-y">
                <button type="button" class="btn btn-primary w-full mt-2">
                    <i class="w-4 h-4 me-2" data-feather="edit-3"></i> Add New Schedule
                </button>
                <div class="border-top border-bottom border-gray-200 dark-border-dark-5 mt-6 mb-5 py-3" id="calendar-events">
                    <div class="position-relative">
                        <div class="event p-3 mx-n3 cursor-pointer bg-gray-200-hover dark-bg-dark-1-hover rounded-2 d-flex align-items-center">
                            <div class="w-2 h-2 bg-theme-11 rounded-circle me-3"></div>
                            <div class="pe-10">
                                <div class="event__title truncate">VueJS Amsterdam</div>
                                <div class="text-gray-600 fs-xs mt-0.5">
                                    <span class="event__days">2</span> Days <span class="mx-1">•</span> 10:00 AM
                                </div>
                            </div>
                        </div>
                        <a class="d-flex align-items-center position-absolute top-0 bottom-0 my-auto end-0" href="">
                            <i data-feather="edit" class="w-4 h-4 text-gray-600"></i>
                        </a>
                    </div>
                    <div class="position-relative">
                        <div class="event p-3 mx-n3 cursor-pointer bg-gray-200-hover dark-bg-dark-1-hover rounded-2 d-flex align-items-center">
                            <div class="w-2 h-2 bg-theme-12 rounded-circle me-3"></div>
                            <div class="pe-10">
                                <div class="event__title truncate">Vue Fes Japan 2019</div>
                                <div class="text-gray-600 fs-xs mt-0.5">
                                    <span class="event__days">3</span> Days <span class="mx-1">•</span> 07:00 AM
                                </div>
                            </div>
                        </div>
                        <a class="d-flex align-items-center position-absolute top-0 bottom-0 my-auto end-0" href="">
                            <i data-feather="edit" class="w-4 h-4 text-gray-600"></i>
                        </a>
                    </div>
                    <div class="position-relative">
                        <div class="event p-3 mx-n3 cursor-pointer bg-gray-200-hover dark-bg-dark-1-hover rounded-2 d-flex align-items-center">
                            <div class="w-2 h-2 bg-theme-11 rounded-circle me-3"></div>
                            <div class="pe-10">
                                <div class="event__title truncate">Laracon 2021</div>
                                <div class="text-gray-600 fs-xs mt-0.5">
                                    <span class="event__days">4</span> Days <span class="mx-1">•</span> 11:00 AM
                                </div>
                            </div>
                        </div>
                        <a class="d-flex align-items-center position-absolute top-0 bottom-0 my-auto end-0" href="">
                            <i data-feather="edit" class="w-4 h-4 text-gray-600"></i>
                        </a>
                    </div>
                    <div class="text-gray-600 p-3 text-center d-none" id="calendar-no-events">No events yet</div>
                </div>
                <div class="form-check form-switch ps-0">
                    <label class="form-check-label" for="checkbox-events">Remove after drop</label>
                    <input class="show-code form-check-input ms-auto me-0" type="checkbox" id="checkbox-events">
                </div>
            </div>
            <div class="box p-5 intro-y mt-5">
                <div class="d-flex">
                    <i data-feather="chevron-left" class="w-5 h-5 text-gray-600"></i>
                    <div class="fw-medium fs-base mx-auto">April</div>
                    <i data-feather="chevron-right" class="w-5 h-5 text-gray-600"></i>
                </div>
                <div class="grid columns-7 gap-4 mt-5 text-center">
                    <div class="fw-medium">Su</div>
                    <div class="fw-medium">Mo</div>
                    <div class="fw-medium">Tu</div>
                    <div class="fw-medium">We</div>
                    <div class="fw-medium">Th</div>
                    <div class="fw-medium">Fr</div>
                    <div class="fw-medium">Sa</div>
                    <div class="py-0.5 rounded position-relative text-gray-600">29</div>
                    <div class="py-0.5 rounded position-relative text-gray-600">30</div>
                    <div class="py-0.5 rounded position-relative text-gray-600">31</div>
                    <div class="py-0.5 rounded position-relative">1</div>
                    <div class="py-0.5 rounded position-relative">2</div>
                    <div class="py-0.5 rounded position-relative">3</div>
                    <div class="py-0.5 rounded position-relative">4</div>
                    <div class="py-0.5 rounded position-relative">5</div>
                    <div class="py-0.5 bg-theme-18 dark-bg-theme-9 rounded position-relative">6</div>
                    <div class="py-0.5 rounded position-relative">7</div>
                    <div class="py-0.5 bg-theme-1 dark-bg-theme-1 text-white rounded position-relative">8</div>
                    <div class="py-0.5 rounded position-relative">9</div>
                    <div class="py-0.5 rounded position-relative">10</div>
                    <div class="py-0.5 rounded position-relative">11</div>
                    <div class="py-0.5 rounded position-relative">12</div>
                    <div class="py-0.5 rounded position-relative">13</div>
                    <div class="py-0.5 rounded position-relative">14</div>
                    <div class="py-0.5 rounded position-relative">15</div>
                    <div class="py-0.5 rounded position-relative">16</div>
                    <div class="py-0.5 rounded position-relative">17</div>
                    <div class="py-0.5 rounded position-relative">18</div>
                    <div class="py-0.5 rounded position-relative">19</div>
                    <div class="py-0.5 rounded position-relative">20</div>
                    <div class="py-0.5 rounded position-relative">21</div>
                    <div class="py-0.5 rounded position-relative">22</div>
                    <div class="py-0.5 bg-theme-17 dark-bg-theme-11 rounded position-relative">23</div>
                    <div class="py-0.5 rounded position-relative">24</div>
                    <div class="py-0.5 rounded position-relative">25</div>
                    <div class="py-0.5 rounded position-relative">26</div>
                    <div class="py-0.5 bg-theme-14 dark-bg-theme-12 rounded position-relative">27</div>
                    <div class="py-0.5 rounded position-relative">28</div>
                    <div class="py-0.5 rounded position-relative">29</div>
                    <div class="py-0.5 rounded position-relative">30</div>
                    <div class="py-0.5 rounded position-relative text-gray-600">1</div>
                    <div class="py-0.5 rounded position-relative text-gray-600">2</div>
                    <div class="py-0.5 rounded position-relative text-gray-600">3</div>
                    <div class="py-0.5 rounded position-relative text-gray-600">4</div>
                    <div class="py-0.5 rounded position-relative text-gray-600">5</div>
                    <div class="py-0.5 rounded position-relative text-gray-600">6</div>
                    <div class="py-0.5 rounded position-relative text-gray-600">7</div>
                    <div class="py-0.5 rounded position-relative text-gray-600">8</div>
                    <div class="py-0.5 rounded position-relative text-gray-600">9</div>
                </div>
                <div class="border-top border-gray-200 dark-border-dark-5 pt-5 mt-5">
                    <div class="d-flex align-items-center">
                        <div class="w-2 h-2 bg-theme-11 rounded-circle me-3"></div>
                        <span class="truncate">UI/UX Workshop</span>
                        <div class="h-px flex-1 border border-end border-dashed border-gray-300 mx-3 d-xl-none"></div>
                        <span class="fw-medium ms-xl-auto">23th</span>
                    </div>
                    <div class="d-flex align-items-center mt-4">
                        <div class="w-2 h-2 bg-theme-1 dark-bg-theme-10 rounded-circle me-3"></div>
                        <span class="truncate">VueJs Frontend Development</span>
                        <div class="h-px flex-1 border border-end border-dashed border-gray-300 mx-3 d-xl-none"></div>
                        <span class="fw-medium ms-xl-auto">10th</span>
                    </div>
                    <div class="d-flex align-items-center mt-4">
                        <div class="w-2 h-2 bg-theme-12 rounded-circle me-3"></div>
                        <span class="truncate">Laravel Rest API</span>
                        <div class="h-px flex-1 border border-end border-dashed border-gray-300 mx-3 d-xl-none"></div>
                        <span class="fw-medium ms-xl-auto">31th</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: Calendar Side Menu -->
        <!-- BEGIN: Calendar Content -->
        <div class="g-col-12 g-col-xl-8 g-col-xxl-9">
            <div class="box p-5">
                <div class="full-calendar" id="calendar"></div>
            </div>
        </div>
        <!-- END: Calendar Content -->
    </div>
@endsection
