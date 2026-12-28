@extends('hr.layouts.hr')

@section('title', 'Departments - Skills Hut Ltd')

@push('styles')
<style>
    .page-title { font-family: 'Outfit', sans-serif; font-size: 1.85rem; font-weight: 800; color: #1A1A1A; letter-spacing: -0.4px; }
    .page-subtitle { font-size: 0.88rem; color: #7F7F7F; }
    .btn-add { background: #FF5E2B; color: #fff; border: none; border-radius: 8px; font-weight: 700; font-size: 0.88rem; padding: 10px 20px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .btn-add:hover { background: #E04B1A; color: #fff; }
    .kpi-card { border: 1px solid #E2E0DD; border-radius: 12px; background: #fff; padding: 20px 24px; height: 100%; }
    .kpi-label { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #7F7F7F; margin-bottom: 6px; }
    .kpi-value { font-family: 'Outfit', sans-serif; font-size: 2rem; font-weight: 700; color: #1A1A1A; }
    .insight-card { border-radius: 12px; background: #FF5E2B; padding: 20px 24px; height: 100%; }
    .insight-label { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: rgba(255,255,255,0.78); margin-bottom: 6px; }
    .insight-text { font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 700; color: #fff; line-height: 1.4; }
    .dept-table-wrap { border: 1px solid #E2E0DD; border-radius: 12px; overflow-x: auto; background: #fff; }
    .dept-table { width: 100%; margin: 0; min-width: 620px; }
    .dept-table thead th { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #7F7F7F; padding: 14px 20px; border-bottom: 1px solid #E2E0DD; background: #fff; }
    .dept-table tbody tr { border-bottom: 1px solid #F4F4F0; }
    .dept-table tbody tr:last-child { border-bottom: none; }
    .dept-table tbody tr:hover { background: #FAF9F6; }
    .dept-table td { padding: 16px 20px; vertical-align: middle; font-size: 0.88rem; color: #1A1A1A; }
    .dept-name { font-weight: 700; font-size: 0.92rem; display: flex; align-items: center; gap: 10px; }
    .dept-accent { width: 3px; height: 22px; background: #FF5E2B; border-radius: 2px; flex-shrink: 0; }
    .dept-accent.inactive { background: #E2E0DD; }
    .emp-badge { border: 1px solid #E2E0DD; border-radius: 6px; padding: 3px 10px; font-size: 0.8rem; font-weight: 600; color: #1A1A1A; background: #FAF9F6; display: inline-block; }
    .btn-action { background: none; border: none; color: #7F7F7F; padding: 5px 8px; border-radius: 6px; transition: all 0.2s; font-size: 1rem; text-decoration: none; display: inline-flex; align-items: center; }
    .btn-action:hover { background: #F4F4F0; color: #FF5E2B; }
    .btn-action.delete:hover { color: #dc3545; }
    .badge-active { background: #ECFDF5; color: #059669; font-size: 0.72rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; }
    .badge-inactive { background: #F4F4F0; color: #7F7F7F; font-size: 0.72rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; }
    .pagination-wrap { padding: 14px 20px; border-top: 1px solid #E2E0DD; font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #7F7F7F; }
</style>
@endpush

@section('content')
    @if(session('success'))
        <div class="alert alert-success py-2 px-3 mb-3 rounded-3" style="font-size:0.88rem;">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger py-2 px-3 mb-3 rounded-3" style="font-size:0.88rem;">
            <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
        </div>
    @endif

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="page-title mb-1">Departments</h1>
            <p class="page-subtitle mb-0">Add and organize departments for upcoming hires and team assignments.</p>
        </div>
        <a href="{{ route('hr_admin.department.create') }}" class="btn-add flex-shrink-0">
            <i class="bi bi-plus-lg"></i> Add Department
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="kpi-card">
                <div class="kpi-label">Total Depts</div>
                <div class="kpi-value">{{ str_pad($departments->count(), 2, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="kpi-card">
                <div class="kpi-label">Active Depts</div>
                <div class="kpi-value">{{ str_pad($departments->where('status', 'active')->count(), 2, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="insight-card">
                <div class="insight-label">Hiring Tip</div>
                <div class="insight-text">You can also create new departments directly while adding a New Hire.</div>
            </div>
        </div>
    </div>

    <div class="dept-table-wrap">
        <table class="dept-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Department Name</th>
                    <th>Description</th>
                    <th>Employees</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $department)
                <tr>
                    <td style="color:#B2ADA7; font-size:0.78rem;">{{ $loop->iteration }}</td>
                    <td>
                        <div class="dept-name">
                            <span class="dept-accent {{ $department->status === 'inactive' ? 'inactive' : '' }}"></span>
                            {{ $department->name }}
                        </div>
                    </td>
                    <td style="color:#7F7F7F; font-size:0.82rem;">{{ $department->description ?? '—' }}</td>
                    <td><span class="emp-badge">{{ $department->employees_count ?? 0 }}</span></td>
                    <td>
                        @if($department->status === 'active')
                            <span class="badge-active">Active</span>
                        @else
                            <span class="badge-inactive">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('hr_admin.department.edit', $department->id) }}" class="btn-action" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('hr_admin.department.destroy', $department->id) }}" style="display:inline;" onsubmit="return confirm('Delete this department?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action delete" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5" style="color:#B2ADA7; font-size:0.88rem;">
                        <i class="bi bi-diagram-3 d-block mb-2" style="font-size:2rem;"></i>
                        No departments found. <a href="{{ route('hr_admin.department.create') }}" style="color:#FF5E2B;">Add one now.</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-wrap">Showing {{ $departments->count() }} Department(s)</div>
    </div>
@endsection
