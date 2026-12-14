<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Leave extends Model
{

    use SoftDeletes;

    protected $table = 'leaves';

    protected $guarded = ['id'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employeeId');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'departmentId');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leaveTypeId');
    }
    
    /* start Função para calcular o intervalo entre as data leave start e leave end */
    public function getDurationAttribute()
    {
        return \Carbon\Carbon::parse($this->leaveStart)
            ->diffInDays($this->leaveEnd) + 1;
    }
    /* start Função para calcular o intervalo entre as data leave start e leave end */
}
