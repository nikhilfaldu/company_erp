<?php

namespace SalaryGenerate\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateSalaryGenerateRequest extends FormRequest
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
            'base_pay' => 'required|numeric',
            'grade_pay' => 'required|numeric',
            'DA' => 'required|numeric',
            'HRA' => 'required|numeric',
            'medical' => 'required|numeric',
            'TA' => 'required|numeric',
            'special_pay' => 'required|numeric',
            'arrears' => 'required|numeric',
            'epf' => 'required|numeric',
            'it' => 'required|numeric',
            'bond_amount' => 'required|numeric',
            'leave_days_lwp' => 'required|numeric',
            'payment_status' => 'required',
        ];
    }
}
