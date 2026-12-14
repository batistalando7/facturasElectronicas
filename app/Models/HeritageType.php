<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HeritageType extends Model
{

    use SoftDeletes;

    protected $table = 'heritage_types';

    protected $guarded = ['id'];

    public function heritages()
    {
        return $this->hasMany(Heritage::class, 'heritageTypeId');
    }
}
