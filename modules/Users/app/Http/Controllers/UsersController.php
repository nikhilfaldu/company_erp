<?php

namespace Users\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Users\Http\Requests\CreateUserInactiveDetailsRequest;
use Department\Models\Department;
use Department\Repositories\DepartmentRepository;
use Dotenv\Exception\ValidationException;
use Illuminate\Support\Facades\Cache;
use Roles\Repositories\RoleRepository;
use Spatie\Permission\Models\Role;
use Users\Repositories\UserRepository;
use Users\Http\Requests\CreateUserRequest;
use Users\Http\Requests\CreateUserShiftRequest;
use Users\Models\User;
use Users\Models\UserDetails;
use Users\Models\UserEducationalDetails;
use Users\Models\UserInactiveDetails;

class UsersController extends Controller
{
  protected $userRepository;
  protected $departmentRepository;
  protected $roleRepository;

  function __construct(UserRepository $userRepository, DepartmentRepository $departmentRepository, RoleRepository $roleRepository)
  {
    $this->middleware('permission:read users', ['only' => ['index']]);
    $this->middleware('permission:create users', ['only' => ['create', 'store']]);
    $this->middleware('permission:update users', ['only' => ['edit', 'update', 'blockUnblock', 'addUserShifts']]);
    $this->middleware('permission:delete users', ['only' => ['delete', 'destroy']]);
    $this->middleware('permission:export users data', ['only' => ['exportUsers']]);
    $this->middleware('permission:read usersDetails', ['only' => ['index']]);


    $this->userRepository = $userRepository;
    $this->departmentRepository = $departmentRepository;
    $this->roleRepository = $roleRepository;
  }

  public function index(Request $request)
  {
    $department = $this->departmentRepository->getDepartmentList();
    $users = $this->userRepository->getUserListAll();

    if (request()->ajax()) {
      $list = $this->userRepository->getAll($request);
      return $this->userRepository->getDatatable($list);
    }
    return view('Users::index', compact('department', 'users'));
  }

  public function show($id)
  {
    if (Auth::user()->can('read users') || $id == Auth::id()) {
      $users = $this->userRepository->getUserById($id);
      $roles = Role::pluck('name', 'id');
      $userRole = $users->roles->pluck('id')->first();
    } else {
      abort(403);
    }
    return view('Users::show', compact('users', 'roles', 'userRole'));
  }

  public function create()
  {
    $roles = $this->roleRepository->pluckRole();
    $department = $this->departmentRepository->getDepartmentList();
    return view('Users::create', compact('roles', 'department'));
  }

  public function store(CreateUserRequest $request)
  {
    $this->userRepository->storeUser($request);
    return response()->json(['success' => 'New User Created Successfully!!']);
  }

  public function destroy($id)
  {
    $isExist = Department::where("head",  $id)->exists();
    if ($isExist) {
      return response()->json(['errors' => 'Cant delete, User is a head of the department, change head and try again.']);
    } else {
      $user =  $this->userRepository->getUserById($id);
      $user->delete();
      return response()->json(['success' => 'User deleted successfully!!']);
    }
  }

  public function blockUnblock($id)
  {
    $this->userRepository->blockUnblock($id);
    return redirect()->route('users.index')->with('success', 'User Status Updated successfully!!');
  }

  public function blockUnblockStatus($id)
  {
    $this->userRepository->blockUnblockStatus($id);
    return response()->json(['success' => 'User Status Updated successfully!!']);
  }

  public function getuserlist(Request $request)
  {
    $department = $request->department;
    $userlist = $this->userRepository->getUserListFromDepartment($department);
    return response()->json(array('users' => $userlist));
  }

  public function exportUsers(Request $request)
  {
    $userdata = $this->userRepository->getAll($request);
    $userdata = $userdata->get()->makeHidden(['id', 'created_at', 'updated_at', 'salary']);

    return CommonExport($userdata, 'Users::export', 'users');
  }

  public function updatePersonalDetails(Request $request, $id)
  {
    $user = $this->userRepository->getUserById($id);
    $userDetail = $this->userRepository->getUserDetailsById($id);

    $data = [];

    if ($request->hasFile('image')) {
      $file = $request->file('image');
      $fileName = $file->getClientOriginalName();
      $file->storeAs('public/profile_img', $fileName);
      $data['image'] = 'storage/profile_img/' . $fileName;
    }

    $data['aadhar_number'] = $request->aadhar_number;
    $data['pan_number'] = $request->pan_number;

    $user->update($request->all());
    $userDetail->update($data);

    if ($request->has('roles')) {
      $role = Role::find($request->roles);
      if ($role) {
        $user->syncRoles([$role->name]);
      }
    }
    return back()->with('success', 'Personal details updated successfully!!');
  }

  public function updateAbout(Request $request, $id)
  {
    $user = $this->userRepository->getUserDetailsById($id);

    $user->update($request->all());
    return response()->json(['success' => 'User about updated successfully!!']);
  }

  public function updateContactDetails(Request $request, $id)
  {
    $user = $this->userRepository->getUserDetailsById($id);

    $user->update($request->all());
    return response()->json(['success' => 'Contact details updated successfully!!']);
  }

  public function updateEducationalDetails(Request $request, $id)
  {
    $user = $this->userRepository->storeEducationDetailsUser($request->all(), $id);
    return response()->json(['success' => 'Educational details updated successfully!!']);
  }

  public function deleteEducationDetail($id)
  {
    $result = $this->userRepository->deleteEducationDetail($id);
    if (isset($result['error'])) {
      return response()->json($result, 404);
    }
    return response()->json($result);
  }

  public function updateProfessionalDetails(Request $request, $id)
  {
    $user = $this->userRepository->getUserDetailsById($id);

    $user->update($request->all());
    return response()->json(['success' => 'Professional details updated successfully!!']);
  }

  public function updateSalaryDetails(Request $request, $id)
  {
    $user = $this->userRepository->getUserDetailsById($id);

    $user->update($request->all());
    return response()->json(['success' => 'Salary details updated successfully!!']);
  }

  public function updateEPFDetails(Request $request, $id)
  {
    $user = $this->userRepository->getUserDetailsById($id);

    $user->update($request->all());
    return response()->json(['success' => 'EPF details updated successfully!!']);
  }

  public function usersDetails($id)
  {
    $user = $this->userRepository->getUserById($id);
    $userDetail = UserDetails::where('user_id', $id)->orderBy('created_at', 'desc')->get();
    $userEducationalDetails = UserEducationalDetails::where('user_id', $id)->orderBy('created_at', 'desc')->get();
    $userInactiveDetails = UserInactiveDetails::where('user_id', $id)->with('inactiveDocuments')->first();
    return view('Users::partials.usersDetails', compact('user', 'userDetail', 'userEducationalDetails', 'userInactiveDetails'));
  }

  public function inactiveUserDetails($id, Request $request)
  {
    $users = $this->userRepository->getUserById($id);
    $inactiveDetails = $this->userRepository->getInactiveUserDetailsById($id);
    return view('Users::partials.inactiveUserDetailsFields', compact('users', 'inactiveDetails'));
  }

  public function storeInactiveUserDetails(CreateUserInactiveDetailsRequest $request, $id)
  {
    try {
      $this->userRepository->storeInactiveUserDetails($request, $id);
      return response()->json(['success' => 'Inactive user details stored successfully!'], 200);
    } catch (\Exception $e) {
      return response()->json(['errors' => 'An error occurred: ' . $e->getMessage()], 500);
    }
  }

  public function validateTokenForFace(Request $request)
  {
    $token = $request->query('token');

    $userId = Cache::get("auth_token_{$token}");

    if (!$userId) {
      return response()->json(['authenticated' => false], 401);
    }

    $user = $this->userRepository->getAllUsersWithDetails($userId);
    $allUsers = User::with('details')->get();

    return response()->json([
      'authenticated' => true,
      'user' => $user,
      'allUsers' => $allUsers
    ]);
  }

  public function addUserShifts(CreateUserShiftRequest $request, $id)
  {
    $this->userRepository->addUserShifts($request->all(), $id);
    return response()->json(['success' => 'User Shift Updated successfully!!']);
  }
}
