<?php

namespace App\Models\WindowOrientation;

use App\Models\Floor;
use App\Models\HousType;
use Illuminate\Database\Eloquent\Model;

class FloorConfig extends Model
{
    protected $table = 'window_orientation_floor_configs';

    protected $fillable = [
        'house_id',
        'floor_id',
        'entrance_config_id',
        'geometry_hash',
        'calculation_version',
        'status',
        'calculated_at',
    ];

    protected $casts = [
        'calculated_at' => 'datetime',
    ];

    public function house()
    {
        return $this->belongsTo(HousType::class, 'house_id');
    }

    public function floor()
    {
        return $this->belongsTo(Floor::class, 'floor_id');
    }

    public function entranceConfig()
    {
        return $this->belongsTo(EntranceConfig::class, 'entrance_config_id');
    }

    public function wallMarks()
    {
        return $this->hasMany(WallMark::class, 'floor_config_id');
    }

    public function results()
    {
        return $this->hasMany(Result::class, 'floor_config_id');
    }
}
