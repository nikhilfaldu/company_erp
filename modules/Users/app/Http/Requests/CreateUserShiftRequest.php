<?php

namespace Users\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateUserShiftRequest extends FormRequest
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
            'shift_start_time' => 'required|max:200',
            'shift_end_time' => 'required|max:200',
            'shift_half_time' => 'required|max:200',
        ];
    }
}
