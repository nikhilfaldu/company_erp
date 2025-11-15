<?php

namespace ExpenseType\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseType extends Model
{
    use HasFactory;
    public $table = 'expense_type';

    protected $fillable = [
        'expense_type',
        'remarks',
        'created_by',
    ];
}
