<?php

namespace Expense\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateExpenseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'description' => 'required|string|max:200',
            'invoice_no' => 'nullable|string|max:200',
            'payment_date' => 'required|string|max:200',
            'expense_type_id' => 'required|numeric',
            'file.*' => 'nullable|mimes:pdf,xlsx,xls,txt,doc,docx,png,jpg,jpeg|max:4096',
            'payment_mode' => 'required|string|max:200',
            'cheque_no' => 'nullable|string|max:200',
            'reference_no' => 'nullable|string|max:200',
            'supplier_id' => 'required|numeric',
            'supply_items' => 'nullable|string|max:255',
        ];

        if (!$this->input('credit_amount') && !$this->input('debit_amount')) {
            $rules['credit_amount'] = 'required|numeric';
            $rules['debit_amount'] = 'required|numeric';
        } else {
            $rules['credit_amount'] = 'nullable|numeric';
            $rules['debit_amount'] = 'nullable|numeric';
        }

        return $rules;
    }
}
