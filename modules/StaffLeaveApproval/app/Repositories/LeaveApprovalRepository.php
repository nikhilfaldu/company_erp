<?php

namespace StaffLeaveApproval\Repositories;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use StaffLeaveApply\Models\LeaveApply;
use StaffLeaveApproval\Interfaces\LeaveApprovalInterface;
use StaffLeaveBalance\Models\LeaveBalance;

class LeaveApprovalRepository implements LeaveApprovalInterface
{
    protected $leaveApply;
    protected $leaveBalance;
    function __construct(LeaveApply $leaveApply, LeaveBalance $leaveBalance)
    {
        $this->leaveApply = $leaveApply;
        $this->leaveBalance = $leaveBalance;
    }

    public function filterQuery($request, $list, $leaveApprovalType)
    {        
        $list = $list->leftJoin('users', 'staff_leaves.created_by', '=', 'users.id')
        ->leftJoin('leave_type', 'staff_leaves.leave_type_id', '=', 'leave_type.id')
        ->select('staff_leaves.*', DB::raw('CONCAT(users.first_name, " ", users.last_name) as user_name'), 'leave_type.leave_name as leave_type_name');

        if ($request->username) {
            $list = $list->where('created_by', $request->username);
        }

        if ($request->status) {
            if ($leaveApprovalType == "first") {
                $list = $list->where('first_leave_status', $request->status);
            } else if ($leaveApprovalType == "second") {
                $list = $list->where('second_leave_status', $request->status);
            } else {
                $list = $list->where('final_status', $request->status);
            }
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

        if ($request->department) {
                $list = $list->whereHas('createdby', function ($q) use ($request) {
                    $q->where('department_id', '=', $request->department);
                });
        }

        searchColumn($request->input('columns'), $list);
        orderColumn($request, $list, 'staff_leaves.id');

        return $list;
    }

    public function firstLeaveDatatable($request)
    {
        $departments = getHeadsDepartment(Auth::id());
        if (Auth::user()->getIsSuperAdmin()) {
            $list = $this->leaveApply::with('createdby');
        } else {
            $list = $this->leaveApply::with('createdby')->whereHas('createdby', function ($q) use($departments) {
                $q->whereIn('department_id', $departments);
            });
        }

        $list = $this->filterQuery($request, $list, "first");

        return datatables()->of($list)
            ->addColumn('user_name', function ($data) {
                return $data->user_name;
            })
            ->addColumn('leave_type', function ($data) {
                return  $data->leave_type_name;
            })
            ->addColumn('leave_date', function ($data) {
                return  $data->leave_date;
            })
            ->addColumn('total_days', function ($data) {
                return  $data->total_days;
            })
            ->addColumn('reason', function ($data) {
                return $data->reason;
            })
            ->addColumn('first_leave_approver_name', function ($data) {
                return $data->first_leave_approver_name;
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
            ->addColumn('action', function ($data) {
                if ($data->first_leave_status == config('constants.STATUS.APPROVED') || $data->first_leave_status == "Not Required") {
                    $button = '<button disabled title="Approve" class="btn bg-success"><i class="nav-icon fa fa-thumbs-up"></i></button>
                    <button disabled title="Reject" class="btn bg-danger"><i class="nav-icon fa fa-thumbs-down"></i></button>';
                    return $button;
                } else {
                    $button = '
                    <button data-leaveid="' . $data->id . '" value="' . config('constants.STATUS.APPROVED') . '" title="Approve" class="btn bg-success leavestatus"><i class="nav-icon fa fa-thumbs-up"></i></button>
                    <button data-leaveid="' . $data->id . '" value="' . config('constants.STATUS.REJECT') . '" title="Reject" class="btn bg-danger leavestatus"><i class="nav-icon fa fa-thumbs-down"></i></button>';
                    return $button;
                }
            })->rawColumns(['first_leave_status', 'action'])
            ->make(true);
    }

    public function secondLeaveDatatable($request)
    {
        $list = $this->leaveApply::with('createdby')->whereHas('createdby', function ($q) {
            $q->where('first_leave_status', '=', config('constants.STATUS.APPROVED'));
            $q->orwhere('first_leave_status', '=', 'Not Required');
        });

        $list = $this->filterQuery($request, $list, "second");

        return datatables()->of($list)
            ->addColumn('user_name', function ($data) {
                return $data->createdby->first_name . " " . $data->createdby->last_name;
            })
            ->addColumn('leave_type', function ($data) {
                return  $data->leave_type->leave_name;
            })
            ->addColumn('leave_date', function ($data) {
                return  $data->leave_date;
            })
            ->addColumn('total_days', function ($data) {
                return  $data->total_days;
            })
            ->addColumn('reason', function ($data) {
                return $data->reason;
            })
            ->addColumn('first_leave_approver_name', function ($data) {
                return $data->first_leave_approver_name;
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
            ->addColumn('action', function ($data) {
                if ($data->second_leave_status == config('constants.STATUS.APPROVED')) {
                    $button = '<button disabled title="Approve" class="btn bg-success"><i class="nav-icon fa fa-thumbs-up"></i></button>
                    <button disabled title="Reject" class="btn bg-danger"><i class="nav-icon fa fa-thumbs-down"></i></button>';
                    return $button;
                } else {
                    $button = '
                    <button data-leaveid="' . $data->id . '" value="' . config('constants.STATUS.APPROVED') . '" title="Approve" class="btn bg-success leavestatus"><i class="nav-icon fa fa-thumbs-up"></i></button>
                    <button data-leaveid="' . $data->id . '" value="' . config('constants.STATUS.REJECT') . '" title="Reject" class="btn bg-danger leavestatus"><i class="nav-icon fa fa-thumbs-down"></i></button>';
                    return $button;
                }
            })->rawColumns(['second_leave_status', 'action'])
            ->make(true);
    }


    public function first_Leaveapprove($request, $id)
    {
        $leave = $this->leaveApply::findOrFail($id);
        if ($request->subbtn == config('constants.STATUS.REJECT')) {
            $leave->final_status = $request->subbtn;

            $msg = "Your leave request has been ".$request->subbtn." for date ". date('d-m-Y', strtotime($leave->leave_date)) . " by " . Auth::user()->name;
            send_notification($leave->created_by, $msg, route('leaveapply.index'));
        }
        $leave->first_leave_status = $request->subbtn;
        $leave->first_leave_approver_name = Auth::user()->name;
        $leave->save();
    }

    public function first_multipleapprove($request)
    {
        $requestids = $request->id;
        if ($request->subbtn == config('constants.STATUS.REJECT')) {
            $this->leaveApply::whereIn('id', $requestids)->update(['final_status' => $request->subbtn, 'first_leave_status' => $request->subbtn, 'first_leave_approver_name' => Auth::user()->name]);

            foreach ($requestids as $id) {
                $leave = $this->leaveApply::findOrFail($id);
                $msg = "Your leave request has been ".$request->subbtn." for date ". date('d-m-Y', strtotime($leave->leave_date)) . " by " . Auth::user()->name;
                send_notification($leave->created_by, $msg, route('leaveapply.index'));
            }
        } else {
            $this->leaveApply::whereIn('id', $requestids)->update(['first_leave_status' => $request->subbtn, 'first_leave_approver_name' => Auth::user()->name]);
        }
    }

    public function second_Leaveapprove($request, $id)
    {
        $leave = $this->leaveApply::findOrFail($id);
        if ($request->subbtn == config('constants.STATUS.APPROVED')) {
            $leavebalance = $this->leaveBalance::where('user_id', '=', $leave->created_by)
            ->where('for_year', date("Y", strtotime($leave->leave_date)))
            ->where('leave_type_id', $leave->leave_type_id)->first();
            if ($leavebalance) {
                $leavebalance->balance -= $leave->total_days;
                $leavebalance->save();
            }
        }
        $leave->final_status = $request->subbtn;
        $leave->second_leave_status = $request->subbtn;
        $leave->save();

        $msg = "Your leave request has been ".$request->subbtn." for date ". date('d-m-Y', strtotime($leave->leave_date)) . " by " . Auth::user()->name;
        send_notification($leave->created_by, $msg, route('leaveapply.index'));
    }

    public function second_multipleapprove($request)
    {
        $requestids = $request->id;
        foreach ($requestids as $id) {
            $this->second_Leaveapprove($request, $id);
        }
    }

    public function multipleDelete($requestids)
    {
        return $this->leaveApply::whereIn('id', $requestids)->delete();;
    }

    public function exportQuery($request, $type)
    {
        if ($type == "first") {
            $departments = getHeadsDepartment(Auth::id());
            if (Auth::user()->getIsSuperAdmin()) {
                $leavedata = $this->leaveApply::with('createdby');
            } else {
                $leavedata = $this->leaveApply::with('createdby')->whereHas('createdby', function ($q) use($departments) {
                    $q->whereIn('department_id', $departments);
                });
            }
            $leavedata = $this->filterQuery($request, $leavedata, "first");
        } else {
            $leavedata = $this->leaveApply::with('createdby')->whereHas('createdby', function ($q) {
                $q->where('first_leave_status', '=', config('constants.STATUS.APPROVED'));
                $q->orwhere('first_leave_status', '=', 'Not Required');
            });
            $leavedata = $this->filterQuery($request, $leavedata, "second");
        }
        return $leavedata->get();
    }
}
