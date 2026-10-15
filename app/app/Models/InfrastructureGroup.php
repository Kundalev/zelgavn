<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InfrastructureGroup extends Model
{
    protected $fillable = [
        'title',
    ];
    
    public function infrastructures(): HasMany
    {
        return $this->hasMany(Infrastructure::class, 'infrastructure_group_id');
    }

    public function mapPoint()
    {
        return $this->morphOne(MapPoint::class, 'objectable');
    }
}
