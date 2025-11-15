<?php

namespace Department\Repositories;

use Department\Models\Department;
use Department\Interfaces\DepartmentInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Users\Models\User;

class DepartmentRepository implements DepartmentInterface
{
  protected $department;
  protected $user;

  function __construct(Department $department, User $user)
  {
    $this->department = $department;
    $this->user = $user;
  }

  public function getAll($request)
  {
    $department = $this->department
      ->leftJoin('users', 'department.head', '=', 'users.id')
      ->select('department.*', DB::raw('CONCAT(users.first_name, " ", users.last_name) as head_name'));
    searchColumn($request->input('columns'), $department, ['head_name']);
    orderColumn($request, $department, 'department.id');

    return $department;
  }

  public function getDatatable($list)
  {
    return datatables()->of($list)
      ->addColumn('name', function ($data) {
        $name = $data->name;
        return $name;
      })
      ->addColumn('head_name', function ($data) {
        $head = $data->head_name;
        return $head;
      })
      ->addColumn('created_by', function ($data) {
        $created_by = $data->created_by;
        return $created_by;
      })
      ->addColumn('action', function ($data) {
        $button = '';
        if (Auth::user()->can('update department')) {
          $button .= '<button data-editdepartmentid="' . $data->id . '" data-toggle="modal" title="Edit" data-target="#newDepartmentEntry" class="btn editdepartmentEntry"><i class="fas fa-edit"></i></button>';
        }
        // if (Auth::user()->can('delete department')) {
        //     $button .= '<button type="button" class="deleteDepartmentEntry btn" title="Delete" data-deletedepartmentid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
        // }
        return $button;
      })->rawColumns(['File', 'action'])
      ->make(true);
  }

  public function storeDepartment($request)
  {
    if (isset($request->educational)) {
      $educational = 1;
    } else {
      $educational = 0;
    }

    $this->department::create([
      'name' => $request->name,
      'head' => $request->head,
      'created_by' => Auth::user()->first_name . " " . Auth::user()->last_name,
      'educational' => $educational
    ]);
  }

  public function updateDepartment($request, $id)
  {
    if (isset($request->educational)) {
      $educational = 1;
    } else {
      $educational = 0;
    }

    $department = $this->department::find($id);
    $department->name = $request->name;
    $department->head = $request->head;
    $department->educational = $educational;
    $department->save();
  }

  public function getDepartmentById($id)
  {
    return $this->department::Find($id);
  }

  public function getUserWithPermission()
  {
    return $this->user::select('id', 'first_name', 'last_name')->where('id', '!=', '1')->get();
  }

  public function checkSameHeadExist($name, $head)
  {
    return $this->department::where("name", $name)->orwhere("head",  $head)->exists();
  }

  public function checkSameHeadExistForUpdate($name, $head, $id)
  {
    return $this->department::where('id', '!=', $id)->where(function ($query) use ($name, $head) {
      $query->where("name",  $name)->orwhere("head",  $head);
    })->exists();
  }

  public function getDepartmentList()
  {
    return $this->department::select('id', 'name')->get();
  }
}
