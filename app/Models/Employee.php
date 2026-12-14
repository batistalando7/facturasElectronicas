<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Authenticatable implements CanResetPasswordContract
{
    use Notifiable, CanResetPassword, SoftDeletes;

    protected $table = "employees";
    protected $guarded = ['id'];

    protected $hidden = [
        "password",
        "remember_token",
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, "departmentId");
    }

    public function position()
    {
        return $this->belongsTo(Position::class, "positionId");
    }

    public function role()
    {
        return $this->belongsTo(Role::class, "roleId");
    }   

    public function specialty()
    {
        return $this->belongsTo(Specialty::class, "specialtyId");
    }

    public function employeeType()
    {
        return $this->belongsTo(EmployeeType::class, "employeeTypeId");
    }

    public function employeeCategory()
    {
        return $this->belongsTo(EmployeeCategory::class, "employeeCategoryId");
    }

    public function course()
    {
        return $this->belongsTo(Course::class, "courseId");
    }

    public function retirement()
    {
        return $this->hasOne(Retirement::class, "employeeId");
    }

    public function secondments()
    {
        return $this->hasMany(Secondment::class, 'employeeId');
    }

    /* public function admin()
    {
        return $this->hasOne(Admin::class, "employeeId");
    } */

    public function user()
    {
        return $this->belongsTo(User::class, "userId");
    }


    public function positionHistories()
    {
        return $this->hasMany(PositionHistory::class, "employeeId")
                    ->with("position")
                    ->orderByDesc("startDate");
    }

    // relacionamento entre Employee e historico de funcionário
    public function employeeHistories()
    {
        return $this->hasMany(EmployeeHistory::class, 'employeeId');
    }


// Trabalhos Extras dos quais este funcionário participou.

    public function extraJobs()
    {
        return $this->belongsToMany(
            ExtraJob::class,
            "extra_job_employees",
            "employeeId",
            "extraJobId"
        )
        ->withPivot("bonusAdjustment","assignedValue")
        ->withTimestamps();
    }

    //relacionamento Employee com mobilety
    public function mobilities()
    {
        return $this->hasMany(Mobility::class, 'employeeId');
    }

    //relacionamento com salarypayment
    public function salaryPayments()
    {
        return $this->hasMany(SalaryPayment::class, 'employeeId');
    }

    //relacionamento com vehicle
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicleId');
    }

    /* relação função -> funcionario */
    /* public function role(){
        return $this->belongsTo(Role::class, 'roleId');
    } */

    //relação com missao de serviço
    public function serviceMission() {
        return $this->hasMany(ServiceMission::class, 'employeeId');
    }

    //relação com participantes de missão de serviço
    public function serviceMissionParticipants() {
        return $this->hasMany(ServiceMissionParticipants::class, 'employeeId');
    }

    //relacionamento com resourceAssignments
    public function resourceAssignments()
    {
        return $this->hasMany(ResourceAssignment::class, 'employeeId');
    }
    
    //relacionamento com leaveRequests
    public function leaves()
    {
        return $this->hasMany(Leave::class, 'employeeId');
    }

    
}