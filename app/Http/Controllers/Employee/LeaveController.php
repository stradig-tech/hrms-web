<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Services\LeaveNotificationService;
use App\Services\LeaveRulesService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class LeaveController extends Controller
{
    public function create()
    {
        $employeeId  = auth('employee')->id();
        $currentYear = now()->year;

        $leaveTypes = LeaveType::where('is_active', 1)->get();

        $usedByType = Leave::where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->whereYear('from_date', $currentYear)
            ->selectRaw('leave_type_id, SUM(duration) as used_days')
            ->groupBy('leave_type_id')
            ->pluck('used_days', 'leave_type_id');

        $pendingByType = Leave::where('employee_id', $employeeId)
            ->where('status', 'pending')
            ->whereYear('from_date', $currentYear)
            ->selectRaw('leave_type_id, SUM(duration) as pending_days')
            ->groupBy('leave_type_id')
            ->pluck('pending_days', 'leave_type_id');

        $totalAllowed    = $leaveTypes->sum('days_allowed');
        $totalUsed       = $usedByType->sum();
        $remainingLeaves = max(0, $totalAllowed - $totalUsed);

        $annual = $leaveTypes->first(fn ($t) => str_contains(strtolower($t->name), 'annual'));
        $sick   = $leaveTypes->first(fn ($t) => str_contains(strtolower($t->name), 'sick'));
        $casual = $leaveTypes->first(fn ($t) => str_contains(strtolower($t->name), 'casual'));

        $annualUsed    = $annual ? ($usedByType[$annual->id] ?? 0) : 0;
        $annualBalance = $annual ? max(0, $annual->days_allowed - $annualUsed) : 0;
        $sickUsed      = $sick   ? ($usedByType[$sick->id] ?? 0)   : 0;
        $casualUsed    = $casual ? ($usedByType[$casual->id] ?? 0) : 0;

        return view('employee.leave.create', compact(
            'leaveTypes', 'remainingLeaves',
            'annual', 'sick', 'casual',
            'annualBalance', 'annualUsed', 'sickUsed', 'casualUsed',
            'usedByType', 'pendingByType'
        ));
    }

    public function store(Request $request, LeaveRulesService $rules)
    {
        $employee = auth('employee')->user();

        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'from_date'     => 'required|date',
            'to_date'       => 'required|date|after_or_equal:from_date',
            'reason' => [
                'required',
                'string',
                'max:1000',
                function ($attribute, $value, $fail) {
                    $words = preg_split('/\s+/u', trim($value), -1, PREG_SPLIT_NO_EMPTY);
                    if (count($words) < 5) {
                        $fail('The reason must contain at least 5 words.');
                    }
                },
            ],
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $duration = $rules->calculateWorkingDays($validated['from_date'], $validated['to_date']);
        if ($duration < 1) {
            return back()->withErrors([
                'to_date' => 'Selected date range must include at least 1 working day.',
            ])->withInput();
        }

        if ($rules->hasOverlap($validated['from_date'], $validated['to_date'], 'employee', $employee->id, $employee->id)) {
            return back()->withErrors([
                'from_date' => 'You already have a pending or approved leave overlapping these dates.',
            ])->withInput();
        }

        $year      = Carbon::parse($validated['from_date'])->year;
        $remaining = $rules->remainingBalance((int) $validated['leave_type_id'], $year, 'employee', $employee->id, $employee->id);
        if ($duration > $remaining) {
            return back()->withErrors([
                'leave_type_id' => "Insufficient leave balance. Requested {$duration} day(s), but only {$remaining} day(s) remain for {$year}.",
            ])->withInput();
        }

        $privateDisk    = config('hrm.private_attachments_disk', 'local');
        $attachmentPath = $request->hasFile('attachment')
            ? $request->file('attachment')->store('leave_attachments', $privateDisk)
            : null;

        try {
            $leave = DB::transaction(function () use ($employee, $validated, $duration, $attachmentPath) {
                $created = Leave::create([
                    'employee_id'    => $employee->id,
                    'requester_type' => 'employee',
                    'requester_id'   => $employee->id,
                    'leave_type_id'  => $validated['leave_type_id'],
                    'from_date'      => $validated['from_date'],
                    'to_date'        => $validated['to_date'],
                    'duration'       => $duration,
                    'reason'         => $validated['reason'],
                    'attachment'     => $attachmentPath,
                    'status'         => 'pending',
                    'tl_status'      => 'pending',
                ]);

                app(LeaveNotificationService::class)->notifyTlOnSubmit($created->load('employee.department'));

                return $created;
            });
        } catch (Throwable $e) {
            if ($attachmentPath) {
                Storage::disk($privateDisk)->delete($attachmentPath);
            }
            throw $e;
        }

        return redirect()
            ->route('employee.dashboard')
            ->with('success', 'Leave request submitted successfully.');
    }

    public function edit(Leave $leave)
    {
        $employee    = auth('employee')->user();
        $currentYear = now()->year;

        abort_if((int) $leave->employee_id !== (int) $employee->id, 403);

        $this->authorizeEditWindow($leave);

        $leaveTypes = LeaveType::where('is_active', 1)->get();

        $usedByType = Leave::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->whereYear('from_date', $currentYear)
            ->selectRaw('leave_type_id, SUM(duration) as used_days')
            ->groupBy('leave_type_id')
            ->pluck('used_days', 'leave_type_id');

        $pendingByType = Leave::where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->whereYear('from_date', $currentYear)
            ->where('id', '!=', $leave->id)
            ->selectRaw('leave_type_id, SUM(duration) as pending_days')
            ->groupBy('leave_type_id')
            ->pluck('pending_days', 'leave_type_id');

        $remainingLeaves = max(0, $leaveTypes->sum('days_allowed') - $usedByType->sum());

        return view('employee.leave.edit', compact('leave', 'leaveTypes', 'usedByType', 'pendingByType', 'remainingLeaves'));
    }

    protected function authorizeEditWindow(Leave $leave): bool
    {
        if ($leave->status !== 'pending' || ($leave->tl_status ?? 'pending') !== 'pending') {
            abort(403, 'Only pending leave requests awaiting Team Lead review can be edited.');
        }

        if ($leave->to_date && Carbon::parse($leave->to_date)->endOfDay()->isPast()) {
            abort(403, 'Cannot edit a leave request for past dates.');
        }

        return true;
    }

    public function update(Request $request, Leave $leave, LeaveRulesService $rules)
    {
        $employee = auth('employee')->user();

        abort_if((int) $leave->employee_id !== (int) $employee->id, 403);

        $this->authorizeEditWindow($leave);

        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'from_date'     => 'required|date',
            'to_date'       => 'required|date|after_or_equal:from_date',
            'reason' => [
                'required',
                'string',
                'max:1000',
                function ($attribute, $value, $fail) {
                    $words = preg_split('/\s+/u', trim($value), -1, PREG_SPLIT_NO_EMPTY);
                    if (count($words) < 5) {
                        $fail('The reason must contain at least 5 words.');
                    }
                },
            ],
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $duration = $rules->calculateWorkingDays($validated['from_date'], $validated['to_date']);
        if ($duration < 1) {
            return back()->withErrors([
                'to_date' => 'Selected date range must include at least 1 working day.',
            ])->withInput();
        }

        if ($rules->hasOverlap($validated['from_date'], $validated['to_date'], 'employee', $employee->id, $employee->id, $leave->id)) {
            return back()->withErrors([
                'from_date' => 'You already have a pending or approved leave overlapping these dates.',
            ])->withInput();
        }

        $year      = Carbon::parse($validated['from_date'])->year;
        $remaining = $rules->remainingBalance((int) $validated['leave_type_id'], $year, 'employee', $employee->id, $employee->id, $leave->id);
        if ($duration > $remaining) {
            return back()->withErrors([
                'leave_type_id' => "Insufficient leave balance. Requested {$duration} day(s), but only {$remaining} day(s) remain for {$year}.",
            ])->withInput();
        }

        $privateDisk = config('hrm.private_attachments_disk', 'local');
        if ($request->hasFile('attachment')) {
            $oldAttachment = $leave->attachment;
            $validated['attachment'] = $request->file('attachment')->store('leave_attachments', $privateDisk);
            if ($oldAttachment) {
                Storage::disk($privateDisk)->delete($oldAttachment);
                Storage::disk('public')->delete($oldAttachment);
            }
        }

        $validated['duration'] = $duration;

        $leave->update($validated);

        return redirect()
            ->route('employee.dashboard')
            ->with('success', 'Leave request updated successfully.');
    }
}
