<?php

namespace Career\Models;

use Career\Models\CareerFollowup;
use Classroom\Models\Classroom;
use Department\Models\Department;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CareerExperienceDetail extends Model
{
    // use HasFactory, SoftDeletes;
    use HasFactory;
    public $table = 'career_experience_details';
    protected $fillable = [
        'career_id',
        'work_experience',
        'previous_company',
        'start_duration',
        'end_duration',
        'designation',
    ];  
    public function career()
    {
        return $this->belongsTo(Career::class, 'career_id', 'id');
    }  
}
