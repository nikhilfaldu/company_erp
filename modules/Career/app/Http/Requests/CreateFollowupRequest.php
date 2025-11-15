<?php

namespace Career\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateFollowupRequest extends FormRequest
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
            'notes' => 'required|string|max:200',
            "date"    => "required|date",
            "time"    => "required|string|max:200",
        ];
    }
}
