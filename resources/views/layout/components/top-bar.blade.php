<!-- BEGIN: Top Bar -->
<div class="top-bar">
    <!-- BEGIN: Breadcrumb -->
    <div class="-intro-x breadcrumb me-auto d-none d-sm-flex">
        <div class="me-2 text-gray-700 dark-text-gray-300"></div>
    </div>
    <!-- END: Breadcrumb -->

    <div class="-intro-x" style="margin-right: 10px;">
        <div data-url="{{ route('dark-mode-switcher') }}"
            class="dark-mode-switcher cursor-pointer dark-bg-dark-2 border rounded-pill p-1 w-33 h-9 d-flex align-items-center justify-content-center">
            <i class="bi bi-brightness-high m-2"></i>
            <div class="dark-mode-switcher__toggle {{ $dark_mode ? 'dark-mode-switcher__toggle--active' : '' }} border">
            </div>
        </div>
    </div>

    <div class="intro-x dropdown me-sm-3">

        <button type="button" data-bs-toggle="dropdown"
            class="btn btn-outline-primary btn-circle cursor-pointer dark-bg-dark-2 position-relative dropdown-toggle">
            <i class="fa-regular fa-bell" style="font-size: 18px;"></i>
            @if ($notifications->where('to_user', Auth::user()->emp_id)->count() > 0)
                <span
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notificationCount">
                    {{ $notifications->where('to_user', Auth::user()->emp_id)->count() }}
                </span>
            @else
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill notificationCount">

                </span>
            @endif
        </button>
        <div class="notification-content pt-2 dropdown-menu">
            <div class="notification-content__box dropdown-content">
                <div class="row m-0 p-0">
                    <div class="row justify-content-between">
                        <div class="col-6 notification-content__title dark-text-gray-300">
                            Notifications
                        </div>
                        <div class="col-6 float-right">
                            <a href="{{ route('readall', Auth::user()->emp_id) }}" class="btn btn-primary btn-sm">Mark
                                All as Read</a>
                        </div>
                    </div>
                </div>
                <div id="notification_details" style="height: 300px;overflow: hidden;overflow-y: scroll">
                    @foreach ($notifications_details->where('to_user', Auth::user()->emp_id)->get() as $noti)
                        @if ($noti->is_read == 0)
                            <div onclick="routeAction({{ $noti->id }},'{{ $noti->route_type }}')" class="cursor-pointer position-relative d-flex align-items-center mt-2 border rounded w3-light-grey p-1">
                                <div class="ms-2 overflow-hidden">
                                    <div class="d-flex justify-content-between">
                                        <a class="fw-medium truncate me-5 dark-text-gray-300">{{ $noti->message }}</a>
                                        <div class="fs-xs text-gray-500 text-nowrap-">{{ $noti->time }}</div>
                                    </div>
                                    <div class="w-full truncate text-gray-600 mt-0.5">Action By : {{ $noti->name }}
                                    </div>
                                </div>
                            </div>
                        @else
                            <div onclick="routeAction({{ $noti->id }},'{{ $noti->route_type }}')"
                                class="cursor-pointer position-relative d-flex align-items-center mt-2 border rounded p-1">
                                <div class="ms-2 overflow-hidden">
                                    <div class="d-flex align-items-center">
                                        <a class="fw-medium truncate me-5 dark-text-gray-300">{{ $noti->message }}</a>
                                        <div class="fs-xs text-gray-500 ms-auto text-nowrap">{{ $noti->time }}</div>
                                    </div>
                                    <div class="w-full truncate text-gray-600 mt-0.5">Action By : {{ $noti->name }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="-intro-x" style="margin-right: 10px;">
        <a href="{{ route('contactDirectory.index') }}" title="Contact Directory"
            class="btn btn-outline-info btn-circle m-1 cursor-pointer dark-bg-dark-2">
            <i class="fa fa-address-book" style="font-size: 16px;"></i>
        </a>
    </div>
    <div class="-intro-x" style="margin-right: 10px;">
        <a href="{{ route('help.shows') }}" title="Help "
            class="btn btn-outline-danger btn-circle cursor-pointer dark-bg-dark-2">
            <i class="fa-solid fa-circle-question"></i>
        </a>
    </div>

    <!-- BEGIN: Account Menu -->
    <div class="intro-x dropdown w-8 h-8">

        <div class="dropdown-toggle w-8 h-8 rounded-pill overflow-hidden shadow-lg image-fit zoom-in border border-primary border-1"
            role="button" aria-expanded="false" data-bs-toggle="dropdown">
            <img alt="userImage" @php
$me = Auth::user();
                $emp = $me->emp_detail; @endphp
                @isset($emp)

                @if ($emp->image_path)

                    src="{{ asset('/public/' . $emp->image_path) }}"
                    @else
                    @if ($emp->gender == 'MALE')

                                src='{{ asset('resources/images/appimages/man.png') }}'
                            @elseif($emp->gender == 'FEMALE')
                                src='{{ asset('resources/images/appimages/female.svg') }}'
                            @endif

                @endif
            @else


            src='{{ asset('resources/images/appimages/man.png') }}'

            @endisset>
        </div>
        <div class="dropdown-menu w-56">
            <ul class="dropdown-content bg-theme-26 dark-bg-dark-6 text-white">
                <li class="p-2">
                    <div class="fw-medium text-white">{{ Auth::user()->name }}</div>
                    <div class="fs-xs text-theme-28 mt-0.5 dark-text-gray-600">{{ Auth::user()->role->name_en ?? '' }}
                    </div>
                </li>
                <li>
                    <hr class="dropdown-divider border-theme-27 dark-border-dark-3">
                </li>
                <li>
                    <a href="{{ route('goProfile') }}"
                        class="dropdown-item text-white bg-theme-1-hover dark-bg-dark-3-hover">
                        <i data-feather="user" class="w-4 h-4 me-2"></i> Profile
                    </a>
                </li>
                <li>
                    <a href="{{ route('cp') }}"
                        class="dropdown-item text-white bg-theme-1-hover dark-bg-dark-3-hover">
                        <i data-feather="lock" class="w-4 h-4 me-2"></i> Change Password
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider border-theme-27 dark-border-dark-3">
                </li>
                <li>
                    <a href="{{ route('logout1') }}"
                        class="dropdown-item text-white bg-theme-1-hover dark-bg-dark-3-hover">
                        <i data-feather="toggle-right" class="w-4 h-4 me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <!-- END: Account Menu -->
</div>
<!-- END: Top Bar -->
