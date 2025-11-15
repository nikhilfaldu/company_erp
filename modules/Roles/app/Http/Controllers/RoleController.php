<?php

namespace Roles\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use App\Http\Controllers\Controller;
use Roles\Http\Requests\CreateRoleRequest;
use Roles\Repositories\RoleRepository;
use App\Exports\CommonExport;

class RoleController extends Controller
{
    protected $roleRepository;

    function __construct(RoleRepository $roleRepository)
    {
        $this->middleware('permission:read role', ['only' => ['index', 'store']]);
        $this->middleware('permission:create role', ['only' => ['create', 'store']]);
        $this->middleware('permission:update role', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete role', ['only' => ['destroy']]);
        $this->middleware('permission:export role data', ['only' => ['exportRole']]);
        $this->roleRepository = $roleRepository;
    }
   
    public function index(Request $request)
    {
        if (request()->ajax()) {
            $list = $this->roleRepository->getAll();
            return $this->roleRepository->getDatatable($list);
        }
        return view('Roles::index');
    }

    public function create()
    {
        return view('Roles::create');
    }

    public function store(CreateRoleRequest $request)
    {
        $this->roleRepository->storeRole($request);
        return redirect()->route('role.index')->with('success', 'New Role created successfully!!');
    }

    public function edit($id)
    {
        $role = $this->roleRepository->getRoleById($id);
        $permissions = Permission::all();
        return view('Roles::edit', compact('role', 'permissions'));
    }

    public function update(CreateRoleRequest $request, $id)
    {
        $this->roleRepository->updateRole($request,$id);
        return redirect()->route('role.index')->with('success', 'Role Updated successfully!!');
    }

    public function destroy($id)
    {
        $role = $this->roleRepository->getRoleById($id);
        $role->delete();
        return response()->json(['success' => 'Role deleted successfully!!']);
    }

    public function exportRole(Request $request) 
    {    
        $roles = $this->roleRepository->getAll();
        return CommonExport($roles, 'Roles::export', 'roles');
    }
}
