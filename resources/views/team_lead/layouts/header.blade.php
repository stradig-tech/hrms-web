@php
    $tlUser = auth('tl')->user();
    $tlAvatar = !empty($tlUser?->profile_picture) && \Illuminate\Support\Facades\Storage::disk('public')->exists($tlUser->profile_picture)
        ? asset('storage/' . $tlUser->profile_picture)
        : asset('images/avatar.png');
    $tlNotifications = \App\Models\LeaveNotification::where('recipient_type', 'tl')
        ->where('recipient_id', auth('tl')->id() ?? 0)
        ->with('leave.employee')
        ->latest()
        ->take(10)
        ->get();

    $iconMap = [
        'leave_submitted'    => ['icon' => 'bi-calendar-plus',  'class' => 'submitted'],
        'tl_recommended'     => ['icon' => 'bi-check-circle',   'class' => 'recommended'],
        'tl_not_recommended' => ['icon' => 'bi-x-circle',       'class' => 'not_recommended'],
        'hr_approved'        => ['icon' => 'bi-check-circle-fill', 'class' => 'approved'],
        'hr_rejected'        => ['icon' => 'bi-x-circle-fill',  'class' => 'rejected'],
        'leave_request'      => ['icon' => 'bi-calendar-plus',  'class' => 'submitted'],
    ];

    $tlUnreadCount = $tlNotifications->whereNull('read_at')->count();
@endphp

<header class="app-header">
    <div class="header-left">
        <button class="mobile-sidebar-toggle" id="mobileSidebarToggle" type="button" aria-label="Toggle Menu">
            <i class="bi bi-list"></i>
        </button>

        <div class="topbar-welcome d-none d-sm-flex">
            <div class="welcome-text text-truncate">
                Welcome back, <strong>{{ auth('tl')->user()->name ?? 'Team Lead' }}</strong> 👋
            </div>
        </div>
    </div>

    <div class="header-controls">

        <div class="dropdown">
            <button class="btn btn-control position-relative {{ $tlUnreadCount > 0 ? 'active' : '' }}"
                    id="notif-btn"
                    data-bs-toggle="dropdown"
                    data-bs-auto-close="outside"
                    aria-expanded="false"
                    aria-label="Notifications">
                <i class="bi bi-bell fs-5"></i>
                @if($tlUnreadCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                          style="font-size:.6rem; padding:3px 5px;">
                        {{ $tlUnreadCount > 99 ? '99+' : $tlUnreadCount }}
                    </span>
                @endif
            </button>

            <div class="dropdown-menu dropdown-menu-end notif-dropdown mt-2">
                <div class="notif-header">
                    <span class="notif-header-title">
                        Notifications
                        @if($tlUnreadCount > 0)
                            <span class="badge rounded-pill ms-1"
                                  style="background:#FF5E2B; font-size:.65rem;">
                                {{ $tlUnreadCount }}
                            </span>
                        @endif
                    </span>
                    <form method="POST" action="{{ route('team_lead.notifications.mark-all-read', auth('tl')->id()) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="notif-mark-all">
                            Mark all as read
                        </button>
                    </form>
                </div>

                <div class="notif-list">
                    @forelse($tlNotifications as $notif)
                    @php
                        $map      = $iconMap[$notif->type] ?? ['icon' => 'bi-bell', 'class' => 'default'];
                        $isUnread = is_null($notif->read_at);
                    @endphp
                    <div class="notif-item {{ $isUnread ? 'unread' : '' }}"
                         onclick="markRead({{ $notif->id }}, this)">
                        <div class="notif-icon {{ $map['class'] }}">
                            <i class="bi {{ $map['icon'] }}"></i>
                        </div>
                        <div class="notif-body">
                            <div class="notif-msg {{ $isUnread ? 'unread' : '' }}">
                                {{ $notif->message }}
                            </div>
                            <div class="notif-time">
                                {{ $notif->created_at->diffForHumans() }}
                            </div>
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

                @if($tlNotifications->count() > 0)
                <div class="notif-footer">
                    <a href="{{ route('team_lead.notifications.index') }}">
                        View all notifications
                    </a>
                </div>
                @endif
            </div>
        </div>

        <div class="vr mx-1 d-none d-sm-block" style="height:24px;"></div>

        {{-- ── Profile Dropdown ── --}}
        <div class="dropdown" id="user-profile-dropdown">
            <button class="btn btn-profile"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="header-profile-info d-none d-sm-flex">
                    <span class="header-profile-name">{{ auth('tl')->user()->name }}</span>
                    <span class="header-profile-role">Team Lead</span>
                </div>
                <img src="{{ $tlAvatar }}"
                     alt="TL Avatar"
                     class="header-profile-avatar">
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <li>
                    <a class="dropdown-item py-2" href="{{ route('team_lead.profile') }}">
                        <i class="bi bi-person-fill me-2"></i> My Profile
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('team_lead.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 text-danger">
                            <i class="bi bi-box-arrow-left me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>
</header>

@push('scripts')
<script>
function markRead(notifId, element) {
    fetch(`/team_lead/notifications/${notifId}/read`, {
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

        // Badge update
        const badge = document.querySelector('#notif-btn .badge');
        if (badge) {
            const count = parseInt(badge.textContent) - 1;
            if (count <= 0) {
                badge.remove();
                document.getElementById('notif-btn').classList.remove('active');
            } else {
                badge.textContent = count;
            }
        }
    });
}
</script>
@endpush