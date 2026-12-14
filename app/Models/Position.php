<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Employee;

class Position extends Model
{
    use SoftDeletes;
    
    protected $table = 'positions';

    protected $guarded = ['id'];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'positionId');
    }

}
