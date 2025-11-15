<?php

namespace StaffLeaveApproval\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;
use StaffLeaveBalance\Models\LeaveBalance;
use StaffLeaveType\Models\LeaveType;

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

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $leaveBalance = LeaveBalance::where('user_id', $this->input('created_by'))
                ->where('for_year', date('Y'))
                ->first();
    
            $start_date = Carbon::parse($this->input('start_date'));
            $end_date = Carbon::parse($this->input('end_date'));
            $interval = $start_date->diff($end_date);
            $requested_days = $interval->days + 1;
    
            $leaveTypeId = $this->input('leave_type');
    
            $leaveType = LeaveType::where('id', $leaveTypeId)
                ->where('leave_name', '!=', 'lwp')
                ->first();
    
            if ($leaveBalance && $leaveType) {
    
                $availableBalance = $leaveBalance->balance ?? 0;
    
                if ($requested_days > $availableBalance) {
                    $validator->errors()->add(
                        'end_date',
                        $leaveType->leave_name . ' Not Allowed More Than Leave Balance (' . $availableBalance . ').'
                    );
                }
            }
        });
    }

}
