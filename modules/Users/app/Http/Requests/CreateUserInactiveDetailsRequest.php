<?php

namespace Users\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateUserInactiveDetailsRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'last_working_day'     => 'required|date',
            'notice_period_served' => 'required',
            'notice_period_days'   => 'nullable|integer|min:0',
            'resignation_reason'   => 'required|string|max:255',
            'other_reason_text'    => 'nullable|string|max:1000',
            'termination_reason'   => 'nullable|string|max:1000',
            'handover_completed'   => 'required',
        ];
    }
}
