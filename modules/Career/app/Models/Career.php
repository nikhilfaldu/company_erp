<?php

namespace Career\Models;

use Career\Models\CareerExperienceDetail;
use Classroom\Models\Classroom;
use Department\Models\Department;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Career extends Model
{
    // use HasFactory, SoftDeletes;
    use HasFactory;
    public $table = 'career';
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'contact_number',
        'email',
        'date',
        'title',
        'upload_file',
        'message',
        'status',
        'address',
        'date_of_birth',
        'marital_status',
        'college_name',
        'qualification',
        'specialization',
        'hobbies',
        'current_salary',
        'expected_salary',
    ];

    public function careerFollowups()
    {
        return $this->hasMany(CareerFollowup::class, 'career_id', 'id');
    }
    public function experienceDetails()
    {
        return $this->hasMany(CareerExperienceDetail::class, 'career_id', 'id');
    }
}
