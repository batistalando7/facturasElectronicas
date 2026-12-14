<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeType extends Model
{

    use SoftDeletes;

    protected $table = 'employee_types';

    protected $guarded = ['id'];

    public function Employee()
    {
        return $this->hasMany(Employee::class, 'departmentId');
    }
}
