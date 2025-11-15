<?php

namespace RanndassEnquiry\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateRanndassEnquiryRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|digits:10',
            'school_name' => 'required|string|max:255',
            'students_strength' => 'required|integer|min:1',
            'city' => 'required|string|max:255',
            'about' => 'required|string',
        ];
    }
}
