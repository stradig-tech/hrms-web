<?php

namespace App\Services;

use App\Models\HrAdmin;
use App\Models\Leave;
use App\Models\LeaveNotification;
use App\Models\Notification;
use App\Models\Tl;
use App\Models\User;

class LeaveNotificationService
{
    public static function resolveDepartmentTl(?int $hodEmployeeId): ?Tl
    {
        if (!$hodEmployeeId) {
            return null;
        }

        return Tl::where('employee_id', $hodEmployeeId)->first();
    }

    public function notifyTlOnSubmit(Leave $leave): void
    {
        $employee   = $leave->employee;
        $department = $employee?->department;
        $tl         = self::resolveDepartmentTl($department?->hod_id);

        if ($tl) {
            LeaveNotification::create([
                'leave_id'       => $leave->id,
                'recipient_type' => 'tl',
                'recipient_id'   => $tl->id,
                'type'           => 'leave_submitted',
                'message'        => $employee->name . ' has submitted a leave request for ' . $leave->duration . ' day(s).',
            ]);
            return;
        }

        // No Team Lead assigned to this department: mark TL step skipped and notify HR directly
        $leave->update(['tl_status' => 'skipped']);

        HrAdmin::all()->each(function ($hr) use ($leave, $employee) {
            LeaveNotification::create([
                'leave_id'       => $leave->id,
                'recipient_type' => 'hr',
                'recipient_id'   => $hr->id,
                'type'           => 'leave_submitted',
                'message'        => ($employee->name ?? 'An employee') . ' submitted a leave request (no department Team Lead assigned).',
            ]);
        });
    }

    public function notifyOnTlRecommendation(Leave $leave, ?string $tlName = null): void
    {
        $employee = $leave->employee;
        $actor    = $tlName ?: ($employee?->department?->teamLead?->name ?? 'Team Lead');

        if ($leave->tl_status === 'recommended') {
            HrAdmin::all()->each(function ($hr) use ($leave, $actor, $employee) {
                LeaveNotification::create([
                    'leave_id'       => $leave->id,
                    'recipient_type' => 'hr',
                    'recipient_id'   => $hr->id,
                    'type'           => 'tl_recommended',
                    'message'        => $actor . ' recommended a leave request from ' . ($employee->name ?? 'an employee') . '.',
                ]);
            });

            if ($employee) {
                LeaveNotification::create([
                    'leave_id'       => $leave->id,
                    'recipient_type' => 'employee',
                    'recipient_id'   => $employee->id,
                    'type'           => 'leave_recommended',
                    'message'        => 'Your leave request was recommended by ' . $actor . ' and forwarded to HR.',
                ]);
            }
        } else {
            if ($employee) {
                LeaveNotification::create([
                    'leave_id'       => $leave->id,
                    'recipient_type' => 'employee',
                    'recipient_id'   => $employee->id,
                    'type'           => 'leave_not_recommended',
                    'message'        => 'Your leave request was declined by ' . $actor . '.',
                ]);
            }
        }
    }

    public function notifyHrOnTlSubmit(Leave $leave, string $tlName): void
    {
        HrAdmin::all()->each(function ($hr) use ($leave, $tlName) {
            LeaveNotification::create([
                'leave_id'       => $leave->id,
                'recipient_type' => 'hr',
                'recipient_id'   => $hr->id,
                'type'           => 'leave_request',
                'message'        => $tlName . ' (Team Lead) has submitted a leave request awaiting your recommendation.',
            ]);
        });
    }

    public function notifySuperAdminOnEscalation(Leave $leave, string $summary): void
    {
        User::whereIn('role', ['super_admin', 'admin'])->get()->each(function ($admin) use ($leave, $summary) {
            LeaveNotification::create([
                'leave_id'       => $leave->id,
                'recipient_type' => 'super_admin',
                'recipient_id'   => $admin->id,
                'type'           => 'leave_request',
                'message'        => $summary,
            ]);
        });

        Notification::create([
            'type'         => 'leave_escalation',
            'employee_id'  => $leave->employee_id,
            'leave_id'     => $leave->id,
            'requested_by' => auth('Hr')->id(),
            'message'      => $summary,
            'status'       => 'pending',
        ]);
    }

    public function notifyOnFinalDecision(Leave $leave, string $decidedByLabel = 'HR'): void
    {
        $action = $leave->status === 'approved' ? 'approved' : 'rejected';
        $type   = 'hr_' . $leave->status;

        if ($leave->requester_type === 'hr' && $leave->requester_id) {
            LeaveNotification::create([
                'leave_id'       => $leave->id,
                'recipient_type' => 'hr',
                'recipient_id'   => $leave->requester_id,
                'type'           => $type,
                'message'        => 'Your leave request has been ' . $action . ' by ' . $decidedByLabel . '.',
            ]);
        } elseif ($leave->requester_type === 'tl' && $leave->requester_id) {
            LeaveNotification::create([
                'leave_id'       => $leave->id,
                'recipient_type' => 'tl',
                'recipient_id'   => $leave->requester_id,
                'type'           => $type,
                'message'        => 'Your leave request has been ' . $action . ' by ' . $decidedByLabel . '.',
            ]);
        } elseif ($leave->employee) {
            $employee = $leave->employee;

            LeaveNotification::create([
                'leave_id'       => $leave->id,
                'recipient_type' => 'employee',
                'recipient_id'   => $employee->id,
                'type'           => $type,
                'message'        => 'Your leave request has been ' . $action . ' by ' . $decidedByLabel . '.',
            ]);

            $tl = self::resolveDepartmentTl($employee->department?->hod_id);
            if ($tl) {
                LeaveNotification::create([
                    'leave_id'       => $leave->id,
                    'recipient_type' => 'tl',
                    'recipient_id'   => $tl->id,
                    'type'           => $type,
                    'message'        => $employee->name . "'s leave request has been " . $action . ' by ' . $decidedByLabel . '.',
                ]);
            }
        }

        if ($decidedByLabel === 'Super Admin') {
            HrAdmin::all()->each(function ($hr) use ($leave, $action) {
                if ($leave->requester_type === 'hr' && (int) $leave->requester_id === (int) $hr->id) {
                    return;
                }
                $who = $leave->employee->name ?? ($leave->requester->name ?? 'Staff');
                LeaveNotification::create([
                    'leave_id'       => $leave->id,
                    'recipient_type' => 'hr',
                    'recipient_id'   => $hr->id,
                    'type'           => 'hr_' . $leave->status,
                    'message'        => $who . "'s leave request has been " . $action . ' by Super Admin.',
                ]);
            });

            Notification::where('type', 'leave_escalation')
                ->where('status', 'pending')
                ->where(function ($q) use ($leave) {
                    $q->where('leave_id', $leave->id);
                    if ($leave->employee_id) {
                        $q->orWhere(function ($legacy) use ($leave) {
                            $legacy->whereNull('leave_id')->where('employee_id', $leave->employee_id);
                        });
                    }
                })
                ->update(['status' => $action, 'read_at' => now()]);
        }
    }
}
