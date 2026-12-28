<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Leave;
use Illuminate\Support\Facades\Storage;

class LeaveAttachmentController extends Controller
{
    public function show(Leave $leave)
    {
        abort_unless($leave->attachment, 404);

        $this->authorizeAccess($leave);

        $privateDisk = config('hrm.private_attachments_disk', 'local');

        if (Storage::disk($privateDisk)->exists($leave->attachment)) {
            return Storage::disk($privateDisk)->response($leave->attachment);
        }

        // Backwards compatibility for attachments uploaded before private disk migration
        if (Storage::disk('public')->exists($leave->attachment)) {
            return Storage::disk('public')->response($leave->attachment);
        }

        abort(404, 'Attachment file not found.');
    }

    protected function authorizeAccess(Leave $leave): void
    {
        if (auth('web')->check() || auth('Hr')->check()) {
            return;
        }

        if (auth('tl')->check()) {
            $tl = auth('tl')->user();
            if ($leave->requester_type === 'tl' && (int) $leave->requester_id === (int) $tl->id) {
                return;
            }
            $deptIds = Department::where('hod_id', $tl->employee_id)->pluck('id')->all();
            if ($leave->employee && in_array($leave->employee->department_id, $deptIds, true)) {
                return;
            }
            abort(403, 'You are not authorized to view this attachment.');
        }

        if (auth('employee')->check()) {
            $employee = auth('employee')->user();
            if ((int) $leave->employee_id === (int) $employee->id) {
                return;
            }
            abort(403, 'You are not authorized to view this attachment.');
        }

        abort(401);
    }
}
