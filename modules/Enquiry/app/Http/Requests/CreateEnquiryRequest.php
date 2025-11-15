<?php

namespace Enquiry\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateEnquiryRequest extends FormRequest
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
            'type' => 'required|in:School,Classes,Student',
            'first_name' => 'required|string|max:200',
            'middle_name' => 'required|string|max:200',
            'last_name' => 'required|string|max:200',
            'email' => 'nullable|email|max:200',
            'comment' => 'nullable|string|max:1000',
            'contact_number' => 'required|numeric|digits:10',
            'address' => 'required|string|max:500',
            'type' => 'required|string',
        ];

        if ($this->input('type') === 'School') {
            $rules['school_name'] = 'required|string|max:255';
            $rules['enquiry_for'] = 'required|in:RannDass,Uest.in,Promotional';
        }

        if ($this->input('type') === 'Classes') {
            $rules['class_name'] = 'required|string|max:255';
            $rules['enquiry_for'] = 'required|in:RannDass,Uest.in,Promotional';
        }

        return $rules;
    }
}
