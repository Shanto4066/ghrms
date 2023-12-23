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
        @foreach (array_slice($fakers, 0, 10) as $faker)
            <div class="intro-y g-col-12 g-col-md-6">
                <div class="box">
                    <div class="d-flex flex-column flex-lg-row align-items-center p-5 border-bottom border-gray-200 dark-border-dark-5">
                        <div class="w-24 h-24 w-lg-12 h-lg-12 image-fit me-lg-1">
                            <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $faker['photos'][0]) }}">
                        </div>
                        <div class="ms-lg-2 me-lg-auto text-center text-lg-start mt-3 mt-lg-0">
                            <a href="" class="fw-medium">{{ $faker['users'][0]['name'] }}</a>
                            <div class="text-gray-600 fs-xs mt-0.5">{{ $faker['jobs'][0] }}</div>
                        </div>
                        <div class="d-flex ms-n2 ms-lg-0 justify-content-lg-end mt-3 mt-lg-0">
                            <a href="" class="w-8 h-8 rounded-circle d-flex align-items-center justify-content-center border dark-border-dark-5 ms-2 text-gray-500 zoom-in tooltip" title="Facebook">
                                <i class="w-3 h-3 fill-current" data-feather="facebook"></i>
                            </a>
                            <a href="" class="w-8 h-8 rounded-circle d-flex align-items-center justify-content-center border dark-border-dark-5 ms-2 text-gray-500 zoom-in tooltip" title="Twitter">
                                <i class="w-3 h-3 fill-current" data-feather="twitter"></i>
                            </a>
                            <a href="" class="w-8 h-8 rounded-circle d-flex align-items-center justify-content-center border dark-border-dark-5 ms-2 text-gray-500 zoom-in tooltip" title="Linked In">
                                <i class="w-3 h-3 fill-current" data-feather="linkedin"></i>
                            </a>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap flex-lg-nowrap align-items-center justify-content-center p-5">
                        <div class="w-full w-lg-1/2 mb-4 mb-lg-0 me-auto">
                            <div class="d-flex text-gray-600 fs-xs">
                                <div class="me-auto">Progress</div>
                                <div>20%</div>
                            </div>
                            <div class="progress h-1 mt-2">
                                <div class="progress-bar w-1/4 bg-theme-1" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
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
