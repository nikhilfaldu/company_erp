<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Circulars\Models\Circulars;
use Career\Models\Career;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use StaffLeaveApply\Models\LeaveApply;
use Passbook\Models\Passbook;
use Users\Models\User;
use Years\Models\YearWithUser;

class HomeController extends Controller
{
    public function index()
    {
        $circulars = Circulars::orderBy('id', 'desc')->take(10)->get();
        $UserCount = User::where('status', 'ACTIVE')->count();
        $department = departmentForStudentPortal();

        $staffBirthdays = Cache::remember('staff_birthday_query', 1200, function () {
            return DB::table('users')
                ->join('users_details', 'users.id', '=', 'users_details.user_id')
                ->whereMonth('users_details.date_of_birth', Carbon::now()->month)
                ->whereDay('users_details.date_of_birth', '>=', Carbon::now()->day)
                ->orderByRaw('DAY(users_details.date_of_birth)')
                ->select('users.id', 'users.first_name', 'users.last_name', 'users_details.date_of_birth',  'users_details.image')
                ->get();
        });

        $anniversaries = Cache::remember('staff_anniversary_query', 1200, function () {
            return DB::table('users')
                ->join('users_details', 'users.id', '=', 'users_details.user_id')
                ->whereMonth('users_details.joining_date', Carbon::now()->month)
                ->whereDay('users_details.joining_date', '>=', Carbon::now()->day)
                ->orderByRaw('DAY(users_details.joining_date)')
                ->select('users.id', 'users.first_name', 'users.last_name', 'users_details.joining_date',  'users_details.image')
                ->get();
        });
    
        $activeYearid = getActiveYearId();

        $year = geActiveYearName();
        $passbookGraph = Passbook::whereDate("date", '>=',  $year->start_date)
            ->whereDate("date", '<=',  $year->end_date)
            ->selectRaw('
                    DATE_FORMAT(date, "%Y-%m") as month,
                    SUM(credit) as total_credit,
                    SUM(debit) as total_debit
                ')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $passbookCounts = Passbook::whereDate('date', '>=', $year->start_date)
            ->whereDate('date', '<=', $year->end_date)
            ->selectRaw("
                SUM(CASE WHEN source = 'Fees' THEN credit ELSE 0 END) as total_fees_collected,
                SUM(CASE WHEN source = 'Admission Fee' OR source = 'Form Fee' THEN credit ELSE 0 END) as total_career_collected,
                SUM(CASE WHEN source LIKE '%Expense%' THEN debit ELSE 0 END) as total_expense_debit,
                SUM(CASE WHEN source LIKE '%Expense%' THEN credit ELSE 0 END) as total_expense_credit,
                SUM(CASE WHEN source LIKE '%Salary%' THEN debit ELSE 0 END) as total_salary_paid
            ")
            ->first();


        $staffAbsent = LeaveApply::leftJoin('users', 'users.id', '=', 'staff_leaves.created_by')
            ->whereDate('leave_date', date('Y-m-d'))->where('final_status', "APPROVED")->select('staff_leaves.*', 'users.first_name', 'users.last_name')->get();

        return view('home', compact('passbookGraph', 'passbookCounts', 'staffAbsent', 'department', 'circulars', 'UserCount', 'staffBirthdays', 'anniversaries'));
    }

    public function changeYear($id) {
        $year = YearWithUser::where("user_id", Auth::id())->first();

        Cache::forget('active_year_id_' . Auth::id());
        Cache::forget('fee_collection_query');

        if (isset($year)) {
            $year->update(["year_id" => $id]);
        } else {
            YearWithUser::create([
                'year_id' => $id,
                'user_id' => Auth::id()
            ]);
        }

        return response()->json(['success' => 'Year Updated Successfully!!']);
    }
}
