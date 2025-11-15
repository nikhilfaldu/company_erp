<?php

use Admission\Models\LeavingCerificate;
use Admission\Models\StudentAcademicInfo;
use Admission\Models\StudentDetailsView;
use App\Exports\CommonExport;
use App\Notifications\UserActivityNotification;
use Carbon\Carbon;
use Classroom\Models\Classroom;
use Department\Models\Department;
use Career\Models\CareerFeeSetup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Maatwebsite\Excel\Facades\Excel;
use Routes\Models\Route;
use StaffLeaveType\Models\LeaveType;
use Users\Models\User;
use Years\Models\Years;
use Years\Models\YearWithUser;

if (!function_exists('send_notification')) {
    function send_notification($uid, $message, $url)
    {
        $user = User::find($uid);
        $details = [
            'message' => $message,
            'url' => $url,
        ];

        Notification::send($user, new UserActivityNotification($details));
    }
}

if (!function_exists('export_encoded')) {
    function export_encoded($file)
    {
        return "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64," . base64_encode($file);
    }
}


if (!function_exists('status_color')) {
    function status_color($status)
    {
        if ($status == config('constants.STATUS.APPROVED')) {
            return '<span class="badge bg-success">' . $status . '</span>';
        } elseif ($status == config('constants.STATUS.REJECT')) {
            return '<span class="badge bg-danger">' . $status . '</span>';
        } elseif ($status == config('constants.STATUS.PENDING')) {
            return '<span class="badge bg-warning">' . $status . '</span>';
        } elseif ($status == config('constants.STATUS.EXPIRED')) {
            return '<span class="badge bg-orange">' . $status . '</span>';
        } else {
            return '<span class="badge bg-primary">' . $status . '</span>';
        }
        return $status;
    }
}

if (!function_exists('date_formatter')) {
    function date_formatter($date)
    {
        return date('d M Y', strtotime($date));
    }
}


if (!function_exists('departmentForStudentPortal')) {
    function departmentForStudentPortal()
    {
        $cacheKey = 'departments_for_student_portal';

        return Cache::remember($cacheKey, 60, function () {
            return Department::where('educational', 1)->select('id', 'name')->get();
        });
    }
}

if (!function_exists('getUsers')) {
    function getUsers()
    {
        return User::where('id','!=', 1)->where('status', 'ACTIVE')->select('id', 'first_name', 'last_name')->get();
    }
}

if (!function_exists('payment_color')) {
    function payment_color($status)
    {
        if ($status == config('constants.PAYMENT_STATUS.SUCCESS')) {
            return '<span class="badge bg-success">' . $status . '</span>';
        } elseif ($status == config('constants.PAYMENT_STATUS.FAILED')) {
            return '<span class="badge bg-danger">' . $status . '</span>';
        } else {
            return '<span class="badge bg-primary">' . $status . '</span>';
        }
        return $status;
    }
}

if (!function_exists('getDepartmentFromId')) {
    function getDepartmentFromId($id)
    {
        return Department::where('id', $id)->select('id','name')->first();
    }
}

if (!function_exists('getUserFromId')) {
    function getUserFromId($id)
    {
        return User::where('id', $id)->select('id','first_name', 'last_name')->first();
    }
}

if (!function_exists('getClassroomFromId')) {
    function getClassroomFromId($id)
    {
        return Classroom::where('id', $id)->select('id','class_name')->first();
    }
}

if (!function_exists('getHeadsDepartment')) {
    function getHeadsDepartment($headid)
    {
        return Department::where('head', $headid)->pluck('id')->toArray();
    }
}

if (!function_exists('isUserHead')) {
    function isUserHead($user_id)
    {
        return Department::where('head', $user_id)->exists();
    }
}


if (!function_exists('getActiveYearId')) {
    function getActiveYearId()
    {
        $userId = Auth::id();
        $cacheKey = 'active_year_id_' . $userId;

        return Cache::remember($cacheKey, now()->addMinutes(60), function() use ($userId) {
            $year = YearWithUser::where("user_id", $userId)->first();

            if (isset($year)) {
                return Years::where("id", $year->year_id)->first()->id;
            } else {
                return Years::where('status', 'ACTIVE')->first()->id;
            }
        });
    }
}

if (!function_exists('geActiveYear')) {
    function geActiveYearName()
    {
        $userId = Auth::id();
        $year = YearWithUser::where("user_id", $userId)->first();

        if (isset($year)) {
            $yearData = Years::where("id", $year->year_id)->first();
        } else {
            $yearData = Years::where('status', 'ACTIVE')->first();
        }

        return $yearData;
    }

}

if (!function_exists('geAllYear')) {
    function geAllYear()
    {
        $cacheKey = 'all_years';

        return Cache::remember($cacheKey, 60, function () {
            return Years::latest()->get();
        });
    }
}

if (!function_exists('getYearById')) {
    function getYearById( $id)
    {
        return Years::where('id', $id)->first();
    }
}

if (!function_exists('orderColumn')) {
    function orderColumn($request, $list, $model)
    {
        if ($request->has('order.0.column')) {
            $orderColumn = $request->input('order.0.column');
            $orderDirection = $request->input('order.0.dir');
            $list->orderBy($request->input("columns.$orderColumn.data"), $orderDirection);
        } else {
            $list->orderBy($model, "DESC");
        }

        return $list;
    }
}

if (!function_exists('searchColumn')) {
    function searchColumn($columns, $list, $concatenatedColumns = [])
    {
        if ($columns) {
            foreach ($columns as $column) {
                if (!empty($column['search']['value'])) {
                    $columnName = $column['name'];
                    $searchValue = $column['search']['value'];

                    if (in_array($columnName, $concatenatedColumns)) {
                        $list = $list->having($columnName, 'like', '%' . $searchValue . '%');
                    } else {
                        $list = $list->where($columnName, 'like', '%' . $searchValue . '%');
                    }
                }
            }
        }
        return $list;
    }
}



if (!function_exists('apiResonse')) {
    function apiResonse($message, $data)
    {
        return [
            "success" => true,
            "message" => $message,
            "data" => $data,
        ];
    }
}

if (!function_exists('apiErrorResonse')) {
    function apiErrorResonse($message, $data)
    {
        return [
            "success" => false,
            "message" => $message,
            "error" => $data,
        ];
    }
}





if (!function_exists('commonExport')) {
    function commonExport($data, $view, $type)
    {
        if (!empty($data)) {
            $response =  array(
                'name' => ucfirst($type),
                'success' => "true",
                'file' => export_encoded(Excel::raw(new CommonExport($data, $view), \Maatwebsite\Excel\Excel::XLSX)),
            );
            return response()->json($response);
        } else {
            return response()->json(['message' => 'No Data Found!!']);
        }
    }
}



if (!function_exists('currencyFormat')) {
    function currencyFormat($amount)
    {
        return number_format($amount, 2, '.', ',');
    }
}

if (!function_exists('getLeaveTypeId')) {
    function getLeaveTypeId($leave_name)
    {
        return LeaveType::where('leave_name', $leave_name)->first()->id;
    }
}

if (!function_exists('getLeaveNameById')) {
    function getLeaveNameById($id)
    {
        return LeaveType::where('id', $id)->first()->leave_name;
    }
}

if (!function_exists('checkSubdomainSystemHealth')) {
    function checkSubdomainSystemHealth($database) {
        $dbStatus = 'unreachable';
        try {
            $dbStatus = 'accessible';
        } catch (\Exception $e) {
            $dbStatus = 'unreachable';
        }

        return [
            "dbStatus" => $dbStatus,
        ];
    }
}