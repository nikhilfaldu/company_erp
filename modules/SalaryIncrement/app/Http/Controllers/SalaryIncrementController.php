<?php

namespace SalaryIncrement\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Department\Repositories\DepartmentRepository;
use SalaryGenerate\Http\Requests\CreateSalaryIncrementRequest;
use SalaryIncrement\Repositories\SalaryIncrementRepository;
use Users\Repositories\UserRepository;

class SalaryIncrementController extends Controller
{
    protected $salaryIncrementRepository;
    protected $userRepository;
    protected $departmentRepository;
    public function __construct(
        SalaryIncrementRepository $salaryIncrementRepository,
        UserRepository $userRepository,
        DepartmentRepository $departmentRepository
    ) {
        $this->middleware('permission:salary increment', ['only' => ['index', 'show', 'store', 'delete', 'destroy']]);
        $this->salaryIncrementRepository = $salaryIncrementRepository;
        $this->userRepository = $userRepository;
        $this->departmentRepository = $departmentRepository;
    }

    public function index(Request $request)
    {
        $department = $this->departmentRepository->getDepartmentList();
        $users = $this->userRepository->getUserListAll();
        if (request()->ajax()) {
            $list = $this->userRepository->getUserListWithSalary($request);
            return $this->salaryIncrementRepository->getDatatableIndex($list);
        }
        return view('SalaryIncrement::index', compact('users', 'department'));
    }

    public function create()
    {
        return view('SalaryIncrement::create');
    }

    public function store(CreateSalaryIncrementRequest $request)
    {
        $this->salaryIncrementRepository->storeSalaryInc($request);
        return response()->json(['success' => 'Salary Increased Successfully!!']);
    }

    public function show($id)
    {
        $user = $this->userRepository->getUserById($id);
        if (request()->ajax()) {
            $list = $this->salaryIncrementRepository->getSalariesByUserID($id);
            return $this->salaryIncrementRepository->getDatatableForUser($list);
        }
        return view('SalaryIncrement::show', compact('user'));
    }

    public function destroy($id)
    {
        $data = $this->salaryIncrementRepository->getSalaryIncById($id);
        $latestfilesecond = $this->salaryIncrementRepository->latestSalaryIncsecond($data->user_id);
        if (!isset($latestfilesecond)) {
            return response()->json(['errors' => 'First Salary Cant be deleted, Create New Increment before delete!!']);
        }
        $data->delete($id);
        return response()->json(['success' => 'Salary Increment deleted successfully!!']);
    }

    public function edit($id)
    {
        $data = $this->salaryIncrementRepository->getSalaryIncById($id);
        return view('SalaryIncrement::edit', compact('data'));
    }

    public function update(CreateSalaryIncrementRequest $request, $id)
    {
        $this->salaryIncrementRepository->updateSalaryInc($request, $id);
        return response()->json(['success' => 'Salary Increment Updated successfully!!']);
    }

    public function exportSalaryIncrementdata(Request $request) 
    {    
        $salary = $this->salaryIncrementRepository->exportQuery($request);
        return commonExport($salary, 'SalaryIncrement::export', 'salaryIncrement');
    }
}
