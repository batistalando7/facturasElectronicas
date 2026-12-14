<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Employee;

class Retirement extends Model
{

    use SoftDeletes;

    protected $fillable = [
        'employeeId',
        'requestDate',
        'retirementDate',
        'status',
        'observations'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employeeId');
    }
}
