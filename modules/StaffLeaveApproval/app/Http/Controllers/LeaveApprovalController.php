<?php

namespace StaffLeaveApproval\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Department\Repositories\DepartmentRepository;
use StaffLeaveApproval\Repositories\LeaveApprovalRepository;
use StaffLeaveType\Repositories\LeaveTypeRepository;
use Users\Repositories\UserRepository;

class LeaveApprovalController extends Controller
{
    protected $leaveApprovalRepository;
    protected $leaveTypeRepository;
    protected $userRepository;
    protected $departmentRepository;

    public function __construct(
        LeaveApprovalRepository $leaveApprovalRepository,
        UserRepository $userRepository,
        LeaveTypeRepository $leaveTypeRepository,
        DepartmentRepository $departmentRepository
    ) {
        $this->middleware('permission:second leave approval', ['only' => ['second_leave_approval', 'second_approve', 'second_multipleapprove']]);
        $this->middleware('permission:export leave data', ['only' => ['exportFirstLeave', 'exportSecondLeave']]);

        $this->leaveApprovalRepository = $leaveApprovalRepository;
        $this->leaveTypeRepository = $leaveTypeRepository;
        $this->userRepository = $userRepository;
        $this->departmentRepository = $departmentRepository;
    }

    public function first_leave_approval(Request $request)
    {
        $leavetype = $this->leaveTypeRepository->getAll();
        $department = $this->departmentRepository->getDepartmentList();
        $users = $this->userRepository->getUserListAll();

        if (request()->ajax()) {
            return $this->leaveApprovalRepository->firstLeaveDatatable($request);
        }
        return view('StaffLeaveApproval::firstleave', compact('users', 'leavetype', 'department'));
    }

    public function second_leave_approval(Request $request)
    {
        $leavetype = $this->leaveTypeRepository->getAll();
        $department = $this->departmentRepository->getDepartmentList();
        $users = $this->userRepository->getUserListAll();

        if (request()->ajax()) {
            return $this->leaveApprovalRepository->secondLeaveDatatable($request);
        }
        return view('StaffLeaveApproval::secondleave', compact('users', 'leavetype', 'department'));
    }


    public function first_approve($id, Request $request)
    {
        $this->leaveApprovalRepository->first_Leaveapprove($request, $id);
        return response()->json(['success' => 'Leave Status Updated Successfully']);
    }


    public function second_approve($id, Request $request)
    {
        $this->leaveApprovalRepository->second_Leaveapprove($request, $id);
        return response()->json(['success' => 'Leave Status Updated Successfully']);
    }

    public function first_multipleapprove(Request $request)
    {
        $this->leaveApprovalRepository->first_multipleapprove($request);
        return response()->json(['success' => 'Leave Status Updated Successfully!!']);
    }

    public function second_multipleapprove(Request $request)
    {
        $this->leaveApprovalRepository->second_multipleapprove($request);
        return response()->json(['success' => 'Leave Status Updated Successfully!!']);
    }

    public function exportFirstLeave(Request $request) 
    {    
        $leave = $this->leaveApprovalRepository->exportQuery($request, "first");
        return commonExport($leave, 'StaffLeaveApproval::export', 'firstLeaveApproval');
    }

    public function exportSecondLeave(Request $request) 
    {    
        $leave = $this->leaveApprovalRepository->exportQuery($request, "second");
        return commonExport($leave, 'StaffLeaveApproval::export', 'secondLeaveApproval');
    }
}
