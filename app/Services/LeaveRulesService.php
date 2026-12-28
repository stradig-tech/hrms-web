<?php

namespace App\Services;

use App\Models\Leave;
use App\Models\LeaveType;
use Carbon\Carbon;

class LeaveRulesService
{
    /**
     * Count working days between $from and $to (inclusive), excluding configured weekend days.
     * Defaults to Bangladesh weekend: Friday (5) and Saturday (6).
     */
    public function calculateWorkingDays(string|\DateTimeInterface $from, string|\DateTimeInterface $to, ?array $weekendDays = null): int
    {
        $weekend = $weekendDays ?? config('hrm.weekend_days', [Carbon::FRIDAY, Carbon::SATURDAY]);
        $start   = Carbon::parse($from)->startOfDay();
        $end     = Carbon::parse($to)->startOfDay();

        if ($end->lt($start)) {
            return 0;
        }

        $days = 0;
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            if (! in_array($cursor->dayOfWeekIso, $weekend, true)) {
                $days++;
            }
            $cursor->addDay();
        }

        return $days;
    }

    /**
     * Remaining balance for a leave type in the given calendar year.
     */
    public function remainingBalance(
        int $leaveTypeId,
        int $year,
        string $requesterType,
        int $requesterId,
        ?int $employeeId = null,
        ?int $excludeLeaveId = null
    ): int {
        $leaveType = LeaveType::find($leaveTypeId);
        if (! $leaveType) {
            return 0;
        }

        $usedQuery = Leave::query()
            ->where('leave_type_id', $leaveTypeId)
            ->where('status', 'approved')
            ->whereYear('from_date', $year)
            ->when($excludeLeaveId, fn ($q) => $q->where('id', '!=', $excludeLeaveId));

        $this->scopeRequester($usedQuery, $requesterType, $requesterId, $employeeId);

        $used = (int) $usedQuery->sum('duration');

        return max(0, (int) $leaveType->days_allowed - $used);
    }

    /**
     * Check whether the requester already has an overlapping pending or approved leave.
     */
    public function hasOverlap(
        string $fromDate,
        string $toDate,
        string $requesterType,
        int $requesterId,
        ?int $employeeId = null,
        ?int $excludeLeaveId = null
    ): bool {
        $query = Leave::query()
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('from_date', '<=', $toDate)
            ->whereDate('to_date', '>=', $fromDate)
            ->when($excludeLeaveId, fn ($q) => $q->where('id', '!=', $excludeLeaveId));

        $this->scopeRequester($query, $requesterType, $requesterId, $employeeId);

        return $query->exists();
    }

    protected function scopeRequester($query, string $requesterType, int $requesterId, ?int $employeeId): void
    {
        $query->where(function ($q) use ($requesterType, $requesterId, $employeeId) {
            $q->where(function ($q2) use ($requesterType, $requesterId) {
                $q2->where('requester_type', $requesterType)
                   ->where('requester_id', $requesterId);
            });

            if ($employeeId !== null) {
                $q->orWhere('employee_id', $employeeId);
            }
        });
    }
}
