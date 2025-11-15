<?php

namespace FaceAttendance\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Department\Repositories\DepartmentRepository;
use FaceAttendance\Repositories\FaceAttendanceRepository;
use FaceAttendance\Http\Requests\CreateFaceAttendanceRequest;
use FaceAttendance\Models\FaceAttendance;
use StaffLeaveApply\Repositories\LeaveApplyRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Users\Models\User;
use Users\Models\UserShifts;
use StaffLeaveApply\Models\LeaveApply;
use Users\Repositories\UserRepository;

class FaceAttendanceController extends Controller
{
    protected $faceAttendanceRepository;
    protected $leaveApplyRepository;
    protected $departmentRepository;
    protected $userRepository;

    public function __construct(
        FaceAttendanceRepository $faceAttendanceRepository,
        LeaveApplyRepository $leaveApplyRepository,
        UserRepository $userRepository,
        DepartmentRepository $departmentRepository

    ) {
        $this->middleware('permission:read face attendance', ['only' => ['index']]);
        $this->middleware('permission:delete face attendance', ['only' => ['destroy']]);
        $this->faceAttendanceRepository = $faceAttendanceRepository;
        $this->leaveApplyRepository = $leaveApplyRepository;
        $this->departmentRepository = $departmentRepository;
        $this->userRepository = $userRepository;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $list = $this->faceAttendanceRepository->getAll($request);
            return $this->faceAttendanceRepository->getDatatable($list);
        }

        $departments = $this->departmentRepository->getDepartmentList();
        $users = $this->userRepository->getUserListAll();

        return view('FaceAttendance::index', compact('departments', 'users'));
    }
    public function check(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'date' => 'required',
            ]);

            $attendance = FaceAttendance::where('user_id', $validated['user_id'])
                ->whereDate('time_in', $validated['date'])
                ->first();

            if (!$attendance) {
                return response()->json([
                    'success' => false,
                    'message' => 'No attendance record found for this user on the specified date.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $attendance->id,
                    'user_id' => $attendance->user_id,
                    'time_in' => $attendance->time_in,
                    'time_out' => $attendance->time_out,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to check attendance: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {

        // $whitelistedIps = explode(',', env('FACE_IP_ADDRESS'));
        // $clientIp = $request->input('local_ip');

        // if (!in_array($clientIp, $whitelistedIps)) {
        //     return response()->json([
        //         'message' => 'Your IP address is not authorized to submit attendance.' . $clientIp
        //     ], 403);
        // }

        try {
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'time_in' => 'required|date',
                'time_out' => 'nullable|date',
            ]);

            $validated['time_in'] = Carbon::parse($validated['time_in'])->format('Y-m-d H:i:s');
            if ($validated['time_out']) {
                $validated['time_out'] = Carbon::parse($validated['time_out'])->format('Y-m-d H:i:s');
            }

            $today = now()->startOfDay();
            if (FaceAttendance::where('user_id', $validated['user_id'])
                ->whereDate('time_in', $today)
                ->exists()
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Attendance already marked for today.',
                ], 422);
            }

            $timeIn = Carbon::parse($validated['time_in'], 'Asia/Kolkata');
            $userShift = UserShifts::where('user_id', $validated['user_id'])->first();
            if (!$userShift) {
                return response()->json([
                    'success' => false,
                    'message' => 'No shift defined for this user.',
                ], 422);
            }

            $lateThreshold = Carbon::parse($today->format('Y-m-d') . ' ' . $userShift->shift_start_time, 'Asia/Kolkata');
            $isLatePunch = $timeIn->greaterThan($lateThreshold);

            if ($isLatePunch) {
                $this->addLeaveForPunch($validated['user_id'], $today->format('Y-m-d'), 'Late Punch');
            }

            $attendance = $this->faceAttendanceRepository->storeAttendance($validated);

            return response()->json([
                'success' => true,
                'message' => 'Attendance recorded successfully',
                'data' => $attendance,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to record attendance: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request)
    {
        try {
            $validated = $request->validate([
                'id' => 'required|exists:face_attendance,id',
                'time_out' => 'required|date',
            ]);

            $validated['time_out'] = Carbon::parse($validated['time_out'])
                // ->setTimezone('Asia/Kolkata')
                ->format('Y-m-d H:i:s');

            $attendance = FaceAttendance::find($validated['id']);
            if (!$attendance) {
                return response()->json([
                    'success' => false,
                    'message' => 'Attendance record not found.',
                ], 404);
            }

            if ($attendance->time_out) {
                Log::info("Overwriting existing time_out for attendance ID {$attendance->id}");
            }

            $timeOut = Carbon::parse($validated['time_out'], 'Asia/Kolkata');
            $today = Carbon::parse($attendance->time_in)->startOfDay();
            $userShift = UserShifts::where('user_id', $attendance->user_id)->first();

            if (!$userShift) {
                return response()->json([
                    'success' => false,
                    'message' => 'No shift defined for this user.',
                ], 422);
            }

            $earlyThreshold = Carbon::parse(
                $today->format('Y-m-d') . ' ' . $userShift->shift_end_time,
                'Asia/Kolkata'
            );

            $isEarlyPunch = $timeOut->lessThan($earlyThreshold);

            if ($isEarlyPunch) {
                $this->addLeaveForPunch($attendance->user_id, $today->format('Y-m-d'), 'Early Punch');
            }

            $updated = $this->faceAttendanceRepository->updateAttendance($validated['id'], [
                'time_out' => $validated['time_out'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Time out updated successfully',
                'data' => $updated,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update time out: ' . $e->getMessage(),
            ], 500);
        }
    }


    public function calculate(Request $request)
    {
        try {
            $validated = $request->validate([
                'calculate_date' => 'required|date|before_or_equal:' . now()->format('Y-m-d'),
            ]);

            $calculateDate = Carbon::parse($validated['calculate_date'], 'Asia/Kolkata')->startOfDay();
            if ($calculateDate->greaterThan(now()->startOfDay())) {
                return response()->json([
                    'success' => false,
                    'errors' => ['calculate_date' => ['Future dates are not allowed!!']],
                ], 422);
            }

            $results = [];

            $users = User::all();

            foreach ($users as $user) {
                $userId = $user->id;
                $result = ['user_id' => $userId, 'user_name' => $user->first_name . ' ' . $user->last_name, 'action' => 'None'];

                $attendance = FaceAttendance::where('user_id', $userId)
                    ->whereDate('time_in', $calculateDate)
                    ->first();

                $userShift = UserShifts::where('user_id', $userId)->first();
                if ($attendance && $userShift) {
                    $timeIn = Carbon::parse($attendance->time_in, 'Asia/Kolkata');
                    $lateThreshold = Carbon::parse($calculateDate->format('Y-m-d') . ' ' . $userShift->shift_start_time, 'Asia/Kolkata');
                    $isLatePunch = $timeIn->greaterThan($lateThreshold);

                    if ($isLatePunch) {
                        if ($this->addLeaveForPunch($userId, $calculateDate->format('Y-m-d'), 'Late Punch')) {
                            $result['action'] = 'Added 0.5-day leave for late punch!!';
                        }
                    }

                    if ($attendance->time_out) {
                        $timeOut = Carbon::parse($attendance->time_out, 'Asia/Kolkata');
                        $earlyThreshold = Carbon::parse($calculateDate->format('Y-m-d') . ' ' . $userShift->shift_end_time, 'Asia/Kolkata');
                        $isEarlyPunch = $timeOut->lessThan($earlyThreshold);

                        if ($isEarlyPunch) {
                            if ($this->addLeaveForPunch($userId, $calculateDate->format('Y-m-d'), 'Early Punch')) {
                                $result['action'] = 'Added 0.5-day leave for early punch!!';
                            }
                        }
                    }
                }

                $leaveExists = \StaffLeaveApply\Models\LeaveApply::where('created_by', $userId)
                    ->where('leave_date', $calculateDate->format('Y-m-d'))
                    ->exists();

                if (!$attendance && $leaveExists) {
                    $result['action'] = 'Leave exists, no action!!';
                    $results[] = $result;
                    continue;
                }

                if (!$attendance && !$leaveExists) {
                    $this->leaveApplyRepository->storeLeave(
                        $calculateDate->format('Y-m-d'),
                        1,
                        1,
                        'Both punch Not Found',
                        $userId,
                        config('constants.STATUS.PENDING'),
                        config('constants.STATUS.PENDING'),
                        config('constants.STATUS.PENDING')
                    );
                    $result['action'] = 'Added 1-day leave for absence!!';
                    $results[] = $result;
                    continue;
                }

                if ($attendance && $attendance->time_in && $attendance->time_out && !$leaveExists) {
                    $result['action'] = 'Both punches present, no action!!';
                    $results[] = $result;
                    continue;
                }

                if ($attendance && $attendance->time_in && !$attendance->time_out && !$leaveExists) {
                    $this->leaveApplyRepository->storeLeave(
                        $calculateDate->format('Y-m-d'),
                        1,
                        0.5,
                        'Out punch is forgot',
                        $userId,
                        config('constants.STATUS.PENDING'),
                        config('constants.STATUS.PENDING'),
                        config('constants.STATUS.PENDING')
                    );
                    $result['action'] = 'Added 0.5-day leave for violation!!';
                    $results[] = $result;
                    continue;
                }

                $results[] = $result;
            }

            return response()->json([
                'success' => true,
                'message' => 'Attendance calculation completed successfully!!',
                'data' => $results,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to calculate attendance!!',
            ], 500);
        }
    }

    public function destroy($id)
    {
        $this->faceAttendanceRepository->deleteAttendance($id);
        return response()->json(['success' => 'Attendance deleted successfully!!']);
    }

    private function addLeaveForPunch($userId, $leaveDate, $reason)
    {
        $leaveExists = LeaveApply::where('created_by', $userId)
            ->where('leave_date', $leaveDate)
            ->where('reason', $reason)
            ->exists();

        if (!$leaveExists) {
            $this->leaveApplyRepository->storeLeave(
                $leaveDate,
                1, // leave_type_id
                0.5, // total_days
                $reason,
                $userId,
                config('constants.STATUS.PENDING'),
                config('constants.STATUS.PENDING'),
                config('constants.STATUS.PENDING')
            );
            return true;
        }
        return false;
    }
}
