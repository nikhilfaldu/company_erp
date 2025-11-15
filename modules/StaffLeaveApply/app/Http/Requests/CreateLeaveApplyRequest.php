<?php

namespace StaffLeaveApply\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;
use StaffLeaveBalance\Models\LeaveBalance;

class CreateLeaveApplyRequest extends FormRequest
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
            'start_date' => 'required|string|max:200',
            'end_date' => 'required|string|max:200',
            'reason' => 'required|string|max:200',
            'leave_type' => 'required',
            'created_by' => 'required|numeric',
        ];
    }
}
