<?php

namespace Expense\Http\Controllers;

use Expense\Http\Requests\CreateExpenseRequest;
use Expense\Repositories\ExpenseRepository;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use ExpenseSupplier\Repositories\ExpenseSupplierRepository;
use ExpenseType\Repositories\ExpenseTypeRepository;
use ZipArchive;

class ExpenseController extends Controller
{

    protected $expenseRepository;
    protected $expenseTypeRepository;
    protected $expenseSupplierRepository;

    public function __construct(ExpenseRepository $expenseRepository, ExpenseTypeRepository $expenseTypeRepository, ExpenseSupplierRepository $expenseSupplierRepository)
    {
        $this->middleware('permission:read expense', ['only' => ['index']]);
        $this->middleware('permission:create expense', ['only' => ['create', 'store']]);
        $this->middleware('permission:update expense', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete expense', ['only' => ['destroy']]);
        $this->middleware('permission:export expense data', ['only' => ['exportExpenses']]);
        $this->expenseRepository = $expenseRepository;
        $this->expenseTypeRepository = $expenseTypeRepository;
        $this->expenseSupplierRepository = $expenseSupplierRepository;
    }
    
    public function index(Request $request)
    {
        $expenseTypes = $this->expenseTypeRepository->getExpenseTypes();
        $expenseSupplier = $this->expenseSupplierRepository->getExpenseSuppliers();

        if (request()->ajax()) {
            $list = $this->expenseRepository->getAll($request);
            return $this->expenseRepository->getDatatable($list);
        }
        return view('Expense::index', compact('expenseTypes', 'expenseSupplier'));
    }

    public function create(Request $request)
    {
        $expenseTypes = $this->expenseTypeRepository->getExpenseTypes();
        $expenseSupplier = $this->expenseSupplierRepository->getExpenseSuppliers();

        $users = getUsers();
        return view('Expense::create', compact('expenseTypes', 'users', 'expenseSupplier'));
    }

    public function store(CreateExpenseRequest $request)
    {
       $this->expenseRepository->createExpense($request);
       return response()->json(['success' => 'Expense Created Successfully!!']);
    }

    public function edit(Request $request, $id)
    {
        $expenseTypes = $this->expenseTypeRepository->getExpenseTypes();
        $data = $this->expenseRepository->getExpenseById($id);
        $expenseSupplier = $this->expenseSupplierRepository->getExpenseSuppliers();

        $users = getUsers();
        return view('Expense::edit', compact('data', 'expenseTypes', 'users', 'expenseSupplier'));
    }

    public function update(CreateExpenseRequest $request, $id)
    {
        $this->expenseRepository->updateExpense($request, $id);
        return response()->json(['success' => 'Expense Updated successfully!!']);
    }

    public function invoice(Request $request, $id)
    {
        $data = $this->expenseRepository->getExpenseById($id);
        return view('Expense::invoice', compact('data'));
    }

    public function destroy($id)
    {
        $expense = $this->expenseRepository->getExpenseById($id);
        $expense->delete();
        return response()->json(['success' => 'Expense deleted successfully!!']);
    }

    public function exportExpenses(Request $request) 
    {    
        $expenses = $this->expenseRepository->getAll($request)->get();
        return commonExport($expenses, 'Expense::export', 'expense');
    }

    public function downloadRemoveInvoice($id, $type) 
    {    
        if ($type == "remove") {
            $expenseFile = $this->expenseRepository->getExpenseFileByid($id);
            $expenseFile->delete();
            return response()->json(['success' => 'File deleted successfully!!']);
        } else {
            $expenseFile = $this->expenseRepository->getExpenseFileByid($id);
            $pathToFile = storage_path('app/public/expense_attachment/' . $expenseFile->file);
            return response()->download($pathToFile);
        }
    }

    public function uploadInvoice(Request $request, $id) 
    {    
        $this->expenseRepository->invoiceUpload($request, $id);
        return response()->json(['success' => 'Files Uploaded Successfully!!']);
    }

    public function download($id)
    {
        $files = $this->expenseRepository->getExpenseFiles($id);
        $zipFileName = 'expense_' . time() . '.zip';

        $zip = new ZipArchive;
        if ($zip->open(storage_path('app/public/' . $zipFileName), ZipArchive::CREATE) === TRUE) {
            foreach ($files as $file) {
                $filePath = storage_path('app/public/expense_attachment/' . $file->file);

                if (file_exists($filePath)) {
                    $zip->addFile($filePath, $file->file);
                }
            }
            $zip->close();
        } 

        return response()->download(storage_path('app/public/' . $zipFileName))->deleteFileAfterSend();
    }
}
