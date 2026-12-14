<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Maintenance;
use App\Models\Employee;

class Vehicle extends Model
{

    use SoftDeletes;

    protected $fillable = [
        'plate',
        'model',
        'brand',
        'yearManufacture',
        'color',
        'loadCapacity',
        'totalMileage',
        'currentMileage',
        'lastMaintenanceDate',
        'nextMaintenanceDate',
        'status',
        'notes'
    ];

    public function maintenance()
    {
        return $this->hasMany(Maintenance::class, 'vehicleId');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'vehicleId');
    }
}