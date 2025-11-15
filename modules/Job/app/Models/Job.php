<?php

namespace Job\Models;

use Illuminate\Database\Eloquent\Model;
use Users\Models\User;

class Job extends Model
{
    public $table = 'career_jobs';
    protected $fillable = [
        'job_title',
        'short_description',
        'description',
        'created_by',
    ];
    

    public function createdby()
    {
        return $this->belongsTo(User::class,'created_by', 'id');
    }

}
