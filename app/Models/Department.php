<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'description', 'status', 'hod_id'];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }

    public function teamLead()
    {
        return $this->belongsTo(Tl::class, 'hod_id', 'employee_id');
    }

    public function hod(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'hod_id');
    }
}
