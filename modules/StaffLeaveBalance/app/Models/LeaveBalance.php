<?php

namespace StaffLeaveBalance\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveBalance extends Model
{
    public $table = 'leave_balance';
    protected $fillable = [
        'user_id',
        'leave_type_id',
        'balance',
        'for_year',
    ];


    public function userName()
    {
        return $this->belongsTo(User::class,'user_id', 'id')->select('id','name');
    }

}
