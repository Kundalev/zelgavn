<?php

namespace App\Models\Windows;

use Illuminate\Database\Eloquent\Model;

/** W-13: one window of an apartment outline on a plan image, in plan px, with its outward normal. */
class WindowPlanWindow extends Model
{
    public const AUTO = 'auto';
    public const MANUAL = 'manual';

    protected $fillable = ['plan_hash', 'contour_hash', 'x1', 'y1', 'x2', 'y2', 'nx', 'ny', 'kind', 'source'];

    protected $casts = [
        'x1' => 'float', 'y1' => 'float', 'x2' => 'float', 'y2' => 'float', 'nx' => 'float', 'ny' => 'float',
    ];
}
