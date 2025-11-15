<?php

namespace RanndassEnquiry\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RanndassEnquiry extends Model
{
    use HasFactory;

    protected $table = 'ranndass_enquiries';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'school_name',
        'students_strength',
        'city',
        'about',
        'email_sent', 
    ];
}