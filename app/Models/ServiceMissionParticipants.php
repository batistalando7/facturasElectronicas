<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceMissionParticipants extends Model
{
    protected $table = 'service_mission_participants';

    protected $guarded = ['id'];

    public function serviceMission()
    {
        return $this->belongsTo(ServiceMission::class, 'serviceMissionId');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employeeId');
    }
}
