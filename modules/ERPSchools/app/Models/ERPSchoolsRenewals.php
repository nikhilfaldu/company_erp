<?php

namespace ERPSchools\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ERPSchoolsRenewals extends Model
{
    use HasFactory;

    public $table = 'schools_erp_renewals';
    protected $fillable = [
        'school_id',
        'start_date',
        'end_date',
        'intake_by',
    ];
}
