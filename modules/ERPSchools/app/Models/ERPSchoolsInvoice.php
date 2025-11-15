<?php

namespace ERPSchools\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ERPSchoolsInvoice extends Model
{
    use HasFactory;
    public $table = 'schools_erp_invoice_details';
    protected $fillable = [
        'school_id',
        'invoice_date',
        'state',
        'gst_no',
        'pan_no',
        'student_qty',
        'rate',
        'discount'
    ];

    public function school()
    {
        return $this->belongsTo(ERPSchools::class,'school_id','id');
    }
}
