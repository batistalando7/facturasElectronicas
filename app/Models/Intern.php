<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Intern extends Model
{

    use SoftDeletes;

    protected $table ='interns';
    
    protected $guarded = ['id'];

    public function department()
    {
        return $this->belongsTo(Department::class, 'departmentId');
    }
}
