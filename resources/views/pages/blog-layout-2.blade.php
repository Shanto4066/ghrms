@extends('../layout/' . $layout)

@section('subhead')
    <title>Blog - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Blog Layout</h2>
        <div class="w-full w-sm-auto d-flex mt-4 mt-sm-0">
            <button class="btn btn-primary shadow-md me-2">Add New Post</button>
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
                                <i data-feather="share-2" class="w-4 h-4 me-2"></i> Share Post
                            </a>
                        </li>
                        <li>
                            <a href="" class="dropdown-item">
                                <i data-feather="download" class="w-4 h-4 me-2"></i> Download Post
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="intro-y grid columns-12 gap-6 mt-5">
        <!-- BEGIN: Blog Layout -->
        @foreach (array_slice($fakers, 0, 6) as $faker)
            <div class="intro-y blog g-col-12 g-col-md-6 box">
                <div class="blog__preview image-fit">
                    <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-top-2" src="{{ asset('dist/images/' . $faker['images'][0]) }}">
                    <div class="position-absolute w-full d-flex align-items-center px-5 pt-6 z-10">
                        <div class="w-10 h-10 flex-none image-fit">
                            <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $faker['photos'][0]) }}">
                        </div>
                        <div class="ms-3 text-white me-auto">
                            <a href="" class="fw-medium">{{ $faker['users'][0]['name'] }}</a>
                            <div class="fs-xs mt-0.5">{{ $faker['formatted_times'][0] }}</div>
                        </div>
                        <div class="dropdown ms-3">
                            <a href="javascript:;" class="blog__action dropdown-toggle w-8 h-8 d-flex align-items-center justify-content-center rounded-circle" aria-expanded="false" data-bs-toggle="dropdown">
                                <i data-feather="more-vertical" class="w-4 h-4 text-white"></i>
                            </a>
                            <div class="dropdown-menu w-40">
                                <ul class="dropdown-content">
                                    <li>
                                        <a href="" class="dropdown-item">
                                            <i data-feather="edit-2" class="w-4 h-4 me-2"></i> Edit Post
                                        </a>
                                    </li>
                                    <li>
                                        <a href="" class="dropdown-item">
                                            <i data-feather="trash" class="w-4 h-4 me-2"></i> Delete Post
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 text-white px-5 pb-6 z-10">
                        <span class="blog__category px-2 py-1 rounded">{{ $faker['products'][0]['category'] }}</span>
                        <a href="" class="d-block fw-medium fs-xl mt-3">{{ $faker['news'][0]['title'] }}</a>
                    </div>
                </div>
                <div class="p-5 text-gray-700 dark-text-gray-600">{{ $faker['news'][0]['short_content'] }}</div>
                <div class="d-flex align-items-center px-5 py-3 border-top border-gray-200 dark-border-dark-5">
                    <a href="" class="intro-x w-8 h-8 d-flex align-items-center justify-content-center rounded-circle border border-gray-400 dark-border-dark-5 dark-bg-dark-5 dark-text-gray-300 text-gray-600 me-2 tooltip" title="Bookmark">
                        <i data-feather="bookmark" class="w-3 h-3"></i>
                    </a>
                    <div class="intro-x d-flex me-2">
                        <div class="intro-x w-8 h-8 image-fit">
                            <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle border border-white dark-border-dark-3 zoom-in tooltip" src="{{ asset('dist/images/' . $faker['photos'][0]) }}" title="{{ $faker['users'][0]['name'] }}">
                        </div>
                        <div class="intro-x w-8 h-8 image-fit ms-n4">
                            <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle border border-white dark-border-dark-3 zoom-in tooltip" src="{{ asset('dist/images/' . $faker['photos'][1]) }}" title="{{ $faker['users'][1]['name'] }}">
                        </div>
                        <div class="intro-x w-8 h-8 image-fit ms-n4">
                            <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle border border-white dark-border-dark-3 zoom-in tooltip" src="{{ asset('dist/images/' . $faker['photos'][2]) }}" title="{{ $faker['users'][2]['name'] }}">
                        </div>
                    </div>
                    <a href="" class="intro-x w-8 h-8 d-flex align-items-center justify-content-center rounded-circle bg-theme-14 dark-bg-dark-5 dark-text-gray-300 text-theme-10 ms-auto tooltip" title="Share">
                        <i data-feather="share-2" class="w-3 h-3"></i>
                    </a>
                    <a href="" class="intro-x w-8 h-8 d-flex align-items-center justify-content-center rounded-circle bg-theme-1 text-white ms-2 tooltip" title="Download PDF">
                        <i data-feather="share" class="w-3 h-3"></i>
                    </a>
                </div>
                <div class="px-5 pt-3 pb-5 border-top border-gray-200 dark-border-dark-5">
                    <div class="w-full d-flex text-gray-600 fs-xs fs-sm-sm">
                        <div class="me-2">
                            Comments: <span class="fw-medium">{{ $faker['totals'][0] }}</span>
                        </div>
                        <div class="me-2">
                            Views: <span class="fw-medium">{{ $faker['totals'][1] }}k</span>
                        </div>
                        <div class="ms-auto">
                            Likes: <span class="fw-medium">{{ $faker['totals'][2] }}k</span>
                        </div>
                    </div>
                    <div class="w-full d-flex align-items-center mt-3">
                        <div class="w-8 h-8 flex-none image-fit me-3">
                            <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $faker['photos'][0]) }}">
                        </div>
                        <div class="flex-1 position-relative text-gray-700 dark-text-gray-300">
                            <input type="text" class="form-control form-control-rounded border-transparent bg-gray-200 dark-bg-dark-2 pe-10 placeholder-theme-13" placeholder="Post a comment...">
                            <i data-feather="smile" class="w-4 h-4 position-absolute my-auto top-0 bottom-0 me-3 end-0"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <!-- END: Blog Layout -->
        <!-- BEGIN: Pagiantion -->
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
        <!-- END: Pagiantion -->
    </div>
@endsection
