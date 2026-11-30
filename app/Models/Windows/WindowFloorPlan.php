<?php

namespace App\Models\Windows;

use Illuminate\Database\Eloquent\Model;

/** W-13: which plan image a floor was read from (and when); stale once the floor's image changes. */
class WindowFloorPlan extends Model
{
    protected $fillable = ['floor_id', 'plan_hash', 'image_id', 'image_path', 'scale', 'error', 'computed_at'];

    protected $casts = [
        'scale' => 'float',
        'computed_at' => 'datetime',
    ];
}
