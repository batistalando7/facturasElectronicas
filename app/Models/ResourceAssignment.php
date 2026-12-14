<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResourceAssignment extends Model
{
    use SoftDeletes;

    protected $table = 'resource_assignments';
    protected $guarded = ['id'];

    public function Employee()
    {
        return $this->belongsTo(Employee::class, 'employeeId');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicleId');
    }
}
