@extends('../layout/' . $layout)

@section('subhead')
    <title>Users Layout - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <h2 class="intro-y fs-lg fw-medium mt-10">Users Layout</h2>
    <div class="grid columns-12 gap-6 mt-5">
        <div class="intro-y g-col-12 d-flex flex-wrap flex-sm-nowrap align-items-center mt-2">
            <button class="btn btn-primary shadow-md me-2">Add New User</button>
            <div class="dropdown">
                <button class="dropdown-toggle btn px-2 box text-gray-700 dark-text-gray-300" aria-expanded="false" data-bs-toggle="dropdown">
                    <span class="w-5 h-5 d-flex align-items-center justify-content-center">
                        <i class="w-4 h-4" data-feather="plus"></i>
                    </span>
                </button>
                <div class="dropdown-menu w-40">
                    <div class="dropdown-content">
                        <a href="" class="dropdown-item">
                            <i data-feather="users" class="w-4 h-4 me-2"></i> Add Group
                        </a>
                        <a href="" class="dropdown-item">
                            <i data-feather="message-circle" class="w-4 h-4 me-2"></i> Send Message
                        </a>
                    </div>
                </div>
            </div>
            <div class="d-none d-md-block mx-auto text-gray-600">Showing 1 to 10 of 150 entries</div>
            <div class="w-full w-sm-auto mt-3 mt-sm-0 ms-sm-auto ms-md-0">
                <div class="w-56 position-relative text-gray-700 dark-text-gray-300">
                    <input type="text" class="form-control w-56 box border-white dark-border-dark-3 pe-10 placeholder-theme-13" placeholder="Search...">
                    <i class="w-4 h-4 position-absolute my-auto top-0 bottom-0 me-3 end-0" data-feather="search"></i>
                </div>
            </div>
        </div>
        <!-- BEGIN: Users Layout -->
        @foreach (array_slice($fakers, 0, 9) as $faker)
            <div class="intro-y g-col-12 g-col-md-6 g-col-lg-4">
                <div class="box">
                    <div class="d-flex align-items-start px-5 pt-5">
                        <div class="w-full d-flex flex-column flex-lg-row align-items-center">
                            <div class="w-16 h-16 image-fit">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $faker['photos'][0]) }}">
                            </div>
                            <div class="ms-lg-4 text-center text-lg-start mt-3 mt-lg-0">
                                <a href="" class="fw-medium">{{ $faker['users'][0]['name'] }}</a>
                                <div class="text-gray-600 fs-xs mt-0.5">{{ $faker['jobs'][0] }}</div>
                            </div>
                        </div>
                        <div class="position-absolute end-0 top-0 me-5 mt-3 dropdown">
                            <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                            </a>
                            <div class="dropdown-menu w-40">
                                <ul class="dropdown-content">
                                    <li>
                                        <a href="" class="dropdown-item">
                                            <i data-feather="edit-2" class="w-4 h-4 me-2"></i> Edit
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
                    <div class="text-center text-lg-start p-5">
                        <div>{{ $faker['news'][0]['short_content'] }}</div>
                        <div class="d-flex align-items-center justify-content-center justify-content-lg-start text-gray-600 mt-5">
                            <i data-feather="mail" class="w-3 h-3 me-2"></i> {{ $faker['users'][0]['email'] }}
                        </div>
                        <div class="d-flex align-items-center justify-content-center justify-content-lg-start text-gray-600 mt-1">
                            <i data-feather="instagram" class="w-3 h-3 me-2"></i> {{ $faker['users'][0]['name'] }}
                        </div>
                    </div>
                    <div class="text-center text-lg-end p-5 border-top border-gray-200 dark-border-dark-5">
                        <button class="btn btn-primary py-1 px-2 me-2">Message</button>
                        <button class="btn btn-outline-secondary py-1 px-2">Profile</button>
                    </div>
                </div>
            </div>
        @endforeach
        <!-- END: Users Layout -->
        <!-- BEGIN: Pagination -->
        <div class="intro-y g-col-12 d-flex flex-wrap flex-sm-row flex-sm-nowrap align-items-center">
            <nav class="w-full w-sm-auto me-sm-auto">
                <ul class="pagination">
                    <li class="page-item">
                        <a class="page-link" href="#">
                            <i class="w-4 h-4" data-feather="chevrons-left"></i>
                        </a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">
                            <i class="w-4 h-4" data-feather="chevron-left"></i>
                        </a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">...</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">1</a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link" href="#">2</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">3</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">...</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">
                            <i class="w-4 h-4" data-feather="chevron-right"></i>
                        </a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">
                            <i class="w-4 h-4" data-feather="chevrons-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
            <select class="w-20 form-select box mt-3 mt-sm-0">
                <option>10</option>
                <option>25</option>
                <option>35</option>
                <option>50</option>
            </select>
        </div>
        <!-- END: Pagination -->
    </div>
@endsection
