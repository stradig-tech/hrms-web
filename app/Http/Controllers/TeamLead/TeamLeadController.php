<?php

namespace App\Http\Controllers\TeamLead;

use App\Http\Controllers\Controller;
use App\Models\Tl;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\LeaveType;

use App\Models\LeaveNotification;
use Illuminate\Http\Request;

class TeamLeadController extends Controller
{
   public function dashboard()
{
    $tl = auth('tl')->user();

    // FIX: আগে এখানে $tl->employee->department_id (শুধু নিজের department)
    // ব্যবহার হচ্ছিল। কিন্তু একজন TL একাধিক department এর HOD হতে পারে
    // (departments টেবিলের hod_id অনুযায়ী)। তাই সব department বের করতে হবে।
    $departmentIds = Department::where('hod_id', $tl->employee_id)->pluck('id');
    $managedDepartments = Department::whereIn('id', $departmentIds)->orderBy('name')->get();

    $members = Employee::whereIn('department_id', $departmentIds)->get();

    $leaveRequests = Leave::whereHas('employee', function ($q) use ($departmentIds) {
            $q->whereIn('department_id', $departmentIds);
        })
        ->where('tl_status', 'pending')
         ->where('requester_type', 'employee')   
        ->with(['employee', 'leaveType'])
        ->latest()
        ->paginate(5);

    $totalMembers  = $members->where('role', '!=', 'team_lead')->count();
    $activeOnLeave = Leave::whereIn('employee_id', $members->where('role', '!=', 'team_lead')->pluck('id'))
        ->where('status', 'approved')
        ->whereDate('from_date', '<=', today())
        ->whereDate('to_date', '>=', today())
        ->distinct('employee_id')
        ->count('employee_id');
    $pendingCount  = $leaveRequests->total();

    // Unread notifications for this TL
    $tlUnreadNotifications = LeaveNotification::where('recipient_type', 'tl')
        ->where('recipient_id', $tl->id)
        ->whereNull('read_at')
        ->latest()
        ->get();

    $tlUnreadCount = $tlUnreadNotifications->count();

    // ================= TL's own leave balance (like employee/HR dashboard) =================
    $leaveTypes = LeaveType::where('is_active', 1)->get();

    // Approved leave — type অনুযায়ী কতদিন নেওয়া হয়েছে
    $currentYear = now()->year;
    $usedByType = Leave::where(function ($q) use ($tl) {
            $q->where(function ($q2) use ($tl) {
                $q2->where('requester_type', 'tl')->where('requester_id', $tl->id);
            })->orWhere('employee_id', $tl->employee_id);
        })
        ->where('status', 'approved')
        ->whereYear('from_date', $currentYear)
        ->selectRaw('leave_type_id, SUM(duration) as used_days')
        ->groupBy('leave_type_id')
        ->pluck('used_days', 'leave_type_id');

    // নির্দিষ্ট type খোঁজো
    $annual = $leaveTypes->first(fn($t) => str_contains(strtolower($t->name), 'annual'));
    $sick   = $leaveTypes->first(fn($t) => str_contains(strtolower($t->name), 'sick'));
    $casual = $leaveTypes->first(fn($t) => str_contains(strtolower($t->name), 'casual'));

    // Used days per type
    $annualUsed = $annual ? ($usedByType[$annual->id] ?? 0) : 0;
    $sickUsed   = $sick   ? ($usedByType[$sick->id]   ?? 0) : 0;
    $casualUsed = $casual ? ($usedByType[$casual->id]  ?? 0) : 0;

    // Balances
    $annualBalance = $annual
        ? max(0, $annual->days_allowed - $annualUsed)
        : 0;
    $casualBalance = $casual
        ? max(0, $casual->days_allowed - $casualUsed)
        : 0;
    $sickBalance = $sick
        ? max(0, $sick->days_allowed - $sickUsed)
        : 0;

    // Total remaining — সব type এর allowed - used
    $totalAllowed    = $leaveTypes->sum('days_allowed');
    $totalUsed       = $usedByType->sum();
    $remainingLeaves = max(0, $totalAllowed - $totalUsed);

    // Recent leave history — TL এর নিজের last 5
    $recentLeaves = Leave::where(function ($q) use ($tl) {
            $q->where(function ($q2) use ($tl) {
                $q2->where('requester_type', 'tl')->where('requester_id', $tl->id);
            })->orWhere('employee_id', $tl->employee_id);
        })
        ->with('leaveType')
        ->latest()
        ->take(5)
        ->get();

    $members = $members->where('role', '!=', 'team_lead')->values();

    return view('team_lead.dashboard', compact(
        'leaveRequests',
        'members',
        'managedDepartments',
        'totalMembers',
        'activeOnLeave',
        'pendingCount',
        'tlUnreadNotifications',
        'tlUnreadCount',
        'leaveTypes',
        'annual', 'sick', 'casual',
        'annualBalance', 'casualBalance', 'sickBalance',
        'annualUsed', 'sickUsed', 'casualUsed',
        'remainingLeaves',
        'recentLeaves'
    ));
}

    public function memberIndex()
    {
        $tl = auth('tl')->user();

        // tl.employee_id যেটা employees.id কে point করে
        $employeeId = $tl->employee_id;

        // এই employee যে যে department-এর hod, সেগুলোর id বের করো
        $departmentIds = Department::where('hod_id', $employeeId)->pluck('id');

        // ঐ সব department-এর সব member (team_lead বাদে)
        $members = Employee::whereIn('department_id', $departmentIds)
            ->where('role', '!=', 'team_lead')
            ->latest()
            ->get();

        $departments = Department::whereIn('id', $departmentIds)->get();

        return view('team_lead.members.index', compact('members', 'departments'));
    }

    public function recommend_index()
    {
        $tl = auth('tl')->user();

        // TL এর single department_id এর বদলে HOD হিসেবে assign সব departments
        $departmentIds = Department::where('hod_id', $tl->employee_id)
            ->pluck('id');

        $query = Leave::with(['employee.department', 'leaveType'])
            ->where('requester_type', 'employee')
            ->whereHas('employee', function ($q) use ($departmentIds) {
                $q->whereIn('department_id', $departmentIds);
            });

        // Filter
        $filter = request('filter', 'pending');

        if ($filter === 'pending') {
            $query->where('tl_status', 'pending');
        } elseif ($filter === 'recommended') {
            $query->where('tl_status', 'recommended');
        } elseif ($filter === 'declined') {
            $query->where('tl_status', 'not_recommended');
        }

        $leaves = $query->latest()->paginate(15)->withQueryString();

        // KPI counts
        $baseQuery = Leave::where('requester_type', 'employee')
            ->whereHas('employee', function ($q) use ($departmentIds) {
                $q->whereIn('department_id', $departmentIds);
            });

        $pendingCount     = (clone $baseQuery)->where('tl_status', 'pending')->count();
        $recommendedCount = (clone $baseQuery)->where('tl_status', 'recommended')->count();
        $declinedCount    = (clone $baseQuery)->where('tl_status', 'not_recommended')->count();

        return view('team_lead.recommend.index', compact(
            'leaves', 'filter', 'pendingCount', 'recommendedCount', 'declinedCount'
        ));
    }

    protected function authorizeManagedLeave(Leave $leave): void
    {
        $tl = auth('tl')->user();
        $departmentIds = Department::where('hod_id', $tl->employee_id)->pluck('id')->all();

        $leave->loadMissing('employee');
        $isOwnLeave = $leave->requester_type === 'tl' && (int) $leave->requester_id === (int) $tl->id;
        $isManagedEmployeeLeave = $leave->requester_type === 'employee'
            && $leave->employee
            && in_array($leave->employee->department_id, $departmentIds, true);

        abort_unless($isOwnLeave || $isManagedEmployeeLeave, 403, 'You are not authorized to access this leave request.');
    }

    public function recommend(Request $request, Leave $leave)
    {
        $this->authorizeManagedLeave($leave);
        abort_if($leave->requester_type !== 'employee', 403, 'Only employee leave requests can be recommended by Team Lead.');
        abort_if($leave->status !== 'pending' || $leave->tl_status !== 'pending', 403, 'This leave request has already been reviewed.');

        $request->validate([
            'tl_note' => 'required|string|max:500',
        ]);

        $leave->update([
            'tl_status' => 'recommended',
            'tl_note'   => $request->tl_note,
        ]);

        app(\App\Services\LeaveNotificationService::class)
            ->notifyOnTlRecommendation($leave->fresh(['employee.department']), auth('tl')->user()->name ?? null);

        return back()->with('success', 'Leave recommended successfully.');
    }

    public function notRecommend(Request $request, Leave $leave)
    {
        $this->authorizeManagedLeave($leave);
        abort_if($leave->requester_type !== 'employee', 403, 'Only employee leave requests can be declined by Team Lead.');
        abort_if($leave->status !== 'pending' || $leave->tl_status !== 'pending', 403, 'This leave request has already been reviewed.');

        $request->validate([
            'tl_note' => 'required|string|max:500',
        ]);

        $leave->update([
            'tl_status' => 'not_recommended',
            'tl_note'   => $request->tl_note,
            'status'    => 'rejected',
        ]);

        app(\App\Services\LeaveNotificationService::class)
            ->notifyOnTlRecommendation($leave->fresh(['employee.department']), auth('tl')->user()->name ?? null);

        return back()->with('success', 'Leave declined.');
    }

    public function show(Leave $leave)
    {
        $this->authorizeManagedLeave($leave);
        $leave->load(['employee', 'leaveType']);
        return view('team_lead.leave.show', compact('leave'));
    }

    public function markNotificationRead($id)
    {
        $tl = auth('tl')->user();
        $notification = \App\Models\LeaveNotification::where('recipient_type', 'tl')
            ->where('recipient_id', $tl->id)
            ->find($id);

        if ($notification) {
            $notification->update(['read_at' => now()]);
        }

        return response()->json(['success' => true]);
    }

    public function markAllNotificationsRead()
    {
        $tl = auth('tl')->user();

        \App\Models\LeaveNotification::where('recipient_type', 'tl')
            ->where('recipient_id', $tl->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function notificationsIndex()
    {
        $tl     = auth('tl')->user();
        $filter = request('filter', 'all');

        $notifications = \App\Models\LeaveNotification::where('recipient_type', 'tl')
            ->where('recipient_id', $tl->id)
            ->when($filter === 'unread', fn($q) => $q->whereNull('read_at'))
            ->when($filter === 'read', fn($q) => $q->whereNotNull('read_at'))
            ->with('leave.employee.department')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('team_lead.notifications.index', compact('notifications'));
    }
}