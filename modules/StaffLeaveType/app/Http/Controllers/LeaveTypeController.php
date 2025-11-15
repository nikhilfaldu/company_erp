<?php

namespace StaffLeaveType\Http\Controllers;

use App\Http\Controllers\Controller;
use GuzzleHttp\Psr7\Request;
use StaffLeaveType\Http\Requests\CreateLeaveTypeRequest;
use StaffLeaveType\Repositories\LeaveTypeRepository;

class LeaveTypeController extends Controller
{
    protected $leaveTypeRepository;
    public function __construct(LeaveTypeRepository $leaveTypeRepository)
    {
        $this->middleware('permission:read leave type', ['only' => ['index']]);
        $this->middleware('permission:create leave type', ['only' => ['create', 'store']]);
        $this->middleware('permission:update leave type', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete leave type', ['only' => ['destroy']]);
        $this->middleware('permission:export leave type', ['only' => ['exportLeavetype']]);
        $this->leaveTypeRepository = $leaveTypeRepository;
    }

    public function index()
    {
        if (request()->ajax()) {
            $list = $this->leaveTypeRepository->getAll();
            return $this->leaveTypeRepository->getDatatable($list);
        }
        return view('StaffLeaveType::index');
    }

    public function create()
    {
        return view('StaffLeaveType::create');
    }

    public function store(CreateLeaveTypeRequest $request)
    {
        $this->leaveTypeRepository->createLeaveType($request);
        return response()->json(['success' => 'Leave Type Created Successfully!!']);
    }

    public function edit($id)
    {
        $data = $this->leaveTypeRepository->getLeaveTypeById($id);
        return view('StaffLeaveType::edit', compact('data'));
    }

    public function update(CreateLeaveTypeRequest $request, $id)
    {
        $this->leaveTypeRepository->updateEvent($request, $id);
        return response()->json(['success' => 'Leave Type Updated successfully!!']);
    }

    public function destroy($id)
    {
        $leave = $this->leaveTypeRepository->getLeaveTypeById($id);
        $leave->delete();
        return response()->json(['success' => 'Leave Type deleted successfully!!']);
    }

    public function exportLeavetype(Request $request)
    {
        $leaves = $this->leaveTypeRepository->getAll($request)->get();
        return commonExport($leaves, 'StaffLeaveType::export', 'Events');
    }
}
