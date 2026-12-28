<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'employee_id',
        'leave_id',
        'requested_by',
        'message',
        'status',
        'department_ids',
        'action',
        'read_at',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function leave()
    {
        return $this->belongsTo(Leave::class);
    }

    public function hrAdmin()
    {
        return $this->belongsTo(HrAdmin::class, 'requested_by');
    }
}
