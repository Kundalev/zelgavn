<?php

namespace App\Models\Windows;

use Illuminate\Database\Eloquent\Model;

/** W-13: a floor plan image (by the hash of its file) and the state of its windows. */
class WindowPlan extends Model
{
    public const AUTO = 'auto';
    public const EDITED = 'edited';
    public const REVIEWED = 'reviewed';

    protected $fillable = ['hash', 'width', 'height', 'scale', 'status', 'contours', 'finder', 'computed_at', 'reviewed_at', 'reviewed_by'];

    protected $casts = [
        'scale' => 'float',
        'contours' => 'array',
        'computed_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function windows()
    {
        return $this->hasMany(WindowPlanWindow::class, 'plan_hash', 'hash');
    }
}
