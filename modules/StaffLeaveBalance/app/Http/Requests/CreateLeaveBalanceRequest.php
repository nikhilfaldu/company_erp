<?php

namespace StaffLeaveBalance\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use StaffLeaveType\Models\LeaveType;

class CreateLeaveBalanceRequest extends FormRequest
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
        $leaveTypes = LeaveType::where('leave_name', '!=', 'lwp')->pluck('max_apply', 'leave_name')->toArray();
        
        $rules = [
            'user_id' => 'nullable|numeric',
            'for_year' => 'nullable|numeric',
        ];

        foreach ($leaveTypes as $leaveName => $maxApply) {
            $rules[$leaveName] = "required|numeric|max:$maxApply";
        }

        return $rules;
    }
}
