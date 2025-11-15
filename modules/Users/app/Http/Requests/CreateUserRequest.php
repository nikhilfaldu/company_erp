<?php

namespace Users\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateUserRequest extends FormRequest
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
        $userId = $this->user ? $this->user : null;
        return [
                'first_name' => 'required|string|max:200',
                'last_name' => 'required|string|max:200',
                'mobile_number' => 'required|numeric|digits_between:0,12',
                'alternate_mobile_number' => 'nullable|numeric|digits_between:0,12',
                'email' => [
                    'required',
                    'email',
                    'max:200',
                    $userId ? Rule::unique('users', 'email')->ignore($userId) : 'unique:users,email',
                ],
                'department_id' => 'required|numeric',

                'roles' => 'required',
        ];
    }
}
