<?php

namespace Users\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Notifications\PasswordResetMail;
use Department\Models\Department;
use FaceAttendance\Models\FaceAttendance;
use SalaryIncrement\Models\SalaryIncrement;
use StaffLeaveApply\Models\LeaveApply;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;
    protected $guard = 'web';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'mobile_number',
        'email',
        'alternate_mobile_number',
        'department_id',
        'status',
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new PasswordResetMail($token));
    }

    public function department()
    {
        return $this->belongsTo(Department::class,  'department_id', 'id')->withDefault();
    }


    public function getLatestSalary()
    {
        return $this->hasOne(SalaryIncrement::class, 'user_id')->orderBy('effective_date', 'desc')->withDefault();
    }

    public function getIsSuperAdmin()
    {
        return $this->hasRole('Super Admin');
    }

    public function details()
    {
        return $this->hasOne(UserDetails::class, 'user_id', 'id')->withDefault();
    }

    public function educationalDetails()
    {
        return $this->hasMany(UserEducationalDetails::class,  'user_id', 'id');
    }

    public function inactiveDetail()
    {
        return $this->hasOne(UserInactiveDetails::class, 'user_id', 'id')->withDefault();
    }

    public function inactiveDocuments()
    {
        return $this->hasManyThrough(
            UserInactiveDocumentsDetails::class,
            UserInactiveDetails::class,
            'user_id',
            'user_inactive_detail_id',
            'id',
            'id'
        );
    }

    public function lwpLeaves()
    {
        return $this->hasMany(LeaveApply::class, 'created_by', 'id')
            ->where('final_status', 'Approved');
    }

    public function faceAttendance()
    {
        return $this->hasMany(FaceAttendance::class, 'user_id', 'id');
    }

    public function getShifts()
    {
        return $this->hasOne(UserShifts::class,'user_id')->withDefault();
    }
}
