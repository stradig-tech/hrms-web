<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Leave extends Model
{
    use SoftDeletes;

    protected $table = 'leaves';

    protected $fillable = [
        'employee_id', 'leave_type_id', 'from_date', 'to_date',
        'duration', 'reason', 'attachment', 'is_showcase',
        'tl_status', 'tl_note', 'status', 'hr_note',
        'requester_type', 'requester_id', 'hr_status',
    ];

    protected function casts(): array
    {
        return [
            'from_date'   => 'date',
            'to_date'     => 'date',
            'duration'    => 'integer',
            'is_showcase' => 'boolean',
        ];
    }

    public function requester()
    {
        return $this->morphTo(__FUNCTION__, 'requester_type', 'requester_id');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function notifications()
    {
        return $this->hasMany(LeaveNotification::class);
    }
}
