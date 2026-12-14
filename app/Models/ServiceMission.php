<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceMission extends Model
{
    use softdeletes;
    
    protected $table = "service_missions";

    protected $guarded = ['id'];

    public function employee() {

        return $this->belongsTo(Employee::class, 'employeeId');
    }

    public function participants() {
        return $this->hasMany(ServiceMissionParticipants::class, 'serviceMissionId');
    }
}
