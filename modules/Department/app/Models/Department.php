<?php

namespace Department\Models;

use Illuminate\Database\Eloquent\Model;
use Users\Models\User;

class Department extends Model
{
    public $table = 'department';
    protected $fillable = [
        'name',
        'head',
        'created_by',
        'educational',
        'year_id',
    ];


    public function headname()
    {
        return $this->belongsTo(User::class,'head', 'id');
    }

    public function createdby()
    {
        return $this->belongsTo(User::class,'created_by', 'id');
    }

}
