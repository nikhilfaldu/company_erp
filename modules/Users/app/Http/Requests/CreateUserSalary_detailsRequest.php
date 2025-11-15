<?php

namespace Users\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateUserSalary_detailsRequest extends FormRequest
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
            'name_as_per_bank_account' => 'required|string|max:255',
            'bank' => 'required|string|max:255',
            'bank_branch' => 'required|string|max:255',
            'ifsc_code' => 'required|string|max:12',
            'bank_ac_number' => 'required|numeric',
        ];
    }
}
