<?php

namespace StaffLeaveType\Repositories;

use Illuminate\Support\Facades\Auth;
use StaffLeaveType\Models\LeaveType;
use StaffLeaveType\Interfaces\LeaveTypeInterface;

class LeaveTypeRepository implements LeaveTypeInterface
{
    protected $leaveType;
    function __construct(LeaveType $leaveType)
    {
        $this->leaveType = $leaveType;
    }

    public function getAll()
    {
        return $this->leaveType::get();
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
        ->addColumn('Leave Name', function ($data) {
          $leave_name = $data->leave_name;
          return $leave_name;
        })
        ->addColumn('Max Apply', function ($data) {
          $max_apply = $data->max_apply;
          return $max_apply;
        })
        ->addColumn('action', function ($data) {
            $button = "";
            if ($data->leave_name != "lwp") {
                if (Auth::user()->can('update leave type')) {
                    $button .= '<button data-toggle="modal" data-target="#newLeaveTypeEntry" type="button" class="editLeaveTypeEntry btn" title="Edit" data-editleaveTypeid="' . $data->id . '"><i class="fa fa-edit"></i></button>';
                }
                if (Auth::user()->can('delete leave type')) {
                    $button .= '<button type="button" class="deleteLeaveTypeEntry btn" title="Delete" data-deleteleaveTypeid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
                }
            }
            return $button;
        })
        ->make(true);
    }

    public function createLeaveType($data)
    {
        $this->leaveType::create([
            'leave_name' => $data->leave_name,
            'max_apply' => $data->max_apply,
        ]);
    }

    public function getLeaveTypeById($id)
    {
        return $this->leaveType::Find($id);
    }

    public function updateEvent($data , $id)
    {
        $event = $this->getLeaveTypeById($id);
        $event->leave_name = $data->leave_name;
        $event->max_apply = $data->max_apply;
        $event->save();
    }

    public function getAllWithoutLwp()
    {
        return $this->leaveType::where('leave_name', '!=', 'lwp')->get();
    }

}
