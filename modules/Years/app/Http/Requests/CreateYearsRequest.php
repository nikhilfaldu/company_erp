<?php

namespace Years\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateYearsRequest extends FormRequest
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
            'year_name' => 'required|string|max:200',
            "start_date"    => "required|date",
            "end_date"    => "required|date",
        ];
    }
}
