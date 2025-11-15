<?php

namespace CompanyInvoice\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyInvoice extends Model
{
    use HasFactory;
    public $table = 'company_invoices';
    protected $fillable = [
        'invoice_date',
        'company_name',
        'company_address',
        'state',
        'gst_no',
        'pan_no',
    ];
    public function invoiceDetails()
    {
        return $this->hasMany(CompanyInvoiceAmountDetails::class, 'company_invoice_id');
    }
}
