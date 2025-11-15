<?php

namespace ExpenseType\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateExpenseTypeRequest extends FormRequest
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
            'expense_type' => 'required|string|max:200',
            'remarks' => 'required|string|max:200',
        ];
    }
}
