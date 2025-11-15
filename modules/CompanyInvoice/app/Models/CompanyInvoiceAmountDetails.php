<?php

namespace CompanyInvoice\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyInvoiceAmountDetails extends Model
{
    use HasFactory;
    public $table = 'company_invoices_amount_details';
    protected $fillable = [
        'company_invoice_id',
        'rate_without_gst',
        'rate_with_gst',
        'discount',
        'hsn_sac_code',
        'hsn_sac_description',
        'quantity',
    ];  
    public function companyInvoice()
    {
        return $this->belongsTo(CompanyInvoice::class, 'company_invoice_id', 'id');
    }  
}
