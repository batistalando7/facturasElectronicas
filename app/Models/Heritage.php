<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Heritage extends Model
{

    use SoftDeletes;

    protected $table = 'heritages';

    protected $guarded = ['id'];


    public function heritageType()
    {
        return $this->belongsTo(HeritageType::class, 'heritageTypeId');
    }
    
    public function heritageMoviment()
    {
        return $this->hasMany(HeritageMoviments::class, 'heritageId');
    }
    
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplierId');
    }

}
