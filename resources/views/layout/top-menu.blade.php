@extends('../layout/main')

@section('head')
    @yield('subhead')
@endsection

@section('content')
    @include('../layout/components/mobile-menu')
    <!-- BEGIN: Top Bar -->
    <div class="border-bottom border-theme-29 dark-border-dark-3 mt-n10 mt-md-n5 mx-n3 mx-sm-n8 px-3 px-sm-8 pt-3 pt-md-0 mb-10">
        <div class="top-bar-boxed d-flex align-items-center">
            <!-- BEGIN: Logo -->
            <a href="" class="-intro-x d-none d-md-flex">
                <img alt="Rubick Tailwind HTML Admin Template" class="w-6" src="{{ asset('dist/images/logo.svg') }}">
                <span class="text-white fs-lg ms-3">
                    Ru<span class="fw-medium">bick</span>
                </span>
            </a>
            <!-- END: Logo -->
            <!-- BEGIN: Breadcrumb -->
            <div class="-intro-x breadcrumb breadcrumb--light me-auto">
                <a href="">Application</a>
                <i data-feather="chevron-right" class="breadcrumb__icon"></i>
                <a href="" class="breadcrumb--active">Dashboard</a>
            </div>
            <!-- END: Breadcrumb -->
            <!-- BEGIN: Search -->
            <div class="intro-x position-relative me-3 me-sm-6">
                <div class="search d-none d-sm-block">
                    <input type="text" class="search__input form-control border-transparent" placeholder="Search...">
                    <i data-feather="search" class="search__icon dark-text-gray-300"></i>
                </div>
                <a class="notification notification--light d-sm-none" href="">
                    <i data-feather="search" class="notification__icon dark-text-gray-300"></i>
                </a>
                <div class="search-result">
                    <div class="search-result__content">
                        <div class="search-result__content__title">Pages</div>
                        <div class="mb-5">
                            <a href="" class="d-flex align-items-center">
                                <div class="w-8 h-8 bg-theme-18 text-theme-9 d-flex align-items-center justify-content-center rounded-circle">
                                    <i class="w-4 h-4" data-feather="inbox"></i>
                                </div>
                                <div class="ms-3">Mail Settings</div>
                            </a>
                            <a href="" class="d-flex align-items-center mt-2">
                                <div class="w-8 h-8 bg-theme-17 text-theme-11 d-flex align-items-center justify-content-center rounded-circle">
                                    <i class="w-4 h-4" data-feather="users"></i>
                                </div>
                                <div class="ms-3">Users & Permissions</div>
                            </a>
                            <a href="" class="d-flex align-items-center mt-2">
                                <div class="w-8 h-8 bg-theme-14 text-theme-10 d-flex align-items-center justify-content-center rounded-circle">
                                    <i class="w-4 h-4" data-feather="credit-card"></i>
                                </div>
                                <div class="ms-3">Transactions Report</div>
                            </a>
                        </div>
                        <div class="search-result__content__title">Users</div>
                        <div class="mb-5">
                            @foreach (array_slice($fakers, 0, 4) as $faker)
                                <a href="" class="d-flex align-items-center mt-2">
                                    <div class="w-8 h-8 image-fit">
                                        <img alt="Rubick Tailwind HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $faker['photos'][0]) }}">
                                    </div>
                                    <div class="ms-3">{{ $faker['users'][0]['name'] }}</div>
                                    <div class="ms-auto w-48 truncate text-gray-600 fs-xs text-end">{{ $faker['users'][0]['email'] }}</div>
                                </a>
                            @endforeach
                        </div>
                        <div class="search-result__content__title">Products</div>
                        @foreach (array_slice($fakers, 0, 4) as $faker)
                            <a href="" class="d-flex align-items-center mt-2">
                                <div class="w-8 h-8 image-fit">
                                    <img alt="Rubick Tailwind HTML Admin Template" class="rounded-circle" src="{{ asset('dist/images/' . $faker['images'][0]) }}">
                                </div>
                                <div class="ms-3">{{ $faker['products'][0]['name'] }}</div>
                                <div class="ms-auto w-48 truncate text-gray-600 fs-xs text-end">{{ $faker['products'][0]['category'] }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- END: Search -->
            <!-- BEGIN: Notifications -->
            <div class="intro-x dropdown me-4 me-sm-6">
                <div class="dropdown-toggle notification notification--light notification--bullet cursor-pointer" role="button" aria-expanded="false" data-bs-toggle="dropdown">
                    <i data-feather="bell" class="notification__icon dark-text-gray-300"></i>
                </div>
                <div class="notification-content pt-2 dropdown-menu">
                    <div class="notification-content__box dropdown-content">
                        <div class="notification-content__title dark-text-gray-300">Notifications</div>
                        @foreach (array_slice($fakers, 0, 5) as $key => $faker)
                            <div class="cursor-pointer position-relative d-flex align-items-center {{ $key ? 'mt-5' : '' }}">
                                <div class="w-12 h-12 flex-none image-fit me-1">
                                    <img alt="Rubick Bootstrap HTML Admin Template" class="rounded-pill" src="{{ asset('dist/images/' . $faker['photos'][0]) }}">
                                    <div class="w-3 h-3 bg-theme-9 position-absolute end-0 bottom-0 rounded-pill border-2 border-white dark-border-dark-3"></div>
                                </div>
                                <div class="ms-2 overflow-hidden">
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:;" class="fw-medium truncate me-5 dark-text-gray-300">{{ $faker['users'][0]['name'] }}</a>
                                        <div class="fs-xs text-gray-500 ms-auto text-nowrap">{{ $faker['times'][0] }}</div>
                                    </div>
                                    <div class="w-full truncate text-gray-600 mt-0.5">{{ $faker['news'][0]['short_content'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- END: Notifications -->
            <!-- BEGIN: Account Menu -->
            <div class="intro-x dropdown w-8 h-8">
                <div class="dropdown-toggle w-8 h-8 rounded-pill overflow-hidden shadow-lg image-fit zoom-in" role="button" aria-expanded="false" data-bs-toggle="dropdown">
                    <img alt="Rubick Tailwind HTML Admin Template" src="{{ asset('dist/images/' . $fakers[9]['photos'][0]) }}">
                </div>
                <div class="dropdown-menu w-56">
                    <ul class="dropdown-content bg-theme-26 dark-bg-dark-6 text-white">
                        <li class="p-2">
                            <div class="fw-medium text-white">{{ $fakers[0]['users'][0]['name'] }}</div>
                            <div class="fs-xs text-theme-28 mt-0.5 dark-text-gray-600">{{ $fakers[0]['jobs'][0] }}</div>
                        </li>
                        <li><hr class="dropdown-divider border-theme-27 dark-border-dark-3"></li>
                        <li>
                            <a href="" class="dropdown-item text-white bg-theme-1-hover dark-bg-dark-3-hover">
                                <i data-feather="user" class="w-4 h-4 me-2"></i> Profile
                            </a>
                        </li>
                            <li>
                            <a href="" class="dropdown-item text-white bg-theme-1-hover dark-bg-dark-3-hover">
                                <i data-feather="edit" class="w-4 h-4 me-2"></i> Add Account
                            </a>
                        </li>
                            <li>
                            <a href="" class="dropdown-item text-white bg-theme-1-hover dark-bg-dark-3-hover">
                                <i data-feather="lock" class="w-4 h-4 me-2"></i> Reset Password
                            </a>
                        </li>
                            <li>
                            <a href="" class="dropdown-item text-white bg-theme-1-hover dark-bg-dark-3-hover">
                                <i data-feather="help-circle" class="w-4 h-4 me-2"></i> Help
                            </a>
                        </li>
                        <li><hr class="dropdown-divider border-theme-27 dark-border-dark-3"></li>
                        <li>
                            <a href="{{ route('logout') }}" class="dropdown-item text-white bg-theme-1-hover dark-bg-dark-3-hover">
                                <i data-feather="toggle-right" class="w-4 h-4 me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- END: Account Menu -->
        </div>
    </div>
    <!-- END: Top Bar -->
    <!-- BEGIN: Top Menu -->
    <nav class="top-nav">
        <ul>
            @foreach ($top_menu as $menuKey => $menu)
                <li>
                    <a href="{{ isset($menu['route_name']) ? route($menu['route_name'], $menu['params']) : 'javascript:;' }}" class="{{ $first_level_active_index == $menuKey ? 'top-menu top-menu--active' : 'top-menu' }}">
                        <div class="top-menu__icon">
                            <i data-feather="{{ $menu['icon'] }}"></i>
                        </div>
                        <div class="top-menu__title">
                            {{ $menu['title'] }}
                            @if (isset($menu['sub_menu']))
                                <i data-feather="chevron-down" class="top-menu__sub-icon"></i>
                            @endif
                        </div>
                    </a>
                    @if (isset($menu['sub_menu']))
                        <ul class="{{ $first_level_active_index == $menuKey ? 'top-menu__sub-open' : '' }}">
                            @foreach ($menu['sub_menu'] as $subMenuKey => $subMenu)
                                <li>
                                    <a href="{{ isset($subMenu['route_name']) ? route($subMenu['route_name'], $subMenu['params']) : 'javascript:;' }}" class="top-menu">
                                        <div class="top-menu__icon">
                                            <i data-feather="activity"></i>
                                        </div>
                                        <div class="top-menu__title">
                                            {{ $subMenu['title'] }}
                                            @if (isset($subMenu['sub_menu']))
                                                <i data-feather="chevron-down" class="top-menu__sub-icon"></i>
                                            @endif
                                        </div>
                                    </a>
                                    @if (isset($subMenu['sub_menu']))
                                        <ul class="{{ $second_level_active_index == $subMenuKey ? 'top-menu__sub-open' : '' }}">
                                            @foreach ($subMenu['sub_menu'] as $lastSubMenuKey => $lastSubMenu)
                                                <li>
                                                    <a href="{{ isset($lastSubMenu['route_name']) ? route($lastSubMenu['route_name'], $lastSubMenu['params']) : 'javascript:;' }}" class="top-menu">
                                                        <div class="top-menu__icon">
                                                            <i data-feather="zap"></i>
                                                        </div>
                                                        <div class="top-menu__title">{{ $lastSubMenu['title'] }}</div>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
    <!-- END: Top Menu -->
    <!-- BEGIN: Content -->
    <div class="content">
        @yield('subcontent')
    </div>
    <!-- END: Content -->
@endsection
