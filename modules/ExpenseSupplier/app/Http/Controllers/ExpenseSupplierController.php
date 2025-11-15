<?php

namespace ExpenseSupplier\Http\Controllers;

use ExpenseSupplier\Http\Requests\CreateExpenseSupplierRequest;
use ExpenseSupplier\Repositories\ExpenseSupplierRepository;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExpenseSupplierController extends Controller
{

    protected $expenseSupplierRepository;
    public function __construct(ExpenseSupplierRepository $expenseSupplierRepository)
    {
        $this->middleware('permission:read expenseSupplier', ['only' => ['index']]);
        $this->middleware('permission:create expenseSupplier', ['only' => ['create', 'store']]);
        $this->middleware('permission:update expenseSupplier', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete expenseSupplier', ['only' => ['destroy']]);
        $this->middleware('permission:export expenseSupplier data', ['only' => ['exportExpenseSuppliers']]);
        $this->expenseSupplierRepository = $expenseSupplierRepository;
    }
    
    public function index(Request $request)
    {
        $list = $this->expenseSupplierRepository->getAll($request);
        if (request()->ajax()) {
            return $this->expenseSupplierRepository->getDatatable($list);
        }
        return view('ExpenseSupplier::index', compact('list'));
    }

    public function create()
    {
        return view('ExpenseSupplier::create');
    }

    public function store(CreateExpenseSupplierRequest $request)
    {
       $this->expenseSupplierRepository->createExpenseSupplier($request->all());
       return response()->json(['success' => 'Supplier Created Successfully!!']);
    }

    public function edit($id)
    {
        $data = $this->expenseSupplierRepository->getExpenseSupplierById($id);
        return view('ExpenseSupplier::edit', compact('data'));
    }

    public function update(CreateExpenseSupplierRequest $request, $id)
    {
        $this->expenseSupplierRepository->updateExpenseSupplier($request->all(), $id);
        return response()->json(['success' => 'Supplier Updated successfully!!']);
    }

    public function destroy($id)
    {
        $expenseSupplier = $this->expenseSupplierRepository->getExpenseSupplierById($id);
        $expenseSupplier->delete();
        return response()->json(['success' => 'Supplier deleted successfully!!']);
    }

    public function exportExpenseSuppliers(Request $request) 
    {    
        $expenseSuppliers = $this->expenseSupplierRepository->getAll($request)->get();
        return commonExport($expenseSuppliers, 'ExpenseSupplier::export', 'expenseSupplier');
    }
}
