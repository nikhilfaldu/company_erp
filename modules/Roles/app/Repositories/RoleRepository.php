<?php

namespace Roles\Repositories;

use Illuminate\Support\Facades\Auth;
use Roles\Interfaces\RoleInterface;
use Spatie\Permission\Models\Role;

class RoleRepository implements RoleInterface
{
  protected $role;

  function __construct(Role $role)
  {
    $this->role = $role;
  }

  public function getAll()
  {
    return $this->role::orderBy('id', 'desc')->where('id', '!=', 1)->get();
  }

  public function getDatatable($list)
  {
    return datatables()->of($list)
      ->addColumn('name', function ($data) {
        $name = $data->name;
        return $name;
      })
      ->addColumn('action', function ($data) {
        $button = '';
        if (Auth::user()->can('update role')) {
          $button .= '<a href=' . route('role.edit', $data->id) . ' class="btn" title="Edit"><i class="fas fa-edit"></i></a>';
        }
        return $button;
      })
      ->rawColumns(['username', 'action'])
      ->make(true);
  }

  public function storeRole($request)
  {
    $rolename = $request->name;
    $rolepermissions = $request->role_permissions;
    $newrole = $this->role::create(['name' => $rolename]);
    $newrole->syncPermissions($rolepermissions);
  }

  public function updateRole($request, $id)
  {
    $role = $this->getRoleById($id);
    $rolename = $request->name;
    $rolepermissions = $request->role_permissions;
    $role->name = $rolename;
    $role->save();

    $role->syncPermissions($rolepermissions);
  }

  public function getRoleById($id)
  {
    return $this->role::Find($id);
  }

  public function pluckRole()
  {
    return $this->role::pluck('name', 'name')->all();
  }
}
