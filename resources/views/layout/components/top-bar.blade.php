<!-- BEGIN: Top Bar -->
<div class="top-bar">
    <!-- BEGIN: Breadcrumb -->
    <div class="-intro-x breadcrumb me-auto d-none d-sm-flex">
        <div class="me-2 text-gray-700 dark-text-gray-300"></div>
    </div>
    <!-- END: Breadcrumb -->

    <div class="-intro-x" style="margin-right: 10px;">
        <a href="{{ route('contactDirectory.index') }}"  title="Contact Directory"
        class="btn btn-outline-secondary cursor-pointer dark-bg-dark-2 border rounded-pill p-1 w-33 h-9 d-flex align-items-center justify-content-center">
            <i class="fa fa-address-book m-2 "></i>
        </a>
    </div>
    <div class="-intro-x" style="margin-right: 10px;">
        <a href="{{ route('help.shows') }}"  title="Help Desk"
        class="btn btn-outline-secondary cursor-pointer w3-red dark-bg-dark-2 border rounded-pill p-1 w-33 h-9 d-flex align-items-center justify-content-center">
            <i class="fa fa-question-circle  m-2 "></i>
        </a>
    </div>

    <div class="-intro-x" style="margin-right: 10px;">
        <div data-url="{{ route('dark-mode-switcher') }}"
            class="dark-mode-switcher cursor-pointer dark-bg-dark-2 border rounded-pill p-1 w-33 h-9 d-flex align-items-center justify-content-center">
            <i class="bi bi-brightness-high m-2"></i>
            <div class="dark-mode-switcher__toggle {{ $dark_mode ? 'dark-mode-switcher__toggle--active' : '' }} border">
            </div>
        </div>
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
