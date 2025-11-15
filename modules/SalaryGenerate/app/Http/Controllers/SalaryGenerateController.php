<?php

namespace SalaryGenerate\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Exports\SalaryReportExport;
use App\Http\Controllers\Controller;
use App\Mail\SalarySlip;
use Department\Repositories\DepartmentRepository;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;

use PDF;
use SalaryGenerate\Http\Requests\CreateSalaryGenerateRequest;
use SalaryGenerate\Repositories\SalaryGenerateRepository;
use SalaryIncrement\Repositories\SalaryIncrementRepository;
use StaffLeaveType\Models\LeaveType;
use Users\Repositories\UserRepository;

class SalaryGenerateController extends Controller
{
    protected $salaryGenerateRepository;
    protected $userRepository;
    protected $departmentRepository;
    protected $salaryIncrementRepository;
    public function __construct(
        SalaryGenerateRepository $salaryGenerateRepository,
        UserRepository $userRepository,
        DepartmentRepository $departmentRepository,
        SalaryIncrementRepository $salaryIncrementRepository
    ) {
        $this->middleware(
            'permission:generate salary slip',
            ['only' => ['index', 'show', 'store', 'delete', 'destroy']]
        );
        $this->salaryGenerateRepository = $salaryGenerateRepository;
        $this->userRepository = $userRepository;
        $this->departmentRepository = $departmentRepository;
        $this->salaryIncrementRepository = $salaryIncrementRepository;
    }

    public function index(Request $request)
    {
        $department = $this->departmentRepository->getDepartmentList();
        $users = $this->userRepository->getUserListAll();

        $monthdropdown = $this->salaryGenerateRepository->SalarySlipGeneratedMonths();
        $monthdropdown = $monthdropdown->sortByDesc(function ($item) {
            return (date('Y-m-01', strtotime($item->for_month)));
        });

        if (request()->ajax()) {
            $list = $this->userRepository->getUserListWithSalary($request);
            return $this->salaryGenerateRepository->getDatatableIndex($list);
        }
        return view('SalaryGenerate::salarygenerate.index', compact('users', 'department', 'monthdropdown'));
    }

    public function store(CreateSalaryGenerateRequest $request)
    {
        $isExist = $this->salaryGenerateRepository->getSalarySlipByUidMonth(
            $request->user_id,
            $request->month . "-" . $request->year
        );
        if ($isExist) {
            return response()->json(['errors' => 'Salary Slip Already Generated for this Month.']);
        } else {
            $this->salaryGenerateRepository->storeSalarySlip($request);
            return response()->json(['success' => 'Salary Slip Generated Successfully!!']);
        }
    }


    public function send_salaryslip_mail($userid, $for_month)
    {
        $users = $this->userRepository->getUserById($userid);
        $salarydata = $this->salaryGenerateRepository->getSalarySlipByUidMonth($userid, $for_month);
        $pdf = PDF::loadView('SalaryGenerate::salarygenerate.salaryslip', compact('users', 'salarydata'))->setPaper('a4', 'landscape');
        Mail::to($users->email)->send(new SalarySlip($pdf, $salarydata, $users));

        return redirect()->back()->with('success', 'Mail sent successfully!!');
    }


    public function usersalarylist(Request $request, $id)
    {
        if (Auth::id() == $id || Auth::user()->can('generate salary slip')) {
            $users = $this->userRepository->getUserById($id);
            if (request()->ajax()) {
                $list = $this->salaryGenerateRepository->getSalarySlipsByUserID($request, $id);
                // $list = $list->sortByDesc(function ($item) {
                //     return (date('Y-m-01', strtotime($item->for_month)));
                // });
                return $this->salaryGenerateRepository->getDatatableForUser($list);
            }
        } else {
            abort(403);
        }
        return view('SalaryGenerate::salarygenerate.usersalarylist', compact('users'));
    }

    public function salaryslip($id, $month)
    {
        if (Auth::id() == $id || Auth::user()->can('generate salary slip')) {
            $users = $this->userRepository->getUserById($id);
            $salarydata = $this->salaryGenerateRepository->getSalarySlipByUidMonth($id, $month);
        } else {
            abort(403);
        }

        return view('SalaryGenerate::salarygenerate.salaryslip', compact('users', 'salarydata'));
    }

    public function downloadsalarypdf(Request $request, $id, $month)
    {
        if (Auth::id() == $id || Auth::user()->can('generate salary slip')) {
            $users = $this->userRepository->getUserById($id);
            $salarydata = $this->salaryGenerateRepository->getSalarySlipByUidMonth($id, $month);
            if ($request->has('download')) {
                $pdf = PDF::loadView(
                    'SalaryGenerate::salarygenerate.salaryslip',
                    compact(
                        'users',
                        'salarydata'
                    )
                )->setPaper('a4', 'landscape');
                return $pdf->download('salary-slip-' . $salarydata->for_month . '.pdf');
            }
        } else {
            abort(403);
        }
    }

    public function destroy($id)
    {
        $salarygenerate = $this->salaryGenerateRepository->getSalarySlipByid($id);
        $salarygenerate->delete();
        return response()->json(['success' => 'Salary Slip deleted successfully!!']);
    }

    public function export(Request $request)
    {
        $searchmonth = $request->month;
        $salarydata = $this->salaryGenerateRepository->getSalarySlipsByMonth($searchmonth);

        $usedRandomNumbers = [];
        $items = [];
        foreach ($salarydata as $usersalary) {
            do {
                $randomNo = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
            } while (in_array($randomNo, $usedRandomNumbers));
            $usedRandomNumbers[] = $randomNo;

            $items[] = [
                'Debit Account Number' => "925020009432181",
                'Transaction Amount' => $usersalary->net_total,
                'Transaction Currency' => '',
                'Beneficiary Account Number' => $usersalary->SalaryUser->details->bank_ac_number ?? 'N/A',
                'Transaction Date' => date('d-m-Y'),
                'Customer Reference Number' => $usersalary->SalaryUser->first_name . '/' .
                    ($usersalary->SalaryUser->mobile_number ?? 'N/A') . '/' .
                    $randomNo,
                'Beneficiary Code' => $usersalary->SalaryUser->details->epf_number ?? 'N/A',
                'Beneficiary Name' => $usersalary->SalaryUser->details->name_as_per_bank_account ??
                    $usersalary->SalaryUser->first_name . ' ' . $usersalary->SalaryUser->last_name,
            ];
        }

        return Excel::download(new SalaryReportExport($items), 'SalaryData_' . $searchmonth . '.xlsx');
    }


    public function usersalaryoverview($id, Request $request)
    {
        $month = $request->month;
        $year = $request->year;
        $usersalarydata = $this->salaryGenerateRepository->getSalaryDataOverView($id, $month, $year);
        return view('SalaryGenerate::salarygenerate.usersalaryoverview', compact('usersalarydata', 'month', 'year'));
    }

    public function show($id)
    {
        $users = $this->userRepository->getUserById($id);

        return view('SalaryGenerate::salarygenerate.show', compact('users'));
    }

    public function getleave_count_from_month(Request $request)
    {
        $user = $this->userRepository->getUserById($request->userid);

        $lwpTypeId = LeaveType::where('leave_name', 'lwp')->value('id');
        $leavedayscount = $user->lwpLeaves()
            ->where('leave_type_id', $lwpTypeId)
            ->whereMonth('leave_date', date('m', strtotime($request->salarymonth)))
            ->whereYear('leave_date', $request->salaryyear)
            ->sum('total_days');

        $data = $this->salaryGenerateRepository->epf_LeaveData(
            $user,
            date('Y-m-01', strtotime($request->salarymonth . " " . $request->salaryyear)),
            date("n", strtotime($request->salarymonth)),
            $request->salaryyear,
            $leavedayscount
        );

        return response()->json([
            'leave_days_lwp' => $leavedayscount,
            'epf' => $data['epf'],
            'deduction' => $data['deduction']
        ]);
    }

    public function paidUnpaid($id)
    {
        $sg = $this->salaryGenerateRepository->getSalarySlipByid($id);
        $sg->payment_status = $sg->payment_status == "Unpaid" ?
            "Paid" : "Unpaid";
        $sg->save();

        return redirect()->back()->with('success', 'Payment Status Updated successfully!!');
    }
}
