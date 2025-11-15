<?php

namespace ERPSchools\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ERPSchoolsContact extends Model
{
    use HasFactory;
    public $table = 'schools_erp_contact_details';
    protected $fillable = [
        'school_id',
        'contact_person',
        'mobile_number',
        'alternate_mobile_number',
        'email',
    ];
}
