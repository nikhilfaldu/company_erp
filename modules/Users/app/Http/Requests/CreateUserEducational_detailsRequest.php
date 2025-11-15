<?php

namespace Users\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateUsereducational_detailsRequest extends FormRequest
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
            'college_school_name.*' => 'required|string|max:255',
            'degree.*' => 'required|string|max:255',
            'percentage.*' => 'required|numeric|min:0|max:100',
            'pass_out_year.*' => 'required|integer|min:1900|max:' . date('Y'),
        ];
    }
}
