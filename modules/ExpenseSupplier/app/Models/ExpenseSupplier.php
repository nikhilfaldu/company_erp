<?php

namespace ExpenseSupplier\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenseSupplier extends Model
{
    use HasFactory;
    use SoftDeletes;
    public $table = 'expense_supplier';

    protected $fillable = [
        'supplier_name',
        'contact_no_1',
        'contact_no_2',
        'address',
        'email',
        'remarks',
        'supply_items',
        'created_by',
    ];
}
