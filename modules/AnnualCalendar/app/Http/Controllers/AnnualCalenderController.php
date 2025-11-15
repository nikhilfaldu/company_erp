<?php

namespace AnnualCalendar\Http\Controllers;

use App\Http\Controllers\Controller;
use Event\Models\Event;
use Holiday\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use StaffLeaveApply\Models\LeaveApply;
use Users\Models\User;

class AnnualCalenderController extends Controller
{
    public function annual_calendarview()
    {
        return view('AnnualCalendar::index');
    }

    public function calendar_json(Request $request)
    {
        $res = [];
        if(Auth::user()->getIsSuperAdmin()) {
            $leavecalendardata = LeaveApply::with('createdBy')->where('final_status', config('constants.STATUS.APPROVED')); 

            $birthOrAnni = DB::table('users')
                ->join('users_details', 'users.id', '=', 'users_details.user_id')
                ->where('users.status','ACTIVE')->where('users.id','!=',1)
                ->orderByRaw('DAY(users_details.date_of_birth)')
                ->select('users.id', 'users.first_name', 'users.last_name', 'users_details.date_of_birth', 'users_details.joining_date')
                ->get();

            if ($request->start) {
                $leavecalendardata = $leavecalendardata->where('leave_date','>=', $request->start);
            }

            if ($request->end) {
                $leavecalendardata = $leavecalendardata->where('leave_date','<=', $request->end);
            }
            $leavecalendardata = $leavecalendardata->get();

            foreach($leavecalendardata as $ldata) {
                $res[] = [
                    'title' => $ldata->createdBy->first_name . " " . $ldata->createdBy->last_name." - ".$ldata->total_days,
                    'start' =>  $ldata->leave_date,
                    'end' => date("Y-m-d", strtotime("+1 day", strtotime($ldata->leave_date))),
                    'color' => '#dc3545 ',
                    'cid' => "1"
                ];
            }

            foreach($birthOrAnni as $badata) {
                $year = date('Y');
                $BirthDay = date('m-d', strtotime($badata->date_of_birth));
                $AnniDay = date('m-d', strtotime($badata->joining_date));
    
                $birthdate =  $year . '-' . $BirthDay;
                $annidate =  $year . '-' . $AnniDay;
    
                $res[] = [
                    'title' => $badata->first_name . " " . $badata->last_name,
                    'start' =>  $birthdate,
                    'end' =>  date("Y-m-d", strtotime("+1 day", strtotime($birthdate))),
                    'color' => '#17a2b8',
                    'cid' => "4"
                ];
                $res[] =
                [
                    'title' => $badata->first_name . " " . $badata->last_name,
                    'start' =>  $annidate,
                    'end' =>  date("Y-m-d", strtotime("+1 day", strtotime($annidate))),
                    'color' => '#6c757d',
                    'cid' => "5"
                ];
            }            
        }

        $events = Event::orderby('id','DESC');
        if ($request->start) {
            $events = $events->where('date','>=', $request->start);
        }

        if ($request->end) {
            $events = $events->where('date','<=', $request->end);
        }
        $events = $events->get();

        foreach($events as $edata) {
            $res[] = [
                'title' => $edata->event_name,
                'start' =>  date("Y-m-d", strtotime($edata->date)),
                'end' =>  date("Y-m-d", strtotime("+1 day", strtotime($edata->date))),
                'color' => '#ffc107',
                'cid' => "3"
            ];
        }

        $holidays = Holiday::select('date','holiday_name')->get();
        foreach($holidays as $hdata) {
            $res[] = [
                'title' => $hdata->holiday_name,
                'start' =>  date("Y-m-d", strtotime($hdata->date)),
                'end' =>  date("Y-m-d", strtotime("+1 day", strtotime($hdata->date))),
                'color' => '#28a745',
                'cid' => "2"
            ];
        }

        return response()->json($res);
    }
}
