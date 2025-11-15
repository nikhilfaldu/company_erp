<?php

namespace StaffLeaveBalance\Repositories;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use StaffLeaveBalance\Models\LeaveBalance;
use StaffLeaveBalance\Interfaces\LeaveBalanceInterface;
use StaffLeaveType\Models\LeaveType;

class LeaveBalanceRepository implements LeaveBalanceInterface
{
    protected $leavebalance;
    function __construct(LeaveBalance $leavebalance)
    {
        $this->leavebalance = $leavebalance;
    }

    public function getAll($request)
    {
        $leavebalance = $this->leavebalance
            ->leftJoin('users', 'leave_balance.user_id', '=', 'users.id')
            ->leftJoin('department', 'users.department_id', '=', 'department.id')
            ->leftJoin('leave_type', 'leave_balance.leave_type_id', '=', 'leave_type.id')
            ->select('leave_balance.*', 'leave_type.leave_name', DB::raw('CONCAT(users.first_name, " ", users.last_name) as users_name'), 'department.name as dept_name', 'department.id as dept_id');

        if ($request->username) {
            $leavebalance = $leavebalance->where('user_id', $request->username);
        }
        if ($request->foryear) {
            $leavebalance = $leavebalance->where('for_year', $request->foryear);
        }
        if ($request->department) {
            $leavebalance = $leavebalance->where('department.id', $request->department);
        }
        if ($request->has('user_id')) {
            $leavebalance->where('leave_balance.user_id', $request->input('user_id'));
        }
        searchColumn($request->input('columns'), $leavebalance);
        orderColumn($request, $leavebalance, 'leave_balance.id');

        return $leavebalance;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
            ->addColumn('user_name', function ($data) {
                return $data->users_name;
            })
            ->addColumn('for_year', function ($data) {
                return $data->for_year;
            })
            ->addColumn('leave_name', function ($data) {
                return $data->leave_name;
            })
            ->addColumn('leave_balance', function ($data) {
                return $data->balance;
            })
            ->addColumn('action', function ($data) {
                $button = '';
                if (Auth::user()->can('update leave balance')) {
                    $button .= '<button data-editleavebalanceid="' . $data->id . '" data-toggle="modal" title="Edit" data-target="#newleavebalanceEntry" class="btn editleavebalanceEntry"><i class="fas fa-edit"></i></button>';
                }
                if (Auth::user()->can('delete leave balance')) {
                    $button .= '<button type="button" class="deleteleavebalanceEntry btn" title="Delete" data-deleteleavebalanceid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
                }
                return $button;
            })->rawColumns(['File', 'action'])
            ->make(true);
    }

    public function storeLeaveBalance($data)
    {
        $leaveTypes = LeaveType::get();

        foreach ($leaveTypes as $leaveType) {
            if ($leaveType->leave_name != 'lwp') {
                $this->leavebalance::create([
                    'user_id' => $data->user_id,
                    'leave_type_id' => $leaveType->id,
                    'balance' => $data->{$leaveType->leave_name} ?? 0,
                    'for_year' => $data->for_year,
                ]);
            }
           
        }
    }

    public function updateLeaveBalance($data, $id)
    {
        $leaveBalance = $this->leavebalance::findOrFail($id);
    
        $leaveType = LeaveType::findOrFail($leaveBalance->leave_type_id);
    
        $leaveBalance->balance = $data->{$leaveType->leave_name} ?? $leaveBalance->balance;
        $leaveBalance->save();
    }

    public function getleaveBalanceById($id)
    {
        return $this->leavebalance::Find($id);
    }

    public function checkLeaveBalanceAssign($data)
    {
        return $this->leavebalance::where("user_id",  $data->user_id)->where("for_year", $data->for_year)->exists();
    }

    public function getleaveBalanceByUIdAndYear($uid, $year)
    {
        return $this->leavebalance::where('user_id', $uid)->where('for_year',  $year)->get();
    }
}
