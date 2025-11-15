<?php

namespace ERPSchools\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ERPSchools extends Model
{
    use HasFactory;

    public $table = 'schools_erp';
    protected $fillable = [
        'school_name',
        'subdomain',
        'logo',
        'address',
        'db_name',
    ];

    public function contact()
    {
        return $this->hasOne(ERPSchoolsContact::class,'school_id', 'id');
    }

    public function invoice()
    {
        return $this->hasOne(ERPSchoolsInvoice::class,'school_id', 'id');
    }

    public function deployment()
    {
        return $this->hasOne(ERPSchoolsDeployment::class,'school_id', 'id');
    }

    public function renewals()
    {
        return $this->hasMany(ERPSchoolsRenewals::class,'school_id', 'id');
    }
}
