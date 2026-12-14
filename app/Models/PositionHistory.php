<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Employee;
use App\Models\Position;

class PositionHistory extends Model
{

    use SoftDeletes;

    protected $fillable = [
        'employeeId',
        'positionId',
        'startDate',
        'endDate',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employeeId');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'positionId');
    }
}