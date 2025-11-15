<?php

namespace SalaryIncrement\Repositories;


use Illuminate\Support\Facades\Auth;
use SalaryIncrement\Models\SalaryIncrement;
use SalaryIncrement\Interfaces\SalaryIncrementInterface;

class SalaryIncrementRepository implements SalaryIncrementInterface
{
    protected $salaryIncrement;
    function __construct(SalaryIncrement $salaryIncrement)
    {
        $this->salaryIncrement = $salaryIncrement;
    }

    public function getAll()
    {
        return $this->salaryIncrement::orderBy('id', 'desc')->get();
    }

    public function getDatatableIndex($list)
    {
        return datatables()->of($list)
            ->addColumn('name', function ($data) {
                if ($data->status == config('constants.STATUS.ACTIVE')) {
                    $name = $data->first_name . " " . $data->last_name  . '<i title="Active User" class="fa fa-circle text-success user-status-indicator"></i>';
                } else {
                    $name = $data->first_name . " " . $data->last_name . '<i title="Inactive User" class="fa fa-circle text-danger user-status-indicator"></i>';
                }
                return $name;
            })
            ->addColumn('current_salary', function ($data) {
                $salary = $data->current_salary;
                return $salary;
            })
            ->addColumn('action', function ($data) {
                $button = '<a href=' . route('salary-increments.show', $data->id) . ' class="btn" title="Edit"><i class="fas fa-edit"></i></a>';
                return $button;
            })->rawColumns(['name', 'action'])
            ->make(true);
    }

    public function getDatatableForUser($list)
    {
        return datatables()->of($list)
            ->addColumn('Salary', function ($data) {
                return $data->salary;
            })
            ->addColumn('Effective Date', function ($data) {
                return $data->effective_date;
            })
            ->addColumn('Description', function ($data) {
                return $data->description;
            })
            ->addColumn('Created By', function ($data) {
                return $data->created_by;
            })
            ->addColumn('action', function ($data) {
                $button = "";
                $button .= '<button data-toggle="modal" data-target="#newSalaryIncrementEntry" type="button" class="editSalaryIncEntry btn" title="Edit" data-editsalaryIncid="' . $data->id . '"><i class="fa fa-edit"></i></button>';
                $button .= '<button type="button" class="deleteSalaryIncrementEntry btn" title="delete" data-deletesalaryincid="' . $data->id . '"><i class="fas fa-trash"></i></button>';
                return $button;
            })
            ->make(true);
    }

    public function getSalaryIncById($id)
    {
        return $this->salaryIncrement::Find($id);
    }

    public function getSalariesByUserID($uid)
    {
        return $this->salaryIncrement::where('user_id', '=', $uid)->orderBy('id', 'desc')->get();
    }

    public function storeSalaryInc($request)
    {
        $this->salaryIncrement::create([
            'effective_date' => $request->effective_date,
            'created_by' => Auth::user()->first_name . " " . Auth::user()->last_name,
            'salary' =>  $request->salary,
            'description' =>  $request->description,
            'user_id' =>  $request->id,
        ]);

        $msg = "We are very pleased to inform you that your salary has been increased by ". $request->salary;
        send_notification($request->id, $msg, route('users.show', $request->id));
    }

    public function latestSalaryIncsecond($uid)
    {
        return $this->salaryIncrement::where('user_id', $uid)->orderBy('id', 'desc')->skip(1)->first();
    }

    public function salaryByEffectiveDate($uid)
    {
        return  $this->salaryIncrement::where('user_id', $uid)->orderByRaw('effective_date desc')->first();
    }

    public function exportQuery($request)
    {
        $usersalaryinc = $this->salaryIncrement::with('salary_users');

        if ($request->username) {
            $usersalaryinc = $usersalaryinc->where('user_id', '=', $request->username);
        }

        if ($request->department) {
            $usersalaryinc = $usersalaryinc->whereHas('salary_users', function ($q) use ($request) {
                $q->where('department_id', '=', $request->department);
            });
        }

       return $usersalaryinc->get();
    }

    public function updateSalaryInc($data, $id) {
        $salary = $this->getSalaryIncById($id);
        $salary->effective_date = $data->effective_date;
        $salary->salary = $data->salary;
        $salary->created_by = Auth::user()->name;
        $salary->description = $data->description;
        $salary->save();
    }
}
