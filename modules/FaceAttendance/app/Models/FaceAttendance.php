<?php

namespace FaceAttendance\Models;

use Illuminate\Database\Eloquent\Model;
use Users\Models\User;

class FaceAttendance extends Model
{
    public $table = 'face_attendance';
    protected $fillable = [
        'user_id',
        'time_in',
        'time_out',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
