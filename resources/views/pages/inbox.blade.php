@extends('../layout/' . $layout)

@section('subhead')
    <title>Inbox - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="grid columns-12 gap-6 mt-8">
        <div class="g-col-12 g-col-lg-3 g-col-xxl-2">
            <h2 class="intro-y fs-lg fw-medium me-auto mt-2">Inbox</h2>
            <!-- BEGIN: Inbox Menu -->
            <div class="intro-y box bg-theme-1 p-5 mt-6">
                <button type="button" class="btn text-gray-700 dark-text-gray-300 w-full bg-white dark-bg-theme-1 mt-1">
                    <i class="w-4 h-4 me-2" data-feather="edit-3"></i> Compose
                </button>
                <div class="border-top border-theme-3 dark-border-dark-5 mt-6 pt-6 text-white">
                    <a href="" class="d-flex align-items-center px-3 py-2 rounded-2 bg-theme-20 dark-bg-dark-1 fw-medium">
                        <i class="w-4 h-4 me-2" data-feather="mail"></i> Inbox
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-md">
                        <i class="w-4 h-4 me-2" data-feather="star"></i> Marked
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-md">
                        <i class="w-4 h-4 me-2" data-feather="inbox"></i> Draft
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-md">
                        <i class="w-4 h-4 me-2" data-feather="send"></i> Sent
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-md">
                        <i class="w-4 h-4 me-2" data-feather="trash"></i> Trash
                    </a>
                </div>
                <div class="border-top border-theme-3 dark-border-dark-5 mt-4 pt-4 text-white">
                    <a href="" class="d-flex align-items-center px-3 py-2 truncate">
                        <div class="w-2 h-2 bg-theme-11 rounded-circle me-3"></div> Custom Work
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-2 truncate">
                        <div class="w-2 h-2 bg-theme-9 rounded-circle me-3"></div> Important Meetings
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-2 truncate">
                        <div class="w-2 h-2 bg-theme-12 rounded-circle me-3"></div> Work
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-2 truncate">
                        <div class="w-2 h-2 bg-theme-11 rounded-circle me-3"></div> Design
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-2 truncate">
                        <div class="w-2 h-2 bg-theme-6 rounded-circle me-3"></div> Next Week
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-2 truncate">
                        <i class="w-4 h-4 me-2" data-feather="plus"></i> Add New Label
                    </a>
                </div>
            </div>
            <!-- END: Inbox Menu -->
        </div>
        <div class="g-col-12 g-col-lg-9 g-col-xxl-10">
            <!-- BEGIN: Inbox Filter -->
            <div class="intro-y d-flex flex-column-reverse flex-sm-row align-items-center">
                <div class="w-full w-sm-auto position-relative me-auto mt-3 mt-sm-0">
                    <i class="w-4 h-4 position-absolute my-auto top-0 bottom-0 ms-3 start-0 z-10 text-gray-700 dark-text-gray-300" data-feather="search"></i>
                    <input type="text" class="form-control w-full w-sm-64 box px-10 text-gray-700 border-white dark-border-dark-3 dark-text-gray-300 placeholder-theme-13" placeholder="Search mail">
                    <div class="inbox-filter dropdown position-absolute top-0 bottom-0 me-3 end-0 d-flex align-items-center">
                        <i class="dropdown-toggle w-4 h-4 cursor-pointer text-gray-700 dark-text-gray-300" role="button" aria-expanded="false" data-bs-toggle="dropdown" data-feather="chevron-down"></i>
                        <div class="inbox-filter__dropdown-menu dropdown-menu pt-2">
                            <div class="dropdown-content box p-5">
                                <div class="grid columns-12 gap-4 gap-y-3">
                                    <div class="g-col-6">
                                        <label for="input-filter-1" class="form-label fs-xs dark-text-gray-300">From</label>
                                        <input id="input-filter-1" type="text" class="form-control flex-1" placeholder="example@gmail.com">
                                    </div>
                                    <div class="g-col-6">
                                        <label for="input-filter-2" class="form-label fs-xs dark-text-gray-300">To</label>
                                        <input id="input-filter-2" type="text" class="form-control flex-1" placeholder="example@gmail.com">
                                    </div>
                                    <div class="g-col-6">
                                        <label for="input-filter-3" class="form-label fs-xs dark-text-gray-300">Subject</label>
                                        <input id="input-filter-3" type="text" class="form-control flex-1" placeholder="Important Meeting">
                                    </div>
                                    <div class="g-col-6">
                                        <label for="input-filter-4" class="form-label fs-xs dark-text-gray-300">Has the Words</label>
                                        <input id="input-filter-4" type="text" class="form-control flex-1" placeholder="Job, Work, Documentation">
                                    </div>
                                    <div class="g-col-6">
                                        <label for="input-filter-5" class="form-label fs-xs dark-text-gray-300">Doesn't Have</label>
                                        <input id="input-filter-5" type="text" class="form-control flex-1" placeholder="Job, Work, Documentation">
                                    </div>
                                    <div class="g-col-6">
                                        <label for="input-filter-6" class="form-label fs-xs dark-text-gray-300">Size</label>
                                        <select id="input-filter-6" class="form-select flex-1">
                                            <option>10</option>
                                            <option>25</option>
                                            <option>35</option>
                                            <option>50</option>
                                        </select>
                                    </div>
                                    <div class="g-col-12 d-flex align-items-center mt-3">
                                        <button class="btn btn-secondary w-32 ms-auto">Create Filter</button>
                                        <button class="btn btn-primary w-32 ms-2">Search</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full w-sm-auto d-flex">
                    <button class="btn btn-primary shadow-2 me-2">Start a Video Call</button>
                    <div class="dropdown">
                        <button class="dropdown-toggle btn px-2 box text-gray-700 dark-text-gray-300" aria-expanded="false" data-bs-toggle="dropdown">
                            <span class="w-5 h-5 d-flex align-items-center justify-content-center">
                                <i class="w-4 h-4" data-feather="plus"></i>
                            </span>
                        </button>
                        <div class="dropdown-menu w-40">
                            <ul class="dropdown-content">
                                <li>
                                    <a href="" class="dropdown-item">
                                        <i data-feather="user" class="w-4 h-4 me-2"></i> Contacts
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
            <!-- END: Inbox Filter -->
            <!-- BEGIN: Inbox Content -->
            <div class="intro-y inbox box mt-5">
                <div class="p-5 d-flex flex-column-reverse flex-sm-row text-gray-600 border-bottom border-gray-200 dark-border-dark-1">
                    <div class="d-flex align-items-center mt-3 mt-sm-0 border-top border-sm-0 border-gray-200 pt-5 pt-sm-0 mt-5 mt-sm-0 mx-n5 mx-sm-0 px-5 px-sm-0">
                        <input class="form-check-input me-0 mt-0" type="checkbox">
                        <div class="dropdown ms-1">
                            <a class="dropdown-toggle w-5 h-5 d-block dark-text-gray-300" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                <i data-feather="chevron-down" class="w-5 h-5"></i>
                            </a>
                            <div class="dropdown-menu w-32">
                                <ul class="dropdown-content">
                                    <li>
                                        <a href="" class="dropdown-item">All</a>
                                    </li>
                                    <li>
                                        <a href="" class="dropdown-item">None</a>
                                    </li>
                                    <li>
                                        <a href="" class="dropdown-item">Read</a>
                                    </li>
                                    <li>
                                        <a href="" class="dropdown-item">Unread</a>
                                    </li>
                                    <li>
                                        <a href="" class="dropdown-item">Starred</a>
                                    </li>
                                    <li>
                                        <a href="" class="dropdown-item">Unstarred</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <a href="javascript:;" class="w-5 h-5 ms-5 d-flex align-items-center justify-content-center dark-text-gray-300">
                            <i class="w-4 h-4" data-feather="refresh-cw"></i>
                        </a>
                        <a href="javascript:;" class="w-5 h-5 ms-5 d-flex align-items-center justify-content-center dark-text-gray-300">
                            <i class="w-4 h-4" data-feather="more-horizontal"></i>
                        </a>
                    </div>
                    <div class="d-flex align-items-center ms-sm-auto">
                        <div class="dark-text-gray-300">1 - 50 of 5,238</div>
                        <a href="javascript:;" class="w-5 h-5 ms-5 d-flex align-items-center justify-content-center dark-text-gray-300">
                            <i class="w-4 h-4" data-feather="chevron-left"></i>
                        </a>
                        <a href="javascript:;" class="w-5 h-5 ms-5 d-flex align-items-center justify-content-center dark-text-gray-300">
                            <i class="w-4 h-4" data-feather="chevron-right"></i>
                        </a>
                        <a href="javascript:;" class="w-5 h-5 ms-5 d-flex align-items-center justify-content-center dark-text-gray-300">
                            <i class="w-4 h-4" data-feather="settings"></i>
                        </a>
                    </div>
                </div>
                <div class="overflow-x-auto overflow-x-sm-visible">
                    @foreach ($fakers as $faker)
                        <div class="intro-y">
                            <div class="inbox__item{{ $faker['true_false'][0] ? ' inbox__item--active' : '' }} d-inline-block d-sm-block text-gray-700 dark-text-gray-500 bg-gray-100 dark-bg-dark-1 border-bottom border-gray-200 dark-border-dark-1">
                                <div class="d-flex px-5 py-3">
                                    <div class="w-72 flex-none d-flex align-items-center me-5">
                                        <input class="form-check-input flex-none me-0 mt-0" type="checkbox" {{ !$faker['true_false'][0] ? 'checked' : '' }}>
                                        <a href="javascript:;" class="w-5 h-5 flex-none ms-4 d-flex align-items-center justify-content-center text-gray-500">
                                            <i class="w-4 h-4" data-feather="star"></i>
                                        </a>
                                        <a href="javascript:;" class="w-5 h-5 flex-none ms-2 d-flex align-items-center justify-content-center text-gray-500">
                                            <i class="w-4 h-4" data-feather="bookmark"></i>
                                        </a>
                                        <div class="w-6 h-6 flex-none image-fit position-relative ms-5">
                                            <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $faker['photos'][0]) }}">
                                        </div>
                                        <div class="inbox__item--sender truncate ms-3">{{ $faker['users'][0]['name'] }}</div>
                                    </div>
                                    <div class="w-64 w-sm-auto truncate">
                                        <span class="inbox__item--highlight">{{ $faker['news'][0]['super_short_content'] }}</span> {{ $faker['news'][0]['short_content'] }}
                                    </div>
                                    <div class="inbox__item--time text-nowrap ms-auto ps-10">{{ $faker['times'][0] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="p-5 d-flex flex-column flex-sm-row align-items-center text-center text-sm-start text-gray-600">
                    <div class="dark-text-gray-300">4.41 GB (25%) of 17 GB used Manage</div>
                    <div class="ms-sm-auto mt-2 mt-sm-0 dark-text-gray-300">Last account activity: 36 minutes ago</div>
                </div>
            </div>
            <!-- END: Inbox Content -->
        </div>
    </div>
@endsection
