<?php

namespace ExpenseType\Repositories;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use ExpenseType\Models\ExpenseType;
use ExpenseType\Interfaces\ExpenseTypeInterface;
use Illuminate\Support\Facades\DB;

class ExpenseTypeRepository implements ExpenseTypeInterface
{
    protected $expenseType;
    function __construct(ExpenseType $expenseType)
    {
        $this->expenseType = $expenseType;
    }

    public function getAll($request)
    {
        $expenseType = $this->expenseType
        ->leftJoin('users as created_by_user', 'created_by_user.id', '=', 'expense_type.created_by')
        ->select(
            'expense_type.*',
            DB::raw('CONCAT(created_by_user.first_name, " ", created_by_user.last_name) as created_by_name')
        );

        searchColumn($request->input('columns'), $expenseType, ['created_by_name']);
        orderColumn($request, $expenseType, 'expense_type.id');

        return $expenseType;
    }

    public function getDatatable($list)
    {
        return datatables()->of($list)
        ->addColumn('expense_type', function ($data) {
            return $data->expense_type;
        })
        ->addColumn('remarks', function ($data) {
            return $data->remarks;
        })
        ->addColumn('created_by_name', function ($data) {
            return $data->created_by_name;
        })
        ->addColumn('action', function ($data) {
            $button = "";
            if (Auth::user()->can('update expenseType')) {
                $button .= '<button data-toggle="modal" data-target="#newExpenseTypeEntry" type="button" class="editExpenseTypeEntry btn" title="Edit" data-editexpenseTypeid="' . $data->id . '"><i class="fa fa-edit"></i></button>';
            }
            if (Auth::user()->can('delete expenseType')) {
                $button .= '<button type="button" class="deleteExpenseTypeEntry btn" title="Delete" data-deleteexpenseTypeid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
            }
            return $button;
        })->rawColumns(['action'])
        ->make(true);
    }

    public function createExpenseType($data)
    {
        $this->expenseType::create([
            'expense_type' => $data->expense_type,
            'remarks' => $data->remarks,
            'created_by' => Auth::id(),
        ]);
    }

    public function getExpenseTypeById($id)
    {
        return $this->expenseType::Find($id);
    }

    public function updateExpenseType($data, $id)
    {
        $event = $this->getExpenseTypeById($id);
        $event->expense_type = $data->expense_type;
        $event->remarks = $data->remarks;
        $event->save();
    }

    public function getExpenseTypes() {
        return $this->expenseType::get();
    }
}
