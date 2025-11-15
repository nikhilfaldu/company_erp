<?php

namespace Expense\Repositories;

use Expense\Interfaces\ExpenseInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Expense\Models\Expense;
use Expense\Models\ExpenseFiles;
use Illuminate\Support\Facades\DB;

class ExpenseRepository implements ExpenseInterface
{
    protected $expense;
    protected $expenseFile;

    function __construct(Expense $expense, ExpenseFiles $expenseFile)
    {
        $this->expense = $expense;
        $this->expenseFile = $expenseFile;
    }

    public function getAll($request)
    {
        $expenseList = $this->expense::with('files')
            ->leftJoin('users as created_by_user', 'created_by_user.id', '=', 'expense.created_by')
            ->leftJoin('expense_supplier', 'expense_supplier.id', '=', 'expense.supplier_id')
            ->leftJoin('expense_type', 'expense_type.id', '=', 'expense.expense_type_id')
            ->when(!empty($request['start_date']), function ($query) use ($request) {
                return $query->whereDate('payment_date', '>=', $request['start_date']);
            })
            ->when(!empty($request['end_date']), function ($query) use ($request) {
                return $query->whereDate('payment_date', '<=', $request['end_date']);
            })
            ->when(!empty($request['expense_type']), function ($query) use ($request) {
                return $query->whereIn('expense_type_id', $request['expense_type']);
            })
            ->when(!empty($request['supplier_id']), function ($query) use ($request) {
                return $query->whereIn('supplier_id', $request['supplier_id']);
            })
            ->select(
                'expense.*',
                DB::raw('CONCAT(created_by_user.first_name, " ", created_by_user.last_name) as created_by_name'),
                'expense_supplier.supplier_name',
                'expense_type.expense_type as expense_type_name'
            )->where('expense.year_id', getActiveYearId());

        searchColumn($request->input('columns'), $expenseList, ['created_by_name']);
        orderColumn($request, $expenseList, 'expense.id', 'created_by_name');

        return $expenseList;
    }

    public function getDatatable($list)
    {
        $totalCreditAmount = number_format($list->sum('credit_amount'), 2, '.', ',');
        $totalDebitAmount = number_format($list->sum('debit_amount'), 2, '.', ',');

        return datatables()->of($list)
            ->addColumn('expense_type_name', function ($data) {
                return $data->expense_type_name;
            })
            ->addColumn('supplier_name', function ($data) {
                return $data->supplier_name;
            })
            ->addColumn('invoice_no', function ($data) {
                return $data->invoice_no ?? "N/A";
            })
            ->addColumn('payment_date', function ($data) {
                return $data->payment_date;
            })
            ->addColumn('credit_amount', function ($data) {
                return '<span class="badge badge-success">' . $data->credit_amount . '</span>';
            })
            ->addColumn('debit_amount', function ($data) {
                return '<span class="badge badge-danger">' . $data->debit_amount . '</span>';
            })
            ->addColumn('description', function ($data) {
                return $data->description;
            })
            ->addColumn('created_by_name', function ($data) {
                return $data->created_by_name;
            })
            ->addColumn('payment_mode', function ($data) {
                return $data->payment_mode;
            })
            ->addColumn('action', function ($data) {
                $button = "";
                if (count($data->files) > 0) {
                    $button .= '<a class="btn" title="Download Bulk" href="' . route('expense.download', $data->id) . '"><i class="fa fa-download"></i></a>';
                }
                if (Auth::user()->can('update expense')) {
                    $button .= '<button data-toggle="modal" data-target="#newExpenseEntry" type="button" class="expenseInvoice btn" title="Invoice" data-expenseid="' . $data->id . '"><i class="fa fa-file"></i></button>';
                    $button .= '<button data-toggle="modal" data-target="#newExpenseEntry" type="button" class="editExpenseEntry btn" title="Edit" data-editexpenseid="' . $data->id . '"><i class="fa fa-edit"></i></button>';
                }
                if (Auth::user()->can('delete expense')) {
                    $button .= '<button type="button" class="deleteExpenseEntry btn" title="Delete" data-deleteexpenseid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
                }
                return $button;
            })->rawColumns(['action', 'credit_amount', 'debit_amount'])
            ->with([
                'total_credit_amount' => $totalCreditAmount,
                'total_debit_amount' => $totalDebitAmount
            ])
            ->make(true);
    }

    public function createExpense($request)
    {
        $data = $request->all();
        $data['year_id'] = getActiveYearId();
        $data['created_by'] = Auth::id();

        $expense = $this->expense::create($data);

        if($request->hasFile('file')) {
            foreach ($request->file('file') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/expense_attachment', $filename);
    
                $expenseFile = new $this->expenseFile;
                $expenseFile->expense_id = $expense->id;
                $expenseFile->file = $filename;
                $expenseFile->save();
            }
        }
    }

    public function invoiceUpload($request, $id)
    {
        if($request->hasFile('file')) {
            foreach ($request->file('file') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/expense_attachment', $filename);
    
                $expenseFile = new $this->expenseFile;
                $expenseFile->expense_id = $id;
                $expenseFile->file = $filename;
                $expenseFile->save();
            }
        }
    }

    public function getExpenseById($id)
    {
        return $this->expense::with('files')->Find($id);
    }

    public function getExpenseFiles($id)
    {
        return $this->expenseFile::where('expense_id', $id)->get();
    }

    public function getExpenseFileByid($id)
    {
        return $this->expenseFile->Find($id);
    }

    public function updateExpense($request, $id)
    {
        $data = $request->all();        
        $updatedata = $this->getExpenseById($id);
        $updatedata->update($data);
    }   
}
