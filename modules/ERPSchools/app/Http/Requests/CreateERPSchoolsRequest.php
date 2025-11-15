<?php

namespace ERPSchools\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateERPSchoolsRequest extends FormRequest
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
            'school_name' => 'required|string|max:200',
            'subdomain' => [
                'required',
                'string',
                'max:20',
                'regex:/^[a-zA-Z][a-zA-Z0-9-]*$/'
            ],
            'address' => 'required|string|max:200',
        ];
    }
}
