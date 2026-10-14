<?php

namespace App\Models\WindowOrientation;

use App\Models\Apartment;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $table = 'window_orientation_results';

    protected $fillable = [
        'floor_config_id',
        'apartment_id',
        'results_json',
        'geometry_hash',
        'calculation_version',
    ];

    protected $casts = [
        'results_json' => 'array',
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
