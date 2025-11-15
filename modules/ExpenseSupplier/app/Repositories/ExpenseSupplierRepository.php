<?php

namespace ExpenseSupplier\Repositories;

use ExpenseSupplier\Interfaces\ExpenseSupplierInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use ExpenseSupplier\Models\ExpenseSupplier;
use Illuminate\Support\Facades\DB;

class ExpenseSupplierRepository implements ExpenseSupplierInterface
{
    protected $expenseSupplier;
    function __construct(ExpenseSupplier $expenseSupplier)
    {
        $this->expenseSupplier = $expenseSupplier;
    }

    public function getAll($request)
    {
        $expenseSupplier = $this->expenseSupplier
        ->leftJoin('users as created_by_user', 'created_by_user.id', '=', 'expense_supplier.created_by')
        ->select(
            'expense_supplier.*',
            DB::raw('CONCAT(created_by_user.first_name, " ", created_by_user.last_name) as created_by_name')
        );

        searchColumn($request->input('columns'), $expenseSupplier, ['created_by_name']);
        orderColumn($request, $expenseSupplier, 'expense_supplier.id', 'created_by_name');

        return $expenseSupplier;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
        ->addColumn('supplier_name', function ($data) {
            return $data->supplier_name;
        })
        ->addColumn('contact_no_1', function ($data) {
            return $data->contact_no_1;
        })
        ->addColumn('contact_no_2', function ($data) {
            return $data->contact_no_2 ?? "N/A";
        })
        ->addColumn('email', function ($data) {
            return $data->email ?? "N/A";
        })
        ->addColumn('address', function ($data) {
            return $data->address ?? "N/A";
        })
        ->addColumn('remarks', function ($data) {
            return $data->remarks ?? "N/A";
        })
        ->addColumn('supply_items', function ($data) {
            return $data->supply_items ?? "N/A";
        })
        ->addColumn('created_by_name', function ($data) {
            return $data->created_by_name;
        })
        ->addColumn('action', function ($data) {
            $button = "";
            if (Auth::user()->can('update expenseSupplier')) {
                $button .= '<button data-toggle="modal" data-target="#newExpenseSupplierEntry" type="button" class="editExpenseSupplierEntry btn" title="Edit" data-editexpenseSupplierid="' . $data->id . '"><i class="fa fa-edit"></i></button>';
            }
            if (Auth::user()->can('delete expenseSupplier')) {
                $button .= '<button type="button" class="deleteExpenseSupplierEntry btn" title="Delete" data-deleteexpenseSupplierid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
            }
            return $button;
        })->rawColumns(['action'])
        ->make(true);
    }

    public function createExpenseSupplier($data)
    {
        $data['created_by'] = Auth::id();
        $this->expenseSupplier::create($data);
    }

    public function getExpenseSupplierById($id)
    {
        return $this->expenseSupplier::Find($id);
    }

    public function updateExpenseSupplier($data, $id)
    {
        $supplier = $this->getExpenseSupplierById($id);
        $supplier->update($data);
    }

    public function getExpenseSuppliers() {
        return $this->expenseSupplier::get();
    }
}
