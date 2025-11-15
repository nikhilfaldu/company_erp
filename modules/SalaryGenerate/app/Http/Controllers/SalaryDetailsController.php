<?php

namespace SalaryGenerate\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Department\Repositories\DepartmentRepository;
use SalaryGenerate\Repositories\SalaryGenerateRepository;
use Users\Repositories\UserRepository;

class SalaryDetailsController extends Controller
{
    protected $salaryGenerateRepository;
    protected $userRepository;
    protected $departmentRepository;
    public function __construct(
        SalaryGenerateRepository $salaryGenerateRepository,
        UserRepository $userRepository,
        DepartmentRepository $departmentRepository
    ) {
        $this->middleware('permission:generate salary slip', ['only' => ['index']]);
        $this->salaryGenerateRepository = $salaryGenerateRepository;
        $this->userRepository = $userRepository;
        $this->departmentRepository = $departmentRepository;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $department = $this->departmentRepository->getDepartmentList();
        $users = $this->userRepository->getUserListAll();

        $month = $request->month;
        $year = $request->year;
        $details = $this->salaryGenerateRepository->SalarySlipDetails(
            $month,
            $year,
            $request->department,
            $request->username
        );
        $monthdropdown = $this->salaryGenerateRepository->SalarySlipGeneratedMonths();
        $monthdropdown = $monthdropdown->sortByDesc(function ($item) {
            return (date('Y-m-01', strtotime($item->for_month)));
        });

        $usersalarydata = $details['usersalarydata'];
        $usersalarynettotal = $details['usersalarynettotal'];

        if ($request->ajax()) {
            return view('SalaryGenerate::salarydetails.ajaxtable', compact('usersalarydata', 'usersalarynettotal'));
        }

        return view(
            'SalaryGenerate::salarydetails.index',
            compact(
                'usersalarydata',
                'month',
                'year',
                'usersalarynettotal',
                'users',
                'department',
                'monthdropdown'
            )
        );
    }

    public function exportSalaryDetails(Request $request) {
        $usersalarydata = $this->salaryGenerateRepository->exportQuery($request);
        return commonExport($usersalarydata, 'SalaryGenerate::salarydetails.export', 'salaryDetailed');
    }
}
