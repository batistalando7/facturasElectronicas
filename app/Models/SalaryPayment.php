<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Employee;

class SalaryPayment extends Model
{

    use SoftDeletes;

    protected $fillable = [
        'employeeId',
        'baseSalary',
        'subsidies',
        'workMonth', 
        'irtRate',
        'inssRate',
        'discount',
        'salaryAmount',
        'paymentDate',
        'paymentStatus',
        'paymentComment',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employeeId');
    }
}
