<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LicenseCategory extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'description'];

    /* public function drivers()
    {
        return $this->hasMany(Driver::class, 'licenseCategoryId');
    } */
}