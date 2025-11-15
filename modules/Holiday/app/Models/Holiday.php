<?php

namespace Holiday\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    public $table = 'holidays';
    protected $fillable = [
        'holiday_name',
        'date',
        'year_id'
    ];
}
