<?php

namespace StaffLeaveApply\Models;

use Illuminate\Database\Eloquent\Model;
use StaffLeaveType\Models\LeaveType;
use Users\Models\User;

class LeaveApply extends Model
{
    public $table = 'staff_leaves';
    protected $fillable = [
        'created_by',
        'leave_date',
        'total_days',
        'reason',
        'leave_type_id',
        'first_leave_approver_name',
        'first_leave_status',
        'final_status',
        'second_leave_status',
    ];

    public function leave_type()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id', 'id');
    }

    public function createdby()
    {
        return $this->belongsTo(User::class, 'created_by', 'id')->select('id', 'first_name', 'last_name');
    }

    public function lwpLeaves()
    {
        return $this->hasMany(LeaveApply::class, 'created_by', 'id')
            ->where('final_status', 'Approved');
    }
}
