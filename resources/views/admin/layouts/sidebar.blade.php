<aside class="app-sidebar" id="sidebar">

    <button class="sidebar-close-btn" type="button" aria-label="Close Menu">
        <i class="bi bi-x-lg"></i>
    </button>

    <div class="sidebar-brand">
        <div class="brand-logo">
            <img src="{{ $brandLogo ?? asset('images/logo.png') }}" alt="Skills Hut Logo">
        </div>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- User Management Dropdown --}}
            @php
                $userMenuOpen = request()->routeIs('admin.employee.*') || request()->routeIs('admin.teamlead.*');
                $leaveMenuOpen = request()->routeIs('admin.employee_leave.*') || request()->routeIs('admin.leave.*');
            @endphp
            <li class="nav-item">
                <a class="nav-link justify-content-between {{ $userMenuOpen ? 'parent-active' : '' }}"
                   data-bs-toggle="collapse" href="#userManagement" role="button"
                   aria-expanded="{{ $userMenuOpen ? 'true' : 'false' }}"
                   aria-controls="userManagement">
                    <span class="nav-link-main">
                        <i class="bi bi-people-fill"></i>
                        <span>User Management</span>
                    </span>
                    <i class="bi bi-chevron-down nav-chevron"></i>
                </a>
                <div class="collapse {{ $userMenuOpen ? 'show' : '' }}" id="userManagement">
                    <ul class="sidebar-submenu">
                        <li class="nav-item">
                            <a href="{{ route('admin.employee.index') }}" class="nav-link sub-link {{ request()->routeIs('admin.employee.*') ? 'active' : '' }}">
                                <i class="bi bi-person-lines-fill"></i>
                                <span>Employee Directory</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.teamlead.index') }}" class="nav-link sub-link {{ request()->routeIs('admin.teamlead.*') ? 'active' : '' }}">
                                <i class="bi bi-person-check-fill"></i>
                                <span>TL Assignment</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.department.index') }}" class="nav-link {{ request()->routeIs('admin.department.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3-fill"></i>
                    <span>Department List</span>
                </a>
            </li>

            {{-- Leave Management Dropdown --}}
            <li class="nav-item">
                <a class="nav-link justify-content-between {{ $leaveMenuOpen ? 'parent-active' : '' }}"
                   data-bs-toggle="collapse" href="#leaveMenu" role="button"
                   aria-expanded="{{ $leaveMenuOpen ? 'true' : 'false' }}"
                   aria-controls="leaveMenu">
                    <span class="nav-link-main">
                        <i class="bi bi-calendar-event-fill"></i>
                        <span>Leave Management</span>
                    </span>
                    <i class="bi bi-chevron-down nav-chevron"></i>
                </a>
                <div class="collapse {{ $leaveMenuOpen ? 'show' : '' }}" id="leaveMenu">
                    <ul class="sidebar-submenu">
                        <li class="nav-item">
                            <a href="{{ route('admin.employee_leave.index') }}" class="nav-link sub-link {{ request()->routeIs('admin.employee_leave.*') ? 'active' : '' }}">
                                <i class="bi bi-list-check"></i>
                                <span>Leave Requests</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.leave.index') }}" class="nav-link sub-link {{ request()->routeIs('admin.leave.index', 'admin.leave.create', 'admin.leave.edit') ? 'active' : '' }}">
                                <i class="bi bi-gear"></i>
                                <span>Leave Types</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.leave.history') }}" class="nav-link sub-link {{ request()->routeIs('admin.leave.history') ? 'active' : '' }}">
                                <i class="bi bi-clock-history"></i>
                                <span>Leave History</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

        </ul>
    </nav>

    <div class="sidebar-cta mb-auto">
        <a href="{{ route('admin.employee.create') }}" class="btn btn-brand w-100 py-2 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>New Hire
        </a>
    </div>

    <div class="sidebar-bottom mt-4">
        <hr class="sidebar-divider">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('admin.settings.branding') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-image"></i>
                    <span>Brand Logo</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill"></i>
                    <span>Settings</span>
                </a>
            </li>
            <li class="nav-item">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="nav-link text-danger border-0 bg-transparent w-100 text-start">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside>