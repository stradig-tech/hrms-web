<?php

namespace App\Http\Controllers\TeamLead;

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
        $leaveTypes = LeaveType::where('is_active', 1)->get();
        return view('team_lead.leave.create', compact('leaveTypes'));
    }

    public function store(Request $request, LeaveRulesService $rules, LeaveNotificationService $notifications)
    {
        $tl = auth('tl')->user();

        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'from_date'     => 'required|date',
            'to_date'       => 'required|date|after_or_equal:from_date',
            'reason' => [
                'required', 'string', 'max:1000',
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

        if ($rules->hasOverlap($validated['from_date'], $validated['to_date'], 'tl', $tl->id, $tl->employee_id)) {
            return back()->withErrors([
                'from_date' => 'You already have a pending or approved leave overlapping these dates.',
            ])->withInput();
        }

        $year      = Carbon::parse($validated['from_date'])->year;
        $remaining = $rules->remainingBalance((int) $validated['leave_type_id'], $year, 'tl', $tl->id, $tl->employee_id);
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
            DB::transaction(function () use ($tl, $validated, $duration, $attachmentPath, $notifications) {
                $leave = Leave::create([
                    'employee_id'    => $tl->employee_id,
                    'requester_type' => 'tl',
                    'requester_id'   => $tl->id,
                    'leave_type_id'  => $validated['leave_type_id'],
                    'from_date'      => $validated['from_date'],
                    'to_date'        => $validated['to_date'],
                    'duration'       => $duration,
                    'reason'         => $validated['reason'],
                    'attachment'     => $attachmentPath,
                    'tl_status'      => 'not_applicable',
                    'tl_note'        => 'Self-applied by Team Lead — routed directly to HR.',
                    'status'         => 'pending',
                    'hr_status'      => 'pending',
                ]);

                $notifications->notifyHrOnTlSubmit($leave, $tl->name);
            });
        } catch (Throwable $e) {
            if ($attachmentPath) {
                Storage::disk($privateDisk)->delete($attachmentPath);
            }
            throw $e;
        }

        return redirect()->route('team_lead.dashboard')
            ->with('success', 'Leave request submitted successfully.');
    }
}
