@extends('admin.layouts.admin')

@section('title', 'Leave Request Detail - Skills Hut Ltd')

@push('styles')
<style>
    .page-title    { font-family:'Outfit',sans-serif; font-size:1.6rem; font-weight:700; color:#1A1A1A; }
    .page-subtitle { font-size:0.85rem; color:#7F7F7F; }

    .breadcrumb-custom     { font-size:0.78rem; color:#7F7F7F; display:flex; align-items:center; gap:6px; margin-bottom:20px; }
    .breadcrumb-custom a   { color:#FF5E2B; text-decoration:none; }
    .breadcrumb-custom a:hover { text-decoration:underline; }
    .breadcrumb-custom i   { font-size:0.65rem; color:#B2ADA7; }

    .info-card     { background:#fff; border:1px solid #E2E0DD; border-radius:14px; padding:28px; }
    .section-title { font-family:'Outfit',sans-serif; font-size:0.95rem; font-weight:700; color:#1A1A1A; padding-bottom:12px; border-bottom:1px solid #F4F4F0; margin-bottom:20px; display:flex; align-items:center; gap:8px; }
    .section-title i { color:#FF5E2B; }

    .info-row            { display:flex; padding:10px 0; border-bottom:1px solid #F4F4F0; }
    .info-row:last-child { border-bottom:none; }
    .info-label          { font-size:0.78rem; font-weight:700; color:#7F7F7F; text-transform:uppercase; letter-spacing:.5px; width:180px; flex-shrink:0; }
    .info-value          { font-size:0.88rem; color:#1A1A1A; flex:1; }

    .status-banner         { border-radius:10px; padding:14px 20px; display:flex; align-items:center; gap:10px; margin-bottom:24px; font-size:.88rem; font-weight:600; }
    .status-banner.pending  { background:#FFFBEB; border:1px solid #FDE68A; color:#92400E; }
    .status-banner.approved { background:#ECFDF5; border:1px solid #A7F3D0; color:#065F46; }
    .status-banner.rejected { background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; }

    .badge-pending   { background:#FEF3C7; color:#D97706; border-radius:20px; font-size:.75rem; font-weight:700; padding:3px 12px; }
    .badge-approved  { background:#ECFDF5; color:#059669; border-radius:20px; font-size:.75rem; font-weight:700; padding:3px 12px; }
    .badge-rejected  { background:#FEF2F2; color:#DC2626; border-radius:20px; font-size:.75rem; font-weight:700; padding:3px 12px; }
    .badge-recommended     { background:#ECFDF5; color:#059669; border-radius:20px; font-size:.75rem; font-weight:700; padding:3px 12px; }
    .badge-not-recommended { background:#FEF2F2; color:#DC2626; border-radius:20px; font-size:.75rem; font-weight:700; padding:3px 12px; }
    .badge-tl-pending      { background:#FEF3C7; color:#D97706; border-radius:20px; font-size:.75rem; font-weight:700; padding:3px 12px; }

    .tl-note-box { background:#F8FAFC; border:1px solid #E2E0DD; border-radius:10px; padding:14px 16px; font-size:.85rem; color:#4A4A4A; line-height:1.6; border-left:3px solid #FF5E2B; }

    .btn-approve { background:#059669; color:#fff; border:none; border-radius:8px; padding:11px 28px; font-size:.9rem; font-weight:600; transition:all .2s; display:inline-flex; align-items:center; gap:6px; width:100%; justify-content:center; }
    .btn-approve:hover { background:#047857; color:#fff; }

    .btn-reject { background:#fff; color:#DC2626; border:1px solid #DC2626; border-radius:8px; padding:11px 28px; font-size:.9rem; font-weight:600; transition:all .2s; display:inline-flex; align-items:center; gap:6px; width:100%; justify-content:center; }
    .btn-reject:hover { background:#FEF2F2; }

    .btn-back { background:#fff; color:#4A4A4A; border:1px solid #E2E0DD; border-radius:8px; padding:11px 28px; font-size:.9rem; font-weight:600; transition:all .2s; text-decoration:none; display:inline-flex; align-items:center; gap:6px; }
    .btn-back:hover { background:#FAF9F6; color:#4A4A4A; }

    .duration-badge { background:#EBF3FF; color:#1D4ED8; border-radius:8px; font-size:.85rem; font-weight:700; padding:5px 14px; display:inline-block; }
    .attachment-btn { background:#F4F4F0; border:1px solid #E2E0DD; border-radius:8px; color:#4A4A4A; font-size:.82rem; font-weight:600; padding:8px 16px; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:all .2s; }
    .attachment-btn:hover { background:#E2E0DD; color:#1A1A1A; }
    .emp-photo { width:80px; height:80px; border-radius:10px; object-fit:cover; border:2px solid #E2E0DD; }
</style>
@endpush

@section('content')
@php
    $requesterName = $leave->employee->name ?? ($leave->requester->name ?? 'Unknown');
    $requesterEmail = $leave->employee->email ?? ($leave->requester->email ?? '—');
    $requesterPhone = $leave->employee->phone ?? '—';
    $requesterRoleLabel = $leave->employee->designation ?? match($leave->requester_type) {
        'hr' => 'HR Admin',
        'tl' => 'Team Lead',
        default => 'Employee',
    };
    $requesterDept = $leave->employee?->department?->name ?? match($leave->requester_type) {
        'hr' => 'Human Resources',
        'tl' => 'Team Lead',
        default => '—',
    };
    $requesterEmpId = $leave->employee->employee_id ?? strtoupper($leave->requester_type ?? 'STAFF');

    $bannerClass = match($leave->status) {
        'approved' => 'approved',
        'rejected' => 'rejected',
        default    => 'pending',
    };
    $bannerIcon = match($leave->status) {
        'approved' => 'bi-check-circle-fill',
        'rejected' => 'bi-x-circle-fill',
        default    => 'bi-hourglass-split',
    };
    $bannerText = match($leave->status) {
        'approved' => 'This leave request has been approved.',
        'rejected' => 'This leave request has been rejected.',
        default    => 'This leave request is awaiting final decision.',
    };
@endphp

<div class="breadcrumb-custom">
    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <i class="bi bi-chevron-right"></i>
    <a href="{{ route('admin.employee_leave.index') }}">Leave Requests</a>
    <i class="bi bi-chevron-right"></i>
    <span>{{ $requesterName }} — #{{ $leave->id }}</span>
</div>

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h1 class="page-title mb-1">Leave Request Detail</h1>
        <p class="page-subtitle mb-0">Review full workflow history before making a final decision.</p>
    </div>
    <a href="{{ route('admin.employee_leave.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

@if(session('success'))
    <div class="alert border-0 rounded-3 mb-3" style="background:#ECFDF5; color:#059669; font-size:.88rem;">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
    </div>
@endif

<div class="status-banner {{ $bannerClass }}">
    <i class="bi {{ $bannerIcon }}"></i>
    {{ $bannerText }}
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="info-card mb-4">
            <div class="section-title">
                <i class="bi bi-person-fill"></i> Requester Information
            </div>
            <div class="d-flex align-items-center gap-3 mb-3">
                <img src="{{ ($leave->employee && $leave->employee->profile_picture)
                             ? asset('storage/'.$leave->employee->profile_picture)
                             : asset('images/avatar.png') }}"
                     class="emp-photo" alt="{{ $requesterName }}">
                <div>
                    <div style="font-size:1rem; font-weight:700; color:#1A1A1A;">{{ $requesterName }}</div>
                    <div style="font-size:.82rem; color:#FF5E2B; font-weight:600;">{{ $requesterRoleLabel }}</div>
                    <div style="font-size:.78rem; color:#7F7F7F;">{{ $requesterDept }} &nbsp;·&nbsp; {{ $requesterEmpId }}</div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-value">{{ $requesterEmail }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Phone</div>
                <div class="info-value">{{ $requesterPhone }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Department</div>
                <div class="info-value">{{ $requesterDept }}</div>
            </div>
        </div>

        <div class="info-card mb-4">
            <div class="section-title">
                <i class="bi bi-calendar2-check-fill"></i> Leave Details
            </div>
            <div class="info-row">
                <div class="info-label">Leave Type</div>
                <div class="info-value">{{ $leave->leaveType->name ?? '—' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">From Date</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($leave->from_date)->format('d M Y') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">To Date</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($leave->to_date)->format('d M Y') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Duration</div>
                <div class="info-value">
                    <span class="duration-badge">{{ $leave->duration }} {{ $leave->duration == 1 ? 'day' : 'days' }}</span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Reason</div>
                <div class="info-value">{{ $leave->reason }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Submitted</div>
                <div class="info-value">{{ optional($leave->created_at)->format('d M Y, h:i A') ?? '—' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Attachment</div>
                <div class="info-value">
                    @if($leave->attachment)
                        <a href="{{ route('leave.attachment.show', $leave) }}" target="_blank" class="attachment-btn">
                            <i class="bi bi-paperclip"></i> View Document
                        </a>
                    @else
                        <span style="color:#B2ADA7;">No attachment</span>
                    @endif
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Status</div>
                <div class="info-value">
                    @if($leave->status === 'approved')
                        <span class="badge-approved">Approved</span>
                    @elseif($leave->status === 'rejected')
                        <span class="badge-rejected">Rejected</span>
                    @else
                        <span class="badge-pending">Pending</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="info-card">
            <div class="section-title">
                <i class="bi bi-person-check-fill"></i> Review Trail (Team Lead &amp; HR)
            </div>
            <div class="info-row">
                <div class="info-label">TL Status</div>
                <div class="info-value">
                    @if($leave->requester_type === 'hr')
                        <span class="badge-tl-pending">Not Applicable (HR Request)</span>
                    @elseif($leave->tl_status === 'recommended')
                        <span class="badge-recommended">Recommended</span>
                    @elseif($leave->tl_status === 'not_recommended')
                        <span class="badge-not-recommended">Not Recommended</span>
                    @elseif($leave->tl_status === 'skipped')
                        <span class="badge-tl-pending">Skipped (No Department TL)</span>
                    @else
                        <span class="badge-tl-pending">Awaiting TL</span>
                    @endif
                </div>
            </div>
            @if($leave->tl_note)
            <div class="info-row">
                <div class="info-label">TL Note</div>
                <div class="info-value"><div class="tl-note-box">{{ $leave->tl_note }}</div></div>
            </div>
            @endif
            <div class="info-row">
                <div class="info-label">HR Review</div>
                <div class="info-value">
                    @if($leave->requester_type === 'hr')
                        <span class="badge-tl-pending">Direct to Super Admin</span>
                    @elseif($leave->hr_status === 'recommended')
                        <span class="badge-recommended">Reviewed &amp; Recommended by HR</span>
                    @elseif(in_array($leave->hr_status, ['not_recommended', 'rejected']))
                        <span class="badge-not-recommended">Declined by HR</span>
                    @else
                        <span class="badge-tl-pending">Pending HR Review</span>
                    @endif
                </div>
            </div>
            @if($leave->hr_note)
            <div class="info-row">
                <div class="info-label">HR / Admin Note</div>
                <div class="info-value"><div class="tl-note-box">{{ $leave->hr_note }}</div></div>
            </div>
            @endif
        </div>
    </div>

    <div class="col-12 col-lg-4">
        @if($leave->status === 'pending')
        <div class="info-card mb-4" style="border-color:rgba(255,94,43,.2); background:#FFF8F5;">
            <div class="section-title">
                <i class="bi bi-shield-check"></i> Super Admin Final Decision
            </div>
            <p style="font-size:.82rem; color:#7F7F7F; margin-bottom:20px;">
                @if($leave->hr_status === 'recommended')
                    HR has reviewed and recommended this leave request.
                @elseif($leave->tl_status === 'recommended')
                    Team Lead has recommended this leave request.
                @elseif($leave->requester_type === 'hr')
                    Direct leave request submitted by HR.
                @else
                    Awaiting review — Super Admin override available.
                @endif
            </p>

            <div class="d-flex flex-column gap-2">
                <form method="POST" action="{{ route('admin.leave.approve', $leave->id) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-approve">
                        <i class="bi bi-check-lg"></i> Approve Leave
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.leave.reject', $leave->id) }}" id="adminShowRejectForm">
                    @csrf @method('PATCH')
                    <textarea name="hr_note" id="adminNoteField"
                              placeholder="Rejection reason (required)..."
                              style="display:none; width:100%; border:1px solid #FECACA; border-radius:8px; padding:10px; font-size:.82rem; margin-bottom:8px; resize:none;"
                              rows="3"></textarea>
                    <button type="button" class="btn-reject" onclick="toggleAdminReject()">
                        <i class="bi bi-x-lg"></i> Reject Leave
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="info-card mb-4 text-center">
            <i class="bi bi-{{ $leave->status === 'approved' ? 'check-circle-fill' : 'x-circle-fill' }}"
               style="font-size:2rem; color:{{ $leave->status === 'approved' ? '#059669' : '#DC2626' }};"></i>
            <p style="font-size:.85rem; color:#7F7F7F; margin-top:10px; margin-bottom:0;">
                This leave has been {{ $leave->status }}.
                @if($leave->hr_note)
                    <br><strong>Note:</strong> {{ $leave->hr_note }}
                @endif
            </p>
        </div>
        @endif

        <div class="info-card">
            <div class="section-title">
                <i class="bi bi-bar-chart-fill"></i> Leave Summary
            </div>
            @php
                if ($leave->requester_type === 'hr') {
                    $used = \App\Models\Leave::where('requester_type', 'hr')
                        ->where('requester_id', $leave->requester_id)
                        ->where('leave_type_id', $leave->leave_type_id)
                        ->where('status', 'approved')
                        ->sum('duration');
                } else {
                    $used = \App\Models\Leave::where('employee_id', $leave->employee_id)
                        ->where('leave_type_id', $leave->leave_type_id)
                        ->where('status', 'approved')
                        ->sum('duration');
                }
                $allowed   = $leave->leaveType->days_allowed ?? 0;
                $remaining = max(0, $allowed - $used);
            @endphp
            <div class="info-row">
                <div class="info-label">Leave Type</div>
                <div class="info-value">{{ $leave->leaveType->name ?? '—' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Allowed</div>
                <div class="info-value">{{ $allowed }} days/year</div>
            </div>
            <div class="info-row">
                <div class="info-label">Used</div>
                <div class="info-value" style="color:#DC2626; font-weight:600;">{{ $used }} days</div>
            </div>
            <div class="info-row">
                <div class="info-label">Remaining</div>
                <div class="info-value" style="color:#059669; font-weight:600;">{{ $remaining }} days</div>
            </div>
            <div class="info-row">
                <div class="info-label">Requesting</div>
                <div class="info-value" style="color:#D97706; font-weight:600;">{{ $leave->duration }} days</div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleAdminReject() {
    const note = document.getElementById('adminNoteField');
    const form = document.getElementById('adminShowRejectForm');
    if (note.style.display !== 'none') {
        if (!note.value.trim()) {
            note.style.border = '1px solid #DC2626';
            note.focus();
            return;
        }
        form.submit();
    } else {
        note.style.display = 'block';
        note.focus();
    }
}
</script>
@endpush
@endsection
