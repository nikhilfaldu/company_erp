<?php

namespace Department\Http\Controllers;

use App\Http\Controllers\Controller;
use Department\Http\Requests\CreateDepartmentRequest;
use Department\Repositories\DepartmentRepository;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    protected $departmentRepository;

    function __construct(DepartmentRepository $departmentRepository)
    {
        $this->middleware('permission:read department', ['only' => ['index']]);
        $this->middleware('permission:create department', ['only' => ['create', 'store']]);
        $this->middleware('permission:update department', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete department', ['only' => ['destroy']]);
        $this->middleware('permission:export department data', ['only' => ['exportDepartment']]);
        $this->departmentRepository = $departmentRepository;
    }

    public function index(Request $request)
    {
        if (request()->ajax()) {
            $list = $this->departmentRepository->getAll($request);
            return $this->departmentRepository->getDatatable($list);
        }
        return view('Department::index');
    }

    public function create()
    {
        $users = $this->departmentRepository->getUserWithPermission();
        return view('Department::create', compact('users'));
    }

    public function store(CreateDepartmentRequest $request)
    {
        $this->departmentRepository->storeDepartment($request);
        return response()->json(['success' => 'Department Created Successfully!!']);
    }

    public function edit($id)
    {
        $data =  $this->departmentRepository->getDepartmentById($id);
        $users = $this->departmentRepository->getUserWithPermission($id);
        $userSelect = $data->head;
        return view('Department::edit', compact('users', 'data', 'userSelect'));
    }

    public function update(CreateDepartmentRequest $request, $id)
    {
        $this->departmentRepository->updateDepartment($request, $id);
        return response()->json(['success' => 'Department Updated successfully!!']);
    }

    public function destroy($id)
    {
        $department = $this->departmentRepository->getDepartmentById($id);
        $department->delete();
        return response()->json(['success' => 'Department deleted successfully!!']);
    }

    public function exportDepartment(Request $request) 
    {    
        $departments = $this->departmentRepository->getAll($request)->get();
        return commonExport($departments, 'Department::export', 'department');
    }
}
