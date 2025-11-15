<?php

namespace ExpenseSupplier\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateExpenseSupplierRequest extends FormRequest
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
        return [
            'supplier_name' => 'required|string|max:200',
            'remarks' => 'nullable|string|max:200',
            'email' => 'nullable|email|max:200',
            "contact_no_1"    => "required|numeric|digits_between:7,13",
            "contact_no_2"    => "nullable|numeric|digits_between:7,13",
            'address' => 'nullable|string|max:254',
            'supply_items' => 'nullable|string|max:200',
        ];
    }
}
