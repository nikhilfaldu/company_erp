<?php

namespace Users\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class UserDetails extends Model
{
    use SoftDeletes;

    public $table = 'users_details';

    protected $fillable = [
        'user_id',
        'short_name',
        'image',
        'father_name',
        'mother_name',
        'marital_status',
        'spouse_name',
        'gender',
        'date_of_birth',
        
        'present_address',
        'permanent_address',
        
        'designation',
        'joining_date',
        'current_activity',
        'other_experience',
        
        'bank',
        'bank_branch',
        'ifsc_code',
        'bank_ac_number',
        'name_as_per_bank_account',
        'pan_number',
        'aadhar_number',
        'epf_number',
        'epf_join_date',
        'nominee_name',
        'nominee_relation',
        'nominee_dob',
    ];
}
