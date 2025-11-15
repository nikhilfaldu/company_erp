<?php

namespace Years\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YearWithUser extends Model
{
    use HasFactory;

    public $table = 'year_with_user';
    protected $fillable = [
        'year_id',
        'user_id',
    ];
}
