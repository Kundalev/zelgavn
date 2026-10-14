<?php

namespace App\Models\WindowOrientation;

use App\Models\HousType;
use Illuminate\Database\Eloquent\Model;

class EntranceConfig extends Model
{
    protected $table = 'window_orientation_entrance_configs';

    protected $fillable = [
        'house_id',
        'entrance_number',
        'entrance_key',
        'north_angle_deg',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'entrance_number' => 'integer',
        'north_angle_deg' => 'float',
    ];

    public static function keyFor(?int $entranceNumber): string
    {
        return $entranceNumber === null ? 'none' : 'number:' . $entranceNumber;
    }

    public function house()
    {
        return $this->belongsTo(HousType::class, 'house_id');
    }

    public function floorConfigs()
    {
        return $this->hasMany(FloorConfig::class, 'entrance_config_id');
    }
}
