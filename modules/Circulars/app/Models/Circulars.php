<?php

namespace Circulars\Models;

use Illuminate\Database\Eloquent\Model;
use Users\Models\User;

class Circulars extends Model
{
    public $table = 'circulars';
    protected $fillable = [
        'title',
        'file',
        'status',
        'created_by',
    ];
    

    public function createdby()
    {
        return $this->belongsTo(User::class,'created_by', 'id');
    }

}
