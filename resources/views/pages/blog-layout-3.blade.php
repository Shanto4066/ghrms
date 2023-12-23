@extends('../layout/' . $layout)

@section('subhead')
    <title>Blog - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y news w-xl-3/5 p-5 box mt-8">
        <!-- BEGIN: Blog Layout -->
        <h2 class="intro-y fw-medium fs-xl fs-sm-2xl">{{ $fakers[0]['news'][0]['title'] }}</h2>
        <div class="intro-y text-gray-700 dark-text-gray-600 mt-3 fs-xs fs-sm-sm">
            {{ $fakers[0]['dates'][0] }} <span class="mx-1">•</span> <a class="text-theme-1 dark-text-theme-10" href="">{{ $fakers[0]['products'][0]['category'] }}</a> <span class="mx-1">•</span> 7 Min read
        </div>
        <div class="intro-y mt-6">
            <div class="news__preview image-fit">
                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-2" src="{{ asset('dist/images/' . $fakers[0]['images'][0]) }}">
            </div>
        </div>
        <div class="intro-y d-flex position-relative pt-16 pt-sm-6 align-items-center pb-6">
            <a href="" class="intro-x w-8 h-8 w-sm-10 h-sm-10 d-flex flex-none align-items-center justify-content-center rounded-circle border border-gray-400 dark-border-dark-5 dark-bg-dark-5 dark-text-gray-300 text-gray-600 me-3 tooltip" title="Bookmark">
                <i data-feather="bookmark" class="w-3 h-3"></i>
            </a>
            <div class="intro-x d-flex me-3">
                <div class="intro-x w-8 h-8 w-sm-10 h-sm-10 image-fit">
                    <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle border border-white dark-border-dark-3 zoom-in tooltip" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}" title="{{ $fakers[0]['users'][0]['name'] }}">
                </div>
                <div class="intro-x w-8 h-8 w-sm-10 h-sm-10 image-fit ms-n4">
                    <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle border border-white dark-border-dark-3 zoom-in tooltip" src="{{ asset('dist/images/' . $fakers[0]['photos'][1]) }}" title="{{ $fakers[0]['users'][1]['name'] }}">
                </div>
                <div class="intro-x w-8 h-8 w-sm-10 h-sm-10 image-fit ms-n4">
                    <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle border border-white dark-border-dark-3 zoom-in tooltip" src="{{ asset('dist/images/' . $fakers[0]['photos'][2]) }}" title="{{ $fakers[0]['users'][2]['name'] }}">
                </div>
            </div>
            <div class="position-absolute position-sm-relative mt-n12 mt-sm-0 w-full d-flex text-gray-700 dark-text-gray-600 fs-xs fs-sm-sm">
                <div class="intro-x me-1 me-sm-3">
                    Comments: <span class="fw-medium">{{ $fakers[0]['totals'][0] }}</span>
                </div>
                <div class="intro-x me-1 me-sm-3">
                    Views: <span class="fw-medium">{{ $fakers[0]['totals'][1] }}k</span>
                </div>
                <div class="intro-x me-sm-3 ms-auto">
                    Likes: <span class="fw-medium">{{ $fakers[0]['totals'][2] }}k</span>
                </div>
            </div>
            <a href="" class="intro-x w-8 h-8 w-sm-10 h-sm-10 d-flex flex-none align-items-center justify-content-center rounded-circle bg-theme-14 dark-bg-dark-5 dark-text-gray-300 text-theme-10 ms-auto ms-sm-0 tooltip" title="Share">
                <i data-feather="share-2" class="w-3 h-3"></i>
            </a>
            <a href="" class="intro-x w-8 h-8 w-sm-10 h-sm-10 d-flex flex-none align-items-center justify-content-center rounded-circle bg-theme-1 text-white ms-3 tooltip" title="Download PDF">
                <i data-feather="share" class="w-3 h-3"></i>
            </a>
        </div>
        <div class="intro-y text-justify lh-lg">
            <p class="mb-5">{{ $fakers[1]['news'][0]['content'] }}</p>
            <p class="mb-5">{{ $fakers[2]['news'][0]['content'] }}</p>
            <p>{{ $fakers[3]['news'][0]['content'] }}</p>
        </div>
        <div class="intro-y d-flex fs-xs fs-sm-sm flex-column flex-sm-row align-items-center mt-5 pt-5 border-top border-gray-200 dark-border-dark-5">
            <div class="d-flex align-items-center">
                <div class="w-12 h-12 flex-none image-fit">
                    <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                </div>
                <div class="ms-3 me-auto">
                    <a href="" class="fw-medium">{{ $fakers[0]['users'][0]['name'] }}</a>, Author
                    <div class="text-gray-600">Senior Frontend Engineer</div>
                </div>
            </div>
            <div class="d-flex align-items-center text-gray-700 dark-text-gray-600 ms-sm-auto mt-5 mt-sm-0">
                Share this post:
                <a href="" class="w-8 h-8 w-sm-10 h-sm-10 rounded-circle d-flex align-items-center justify-content-center border dark-border-dark-5 ms-2 text-gray-500 zoom-in tooltip" title="Facebook">
                    <i class="w-3 h-3 fill-current" data-feather="facebook"></i>
                </a>
                <a href="" class="w-8 h-8 w-sm-10 h-sm-10 rounded-circle d-flex align-items-center justify-content-center border dark-border-dark-5 ms-2 text-gray-500 zoom-in tooltip" title="Twitter">
                    <i class="w-3 h-3 fill-current" data-feather="twitter"></i>
                </a>
                <a href="" class="w-8 h-8 w-sm-10 h-sm-10 rounded-circle d-flex align-items-center justify-content-center border dark-border-dark-5 ms-2 text-gray-500 zoom-in tooltip" title="Linked In">
                    <i class="w-3 h-3 fill-current" data-feather="linkedin"></i>
                </a>
            </div>
        </div>
        <!-- END: Blog Layout -->
        <!-- BEGIN: Comments -->
        <div class="intro-y mt-5 pt-5 border-top border-gray-200 dark-border-dark-5">
            <div class="fs-base fs-sm-lg fw-medium">2 Responses</div>
            <div class="news__input position-relative mt-5">
                <i data-feather="message-circle" class="w-5 h-5 position-absolute my-auto top-0 bottom-0 ms-6 start-0 text-gray-600"></i>
                <textarea class="form-control border-transparent bg-gray-200 dark-bg-dark-2 ps-16 py-6 placeholder-theme-13 resize-none" rows="1" placeholder="Post a comment..."></textarea>
            </div>
        </div>
        <div class="intro-y mt-5 pb-10">
            <div class="pt-5">
                <div class="d-flex">
                    <div class="w-10 h-10 w-sm-12 h-sm-12 flex-none image-fit">
                        <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                    </div>
                    <div class="ms-3 flex-1">
                        <div class="d-flex align-items-center">
                            <a href="" class="fw-medium">{{ $fakers[0]['users'][0]['name'] }}</a>
                            <a href="" class="ms-auto fs-xs text-gray-600">Reply</a>
                        </div>
                        <div class="text-gray-600 fs-xs fs-sm-sm">{{ $fakers[0]['formatted_times'][0] }}</div>
                        <div class="mt-2">{{ $fakers[0]['news'][0]['short_content'] }}</div>
                    </div>
                </div>
            </div>
            <div class="mt-5 pt-5 border-top border-gray-200 dark-border-dark-5">
                <div class="d-flex">
                    <div class="w-10 h-10 w-sm-12 h-sm-12 flex-none image-fit">
                        <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[0]['photos'][1]) }}">
                    </div>
                    <div class="ms-3 flex-1">
                        <div class="d-flex align-items-center">
                            <a href="" class="fw-medium">{{ $fakers[0]['users'][1]['name'] }}</a>
                            <a href="" class="ms-auto fs-xs text-gray-600">Reply</a>
                        </div>
                        <div class="text-gray-600 fs-xs fs-sm-sm">{{ $fakers[1]['formatted_times'][0] }}</div>
                        <div class="mt-2">{{ $fakers[1]['news'][0]['short_content'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: Comments -->
    </div>
@endsection
