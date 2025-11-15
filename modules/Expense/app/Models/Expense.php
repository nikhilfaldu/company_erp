<?php

namespace Expense\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory;
    use SoftDeletes;
    public $table = 'expense';

    protected $fillable = [
        'expense_type_id',
        'supplier_id',
        'invoice_no',
        'description',
        'payment_date',
        'credit_amount',
        'debit_amount',
        'created_by',
        'attachment',
        'payment_mode',
        'cheque_no',
        'reference_no',
        'year_id',
    ];

    public function files()
    {
        return $this->hasMany(ExpenseFiles::class);
    }
}
