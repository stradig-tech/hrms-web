@php
    $employeeAuth = Auth::guard('employee')->user();
    $employeeAvatar = !empty($employeeAuth?->profile_picture) && \Illuminate\Support\Facades\Storage::disk('public')->exists($employeeAuth->profile_picture)
        ? asset('storage/' . $employeeAuth->profile_picture)
        : asset('images/avatar.png');

    $empNotifications = \App\Models\LeaveNotification::where('recipient_type', 'employee')
        ->where('recipient_id', $employeeAuth->id ?? 0)
        ->with('leave.leaveType')
        ->latest()
        ->take(10)
        ->get();

    $iconMap = [
        'hr_approved' => ['icon' => 'bi-check-circle-fill', 'class' => 'approved'],
        'hr_rejected' => ['icon' => 'bi-x-circle-fill',     'class' => 'rejected'],
    ];

    $unreadCount = $empNotifications->whereNull('read_at')->count();
    $hour = \Carbon\Carbon::now()->hour;
    $greeting = match(true) {
        $hour < 12 => 'Good Morning',
        $hour < 17 => 'Good Afternoon',
        default    => 'Good Evening',
    };
@endphp

<header class="app-header">
    <div class="header-left">
        <button class="mobile-sidebar-toggle" type="button" aria-label="Toggle Menu">
            <i class="bi bi-list"></i>
        </button>

        {{-- Welcome Message --}}
        <div class="topbar-welcome d-none d-sm-flex">
            <div class="welcome-text text-truncate">
                {{ $greeting }}, <strong>{{ $employeeAuth->name ?? 'Employee' }}</strong> 👋
            </div>
            <div class="welcome-date">
                <i class="bi bi-calendar3 me-1"></i>
                <span id="currentDate"></span>
                <span class="mx-2 text-muted">•</span>
                <i class="bi bi-clock me-1"></i>
                <span id="currentTime"></span>
            </div>
        </div>
    </div>

    <div class="header-controls">

        {{-- ── Notification Dropdown ── --}}
        <div class="dropdown">
            <button class="btn btn-control position-relative {{ $unreadCount > 0 ? 'active' : '' }}"
                    id="btn-notifications"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="outside"
                    aria-expanded="false"
                    aria-label="Notifications">
                <i class="bi bi-bell fs-5"></i>
                @if($unreadCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                          style="font-size:.6rem; padding:3px 5px;">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                @endif
            </button>

            <div class="dropdown-menu dropdown-menu-end notif-dropdown mt-2">
                <div class="notif-header">
                    <span class="notif-header-title">
                        Notifications
                        @if($unreadCount > 0)
                            <span class="badge rounded-pill ms-1" style="background:#FF5E2B; font-size:.65rem;">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </span>
                    <form method="POST" action="{{ route('employee.notifications.mark-all-read') }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="notif-mark-all">Mark all as read</button>
                    </form>
                </div>

                <div class="notif-list">
                    @forelse($empNotifications as $notif)
                    @php
                        $map      = $iconMap[$notif->type] ?? ['icon' => 'bi-bell', 'class' => 'default'];
                        $isUnread = is_null($notif->read_at);
                    @endphp
                    <div class="notif-item {{ $isUnread ? 'unread' : '' }}"
                         onclick="markEmployeeNotifRead({{ $notif->id }}, this)">
                        <div class="notif-icon {{ $map['class'] }}">
                            <i class="bi {{ $map['icon'] }}"></i>
                        </div>
                        <div class="notif-body">
                            <div class="notif-msg {{ $isUnread ? 'unread' : '' }}">
                                {{ $notif->message }}
                            </div>
                            <div class="notif-time">{{ $notif->created_at->diffForHumans() }}</div>
                        </div>
                        @if($isUnread)
                            <div class="notif-dot"></div>
                        @endif
                    </div>
                    @empty
                    <div class="notif-empty">
                        <i class="bi bi-bell-slash"></i>
                        No notifications yet
                    </div>
                    @endforelse
                </div>

                @if($empNotifications->count() > 0)
                <div class="notif-footer">
                    <a href="{{ route('employee.notifications.index') }}">View all notifications</a>
                </div>
                @endif
            </div>
        </div>

        <div class="vr mx-1 d-none d-sm-block" style="height: 24px;"></div>

        <div class="dropdown" id="user-profile-dropdown">
            <button class="btn btn-profile" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="header-profile-info d-none d-sm-flex">
                    <span class="header-profile-name">{{ $employeeAuth->name }}</span>
                    <span class="header-profile-role">Employee</span>
                </div>
                <img src="{{ $employeeAvatar }}"
                     alt="Employee Avatar"
                     class="header-profile-avatar">
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <li>
                    <a class="dropdown-item py-2" href="{{ route('employee.profile') }}">
                        <i class="bi bi-person-fill me-2"></i>My Profile
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('employee.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 text-danger">
                            <i class="bi bi-box-arrow-left me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

@push('scripts')
<script>
// ✅ Live Date & Time
function updateDateTime() {
    const now = new Date();

    const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateStr = now.toLocaleDateString('en-US', dateOptions);

    const timeStr = now.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    });

    const dateEl = document.getElementById('currentDate');
    const timeEl = document.getElementById('currentTime');

    if (dateEl) dateEl.textContent = dateStr;
    if (timeEl) timeEl.textContent = timeStr;
}

updateDateTime();
setInterval(updateDateTime, 1000);

// ✅ Notification Mark as Read
function markEmployeeNotifRead(notifId, element) {
    fetch(`/employee/notifications/${notifId}/read`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
        }
    }).then(() => {
        element.classList.remove('unread');
        element.querySelector('.notif-msg')?.classList.remove('unread');
        const dot = element.querySelector('.notif-dot');
        if (dot) dot.remove();

        const badge = document.querySelector('#btn-notifications .badge');
        if (badge) {
            const count = parseInt(badge.textContent) - 1;
            if (count <= 0) {
                badge.remove();
                document.getElementById('btn-notifications').classList.remove('active');
            } else {
                badge.textContent = count;
            }
        }
    });
}
</script>
@endpush