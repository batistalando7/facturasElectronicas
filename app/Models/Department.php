<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;

class Department extends Model
{

    use SoftDeletes;

    protected $table = 'departments';

    protected $guarded = ['id'];

    // Relacionamento: cada departamento possui muitos Employee (funcionários)
    public function Employee()
    {
        return $this->hasMany(Employee::class, 'departmentId');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'description']) // Só audita estes campos
            ->logOnlyDirty() // Só regista se houver alteração real
            ->useLogName('departamento'); // O teu "menu"
    }
}
