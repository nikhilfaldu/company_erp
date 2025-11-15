<?php

namespace ExpenseType\Http\Controllers;

use ExpenseType\Http\Requests\CreateExpenseTypeRequest;
use ExpenseType\Repositories\ExpenseTypeRepository;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExpenseTypeController extends Controller
{

    protected $expenseTypeRepository;
    public function __construct(ExpenseTypeRepository $expenseTypeRepository)
    {
        $this->middleware('permission:read expenseType', ['only' => ['index']]);
        $this->middleware('permission:create expenseType', ['only' => ['create', 'store']]);
        $this->middleware('permission:update expenseType', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete expenseType', ['only' => ['destroy']]);
        $this->middleware('permission:export expenseType data', ['only' => ['exportExpenseTypes']]);
        $this->expenseTypeRepository = $expenseTypeRepository;
    }
    
    public function index(Request $request)
    {
        $list = $this->expenseTypeRepository->getAll($request);
        if (request()->ajax()) {
            return $this->expenseTypeRepository->getDatatable($list);
        }
        return view('ExpenseType::index', compact('list'));
    }

    public function create()
    {
        return view('ExpenseType::create');
    }

    public function store(CreateExpenseTypeRequest $request)
    {
       $this->expenseTypeRepository->createExpenseType($request);
       return response()->json(['success' => 'ExpenseType Created Successfully!!']);
    }

    public function edit($id)
    {
        $data = $this->expenseTypeRepository->getExpenseTypeById($id);
        return view('ExpenseType::edit', compact('data'));
    }

    public function update(CreateExpenseTypeRequest $request, $id)
    {
        $this->expenseTypeRepository->updateExpenseType($request, $id);
        return response()->json(['success' => 'ExpenseType Updated successfully!!']);
    }

    public function destroy($id)
    {
        $expenseType = $this->expenseTypeRepository->getExpenseTypeById($id);
        $expenseType->delete();
        return response()->json(['success' => 'ExpenseType deleted successfully!!']);
    }

    public function exportExpenseTypes(Request $request) 
    {    
        $expenseTypes = $this->expenseTypeRepository->getAll($request)->get();
        return commonExport($expenseTypes, 'ExpenseType::export', 'expenseType');
    }
}
