@extends('../layout/main')

@section('head')
    @yield('subhead')
@endsection

@section('content')
    @include('../layout/components/mobile-menu')
    <div class="d-flex">
        <!-- BEGIN: Side Menu -->
        <nav class="side-nav">

            <div class="row text-center p-3 intro-x">
                <div class="col-4 container position-relative ">
                    <div class="row hvr-icon-spin">
                        <div class="col-md-6 logo fadeIn first ">
                            <img src="{{ URL::asset('/resources/images/appimages/l1.png') }}" alt="profile Pic" height="50"
                                width="50" id="llogo" class="hvr-icon" />
                        </div>
                        <div class="col-md-6 position-absolute top-0 start-0"><img
                                src="{{ URL::asset('/resources/images/appimages/l2.png') }}" height="50" width="50">
                        </div>
                    </div>
                </div>
                <div class="sh1 col-6" style="margin-right: 35px;">GALAXY HRMS</div>
            </div>


            @php
                $role_id = Auth::user()->role_id;
                $roles = App\Models\role\RolePermission::where('role_id',$role_id)->pluck('menu_name')->toArray();
            @endphp

            <div class="side-nav__devider my-6"></div>
            <ul>
                @foreach ($side_menu as $menuKey => $menu)
                    @if ($menu == 'devider')
                        <li class="side-nav__devider my-6"></li>
                    @else
                        <li>
                            @php
                                $has_perm_menu = 0;
                                if(in_array($menu['title'],$roles)){
                                    $has_perm_menu = 1;
                                }
                            @endphp
                            @if ($has_perm_menu == 1)

                                <a href="{{ isset($menu['route_name']) ? route($menu['route_name'], $menu['params']) : 'javascript:;' }}"
                                    class="side-menu {{ $first_level_active_index == $menuKey ? 'side-menu--active side-menu--open' : '' }}">
                                    <div class="side-menu__icon">
                                        <i data-feather="{{ $menu['icon'] }}"></i>
                                    </div>

                                    <div class="side-menu__title">

                                        {{ $menu['title'] }}
                                        @if (isset($menu['sub_menu']))
                                            <div class="side-menu__sub-icon">
                                                <i data-feather="chevron-down"></i>
                                            </div>
                                        @endif
                                    </div>
                                </a>
                            @endif
                            @if (isset($menu['sub_menu']))
                                <ul class="{{ $first_level_active_index == $menuKey ? 'side-menu__sub-open' : '' }}">
                                    @foreach ($menu['sub_menu'] as $subMenuKey => $subMenu)
                                        @php
                                            $has_perm_submenu = 0;
                                            if(in_array($subMenu['title'],$roles)){
                                                $has_perm_submenu = 1;
                                            }
                                        @endphp
                                        <li>
                                            @if ($has_perm_submenu == 1)
                                                <a href="{{ isset($subMenu['route_name']) ? route($subMenu['route_name'], $subMenu['params']) : 'javascript:;' }}"
                                                    class="side-menu {{ $second_level_active_index == $subMenuKey ? 'side-menu--active side-menu--open' : '' }}">
                                                    <div class="side-menu__icon">
                                                        <i data-feather="chevrons-right"></i>

                                                    </div>
                                                    <div class="side-menu__title">
                                                        {{ $subMenu['title'] }}
                                                        @if (isset($subMenu['sub_menu']))
                                                            <div class="side-menu__sub-icon">
                                                                <i data-feather="chevron-down"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </a>
                                            @endif

                                            @if (isset($subMenu['sub_menu']))
                                                <ul
                                                    class="{{ $second_level_active_index == $subMenuKey ? 'side-menu__sub-open' : '' }}">
                                                    @foreach ($subMenu['sub_menu'] as $lastSubMenuKey => $lastSubMenu)
                                                    @php
                                                        $has_perm_lasSubmenu = 0;
                                                        if(in_array($lastSubMenu['title'],$roles)){
                                                            $has_perm_lasSubmenu = 1;
                                                        }
                                                    @endphp
                                                        <li>
                                                            @if ($has_perm_lasSubmenu == 1)
                                                                <a href="{{ isset($lastSubMenu['route_name']) ? route($lastSubMenu['route_name'], $lastSubMenu['params']) : 'javascript:;' }}"
                                                                    class="{{ $third_level_active_index == $lastSubMenuKey ? 'side-menu side-menu--active' : 'side-menu' }}">
                                                                    <div class="side-menu__icon">
                                                                        <i data-feather="zap"></i>
                                                                    </div>
                                                                    <div class="side-menu__title">{{ $lastSubMenu['title'] }}
                                                                    </div>
                                                                </a>
                                                            @endif

                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>
        <!-- END: Side Menu -->
        <!-- BEGIN: Content -->
        <div class="content">
            @include('../layout/components/top-bar')
            @yield('subcontent')
        </div>
        <!-- END: Content -->
    </div>
@endsection
