<?php

namespace App\Models\WindowOrientation;

use App\Models\HousType;
use Illuminate\Database\Eloquent\Model;

class HouseLayout extends Model
{
    protected $table = 'window_orientation_house_layouts';

    protected $fillable = [
        'house_id',
        'horizontal_layout_json',
        'map_placement_json',
        'is_public_enabled',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'horizontal_layout_json' => 'array',
        'map_placement_json' => 'array',
        'is_public_enabled' => 'boolean',
    ];

    public function house()
    {
        return $this->belongsTo(HousType::class, 'house_id');
    }
}
