<div class="sidebar sidebar-main sidebar-expand-lg">

    <!-- Sidebar content -->
    <div class="sidebar-content">

        <!-- Sidebar header -->
        <div class="sidebar-section">
            <div class="sidebar-section-body d-flex justify-content-center">
                <h5 class="sidebar-resize-hide flex-grow-1 my-auto">Navigation</h5>

                <div>
                    <button type="button"
                            class="btn btn-light btn-icon btn-sm rounded-pill border-transparent sidebar-control sidebar-main-resize d-none d-lg-inline-flex">
                        <i class="ph-arrows-left-right"></i>
                    </button>

                    <button type="button"
                            class="btn btn-light btn-icon btn-sm rounded-pill border-transparent sidebar-mobile-main-toggle d-lg-none">
                        <i class="ph-x"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- /sidebar header -->


        <!-- Main navigation -->
        <div class="sidebar-section">
            <ul class="nav nav-sidebar" data-nav-type="accordion">
                
                @can('view_government_dashboard')
                <li class="nav-item-header">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">Government</div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('government.dashboard.index') }}" class="nav-link {{ request()->routeIs('government.dashboard.*') ? 'active' : '' }}">
                        <i class="ph-house"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item nav-item-submenu {{ request()->routeIs('government.location.*') ? 'nav-item-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="ph-map-pin"></i>
                        <span>Location</span>
                    </a>
                    <ul class="nav-group-sub collapse {{ request()->routeIs('government.location.*') ? 'show' : '' }}">
                        <li class="nav-item">
                            <a href="{{ route('government.location.regions.index') }}" class="nav-link {{ request()->routeIs('government.location.regions.*') ? 'active' : '' }}">Regions</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('government.location.districts.index') }}" class="nav-link {{ request()->routeIs('government.location.districts.*') ? 'active' : '' }}">Districts</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('government.location.wards.index') }}" class="nav-link {{ request()->routeIs('government.location.wards.*') ? 'active' : '' }}">Wards</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('government.location.streets.index') }}" class="nav-link {{ request()->routeIs('government.location.streets.*') ? 'active' : '' }}">Streets</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ route('government.households.index') }}" class="nav-link {{ request()->routeIs('government.households.*') ? 'active' : '' }}">
                        <i class="ph-users-three"></i>
                        <span>Households</span>
                    </a>
                </li>
                <li class="nav-item nav-item-submenu {{ request()->routeIs('government.access_control.*') ? 'nav-item-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="ph-lock-key"></i>
                        <span>Access Control</span>
                    </a>
                    <ul class="nav-group-sub collapse {{ request()->routeIs('government.access_control.*') ? 'show' : '' }}">
                        <li class="nav-item">
                            <a href="{{ route('government.access_control.users.index') }}" class="nav-link {{ request()->routeIs('government.access_control.users.*') ? 'active' : '' }}">Users</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('government.access_control.roles.index') }}" class="nav-link {{ request()->routeIs('government.access_control.roles.*') ? 'active' : '' }}">Roles & Permissions</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('government.access_control.audit_logs.index') }}" class="nav-link {{ request()->routeIs('government.access_control.audit_logs.*') ? 'active' : '' }}">Audit Logs</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ route('government.reports.index') }}" class="nav-link {{ request()->routeIs('government.reports.*') ? 'active' : '' }}">
                        <i class="ph-file-text"></i>
                        <span>Reports</span>
                    </a>
                </li>
                @endcan

                @can('view_company_dashboard')
                <li class="nav-item-header">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">Company</div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('company.collections.index') }}" class="nav-link {{ request()->routeIs('company.collections.*') ? 'active' : '' }}">
                        <i class="ph-trash"></i>
                        <span>Collections</span>
                    </a>
                </li>
                @endcan

                @can('view_collector_tasks')
                <li class="nav-item-header">
                    <div class="text-uppercase fs-sm lh-sm opacity-50 sidebar-resize-hide">Collector</div>
                    <i class="ph-dots-three sidebar-resize-show"></i>
                </li>
                <li class="nav-item">
                    <a href="{{ route('collector.tasks.index') }}" class="nav-link {{ request()->routeIs('collector.tasks.*') ? 'active' : '' }}">
                        <i class="ph-list-checks"></i>
                        <span>My Tasks</span>
                    </a>
                </li>
                @endcan

            </ul>
        </div>
        <!-- /main navigation -->

    </div>
    <!-- /sidebar content -->

</div>

