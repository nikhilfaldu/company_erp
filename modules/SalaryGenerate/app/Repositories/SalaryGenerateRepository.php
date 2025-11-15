<?php

namespace SalaryGenerate\Repositories;


use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use SalaryGenerate\Interfaces\SalaryGenerateInterface;
use SalaryGenerate\Models\SalaryGenerate;
use SalaryIncrement\Repositories\SalaryIncrementRepository;
use StaffLeaveApply\Models\LeaveApply;

class SalaryGenerateRepository implements SalaryGenerateInterface
{
    protected $salaryGenerate;
    protected $leaveApply;
    protected $salaryIncrementRepository;

    function __construct(SalaryGenerate $salaryGenerate, LeaveApply $leaveApply, SalaryIncrementRepository $salaryIncrementRepository)
    {
        $this->salaryGenerate = $salaryGenerate;
        $this->leaveApply = $leaveApply;
        $this->salaryIncrementRepository = $salaryIncrementRepository;
    }

    public function getAll()
    {
        return $this->salaryGenerate::orderBy('id', 'desc')->get();
    }

    public function getDatatableIndex($list)
    {
        return datatables()->of($list)
            ->addColumn('name', function ($data) {

                if ($data->status == config('constants.STATUS.ACTIVE')) {
                    $name = $data->first_name . " " . $data->last_name . '<i title="Active User" class="fa fa-circle text-success user-status-indicator"></i>';
                } else {
                    $name = $data->first_name . " " . $data->last_name . '<i title="Inactive User" class="fa fa-circle text-danger user-status-indicator"></i>';
                }
                return $name;
            })
            ->addColumn('current_salary', function ($data) {
                $salary = $data->current_salary;
                return $salary;
            })
            ->addColumn('previos_month_status', function ($data) {
                $sgstatus = SalaryGenerate::where('for_month', date("F", strtotime("-1 months")) . '-' . date("Y", strtotime("-1 months")))->where('user_id', $data->id)->first();
                if ($sgstatus > '0') {
                    $salary = '<img title="Generated" style="width: 30px !important;height: 1% !important;" src="images/true-icon.png">';
                } else {
                    $salary = '<img title="Not Generated" style="width: 30px !important;height: 1% !important;" src="images/que-icon.png">';
                }
                return $salary;
            })
            ->addColumn('action', function ($data) {
                $button = '<a class="btn" title="Generate Salary Slip" href=' . route('usersalarylist', $data->id) . ' ><i class="fas fa-file"></i></a>';
                return $button;
            })->rawColumns(['name', 'previos_month_status', 'action'])
            ->make(true);
    }

    public function getSalarySlipsByUserID($request, $uid)
    {
        $salarySlips = $this->salaryGenerate::where('user_id', '=', $uid);

        searchColumn($request->input('columns'), $salarySlips);
        orderColumn($request, $salarySlips, 'salary_generate.id');

        return $salarySlips;
    }

    public function getDatatableForUser($list)
    {
        return datatables()->of($list)
            ->addColumn('created_at', function ($data) {
                return  date('d-M-Y', strtotime($data->created_at));
            })
            ->addColumn('for_month', function ($data) {
               return $data->for_month;
            })
            ->addColumn('net_total', function ($data) {
                return $data->net_total;
            })
            ->addColumn('created_by', function ($data) {
                return $data->created_by;
            })
            ->addColumn('payment_status', function ($data) {
                $payment_status = $data->payment_status;
                if ($payment_status == "Paid") {
                    return '<span class="badge bg-success">' . $payment_status . '</span>';
                } else {
                    return '<span class="badge bg-warning">' . $payment_status . '</span>';
                }
            })
            ->addColumn('action', function ($data) {
                if (Auth::user()->can('generate salary slip')) {
                    $button = '<a href=' . route('salaryslip', [$data->user_id, $data->for_month]) . ' class="btn"><i class="fas fa-eye"></i></a>
                     <a href=' . route('salaryslipdownload', [$data->user_id, $data->for_month, 'download' => 'pdf']) . ' class="btn"><i class="fas fa-download"></i></a>
                     <a href=' . route('salary.paidunpaid', $data->id) . ' class="btn" title="Pain/Unpaid"><i class="fa fa-check"></i></a>
                     <a href=' . route('salary.mailsend',  [$data->user_id, $data->for_month]) . ' class="btn" title="Send Salary Slip Via Mail"><i class="fa fa-envelope"></i></a>
                    <button type="button" class="deleteSalaryGenerateEntry btn" data-SalaryGenerateid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
                    return $button;
                } else {
                    $button = '<a href=' . route('salaryslip', [$data->user_id, $data->for_month]) . ' class="btn"><i class="fas fa-eye"></i></a>
                    <a href=' . route('salaryslipdownload', [$data->user_id, $data->for_month, 'download' => 'pdf']) . ' class="btn"><i class="fas fa-download"></i></a>';
                    return $button;
                }
            })->rawColumns(['payment_status', 'action'])
            ->make(true);
    }

    public function getSalarySlipByUidMonth($uid, $month)
    {
        return $this->salaryGenerate::Where('user_id', '=', $uid)->where('for_month', '=', $month)->first();
    }

    public function getSalarySlipByid($id)
    {
        return $this->salaryGenerate::find($id);
    }

    public function storeSalarySlip($request)
    {
        $actual_base_pay = $request->base_pay;
        $grosstotal = $actual_base_pay + $request->grade_pay + $request->DA + $request->HRA + $request->medical + $request->TA + $request->special_pay + $request->arrears;
        $totaldeduction = $request->epf + $request->lwp_deduction + $request->professional_tax + $request->it + $request->bond_amount;
        $net_total = $grosstotal - $totaldeduction;

        $data = array_merge($request->all(), ['for_month' =>  $request->month . "-" . $request->year, 'net_total' =>  $net_total, 'created_by' =>  Auth::user()->first_name . " " . Auth::user()->last_name]);
        SalaryGenerate::create($data);

        $msg = "Your salary slip has been generated for month ". $request->month . "-" . $request->year;
        send_notification($request->user_id, $msg, route('usersalarylist', $request->user_id));
    }

    public function epf_LeaveData($users, $checkDate, $month, $year, $leaveDays)
    {
        // if($leaveDays > 0)
        // {
        //     $leavedays = $this->leaveApply::whereMonth('leave_date', $month)->whereYear('leave_date', $year)
        //         ->where('created_by', $users->id)->where('leave_type_id', getLeaveTypeId('lwp'))->where('final_status', config('constants.STATUS.APPROVED'))->get();
        //         $leavedayscount = 0;
        //         foreach ($leavedays as $ld) {
        //             $leavedayscount = $leavedayscount + $ld->total_days;
        //     }
        // }
        $leavedayscount = 0;
        $leavedayscount += $leaveDays;
        $salaryBasedOnMonth = $this->salaryIncrementRepository->salaryByEffectiveDate(
                $users->id,
        );

        if (isset($salaryBasedOnMonth->salary)) {
            $usersalary = $salaryBasedOnMonth->salary;
        } else {
            $usersalary = 0;
        }

        $days = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        $deduction = floor($usersalary - (($usersalary / $days) * $leavedayscount));

        $epfvalue = $usersalary * 0.12;
        if ($epfvalue > 1800) {
            $epf = 0;
        } else {
            $epf = 0;
        }
    
        if (strpos($epf, '.') !== false) {
            $epf = number_format($epf, 2, '.', '');
        }
                
        return ['leavedays' => $leavedayscount, 'epf' => $epf, 'deduction' => $usersalary - $deduction];
    }

    public function getSalaryDataOverView($id, $month, $year)
    {
        $usersalarydata = $this->salaryGenerate::orderBy('id', 'desc')->where('user_id', $id);
        if ($month) {
            $usersalarydata = $usersalarydata->where('for_month', 'LIKE', '%' . $month . '%');
        }
        if ($year) {
            $usersalarydata =  $usersalarydata->where('for_month', 'LIKE', '%' . $year . '%');
        }
        return $usersalarydata->get();
    }

    public function getSalarySlipsByMonth($month)
    {
        return $this->salaryGenerate::with('SalaryUser')->where('for_month', '=', $month)->get();
    }   

    //Salary Details Module
    public function SalarySlipGeneratedMonths()
    {
        return $this->salaryGenerate::select('for_month')->get()->unique('for_month');
    }

    public function SalarySlipDetails($month, $year, $department, $userid)
    {
        $usersalarydata = $this->salaryGenerate::with('SalaryUser')->orderBy('id', 'desc');
        $usersalarynettotal = $this->salaryGenerate::orderBy('id', 'desc');

        if ($month) {
            $usersalarydata = $usersalarydata->where('for_month', 'LIKE', '%' . $month . '%');
            $usersalarynettotal = $usersalarynettotal->where('for_month', 'LIKE', '%' . $month . '%');
        }
        if ($year) {
            $usersalarydata =  $usersalarydata->where('for_month', 'LIKE', '%' .  $year . '%');
            $usersalarynettotal =  $usersalarynettotal->where('for_month', 'LIKE', '%' .  $year . '%');
        }

        if ($department) {
            $usersalarydata = $usersalarydata->whereHas('SalaryUser', function ($q) use ($department) {
                $q->where('department_id', '=', $department);
            });
            $usersalarynettotal = $usersalarynettotal->whereHas('SalaryUser', function ($q) use ($department) {
                $q->where('department_id', '=', $department);
            });;
        }

        if ($userid) {
            $usersalarydata = $usersalarydata->where('user_id', $userid);
            $usersalarynettotal = $usersalarynettotal->where('user_id', $userid);
        }

        $usersalarydata = $usersalarydata->paginate(10);
        $usersalarynettotal = $usersalarynettotal->sum('net_total');

        return ['usersalarydata' => $usersalarydata, 'usersalarynettotal' => $usersalarynettotal];
    }

    public function exportQuery($request)
    {
        $usersalarydata = $this->salaryGenerate::with('SalaryUser')->orderBy('id', 'desc');
        
        if ($request->username) {
            $usersalarydata = $usersalarydata->where('user_id', '=', $request->username);
        }

        if ($request->month) {
            $usersalarydata = $usersalarydata->where('for_month', 'like', '%' . $request->month . '%');
        }

        if ($request->year) {
            $usersalarydata = $usersalarydata->where('for_month', 'like', '%' . $request->year . '%');
        }

        if ($request->department) {
            $usersalarydata = $usersalarydata->whereHas('SalaryUser', function ($q) use ($request) {
                $q->where('department', '=', $request->department);
            });
        }

        return  $usersalarydata->get();
    }
}
