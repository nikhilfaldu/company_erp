<?php

namespace Users\Models;

use Illuminate\Database\Eloquent\Model;


class UserShifts extends Model
{
    protected $fillable = [
        'shift_start_time',
        'shift_end_time',
        'shift_half_time',
        'user_id'
    ];
}
