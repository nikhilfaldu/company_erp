<?php

namespace Enquiry\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EnquiryFollowup extends Model
{
    use HasFactory, SoftDeletes;
    public $table = 'enquiry_followups';
    protected $fillable = [
        'notes',
        'date',
        'time',
        'status',
        'enquiry_id',
        'created_by',
        'updated_by',
    ];
}
