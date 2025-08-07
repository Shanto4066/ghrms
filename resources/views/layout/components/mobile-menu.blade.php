<!-- BEGIN: Mobile Menu -->
<div class="mobile-menu d-md-none">
    <div class="mobile-menu-bar">
        <a href="" class="d-flex me-auto">
            <img alt="" class="w-6" src="{{ asset('/resources/images/appimages/hr.png') }}">
        </a>
        <a href="javascript:;" id="mobile-menu-toggler" class="mobile-menu-bar__toggler">
            <i data-feather="bar-chart-2" class="w-8 h-8 text-white"></i>
        </a>
    </div>
    @php
        $role_id = Auth::user()->role_id;
        $roles = App\Models\role\RolePermission::where('role_id', $role_id)
            ->pluck('menu_name')
            ->toArray();
    @endphp
    <ul class="mobile-menu-wrapper border-top border-theme-29 dark-border-dark-3 py-5 hideandseek">
        @foreach ($side_menu as $menuKey => $menu)
            @if ($menu == 'devider')
                <li class="menu__devider my-6"></li>
            @else
                <li>
                    @php
                        $has_perm_menu = 0;
                        if (in_array($menu['title'], $roles)) {
                            $has_perm_menu = 1;
                        }
                    @endphp
                    @if ($has_perm_menu == 1)
                        <a href="{{ isset($menu['route_name']) ? route($menu['route_name'], $menu['params']) : 'javascript:;' }}"
                            class="{{ $first_level_active_index == $menuKey ? 'menu menu--active' : 'menu' }}">
                            <div class="menu__icon">
                                <i data-feather="{{ $menu['icon'] }}"></i>
                            </div>
                            <div class="menu__title">
                                {{ $menu['title'] }}
                                @if (isset($menu['sub_menu']))
                                    <i data-feather="chevron-down"
                                        class="menu__sub-icon {{ $first_level_active_index == $menuKey ? 'menu__sub-icon--active' : '' }}"></i>
                                @endif
                            </div>
                        </a>
                    @endif
                    @if (isset($menu['sub_menu']))
                        <ul class="{{ $first_level_active_index == $menuKey ? 'menu__sub-open' : '' }}">
                            @foreach ($menu['sub_menu'] as $subMenuKey => $subMenu)
                                @php
                                    $has_perm_submenu = 0;
                                    if (in_array($subMenu['title'], $roles)) {
                                        $has_perm_submenu = 1;
                                    }
                                @endphp
                                <li>
                                    @if ($has_perm_submenu == 1)
                                        <a href="{{ isset($subMenu['route_name']) ? route($subMenu['route_name'], $subMenu['params']) : 'javascript:;' }}"
                                            class="{{ $second_level_active_index == $subMenuKey ? 'menu menu--active' : 'menu' }}">
                                            <div class="menu__icon">
                                                <i data-feather="activity"></i>
                                            </div>
                                            <div class="menu__title">
                                                {{ $subMenu['title'] }}
                                                @if (isset($subMenu['sub_menu']))
                                                    <i data-feather="chevron-down"
                                                        class="menu__sub-icon {{ $second_level_active_index == $subMenuKey ? 'menu__sub-icon--active' : '' }}"></i>
                                                @endif
                                            </div>
                                        </a>
                                    @endif

                                    @if (isset($subMenu['sub_menu']))
                                        <ul
                                            class="{{ $second_level_active_index == $subMenuKey ? 'menu__sub-open' : '' }}">
                                            @foreach ($subMenu['sub_menu'] as $lastSubMenuKey => $lastSubMenu)
                                                @php
                                                    $has_perm_lasSubmenu = 0;
                                                    if (in_array($lastSubMenu['title'], $roles)) {
                                                        $has_perm_lasSubmenu = 1;
                                                    }
                                                @endphp
                                                <li>
                                                    @if ($has_perm_lasSubmenu == 1)
                                                        <a href="{{ isset($lastSubMenu['route_name']) ? route($lastSubMenu['route_name'], $lastSubMenu['params']) : 'javascript:;' }}"
                                                            class="{{ $third_level_active_index == $lastSubMenuKey ? 'menu menu--active' : 'menu' }}">
                                                            <div class="menu__icon">
                                                                <i data-feather="zap"></i>
                                                            </div>
                                                            <div class="menu__title">{{ $lastSubMenu['title'] }}</div>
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
</div>
<!-- END: Mobile Menu -->
