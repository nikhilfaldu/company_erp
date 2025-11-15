<?php

namespace Users\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserEducationalDetails extends Model
{
    // use SoftDeletes;

    public $table = 'user_education_details';

    protected $fillable = [
        'user_id',
        'college_school_name',
        'degree',
        'percentage',
        'pass_out_year',
    ];
}
