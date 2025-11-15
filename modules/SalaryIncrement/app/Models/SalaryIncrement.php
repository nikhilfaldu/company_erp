<?php

namespace SalaryIncrement\Models;

use Illuminate\Database\Eloquent\Model;
use Users\Models\User;

class SalaryIncrement extends Model
{
    public $table = 'salary_increment';
    protected $fillable = [
        'user_id',
        'salary',
        'effective_date',
        'description',
        'created_by',
    ];

    public function getEffectiveDateAttribute($value)
    {
        return date('d-M-Y',strtotime($value));
    }

    public function salary_users()
    {
        return $this->belongsTo(User::class,'user_id', 'id');
    }

}
