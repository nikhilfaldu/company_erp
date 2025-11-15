<?php

namespace Career\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CareerFollowup extends Model
{
    use HasFactory, SoftDeletes;
    public $table = 'career_folloups';
    protected $fillable = [
        'notes',
        'date',
        'time',
        'status',
        'career_id',
        'created_by',
        'updated_by',
    ];
}