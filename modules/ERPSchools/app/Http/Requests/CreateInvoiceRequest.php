<?php

namespace ERPSchools\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateInvoiceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'school_id' => 'required|exists:schools_erp,id',
            'invoice_date' => 'required|date',
            'state' => 'required|string|max:100',
            'gst_no' => 'nullable|string|regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/',
            'pan_no' => 'nullable|string|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'student_qty' => 'required|integer|min:1',
            'rate' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0|max:100',
        ];
    }
}