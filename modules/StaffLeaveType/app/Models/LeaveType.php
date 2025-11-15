<?php

namespace StaffLeaveType\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    public $table = 'leave_type';
    protected $fillable = [
        'leave_name',
        'max_apply',
    ];

}
