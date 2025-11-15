<?php

namespace ERPSchools\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ERPSchoolsDeployment extends Model
{
    use HasFactory;

    public $table = 'schools_deployment';
    protected $fillable = [
        'school_id',
        'created_by',
    ];
}
