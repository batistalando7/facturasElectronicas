<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Employee;

class Vacation extends Model
{

    use SoftDeletes;

    protected $table = 'vacations';

    protected $guarded = ['id'];

    protected $casts = [
        'manualHolidays' => 'array',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employeeId');
    }
}
