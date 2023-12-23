@extends('../layout/' . $layout)

@section('subhead')
    <title>Chat - Rubick - Bootstrap HTML Admin Template</title>
@endsection

@section('subcontent')
    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mt-8">
        <h2 class="fs-lg fw-medium me-auto">Chat</h2>
        <div class="w-full w-sm-auto d-flex mt-4 mt-sm-0">
            <button class="btn btn-primary shadow-md me-2">Start New Chat</button>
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
                                <i data-feather="users" class="w-4 h-4 me-2"></i> Create Group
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
    <div class="intro-y chat grid columns-12 gap-5 mt-5">
        <!-- BEGIN: Chat Side Menu -->
        <div class="g-col-12 g-col-lg-4 g-col-xxl-3">
            <div class="intro-y pe-1">
                <div class="box p-2">
                    <ul class="chat__tabs nav nav-pills rounded-2" role="tablist">
                        <li id="chats-tab" class="nav-item flex-1" role="presentation">
                            <button class="nav-link w-full pt-2 pb-2.5 active" data-bs-toggle="pill" data-bs-target="#chats" type="button" role="tab" aria-controls="chats-tab" aria-selected="true">Chats</button>
                        </li>
                        <li id="friends-tab" class="nav-item flex-1" role="presentation">
                            <button class="nav-link w-full pt-2 pb-2.5" data-bs-toggle="pill" data-bs-target="#friends" type="button" role="tab" aria-controls="friends-tab" aria-selected="false">Friends</button>
                        </li>
                        <li id="profile-tab" class="nav-item flex-1" role="presentation">
                            <button class="nav-link w-full pt-2 pb-2.5" data-bs-toggle="pill" data-bs-target="#profile" type="button" role="tab" aria-controls="profile-tab" aria-selected="false">Profile</button>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="tab-content mt-5">
                <div class="tab-pane fade show active" id="chats" role="tabpanel" aria-labelledby="chats-tab">
                    <div class="pe-1">
                        <div class="box px-5 pt-5 pb-5 pb-lg-0 mt-5">
                            <div class="position-relative text-gray-700 dark-text-gray-300">
                                <input type="text" class="form-control py-3 px-4 border-transparent bg-gray-200 dark-bg-dark-2 pe-10 placeholder-theme-13" placeholder="Search for messages or users...">
                                <i class="w-4 h-4 position-absolute my-auto top-0 bottom-0 me-3 end-0" data-feather="search"></i>
                            </div>
                            <div class="overflow-x-auto scrollbar-hidden">
                                <div class="d-flex mt-5">
                                    @foreach (array_slice($fakers, 0, 10) as $faker)
                                        <a href="" class="w-10 me-4 cursor-pointer">
                                            <div class="w-10 h-10 flex-none image-fit rounded-circle">
                                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $faker['photos'][0]) }}">
                                                <div class="w-3 h-3 bg-theme-9 position-absolute end-0 bottom-0 rounded-circle border-2 border-white dark-border-dark-3"></div>
                                            </div>
                                            <div class="fs-xs text-gray-600 truncate text-center mt-2">{{ $faker['users'][0]['name'] }}</div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="chat__chat-list overflow-y-auto scrollbar-hidden pe-1 pt-1 mt-4">
                        @foreach (array_slice($fakers, 0, 10) as $key => $faker)
                            <div class="intro-x cursor-pointer box position-relative d-flex align-items-center p-5 {{ $key ? 'mt-5' : '' }}">
                                <div class="w-12 h-12 flex-none image-fit me-1">
                                    <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $faker['photos'][0]) }}">
                                    <div class="w-3 h-3 bg-theme-9 position-absolute end-0 bottom-0 rounded-circle border-2 border-white dark-border-dark-3"></div>
                                </div>
                                <div class="ms-2 overflow-hidden">
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:;" class="fw-medium">{{ $faker['users'][0]['name'] }}</a>
                                        <div class="fs-xs text-gray-500 ms-auto">{{ $faker['times'][0] }}</div>
                                    </div>
                                    <div class="w-full truncate text-gray-600 mt-0.5">{{ $faker['news'][0]['short_content'] }}</div>
                                </div>
                                @if ($faker['true_false'][0])
                                    <div class="w-5 h-5 d-flex align-items-center justify-content-center position-absolute top-0 end-0 fs-xs text-white rounded-pill bg-theme-1 fw-medium mt-n1 me-n1">{{ $faker['notification_count'] }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="tab-pane fade" id="friends" role="tabpanel" aria-labelledby="friends-tab">
                    <div class="pe-1">
                        <div class="box p-5 mt-5">
                            <div class="position-relative text-gray-700 dark-text-gray-300">
                                <input type="text" class="form-control py-3 px-4 border-transparent bg-gray-200 dark-bg-dark-2 pe-10 placeholder-theme-13" placeholder="Search for messages or users...">
                                <i class="w-4 h-4 position-absolute my-auto top-0 bottom-0 me-3 end-0" data-feather="search"></i>
                            </div>
                            <button type="button" class="btn btn-primary w-full mt-3">Invite Friends</button>
                        </div>
                    </div>
                    <div class="chat__user-list overflow-y-auto scrollbar-hidden pe-1 pt-1">
                        <div class="mt-4 text-gray-600">A</div>
                        <div class="cursor-pointer box position-relative d-flex align-items-center p-5 mt-5">
                            <div class="w-12 h-12 flex-none image-fit me-1">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                                <div class="w-3 h-3 bg-theme-9 position-absolute end-0 bottom-0 rounded-circle border-2 border-white dark-border-dark-3"></div>
                            </div>
                            <div class="ms-2 overflow-hidden">
                                <div class="d-flex align-items-center">
                                    <a href="" class="fw-medium">{{ $fakers[0]['users'][0]['name'] }}</a>
                                </div>
                                <div class="w-full truncate text-gray-600 mt-0.5">Last seen 2 hours ago</div>
                            </div>
                            <div class="dropdown ms-auto">
                                <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="share-2" class="w-4 h-4 me-2"></i> Share Contact
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="copy" class="w-4 h-4 me-2"></i> Copy Contact
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="cursor-pointer box position-relative d-flex align-items-center p-5 mt-5">
                            <div class="w-12 h-12 flex-none image-fit me-1">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[1]['photos'][0]) }}">
                                <div class="w-3 h-3 bg-theme-9 position-absolute end-0 bottom-0 rounded-circle border-2 border-white dark-border-dark-3"></div>
                            </div>
                            <div class="ms-2 overflow-hidden">
                                <div class="d-flex align-items-center">
                                    <a href="" class="fw-medium">{{ $fakers[1]['users'][0]['name'] }}</a>
                                </div>
                                <div class="w-full truncate text-gray-600 mt-0.5">Last seen 2 hours ago</div>
                            </div>
                            <div class="dropdown ms-auto">
                                <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="share-2" class="w-4 h-4 me-2"></i> Share Contact
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="copy" class="w-4 h-4 me-2"></i> Copy Contact
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 text-gray-600">B</div>
                        <div class="cursor-pointer box position-relative d-flex align-items-center p-5 mt-5">
                            <div class="w-12 h-12 flex-none image-fit me-1">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[2]['photos'][0]) }}">
                                <div class="w-3 h-3 bg-theme-9 position-absolute end-0 bottom-0 rounded-circle border-2 border-white dark-border-dark-3"></div>
                            </div>
                            <div class="ms-2 overflow-hidden">
                                <div class="d-flex align-items-center">
                                    <a href="" class="fw-medium">{{ $fakers[2]['users'][0]['name'] }}</a>
                                </div>
                                <div class="w-full truncate text-gray-600 mt-0.5">Last seen 2 hours ago</div>
                            </div>
                            <div class="dropdown ms-auto">
                                <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="share-2" class="w-4 h-4 me-2"></i> Share Contact
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="copy" class="w-4 h-4 me-2"></i> Copy Contact
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="cursor-pointer box position-relative d-flex align-items-center p-5 mt-5">
                            <div class="w-12 h-12 flex-none image-fit me-1">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[3]['photos'][0]) }}">
                                <div class="w-3 h-3 bg-theme-9 position-absolute end-0 bottom-0 rounded-circle border-2 border-white dark-border-dark-3"></div>
                            </div>
                            <div class="ms-2 overflow-hidden">
                                <div class="d-flex align-items-center">
                                    <a href="" class="fw-medium">{{ $fakers[3]['users'][0]['name'] }}</a>
                                </div>
                                <div class="w-full truncate text-gray-600 mt-0.5">Last seen 2 hours ago</div>
                            </div>
                            <div class="dropdown ms-auto">
                                <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-300"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="share-2" class="w-4 h-4 me-2"></i> Share Contact
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="copy" class="w-4 h-4 me-2"></i> Copy Contact
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="cursor-pointer box position-relative d-flex align-items-center p-5 mt-5">
                            <div class="w-12 h-12 flex-none image-fit me-1">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[4]['photos'][0]) }}">
                                <div class="w-3 h-3 bg-theme-9 position-absolute end-0 bottom-0 rounded-circle border-2 border-white dark-border-dark-3"></div>
                            </div>
                            <div class="ms-2 overflow-hidden">
                                <div class="d-flex align-items-center">
                                    <a href="" class="fw-medium">{{ $fakers[4]['users'][0]['name'] }}</a>
                                </div>
                                <div class="w-full truncate text-gray-600 mt-0.5">Last seen 2 hours ago</div>
                            </div>
                            <div class="dropdown ms-auto">
                                <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-horizontal" class="w-5 h-5 text-gray-700 dark-text-gray-300"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="share-2" class="w-4 h-4 me-2"></i> Share Contact
                                            </a>
                                        </li>
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="copy" class="w-4 h-4 me-2"></i> Copy Contact
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                    <div class="pe-1">
                        <div class="box px-5 py-10 mt-5">
                            <div class="w-20 h-20 flex-none image-fit rounded-circle overflow-hidden mx-auto">
                                <img alt="Rubick Bootstrap HTML Admin Template" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                            </div>
                            <div class="text-center mt-3">
                                <div class="fw-medium fs-lg">{{ $fakers[0]['users'][0]['name'] }}</div>
                                <div class="text-gray-600 mt-1">Bootstrap HTML Admin Template</div>
                            </div>
                        </div>
                        <div class="box p-5 mt-5">
                            <div class="d-flex align-items-center border-bottom border-gray-200 dark-border-dark-5 pb-5">
                                <div>
                                    <div class="text-gray-600">Country</div>
                                    <div class="mt-1">New York City, USA</div>
                                </div>
                                <i data-feather="globe" class="w-4 h-4 text-gray-600 ms-auto"></i>
                            </div>
                            <div class="d-flex align-items-center border-bottom border-gray-200 dark-border-dark-5 py-5">
                                <div>
                                    <div class="text-gray-600">Phone</div>
                                    <div class="mt-1">+32 19 23 62 24 34</div>
                                </div>
                                <i data-feather="mic" class="w-4 h-4 text-gray-600 ms-auto"></i>
                            </div>
                            <div class="d-flex align-items-center border-bottom border-gray-200 dark-border-dark-5 py-5">
                                <div>
                                    <div class="text-gray-600">Email</div>
                                    <div class="mt-1">{{ $fakers[0]['users'][0]['email'] }}</div>
                                </div>
                                <i data-feather="mail" class="w-4 h-4 text-gray-600 ms-auto"></i>
                            </div>
                            <div class="d-flex align-items-center pt-5">
                                <div>
                                    <div class="text-gray-600">Joined Date</div>
                                    <div class="mt-1">{{ $fakers[0]['dates'][0] }}</div>
                                </div>
                                <i data-feather="clock" class="w-4 h-4 text-gray-600 ms-auto"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END: Chat Side Menu -->
        <!-- BEGIN: Chat Content -->
        <div class="intro-y g-col-12 g-col-lg-8 g-col-xxl-9">
            <div class="chat__box box">
                <!-- BEGIN: Chat Active -->
                <div class="d-none h-full d-flex flex-column">
                    <div class="d-flex flex-column flex-sm-row border-bottom border-gray-200 dark-border-dark-5 px-5 py-4">
                        <div class="d-flex align-items-center">
                            <div class="w-10 h-10 w-sm-12 h-sm-12 flex-none image-fit position-relative">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                            </div>
                            <div class="ms-3 me-auto">
                                <div class="fw-medium fs-base">{{ $fakers[0]['users'][0]['name'] }}</div>
                                <div class="text-gray-600 fs-xs fs-sm-sm">Hey, I am using chat <span class="mx-1">•</span> Online</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center ms-sm-auto mt-5 mt-sm-0 border-top border-sm-0 border-gray-200 pt-3 pt-sm-0 mx-n5 mx-sm-0 px-5 px-sm-0">
                            <a href="javascript:;" class="w-5 h-5 text-gray-600">
                                <i data-feather="search" class="w-5 h-5"></i>
                            </a>
                            <a href="javascript:;" class="w-5 h-5 text-gray-600 ms-5">
                                <i data-feather="user-plus" class="w-5 h-5"></i>
                            </a>
                            <div class="dropdown ms-auto ms-sm-3">
                                <a href="javascript:;" class="dropdown-toggle w-5 h-5 text-gray-600" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-vertical" class="w-5 h-5"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="share-2" class="w-4 h-4 me-2"></i> Share Contact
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
                    <div class="overflow-y-scroll scrollbar-hidden px-5 pt-5 flex-1">
                        <div class="chat__box__text-box d-flex align-items-end float-start mb-4">
                            <div class="w-10 h-10 d-none d-sm-block flex-none image-fit position-relative me-5">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                            </div>
                            <div class="bg-gray-200 dark-bg-dark-5 px-4 py-3 text-gray-700 dark-text-gray-300 rounded-end-2 rounded-top-2">
                                Lorem ipsum sit amen dolor, lorem ipsum sit amen dolor
                                <div class="mt-1 fs-xs text-gray-600">2 mins ago</div>
                            </div>
                            <div class="d-none d-sm-block dropdown ms-3 my-auto">
                                <a href="javascript:;" class="dropdown-toggle w-4 h-4 text-gray-600" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-vertical" class="w-4 h-4"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="corner-up-left" class="w-4 h-4 me-2"></i> Reply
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
                        <div class="clearfix"></div>
                        <div class="chat__box__text-box d-flex align-items-end float-end mb-4">
                            <div class="d-none d-sm-block dropdown me-3 my-auto">
                                <a href="javascript:;" class="dropdown-toggle w-4 h-4 text-gray-600" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-vertical" class="w-4 h-4"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="corner-up-left" class="w-4 h-4 me-2"></i> Reply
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
                            <div class="bg-theme-1 px-4 py-3 text-white rounded-start-2 rounded-top-2">
                                Lorem ipsum sit amen dolor, lorem ipsum sit amen dolor
                                <div class="mt-1 fs-xs text-theme-21">1 mins ago</div>
                            </div>
                            <div class="w-10 h-10 d-none d-sm-block flex-none image-fit position-relative ms-5">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[1]['photos'][0]) }}">
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="chat__box__text-box d-flex align-items-end float-end mb-4">
                            <div class="d-none d-sm-block dropdown me-3 my-auto">
                                <a href="javascript:;" class="dropdown-toggle w-4 h-4 text-gray-600" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-vertical" class="w-4 h-4"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="corner-up-left" class="w-4 h-4 me-2"></i> Reply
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
                            <div class="bg-theme-1 px-4 py-3 text-white rounded-start-2 rounded-top-2">
                                Lorem ipsum sit amen dolor, lorem ipsum sit amen dolor
                                <div class="mt-1 fs-xs text-theme-21">59 secs ago</div>
                            </div>
                            <div class="w-10 h-10 d-none d-sm-block flex-none image-fit position-relative ms-5">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[1]['photos'][0]) }}">
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="text-gray-500 dark-text-gray-600 fs-xs text-center mb-10 mt-5">12 June 2020</div>
                        <div class="chat__box__text-box d-flex align-items-end float-start mb-4">
                            <div class="w-10 h-10 d-none d-sm-block flex-none image-fit position-relative me-5">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                            </div>
                            <div class="bg-gray-200 dark-bg-dark-5 px-4 py-3 text-gray-700 dark-text-gray-300 rounded-end-2 rounded-top-2">
                                Lorem ipsum sit amen dolor, lorem ipsum sit amen dolor
                                <div class="mt-1 fs-xs text-gray-600">10 secs ago</div>
                            </div>
                            <div class="d-none d-sm-block dropdown ms-3 my-auto">
                                <a href="javascript:;" class="dropdown-toggle w-4 h-4 text-gray-600" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-vertical" class="w-4 h-4"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="corner-up-left" class="w-4 h-4 me-2"></i> Reply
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
                        <div class="clearfix"></div>
                        <div class="chat__box__text-box d-flex align-items-end float-end mb-4">
                            <div class="d-none d-sm-block dropdown me-3 my-auto">
                                <a href="javascript:;" class="dropdown-toggle w-4 h-4 text-gray-600" aria-expanded="false" data-bs-toggle="dropdown">
                                    <i data-feather="more-vertical" class="w-4 h-4"></i>
                                </a>
                                <div class="dropdown-menu w-40">
                                    <ul class="dropdown-content">
                                        <li>
                                            <a href="" class="dropdown-item">
                                                <i data-feather="corner-up-left" class="w-4 h-4 me-2"></i> Reply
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
                            <div class="bg-theme-1 px-4 py-3 text-white rounded-start-2 rounded-top-2">
                                Lorem ipsum
                                <div class="mt-1 fs-xs text-theme-21">1 secs ago</div>
                            </div>
                            <div class="w-10 h-10 d-none d-sm-block flex-none image-fit position-relative ms-5">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[1]['photos'][0]) }}">
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="chat__box__text-box d-flex align-items-end float-start mb-4">
                            <div class="w-10 h-10 d-none d-sm-block flex-none image-fit position-relative me-5">
                                <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                            </div>
                            <div class="bg-gray-200 dark-bg-dark-5 px-4 py-3 text-gray-700 dark-text-gray-300 rounded-end-2 rounded-top-2">
                                {{ $fakers[0]['users'][0]['name'] }} is typing
                                <span class="typing-dots ms-1">
                                    <span>.</span>
                                    <span>.</span>
                                    <span>.</span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4 pb-10 py-sm-4 d-flex align-items-center border-top border-gray-200 dark-border-dark-5">
                        <textarea class="chat__box__input form-control dark-bg-dark-3 border-transparent dark-border-dark-3 px-5 py-3 shadow-none" rows="1" placeholder="Type your message..."></textarea>
                        <div class="d-flex position-absolute position-sm-static start-0 bottom-0 ms-5 ms-sm-0 mb-5 mb-sm-0">
                            <div class="dropup me-3 me-sm-5">
                                <a href="javascript:;" class="dropdown-toggle w-4 h-4 w-sm-5 h-sm-5 d-block text-gray-600" aria-expanded="false" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                                    <i data-feather="smile" class="w-full h-full"></i>
                                </a>
                                <div class="chat-dropdown dropdown-menu">
                                    <div class="dropdown-content p-0">
                                        <div class="chat-dropdown__box dark-bg-dark-1 d-flex flex-column pt-1 pb-3 mt-n2">
                                            <div class="px-3 pt-3">
                                                <div class="position-relative text-gray-700 dark-text-gray-300">
                                                    <input type="text" class="form-control border-transparent bg-gray-200 dark-bg-dark-2 pe-10 placeholder-theme-13" placeholder="Search emojis...">
                                                    <i class="w-4 h-4 position-absolute my-auto top-0 bottom-0 me-3 end-0" data-feather="search"></i>
                                                </div>
                                            </div>
                                            <ul class="chat-dropdown__box__tabs nav nav-pills rounded-2 px-3 mt-5" role="tablist">
                                                <li id="history-tab" class="nav-item flex-1" role="presentation">
                                                    <button class="nav-link px-0 w-full bg-gray-200-hover dark-bg-dark-2-hover" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab" aria-controls="history" aria-selected="false">
                                                        <svg class="w-4 h-4 mx-auto" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M504 255.531c.253 136.64-111.18 248.372-247.82 248.468-59.015.042-113.223-20.53-155.822-54.911-11.077-8.94-11.905-25.541-1.839-35.607l11.267-11.267c8.609-8.609 22.353-9.551 31.891-1.984C173.062 425.135 212.781 440 256 440c101.705 0 184-82.311 184-184 0-101.705-82.311-184-184-184-48.814 0-93.149 18.969-126.068 49.932l50.754 50.754c10.08 10.08 2.941 27.314-11.313 27.314H24c-8.837 0-16-7.163-16-16V38.627c0-14.254 17.234-21.393 27.314-11.314l49.372 49.372C129.209 34.136 189.552 8 256 8c136.81 0 247.747 110.78 248 247.531zm-180.912 78.784l9.823-12.63c8.138-10.463 6.253-25.542-4.21-33.679L288 256.349V152c0-13.255-10.745-24-24-24h-16c-13.255 0-24 10.745-24 24v135.651l65.409 50.874c10.463 8.137 25.541 6.253 33.679-4.21z"></path></svg>
                                                    </button>
                                                </li>
                                                <li id="smile-tab" class="nav-item flex-1" role="presentation">
                                                    <button class="nav-link px-0 w-full bg-gray-200-hover dark-bg-dark-2-hover active" data-bs-toggle="tab" data-bs-target="#smile" type="button" role="tab" aria-controls="smile" aria-selected="true">
                                                        <svg class="w-4 h-4 mx-auto" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512"><path fill="currentColor" d="M248 8C111 8 0 119 0 256s111 248 248 248 248-111 248-248S385 8 248 8zm0 448c-110.3 0-200-89.7-200-200S137.7 56 248 56s200 89.7 200 200-89.7 200-200 200zm-80-216c17.7 0 32-14.3 32-32s-14.3-32-32-32-32 14.3-32 32 14.3 32 32 32zm160 0c17.7 0 32-14.3 32-32s-14.3-32-32-32-32 14.3-32 32 14.3 32 32 32zm4 72.6c-20.8 25-51.5 39.4-84 39.4s-63.2-14.3-84-39.4c-8.5-10.2-23.7-11.5-33.8-3.1-10.2 8.5-11.5 23.6-3.1 33.8 30 36 74.1 56.6 120.9 56.6s90.9-20.6 120.9-56.6c8.5-10.2 7.1-25.3-3.1-33.8-10.1-8.4-25.3-7.1-33.8 3.1z"></path></svg>
                                                    </button>
                                                </li>
                                                <li id="cat-tab" class="nav-item flex-1" role="presentation">
                                                    <button class="nav-link px-0 w-full bg-gray-200-hover dark-bg-dark-2-hover" data-bs-toggle="tab" data-bs-target="#cat" type="button" role="tab" aria-controls="cat" aria-selected="false">
                                                        <svg class="w-4 h-4 mx-auto" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M290.59 192c-20.18 0-106.82 1.98-162.59 85.95V192c0-52.94-43.06-96-96-96-17.67 0-32 14.33-32 32s14.33 32 32 32c17.64 0 32 14.36 32 32v256c0 35.3 28.7 64 64 64h176c8.84 0 16-7.16 16-16v-16c0-17.67-14.33-32-32-32h-32l128-96v144c0 8.84 7.16 16 16 16h32c8.84 0 16-7.16 16-16V289.86c-10.29 2.67-20.89 4.54-32 4.54-61.81 0-113.52-44.05-125.41-102.4zM448 96h-64l-64-64v134.4c0 53.02 42.98 96 96 96s96-42.98 96-96V32l-64 64zm-72 80c-8.84 0-16-7.16-16-16s7.16-16 16-16 16 7.16 16 16-7.16 16-16 16zm80 0c-8.84 0-16-7.16-16-16s7.16-16 16-16 16 7.16 16 16-7.16 16-16 16z"></path></svg>
                                                    </button>
                                                </li>
                                                <li id="coffee-tab" class="nav-item flex-1" role="presentation">
                                                    <button class="nav-link px-0 w-full bg-gray-200-hover dark-bg-dark-2-hover" data-bs-toggle="tab" data-bs-target="#coffee" type="button" role="tab" aria-controls="coffee" aria-selected="false">
                                                        <svg class="w-4 h-4 mx-auto" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path fill="currentColor" d="M192 384h192c53 0 96-43 96-96h32c70.6 0 128-57.4 128-128S582.6 32 512 32H120c-13.3 0-24 10.7-24 24v232c0 53 43 96 96 96zM512 96c35.3 0 64 28.7 64 64s-28.7 64-64 64h-32V96h32zm47.7 384H48.3c-47.6 0-61-64-36-64h583.3c25 0 11.8 64-35.9 64z"></path></svg>
                                                    </button>
                                                </li>
                                                <li id="futbol-tab" class="nav-item flex-1" role="presentation">
                                                    <button class="nav-link px-0 w-full bg-gray-200-hover dark-bg-dark-2-hover" data-bs-toggle="tab" data-bs-target="#futbol" type="button" role="tab" aria-controls="futbol" aria-selected="false">
                                                        <svg class="w-4 h-4 mx-auto" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zm-48 0l-.003-.282-26.064 22.741-62.679-58.5 16.454-84.355 34.303 3.072c-24.889-34.216-60.004-60.089-100.709-73.141l13.651 31.939L256 139l-74.953-41.525 13.651-31.939c-40.631 13.028-75.78 38.87-100.709 73.141l34.565-3.073 16.192 84.355-62.678 58.5-26.064-22.741-.003.282c0 43.015 13.497 83.952 38.472 117.991l7.704-33.897 85.138 10.447 36.301 77.826-29.902 17.786c40.202 13.122 84.29 13.148 124.572 0l-29.902-17.786 36.301-77.826 85.138-10.447 7.704 33.897C442.503 339.952 456 299.015 456 256zm-248.102 69.571l-29.894-91.312L256 177.732l77.996 56.527-29.622 91.312h-96.476z"></path></svg>
                                                    </button>
                                                </li>
                                                <li id="building-tab" class="nav-item flex-1" role="presentation">
                                                    <button class="nav-link px-0 w-full bg-gray-200-hover dark-bg-dark-2-hover" data-bs-toggle="tab" data-bs-target="#building" type="button" role="tab" aria-controls="building" aria-selected="false">
                                                        <svg class="w-4 h-4 mx-auto" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path fill="currentColor" d="M128 148v-40c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12zm140 12h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm-128 96h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm128 0h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm-76 84v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12h40c6.6 0 12-5.4 12-12zm76 12h40c6.6 0 12-5.4 12-12v-40c0-6.6-5.4-12-12-12h-40c-6.6 0-12 5.4-12 12v40c0 6.6 5.4 12 12 12zm180 124v36H0v-36c0-6.6 5.4-12 12-12h19.5V24c0-13.3 10.7-24 24-24h337c13.3 0 24 10.7 24 24v440H436c6.6 0 12 5.4 12 12zM79.5 463H192v-67c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v67h112.5V49L80 48l-.5 415z"></path></svg>
                                                    </button>
                                                </li>
                                                <li id="lightbulb-tab" class="nav-item flex-1" role="presentation">
                                                    <button class="nav-link px-0 w-full bg-gray-200-hover dark-bg-dark-2-hover" data-bs-toggle="tab" data-bs-target="#lightbulb" type="button" role="tab" aria-controls="lightbulb" aria-selected="false">
                                                        <svg class="w-4 h-4 mx-auto" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 352 512"><path fill="currentColor" d="M176 80c-52.94 0-96 43.06-96 96 0 8.84 7.16 16 16 16s16-7.16 16-16c0-35.3 28.72-64 64-64 8.84 0 16-7.16 16-16s-7.16-16-16-16zM96.06 459.17c0 3.15.93 6.22 2.68 8.84l24.51 36.84c2.97 4.46 7.97 7.14 13.32 7.14h78.85c5.36 0 10.36-2.68 13.32-7.14l24.51-36.84c1.74-2.62 2.67-5.7 2.68-8.84l.05-43.18H96.02l.04 43.18zM176 0C73.72 0 0 82.97 0 176c0 44.37 16.45 84.85 43.56 115.78 16.64 18.99 42.74 58.8 52.42 92.16v.06h48v-.12c-.01-4.77-.72-9.51-2.15-14.07-5.59-17.81-22.82-64.77-62.17-109.67-20.54-23.43-31.52-53.15-31.61-84.14-.2-73.64 59.67-128 127.95-128 70.58 0 128 57.42 128 128 0 30.97-11.24 60.85-31.65 84.14-39.11 44.61-56.42 91.47-62.1 109.46a47.507 47.507 0 0 0-2.22 14.3v.1h48v-.05c9.68-33.37 35.78-73.18 52.42-92.16C335.55 260.85 352 220.37 352 176 352 78.8 273.2 0 176 0z"></path></svg>
                                                    </button>
                                                </li>
                                                <li id="music-tab" class="nav-item flex-1" role="presentation">
                                                    <button class="nav-link px-0 w-full bg-gray-200-hover dark-bg-dark-2-hover" data-bs-toggle="tab" data-bs-target="#music" type="button" role="tab" aria-controls="music" aria-selected="false">
                                                        <svg class="w-4 h-4 mx-auto" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M511.99 32.01c0-21.71-21.1-37.01-41.6-30.51L150.4 96c-13.3 4.2-22.4 16.5-22.4 30.5v261.42c-10.05-2.38-20.72-3.92-32-3.92-53.02 0-96 28.65-96 64s42.98 64 96 64 96-28.65 96-64V214.31l256-75.02v184.63c-10.05-2.38-20.72-3.92-32-3.92-53.02 0-96 28.65-96 64s42.98 64 96 64 96-28.65 96-64l-.01-351.99z"></path></svg>
                                                    </button>
                                                </li>
                                            </ul>
                                            <div class="tab-content overflow-hidden mt-5">
                                                <div id="history" class="h-full tab-pane" role="tabpanel" aria-labelledby="history-tab">
                                                    <div class="fw-medium px-3">Recent Emojis</div>
                                                    <div class="h-full pb-10 px-2 overflow-y-auto scrollbar-hidden mt-2">
                                                        <div class="grid columns-8 gap-0 fs-2xl">
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😂</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="smile" class="h-full tab-pane active" role="tabpanel" aria-labelledby="smile-tab">
                                                    <div class="fw-medium px-3 dark-text-gray-300">Smileys & People</div>
                                                    <div class="h-full pb-10 px-2 overflow-y-auto scrollbar-hidden mt-2">
                                                        <div class="grid columns-8 gap-0 fs-2xl">
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☺️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😶</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😮</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😴</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☹️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😱</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😷</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤮</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👿</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☠️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😿</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">😾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👶</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👴</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;⚕️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;⚕️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;🎓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;🎓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;🏫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;🏫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;⚖️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;⚖️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;🌾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;🌾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;🍳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;🍳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;🔧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;🔧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;🏭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;🏭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;💼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;💼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;🔬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;🔬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;💻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;💻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;🎤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;🎤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;🎨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;🎨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;✈️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;✈️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;🚀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;🚀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;🚒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;🚒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👮</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👮&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👮&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕵️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕵️&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕵️&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💂&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💂&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👷</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👷&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👷&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤴</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👳&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👳&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👱</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👱&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👱&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤱</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤶</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧙&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧙&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧚&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧚&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧛&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧛&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧜&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧜&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧝&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧝&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧞&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧞&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧟&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧟&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙍&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙍&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙎&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙎&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙅&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙅&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙆&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙆&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💁&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💁&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙋&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙋&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙇&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙇&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤦&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤦&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤷</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤷&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤷&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💆&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💆&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💇&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💇&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚶</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚶&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚶&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏃&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏃&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👯&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👯&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧖&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧖&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧗&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧗&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧘&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧘&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕴️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗣️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛷️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏌️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏌️&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏌️&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏄&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏄&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚣&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚣&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏊&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏊&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛹️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛹️&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛹️&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏋️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏋️&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏋️&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚴</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚴&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚴&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚵&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚵&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏎️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏍️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤸&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤸&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤼&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤼&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤽&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤽&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤾&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤾&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤹&zwj;♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤹&zwj;♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;❤️&zwj;💋&zwj;👨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;❤️&zwj;💋&zwj;👨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;❤️&zwj;💋&zwj;👩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;❤️&zwj;👨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;❤️&zwj;👨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;❤️&zwj;👩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👩&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👩&zwj;👧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👩&zwj;👧&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👩&zwj;👦&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👩&zwj;👧&zwj;👧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👨&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👨&zwj;👧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👨&zwj;👧&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👨&zwj;👦&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👨&zwj;👧&zwj;👧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;👩&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;👩&zwj;👧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;👩&zwj;👧&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;👩&zwj;👦&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;👩&zwj;👧&zwj;👧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👦&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👧&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👨&zwj;👧&zwj;👧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;👦&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;👧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;👧&zwj;👦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👩&zwj;👧&zwj;👧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☝️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✌️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖐️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✍️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🙏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🤝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👁️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👁️&zwj;🗨️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">❤️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">❣️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗨️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗯️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕳️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕶️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛍️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">👒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛑️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📿</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💎</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="cat" class="h-full tab-pane" role="tabpanel" aria-labelledby="cat-tab">
                                                    <div class="fw-medium px-3">Animals & Nature</div>
                                                    <div class="h-full pb-10 px-2 overflow-y-auto scrollbar-hidden mt-2">
                                                        <div class="grid columns-8 gap-0 fs-2xl">
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐶</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐱</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐴</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐮</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐷</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐿️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕊️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🐞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕷️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕸️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🦂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💮</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏵️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌷</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌱</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌴</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌿</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☘️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍃</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="coffee" class="h-full tab-pane" role="tabpanel" aria-labelledby="coffee-tab">
                                                    <div class="fw-medium px-3">Food & Drink</div>
                                                    <div class="h-full pb-10 px-2 overflow-y-auto scrollbar-hidden mt-2">
                                                        <div class="grid columns-8 gap-0 fs-2xl">
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌶️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🧀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌮</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍿</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍱</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍮</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍶</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍷</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍽️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🍴</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏺</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="futbol" class="h-full tab-pane" role="tabpanel" aria-labelledby="futbol-tab">
                                                    <div class="fw-medium px-3">Activities</div>
                                                    <div class="h-full pb-10 px-2 overflow-y-auto scrollbar-hidden mt-2">
                                                        <div class="grid columns-8 gap-0 fs-2xl">
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎗️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎟️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎖️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎱</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛸️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎿</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛷</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎮</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕹️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♠️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♥️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♦️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♣️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🃏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🀄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎴</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="building" class="h-full tab-pane" role="tabpanel" aria-labelledby="building-tab">
                                                    <div class="fw-medium px-3">Travel & Places</div>
                                                    <div class="h-full pb-10 px-2 overflow-y-auto scrollbar-hidden mt-2">
                                                        <div class="grid columns-8 gap-0 fs-2xl">
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗺️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏔️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛰️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏕️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏖️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏜️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏝️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏞️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏟️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏛️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏗️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏘️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏙️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏚️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛩️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♨️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖼️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛴</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛣️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛤️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛶</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛳️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛴️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛥️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✈️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛩️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛰️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛎️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛏️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛋️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚿</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⌛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⌚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏱️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏲️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕰️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌡️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⭐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☁️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛈️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌤️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌥️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌦️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌧️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌨️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌩️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌪️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌫️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌬️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛱️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">❄️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☃️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☄️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🌊</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="lightbulb" class="h-full tab-pane" role="tabpanel" aria-labelledby="lightbulb-tab">
                                                    <div class="fw-medium px-3">Objects</div>
                                                    <div class="h-full pb-10 px-2 overflow-y-auto scrollbar-hidden mt-2">
                                                        <div class="grid columns-8 gap-0 fs-2xl">
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎶</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎙️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎚️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎛️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎷</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🥁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📱</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☎️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖥️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖨️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⌨️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖱️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖲️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💿</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎞️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📽️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📷</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕯️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏮</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗞️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏷️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💴</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💶</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💷</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💱</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✉️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📥</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📮</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗳️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✏️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✒️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖋️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖊️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖌️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖍️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗒️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗓️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📇</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🖇️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗃️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗄️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗑️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗝️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔨</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛏️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚒️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛠️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗡️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚔️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛡️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚙️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗜️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚗️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚖️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛓️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚰️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚱️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🗿</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛢️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔮</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛒</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="music" class="h-full tab-pane" role="tabpanel" aria-labelledby="music-tab">
                                                    <div class="fw-medium px-3">Symbols</div>
                                                    <div class="h-full pb-10 px-2 overflow-y-auto scrollbar-hidden mt-2">
                                                        <div class="grid columns-8 gap-0 fs-2xl">
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🏧</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚮</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♿</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚠️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚭</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚱</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🚷</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔞</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☢️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☣️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⬆️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">↗️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">➡️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">↘️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⬇️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">↙️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⬅️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">↖️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">↕️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">↔️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">↩️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">↪️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⤴️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⤵️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔃</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔄</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔝</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🛐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚛️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕉️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✡️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☸️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☯️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✝️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☦️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☪️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☮️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🕎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♈</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♉</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♊</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♋</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♍</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♏</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⛎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔀</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔂</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">▶️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏩</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏭️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏯️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">◀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏮️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔼</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏬</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏸️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏹️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏺️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⏏️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🎦</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔆</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📶</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📴</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♀️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚕️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">♻️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚜️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔱</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">📛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⭕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✅</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">☑️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✔️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✖️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">❌</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">❎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">➕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">➖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">➗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">➰</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">➿</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">〽️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✳️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">✴️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">❇️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">‼️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⁉️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">❓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">❔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">❕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">❗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">〰️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">©️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">®️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">™️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">#️⃣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">*️⃣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">0️⃣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">1️⃣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">2️⃣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">3️⃣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">4️⃣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">5️⃣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">6️⃣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">7️⃣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">8️⃣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">9️⃣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔟</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔡</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔢</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔣</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔤</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🅰️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🆎</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🅱️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🆑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🆒</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🆓</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">ℹ️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🆔</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">Ⓜ️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🆕</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🆖</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🅾️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🆗</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🅿️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🆘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🆙</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🆚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈁</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈂️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈷️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈶</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈯</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🉐</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈚</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🉑</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈴</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">㊗️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">㊙️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🈵</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">▪️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">▫️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">◻️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">◼️</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">◽</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">◾</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⬛</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⬜</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔶</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔷</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔸</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔹</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔺</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔻</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">💠</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔘</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔲</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔳</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚪</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">⚫</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔴</button>
                                                            <button class="rounded bg-white dark-bg-dark-1 bg-gray-200-hover dark-bg-dark-2-hover">🔵</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="w-4 h-4 w-sm-5 h-sm-5 position-relative text-gray-600 me-3 me-sm-5">
                                <i data-feather="paperclip" class="w-full h-full"></i>
                                <input type="file" class="w-full h-full top-0 start-0 position-absolute opacity-0">
                            </div>
                        </div>
                        <a href="javascript:;" class="w-8 h-8 w-sm-10 h-sm-10 d-block bg-theme-1 text-white rounded-circle flex-none d-flex align-items-center justify-content-center me-5">
                            <i data-feather="send" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
                <!-- END: Chat Active -->
                <!-- BEGIN: Chat Default -->
                <div class="h-full d-flex align-items-center">
                    <div class="mx-auto text-center">
                        <div class="w-16 h-16 flex-none image-fit rounded-circle overflow-hidden mx-auto">
                            <img alt="Rubick Bootstrap HTML Admin Template" src="{{ asset('dist/images/' . $fakers[0]['photos'][0]) }}">
                        </div>
                        <div class="mt-3">
                            <div class="fw-medium">Hey, {{ $fakers[0]['users'][0]['name'] }}!</div>
                            <div class="text-gray-600 mt-1">Please select a chat to start messaging.</div>
                        </div>
                    </div>
                </div>
                <!-- END: Chat Default -->
            </div>
        </div>
        <!-- END: Chat Content -->
    </div>
@endsection
