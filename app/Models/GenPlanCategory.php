<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GenPlanCategory extends Model
{
    protected $fillable = [
        'id',
        'title',
    ];

    public function genPlanObjects()
    {
        return $this->hasMany(GenPlanObject::class);
    }
}
