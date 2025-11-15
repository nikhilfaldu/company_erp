<?php

namespace SalaryGenerate\Models;

use Illuminate\Database\Eloquent\Model;
use Users\Models\User;

class SalaryGenerate extends Model
{
    public $table = 'salary_generate';
    protected $fillable = [
        'base_pay',
        'grade_pay',
        'DA',
        'HRA',
        'medical',
        'TA',
        'special_pay',
        'arrears',
        'epf',
        'it',
        'leave_days_lwp',
        'net_total',
        'user_id',
        'created_by',
        'for_month',
        'payment_status',
        'bond_amount',
        'lwp_deduction'
    ];
    

    public function createdby()
    {
        return $this->belongsTo(User::class,'created_by', 'id');
    }

    public function SalaryUser()
    {
        return $this->belongsTo(User::class,'user_id', 'id')->with('department', 'details');
    }

}
