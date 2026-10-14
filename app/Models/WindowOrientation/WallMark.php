<?php

namespace App\Models\WindowOrientation;

use App\Models\Apartment;
use Illuminate\Database\Eloquent\Model;

class WallMark extends Model
{
    protected $table = 'window_orientation_wall_marks';

    protected $fillable = [
        'floor_config_id',
        'apartment_id',
        'apartment_svg_hash',
        'segment_key',
        'x1',
        'y1',
        'x2',
        'y2',
    ];

    protected $casts = [
        'x1' => 'float',
        'y1' => 'float',
        'x2' => 'float',
        'y2' => 'float',
    ];

    public function floorConfig()
    {
        return $this->belongsTo(FloorConfig::class, 'floor_config_id');
    }

    public function apartment()
    {
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }
}
