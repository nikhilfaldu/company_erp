<?php

namespace StaffLeaveBalance\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Department\Repositories\DepartmentRepository;
use StaffLeaveBalance\Http\Requests\CreateLeaveBalanceRequest;
use StaffLeaveBalance\Repositories\LeaveBalanceRepository;
use StaffLeaveType\Repositories\LeaveTypeRepository;
use Users\Repositories\UserRepository;

class LeaveBalanceController extends Controller
{
    protected $leaveBalanceRepository;
    protected $userRepository;
    protected $departmentRepository;
    protected $leaveTypeRepository;

    public function __construct(
        LeaveBalanceRepository $leaveBalanceRepository,
        UserRepository $userRepository,
        DepartmentRepository $departmentRepository,
        LeaveTypeRepository $leaveTypeRepository
    )
    {
        $this->middleware('permission:read leave balance', ['only' => ['index']]);
        $this->middleware('permission:create leave balance', ['only' => ['create', 'store']]);
        $this->middleware('permission:update leave balance', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete leave balance', ['only' => ['destroy']]);
        $this->middleware('permission:export leave balance data', ['only' => ['exportLeaveBalance']]);
        $this->leaveBalanceRepository = $leaveBalanceRepository;
        $this->userRepository = $userRepository;
        $this->departmentRepository = $departmentRepository;
        $this->leaveTypeRepository = $leaveTypeRepository;
    }
   
    public function index(Request $request)
    {
        $users = $this->userRepository->getUserListAll();
        $department = $this->departmentRepository->getDepartmentList();
        if (request()->ajax()) {
            $list = $this->leaveBalanceRepository->getAll($request);
            return $this->leaveBalanceRepository->getDatatable($list);
        }
        return view('StaffLeaveBalance::index', compact('users', 'department'));
    }

    public function create()
    {
        $leaveTypes = $this->leaveTypeRepository->getAllWithoutLwp();
        $users = $this->userRepository->getUserListAll();
        return view('StaffLeaveBalance::create', compact('users', 'leaveTypes'));
    }

    public function store(CreateLeaveBalanceRequest $request)
    {
        $isExist = $this->leaveBalanceRepository->checkLeaveBalanceAssign($request);
        if ($isExist) {
            return response()->json(['errors' => 'Leave Balance Already Assigned For This User.']);
         } else {
           $this->leaveBalanceRepository->storeLeaveBalance($request);
           return response()->json(['success' => 'Leave Balance Created Successfully!!']);
         }
    }

    public function edit($id)
    {
        $leaveTypes = $this->leaveTypeRepository->getAllWithoutLwp();
        $data = $this->leaveBalanceRepository->getleaveBalanceById($id);
        $userSelect = $data->user_id;
        $yearSelect = $data->for_year;
        return view('StaffLeaveBalance::edit', compact('data', 'userSelect', 'yearSelect', 'leaveTypes'));
    }

    public function update(Request $request, $id)
    {
        $this->leaveBalanceRepository->updateLeaveBalance($request, $id);
        return response()->json(['success' => 'Leave Balance Updated successfully!!']);
    }

    public function destroy($id)
    {
        $leavebalance = $this->leaveBalanceRepository->getleaveBalanceById($id);
        $leavebalance->delete();
        return response()->json(['success' => 'Leave Balance deleted successfully!!']);
    }

    public function exportLeaveBalance(Request $request) 
    {    
        $leavebalance = $this->leaveBalanceRepository->getAll($request)->get();
        return commonExport($leavebalance, 'StaffLeaveBalance::export', 'leavebalance');
    }
}
