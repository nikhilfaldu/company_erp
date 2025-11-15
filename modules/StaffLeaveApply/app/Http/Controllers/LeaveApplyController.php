<?php

namespace StaffLeaveApply\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Holiday\Models\Holiday;
use Holiday\Repositories\HolidayRepository;
use StaffLeaveApply\Models\LeaveApply;
use StaffLeaveApply\Repositories\LeaveApplyRepository;
use StaffLeaveApproval\Http\Requests\CreateLeaveApplyRequest;
use StaffLeaveBalance\Repositories\LeaveBalanceRepository;
use StaffLeaveType\Repositories\LeaveTypeRepository;
use Timeslots\Repositories\TimeSlotRepository;
use Timetable\Repositories\MasterTimetableRepository;
use Users\Repositories\UserRepository;

class LeaveApplyController extends Controller
{
    protected $leaveApplyRepository;
    protected $holidayRepository;
    protected $leaveTypeRepository;
    protected $leaveBalanceRepository;
    protected $userRepository;

    public function __construct(
        LeaveApplyRepository $leaveApplyRepository,
        HolidayRepository $holidayRepository,
        LeaveTypeRepository $leaveTypeRepository,
        LeaveBalanceRepository $leaveBalanceRepository,
        UserRepository $userRepository
    ) {
        $this->leaveApplyRepository = $leaveApplyRepository;
        $this->holidayRepository = $holidayRepository;
        $this->leaveTypeRepository = $leaveTypeRepository;
        $this->leaveBalanceRepository = $leaveBalanceRepository;
        $this->userRepository = $userRepository;
    }

    public function index(Request $request)
    {

        $leavebalance = $this->leaveBalanceRepository->getleaveBalanceByUIdAndYear(Auth::id(), date("Y"));
        $leavetype = $this->leaveTypeRepository->getAll();
        $disableholiday = $this->holidayRepository->getHolidayInArray();

        if (request()->ajax()) {
            $list = $this->leaveApplyRepository->getAll($request);
            return $this->leaveApplyRepository->getDatatable($list);
        }
        return view('StaffLeaveApply::index', compact('leavebalance', 'leavetype', 'disableholiday'));
    }

    public function create()
    {
        $leavetype = $this->leaveTypeRepository->getAll();

        if (isUserHead(Auth::id()) && !Auth::user()->can('second leave approval')) {
            $departments = getHeadsDepartment(Auth::id());
            $users = $this->userRepository->getUserListFromDepartment($departments);
        } else {
            $users = $this->userRepository->getUserListActive();
        }

        $disableholiday = $this->holidayRepository->getHolidayInArray();

        $leavebalance = $this->leaveBalanceRepository->getleaveBalanceByUIdAndYear(Auth::id(), date("Y"));
        return view('StaffLeaveApply::create', compact('leavetype', 'leavebalance', 'disableholiday', 'users'));
    }

    public function store(CreateLeaveApplyRequest $request)
    {
        $isExist = LeaveApply::where('created_by', $request->created_by)
            ->whereDate('leave_date', '<=', $request->start_date)
            ->whereDate('leave_date', '>=', $request->end_date)
            ->exists();

        if ($isExist) {
            return response()->json(['errors' => 'Leave Already Added For This date.']);
        } else {
            if (
                $request->half_leave == "true" &&
                Carbon::parse($request->start_date) == Carbon::parse($request->end_date)
            ) {
                $days = 0.5;
            } else {
                $days = 1;
            }

            for ($d =  Carbon::parse($request->start_date); $d->lte(Carbon::parse($request->end_date)); $d->addDay()) {
                $holiday = Holiday::where('date', $d->format('Y-m-d'))->get();
                if ($holiday->isEmpty() && date('N', strtotime($d->format('Y-m-d'))) < 7) {
                    if (isUserHead($request->created_by)) {
                        $this->leaveApplyRepository->storeLeave(
                            $d->format('Y-m-d'),
                            $request->leave_type,
                            $days,
                            $request->reason,
                            $request->created_by,
                            "Not Required",
                            config('constants.STATUS.PENDING')
                        );
                    } else {
                        $this->leaveApplyRepository->storeLeave(
                            $d->format('Y-m-d'),
                            $request->leave_type,
                            $days,
                            $request->reason,
                            $request->created_by,
                            config('constants.STATUS.PENDING'),
                            config('constants.STATUS.PENDING')
                        );
                    }
                }
            }
            return response()->json(['success' => 'New Leave Applied Successfully!!']);
        }
    }

    public function destroy($id)
    {
        $leave = $this->leaveApplyRepository->getLeaveByID($id);
        $leave->delete();
        return response()->json(['success' => 'Leave deleted successfully!!']);
    }
}
