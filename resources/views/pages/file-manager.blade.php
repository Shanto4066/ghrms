@extends('../layout/' . $layout)

@section('subhead')
    <title>File Manager - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="grid columns-12 gap-6 mt-8">
        <div class="g-col-12 g-col-lg-3 g-col-xxl-2">
            <h2 class="intro-y fs-lg fw-medium me-auto mt-2">File Manager</h2>
            <!-- BEGIN: File Manager Menu -->
            <div class="intro-y box p-5 mt-6">
                <div class="mt-1">
                    <a href="" class="d-flex align-items-center px-3 py-2 rounded-2 bg-theme-1 text-white fw-medium">
                        <i class="w-4 h-4 me-2" data-feather="image"></i> Images
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-2">
                        <i class="w-4 h-4 me-2" data-feather="video"></i> Videos
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-2">
                        <i class="w-4 h-4 me-2" data-feather="file"></i> Documents
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-2">
                        <i class="w-4 h-4 me-2" data-feather="users"></i> Shared
                    </a>
                    <a href="" class="d-flex align-items-center px-3 py-2 mt-2 rounded-2">
                        <i class="w-4 h-4 me-2" data-feather="trash"></i> Trash
                    </a>
                </div>
                <div class="border-top border-gray-200 dark-border-dark-5 mt-4 pt-4">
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
            <!-- END: File Manager Menu -->
        </div>
        <div class="g-col-12 g-col-lg-9 g-col-xxl-10">
            <!-- BEGIN: File Manager Filter -->
            <div class="intro-y d-flex flex-column-reverse flex-sm-row align-items-center">
                <div class="w-full w-sm-auto position-relative me-auto mt-3 mt-sm-0">
                    <i class="w-4 h-4 position-absolute my-auto top-0 bottom-0 ms-3 start-0 z-10 text-gray-700 dark-text-gray-300" data-feather="search"></i>
                    <input type="text" class="form-control w-full w-sm-64 box px-10 text-gray-700 border-white dark-border-dark-3 dark-text-gray-300 placeholder-theme-13" placeholder="Search files">
                    <div class="inbox-filter dropdown position-absolute top-0 bottom-0 me-3 end-0 d-flex align-items-center">
                        <i class="dropdown-toggle w-4 h-4 cursor-pointer text-gray-700 dark-text-gray-300" role="button" aria-expanded="false" data-bs-toggle="dropdown" data-feather="chevron-down"></i>
                        <div class="inbox-filter__dropdown-menu dropdown-menu pt-2">
                            <div class="dropdown-content box p-5">
                                <div class="grid columns-12 gap-4 gap-y-3">
                                    <div class="g-col-6">
                                        <label for="input-filter-1" class="form-label fs-xs dark-text-gray-300">File Name</label>
                                        <input id="input-filter-1" type="text" class="form-control flex-1" placeholder="Type the file name">
                                    </div>
                                    <div class="g-col-6">
                                        <label for="input-filter-2" class="form-label fs-xs dark-text-gray-300">Shared With</label>
                                        <input id="input-filter-2" type="text" class="form-control flex-1" placeholder="example@gmail.com">
                                    </div>
                                    <div class="g-col-6">
                                        <label for="input-filter-3" class="form-label fs-xs dark-text-gray-300">Created At</label>
                                        <input id="input-filter-3" type="text" class="form-control flex-1" placeholder="Important Meeting">
                                    </div>
                                    <div class="g-col-6">
                                        <label for="input-filter-4" class="form-label fs-xs dark-text-gray-300">Size</label>
                                        <select id="input-filter-4" class="form-select flex-1">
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
                    <button class="btn btn-primary shadow-md me-2">Upload New Files</button>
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
                                        <i data-feather="file" class="w-4 h-4 me-2"></i> Share Files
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
            <!-- END: File Manager Filter -->
            <!-- BEGIN: Directory & Files -->
            <div class="intro-y grid columns-12 gap-3 gap-sm-6 mt-5">
                @foreach ($fakers as $faker)
                    <div class="intro-y g-col-6 g-col-sm-4 g-col-md-3 g-col-xxl-2">
                        <div class="file box rounded-2 px-5 pt-8 pb-5 px-3 px-sm-5 position-relative zoom-in">
                            <div class="position-absolute start-0 top-0 mt-3 ms-3">
                                <input class="form-check-input border border-gray-500 mt-0" type="checkbox">
                            </div>
                            @if ($faker['files'][0]['type'] == 'Empty Folder')
                                <a href="" class="w-3/5 file__icon file__icon--empty-directory mx-auto"></a>
                            @elseif ($faker['files'][0]['type'] == 'Folder')
                                <a href="" class="w-3/5 file__icon file__icon--directory mx-auto"></a>
                            @elseif ($faker['files'][0]['type'] == 'Image')
                                <a href="" class="w-3/5 file__icon file__icon--image mx-auto">
                                    <div class="file__icon--image__preview image-fit">
                                        <img alt="Rubick Bootstrap HTML Admin Template" src="{{ asset('dist/images/' . strtolower($faker['files'][0]['file_name'])) }}">
                                    </div>
                                </a>
                            @else
                                <a href="" class="w-3/5 file__icon file__icon--file mx-auto">
                                    <div class="file__icon__file-name">{{ $faker['files'][0]['type'] }}</div>
                                </a>
                            @endif
                            <a href="" class="d-block fw-medium mt-4 text-center truncate">{{ $faker['files'][0]['file_name'] }}</a>
                            <div class="text-gray-600 fs-xs text-center mt-0.5">{{ $faker['files'][0]['size'] }}</div>
                            <div class="position-absolute top-0 end-0 me-2 mt-2 dropdown ms-auto">
                                <a class="dropdown-toggle w-5 h-5 block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-vertical" class="w-5 h-5 text-gray-600"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="users" class="w-4 h-4 me-2"></i> Share File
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
                    </div>
                @endforeach
            </div>
            <!-- END: Directory & Files -->
            <!-- BEGIN: Pagination -->
            <div class="intro-y d-flex flex-wrap flex-sm-row flex-sm-nowrap align-items-center mt-6">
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
    </div>
@endsection
