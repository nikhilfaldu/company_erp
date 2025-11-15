<?php

namespace Users\Repositories;

use Users\Http\Requests\CreateUserInactiveDetailsRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Users\Models\User;
use Users\Interfaces\UserInterface;
use Users\Models\UserDetails;
use Users\Models\UserEducationalDetails;
use Users\Models\UserShifts;
use Users\Models\UserInactiveDetails;
use Users\Models\UserInactiveDocumentsDetails;

class UserRepository implements UserInterface
{
  protected $user;
  protected $userShifts;
  function __construct(User $user, UserShifts $userShifts)
  {
    $this->user = $user;
    $this->userShifts = $userShifts;
  }

  public function getAll($request)
  {
    $users = $this->user
      ->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
      ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
      ->leftJoin('department', 'users.department_id', '=', 'department.id')
      ->leftJoin('users_details', 'users.id', '=', 'users_details.user_id')
      ->where('users.id', '!=', '1')
      ->when($request->username, function ($query, $username) {
        return $query->where('users.id', $username);
      })
      ->when($request->department, function ($query, $department) {
        return $query->where('department_id', $department);
      })
      ->when($request->status, function ($query, $status) {
        return $query->where('status', $status);
      })->select(
        'users.*',
        'users_details.staff_code as staff_code',
        'users_details.date_of_birth as date_of_birth',
        'department.name as dept_name',
        'roles.name as role_name',
        'users_details.image as user_image',
        DB::raw("CONCAT(users.first_name, ' ', users.last_name) as full_name")
      );

    searchColumn($request->input('columns'), $users, ['full_name', 'staff_code', 'date_of_birth']);
    orderColumn($request, $users, 'users.id');

    return $users;
  }

  public function getDatatable($list)
  {
    return datatables()->of($list)
      ->addColumn('photo', function ($data) {
        $img = ($data->user_image != null) ?  asset($data->user_image) : asset('images/logo.jpeg');
        return '<img style="width: 40px !important;height: 1% !important;" src="' . $img . '" class="img-circle elevation-2">';
      })
      ->addColumn('full_name', function ($data) {
        return $data->full_name;
      })
      ->addColumn('dept_name', function ($data) {
        return $data->dept_name ?? null;
      })
      ->addColumn('mobile_number', function ($data) {
        return $data->mobile_number;
      })
      ->addColumn('email', function ($data) {
        return $data->email;
      })
      ->addColumn('staff_code', function ($data) {
        return $data->staff_code;
      })
      ->addColumn('role_name', function ($data) {
        return $data->role_name;
      })
      ->addColumn('date_of_birth', function ($data) {
        return $data->date_of_birth;
      })
      ->addColumn('status', function ($data) {
        $status = $data->status;
        if ($status == config('constants.STATUS.INACTIVE')) {
          return '<span class="badge bg-danger">' . config('constants.STATUS.INACTIVE') . '</span>';
        } else {
          return '<span class="badge bg-success">' . config('constants.STATUS.ACTIVE') . '</span>';
        }
      })
      ->addColumn('action', function ($data) {
        $button = '';
        // if (Auth::user()->can('update users')) {
        //   $button .= '<a href=' . route('users.blockUnblock', $data->id) . ' class="btn" title="Active/InActive"><i class="fa fa-ban"></i></a>
        //   <a href=' . route('users.show', $data->id) . ' class="btn"><i class="fas fa-edit"></i></a>';
        // }
        if (Auth::user()->can('update users')) {
          $fullName = $data->first_name . ' ' . $data->last_name;

          $button .= '<button data-toggle="modal"
                   data-target="#newUserEntry"
                   data-userid="' . $data->id . '"
                   data-username="' . htmlspecialchars($fullName, ENT_QUOTES) . '"
                   class="btn inactiveUserDetails">
               <i class="fa fa-ban"></i>
            </button>';

          $button .= '<a href="' . route('users.show', $data->id) . '" class="btn"><i class="fas fa-edit"></i></a>';
        }
        // if (Auth::user()->can('delete users')) {
        //   $button .= '<button type="button" class="deleteUserEntry btn" data-userid="' . $data->id . '"><i class="fa fa-trash"></i></button>';
        // }
        if (Auth::user()->can('read usersDetails')) {
          $button .= '<button data-toggle="modal"
                          data-target="#newUserEntry"
                          data-userid="' . $data->id . '"
                          class="btn viewUserDetails">
                          <i class="fas fa-eye"></i>
                      </button>';
        }
        return $button;
      })
      ->rawColumns(['username', 'status', 'action', 'photo'])
      ->toJson();
  }

  public function storeUser($request)
  {
    $users = request()->all();
    $usercreate = User::create($users);

    $data = [];
    $data['user_id'] = $usercreate->id;
    UserDetails::create($data);

    $usercreate->assignRole($users['roles']);
  }

  public function storeEducationDetailsUser($datas, $id)
  {
    foreach ($datas['pass_out_year'] as $key => $passoutyear) {
      UserEducationalDetails::create([
        'user_id' => $id,
        'college_school_name' => $datas['college_school_name'][$key],
        'degree' => $datas['degree'][$key],
        'percentage' => $datas['percentage'][$key],
        'pass_out_year' => $passoutyear,
      ]);
    }
  }

  public function getUserById($id)
  {
    return $this->user::with('details', 'educationalDetails', 'getShifts')->Find($id);
  }

  public function getUserListFromDepartment($department)
  {
    $users = $this->user::where('id', '!=', '1')->select('id', 'first_name', 'last_name');
    if (is_array($department) && count($department) > 0) {
      $users = $users->whereIn('department_id', $department);
    } else {
      $users = $users->where('department_id', $department);
    }
    return $users->get();
  }

  public function getUserListActive()
  {
    return $this->user::where('id', '!=', '1')->where('status', config('constants.STATUS.ACTIVE'))->select('id', 'first_name', 'last_name')->get();
  }

  public function getUserListAll()
  {
    $cacheKey = 'user_list_all';
    return Cache::remember($cacheKey, 60, function () {
      return $this->user::where('id', '!=', '1')->select('id', 'first_name', 'last_name')->get();
    });
  }

  public function getUserListWithSalary($request)
  {
    $userlist = $this->user
      ->leftJoin('salary_increment', function ($join) {
        $join->on('users.id', '=', 'salary_increment.user_id')
          ->whereRaw('salary_increment.id = (select id from salary_increment as si where si.user_id = salary_increment.user_id order by effective_date desc limit 1)');
      })
      ->where('users.id', '!=', 1)
      ->when($request->username, function ($query, $username) {
        return $query->where('users.id', $username);
      })
      ->when($request->department, function ($query, $department) {
        return $query->where('department_id', $department);
      })
      ->when($request->status, function ($query, $status) {
        return $query->where('status', $status);
      })->select(
        'users.id',
        'users.first_name',
        'users.last_name',
        'users.department_id',
        'users.status',
        'salary_increment.salary as current_salary',
        DB::raw('CONCAT(users.first_name, " ", users.last_name) as name')
      );
    searchColumn($request->input('columns'), $userlist, ['name']);
    orderColumn($request, $userlist, 'name');
    return $userlist;
  }

  public function blockUnblock($id)
  {
    $user = $this->getUserById($id);
    // $user->status = $user->status == config('constants.STATUS.INACTIVE') ?
    //   config('constants.STATUS.ACTIVE') : config('constants.STATUS.INACTIVE');
    if ($user->status == config('constants.STATUS.ACTIVE')) {
      $user->status = config('constants.STATUS.INACTIVE');
      $user->save();
    }
    $user->save();
  }

  public function blockUnblockStatus($id)
  {
    $user = $this->getUserById($id);

    if ($user->status == config('constants.STATUS.INACTIVE')) {
      $user->status = config('constants.STATUS.ACTIVE');
      $user->save();

      return response()->json([
        'status' => true,
        'new_status' => config('constants.STATUS.ACTIVE'),
      ]);
    }

    return response()->json([
      'status' => false,
      'new_status' => $user->status,
      'message' => 'User is already active.',
    ]);
  }

  public function getUserDetailsById($id)
  {
    return UserDetails::where('user_id', $id)->first();
  }

  public function deleteEducationDetail($id)
  {
    $educationDetail = UserEducationalDetails::find($id);
    if (!$educationDetail) {
      return ['error' => 'Record not found.'];
    }
    $educationDetail->delete();
    return ['success' => 'Record deleted successfully.'];
  }

  public function getAllUsersWithDetails($id)
  {
    return $this->user
      ->with([
        'details:id,user_id,image',
        'getShifts'
      ])
      ->where('id', $id)
      ->select('id', 'first_name', 'last_name')
      ->first()
      ->makeHidden(['password', 'remember_token']);
  }

  public function addUserShifts($data, $id)
  {
    $this->userShifts::updateOrCreate(
      ['user_id' => $id],
      [
        'shift_start_time' => $data['shift_start_time'],
        'shift_end_time' => $data['shift_end_time'],
        'shift_half_time' => $data['shift_half_time'],
      ]
    );
  }

  public function storeInactiveUserDetails(CreateUserInactiveDetailsRequest $request, $id)
  {
    $data = $request->validated();
    $data['user_id'] = $id;

    $inactiveDetail = UserInactiveDetails::updateOrCreate(
      ['user_id' => $id],
      $data
    );

    $otherCategory = \DB::table('document_categories')->where('category_name', 'Others')->first();
    $otherCategoryId = $otherCategory ? $otherCategory->id : null;
    $resignationCategory = \DB::table('document_categories')->where('category_name', 'Resignation Letter')->first();
    $defaultCategoryId = $resignationCategory ? $resignationCategory->id : ($otherCategory ? $otherCategory->id : null);

    $categoryIds = $request->input('category_id', []);
    $otherCategories = $request->input('other_category', []);
    $files = $request->file('upload_file', []);

    // ✅ Handle new files (if any)
    if (isset($files['new'])) {
      foreach ($files['new'] as $index => $file) {
        if ($file && $file->isValid()) {
          $fileName = $file->getClientOriginalName();
          $file->move(public_path('storage/Documents'), $fileName);
          $path = 'storage/Documents/' . $fileName;

          UserInactiveDocumentsDetails::create([
            'user_id' => $id,
            'user_inactive_detail_id' => $inactiveDetail->id,
            'upload_file' => $path,
            'document_name' => $request->document_name ?? 'Resignation Letter',
            'category_id' => isset($categoryIds['new'][$index]) && $categoryIds['new'][$index] !== '' ? $categoryIds['new'][$index] : $defaultCategoryId,
            'other_category' => (isset($categoryIds['new'][$index]) && $categoryIds['new'][$index] == $otherCategoryId) ? ($otherCategories['new'][$index] ?? null) : null,
            'description' => $request->description ?? null,
            'created_by' => Auth::user()->first_name . " " . Auth::user()->last_name,
          ]);
        }
      }
    }

    // ✅ Always process updates — even without new files
    foreach ($categoryIds as $key => $catId) {
      if (is_numeric($key)) {
        $document = UserInactiveDocumentsDetails::find($key);
        if ($document) {
          $otherCat = $otherCategories[$key] ?? $document->other_category;

          $updateData = [
            'user_id' => $id,
            'user_inactive_detail_id' => $inactiveDetail->id,
            'category_id' => $catId,
            'other_category' => ($catId == $otherCategoryId) ? $otherCat : null,
          ];

          if (isset($files[$key]) && $files[$key] && $files[$key]->isValid()) {
            if (file_exists(public_path($document->upload_file))) {
              unlink(public_path($document->upload_file));
            }

            $fileName = $files[$key]->getClientOriginalName();
            $files[$key]->move(public_path('storage/Documents'), $fileName);
            $path = 'storage/Documents/' . $fileName;
            $updateData['upload_file'] = $path;
          }

          $document->update($updateData);
        }
      }
    }

    $this->blockUnblock($id);
    return $inactiveDetail;
  }

  public function getInactiveUserDetailsById($id)
  {
    return UserInactiveDetails::where('user_id', $id)
      ->with('inactiveDocuments')
      ->first();
  }
}
