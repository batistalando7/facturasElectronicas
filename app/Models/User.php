<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class User extends Authenticatable
{

    use Notifiable, SoftDeletes, LogsActivity;

    protected $fillable = [
        'name',
        'email',
        'role',
        'signature',
        'password',
        'employeeId',
        'slug'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /* Configuração do Activity Log */
    protected static $logAttributes = [
        'name',
        'email',
        'role',
        'signature',
        'employeeId',
    ];

    /**
     * Registrar somente os campos que realmente sofreram alteração.
     */
    protected static $logOnlyDirty = true;

    /* Configuração do log de atividades para este modelo.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults();
    }

    /**
     * Nome do log.
     */
    protected static $logName = 'user';

    public function employee()
    {
        return $this->hasOne(Employee::class, "userId");
    }
    

 
}
