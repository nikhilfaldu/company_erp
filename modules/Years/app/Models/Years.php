<?php

namespace Years\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Years extends Model
{
    use HasFactory, SoftDeletes;
    public $table = 'years';
    protected $fillable = [
        'year_name',
        'start_date',
        'end_date',
        'status',
    ];
}
