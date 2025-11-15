<?php

namespace SalaryIncrement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateSalaryIncrementRequest extends FormRequest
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
            'effective_date' => 'required|string|max:200',
            'salary' => 'required|numeric|digits_between:0,12',
            'description' => 'nullable|string|max:200',
        ];
    }
}
