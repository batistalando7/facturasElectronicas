<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Course extends Model
{

    use SoftDeletes;

    use LogsActivity;

    protected $table = 'courses';

    protected $guarded = ['id'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'description']) // Só audita estes campos
            ->logOnlyDirty() // Só regista se houver alteração real
            ->useLogName('departamento'); // O teu "menu"
    }
}
