<?php

namespace Career\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Users\Models\User;

class CareerStatues extends Model
{
    use HasFactory;
    public $table = 'career_statues';
    protected $fillable = [
        'career_id',
        'status',
        'created_at',
        'created_by',
        'updated_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by'); 
    }
}