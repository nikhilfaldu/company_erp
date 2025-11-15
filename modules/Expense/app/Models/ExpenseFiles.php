<?php

namespace Expense\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenseFiles extends Model
{
    use HasFactory;
    public $table = 'expense_files';

    protected $fillable = [
        'expense_id',
        'file',
    ];

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }
}
