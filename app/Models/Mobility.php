<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mobility extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'employeeId',
        'oldDepartmentId',
        'newDepartmentId',
        'causeOfMobility',
    ];

    // Relação: Mobility pertence a um funcionário
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employeeId');
    }

    // Relação: Departamento antigo
    public function oldDepartment()
    {
        return $this->belongsTo(Department::class, 'oldDepartmentId');
    }

    // Relação: Novo departamento
    public function newDepartment()
    {
        return $this->belongsTo(Department::class, 'newDepartmentId');
    }

    //relacionamento com o histórico de funcionário
    public function employeeHistory()
    {
        return $this->hasOne(EmployeeHistory::class, 'mobilityId');
    }
}
