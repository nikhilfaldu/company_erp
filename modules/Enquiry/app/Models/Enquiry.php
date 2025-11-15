<?php

namespace Enquiry\Models;

use Classroom\Models\Classroom;
use Department\Models\Department;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enquiry extends Model
{
    use HasFactory, SoftDeletes;
    public $table = 'enquiry';
    protected $fillable = [
        'enquiry_for',
        'first_name',
        'middle_name',
        'last_name',
        'contact_number',
        'email',
        'address',
        'comment',
        'status',
        'school_name',
        'class_name',
        'type',
        'enquiry_for'
    ];

    public function enquiryFollowups()
    {
        return $this->hasMany(EnquiryFollowup::class, 'enquiry_id', 'id');
    }
}
