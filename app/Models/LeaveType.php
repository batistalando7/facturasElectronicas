<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeaveType extends Model
{

    use SoftDeletes;    
  
    protected $table = 'leave_types';

    protected $guarded = ['id'];

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class, 'leaveTypeId');
    }
}
