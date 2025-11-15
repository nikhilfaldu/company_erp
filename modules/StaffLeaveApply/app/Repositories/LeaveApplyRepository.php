<?php

namespace StaffLeaveApply\Repositories;

use Illuminate\Support\Facades\Auth;
use StaffLeaveApply\Interfaces\LeaveApplyInterface;
use StaffLeaveApply\Models\LeaveApply;

class LeaveApplyRepository implements LeaveApplyInterface
{
    protected $leaveApply;
    public function __construct(LeaveApply $leaveApply)
    {
        $this->leaveApply = $leaveApply;
    }

    public function getAll($request)
    {
        $list = $this->leaveApply::with('leave_type')->where('created_by', $request->user_id)
            ->leftJoin('leave_type', 'staff_leaves.leave_type_id', '=', 'leave_type.id')
            ->select('staff_leaves.*', 'leave_type.leave_name as leave_type_name');

        if ($request->status) {
            $list = $list->where('final_status', $request->status);
        }
        if ($request->leave_type) {
            $list = $list->where('leave_type_id', $request->leave_type);
        }
        if ($request->start_date) {
            $list = $list->where('leave_date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $list = $list->where('leave_date', '<=', $request->end_date);
        }

        $list->whereDate("staff_leaves.leave_date", '>=', geActiveYearName()->start_date)
            ->whereDate("staff_leaves.leave_date", '<=', geActiveYearName()->end_date);

        searchColumn($request->input('columns'), $list);
        orderColumn($request, $list, 'staff_leaves.id');

        return $list;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('leave_type', function ($data) {
                return $data->leave_type_name;
            })
            ->addColumn('leave_date', function ($data) {
                return $data->leave_date;
            })
            ->addColumn('Reason', function ($data) {
                return $data->reason;
            })
            ->addColumn('total_days', function ($data) {
                return $data->total_days;
            })
            ->addColumn('first_leave_status', function ($data) {
                $first_leave_status = $data->first_leave_status;
                if ($first_leave_status == config('constants.STATUS.APPROVED')) {
                    return '<span class="badge bg-success">' . $first_leave_status . '</span>';
                } elseif ($first_leave_status == config('constants.STATUS.REJECT')) {
                    return '<span class="badge bg-danger">' . $first_leave_status . '</span>';
                } else {
                    return '<span class="badge bg-warning">' . $first_leave_status . '</span>';
                }
            })
            ->addColumn('second_leave_status', function ($data) {
                $second_leave_status = $data->second_leave_status;
                if ($second_leave_status == config('constants.STATUS.APPROVED')) {
                    return '<span class="badge bg-success">' . $second_leave_status . '</span>';
                } elseif ($second_leave_status == config('constants.STATUS.REJECT')) {
                    return '<span class="badge bg-danger">' . $second_leave_status . '</span>';
                } else {
                    return '<span class="badge bg-warning">' . $second_leave_status . '</span>';
                }
            })
            ->addColumn('final_status', function ($data) {
                $final_status = $data->final_status;
                if ($final_status == config('constants.STATUS.APPROVED')) {
                    return '<span class="badge bg-success">' . $final_status . '</span>';
                } elseif ($final_status == config('constants.STATUS.REJECT')) {
                    return '<span class="badge bg-danger">' . $final_status . '</span>';
                } else {
                    return '<span class="badge bg-warning">' . $final_status . '</span>';
                }
            })
            ->addColumn('action', function ($data) {
                $protectedReasons = ['Late Punch', 'Early Punch']; // Only these reasons disable the delete button
                if (in_array($data->reason, $protectedReasons)) {
                    // Disable delete button for Late Punch and Early Punch
                    return '<button disabled class="btn" title="Delete"><i class="fa fa-trash"></i></button>';
                }
                // Enable delete button only if status allows
                if ($data->first_leave_status == config('constants.STATUS.PENDING') || 
                    ($data->first_leave_status == 'Not Required' && $data->second_leave_status == config('constants.STATUS.PENDING'))) {
                    $button = '<button type="button" class="deleteLeaveEntry btn" title="Delete" data-deleteleaveid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
                    return $button;
                }
                return '<button disabled class="btn" title="Delete"><i class="fa fa-trash"></i></button>';
            })
            ->rawColumns(['first_leave_status', 'second_leave_status', 'final_status', 'action'])
            ->make(true);
    }

    public function getLeaveByID($id)
    {
        return $this->leaveApply::find($id);
    }

    public function storeLeave($leavedate, $leavetype, $days, $reason, $userid, $firstleavestatus, $secondleavestatus, $finalStatus = null)
    {
        $this->leaveApply::updateOrCreate([
            'leave_type_id' => $leavetype,
            'created_by' => $userid,
            'leave_date' => $leavedate,
            'total_days' => $days,
            'reason' => $reason,
            'first_leave_status' => $firstleavestatus,
            'second_leave_status' => $secondleavestatus,
            'final_status' => $finalStatus ?? config('constants.STATUS.PENDING'),
        ]);
    }
}