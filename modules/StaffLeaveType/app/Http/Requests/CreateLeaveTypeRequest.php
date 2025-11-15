<?php

namespace StaffLeaveType\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateLeaveTypeRequest extends FormRequest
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
            'leave_name' => 'required|string|max:200',
            'max_apply' => ['required', 'integer', 'min:1', 'max:30'],
        ];
    }
}
