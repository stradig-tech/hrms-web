<aside class="app-sidebar" id="sidebar">

    <button class="sidebar-close-btn" type="button" aria-label="Close Menu">
        <i class="bi bi-x-lg"></i>
    </button>

    <div class="sidebar-brand">
        <div class="brand-logo">
            <img src="{{ $brandLogo ?? asset('images/logo.png') }}" alt="Skills Hut Logo">
        </div>
    </div>

    @php
        $hrUserMenuOpen = request()->routeIs('hr_admin.employee_directory')
            || request()->routeIs('hr_admin.teamlead_assignment')
            || request()->routeIs('hr_admin.department.*');

        $hrLeaveMenuOpen = request()->routeIs('hr_admin.employee_leave.*')
            || request()->routeIs('hrm.leave.tl_review')
            || request()->routeIs('hr_admin.leave.create')
            || request()->routeIs('hr_admin.leave.history')
            || request()->routeIs('hr.leave.show');
    @endphp

    <nav class="sidebar-nav">
        <ul class="nav flex-column">

            <li class="nav-item">
                <a href="{{ route('hr_admin.dashboard') }}" class="nav-link {{ request()->routeIs('hr_admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link justify-content-between {{ $hrUserMenuOpen ? 'parent-active' : '' }}"
                   data-bs-toggle="collapse"
                   href="#userManagement"
                   role="button"
                   aria-expanded="{{ $hrUserMenuOpen ? 'true' : 'false' }}"
                   aria-controls="userManagement">
                    <span class="nav-link-main">
                        <i class="bi bi-people-fill"></i>
                        <span>User Management</span>
                    </span>
                    <i class="bi bi-chevron-down nav-chevron"></i>
                </a>

                <div class="collapse {{ $hrUserMenuOpen ? 'show' : '' }}" id="userManagement">
                    <ul class="sidebar-submenu">
                        <li class="nav-item">
                            <a href="{{ route('hr_admin.employee_directory') }}" class="nav-link sub-link {{ request()->routeIs('hr_admin.employee_directory') ? 'active' : '' }}">
                                <i class="bi bi-person-lines-fill"></i>
                                <span>Employee Directory</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('hr_admin.teamlead_assignment') }}" class="nav-link sub-link {{ request()->routeIs('hr_admin.teamlead_assignment') ? 'active' : '' }}">
                                <i class="bi bi-person-check-fill"></i>
                                <span>TL Assignment</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('hr_admin.department.index') }}" class="nav-link sub-link {{ request()->routeIs('hr_admin.department.*') ? 'active' : '' }}">
                                <i class="bi bi-diagram-3-fill"></i>
                                <span>Departments</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link justify-content-between {{ $hrLeaveMenuOpen ? 'parent-active' : '' }}"
                   data-bs-toggle="collapse"
                   href="#hrLeaveMenu"
                   role="button"
                   aria-expanded="{{ $hrLeaveMenuOpen ? 'true' : 'false' }}"
                   aria-controls="hrLeaveMenu">
                    <span class="nav-link-main">
                        <i class="bi bi-calendar-event-fill"></i>
                        <span>Leave Management</span>
                    </span>
                    <i class="bi bi-chevron-down nav-chevron"></i>
                </a>

                <div class="collapse {{ $hrLeaveMenuOpen ? 'show' : '' }}" id="hrLeaveMenu">
                    <ul class="sidebar-submenu">
                        <li class="nav-item">
                            <a href="{{ route('hr_admin.employee_leave.index') }}" class="nav-link sub-link {{ request()->routeIs('hr_admin.employee_leave.*') || request()->routeIs('hr.leave.show') ? 'active' : '' }}">
                                <i class="bi bi-list-check"></i>
                                <span>Leave Requests</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('hrm.leave.tl_review') }}" class="nav-link sub-link {{ request()->routeIs('hrm.leave.tl_review') ? 'active' : '' }}">
                                <i class="bi bi-person-badge"></i>
                                <span>Team Lead Leaves</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('hr_admin.leave.create') }}" class="nav-link sub-link {{ request()->routeIs('hr_admin.leave.create') ? 'active' : '' }}">
                                <i class="bi bi-plus-circle"></i>
                                <span>My Leave Request</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('hr_admin.leave.history') }}" class="nav-link sub-link {{ request()->routeIs('hr_admin.leave.history') ? 'active' : '' }}">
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
        <a href="{{ route('hr_admin.employee.create') }}" class="btn btn-brand w-100 py-2 shadow-sm">
            <i class="bi bi-plus-lg me-2"></i>New Hire
        </a>
    </div>

    <div class="sidebar-bottom mt-4">
        <hr class="sidebar-divider">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('hr_profile.edit') }}" class="nav-link {{ request()->routeIs('hr_profile.*') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill"></i>
                    <span>Settings</span>
                </a>
            </li>

            <li class="nav-item">
                <form method="POST" action="{{ route('hr_admin.logout') }}">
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
