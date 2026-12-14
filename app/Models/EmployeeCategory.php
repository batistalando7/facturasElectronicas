<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeCategory extends Model
{

    use SoftDeletes;

    protected $table = 'employee_categories';
    protected $guarded = ['id'];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'employeeCategoryId');  // Corrigido para 'employeeCategoryId' sem underscore
    }
}